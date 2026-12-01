<?php

namespace App\Livewire;

use App\Models\Book;
use App\Models\BorrowHistory;
use Livewire\Component;

class BookDetail extends Component
{
    public Book $book;
    public ?string $feedbackType = null;
    public ?string $feedbackMessage = null;

    public function mount(Book $book): void
    {
        $this->book = $book;
    }

    public function borrow(): void
    {
        $this->book->refresh();

        if ($this->book->copies <= 0) {
            $this->feedbackType = 'error';
            $this->feedbackMessage = 'No available copies of the selected book.';
            return;
        }

        $user = auth()->user();
        $activeCount = BorrowHistory::where('user_id', $user->id)
            ->where('borrow_status', 'Borrowed')
            ->count();

        if ($activeCount >= (int) $user->borrowing_limit) {
            $this->feedbackType = 'error';
            $this->feedbackMessage = 'You have reached the maximum number of books that can be borrowed.';
            return;
        }

        BorrowHistory::create([
            'user_id' => $user->id,
            'book_id' => $this->book->id,
            'borrow_date' => now(),
            'return_date' => null,
            'borrow_status' => 'Borrowed',
        ]);

        $this->book->decrement('copies');
        $this->book->refresh();

        $this->feedbackType = 'success';
        $this->feedbackMessage = 'Book borrowed successfully.';
    }

    public function returnLoan(int $borrowId): void
    {
        $loan = BorrowHistory::where('id', $borrowId)
            ->where('user_id', auth()->id())
            ->where('book_id', $this->book->id)
            ->where('borrow_status', 'Borrowed')
            ->first();

        if (! $loan) {
            $this->feedbackType = 'error';
            $this->feedbackMessage = 'Active borrow record not found.';
            return;
        }

        $loan->update([
            'return_date' => now(),
            'borrow_status' => 'Returned',
        ]);

        $this->book->increment('copies');
        $this->book->refresh();

        $this->feedbackType = 'success';
        $this->feedbackMessage = 'Book returned successfully.';
    }

    public function render()
    {
        $activeUserLoans = BorrowHistory::where('user_id', auth()->id())
            ->where('book_id', $this->book->id)
            ->where('borrow_status', 'Borrowed')
            ->latest('id')
            ->get();

        return view('livewire.book-detail', [
            'activeUserLoans' => $activeUserLoans,
        ]);
    }
}
