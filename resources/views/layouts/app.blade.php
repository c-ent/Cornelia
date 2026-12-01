<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <link rel="stylesheet" href="https://unpkg.com/@phosphor-icons/web@2.1.1/src/light/style.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=JetBrains+Mono:wght@400;500&family=Newsreader:ital,opsz,wght@0,6..72,400..700;1,6..72,400..600&family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @livewireStyles
    <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.1/dist/chart.umd.min.js" data-navigate-once></script>
    <title>@yield('title', $title ?? 'Cornelia Library')</title>
</head>
@php
    $isAdmin = auth()->check() && in_array((int) auth()->user()->role_id, [1, 2], true);
@endphp
<body
    x-data="{
        navOpen: false,
        sidebarOpen: false,
        hasFilter: false,
        checkFilter() {
            this.hasFilter = !!document.querySelector('[data-filter-input]');
        },
        focusSearch(e) {
            if (e.key === '/' && !['INPUT', 'TEXTAREA', 'SELECT'].includes(document.activeElement.tagName)) {
                const searchInput = document.querySelector('[data-filter-input]');
                if (searchInput) {
                    e.preventDefault();
                    searchInput.focus();
                }
            }
        }
    }"
    x-init="checkFilter()"
    x-on:keydown.window="focusSearch($event)"
    x-on:keydown.escape.window="navOpen = false; sidebarOpen = false"
    x-on:livewire:navigated.window="navOpen = false; sidebarOpen = false; $nextTick(() => checkFilter())"
>
    <div class="cn-ambient-bg" aria-hidden="true"></div>
    <div class="cn-grain" aria-hidden="true"></div>

    @if ($isAdmin)
        <div class="cn-admin-shell">
            <div
                class="cn-admin-backdrop"
                :class="{ 'is-open': sidebarOpen }"
                x-on:click="sidebarOpen = false"
                aria-hidden="true"
            ></div>

            @include('layouts.sidebar')

            <div class="cn-admin-main">
                <div class="cn-admin-mobile-toggle">
                    <button
                        type="button"
                        class="cn-island pointer-events-auto"
                        x-on:click="sidebarOpen = !sidebarOpen"
                        aria-label="Open navigation menu"
                        aria-controls="cnAdminSidebar"
                        :aria-expanded="sidebarOpen.toString()"
                    >
                        <span class="cn-island-mark" aria-hidden="true">
                            <i class="ph-light ph-book-open-text"></i>
                        </span>
                        <span class="cn-island-name pr-2">Cornelia</span>
                        <span class="cn-burger" aria-hidden="true">
                            <span class="cn-burger-line cn-burger-line--top"></span>
                            <span class="cn-burger-line cn-burger-line--bottom"></span>
                        </span>
                    </button>
                </div>

                <main class="cn-content">
                    @if (session('success'))
                        <div
                            x-data="{ show: true }"
                            x-show="show"
                            x-transition
                            class="cn-alert cn-alert-success flex items-center justify-between"
                            role="status"
                        >
                            <div class="flex items-center gap-2.5">
                                <i class="ph-light ph-check-circle text-lg" aria-hidden="true"></i>
                                <span>{{ session('success') }}</span>
                            </div>
                            <button type="button" x-on:click="show = false" class="text-current opacity-60 hover:opacity-100" aria-label="Dismiss">
                                <i class="ph-light ph-x text-base"></i>
                            </button>
                        </div>
                    @endif

                    @if (session('error'))
                        <div
                            x-data="{ show: true }"
                            x-show="show"
                            x-transition
                            class="cn-alert cn-alert-danger flex items-center justify-between"
                            role="alert"
                        >
                            <div class="flex items-center gap-2.5">
                                <i class="ph-light ph-warning-circle text-lg" aria-hidden="true"></i>
                                <span>{{ session('error') }}</span>
                            </div>
                            <button type="button" x-on:click="show = false" class="text-current opacity-60 hover:opacity-100" aria-label="Dismiss">
                                <i class="ph-light ph-x text-base"></i>
                            </button>
                        </div>
                    @endif

                    @yield('content')
                    {{ $slot ?? '' }}
                </main>
            </div>
        </div>
    @else
        <div class="cn-shell">
            @include('layouts.sidebar')

            <main class="cn-content">
                @if (session('success'))
                    <div
                        x-data="{ show: true }"
                        x-show="show"
                        x-transition
                        class="cn-alert cn-alert-success flex items-center justify-between"
                        role="status"
                    >
                        <div class="flex items-center gap-2.5">
                            <i class="ph-light ph-check-circle text-lg" aria-hidden="true"></i>
                            <span>{{ session('success') }}</span>
                        </div>
                        <button type="button" x-on:click="show = false" class="text-current opacity-60 hover:opacity-100" aria-label="Dismiss">
                            <i class="ph-light ph-x text-base"></i>
                        </button>
                    </div>
                @endif

                @if (session('error'))
                    <div
                        x-data="{ show: true }"
                        x-show="show"
                        x-transition
                        class="cn-alert cn-alert-danger flex items-center justify-between"
                        role="alert"
                    >
                        <div class="flex items-center gap-2.5">
                            <i class="ph-light ph-warning-circle text-lg" aria-hidden="true"></i>
                            <span>{{ session('error') }}</span>
                        </div>
                        <button type="button" x-on:click="show = false" class="text-current opacity-60 hover:opacity-100" aria-label="Dismiss">
                            <i class="ph-light ph-x text-base"></i>
                        </button>
                    </div>
                @endif

                @yield('content')
                {{ $slot ?? '' }}
            </main>
        </div>
    @endif

    @livewireScripts
    @stack('scripts')
</body>
</html>
