<div>
    <div class="cn-page-header" data-reveal>
        <div>
            <span class="cn-eyebrow">Circulation Log</span>
            <h1 class="cn-page-title">Borrow Records</h1>
            <p class="cn-page-subtitle">Track {{ $totalCount }} circulation records across all borrowers and titles.</p>
        </div>
        <button type="button" wire:click="openCreateModal" class="group cn-btn cn-btn-primary cn-btn-pill">
            <span>Record Borrow</span>
            <span class="cn-btn-circle"><i class="ph-light ph-plus" aria-hidden="true"></i></span>
        </button>
    </div>

    @if ($feedbackMessage)
        <div
            x-data="{ show: true }"
            x-show="show"
            x-transition
            class="cn-alert {{ $feedbackType === 'success' ? 'cn-alert-success' : 'cn-alert-danger' }} flex items-center justify-between"
            role="status"
        >
            <div class="flex items-center gap-2.5">
                <i class="ph-light {{ $feedbackType === 'success' ? 'ph-check-circle' : 'ph-warning-circle' }} text-lg" aria-hidden="true"></i>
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
                        placeholder="Search by borrower or book title..."
                        aria-label="Search borrow records"
                        data-filter-input
                    >
                </div>

                <div class="cn-filter-pills" role="group" aria-label="Filter by status">
                    <button type="button" wire:click="setStatusFilter('all')" class="cn-filter-pill {{ $statusFilter === 'all' ? 'is-active' : '' }}">All</button>
                    <button type="button" wire:click="setStatusFilter('borrowed')" class="cn-filter-pill {{ $statusFilter === 'borrowed' ? 'is-active' : '' }}">Borrowed</button>
                    <button type="button" wire:click="setStatusFilter('returned')" class="cn-filter-pill {{ $statusFilter === 'returned' ? 'is-active' : '' }}">Returned</button>
                </div>
            </div>

            @if ($records->isEmpty())
                <div class="cn-empty">
                    <i class="ph-light ph-calendar-blank" aria-hidden="true"></i>
                    <p class="cn-empty-title">No borrow records found</p>
                </div>
            @else
                <div class="cn-table-wrap" wire:loading.class="opacity-60 transition-opacity">
                    <table class="cn-table">
                        <thead>
                            <tr>
                                <th wire:click="sortBy('id')" class="cursor-pointer select-none">ID @if($sortField === 'id') <i class="ph-light ph-caret-{{ $sortDirection === 'asc' ? 'up' : 'down' }} text-xs"></i> @endif</th>
                                <th>Borrower</th>
                                <th>Book</th>
                                <th wire:click="sortBy('borrow_date')" class="cursor-pointer select-none">Borrowed @if($sortField === 'borrow_date') <i class="ph-light ph-caret-{{ $sortDirection === 'asc' ? 'up' : 'down' }} text-xs"></i> @endif</th>
                                <th wire:click="sortBy('return_date')" class="cursor-pointer select-none">Returned @if($sortField === 'return_date') <i class="ph-light ph-caret-{{ $sortDirection === 'asc' ? 'up' : 'down' }} text-xs"></i> @endif</th>
                                <th wire:click="sortBy('borrow_status')" class="cursor-pointer select-none">Status @if($sortField === 'borrow_status') <i class="ph-light ph-caret-{{ $sortDirection === 'asc' ? 'up' : 'down' }} text-xs"></i> @endif</th>
                                <th class="text-right">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($records as $record)
                                @php
                                    $isReturned = strtolower((string) $record->borrow_status) === 'returned' || !empty($record->return_date);
                                @endphp
                                <tr wire:key="bbh-record-{{ $record->id }}">
                                    <td class="font-mono text-xs font-medium tabular-nums">#{{ $record->id }}</td>
                                    <td>{{ $record->user->name ?? 'Unknown' }}</td>
                                    <td class="font-semibold">{{ $record->book->title ?? 'Book #' . $record->book_id }}</td>
                                    <td class="font-mono text-xs tabular-nums">{{ $record->borrow_date }}</td>
                                    <td class="font-mono text-xs tabular-nums">{{ $record->return_date ?? '—' }}</td>
                                    <td>
                                        <span class="cn-badge {{ $isReturned ? 'cn-badge-success' : 'cn-badge-warning' }}">
                                            {{ $isReturned ? 'Returned' : 'Borrowed' }}
                                        </span>
                                    </td>
                                    <td class="text-right">
                                        <div class="cn-actions">
                                            @if (! $isReturned)
                                                <button type="button" wire:click="markReturned({{ $record->id }})" class="cn-btn-return" title="Mark as returned">
                                                    <i class="ph-light ph-arrow-u-up-left" aria-hidden="true"></i>
                                                    <span>Return</span>
                                                </button>
                                            @endif
                                            <a href="{{ route('bbh.details', $record->id) }}" wire:navigate class="cn-icon-btn" title="View record" aria-label="View record {{ $record->id }}">
                                                <i class="ph-light ph-eye" aria-hidden="true"></i>
                                            </a>
                                            <button type="button" wire:click="openEditModal({{ $record->id }})" class="cn-icon-btn" title="Edit record" aria-label="Edit record {{ $record->id }}">
                                                <i class="ph-light ph-pencil-simple" aria-hidden="true"></i>
                                            </button>
                                            <button type="button" wire:click="confirmDelete({{ $record->id }})" class="cn-icon-btn cn-icon-btn--danger" title="Delete record" aria-label="Delete record {{ $record->id }}">
                                                <i class="ph-light ph-trash" aria-hidden="true"></i>
                                            </button>
                                        </div>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                @if ($records->hasPages())
                    <div class="mt-6">
                        {{ $records->links() }}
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
            aria-labelledby="bbhFormModalTitle"
        >
            <div class="cn-modal-panel max-w-lg">
                <div class="cn-modal-header">
                    <h2 id="bbhFormModalTitle" class="cn-card-title">{{ $editingId ? 'Edit Borrow Record' : 'Record Borrow' }}</h2>
                    <button type="button" wire:click="$set('showFormModal', false)" class="cn-icon-btn" aria-label="Close">
                        <i class="ph-light ph-x"></i>
                    </button>
                </div>

                <form wire:submit="save" class="space-y-4">
                    <div>
                        <label for="bbhUser" class="cn-label">Borrower</label>
                        <select id="bbhUser" wire:model="user_id" class="cn-select" required>
                            <option value="">Select a borrower...</option>
                            @foreach ($allUsers as $u)
                                <option value="{{ $u->id }}">{{ $u->name }} ({{ $u->email }})</option>
                            @endforeach
                        </select>
                        @error('user_id') <span class="cn-field-error">{{ $message }}</span> @enderror
                    </div>

                    <div>
                        <label for="bbhBook" class="cn-label">Book</label>
                        <select id="bbhBook" wire:model="book_id" class="cn-select" required>
                            <option value="">Select a book...</option>
                            @foreach ($allBooks as $b)
                                <option value="{{ $b->id }}">{{ $b->title }} ({{ $b->copies }} left)</option>
                            @endforeach
                        </select>
                        @error('book_id') <span class="cn-field-error">{{ $message }}</span> @enderror
                    </div>

                    <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
                        <div>
                            <label for="bbhBorrowDate" class="cn-label">Borrow Date</label>
                            <input id="bbhBorrowDate" type="date" wire:model="borrow_date" class="cn-input font-mono tabular-nums" required>
                            @error('borrow_date') <span class="cn-field-error">{{ $message }}</span> @enderror
                        </div>
                        <div>
                            <label for="bbhReturnDate" class="cn-label">Return Date (optional)</label>
                            <input id="bbhReturnDate" type="date" wire:model="return_date" class="cn-input font-mono tabular-nums">
                            @error('return_date') <span class="cn-field-error">{{ $message }}</span> @enderror
                        </div>
                    </div>

                    <div class="cn-modal-footer">
                        <button type="button" wire:click="$set('showFormModal', false)" class="cn-btn cn-btn-secondary cn-btn-sm">Cancel</button>
                        <button type="submit" class="cn-btn cn-btn-primary cn-btn-sm">
                            <span wire:loading.remove wire:target="save">{{ $editingId ? 'Save Changes' : 'Create Record' }}</span>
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
            aria-labelledby="deleteBbhTitle"
        >
            <div class="cn-modal-panel max-w-md">
                <div class="cn-modal-header">
                    <h2 id="deleteBbhTitle" class="cn-card-title">Confirm deletion</h2>
                    <button type="button" wire:click="cancelDelete" class="cn-icon-btn" aria-label="Close">
                        <i class="ph-light ph-x"></i>
                    </button>
                </div>
                <p class="mb-0 text-sm text-[var(--cn-text-secondary)]">
                    Are you sure you want to delete borrow record <strong>#{{ $confirmingDeleteId }}</strong>? This action cannot be undone.
                </p>
                <div class="cn-modal-footer">
                    <button type="button" wire:click="cancelDelete" class="cn-btn cn-btn-secondary cn-btn-sm">Cancel</button>
                    <button type="button" wire:click="deleteRecord" class="cn-btn cn-btn-return cn-btn-sm">Delete</button>
                </div>
            </div>
        </div>
    @endif
</div>
