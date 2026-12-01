<?php

namespace Tests\Feature;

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

        $this->assertEquals(1, $book->fresh()->copies);
        $loan = BorrowHistory::where('user_id', $user->id)->where('book_id', $book->id)->first();
        $this->assertNotNull($loan);
        $this->assertEquals('Borrowed', $loan->borrow_status);

        Livewire::test(UserBorrowHistory::class)
            ->assertSee('1984')
            ->call('returnLoan', $loan->id)
            ->assertSee('Book returned successfully.');

        $this->assertEquals(2, $book->fresh()->copies);
        $this->assertEquals('Returned', $loan->fresh()->borrow_status);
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

        $this->assertEquals(3, $book->fresh()->copies);
    }
}
