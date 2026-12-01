@extends('layouts.guest')
@section('title', 'Cornelia — Library Catalog & Circulation')

@section('content')
@php
    $totalBooks = $totalBooks ?? 0;
    $availableCopies = $availableCopies ?? 0;
    $featuredBooks = $featuredBooks ?? collect();
    $previewBooks = $featuredBooks->take(3);
@endphp

<div x-data="{ mobileNav: false }" class="relative z-[1] min-h-screen flex flex-col">
    {{-- Top Navigation --}}
    <header class="sticky top-0 z-40 border-b border-[var(--cn-border)] bg-[var(--cn-bg)]/90 backdrop-blur-md">
        <div class="mx-auto flex max-w-[1200px] items-center justify-between gap-4 px-6 py-3.5 md:px-10">
            <a href="{{ route('home') }}" class="flex items-center gap-3 text-[var(--cn-text)]">
                <span class="cn-island-mark" aria-hidden="true">
                    <i class="ph-light ph-book-open-text"></i>
                </span>
                <div>
                    <span class="block font-serif text-[1.25rem] font-semibold leading-none tracking-tight text-[var(--cn-forest)]">Cornelia</span>
                    <span class="block text-[10px] font-semibold uppercase tracking-[0.16em] text-[var(--cn-text-muted)]">Library Reading Room</span>
                </div>
            </a>

            <nav class="hidden items-center gap-7 md:flex" aria-label="Landing navigation">
                <a href="#collection" class="text-[0.88rem] font-medium text-[var(--cn-text-secondary)] hover:text-[var(--cn-forest)]">Collection</a>
                <a href="#workflow" class="text-[0.88rem] font-medium text-[var(--cn-text-secondary)] hover:text-[var(--cn-forest)]">How It Works</a>
                <a href="#access" class="text-[0.88rem] font-medium text-[var(--cn-text-secondary)] hover:text-[var(--cn-forest)]">Workspaces</a>
            </nav>

            <div class="hidden items-center gap-2.5 md:flex">
                @auth
                    <a href="{{ route('books') }}" wire:navigate class="cn-btn cn-btn-secondary cn-btn-sm cn-btn-pill">
                        <span>Browse Catalog</span>
                    </a>
                    <a href="/{{ $role }}" wire:navigate class="group cn-btn cn-btn-primary cn-btn-sm cn-btn-pill">
                        <span>Go to Dashboard</span>
                        <span class="cn-btn-circle">
                            <i class="ph-light ph-arrow-up-right" aria-hidden="true"></i>
                        </span>
                    </a>
                @else
                    @if (Route::has('login'))
                        <a href="{{ route('login') }}" wire:navigate class="cn-btn cn-btn-secondary cn-btn-sm cn-btn-pill">
                            <span>Sign In</span>
                        </a>
                    @endif
                    @if (Route::has('register'))
                        <a href="{{ route('register') }}" wire:navigate class="group cn-btn cn-btn-primary cn-btn-sm cn-btn-pill">
                            <span>Create Reader Account</span>
                            <span class="cn-btn-circle">
                                <i class="ph-light ph-arrow-up-right" aria-hidden="true"></i>
                            </span>
                        </a>
                    @endif
                @endauth
            </div>

            <button
                type="button"
                class="cn-island-trigger md:hidden"
                x-on:click="mobileNav = !mobileNav"
                :class="{ 'is-open': mobileNav }"
                :aria-expanded="mobileNav.toString()"
                aria-label="Toggle navigation menu"
            >
                <span class="cn-burger" aria-hidden="true">
                    <span class="cn-burger-line cn-burger-line--top"></span>
                    <span class="cn-burger-line cn-burger-line--bottom"></span>
                </span>
            </button>
        </div>

        {{-- Mobile Menu --}}
        <div
            x-show="mobileNav"
            x-transition
            x-cloak
            class="border-t border-[var(--cn-border)] bg-[var(--cn-bg)] px-6 py-5 md:hidden"
        >
            <nav class="flex flex-col gap-3" aria-label="Mobile navigation">
                <a href="#collection" x-on:click="mobileNav = false" class="py-2 text-[0.95rem] font-medium text-[var(--cn-text)]">Collection</a>
                <a href="#workflow" x-on:click="mobileNav = false" class="py-2 text-[0.95rem] font-medium text-[var(--cn-text)]">How It Works</a>
                <a href="#access" x-on:click="mobileNav = false" class="py-2 text-[0.95rem] font-medium text-[var(--cn-text)]">Workspaces</a>
                <div class="mt-2 grid gap-2.5 border-t border-[var(--cn-border)] pt-4">
                    @auth
                        <a href="/{{ $role }}" wire:navigate class="cn-btn cn-btn-primary cn-btn-pill w-full justify-center">Go to Dashboard</a>
                        <a href="{{ route('books') }}" wire:navigate class="cn-btn cn-btn-secondary cn-btn-pill w-full justify-center">Browse Catalog</a>
                    @else
                        @if (Route::has('login'))
                            <a href="{{ route('login') }}" wire:navigate class="cn-btn cn-btn-primary cn-btn-pill w-full justify-center">Sign In</a>
                        @endif
                        @if (Route::has('register'))
                            <a href="{{ route('register') }}" wire:navigate class="cn-btn cn-btn-secondary cn-btn-pill w-full justify-center">Create Reader Account</a>
                        @endif
                    @endauth
                </div>
            </nav>
        </div>
    </header>

    <main class="flex-1">
        {{-- Section 1: Hero --}}
        <section class="mx-auto flex min-h-[calc(100svh-4.5rem)] max-w-[1200px] items-center px-6 py-14 md:px-10 md:py-20">
            <div class="grid w-full grid-cols-1 items-center gap-12 lg:grid-cols-12 lg:gap-14">
                <div class="lg:col-span-7">
                    <span class="cn-eyebrow">Library Catalog &amp; Circulation</span>
                    <h1 class="font-serif text-[clamp(2.5rem,5.2vw,4.1rem)] font-semibold leading-[1.06] tracking-[-0.03em] text-[var(--cn-forest)]">
                        A library catalog built for readers and staff.
                    </h1>
                    <p class="mt-5 max-w-[56ch] text-[1.05rem] leading-[1.68] text-[var(--cn-text-secondary)]">
                        Search every title by author or ISBN, check live copy counts on the shelf, and record borrows or returns in one click.
                    </p>

                    <div class="mt-8 flex flex-wrap items-center gap-3.5">
                        @auth
                            <a href="{{ route('books') }}" wire:navigate class="group cn-btn cn-btn-primary cn-btn-pill">
                                <span>Browse Books Catalog</span>
                                <span class="cn-btn-circle">
                                    <i class="ph-light ph-arrow-up-right" aria-hidden="true"></i>
                                </span>
                            </a>
                            <a href="/{{ $role }}" wire:navigate class="group cn-btn cn-btn-secondary cn-btn-pill">
                                <span>Open Dashboard</span>
                                <span class="cn-btn-circle">
                                    <i class="ph-light ph-squares-four" aria-hidden="true"></i>
                                </span>
                            </a>
                        @else
                            @if (Route::has('login'))
                                <a href="{{ route('login') }}" wire:navigate class="group cn-btn cn-btn-primary cn-btn-pill">
                                    <span>Sign In to Borrow</span>
                                    <span class="cn-btn-circle">
                                        <i class="ph-light ph-arrow-up-right" aria-hidden="true"></i>
                                    </span>
                                </a>
                            @endif
                            @if (Route::has('register'))
                                <a href="{{ route('register') }}" wire:navigate class="group cn-btn cn-btn-secondary cn-btn-pill">
                                    <span>Create Reader Account</span>
                                    <span class="cn-btn-circle">
                                        <i class="ph-light ph-user-plus" aria-hidden="true"></i>
                                    </span>
                                </a>
                            @endif
                        @endauth
                    </div>

                    <dl class="mt-10 grid max-w-[520px] grid-cols-3 gap-6 border-t border-[var(--cn-border)] pt-6">
                        <div>
                            <dt class="text-[0.72rem] font-semibold uppercase tracking-[0.14em] text-[var(--cn-text-muted)]">Cataloged Titles</dt>
                            <dd class="mt-1 font-serif text-[1.75rem] font-semibold leading-none text-[var(--cn-forest)] tabular-nums">{{ number_format($totalBooks) }}</dd>
                        </div>
                        <div>
                            <dt class="text-[0.72rem] font-semibold uppercase tracking-[0.14em] text-[var(--cn-text-muted)]">Copies on Shelf</dt>
                            <dd class="mt-1 font-serif text-[1.75rem] font-semibold leading-none text-[var(--cn-forest)] tabular-nums">{{ number_format($availableCopies) }}</dd>
                        </div>
                        <div>
                            <dt class="text-[0.72rem] font-semibold uppercase tracking-[0.14em] text-[var(--cn-text-muted)]">Circulation</dt>
                            <dd class="mt-1 font-serif text-[1.75rem] font-semibold leading-none text-[var(--cn-forest)]">Live</dd>
                        </div>
                    </dl>
                </div>

                {{-- Live Shelf Product UI Preview --}}
                <div class="lg:col-span-5">
                    <div class="cn-card">
                        <div class="cn-card-core">
                            <div class="mb-4 flex items-center justify-between border-b border-[var(--cn-border)] pb-3.5">
                                <div>
                                    <span class="block text-[0.68rem] font-semibold uppercase tracking-[0.16em] text-[var(--cn-ochre)]">Reading Room</span>
                                    <h2 class="font-serif text-[1.25rem] font-semibold text-[var(--cn-forest)]">Live Shelf Preview</h2>
                                </div>
                                <span class="cn-badge cn-badge-success">
                                    <span class="h-1.5 w-1.5 rounded-full bg-current"></span>
                                    <span>{{ $availableCopies }} available</span>
                                </span>
                            </div>

                            @if ($previewBooks->isEmpty())
                                <div class="cn-empty py-8">
                                    <i class="ph-light ph-books" aria-hidden="true"></i>
                                    <p class="cn-empty-title">Catalog ready for titles</p>
                                    <p class="mb-0 text-sm">Sign in as a librarian to add books to the reading room.</p>
                                </div>
                            @else
                                <div class="grid gap-3">
                                    @foreach ($previewBooks as $book)
                                        @php
                                            $isAvailable = (int) $book->copies > 0;
                                            $variant = $book->id % 6;
                                        @endphp
                                        <a
                                            href="{{ auth()->check() ? route('book.view', $book->id) : route('login') }}"
                                            wire:navigate
                                            class="group flex items-center gap-3.5 rounded-[var(--cn-radius-md)] border border-[var(--cn-border)] bg-[var(--cn-bg)] p-3 transition hover:-translate-y-0.5 hover:border-[var(--cn-border-strong)]"
                                        >
                                            <div class="cn-book-edition cn-book-edition--{{ $variant }} !mb-0 flex h-14 w-11 shrink-0 items-end justify-start !p-2">
                                                <span class="font-mono text-[0.62rem] font-medium text-[#D7C682]">#{{ str_pad((string) $book->id, 2, '0', STR_PAD_LEFT) }}</span>
                                            </div>
                                            <div class="min-w-0 flex-1">
                                                <div class="truncate font-serif text-[1rem] font-semibold leading-snug text-[var(--cn-forest)] group-hover:text-[var(--cn-green-700)]">
                                                    {{ $book->title }}
                                                </div>
                                                <div class="truncate text-[0.8rem] text-[var(--cn-text-secondary)]">
                                                    {{ $book->author }}
                                                </div>
                                                <div class="mt-0.5 font-mono text-[0.7rem] text-[var(--cn-text-muted)] tabular-nums">
                                                    ISBN {{ $book->isbn }}
                                                </div>
                                            </div>
                                            <span class="cn-badge shrink-0 {{ $isAvailable ? 'cn-badge-success' : 'cn-badge-neutral' }}">
                                                {{ $isAvailable ? $book->copies . ' left' : 'Out' }}
                                            </span>
                                        </a>
                                    @endforeach
                                </div>
                            @endif

                            <div class="mt-4 flex items-center justify-between border-t border-[var(--cn-border)] pt-3.5 text-[0.8rem] text-[var(--cn-text-muted)]">
                                <span>Instant copy updates on borrow &amp; return</span>
                                <a href="{{ auth()->check() ? route('books') : route('login') }}" wire:navigate class="inline-flex items-center gap-1 font-semibold text-[var(--cn-green-700)]">
                                    <span>Open catalog</span>
                                    <i class="ph-light ph-arrow-right" aria-hidden="true"></i>
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        {{-- Section 2: Featured Collection --}}
        <section id="collection" class="border-y border-[var(--cn-border)] bg-[var(--cn-surface)] py-20 md:py-28">
            <div class="mx-auto max-w-[1200px] px-6 md:px-10">
                <div class="mb-10 flex flex-wrap items-end justify-between gap-4" data-reveal>
                    <div>
                        <span class="cn-eyebrow">On the Shelves</span>
                        <h2 class="cn-page-title">Titles currently in circulation</h2>
                        <p class="cn-page-subtitle">Select any edition to inspect its synopsis, ISBN, and remaining shelf copies.</p>
                    </div>
                    <a href="{{ auth()->check() ? route('books') : route('login') }}" wire:navigate class="group cn-btn cn-btn-secondary cn-btn-pill">
                        <span>{{ auth()->check() ? 'View All ' . $totalBooks . ' Titles' : 'Sign In to Browse All' }}</span>
                        <span class="cn-btn-circle">
                            <i class="ph-light ph-arrow-up-right" aria-hidden="true"></i>
                        </span>
                    </a>
                </div>

                @if ($featuredBooks->isEmpty())
                    <div class="cn-card" data-reveal>
                        <div class="cn-card-core">
                            <div class="cn-empty">
                                <i class="ph-light ph-book-open" aria-hidden="true"></i>
                                <p class="cn-empty-title">No titles in the catalog yet</p>
                                <p class="mb-0 text-sm">Once librarians add books, they appear here with live availability.</p>
                            </div>
                        </div>
                    </div>
                @else
                    <div class="cn-book-grid" data-reveal data-reveal-delay="1">
                        @foreach ($featuredBooks as $book)
                            @php
                                $isAvailable = (int) $book->copies > 0;
                                $variant = $book->id % 6;
                            @endphp
                            <a
                                href="{{ auth()->check() ? route('book.view', $book->id) : route('login') }}"
                                wire:navigate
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

                                    <h3 class="cn-book-card-title">{{ $book->title }}</h3>
                                    <p class="cn-book-card-author">{{ $book->author }}</p>
                                    <div class="mt-3 flex items-center justify-between border-t border-[var(--cn-border)] pt-2.5 text-[0.72rem] text-[var(--cn-text-muted)] tabular-nums">
                                        <span class="font-mono">ISBN {{ $book->isbn }}</span>
                                        <span class="inline-flex items-center gap-1 font-semibold text-[var(--cn-green-700)]">
                                            <span>{{ auth()->check() ? 'View' : 'Sign in' }}</span>
                                            <i class="ph-light ph-arrow-up-right" aria-hidden="true"></i>
                                        </span>
                                    </div>
                                </div>
                            </a>
                        @endforeach
                    </div>
                @endif
            </div>
        </section>

        {{-- Section 3: How Circulation Works (Contrasting Deep Forest Band) --}}
        <section id="workflow" class="bg-[var(--cn-forest)] py-20 text-[#FBF9F4] md:py-28">
            <div class="mx-auto max-w-[1200px] px-6 md:px-10">
                <div class="mb-12 max-w-[640px]" data-reveal>
                    <span class="cn-eyebrow cn-eyebrow--dark">Circulation Flow</span>
                    <h2 class="font-serif text-[clamp(1.9rem,3.5vw,2.75rem)] font-semibold leading-[1.12] tracking-[-0.025em] text-[#FBF9F4]">
                        Three steps from shelf search to return.
                    </h2>
                    <p class="mt-3 text-[0.98rem] leading-relaxed text-[#C8D6CE]">
                        Every borrow and return updates the shared inventory and member history in real time.
                    </p>
                </div>

                <div class="grid grid-cols-1 gap-6 md:grid-cols-3" data-reveal data-reveal-delay="1">
                    <div class="rounded-[var(--cn-radius-bezel)] border border-white/10 bg-[var(--cn-forest-soft)] p-7">
                        <div class="mb-6 flex items-center justify-between">
                            <span class="font-mono text-[0.78rem] font-medium tracking-[0.14em] text-[#D7C682]">01</span>
                            <span class="flex h-10 w-10 items-center justify-center rounded-xl bg-white/10 text-[#D7C682]">
                                <i class="ph-light ph-magnifying-glass text-lg" aria-hidden="true"></i>
                            </span>
                        </div>
                        <h3 class="font-serif text-[1.35rem] font-semibold text-[#FBF9F4]">Search the catalog</h3>
                        <p class="mt-2.5 text-[0.92rem] leading-relaxed text-[#C8D6CE]">
                            Filter by title, author, ISBN, or current availability before opening any volume.
                        </p>
                    </div>

                    <div class="rounded-[var(--cn-radius-bezel)] border border-white/10 bg-[var(--cn-forest-soft)] p-7">
                        <div class="mb-6 flex items-center justify-between">
                            <span class="font-mono text-[0.78rem] font-medium tracking-[0.14em] text-[#D7C682]">02</span>
                            <span class="flex h-10 w-10 items-center justify-center rounded-xl bg-white/10 text-[#D7C682]">
                                <i class="ph-light ph-book-bookmark text-lg" aria-hidden="true"></i>
                            </span>
                        </div>
                        <h3 class="font-serif text-[1.35rem] font-semibold text-[#FBF9F4]">Borrow in one click</h3>
                        <p class="mt-2.5 text-[0.92rem] leading-relaxed text-[#C8D6CE]">
                            Confirm a loan from the book detail view; remaining shelf copies decrement immediately.
                        </p>
                    </div>

                    <div class="rounded-[var(--cn-radius-bezel)] border border-white/10 bg-[var(--cn-forest-soft)] p-7">
                        <div class="mb-6 flex items-center justify-between">
                            <span class="font-mono text-[0.78rem] font-medium tracking-[0.14em] text-[#D7C682]">03</span>
                            <span class="flex h-10 w-10 items-center justify-center rounded-xl bg-white/10 text-[#D7C682]">
                                <i class="ph-light ph-clock-counter-clockwise text-lg" aria-hidden="true"></i>
                            </span>
                        </div>
                        <h3 class="font-serif text-[1.35rem] font-semibold text-[#FBF9F4]">Return and log history</h3>
                        <p class="mt-2.5 text-[0.92rem] leading-relaxed text-[#C8D6CE]">
                            Mark borrowed titles returned from your history or the circulation desk to keep records accurate.
                        </p>
                    </div>
                </div>
            </div>
        </section>

        {{-- Section 4: Roles & Workspaces --}}
        <section id="access" class="py-20 md:py-28">
            <div class="mx-auto max-w-[1200px] px-6 md:px-10">
                <div class="mb-12 max-w-[600px]" data-reveal>
                    <span class="cn-eyebrow">Workspaces</span>
                    <h2 class="cn-page-title">Two workspaces, one shared record.</h2>
                    <p class="cn-page-subtitle">Readers and library staff work from the same live catalog with role-appropriate tools.</p>
                </div>

                <div class="grid grid-cols-1 gap-6 md:grid-cols-2" data-reveal data-reveal-delay="1">
                    <div class="cn-card">
                        <div class="cn-card-core flex h-full flex-col justify-between p-7">
                            <div>
                                <div class="mb-5 flex items-center justify-between">
                                    <span class="cn-badge cn-badge-success">For Readers</span>
                                    <i class="ph-light ph-book-open text-2xl text-[var(--cn-green-700)]" aria-hidden="true"></i>
                                </div>
                                <h3 class="font-serif text-[1.55rem] font-semibold text-[var(--cn-forest)]">Reader Reading Room</h3>
                                <p class="mt-2 text-[0.94rem] text-[var(--cn-text-secondary)]">
                                    Everything needed to discover books, borrow available copies, and manage active loans.
                                </p>
                                <ul class="mt-5 grid gap-2.5 text-[0.9rem] text-[var(--cn-text)]">
                                    <li class="flex items-center gap-2.5">
                                        <i class="ph-light ph-check-circle text-base text-[var(--cn-green-600)]" aria-hidden="true"></i>
                                        <span>Live search and availability filtering across the catalog</span>
                                    </li>
                                    <li class="flex items-center gap-2.5">
                                        <i class="ph-light ph-check-circle text-base text-[var(--cn-green-600)]" aria-hidden="true"></i>
                                        <span>Personal reading summary and active loan tracking</span>
                                    </li>
                                    <li class="flex items-center gap-2.5">
                                        <i class="ph-light ph-check-circle text-base text-[var(--cn-green-600)]" aria-hidden="true"></i>
                                        <span>One-click returns with full borrowing history</span>
                                    </li>
                                </ul>
                            </div>

                            <div class="mt-7 border-t border-[var(--cn-border)] pt-5">
                                @auth
                                    <a href="{{ route('books') }}" wire:navigate class="group cn-btn cn-btn-primary cn-btn-pill">
                                        <span>Browse Books Catalog</span>
                                        <span class="cn-btn-circle">
                                            <i class="ph-light ph-arrow-up-right" aria-hidden="true"></i>
                                        </span>
                                    </a>
                                @else
                                    <a href="{{ route('register') }}" wire:navigate class="group cn-btn cn-btn-primary cn-btn-pill">
                                        <span>Create Reader Account</span>
                                        <span class="cn-btn-circle">
                                            <i class="ph-light ph-arrow-up-right" aria-hidden="true"></i>
                                        </span>
                                    </a>
                                @endauth
                            </div>
                        </div>
                    </div>

                    <div class="cn-card">
                        <div class="cn-card-core flex h-full flex-col justify-between p-7">
                            <div>
                                <div class="mb-5 flex items-center justify-between">
                                    <span class="cn-badge cn-badge-warning">For Staff &amp; Admins</span>
                                    <i class="ph-light ph-books text-2xl text-[var(--cn-amber)]" aria-hidden="true"></i>
                                </div>
                                <h3 class="font-serif text-[1.55rem] font-semibold text-[var(--cn-forest)]">Circulation &amp; Inventory Desk</h3>
                                <p class="mt-2 text-[0.94rem] text-[var(--cn-text-secondary)]">
                                    Full operational control over the collection, member roster, and circulation ledger.
                                </p>
                                <ul class="mt-5 grid gap-2.5 text-[0.9rem] text-[var(--cn-text)]">
                                    <li class="flex items-center gap-2.5">
                                        <i class="ph-light ph-check-circle text-base text-[var(--cn-green-600)]" aria-hidden="true"></i>
                                        <span>Add, edit, and maintain book titles, ISBNs, and copy counts</span>
                                    </li>
                                    <li class="flex items-center gap-2.5">
                                        <i class="ph-light ph-check-circle text-base text-[var(--cn-green-600)]" aria-hidden="true"></i>
                                        <span>Manage reader and librarian accounts with role access</span>
                                    </li>
                                    <li class="flex items-center gap-2.5">
                                        <i class="ph-light ph-check-circle text-base text-[var(--cn-green-600)]" aria-hidden="true"></i>
                                        <span>Filter active loans, returned volumes, and circulation trends</span>
                                    </li>
                                </ul>
                            </div>

                            <div class="mt-7 border-t border-[var(--cn-border)] pt-5">
                                @auth
                                    <a href="/{{ $role }}" wire:navigate class="group cn-btn cn-btn-secondary cn-btn-pill">
                                        <span>Open Dashboard</span>
                                        <span class="cn-btn-circle">
                                            <i class="ph-light ph-arrow-up-right" aria-hidden="true"></i>
                                        </span>
                                    </a>
                                @else
                                    <a href="{{ route('login') }}" wire:navigate class="group cn-btn cn-btn-secondary cn-btn-pill">
                                        <span>Sign In to Workspace</span>
                                        <span class="cn-btn-circle">
                                            <i class="ph-light ph-arrow-up-right" aria-hidden="true"></i>
                                        </span>
                                    </a>
                                @endauth
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>
    </main>

    {{-- Closing CTA & Footer --}}
    <footer class="border-t border-[var(--cn-border)] bg-[var(--cn-surface)]">
        <div class="mx-auto max-w-[1200px] px-6 py-16 md:px-10">
            <div class="flex flex-col items-start justify-between gap-6 border-b border-[var(--cn-border)] pb-12 md:flex-row md:items-center">
                <div>
                    <span class="cn-eyebrow">Enter the Library</span>
                    <h2 class="cn-page-title">Ready to open the reading room?</h2>
                </div>
                <div class="flex flex-wrap gap-3">
                    @auth
                        <a href="{{ route('books') }}" wire:navigate class="group cn-btn cn-btn-primary cn-btn-pill">
                            <span>Browse Books Catalog</span>
                            <span class="cn-btn-circle">
                                <i class="ph-light ph-arrow-up-right" aria-hidden="true"></i>
                            </span>
                        </a>
                        <a href="/{{ $role }}" wire:navigate class="cn-btn cn-btn-secondary cn-btn-pill">
                            <span>Go to Dashboard</span>
                        </a>
                    @else
                        @if (Route::has('login'))
                            <a href="{{ route('login') }}" wire:navigate class="group cn-btn cn-btn-primary cn-btn-pill">
                                <span>Sign In</span>
                                <span class="cn-btn-circle">
                                    <i class="ph-light ph-arrow-up-right" aria-hidden="true"></i>
                                </span>
                            </a>
                        @endif
                        @if (Route::has('register'))
                            <a href="{{ route('register') }}" wire:navigate class="cn-btn cn-btn-secondary cn-btn-pill">
                                <span>Create Reader Account</span>
                            </a>
                        @endif
                    @endauth
                </div>
            </div>

            <div class="mt-8 flex flex-col items-start justify-between gap-4 text-[0.84rem] text-[var(--cn-text-muted)] sm:flex-row sm:items-center">
                <div class="flex items-center gap-2.5">
                    <span class="font-serif text-[1rem] font-semibold text-[var(--cn-forest)]">Cornelia</span>
                    <span>&middot;</span>
                    <span>Library Catalog &amp; Circulation</span>
                </div>
                <div class="flex flex-wrap items-center gap-6">
                    <a href="#collection" class="text-[var(--cn-text-secondary)] hover:text-[var(--cn-forest)]">Collection</a>
                    <a href="#workflow" class="text-[var(--cn-text-secondary)] hover:text-[var(--cn-forest)]">How It Works</a>
                    <a href="#access" class="text-[var(--cn-text-secondary)] hover:text-[var(--cn-forest)]">Workspaces</a>
                    @guest
                        @if (Route::has('login'))
                            <a href="{{ route('login') }}" wire:navigate class="text-[var(--cn-text-secondary)] hover:text-[var(--cn-forest)]">Sign In</a>
                        @endif
                    @endguest
                </div>
            </div>
        </div>
    </footer>
</div>
@endsection
