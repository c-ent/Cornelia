@extends('layouts.app')
@section('title', 'Admin Dashboard — Cornelia')
@section('crumb', 'Admin / Analytics & Overview')

@section('content')
@php
    $totalBooks = \App\Models\Book::count();
    $availableCopies = \App\Models\Book::sum('copies');
    $outOfStockCount = \App\Models\Book::where('copies', '<=', 0)->count();

    $totalLoans = \App\Models\BorrowHistory::count();
    $activeBorrows = \App\Models\BorrowHistory::where('borrow_status', 'Borrowed')->orWhereNull('return_date')->count();
    $returnedCount = max(0, $totalLoans - $activeBorrows);
    $returnRate = $totalLoans > 0 ? round(($returnedCount / $totalLoans) * 100) : 0;

    $memberCount = \App\Models\User::where('role_id', 3)->count();
    $activeBorrowers = \App\Models\BorrowHistory::whereNull('return_date')->distinct('user_id')->count('user_id');

    $lowStockBooks = \App\Models\Book::where('copies', '<=', 2)->orderBy('copies')->take(5)->get();
    $recentRecords = \App\Models\BorrowHistory::with(['user', 'book'])->latest('id')->take(6)->get();

    $days = collect(range(13, 0))->map(fn ($i) => \Carbon\Carbon::today()->subDays($i));
    $allRecentHistory = \App\Models\BorrowHistory::where('borrow_date', '>=', \Carbon\Carbon::today()->subDays(13)->toDateString())
        ->orWhere('return_date', '>=', \Carbon\Carbon::today()->subDays(13)->toDateString())
        ->get(['borrow_date', 'return_date']);

    $chartLabels = $days->map(fn ($d) => $d->format('M j'))->values();
    $borrowedSeries = $days->map(function ($d) use ($allRecentHistory) {
        $dateStr = $d->toDateString();
        return $allRecentHistory->filter(fn ($r) => str_starts_with((string) $r->borrow_date, $dateStr))->count();
    })->values();
    $returnedSeries = $days->map(function ($d) use ($allRecentHistory) {
        $dateStr = $d->toDateString();
        return $allRecentHistory->filter(fn ($r) => $r->return_date && str_starts_with((string) $r->return_date, $dateStr))->count();
    })->values();

    $topBooks = \App\Models\BorrowHistory::selectRaw('book_id, COUNT(*) as borrow_count')
        ->groupBy('book_id')
        ->orderByDesc('borrow_count')
        ->with('book')
        ->take(5)
        ->get();
    $maxBorrowCount = max(1, (int) ($topBooks->first()->borrow_count ?? 1));
@endphp

<div class="cn-page-header" data-reveal>
    <div>
        <span class="cn-eyebrow">Admin Overview</span>
        <h1 class="cn-page-title">Welcome back, {{ auth()->user()->name }}</h1>
        <p class="cn-page-subtitle">Manage book inventory, member accounts, and daily circulation trends.</p>
    </div>
    <div class="flex flex-wrap gap-3">
        <a href="{{ route('book.create') }}" class="group cn-btn cn-btn-primary cn-btn-pill">
            <span>Add Book</span>
            <span class="cn-btn-circle"><i class="ph-light ph-plus" aria-hidden="true"></i></span>
        </a>
        <a href="{{ route('bbh.create') }}" class="group cn-btn cn-btn-secondary cn-btn-pill">
            <span>Record Borrow</span>
            <span class="cn-btn-circle"><i class="ph-light ph-book-bookmark" aria-hidden="true"></i></span>
        </a>
    </div>
</div>

<section class="cn-stats-grid" aria-label="Library summary" data-reveal data-reveal-delay="1">
    <div class="cn-stat-card">
        <div class="cn-stat-core">
            <div>
                <p class="cn-stat-label">Catalog Titles</p>
                <p class="cn-stat-value">{{ $totalBooks }}</p>
                <p class="cn-stat-hint">{{ $availableCopies }} on shelf · {{ $outOfStockCount }} out</p>
            </div>
            <span class="cn-stat-icon" aria-hidden="true"><i class="ph-light ph-books"></i></span>
        </div>
    </div>
    <div class="cn-stat-card">
        <div class="cn-stat-core">
            <div>
                <p class="cn-stat-label">Active Borrowings</p>
                <p class="cn-stat-value">{{ $activeBorrows }}</p>
                <p class="cn-stat-hint">{{ $activeBorrowers }} active readers</p>
            </div>
            <span class="cn-stat-icon cn-stat-icon--amber" aria-hidden="true"><i class="ph-light ph-arrow-up-right"></i></span>
        </div>
    </div>
    <div class="cn-stat-card">
        <div class="cn-stat-core">
            <div>
                <p class="cn-stat-label">Completed Returns</p>
                <p class="cn-stat-value">{{ $returnedCount }}</p>
                <p class="cn-stat-hint">{{ $returnRate }}% of {{ $totalLoans }} total loans</p>
            </div>
            <span class="cn-stat-icon" aria-hidden="true"><i class="ph-light ph-check-circle"></i></span>
        </div>
    </div>
    <div class="cn-stat-card">
        <div class="cn-stat-core">
            <div>
                <p class="cn-stat-label">Library Members</p>
                <p class="cn-stat-value">{{ $memberCount }}</p>
                <p class="cn-stat-hint">Active reader accounts</p>
            </div>
            <span class="cn-stat-icon cn-stat-icon--sage" aria-hidden="true"><i class="ph-light ph-users"></i></span>
        </div>
    </div>
</section>

<div class="mb-6 grid grid-cols-1 gap-6 md:grid-cols-12" data-reveal data-reveal-delay="2">
    <div class="md:col-span-8">
        <section class="cn-card h-full">
            <div class="cn-card-core">
                <div class="cn-card-header">
                    <div>
                        <h2 class="cn-card-title">Circulation Activity (Last 14 Days)</h2>
                        <p class="cn-page-subtitle mb-0 text-[0.83rem]">Daily books borrowed compared with books returned.</p>
                    </div>
                </div>
                <div class="cn-chart-box">
                    <canvas id="cnCirculationChart" aria-label="14-day borrowing and return activity chart"></canvas>
                </div>
            </div>
        </section>
    </div>

    <div class="md:col-span-4">
        <section class="cn-card h-full">
            <div class="cn-card-core">
                <div class="cn-card-header">
                    <div>
                        <h2 class="cn-card-title">Catalog &amp; Loan Split</h2>
                        <p class="cn-page-subtitle mb-0 text-[0.83rem]">Shelf copies vs. active checkouts.</p>
                    </div>
                </div>
                <div class="cn-chart-box cn-chart-box--sm">
                    <canvas id="cnInventoryChart" aria-label="Catalog and loan distribution chart"></canvas>
                </div>
            </div>
        </section>
    </div>
</div>

<div class="grid grid-cols-1 gap-6 md:grid-cols-12" data-reveal data-reveal-delay="3">
    <div class="md:col-span-8">
        <section class="cn-card h-full">
            <div class="cn-card-core">
                <div class="cn-card-header">
                    <h2 class="cn-card-title">Recent Borrowing Activity</h2>
                    <a href="{{ route('bbh.manage') }}" wire:navigate class="group cn-btn cn-btn-secondary cn-btn-sm cn-btn-pill">
                        <span>View all</span>
                        <span class="cn-btn-circle"><i class="ph-light ph-arrow-right" aria-hidden="true"></i></span>
                    </a>
                </div>

                @if ($recentRecords->isEmpty())
                    <div class="cn-empty">
                        <i class="ph-light ph-notebook" aria-hidden="true"></i>
                        <p class="cn-empty-title">No borrowing activity yet</p>
                        <p class="mb-0 text-sm">New loans and returns will appear here automatically.</p>
                    </div>
                @else
                    <div class="cn-table-wrap">
                        <table class="cn-table">
                            <thead>
                                <tr>
                                    <th data-sort-col>ID</th>
                                    <th data-sort-col>Borrower</th>
                                    <th data-sort-col>Book</th>
                                    <th data-sort-col>Borrowed</th>
                                    <th data-sort-col>Status</th>
                                    <th class="text-right">Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($recentRecords as $record)
                                    @php
                                        $isReturned = strtolower((string) $record->borrow_status) === 'returned' || !empty($record->return_date);
                                    @endphp
                                    <tr>
                                        <td class="font-mono text-xs font-medium tabular-nums">#{{ $record->id }}</td>
                                        <td>{{ $record->user->name ?? 'Unknown' }}</td>
                                        <td class="font-semibold">{{ $record->book->title ?? 'Book #' . $record->book_id }}</td>
                                        <td class="font-mono text-xs tabular-nums">{{ $record->borrow_date }}</td>
                                        <td>
                                            <span class="cn-badge {{ $isReturned ? 'cn-badge-success' : 'cn-badge-warning' }}">
                                                {{ $isReturned ? 'Returned' : 'Borrowed' }}
                                            </span>
                                        </td>
                                        <td class="text-right">
                                            <a href="{{ route('bbh.details', $record->id) }}" wire:navigate class="cn-icon-btn" title="View record" aria-label="View borrow record {{ $record->id }}">
                                                <i class="ph-light ph-eye" aria-hidden="true"></i>
                                            </a>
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

    <div class="flex flex-col gap-6 md:col-span-4">
        <section class="cn-card">
            <div class="cn-card-core">
                <div class="cn-card-header">
                    <h2 class="cn-card-title">Most Borrowed</h2>
                    <a href="{{ route('book.manage') }}" wire:navigate class="cn-btn cn-btn-secondary cn-btn-sm">Catalog</a>
                </div>
                @if ($topBooks->isEmpty())
                    <p class="mb-0 text-sm text-[var(--cn-text-muted)]">No borrow history recorded yet.</p>
                @else
                    <div class="flex flex-col gap-2.5">
                        @foreach ($topBooks as $item)
                            @php
                                $pct = round(($item->borrow_count / $maxBorrowCount) * 100);
                            @endphp
                            <div class="cn-rank-row">
                                <div class="min-w-0 flex-1">
                                    <div class="flex items-center justify-between gap-2">
                                        <span class="truncate text-sm font-semibold">{{ $item->book->title ?? 'Book #' . $item->book_id }}</span>
                                        <span class="cn-badge cn-badge-success tabular-nums">{{ $item->borrow_count }}</span>
                                    </div>
                                    <div class="cn-rank-bar-wrap">
                                        <div class="cn-rank-bar" style="width: {{ $pct }}%;"></div>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                @endif
            </div>
        </section>

        <section class="cn-card">
            <div class="cn-card-core">
                <div class="cn-card-header">
                    <h2 class="cn-card-title">Inventory Attention</h2>
                    <a href="{{ route('book.manage') }}" wire:navigate class="cn-btn cn-btn-secondary cn-btn-sm">Manage</a>
                </div>

                @if ($lowStockBooks->isEmpty())
                    <div class="cn-empty py-4">
                        <i class="ph-light ph-check-circle" aria-hidden="true"></i>
                        <p class="cn-empty-title">All titles well stocked</p>
                    </div>
                @else
                    <div class="flex flex-col gap-2.5">
                        @foreach ($lowStockBooks as $lowBook)
                            <a href="{{ route('book.edit', $lowBook->id) }}" class="cn-detail-item flex items-center justify-between gap-2 no-underline">
                                <div class="min-w-0">
                                    <div class="truncate text-sm font-semibold text-[var(--cn-text)]">{{ $lowBook->title }}</div>
                                    <div class="text-xs text-[var(--cn-text-muted)]">{{ $lowBook->author }}</div>
                                </div>
                                <span class="cn-badge tabular-nums {{ (int) $lowBook->copies === 0 ? 'cn-badge-danger' : 'cn-badge-warning' }}">
                                    {{ $lowBook->copies }} left
                                </span>
                            </a>
                        @endforeach
                    </div>
                @endif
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

        const circEl = document.getElementById('cnCirculationChart');
        if (circEl) {
            new Chart(circEl, {
                type: 'line',
                data: {
                    labels: @json($chartLabels),
                    datasets: [
                        {
                            label: 'Borrowed',
                            data: @json($borrowedSeries),
                            borderColor: '#28634D',
                            backgroundColor: 'rgba(40, 99, 77, 0.12)',
                            borderWidth: 2,
                            tension: 0.36,
                            fill: true,
                            pointRadius: 3,
                            pointBackgroundColor: '#28634D'
                        },
                        {
                            label: 'Returned',
                            data: @json($returnedSeries),
                            borderColor: '#9A8438',
                            backgroundColor: 'rgba(154, 132, 56, 0.1)',
                            borderWidth: 2,
                            tension: 0.36,
                            fill: true,
                            pointRadius: 3,
                            pointBackgroundColor: '#9A8438'
                        }
                    ]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    interaction: { mode: 'index', intersect: false },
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

        const invEl = document.getElementById('cnInventoryChart');
        if (invEl) {
            new Chart(invEl, {
                type: 'doughnut',
                data: {
                    labels: ['Copies on Shelf', 'Active Loans', 'Out-of-Stock Titles'],
                    datasets: [{
                        data: [{{ (int) $availableCopies }}, {{ (int) $activeBorrows }}, {{ (int) $outOfStockCount }}],
                        backgroundColor: ['#28634D', '#9A8438', '#B35237'],
                        borderColor: '#FFFFFF',
                        borderWidth: 3
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    cutout: '68%',
                    plugins: {
                        legend: { position: 'bottom', labels: { usePointStyle: true, boxWidth: 8, padding: 14 } }
                    }
                }
            });
        }
    })();
</script>
@endpush
