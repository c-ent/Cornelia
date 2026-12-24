<div>
    <div class="cn-page-header" data-reveal>
        <div>
            <span class="cn-eyebrow">Catalog Administration</span>
            <h1 class="cn-page-title">Book Inventory</h1>
            <p class="cn-page-subtitle">Add, edit, and monitor {{ $totalCount }} titles across the library catalog.</p>
        </div>
        <button type="button" wire:click="openCreateModal" class="group cn-btn cn-btn-primary cn-btn-pill">
            <span>Add Book</span>
            <span class="cn-btn-circle"><i class="ph-light ph-plus" aria-hidden="true"></i></span>
        </button>
    </div>

    @if ($feedbackMessage)
        <div
            x-data="{ show: true }"
            x-show="show"
            x-transition
            class="cn-alert cn-alert-success flex items-center justify-between"
            role="status"
        >
            <div class="flex items-center gap-2.5">
                <i class="ph-light ph-check-circle text-lg" aria-hidden="true"></i>
                <span>{{ $feedbackMessage }}</span>
            </div>
            <button type="button" x-on:click="show = false" class="text-current opacity-60 hover:opacity-100" aria-label="Dismiss">
                <i class="ph-light ph-x text-base"></i>
            </button>
        </div>
    @endif

    <section class="cn-card" data-reveal data-reveal-delay="1">
        <div class="cn-card-core">
            <div class="cn-toolbar">
                <div class="cn-search-wrap">
                    <i class="ph-light ph-magnifying-glass cn-search-icon" aria-hidden="true"></i>
                    <input
                        type="search"
                        wire:model.live.debounce.250ms="search"
                        class="cn-search-input"
                        placeholder="Search by title, author, or ISBN..."
                        aria-label="Search book inventory"
                        data-filter-input
                    >
                </div>
            </div>

            @if ($books->isEmpty())
                <div class="cn-empty">
                    <i class="ph-light ph-books" aria-hidden="true"></i>
                    <p class="cn-empty-title">{{ $search !== '' ? 'No matching books' : 'No books in inventory' }}</p>
                    @if ($search === '')
                        <p class="mb-4 text-sm">Add your first book to start building the catalog.</p>
                        <button type="button" wire:click="openCreateModal" class="group cn-btn cn-btn-primary cn-btn-sm cn-btn-pill">
                            <span>Add Book</span>
                            <span class="cn-btn-circle"><i class="ph-light ph-plus" aria-hidden="true"></i></span>
                        </button>
                    @endif
                </div>
            @else
                <div class="cn-table-wrap" wire:loading.class="opacity-60 transition-opacity">
                    <table class="cn-table">
                        <thead>
                            <tr>
                                <th wire:click="sortBy('id')" class="cursor-pointer select-none">ID @if($sortField === 'id') <i class="ph-light ph-caret-{{ $sortDirection === 'asc' ? 'up' : 'down' }} text-xs"></i> @endif</th>
                                <th wire:click="sortBy('title')" class="cursor-pointer select-none">Title @if($sortField === 'title') <i class="ph-light ph-caret-{{ $sortDirection === 'asc' ? 'up' : 'down' }} text-xs"></i> @endif</th>
                                <th wire:click="sortBy('author')" class="cursor-pointer select-none">Author @if($sortField === 'author') <i class="ph-light ph-caret-{{ $sortDirection === 'asc' ? 'up' : 'down' }} text-xs"></i> @endif</th>
                                <th>Description</th>
                                <th wire:click="sortBy('isbn')" class="cursor-pointer select-none">ISBN @if($sortField === 'isbn') <i class="ph-light ph-caret-{{ $sortDirection === 'asc' ? 'up' : 'down' }} text-xs"></i> @endif</th>
                                <th wire:click="sortBy('copies')" class="cursor-pointer select-none">Available / owned @if($sortField === 'copies') <i class="ph-light ph-caret-{{ $sortDirection === 'asc' ? 'up' : 'down' }} text-xs"></i> @endif</th>
                                <th class="text-right">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($books as $book)
                                <tr wire:key="manage-book-{{ $book->id }}">
                                    <td class="font-mono text-xs font-medium tabular-nums">#{{ $book->id }}</td>
                                    <td class="font-semibold">{{ $book->title }}</td>
                                    <td class="text-[var(--cn-text-secondary)]">{{ $book->author }}</td>
                                    <td class="cn-cell-truncate text-[var(--cn-text-secondary)]" title="{{ $book->description }}">{{ $book->description }}</td>
                                    <td class="font-mono text-xs tabular-nums">{{ $book->isbn }}</td>
                                    <td>
                                        <span class="cn-badge tabular-nums {{ $book->available > 0 ? 'cn-badge-success' : 'cn-badge-danger' }}">
                                            {{ $book->available }} / {{ $book->copies }}
                                        </span>
                                    </td>
                                    <td class="text-right">
                                        <div class="cn-actions">
                                            <a href="{{ route('book.details', $book->id) }}" wire:navigate class="cn-icon-btn" title="View book" aria-label="View {{ $book->title }}">
                                                <i class="ph-light ph-eye" aria-hidden="true"></i>
                                            </a>
                                            <button type="button" wire:click="openEditModal({{ $book->id }})" class="cn-icon-btn" title="Edit book" aria-label="Edit {{ $book->title }}">
                                                <i class="ph-light ph-pencil-simple" aria-hidden="true"></i>
                                            </button>
                                            <button type="button" wire:click="confirmDelete({{ $book->id }})" class="cn-icon-btn cn-icon-btn--danger" title="Delete book" aria-label="Delete {{ $book->title }}">
                                                <i class="ph-light ph-trash" aria-hidden="true"></i>
                                            </button>
                                        </div>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                @if ($books->hasPages())
                    <div class="mt-6">
                        {{ $books->links() }}
                    </div>
                @endif
            @endif
        </div>
    </section>

    @if ($showFormModal)
        <div
            x-data
            x-on:keydown.escape.window="$wire.set('showFormModal', false)"
            class="cn-modal-backdrop"
            role="dialog"
            aria-modal="true"
            aria-labelledby="bookFormModalTitle"
        >
            <div class="cn-modal-panel max-w-xl">
                <div class="cn-modal-header">
                    <h2 id="bookFormModalTitle" class="cn-card-title">{{ $editingBookId ? 'Edit Book' : 'Add New Book' }}</h2>
                    <button type="button" wire:click="$set('showFormModal', false)" class="cn-icon-btn" aria-label="Close">
                        <i class="ph-light ph-x"></i>
                    </button>
                </div>

                <form wire:submit="save" class="space-y-4">
                    <div>
                        <label for="bookTitle" class="cn-label">Title</label>
                        <input id="bookTitle" type="text" wire:model="title" class="cn-input" required>
                        @error('title') <span class="cn-field-error">{{ $message }}</span> @enderror
                    </div>

                    <div>
                        <label for="bookAuthor" class="cn-label">Author</label>
                        <input id="bookAuthor" type="text" wire:model="author" class="cn-input" required>
                        @error('author') <span class="cn-field-error">{{ $message }}</span> @enderror
                    </div>

                    <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
                        <div>
                            <label for="bookIsbn" class="cn-label">ISBN</label>
                            <input id="bookIsbn" type="number" wire:model="isbn" class="cn-input font-mono tabular-nums" required>
                            @error('isbn') <span class="cn-field-error">{{ $message }}</span> @enderror
                        </div>
                        <div>
                            <label for="bookCopies" class="cn-label">Copies owned</label>
                            <input id="bookCopies" type="number" min="0" wire:model="copies" class="cn-input tabular-nums" required>
                            @error('copies') <span class="cn-field-error">{{ $message }}</span> @enderror
                        </div>
                    </div>

                    <div>
                        <label for="bookDescription" class="cn-label">Description</label>
                        <textarea id="bookDescription" rows="3" wire:model="description" class="cn-textarea" required></textarea>
                        @error('description') <span class="cn-field-error">{{ $message }}</span> @enderror
                    </div>

                    <div class="cn-modal-footer">
                        <button type="button" wire:click="$set('showFormModal', false)" class="cn-btn cn-btn-secondary cn-btn-sm">Cancel</button>
                        <button type="submit" class="cn-btn cn-btn-primary cn-btn-sm">
                            <span wire:loading.remove wire:target="save">{{ $editingBookId ? 'Save Changes' : 'Create Book' }}</span>
                            <span wire:loading wire:target="save">Saving...</span>
                        </button>
                    </div>
                </form>
            </div>
        </div>
    @endif

    @if ($confirmingDeleteId)
        <div
            x-data
            x-on:keydown.escape.window="$wire.cancelDelete()"
            class="cn-modal-backdrop"
            role="dialog"
            aria-modal="true"
            aria-labelledby="deleteBookTitle"
        >
            <div class="cn-modal-panel max-w-md">
                <div class="cn-modal-header">
                    <h2 id="deleteBookTitle" class="cn-card-title">Confirm deletion</h2>
                    <button type="button" wire:click="cancelDelete" class="cn-icon-btn" aria-label="Close">
                        <i class="ph-light ph-x"></i>
                    </button>
                </div>
                <p class="mb-0 text-sm text-[var(--cn-text-secondary)]">
                    Are you sure you want to delete <strong>"{{ $confirmingDeleteTitle }}"</strong> from the catalog? This action cannot be undone.
                </p>
                <div class="cn-modal-footer">
                    <button type="button" wire:click="cancelDelete" class="cn-btn cn-btn-secondary cn-btn-sm">Cancel</button>
                    <button type="button" wire:click="deleteBook" class="cn-btn cn-btn-return cn-btn-sm">Delete</button>
                </div>
            </div>
        </div>
    @endif
</div>
