<div>
    @php
        $available = $book->available;
        $isAvailable = $available > 0;
        $variant = $book->id % 6;
    @endphp

    <div class="mb-6">
        <a href="{{ route('books') }}" wire:navigate class="group cn-btn cn-btn-secondary cn-btn-sm cn-btn-pill">
            <span>Back to Catalog</span>
            <span class="cn-btn-circle"><i class="ph-light ph-arrow-left" aria-hidden="true"></i></span>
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

    <section class="cn-card" data-reveal>
        <div class="cn-card-core">
            <div class="grid grid-cols-1 items-start gap-8 md:grid-cols-12">
                <div class="md:col-span-4 lg:col-span-3">
                    <div class="cn-book-edition cn-book-edition--{{ $variant }} mb-0 max-w-[260px]">
                        <div class="cn-book-edition-top">
                            <span class="cn-book-edition-id tabular-nums">#{{ str_pad((string) $book->id, 3, '0', STR_PAD_LEFT) }}</span>
                            <span class="cn-badge {{ $isAvailable ? 'cn-badge-success' : 'cn-badge-neutral' }}">
                                {{ $isAvailable ? $available . ' left' : 'Out' }}
                            </span>
                        </div>
                        <div class="cn-book-edition-title text-[1.45rem]">{{ $book->title }}</div>
                        <div class="cn-book-edition-author">{{ $book->author }}</div>
                    </div>
                </div>

                <div class="md:col-span-8 lg:col-span-9">
                    <div class="mb-3 flex flex-wrap items-center gap-2">
                        <span class="cn-badge {{ $isAvailable ? 'cn-badge-success' : 'cn-badge-danger' }}">
                            {{ $isAvailable ? $available . ' ' . ($available === 1 ? 'copy' : 'copies') . ' available' : 'Out of stock' }}
                        </span>
                        <span class="cn-badge cn-badge-neutral font-mono tabular-nums">ISBN {{ $book->isbn }}</span>
                    </div>

                    <h1 class="cn-page-title mb-2">{{ $book->title }}</h1>
                    <p class="cn-page-subtitle mb-7 text-base">by <strong class="font-semibold text-[var(--cn-text)]">{{ $book->author }}</strong></p>

                    <div class="cn-synopsis-well mb-7">
                        <h2 class="cn-detail-label mb-2">Synopsis</h2>
                        <p class="mb-0 text-[var(--cn-text-secondary)]">{{ $book->description ?: 'No description provided for this title.' }}</p>
                    </div>

                    <div class="cn-detail-grid mb-7">
                        <div class="cn-detail-item">
                            <div class="cn-detail-label">Catalog ID</div>
                            <div class="cn-detail-value font-mono tabular-nums">#{{ $book->id }}</div>
                        </div>
                        <div class="cn-detail-item">
                            <div class="cn-detail-label">ISBN</div>
                            <div class="cn-detail-value font-mono tabular-nums">{{ $book->isbn }}</div>
                        </div>
                        <div class="cn-detail-item">
                            <div class="cn-detail-label">Available Copies</div>
                            <div class="cn-detail-value tabular-nums">{{ $available }}</div>
                        </div>
                    </div>

                    <div class="flex flex-wrap items-center gap-3">
                        <button
                            type="button"
                            wire:click="borrow"
                            wire:loading.attr="disabled"
                            class="group cn-btn cn-btn-primary cn-btn-pill disabled:cursor-not-allowed disabled:opacity-50"
                            @if(! $isAvailable) disabled @endif
                        >
                            <span wire:loading.remove wire:target="borrow">{{ $isAvailable ? 'Borrow This Book' : 'Currently Unavailable' }}</span>
                            <span wire:loading wire:target="borrow">Borrowing...</span>
                            <span class="cn-btn-circle"><i class="ph-light ph-book-bookmark" aria-hidden="true"></i></span>
                        </button>

                        @foreach ($activeUserLoans as $loan)
                            <button
                                type="button"
                                wire:click="returnLoan({{ $loan->id }})"
                                wire:loading.attr="disabled"
                                class="group cn-btn cn-btn-secondary cn-btn-pill"
                            >
                                <span>Return Active Loan (#{{ $loan->id }})</span>
                                <span class="cn-btn-circle"><i class="ph-light ph-arrow-u-up-left" aria-hidden="true"></i></span>
                            </button>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>
    </section>
</div>
