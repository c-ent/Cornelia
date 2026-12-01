@extends('layouts.app')
@section('title', $book->title . ' — Book Details')
@section('crumb', 'Book Inventory / ' . $book->title)

@section('content')
@php
    $isAvailable = (int) $book->copies > 0;
    $variant = $book->id % 6;
@endphp

<div class="mb-3">
    <a href="{{ route('book.manage') }}" wire:navigate class="group cn-btn cn-btn-secondary cn-btn-sm cn-btn-pill">
        <span>Back to Inventory</span>
        <span class="cn-btn-circle"><i class="ph-light ph-arrow-left" aria-hidden="true"></i></span>
    </a>
</div>

<div class="cn-page-header">
    <div>
        <h1 class="cn-page-title">{{ $book->title }}</h1>
        <p class="cn-page-subtitle">by {{ $book->author }}</p>
    </div>
    <div class="flex flex-wrap items-center gap-2">
        <a href="{{ route('book.edit', $book->id) }}" class="group cn-btn cn-btn-primary cn-btn-pill">
            <span>Edit Book</span>
            <span class="cn-btn-circle"><i class="ph-light ph-pencil-simple" aria-hidden="true"></i></span>
        </a>
        <form action="{{ route('book.delete', $book->id) }}" method="POST" class="inline-flex" x-data x-on:submit.prevent="if (confirm('Delete &quot;{{ addslashes($book->title) }}&quot; from the catalog?')) $el.submit()">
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
    <div class="grid grid-cols-1 items-start gap-6 md:grid-cols-12">
        <div class="md:col-span-4 lg:col-span-3">
            <div class="cn-book-edition cn-book-edition--{{ $variant }} mb-0 max-w-[220px]">
                <div class="cn-book-edition-top">
                    <span class="cn-book-edition-id tabular-nums">#{{ str_pad((string) $book->id, 3, '0', STR_PAD_LEFT) }}</span>
                    <span class="cn-badge {{ $isAvailable ? 'cn-badge-success' : 'cn-badge-neutral' }}">
                        {{ $isAvailable ? $book->copies . ' left' : 'Out' }}
                    </span>
                </div>
                <div class="cn-book-edition-title" style="font-size: 1.25rem;">{{ $book->title }}</div>
                <div class="cn-book-edition-author">{{ $book->author }}</div>
            </div>
        </div>

        <div class="md:col-span-8 lg:col-span-9">
            <div class="cn-detail-grid mb-4">
                <div class="cn-detail-item">
                    <div class="cn-detail-label">Book ID</div>
                    <div class="cn-detail-value tabular-nums">#{{ $book->id }}</div>
                </div>
                <div class="cn-detail-item">
                    <div class="cn-detail-label">ISBN</div>
                    <div class="cn-detail-value tabular-nums">{{ $book->isbn }}</div>
                </div>
                <div class="cn-detail-item">
                    <div class="cn-detail-label">Copies in Stock</div>
                    <div class="cn-detail-value tabular-nums">{{ $book->copies }}</div>
                </div>
            </div>

            <div class="cn-synopsis-well">
                <div class="cn-detail-label mb-2">Description</div>
                <p class="mb-0" style="color: var(--cn-text-secondary);">{{ $book->description ?: 'No description provided.' }}</p>
            </div>
        </div>
    </div>
</section>
@endsection
