<div>
    <div class="cn-page-header" data-reveal>
        <div>
            <span class="cn-eyebrow">Circulation</span>
            <h1 class="cn-page-title">My Borrowing History</h1>
            <p class="cn-page-subtitle">Manage your active loans and review previously returned books.</p>
        </div>
        <a href="{{ route('books') }}" wire:navigate class="group cn-btn cn-btn-primary cn-btn-pill">
            <span>Browse Catalog</span>
            <span class="cn-btn-circle"><i class="ph-light ph-arrow-up-right" aria-hidden="true"></i></span>
        </a>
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

    <div class="cn-card mb-6" data-reveal data-reveal-delay="1">
        <div class="cn-card-core !py-4">
            <div class="cn-toolbar mb-0">
                <div class="cn-search-wrap">
                    <i class="ph-light ph-magnifying-glass cn-search-icon" aria-hidden="true"></i>
                    <input
                        type="search"
                        wire:model.live.debounce.250ms="search"
                        class="cn-search-input"
                        placeholder="Filter by book title or author..."
                        aria-label="Filter borrowing history"
                        data-filter-input
                    >
                </div>

                <div class="cn-filter-pills" role="group" aria-label="Filter by loan status">
                    <button type="button" wire:click="setStatus('all')" class="cn-filter-pill {{ $status === 'all' ? 'is-active' : '' }}">All</button>
                    <button type="button" wire:click="setStatus('borrowed')" class="cn-filter-pill {{ $status === 'borrowed' ? 'is-active' : '' }}">Borrowed ({{ $borrowedBooks->count() }})</button>
                    <button type="button" wire:click="setStatus('returned')" class="cn-filter-pill {{ $status === 'returned' ? 'is-active' : '' }}">Returned ({{ $returnedBooks->count() }})</button>
                </div>
            </div>
        </div>
    </div>

    @if ($status === 'all' || $status === 'borrowed')
        <section class="cn-card" data-reveal data-reveal-delay="2">
            <div class="cn-card-core">
                <div class="cn-card-header">
                    <h2 class="cn-card-title">Currently Borrowed ({{ $borrowedBooks->count() }})</h2>
                </div>

                @if ($borrowedBooks->isEmpty())
                    <div class="cn-empty">
                        <i class="ph-light ph-notebook" aria-hidden="true"></i>
                        <p class="cn-empty-title">No active borrowings</p>
                        <p class="mb-0 text-sm">Books you borrow from the catalog will appear here until returned.</p>
                    </div>
                @else
                    <div class="cn-table-wrap">
                        <table class="cn-table">
                            <thead>
                                <tr>
                                    <th>ID</th>
                                    <th>Title</th>
                                    <th>Author</th>
                                    <th>Description</th>
                                    <th>Borrowed Date</th>
                                    <th class="text-right">Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($borrowedBooks as $borrowedBook)
                                    <tr wire:key="borrowed-{{ $borrowedBook->id }}">
                                        <td class="font-mono text-xs font-medium tabular-nums">#{{ $borrowedBook->id }}</td>
                                        <td class="font-semibold">{{ $borrowedBook->book->title ?? 'Unknown' }}</td>
                                        <td class="text-[var(--cn-text-secondary)]">{{ $borrowedBook->book->author ?? '—' }}</td>
                                        <td class="cn-cell-truncate text-[var(--cn-text-secondary)]" title="{{ $borrowedBook->book->description ?? '' }}">{{ $borrowedBook->book->description ?? '—' }}</td>
                                        <td class="font-mono text-xs tabular-nums">{{ $borrowedBook->borrow_date }}</td>
                                        <td class="text-right">
                                            <button
                                                type="button"
                                                wire:click="returnLoan({{ $borrowedBook->id }})"
                                                wire:loading.attr="disabled"
                                                class="cn-btn-return"
                                            >
                                                <i class="ph-light ph-arrow-u-up-left" aria-hidden="true"></i>
                                                <span>Return</span>
                                            </button>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @endif
            </div>
        </section>
    @endif

    @if ($status === 'all' || $status === 'returned')
        <section class="cn-card" data-reveal data-reveal-delay="3">
            <div class="cn-card-core">
                <div class="cn-card-header">
                    <h2 class="cn-card-title">Returned Books ({{ $returnedBooks->count() }})</h2>
                </div>

                @if ($returnedBooks->isEmpty())
                    <div class="cn-empty">
                        <i class="ph-light ph-archive" aria-hidden="true"></i>
                        <p class="cn-empty-title">No returned books yet</p>
                        <p class="mb-0 text-sm">Completed loans will be archived here for your reference.</p>
                    </div>
                @else
                    <div class="cn-table-wrap">
                        <table class="cn-table">
                            <thead>
                                <tr>
                                    <th>ID</th>
                                    <th>Title</th>
                                    <th>Author</th>
                                    <th>Borrowed Date</th>
                                    <th>Returned Date</th>
                                    <th>Status</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($returnedBooks as $returnedBook)
                                    <tr wire:key="returned-{{ $returnedBook->id }}">
                                        <td class="font-mono text-xs font-medium tabular-nums">#{{ $returnedBook->id }}</td>
                                        <td class="font-semibold">{{ $returnedBook->book->title ?? 'Unknown' }}</td>
                                        <td class="text-[var(--cn-text-secondary)]">{{ $returnedBook->book->author ?? '—' }}</td>
                                        <td class="font-mono text-xs tabular-nums">{{ $returnedBook->borrow_date }}</td>
                                        <td class="font-mono text-xs tabular-nums">{{ $returnedBook->return_date }}</td>
                                        <td>
                                            <span class="cn-badge cn-badge-success">Returned</span>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @endif
            </div>
        </section>
    @endif
</div>
