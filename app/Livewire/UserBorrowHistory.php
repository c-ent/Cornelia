<?php

namespace App\Livewire;

use App\Models\Book;
use App\Models\BorrowHistory;
use Livewire\Component;

class UserBorrowHistory extends Component
{
    public string $search = '';
    public string $status = 'all';
    public ?string $feedbackMessage = null;
    public ?string $feedbackType = null;

    public function setStatus(string $status): void
    {
        $this->status = in_array($status, ['all', 'borrowed', 'returned'], true) ? $status : 'all';
    }

    public function returnLoan(int $borrowId): void
    {
        $loan = BorrowHistory::with('book')
            ->where('id', $borrowId)
            ->where('user_id', auth()->id())
            ->active()
            ->first();

        if (! $loan?->markReturned()) {
            $this->feedbackType = 'error';
            $this->feedbackMessage = 'Active loan not found.';
            return;
        }

        $this->feedbackType = 'success';
        $this->feedbackMessage = 'Book returned successfully.';
    }

    public function render()
    {
        $userId = auth()->id();

        $baseQuery = BorrowHistory::with('book')->where('user_id', $userId);

        if ($this->search !== '') {
            $term = '%' . trim($this->search) . '%';
            $baseQuery->whereHas('book', function ($q) use ($term) {
                $q->where('title', 'like', $term)
                    ->orWhere('author', 'like', $term);
            });
        }

        $borrowedBooks = (clone $baseQuery)
            ->active()
            ->latest('id')
            ->get();

        $returnedBooks = (clone $baseQuery)
            ->returned()
            ->latest('id')
            ->get();

        return view('livewire.user-borrow-history', [
            'borrowedBooks' => $borrowedBooks,
            'returnedBooks' => $returnedBooks,
        ]);
    }
}
