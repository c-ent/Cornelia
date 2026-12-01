@extends('layouts.app')
@section('title', 'Borrow Record #' . $bbh->id . ' — Cornelia')
@section('crumb', 'Borrow Records / #' . $bbh->id)

@section('content')
@php
    $isReturned = strtolower((string) $bbh->borrow_status) === 'returned' || !empty($bbh->return_date);
@endphp

<div class="mb-3">
    <a href="{{ route('bbh.manage') }}" wire:navigate class="group cn-btn cn-btn-secondary cn-btn-sm cn-btn-pill">
        <span>Back to Borrow Records</span>
        <span class="cn-btn-circle"><i class="ph-light ph-arrow-left" aria-hidden="true"></i></span>
    </a>
</div>

<div class="cn-page-header">
    <div>
        <div class="mb-2">
            <span class="cn-badge {{ $isReturned ? 'cn-badge-success' : 'cn-badge-warning' }}">
                {{ $bbh->borrow_status ?: ($isReturned ? 'Returned' : 'Borrowed') }}
            </span>
        </div>
        <h1 class="cn-page-title">Borrow Record #{{ $bbh->id }}</h1>
        <p class="cn-page-subtitle">{{ $bbh->book->title ?? 'Book #' . $bbh->book_id }} — {{ $bbh->user->name ?? 'User #' . $bbh->user_id }}</p>
    </div>
    <div class="flex flex-wrap items-center gap-2">
        <a href="{{ route('bbh.edit', $bbh->id) }}" class="group cn-btn cn-btn-primary cn-btn-pill">
            <span>Edit Record</span>
            <span class="cn-btn-circle"><i class="ph-light ph-pencil-simple" aria-hidden="true"></i></span>
        </a>
        <form action="{{ route('bbh.delete', $bbh->id) }}" method="POST" class="inline-flex" x-data x-on:submit.prevent="if (confirm('Delete borrow record #{{ $bbh->id }}?')) $el.submit()">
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
            <div class="cn-detail-label">Borrower</div>
            <div class="cn-detail-value">{{ $bbh->user->name ?? 'User #' . $bbh->user_id }}</div>
        </div>
        <div class="cn-detail-item">
            <div class="cn-detail-label">Book</div>
            <div class="cn-detail-value">{{ $bbh->book->title ?? 'Book #' . $bbh->book_id }} (ID #{{ $bbh->book_id }})</div>
        </div>
        <div class="cn-detail-item">
            <div class="cn-detail-label">Borrowed Date</div>
            <div class="cn-detail-value tabular-nums">{{ $bbh->borrow_date }}</div>
        </div>
        <div class="cn-detail-item">
            <div class="cn-detail-label">Returned Date</div>
            <div class="cn-detail-value tabular-nums">{{ $bbh->return_date ?: 'Not yet returned' }}</div>
        </div>
    </div>
</section>
@endsection
