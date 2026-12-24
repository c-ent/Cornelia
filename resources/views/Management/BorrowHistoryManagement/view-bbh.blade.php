@extends('layouts.app')
@section('title', 'Borrow Record #' . $bbh->id . ' — Cornelia')
@section('crumb', 'Borrow Records / #' . $bbh->id)

@section('content')
@php
    $isReturned = ! empty($bbh->return_date);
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
                {{ $bbh->borrow_status }}
            </span>
        </div>
        <h1 class="cn-page-title">Borrow Record #{{ $bbh->id }}</h1>
        <p class="cn-page-subtitle">{{ $bbh->book->title ?? 'Book #' . $bbh->book_id }} — {{ $bbh->user->name ?? 'User #' . $bbh->user_id }}</p>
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
