@extends('layouts.guest')
@section('title', 'Create Account — Cornelia')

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
            <span class="cn-eyebrow cn-eyebrow--dark">New Membership</span>
            <h1 class="cn-split-hero-headline">Start your reading card today.</h1>
            <p class="cn-split-hero-copy">Register for a library account to browse the collection and track every book you borrow.</p>
        </div>

        <div class="text-[0.82rem] tracking-wide text-[#9EB2A7]">
            Cornelia Library Management System
        </div>
    </section>

    <section class="cn-split-panel">
        <div class="cn-split-form-bezel" data-reveal data-reveal-delay="1">
            <div class="cn-split-form-box">
                <span class="cn-eyebrow">Registration</span>
                <h2 class="cn-page-title mb-1 text-[2rem]">Create account</h2>
                <p class="cn-page-subtitle mb-6 text-[0.94rem]">Fill in your details to join the library.</p>

                <form method="POST" action="{{ route('register') }}">
                    @csrf
                    <div class="mb-4">
                        <label for="name" class="cn-label">Full name</label>
                        <input id="name" type="text" name="name" value="{{ old('name') }}" required autofocus autocomplete="name" class="cn-input" placeholder="Jane Doe">
                        @error('name')
                            <span class="cn-field-error">{{ $message }}</span>
                        @enderror
                    </div>

                    <div class="mb-4">
                        <label for="email" class="cn-label">Email address</label>
                        <input id="email" type="email" name="email" value="{{ old('email') }}" required autocomplete="email" class="cn-input" placeholder="you@example.com">
                        @error('email')
                            <span class="cn-field-error">{{ $message }}</span>
                        @enderror
                    </div>

                    <div class="mb-4" x-data="{ showPassword: false }">
                        <label for="password" class="cn-label">Password</label>
                        <div class="relative">
                            <input id="password" :type="showPassword ? 'text' : 'password'" name="password" required autocomplete="new-password" class="cn-input pr-11" placeholder="Create a password">
                            <button type="button" x-on:click="showPassword = !showPassword" class="absolute inset-y-0 right-0 flex items-center px-3.5 text-[var(--cn-text-muted)] hover:text-[var(--cn-text)]" :aria-label="showPassword ? 'Hide password' : 'Show password'">
                                <i class="ph-light text-lg" :class="showPassword ? 'ph-eye-slash' : 'ph-eye'"></i>
                            </button>
                        </div>
                        @error('password')
                            <span class="cn-field-error">{{ $message }}</span>
                        @enderror
                    </div>

                    <div class="mb-6" x-data="{ showConfirm: false }">
                        <label for="password-confirm" class="cn-label">Confirm password</label>
                        <div class="relative">
                            <input id="password-confirm" :type="showConfirm ? 'text' : 'password'" name="password_confirmation" required autocomplete="new-password" class="cn-input pr-11" placeholder="Repeat your password">
                            <button type="button" x-on:click="showConfirm = !showConfirm" class="absolute inset-y-0 right-0 flex items-center px-3.5 text-[var(--cn-text-muted)] hover:text-[var(--cn-text)]" :aria-label="showConfirm ? 'Hide password' : 'Show password'">
                                <i class="ph-light text-lg" :class="showConfirm ? 'ph-eye-slash' : 'ph-eye'"></i>
                            </button>
                        </div>
                    </div>

                    <button type="submit" class="group cn-btn cn-btn-primary cn-btn-pill w-full justify-between">
                        <span>Create Account</span>
                        <span class="cn-btn-circle">
                            <i class="ph-light ph-arrow-right" aria-hidden="true"></i>
                        </span>
                    </button>
                </form>

                <p class="mt-6 mb-0 text-center text-[0.88rem] text-[var(--cn-text-secondary)]">
                    Already have an account?
                    <a href="{{ route('login') }}" wire:navigate class="font-semibold">Sign in</a>
                </p>
            </div>
        </div>
    </section>
</main>
@endsection
