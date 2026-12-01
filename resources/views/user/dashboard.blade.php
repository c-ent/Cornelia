@extends('layouts.app')
@section('title', 'Dashboard — Cornelia')
@section('crumb', 'Reading Room / Dashboard')

@section('content')
@php
    $user = auth()->user();
    $activeLoans = \App\Models\BorrowHistory::with('book')
        ->where('user_id', $user->id)
        ->whereNull('return_date')
        ->latest('id')
        ->get();
    $returnedCount = \App\Models\BorrowHistory::where('user_id', $user->id)
        ->whereNotNull('return_date')
        ->count();
    $totalUserLoans = $activeLoans->count() + $returnedCount;
    $availableBooks = \App\Models\Book::where('copies', '>', 0)->count();
    $limit = max(1, (int) ($user->borrowing_limit ?? 10));
    $usagePct = min(100, round(($activeLoans->count() / $limit) * 100));

    $months = collect(range(5, 0))->map(fn ($i) => \Carbon\Carbon::today()->startOfMonth()->subMonths($i));
    $userHistory = \App\Models\BorrowHistory::where('user_id', $user->id)
        ->where('borrow_date', '>=', \Carbon\Carbon::today()->startOfMonth()->subMonths(5)->toDateString())
        ->get(['borrow_date', 'return_date']);

    $monthLabels = $months->map(fn ($m) => $m->format('M Y'))->values();
    $monthlyBorrowed = $months->map(function ($m) use ($userHistory) {
        $prefix = $m->format('Y-m');
        return $userHistory->filter(fn ($r) => str_starts_with((string) $r->borrow_date, $prefix))->count();
    })->values();
    $monthlyReturned = $months->map(function ($m) use ($userHistory) {
        $prefix = $m->format('Y-m');
        return $userHistory->filter(fn ($r) => $r->return_date && str_starts_with((string) $r->return_date, $prefix))->count();
    })->values();
@endphp

<div class="cn-page-header" data-reveal>
    <div>
        <span class="cn-eyebrow">Reading Room</span>
        <h1 class="cn-page-title">Welcome back, {{ $user->name }}</h1>
        <p class="cn-page-subtitle">Track your active loans, reading pace, and available books in the catalog.</p>
    </div>
    <div class="flex flex-wrap gap-3">
        <a href="{{ route('books') }}" wire:navigate class="group cn-btn cn-btn-primary cn-btn-pill">
            <span>Browse Books</span>
            <span class="cn-btn-circle"><i class="ph-light ph-arrow-up-right" aria-hidden="true"></i></span>
        </a>
        <a href="{{ route('borrow.history') }}" wire:navigate class="group cn-btn cn-btn-secondary cn-btn-pill">
            <span>Borrowing History</span>
            <span class="cn-btn-circle"><i class="ph-light ph-clock-counter-clockwise" aria-hidden="true"></i></span>
        </a>
    </div>
</div>

<section class="cn-stats-grid" aria-label="Your reading summary" data-reveal data-reveal-delay="1">
    <div class="cn-stat-card">
        <div class="cn-stat-core">
            <div class="flex-1">
                <p class="cn-stat-label">Currently Borrowed</p>
                <p class="cn-stat-value">{{ $activeLoans->count() }} <span class="text-base font-medium text-[var(--cn-text-muted)]">/ {{ $user->borrowing_limit ?? 0 }}</span></p>
                <div class="cn-progress-track" aria-label="Borrowing limit usage">
                    <div class="cn-progress-fill" style="width: {{ $usagePct }}%;"></div>
                </div>
            </div>
            <span class="cn-stat-icon cn-stat-icon--amber" aria-hidden="true"><i class="ph-light ph-book-bookmark"></i></span>
        </div>
    </div>
    <div class="cn-stat-card">
        <div class="cn-stat-core">
            <div>
                <p class="cn-stat-label">Books Returned</p>
                <p class="cn-stat-value">{{ $returnedCount }}</p>
                <p class="cn-stat-hint">Completed loans</p>
            </div>
            <span class="cn-stat-icon" aria-hidden="true"><i class="ph-light ph-check-circle"></i></span>
        </div>
    </div>
    <div class="cn-stat-card">
        <div class="cn-stat-core">
            <div>
                <p class="cn-stat-label">Total Reads</p>
                <p class="cn-stat-value">{{ $totalUserLoans }}</p>
                <p class="cn-stat-hint">Lifetime borrowings</p>
            </div>
            <span class="cn-stat-icon cn-stat-icon--sage" aria-hidden="true"><i class="ph-light ph-bookmarks"></i></span>
        </div>
    </div>
    <div class="cn-stat-card">
        <div class="cn-stat-core">
            <div>
                <p class="cn-stat-label">Available Titles</p>
                <p class="cn-stat-value">{{ $availableBooks }}</p>
                <p class="cn-stat-hint">Ready to borrow</p>
            </div>
            <span class="cn-stat-icon" aria-hidden="true"><i class="ph-light ph-books"></i></span>
        </div>
    </div>
</section>

<div class="grid grid-cols-1 gap-6 md:grid-cols-12" data-reveal data-reveal-delay="2">
    <div class="md:col-span-7">
        <section class="cn-card h-full">
            <div class="cn-card-core">
                <div class="cn-card-header">
                    <h2 class="cn-card-title">Your Active Loans</h2>
                    <a href="{{ route('borrow.history') }}" wire:navigate class="group cn-btn cn-btn-secondary cn-btn-sm cn-btn-pill">
                        <span>Full history</span>
                        <span class="cn-btn-circle"><i class="ph-light ph-arrow-right" aria-hidden="true"></i></span>
                    </a>
                </div>

                @if ($activeLoans->isEmpty())
                    <div class="cn-empty">
                        <i class="ph-light ph-book-open" aria-hidden="true"></i>
                        <p class="cn-empty-title">No books currently checked out</p>
                        <p class="mb-4 text-sm">Explore the catalog to borrow your next read.</p>
                        <a href="{{ route('books') }}" wire:navigate class="group cn-btn cn-btn-primary cn-btn-sm cn-btn-pill">
                            <span>Browse Catalog</span>
                            <span class="cn-btn-circle"><i class="ph-light ph-arrow-up-right" aria-hidden="true"></i></span>
                        </a>
                    </div>
                @else
                    <div class="cn-table-wrap">
                        <table class="cn-table">
                            <thead>
                                <tr>
                                    <th data-sort-col>Title</th>
                                    <th data-sort-col>Author</th>
                                    <th data-sort-col>Borrowed Date</th>
                                    <th class="text-right">Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($activeLoans as $loan)
                                    <tr>
                                        <td class="font-semibold">{{ $loan->book->title ?? 'Book #' . $loan->book_id }}</td>
                                        <td class="text-[var(--cn-text-secondary)]">{{ $loan->book->author ?? '—' }}</td>
                                        <td class="font-mono text-xs tabular-nums">{{ $loan->borrow_date }}</td>
                                        <td class="text-right">
                                            <form method="POST" action="{{ route('book.return', ['bookId' => $loan->book->id, 'borrowedId' => $loan->id]) }}" class="inline">
                                                @csrf
                                                <button type="submit" class="cn-btn-return">
                                                    <i class="ph-light ph-arrow-u-up-left" aria-hidden="true"></i>
                                                    <span>Return</span>
                                                </button>
                                            </form>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @endif
            </div>
        </section>
    </div>

    <div class="md:col-span-5">
        <section class="cn-card h-full">
            <div class="cn-card-core">
                <div class="cn-card-header">
                    <div>
                        <h2 class="cn-card-title">Reading Activity (6 Months)</h2>
                        <p class="cn-page-subtitle mb-0 text-[0.83rem]">Monthly books borrowed and returned.</p>
                    </div>
                </div>
                <div class="cn-chart-box">
                    <canvas id="cnUserReadingChart" aria-label="6-month reading activity chart"></canvas>
                </div>
            </div>
        </section>
    </div>
</div>
@endsection

@push('scripts')
<script>
    (function () {
        if (typeof Chart === 'undefined') return;
        Chart.defaults.font.family = "'Plus Jakarta Sans', -apple-system, BlinkMacSystemFont, sans-serif";
        Chart.defaults.color = '#485850';
        Chart.defaults.plugins.tooltip.backgroundColor = '#12211B';
        Chart.defaults.plugins.tooltip.titleColor = '#FBF9F4';
        Chart.defaults.plugins.tooltip.bodyColor = '#C8D6CE';
        Chart.defaults.plugins.tooltip.padding = 10;
        Chart.defaults.plugins.tooltip.cornerRadius = 10;

        const el = document.getElementById('cnUserReadingChart');
        if (el) {
            new Chart(el, {
                type: 'bar',
                data: {
                    labels: @json($monthLabels),
                    datasets: [
                        {
                            label: 'Borrowed',
                            data: @json($monthlyBorrowed),
                            backgroundColor: '#28634D',
                            borderRadius: 8
                        },
                        {
                            label: 'Returned',
                            data: @json($monthlyReturned),
                            backgroundColor: '#9A8438',
                            borderRadius: 8
                        }
                    ]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: {
                        legend: { position: 'top', align: 'end', labels: { usePointStyle: true, boxWidth: 8 } }
                    },
                    scales: {
                        x: { grid: { display: false } },
                        y: { beginAtZero: true, ticks: { precision: 0 }, grid: { color: 'rgba(18, 33, 27, 0.06)' } }
                    }
                }
            });
        }
    })();
</script>
@endpush
