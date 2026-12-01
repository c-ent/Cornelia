@extends('layouts.guest')
@section('title', 'Sign In — Cornelia')

@section('content')
<main class="cn-split-auth">
    <section class="cn-split-hero">
        <a href="{{ route('home') }}" class="flex items-center gap-3 text-[#FBF9F4] no-underline">
            <span class="cn-island-mark" aria-hidden="true">
                <i class="ph-light ph-book-open-text"></i>
            </span>
            <div>
                <div class="font-serif text-[1.4rem] font-semibold tracking-tight">Cornelia</div>
                <div class="text-[11px] uppercase tracking-[0.18em] text-[#9EB2A7]">Library Reading Room</div>
            </div>
        </a>

        <div class="my-12" data-reveal>
            <span class="cn-eyebrow cn-eyebrow--dark">Reader Sign In</span>
            <h1 class="cn-split-hero-headline">Welcome back to the shelves.</h1>
            <p class="cn-split-hero-copy">Pick up where you left off—check active loans, return finished books, or explore new arrivals.</p>
        </div>

        <div class="text-[0.82rem] tracking-wide text-[#9EB2A7]">
            Cornelia Library Management System
        </div>
    </section>

    <section class="cn-split-panel">
        <div class="cn-split-form-bezel" data-reveal data-reveal-delay="1">
            <div class="cn-split-form-box">
                <span class="cn-eyebrow">Authentication</span>
                <h2 class="cn-page-title mb-1 text-[2rem]">Sign in</h2>
                <p class="cn-page-subtitle mb-6 text-[0.94rem]">Enter your email and password to continue.</p>

                <form method="POST" action="{{ route('login') }}">
                    @csrf
                    <div class="mb-4">
                        <label for="email" class="cn-label">Email address</label>
                        <input id="email" type="email" name="email" value="{{ old('email') }}" required autofocus autocomplete="email" class="cn-input" placeholder="you@example.com">
                        @error('email')
                            <span class="cn-field-error">{{ $message }}</span>
                        @enderror
                    </div>

                    <div class="mb-4" x-data="{ showPassword: false }">
                        <label for="password" class="cn-label">Password</label>
                        <div class="relative">
                            <input id="password" :type="showPassword ? 'text' : 'password'" name="password" required autocomplete="current-password" class="cn-input pr-11" placeholder="Enter your password">
                            <button type="button" x-on:click="showPassword = !showPassword" class="absolute inset-y-0 right-0 flex items-center px-3.5 text-[var(--cn-text-muted)] hover:text-[var(--cn-text)]" :aria-label="showPassword ? 'Hide password' : 'Show password'">
                                <i class="ph-light text-lg" :class="showPassword ? 'ph-eye-slash' : 'ph-eye'"></i>
                            </button>
                        </div>
                        @error('password')
                            <span class="cn-field-error">{{ $message }}</span>
                        @enderror
                    </div>

                    <div class="mb-6 flex items-center justify-between">
                        <label class="inline-flex cursor-pointer items-center gap-2 text-[0.88rem] text-[var(--cn-text-secondary)]">
                            <input type="checkbox" name="remember" id="remember" {{ old('remember') ? 'checked' : '' }} class="h-4 w-4 accent-[var(--cn-green-600)]">
                            <span>Remember me</span>
                        </label>
                        @if (Route::has('password.request'))
                            <a href="{{ route('password.request') }}" class="text-[0.86rem] font-medium">Forgot password?</a>
                        @endif
                    </div>

                    <button type="submit" class="group cn-btn cn-btn-primary cn-btn-pill w-full justify-between">
                        <span>Sign In</span>
                        <span class="cn-btn-circle">
                            <i class="ph-light ph-arrow-right" aria-hidden="true"></i>
                        </span>
                    </button>
                </form>

                <p class="mt-6 mb-0 text-center text-[0.88rem] text-[var(--cn-text-secondary)]">
                    Don't have an account?
                    <a href="{{ route('register') }}" wire:navigate class="font-semibold">Create one</a>
                </p>
            </div>
        </div>
    </section>
</main>
@endsection
