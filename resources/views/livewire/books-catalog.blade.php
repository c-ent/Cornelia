<div>
    <div class="cn-page-header" data-reveal>
        <div>
            <span class="cn-eyebrow">Collection</span>
            <h1 class="cn-page-title">Books Catalog</h1>
            <p class="cn-page-subtitle">Browse {{ $totalCount }} titles in the collection and select any volume to view details or borrow.</p>
        </div>
        <a href="{{ route('borrow.history') }}" wire:navigate class="group cn-btn cn-btn-secondary cn-btn-pill">
            <span>My Borrowing History</span>
            <span class="cn-btn-circle"><i class="ph-light ph-clock-counter-clockwise" aria-hidden="true"></i></span>
        </a>
    </div>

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
                        aria-label="Search books"
                        data-filter-input
                    >
                </div>

                <div class="cn-filter-pills" role="group" aria-label="Filter by availability">
                    <button type="button" wire:click="setAvailability('all')" class="cn-filter-pill {{ $availability === 'all' ? 'is-active' : '' }}">All ({{ $totalCount }})</button>
                    <button type="button" wire:click="setAvailability('available')" class="cn-filter-pill {{ $availability === 'available' ? 'is-active' : '' }}">Available</button>
                    <button type="button" wire:click="setAvailability('unavailable')" class="cn-filter-pill {{ $availability === 'unavailable' ? 'is-active' : '' }}">Out of stock</button>
                </div>
            </div>

            @if ($books->isEmpty())
                <div class="cn-empty">
                    <i class="ph-light ph-book-open" aria-hidden="true"></i>
                    <p class="cn-empty-title">{{ $search !== '' || $availability !== 'all' ? 'No matching books found' : 'No books in the catalog yet' }}</p>
                    <p class="mb-0 text-sm">
                        {{ $search !== '' || $availability !== 'all' ? 'Try adjusting your search terms or availability filter.' : 'Check back later once librarians add titles to the collection.' }}
                    </p>
                </div>
            @else
                <div class="cn-book-grid" wire:loading.class="opacity-60 transition-opacity">
                    @foreach ($books as $book)
                        @php
                            $isAvailable = (int) $book->copies > 0;
                            $variant = $book->id % 6;
                        @endphp
                        <a
                            href="{{ route('book.view', $book->id) }}"
                            wire:navigate
                            wire:key="catalog-book-{{ $book->id }}"
                            class="cn-book-card"
                        >
                            <div class="cn-book-card-inner">
                                <div class="cn-book-edition cn-book-edition--{{ $variant }}">
                                    <div class="cn-book-edition-top">
                                        <span class="cn-book-edition-id tabular-nums">#{{ str_pad((string) $book->id, 3, '0', STR_PAD_LEFT) }}</span>
                                        <span class="cn-badge {{ $isAvailable ? 'cn-badge-success' : 'cn-badge-neutral' }}">
                                            {{ $isAvailable ? $book->copies . ' left' : 'Out' }}
                                        </span>
                                    </div>
                                    <div class="cn-book-edition-title">{{ $book->title }}</div>
                                    <div class="cn-book-edition-author">{{ $book->author }}</div>
                                </div>

                                <h2 class="cn-book-card-title">{{ $book->title }}</h2>
                                <p class="cn-book-card-author">{{ $book->author }}</p>
                                <div class="mt-3 flex items-center justify-between border-t border-[var(--cn-border)] pt-2.5 text-[0.72rem] text-[var(--cn-text-muted)] tabular-nums">
                                    <span class="font-mono">ISBN {{ $book->isbn }}</span>
                                    <span class="inline-flex items-center gap-1 font-semibold text-[var(--cn-green-700)]">
                                        <span>View</span>
                                        <i class="ph-light ph-arrow-up-right" aria-hidden="true"></i>
                                    </span>
                                </div>
                            </div>
                        </a>
                    @endforeach
                </div>

                @if ($books->hasPages())
                    <div class="mt-8">
                        {{ $books->links() }}
                    </div>
                @endif
            @endif
        </div>
    </section>
</div>
