@extends('layouts.app')
@section('title', 'Record Borrow — Cornelia')
@section('crumb', 'Borrow Records / Record Borrow')

@section('content')
<div class="mb-3">
    <a href="{{ route('bbh.manage') }}" wire:navigate class="group cn-btn cn-btn-secondary cn-btn-sm cn-btn-pill">
        <span>Back to Borrow Records</span>
        <span class="cn-btn-circle"><i class="ph-light ph-arrow-left" aria-hidden="true"></i></span>
    </a>
</div>

<div class="cn-page-header">
    <div>
        <h1 class="cn-page-title">Record Borrow</h1>
        <p class="cn-page-subtitle">Log a new book checkout or completed loan record.</p>
    </div>
</div>

<section class="cn-card cn-form-card">
    <form action="{{ route('bbh.store') }}" method="POST">
        @csrf
        <div class="cn-form-grid">
            <div>
                <label for="borrower" class="cn-label">Borrower User ID</label>
                <input id="borrower" type="number" min="1" name="borrower" value="{{ old('borrower') }}" class="cn-input tabular-nums" placeholder="e.g. 3" required>
                @error('borrower')
                    <span class="cn-field-error">{{ $message }}</span>
                @enderror
            </div>

            <div>
                <label for="bookborrowed" class="cn-label">Book ID</label>
                <input id="bookborrowed" type="number" min="1" name="bookborrowed" value="{{ old('bookborrowed') }}" class="cn-input tabular-nums" placeholder="e.g. 12" required>
                @error('bookborrowed')
                    <span class="cn-field-error">{{ $message }}</span>
                @enderror
            </div>

            <div>
                <label for="dateborrowed" class="cn-label">Date Borrowed</label>
                <input id="dateborrowed" type="date" name="dateborrowed" value="{{ old('dateborrowed', date('Y-m-d')) }}" class="cn-input tabular-nums" required>
                @error('dateborrowed')
                    <span class="cn-field-error">{{ $message }}</span>
                @enderror
            </div>

            <div>
                <label for="datereturned" class="cn-label">Date Returned (optional)</label>
                <input id="datereturned" type="date" name="datereturned" value="{{ old('datereturned') }}" class="cn-input tabular-nums">
                @error('datereturned')
                    <span class="cn-field-error">{{ $message }}</span>
                @enderror
            </div>

            <div class="cn-field-full">
                <label for="borrowstatus" class="cn-label">Borrow Status</label>
                <select id="borrowstatus" name="borrowstatus" class="cn-select">
                    <option value="borrowed" {{ old('borrowstatus') === 'borrowed' ? 'selected' : '' }}>Borrowed</option>
                    <option value="returned" {{ old('borrowstatus') === 'returned' ? 'selected' : '' }}>Returned</option>
                </select>
                @error('borrowstatus')
                    <span class="cn-field-error">{{ $message }}</span>
                @enderror
            </div>
        </div>

        <div class="cn-form-actions">
            <button type="submit" class="group cn-btn cn-btn-primary cn-btn-pill">
                <span>Save Record</span>
                <span class="cn-btn-circle"><i class="ph-light ph-check" aria-hidden="true"></i></span>
            </button>
            <a href="{{ route('bbh.manage') }}" class="cn-btn cn-btn-secondary">Cancel</a>
        </div>
    </form>
</section>
@endsection
