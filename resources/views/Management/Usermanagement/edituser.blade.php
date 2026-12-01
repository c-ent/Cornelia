@extends('layouts.app')
@section('title', 'Edit User — Cornelia')
@section('crumb', 'Users / Edit ' . $user->name)

@section('content')
<div class="mb-3">
    <a href="{{ route('user.manage') }}" wire:navigate class="group cn-btn cn-btn-secondary cn-btn-sm cn-btn-pill">
        <span>Back to Users</span>
        <span class="cn-btn-circle"><i class="ph-light ph-arrow-left" aria-hidden="true"></i></span>
    </a>
</div>

<div class="cn-page-header">
    <div>
        <h1 class="cn-page-title">Edit User</h1>
        <p class="cn-page-subtitle">Update account details for <strong>{{ $user->name }}</strong>.</p>
    </div>
</div>

<section class="cn-card cn-form-card">
    <form action="{{ route('user.update', $user->id) }}" method="POST">
        @csrf
        <div class="cn-form-grid">
            <div class="cn-field-full">
                <label for="name" class="cn-label">Full Name</label>
                <input id="name" type="text" name="name" value="{{ old('name', $user->name) }}" class="cn-input" required>
                @error('name')
                    <span class="cn-field-error">{{ $message }}</span>
                @enderror
            </div>

            <div class="cn-field-full">
                <label for="email" class="cn-label">Email Address</label>
                <input id="email" type="email" name="email" value="{{ old('email', $user->email) }}" class="cn-input" required>
                @error('email')
                    <span class="cn-field-error">{{ $message }}</span>
                @enderror
            </div>

            <div>
                <label for="role" class="cn-label">Role</label>
                <select id="role" name="role" class="cn-select" required>
                    <option value="2" {{ (int) old('role', $user->role_id) === 2 ? 'selected' : '' }}>Admin</option>
                    <option value="3" {{ (int) old('role', $user->role_id) === 3 ? 'selected' : '' }}>User</option>
                </select>
                @error('role')
                    <span class="cn-field-error">{{ $message }}</span>
                @enderror
            </div>

            <div>
                <label for="borrowing_limit" class="cn-label">Borrowing Limit</label>
                <input id="borrowing_limit" type="number" min="0" name="borrowing_limit" value="{{ old('borrowing_limit', $user->borrowing_limit) }}" class="cn-input tabular-nums" required>
                @error('borrowing_limit')
                    <span class="cn-field-error">{{ $message }}</span>
                @enderror
            </div>
        </div>

        <div class="cn-form-actions">
            <button type="submit" class="group cn-btn cn-btn-primary cn-btn-pill">
                <span>Update User</span>
                <span class="cn-btn-circle"><i class="ph-light ph-check" aria-hidden="true"></i></span>
            </button>
            <a href="{{ route('user.manage') }}" class="cn-btn cn-btn-secondary">Cancel</a>
        </div>
    </form>
</section>
@endsection
