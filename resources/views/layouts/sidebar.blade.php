@php
    $user = auth()->user();
    $isAdmin = in_array((int) $user->role_id, [1, 2], true);
    $homeRoute = $user->role_id === 1 ? 'superadmin.home' : ($user->role_id === 2 ? 'admin.home' : 'user.home');
    $roleLabel = $user->role_id === 1 ? 'Super Admin' : ($user->role_id === 2 ? 'Admin' : 'Member');
    $initials = strtoupper(mb_substr($user->name ?? 'U', 0, 1));
    $currentRoute = Route::currentRouteName();
@endphp

@if ($isAdmin)
    <aside
        id="cnAdminSidebar"
        class="cn-admin-sidebar"
        :class="{ 'is-open': sidebarOpen }"
        aria-label="Primary Navigation"
    >
        <a href="{{ route($homeRoute) }}" wire:navigate class="cn-admin-brand no-underline">
            <span class="cn-island-mark" aria-hidden="true">
                <i class="ph-light ph-book-open-text"></i>
            </span>
            <div>
                <h2 class="cn-admin-brand-name">Cornelia</h2>
                <span class="cn-admin-brand-sub">Library Reading Room</span>
            </div>
        </a>

        <nav class="cn-admin-nav" aria-label="Sidebar">
            <p class="cn-admin-nav-label">Reading Room</p>
            <ul class="cn-admin-nav-list">
                <li>
                    <a href="{{ route($homeRoute) }}" wire:navigate class="cn-admin-nav-link {{ $currentRoute === $homeRoute ? 'active' : '' }}">
                        <i class="ph-light ph-squares-four" aria-hidden="true"></i>
                        <span>Dashboard</span>
                    </a>
                </li>
                <li>
                    <a href="{{ route('books') }}" wire:navigate class="cn-admin-nav-link {{ in_array($currentRoute, ['books', 'book.view']) ? 'active' : '' }}">
                        <i class="ph-light ph-book-open" aria-hidden="true"></i>
                        <span>Books Catalog</span>
                    </a>
                    <ul class="cn-admin-nav-sublist">
                        <li>
                            <a href="{{ route('borrow.history') }}" wire:navigate class="cn-admin-nav-link {{ $currentRoute === 'borrow.history' ? 'active' : '' }}">
                                <i class="ph-light ph-clock-counter-clockwise" aria-hidden="true"></i>
                                <span>My Borrowing</span>
                            </a>
                        </li>
                    </ul>
                </li>
            </ul>

            <p class="cn-admin-nav-label">Circulation &amp; Catalog</p>
            <ul class="cn-admin-nav-list">
                <li>
                    <a href="{{ route('user.manage') }}" wire:navigate class="cn-admin-nav-link {{ str_starts_with((string) $currentRoute, 'user.') && $currentRoute !== 'user.home' ? 'active' : '' }}">
                        <i class="ph-light ph-users" aria-hidden="true"></i>
                        <span>Users</span>
                    </a>
                </li>
                <li>
                    <a href="{{ route('book.manage') }}" wire:navigate class="cn-admin-nav-link {{ in_array($currentRoute, ['book.manage', 'book.details', 'book.create', 'book.edit']) ? 'active' : '' }}">
                        <i class="ph-light ph-books" aria-hidden="true"></i>
                        <span>Book Inventory</span>
                    </a>
                </li>
                <li>
                    <a href="{{ route('bbh.manage') }}" wire:navigate class="cn-admin-nav-link {{ in_array($currentRoute, ['bbh.manage', 'bbh.details', 'bbh.create', 'bbh.edit']) ? 'active' : '' }}">
                        <i class="ph-light ph-calendar-blank" aria-hidden="true"></i>
                        <span>Borrow Records</span>
                    </a>
                    <ul class="cn-admin-nav-sublist">
                        <li>
                            <a href="{{ route('bbh.borrowed') }}" wire:navigate class="cn-admin-nav-link {{ $currentRoute === 'bbh.borrowed' ? 'active' : '' }}">
                                <i class="ph-light ph-arrow-up-right" aria-hidden="true"></i>
                                <span>Borrowed</span>
                            </a>
                        </li>
                        <li>
                            <a href="{{ route('bbh.returned') }}" wire:navigate class="cn-admin-nav-link {{ $currentRoute === 'bbh.returned' ? 'active' : '' }}">
                                <i class="ph-light ph-arrow-down-left" aria-hidden="true"></i>
                                <span>Returned</span>
                            </a>
                        </li>
                    </ul>
                </li>
            </ul>
        </nav>

        <div class="cn-admin-footer">
            <div class="cn-admin-user-chip">
                <span class="cn-admin-user-avatar" aria-hidden="true">{{ $initials }}</span>
                <div class="min-w-0 flex-1">
                    <p class="m-0 truncate text-sm font-semibold text-[#FBF9F4]" title="{{ $user->name }}">{{ $user->name }}</p>
                    <p class="m-0 text-xs font-medium text-[#D7C682]">{{ $roleLabel }}</p>
                </div>
            </div>
            <a href="{{ route('logout') }}" class="cn-admin-logout">
                <i class="ph-light ph-sign-out text-base" aria-hidden="true"></i>
                <span>Sign Out</span>
            </a>
        </div>
    </aside>
@else
    <header class="cn-island-wrap">
        <nav class="cn-island" aria-label="Primary Navigation">
            <a href="{{ route($homeRoute) }}" wire:navigate class="cn-island-brand">
                <span class="cn-island-mark" aria-hidden="true">
                    <i class="ph-light ph-book-open-text"></i>
                </span>
                <span class="cn-island-name">Cornelia</span>
            </a>

            <div class="cn-island-links">
                <a href="{{ route($homeRoute) }}" wire:navigate class="cn-island-link {{ $currentRoute === $homeRoute ? 'is-active' : '' }}">
                    <span>Dashboard</span>
                </a>
                <a href="{{ route('books') }}" wire:navigate class="cn-island-link {{ in_array($currentRoute, ['books', 'book.view']) ? 'is-active' : '' }}">
                    <span>Catalog</span>
                </a>
                <a href="{{ route('borrow.history') }}" wire:navigate class="cn-island-link {{ $currentRoute === 'borrow.history' ? 'is-active' : '' }}">
                    <span>My Loans</span>
                </a>
            </div>

            <span class="cn-island-divider" aria-hidden="true"></span>

            <span class="hidden items-center gap-1.5 px-2 text-[11px] font-medium text-[var(--cn-text-muted)] lg:inline-flex" x-show="hasFilter" x-cloak aria-hidden="true">
                <kbd class="rounded border border-[var(--cn-border-strong)] bg-white px-1.5 py-0.5 font-mono text-[10px] text-[var(--cn-text)]">/</kbd>
            </span>

            <button
                type="button"
                class="cn-island-trigger"
                :class="{ 'is-open': navOpen }"
                x-on:click="navOpen = !navOpen"
                aria-label="Toggle navigation menu"
                aria-controls="cnNavOverlay"
                :aria-expanded="navOpen.toString()"
            >
                <span class="hidden sm:inline">{{ $initials }} · Menu</span>
                <span class="cn-burger" aria-hidden="true">
                    <span class="cn-burger-line cn-burger-line--top"></span>
                    <span class="cn-burger-line cn-burger-line--bottom"></span>
                </span>
            </button>
        </nav>
    </header>

    <div
        id="cnNavOverlay"
        class="cn-nav-overlay"
        x-show="navOpen"
        x-cloak
        x-transition:enter="transition duration-500 ease-[cubic-bezier(0.32,0.72,0,1)]"
        x-transition:enter-start="opacity-0"
        x-transition:enter-end="opacity-100"
        x-transition:leave="transition duration-300 ease-[cubic-bezier(0.32,0.72,0,1)]"
        x-transition:leave-start="opacity-100"
        x-transition:leave-end="opacity-0"
        role="dialog"
        aria-modal="true"
        aria-label="Full navigation"
    >
        <div class="cn-nav-overlay-inner">
            <span class="cn-eyebrow cn-eyebrow--dark">Reading Room</span>
            <ul class="mt-4 list-none space-y-1 p-0">
                <li
                    class="transition-all duration-700 ease-[cubic-bezier(0.32,0.72,0,1)] delay-75"
                    :class="navOpen ? 'translate-y-0 opacity-100' : 'translate-y-12 opacity-0'"
                >
                    <a href="{{ route($homeRoute) }}" wire:navigate class="cn-nav-overlay-link {{ $currentRoute === $homeRoute ? 'is-active' : '' }}">
                        <span>Dashboard</span>
                        <i class="ph-light ph-arrow-up-right text-xl opacity-60" aria-hidden="true"></i>
                    </a>
                </li>
                <li
                    class="transition-all duration-700 ease-[cubic-bezier(0.32,0.72,0,1)] delay-100"
                    :class="navOpen ? 'translate-y-0 opacity-100' : 'translate-y-12 opacity-0'"
                >
                    <a href="{{ route('books') }}" wire:navigate class="cn-nav-overlay-link {{ in_array($currentRoute, ['books', 'book.view']) ? 'is-active' : '' }}">
                        <span>Books Catalog</span>
                        <i class="ph-light ph-arrow-up-right text-xl opacity-60" aria-hidden="true"></i>
                    </a>
                </li>
                <li
                    class="transition-all duration-700 ease-[cubic-bezier(0.32,0.72,0,1)] delay-150"
                    :class="navOpen ? 'translate-y-0 opacity-100' : 'translate-y-12 opacity-0'"
                >
                    <a href="{{ route('borrow.history') }}" wire:navigate class="cn-nav-overlay-link {{ $currentRoute === 'borrow.history' ? 'is-active' : '' }}">
                        <span>My Borrowing</span>
                        <i class="ph-light ph-arrow-up-right text-xl opacity-60" aria-hidden="true"></i>
                    </a>
                </li>
            </ul>
        </div>

        <div class="cn-nav-overlay-inner mt-10 flex flex-wrap items-center justify-between gap-4 border-t border-white/10 pt-6">
            <div class="flex items-center gap-3">
                <span class="flex h-10 w-10 items-center justify-center rounded-full bg-white/10 font-serif text-base font-semibold text-[#FBF9F4]">{{ $initials }}</span>
                <div>
                    <p class="m-0 text-sm font-semibold text-[#FBF9F4]">{{ $user->name }}</p>
                    <p class="m-0 text-xs text-[#D7C682]">{{ $roleLabel }} · @yield('crumb', $crumb ?? 'Cornelia Library')</p>
                </div>
            </div>
            <a href="{{ route('logout') }}" class="group cn-btn cn-btn-pill bg-white/10 text-[#FBF9F4] hover:bg-[#B35237]">
                <span>Sign Out</span>
                <span class="cn-btn-circle bg-white/15 text-[#FBF9F4]">
                    <i class="ph-light ph-sign-out" aria-hidden="true"></i>
                </span>
            </a>
        </div>
    </div>
@endif
