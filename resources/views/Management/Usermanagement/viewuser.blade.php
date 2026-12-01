@extends('layouts.app')
@section('title', $user->name . ' — User Details')
@section('crumb', 'Users / ' . $user->name)

@section('content')
@php
    $roleName = $user->role_id === 1 ? 'Super Admin' : ($user->role_id === 2 ? 'Admin' : 'User');
@endphp

<div class="mb-3">
    <a href="{{ route('user.manage') }}" wire:navigate class="group cn-btn cn-btn-secondary cn-btn-sm cn-btn-pill">
        <span>Back to Users</span>
        <span class="cn-btn-circle"><i class="ph-light ph-arrow-left" aria-hidden="true"></i></span>
    </a>
</div>

<div class="cn-page-header">
    <div>
        <h1 class="cn-page-title">{{ $user->name }}</h1>
        <p class="cn-page-subtitle">{{ $user->email }}</p>
    </div>
    <div class="flex flex-wrap items-center gap-2">
        <a href="{{ route('user.edit', $user->id) }}" class="group cn-btn cn-btn-primary cn-btn-pill">
            <span>Edit User</span>
            <span class="cn-btn-circle"><i class="ph-light ph-pencil-simple" aria-hidden="true"></i></span>
        </a>
        <form action="{{ route('user.delete', $user->id) }}" method="POST" class="inline-flex" x-data x-on:submit.prevent="if (confirm('Delete user &quot;{{ addslashes($user->name) }}&quot;?')) $el.submit()">
            @csrf
            @method('DELETE')
            <button type="submit" class="cn-btn cn-btn-return">
                <i class="ph-light ph-trash" aria-hidden="true"></i>
                <span>Delete</span>
            </button>
        </form>
    </div>
</div>

<section class="cn-card">
    <div class="cn-detail-grid">
        <div class="cn-detail-item">
            <div class="cn-detail-label">User ID</div>
            <div class="cn-detail-value tabular-nums">#{{ $user->id }}</div>
        </div>
        <div class="cn-detail-item">
            <div class="cn-detail-label">Role</div>
            <div class="cn-detail-value">{{ $roleName }}</div>
        </div>
        <div class="cn-detail-item">
            <div class="cn-detail-label">Borrowing Limit</div>
            <div class="cn-detail-value tabular-nums">{{ $user->borrowing_limit }} books</div>
        </div>
    </div>
</section>
@endsection
