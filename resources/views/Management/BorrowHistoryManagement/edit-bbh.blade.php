@extends('layouts.app')
@section('title', 'Edit Borrow Record #' . $bbh->id . ' — Cornelia')
@section('crumb', 'Borrow Records / Edit #' . $bbh->id)

@section('content')
<div class="mb-3">
    <a href="{{ route('bbh.manage') }}" wire:navigate class="group cn-btn cn-btn-secondary cn-btn-sm cn-btn-pill">
        <span>Back to Borrow Records</span>
        <span class="cn-btn-circle"><i class="ph-light ph-arrow-left" aria-hidden="true"></i></span>
    </a>
</div>

<div class="cn-page-header">
    <div>
        <h1 class="cn-page-title">Edit Borrow Record #{{ $bbh->id }}</h1>
        <p class="cn-page-subtitle">Update borrower, dates, or return status.</p>
    </div>
</div>

<section class="cn-card cn-form-card">
    <form action="{{ route('bbh.update', $bbh->id) }}" method="POST">
        @csrf
        <div class="cn-form-grid">
            <div>
                <label for="borrower" class="cn-label">Borrower User ID</label>
                <input id="borrower" type="number" min="1" name="borrower" value="{{ old('borrower', $bbh->user_id) }}" class="cn-input tabular-nums" required>
                @error('borrower')
                    <span class="cn-field-error">{{ $message }}</span>
                @enderror
            </div>

            <div>
                <label for="bookborrowed" class="cn-label">Book ID</label>
                <input id="bookborrowed" type="number" min="1" name="bookborrowed" value="{{ old('bookborrowed', $bbh->book_id) }}" class="cn-input tabular-nums" required>
                @error('bookborrowed')
                    <span class="cn-field-error">{{ $message }}</span>
                @enderror
            </div>

            <div>
                <label for="dateborrowed" class="cn-label">Date Borrowed</label>
                <input id="dateborrowed" type="datetime-local" name="dateborrowed" value="{{ old('dateborrowed', $bbh->borrow_date) }}" class="cn-input tabular-nums" required>
                @error('dateborrowed')
                    <span class="cn-field-error">{{ $message }}</span>
                @enderror
            </div>

            <div>
                <label for="datereturned" class="cn-label">Date Returned</label>
                <input id="datereturned" type="datetime-local" name="datereturned" value="{{ old('datereturned', $bbh->return_date) }}" class="cn-input tabular-nums">
                @error('datereturned')
                    <span class="cn-field-error">{{ $message }}</span>
                @enderror
            </div>

            <div class="cn-field-full">
                <label for="borrowstatus" class="cn-label">Borrow Status</label>
                <select id="borrowstatus" name="borrowstatus" class="cn-select">
                    <option value="borrowed" {{ strtolower((string) old('borrowstatus', $bbh->borrow_status)) === 'borrowed' ? 'selected' : '' }}>Borrowed</option>
                    <option value="returned" {{ strtolower((string) old('borrowstatus', $bbh->borrow_status)) === 'returned' ? 'selected' : '' }}>Returned</option>
                </select>
                @error('borrowstatus')
                    <span class="cn-field-error">{{ $message }}</span>
                @enderror
            </div>
        </div>

        <div class="cn-form-actions">
            <button type="submit" class="group cn-btn cn-btn-primary cn-btn-pill">
                <span>Update Record</span>
                <span class="cn-btn-circle"><i class="ph-light ph-check" aria-hidden="true"></i></span>
            </button>
            <a href="{{ route('bbh.manage') }}" class="cn-btn cn-btn-secondary">Cancel</a>
        </div>
    </form>
</section>
@endsection
