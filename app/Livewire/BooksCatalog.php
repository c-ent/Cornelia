<?php

namespace App\Livewire;

use App\Models\Book;
use Livewire\Component;
use Livewire\WithPagination;

class BooksCatalog extends Component
{
    use WithPagination;

    public string $search = '';
    public string $availability = 'all';

    public function updatingSearch(): void
    {
        $this->resetPage();
    }

    public function updatingAvailability(): void
    {
        $this->resetPage();
    }

    public function setAvailability(string $value): void
    {
        $this->availability = in_array($value, ['all', 'available', 'unavailable'], true) ? $value : 'all';
        $this->resetPage();
    }

    public function render()
    {
        $query = Book::query();

        if ($this->search !== '') {
            $term = '%' . trim($this->search) . '%';
            $query->where(function ($q) use ($term) {
                $q->where('title', 'like', $term)
                    ->orWhere('author', 'like', $term)
                    ->orWhere('isbn', 'like', $term);
            });
        }

        if ($this->availability === 'available') {
            $query->where('copies', '>', 0);
        } elseif ($this->availability === 'unavailable') {
            $query->where('copies', '<=', 0);
        }

        $totalCount = Book::count();
        $books = $query->orderBy('title')->paginate(12);

        return view('livewire.books-catalog', [
            'books' => $books,
            'totalCount' => $totalCount,
        ]);
    }
}
