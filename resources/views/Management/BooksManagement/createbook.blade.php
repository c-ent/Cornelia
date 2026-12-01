@extends('layouts.app')
@section('title', 'Add Book — Cornelia')
@section('crumb', 'Book Inventory / Add Book')

@section('content')
<div class="mb-3">
    <a href="{{ route('book.manage') }}" wire:navigate class="group cn-btn cn-btn-secondary cn-btn-sm cn-btn-pill">
        <span>Back to Inventory</span>
        <span class="cn-btn-circle"><i class="ph-light ph-arrow-left" aria-hidden="true"></i></span>
    </a>
</div>

<div class="cn-page-header">
    <div>
        <h1 class="cn-page-title">Add New Book</h1>
        <p class="cn-page-subtitle">Enter bibliographic details and initial shelf copy count.</p>
    </div>
</div>

<section class="cn-card cn-form-card">
    <form action="{{ route('book.store') }}" method="POST">
        @csrf
        <div class="cn-form-grid">
            <div class="cn-field-full">
                <label for="title" class="cn-label">Book Title</label>
                <input id="title" type="text" name="title" value="{{ old('title') }}" class="cn-input" placeholder="e.g. The Pragmatic Programmer" required>
                @error('title')
                    <span class="cn-field-error">{{ $message }}</span>
                @enderror
            </div>

            <div class="cn-field-full">
                <label for="author" class="cn-label">Author</label>
                <input id="author" type="text" name="author" value="{{ old('author') }}" class="cn-input" placeholder="e.g. Andrew Hunt, David Thomas" required>
                @error('author')
                    <span class="cn-field-error">{{ $message }}</span>
                @enderror
            </div>

            <div class="cn-field-full">
                <label for="description" class="cn-label">Description</label>
                <textarea id="description" name="description" rows="3" class="cn-textarea" placeholder="Brief synopsis or edition notes" required>{{ old('description') }}</textarea>
                @error('description')
                    <span class="cn-field-error">{{ $message }}</span>
                @enderror
            </div>

            <div>
                <label for="isbn" class="cn-label">ISBN</label>
                <input id="isbn" type="number" name="isbn" value="{{ old('isbn') }}" class="cn-input tabular-nums" placeholder="9780135957059" required>
                @error('isbn')
                    <span class="cn-field-error">{{ $message }}</span>
                @enderror
            </div>

            <div>
                <label for="copies" class="cn-label">Number of Copies</label>
                <input id="copies" type="number" min="0" name="copies" value="{{ old('copies', 1) }}" class="cn-input tabular-nums" required>
                @error('copies')
                    <span class="cn-field-error">{{ $message }}</span>
                @enderror
            </div>
        </div>

        <div class="cn-form-actions">
            <button type="submit" class="group cn-btn cn-btn-primary cn-btn-pill">
                <span>Save Book</span>
                <span class="cn-btn-circle"><i class="ph-light ph-check" aria-hidden="true"></i></span>
            </button>
            <a href="{{ route('book.manage') }}" class="cn-btn cn-btn-secondary">Cancel</a>
        </div>
    </form>
</section>
@endsection
