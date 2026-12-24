<?php

namespace Tests\Feature;

use App\Exceptions\LoanRefused;
use App\Livewire\Admin\BooksManager;
use App\Livewire\Admin\BorrowHistoryManager;
use App\Livewire\Admin\UsersManager;
use App\Livewire\BookDetail;
use App\Livewire\BooksCatalog;
use App\Livewire\UserBorrowHistory;
use App\Models\Book;
use App\Models\BorrowHistory;
use App\Models\Role;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;
use Tests\TestCase;

class TallStackTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        Role::insert([
            ['id' => 1, 'name' => 'superadmin'],
            ['id' => 2, 'name' => 'admin'],
            ['id' => 3, 'name' => 'user'],
        ]);
    }

    public function test_guest_pages_render_without_bootstrap_and_with_vite_and_livewire(): void
    {
        foreach (['/', '/login', '/register'] as $uri) {
            app(\Livewire\Mechanisms\FrontendAssets\FrontendAssets::class)->hasRenderedScripts = false;
            app(\Livewire\Mechanisms\FrontendAssets\FrontendAssets::class)->hasRenderedStyles = false;
            $response = $this->get($uri);
            $response->assertStatus(200);
            $response->assertDontSee('cdn.jsdelivr.net/npm/bootstrap@');
            $response->assertSee('/build/assets/app', false);
            $response->assertSee('livewire', false);
        }
    }

    public function test_books_catalog_livewire_search_and_filter(): void
    {
        $user = User::factory()->create(['role_id' => 3, 'borrowing_limit' => 5, 'password' => 'password']);
        Book::create(['title' => 'Dune', 'author' => 'Frank Herbert', 'description' => 'Sci-fi', 'isbn' => 111111, 'copies' => 3]);
        Book::create(['title' => 'Solaris', 'author' => 'Stanislaw Lem', 'description' => 'Sci-fi', 'isbn' => 222222, 'copies' => 0]);

        $this->actingAs($user);

        Livewire::test(BooksCatalog::class)
            ->assertSee('Dune')
            ->assertSee('Solaris')
            ->set('search', 'Dune')
            ->assertSee('Dune')
            ->assertDontSee('Solaris')
            ->set('search', '')
            ->call('setAvailability', 'unavailable')
            ->assertSee('Solaris')
            ->assertDontSee('Dune');
    }

    public function test_book_detail_borrow_and_return_flow(): void
    {
        $user = User::factory()->create(['role_id' => 3, 'borrowing_limit' => 2, 'password' => 'password']);
        $book = Book::create(['title' => '1984', 'author' => 'George Orwell', 'description' => 'Classic', 'isbn' => 333333, 'copies' => 2]);

        $this->actingAs($user);

        Livewire::test(BookDetail::class, ['book' => $book])
            ->call('borrow')
            ->assertSee('Book borrowed successfully.');

        $this->assertEquals(1, $book->fresh()->available);
        $loan = BorrowHistory::where('user_id', $user->id)->where('book_id', $book->id)->first();
        $this->assertNotNull($loan);
        $this->assertEquals('Borrowed', $loan->borrow_status);

        Livewire::test(UserBorrowHistory::class)
            ->assertSee('1984')
            ->call('returnLoan', $loan->id)
            ->assertSee('Book returned successfully.');

        $this->assertEquals(2, $book->fresh()->available);
        $this->assertEquals('Returned', $loan->fresh()->borrow_status);
    }

    private function member(int $limit = 5, int $role = 3): User
    {
        return User::factory()->create(['role_id' => $role, 'borrowing_limit' => $limit, 'password' => 'password']);
    }

    private function book(int $copies): Book
    {
        static $isbn = 500000;

        return Book::create(['title' => 'Book '.++$isbn, 'author' => 'A', 'description' => 'D', 'isbn' => $isbn, 'copies' => $copies]);
    }

    private function assertRefused(callable $action, string $why): void
    {
        try {
            $action();
            $this->fail('Expected the loan to be refused.');
        } catch (LoanRefused $e) {
            $this->assertStringContainsString($why, $e->getMessage());
        }
    }

    public function test_lending_respects_stock_and_borrowing_limit(): void
    {
        [$one, $two] = [$this->member(1), $this->member(1)];
        [$last, $other] = [$this->book(1), $this->book(1)];

        BorrowHistory::lend($one, $last);
        $this->assertRefused(fn () => BorrowHistory::lend($two, $last), 'No available copies');
        $this->assertRefused(fn () => BorrowHistory::lend($one, $other), 'maximum');
        $this->assertSame(1, BorrowHistory::count());
        $this->assertSame(0, $last->available);
        $this->assertSame(1, (int) $last->fresh()->copies);
        $this->assertSame([$last->id], Book::outOfStock()->pluck('id')->all());
        $this->assertSame(1, Book::totalAvailable());
    }

    public function test_admin_edits_keep_availability_right(): void
    {
        $this->actingAs($this->member(5, 2));
        $member = $this->member();
        [$first, $second] = [$this->book(2), $this->book(0)];
        $form = fn () => Livewire::test(BorrowHistoryManager::class)->call('openCreateModal')
            ->set('user_id', $member->id)->set('book_id', $first->id)->set('borrow_date', now()->toDateString());

        // A loan recorded as already returned takes nothing off the shelf.
        $form()->set('return_date', now()->toDateString())->call('save')->assertSee('created successfully');
        $this->assertSame(2, $first->available);

        $form()->call('save')->assertSee('created successfully');
        $loan = BorrowHistory::active()->firstOrFail();

        // Moving an open loan to a book with no copies is refused.
        Livewire::test(BorrowHistoryManager::class)->call('openEditModal', $loan->id)
            ->set('book_id', $second->id)->call('save')->assertSee('No available copies');
        $this->assertSame($first->id, (int) $loan->fresh()->book_id);

        // Deleting an open loan frees its copy.
        Livewire::test(BorrowHistoryManager::class)->call('confirmDelete', $loan->id)->call('deleteRecord');
        $this->assertSame(2, $first->available);
    }

    public function test_owned_copies_cannot_drop_below_open_loans(): void
    {
        $this->actingAs($this->member(5, 2));
        $book = $this->book(1);
        BorrowHistory::lend($this->member(), $book);

        Livewire::test(BooksManager::class)->call('openEditModal', $book->id)
            ->set('copies', 0)->call('save')->assertHasErrors('copies');
    }

    public function test_return_route_is_borrower_only_and_once(): void
    {
        [$owner, $stranger] = [$this->member(), $this->member()];
        $book = $this->book(1);
        $loan = BorrowHistory::lend($owner, $book);
        $url = route('book.return', $loan);

        $this->actingAs($stranger)->post($url)->assertNotFound();
        $this->assertSame('Borrowed', $loan->fresh()->borrow_status);

        $this->actingAs($owner)->post($url)->assertSessionHas('success');
        $this->actingAs($owner)->post($url)->assertSessionHas('error');
        $this->assertSame(1, $book->available);
    }

    public function test_management_pages_render_and_old_write_routes_are_gone(): void
    {
        $boss = $this->member(5, 1);
        $admin = $this->member(5, 2);
        $member = $this->member();
        $book = $this->book(3);
        $loan = BorrowHistory::lend($member, $book);

        $this->actingAs($admin)->post("/update/user/{$boss->id}", ['name' => 'x', 'email' => 'x@example.com', 'role' => 3, 'borrowing_limit' => 1])->assertNotFound();
        $this->assertSame(1, (int) $boss->fresh()->role_id);
        $this->actingAs($admin)->get("/view/user/{$boss->id}")->assertForbidden();

        $pages = ['/', '/manage/users', '/manage/books', '/manage/bbh', '/manage/borrowed', '/manage/returned',
            "/view/user/{$member->id}", "/view/book/{$book->id}", "/view/bbh/{$loan->id}", '/books', "/book/{$book->id}", '/books/borrowhistory'];
        foreach (['/admin', ...$pages] as $page) {
            $this->actingAs($admin)->get($page)->assertOk();
        }
        $this->actingAs($boss)->get('/superadmin')->assertOk()->assertSee('Registered Users');
        $this->actingAs($member)->get('/user')->assertOk()->assertSee($book->title);
    }

    public function test_availability_migration_converts_old_data(): void
    {
        $migration = require database_path('migrations/2026_12_24_000000_calculate_book_availability.php');
        $migration->down();

        $book = $this->book(1); // one left on the shelf under the old meaning
        $member = $this->member();
        $row = ['user_id' => $member->id, 'book_id' => $book->id, 'borrow_date' => now(), 'updated_at' => now(), 'return_date' => null];
        \Illuminate\Support\Facades\DB::table('borrow_histories')->insert([
            $row + ['borrow_status' => 'Borrowed'],
            ['return_date' => null, 'borrow_status' => 'Returned'] + $row,
        ]);

        $migration->up();

        $this->assertSame(2, (int) $book->fresh()->copies);
        $this->assertSame(1, BorrowHistory::active()->count());
        $this->assertSame(1, $book->fresh()->available);
    }

    public function test_admin_managers_crud(): void
    {
        $superadmin = User::factory()->create(['role_id' => 1, 'borrowing_limit' => 10, 'password' => 'password']);
        $member = User::factory()->create(['role_id' => 3, 'borrowing_limit' => 5, 'password' => 'password']);

        $this->actingAs($superadmin);

        Livewire::test(BooksManager::class)
            ->call('openCreateModal')
            ->set('title', 'The Hobbit')
            ->set('author', 'J.R.R. Tolkien')
            ->set('description', 'Fantasy')
            ->set('isbn', '444444')
            ->set('copies', 4)
            ->call('save')
            ->assertSee('The Hobbit');

        $book = Book::where('title', 'The Hobbit')->firstOrFail();

        Livewire::test(UsersManager::class)
            ->assertSee($member->name);

        Livewire::test(BorrowHistoryManager::class)
            ->call('openCreateModal')
            ->set('user_id', $member->id)
            ->set('book_id', $book->id)
            ->set('borrow_date', now()->toDateString())
            ->call('save')
            ->assertSee('Borrow record created successfully.');

        $this->assertEquals(3, $book->fresh()->available);
    }
}
