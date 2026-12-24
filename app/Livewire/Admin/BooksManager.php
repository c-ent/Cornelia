<?php

namespace App\Livewire\Admin;

use App\Models\Book;
use App\Models\BorrowHistory;
use Livewire\Component;
use Livewire\WithPagination;

class BooksManager extends Component
{
    use WithPagination;

    public string $search = '';
    public string $sortField = 'id';
    public string $sortDirection = 'asc';

    public bool $showFormModal = false;
    public ?int $editingBookId = null;
    public string $title = '';
    public string $author = '';
    public string $description = '';
    public string $isbn = '';
    public int $copies = 1;

    public ?int $confirmingDeleteId = null;
    public string $confirmingDeleteTitle = '';

    public ?string $feedbackMessage = null;

    public function updatingSearch(): void
    {
        $this->resetPage();
    }

    public function sortBy(string $field): void
    {
        $allowed = ['id', 'title', 'author', 'isbn', 'copies'];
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

    public function openEditModal(int $bookId): void
    {
        $book = Book::findOrFail($bookId);
        $this->editingBookId = $book->id;
        $this->title = (string) $book->title;
        $this->author = (string) $book->author;
        $this->description = (string) $book->description;
        $this->isbn = (string) $book->isbn;
        $this->copies = (int) $book->copies;
        $this->resetValidation();
        $this->showFormModal = true;
    }

    public function save(): void
    {
        $validated = $this->validate([
            'title' => ['required', 'string', 'max:255'],
            'author' => ['required', 'string', 'max:255'],
            'description' => ['required', 'string'],
            'isbn' => ['required', 'integer'],
            // Cannot own fewer copies than are out on loan.
            'copies' => ['required', 'integer', 'min:'.($this->editingBookId ? BorrowHistory::active()->where('book_id', $this->editingBookId)->count() : 0)],
        ]);

        if ($this->editingBookId) {
            $book = Book::findOrFail($this->editingBookId);
            $book->update($validated);
            $this->feedbackMessage = 'Book updated successfully.';
        } else {
            Book::create($validated);
            $this->feedbackMessage = 'Book created successfully.';
        }

        $this->showFormModal = false;
        $this->resetForm();
    }

    public function confirmDelete(int $bookId): void
    {
        $book = Book::findOrFail($bookId);
        $this->confirmingDeleteId = $book->id;
        $this->confirmingDeleteTitle = (string) $book->title;
    }

    public function deleteBook(): void
    {
        if ($this->confirmingDeleteId) {
            Book::where('id', $this->confirmingDeleteId)->delete();
            $this->feedbackMessage = 'Book removed from catalog.';
        }

        $this->confirmingDeleteId = null;
        $this->confirmingDeleteTitle = '';
    }

    public function cancelDelete(): void
    {
        $this->confirmingDeleteId = null;
        $this->confirmingDeleteTitle = '';
    }

    private function resetForm(): void
    {
        $this->editingBookId = null;
        $this->title = '';
        $this->author = '';
        $this->description = '';
        $this->isbn = '';
        $this->copies = 1;
        $this->resetValidation();
    }

    public function render()
    {
        $query = Book::withCount('activeLoans');

        if ($this->search !== '') {
            $term = '%' . trim($this->search) . '%';
            $query->where(function ($q) use ($term) {
                $q->where('id', 'like', $term)
                    ->orWhere('title', 'like', $term)
                    ->orWhere('author', 'like', $term)
                    ->orWhere('isbn', 'like', $term);
            });
        }

        $books = $query->orderBy($this->sortField, $this->sortDirection)->paginate(15);
        $totalCount = Book::count();

        return view('livewire.admin.books-manager', [
            'books' => $books,
            'totalCount' => $totalCount,
        ]);
    }
}
