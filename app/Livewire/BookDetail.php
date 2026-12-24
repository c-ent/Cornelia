<?php

namespace App\Livewire;

use App\Exceptions\LoanRefused;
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
        try {
            BorrowHistory::lend(auth()->user(), $this->book);
            $this->feedbackType = 'success';
            $this->feedbackMessage = 'Book borrowed successfully.';
        } catch (LoanRefused $e) {
            $this->feedbackType = 'error';
            $this->feedbackMessage = $e->getMessage();
        }
    }

    public function returnLoan(int $borrowId): void
    {
        $loan = BorrowHistory::where('id', $borrowId)
            ->where('user_id', auth()->id())
            ->where('book_id', $this->book->id)
            ->active()
            ->first();

        if (! $loan?->markReturned()) {
            $this->feedbackType = 'error';
            $this->feedbackMessage = 'Active borrow record not found.';
            return;
        }

        $this->feedbackType = 'success';
        $this->feedbackMessage = 'Book returned successfully.';
    }

    public function render()
    {
        $activeUserLoans = BorrowHistory::where('user_id', auth()->id())
            ->where('book_id', $this->book->id)
            ->active()
            ->latest('id')
            ->get();

        return view('livewire.book-detail', [
            'activeUserLoans' => $activeUserLoans,
        ]);
    }
}
