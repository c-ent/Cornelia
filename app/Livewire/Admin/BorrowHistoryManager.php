<?php

namespace App\Livewire\Admin;

use App\Exceptions\LoanRefused;
use App\Models\Book;
use App\Models\BorrowHistory;
use App\Models\User;
use Livewire\Component;
use Livewire\WithPagination;

class BorrowHistoryManager extends Component
{
    use WithPagination;

    public string $search = '';
    public string $statusFilter = 'all';
    public string $sortField = 'id';
    public string $sortDirection = 'desc';

    public bool $showFormModal = false;
    public ?int $editingId = null;
    public ?int $user_id = null;
    public ?int $book_id = null;
    public string $borrow_date = '';
    public ?string $return_date = null;

    public ?int $confirmingDeleteId = null;

    public ?string $feedbackMessage = null;
    public string $feedbackType = 'success';

    public function mount(string $statusFilter = 'all'): void
    {
        $this->statusFilter = in_array($statusFilter, ['all', 'borrowed', 'returned'], true) ? $statusFilter : 'all';
        $this->borrow_date = now()->toDateString();
    }

    public function updatingSearch(): void
    {
        $this->resetPage();
    }

    public function setStatusFilter(string $status): void
    {
        $this->statusFilter = in_array($status, ['all', 'borrowed', 'returned'], true) ? $status : 'all';
        $this->resetPage();
    }

    public function sortBy(string $field): void
    {
        $allowed = ['id', 'borrow_date', 'return_date'];
        if (! in_array($field, $allowed, true)) {
            return;
        }

        if ($this->sortField === $field) {
            $this->sortDirection = $this->sortDirection === 'asc' ? 'desc' : 'asc';
        } else {
            $this->sortField = $field;
            $this->sortDirection = 'asc';
        }
    }

    public function openCreateModal(): void
    {
        $this->resetForm();
        $this->showFormModal = true;
    }

    public function openEditModal(int $id): void
    {
        $record = BorrowHistory::findOrFail($id);
        $this->editingId = $record->id;
        $this->user_id = (int) $record->user_id;
        $this->book_id = (int) $record->book_id;
        $this->borrow_date = (string) $record->borrow_date;
        $this->return_date = $record->return_date ? (string) $record->return_date : null;
        $this->resetValidation();
        $this->showFormModal = true;
    }

    public function save(): void
    {
        $validated = $this->validate([
            'user_id' => ['required', 'exists:users,id'],
            'book_id' => ['required', 'exists:books,id'],
            'borrow_date' => ['required', 'date'],
            'return_date' => ['nullable', 'date'],
        ]);

        $loan = $this->editingId ? BorrowHistory::findOrFail($this->editingId) : new BorrowHistory();
        $loan->fill(['return_date' => $validated['return_date'] ?: null] + $validated);

        try {
            $loan->saveWithinStock();
        } catch (LoanRefused $e) {
            $this->feedbackType = 'error';
            $this->feedbackMessage = $e->getMessage();
            $this->showFormModal = false;
            return;
        }

        $this->feedbackType = 'success';
        $this->feedbackMessage = $this->editingId ? 'Borrow record updated successfully.' : 'Borrow record created successfully.';
        $this->showFormModal = false;
        $this->resetForm();
    }

    public function markReturned(int $id): void
    {
        $record = BorrowHistory::findOrFail($id);
        if (! $record->markReturned()) {
            return;
        }

        $this->feedbackType = 'success';
        $this->feedbackMessage = "Record #{$record->id} marked as returned.";
    }

    public function confirmDelete(int $id): void
    {
        $this->confirmingDeleteId = $id;
    }

    public function deleteRecord(): void
    {
        if ($this->confirmingDeleteId) {
            BorrowHistory::where('id', $this->confirmingDeleteId)->delete();
            $this->feedbackType = 'success';
            $this->feedbackMessage = 'Borrow record deleted.';
        }

        $this->confirmingDeleteId = null;
    }

    public function cancelDelete(): void
    {
        $this->confirmingDeleteId = null;
    }

    private function resetForm(): void
    {
        $this->editingId = null;
        $this->user_id = null;
        $this->book_id = null;
        $this->borrow_date = now()->toDateString();
        $this->return_date = null;
        $this->resetValidation();
    }

    public function render()
    {
        $query = BorrowHistory::with(['user', 'book']);

        if ($this->statusFilter === 'borrowed') {
            $query->active();
        } elseif ($this->statusFilter === 'returned') {
            $query->returned();
        }

        if ($this->search !== '') {
            $term = '%' . trim($this->search) . '%';
            $query->where(function ($q) use ($term) {
                $q->where('id', 'like', $term)
                    ->orWhereHas('user', fn ($uq) => $uq->where('name', 'like', $term)->orWhere('email', 'like', $term))
                    ->orWhereHas('book', fn ($bq) => $bq->where('title', 'like', $term)->orWhere('author', 'like', $term));
            });
        }

        $records = $query->orderBy($this->sortField, $this->sortDirection)->paginate(15);

        return view('livewire.admin.borrow-history-manager', [
            'records' => $records,
            'totalCount' => BorrowHistory::count(),
            'allUsers' => User::orderBy('name')->get(['id', 'name', 'email']),
            'allBooks' => Book::withCount('activeLoans')->orderBy('title')->get(),
        ]);
    }
}
