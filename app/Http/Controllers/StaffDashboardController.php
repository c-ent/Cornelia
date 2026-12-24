<?php

namespace App\Http\Controllers;

use App\Models\Book;
use App\Models\BorrowHistory;
use App\Models\User;
use Carbon\Carbon;

/** The one dashboard for admins and superadmins. */
class StaffDashboardController extends Controller
{
    public function __invoke()
    {
        $isSuper = auth()->user()->role->name === 'superadmin';

        $totalLoans = BorrowHistory::count();
        $activeBorrows = BorrowHistory::active()->count();
        $returnedCount = $totalLoans - $activeBorrows;

        $days = collect(range(13, 0))->map(fn ($i) => Carbon::today()->subDays($i));
        $since = Carbon::today()->subDays(13)->toDateString();
        $recent = BorrowHistory::where('borrow_date', '>=', $since)
            ->orWhere('return_date', '>=', $since)
            ->get(['borrow_date', 'return_date']);
        $perDay = fn (string $column) => $days->map(
            fn ($day) => $recent->filter(fn ($r) => str_starts_with((string) $r->$column, $day->toDateString()))->count()
        )->values();

        $topBooks = BorrowHistory::selectRaw('book_id, COUNT(*) as borrow_count')
            ->groupBy('book_id')
            ->orderByDesc('borrow_count')
            ->with('book')
            ->take(5)
            ->get();

        return view('dashboard.staff', [
            'isSuper' => $isSuper,
            'totalBooks' => Book::count(),
            'availableCopies' => Book::totalAvailable(),
            'outOfStockCount' => Book::outOfStock()->count(),
            'totalLoans' => $totalLoans,
            'activeBorrows' => $activeBorrows,
            'returnedCount' => $returnedCount,
            'returnRate' => $totalLoans > 0 ? round(($returnedCount / $totalLoans) * 100) : 0,
            'memberCount' => $isSuper ? User::count() : User::where('role_id', 3)->count(),
            'activeBorrowers' => BorrowHistory::active()->distinct()->count('user_id'),
            'lowStockBooks' => Book::withCount('activeLoans')->lowStock()->take(5)->get(),
            'recentRecords' => BorrowHistory::with(['user', 'book'])->latest('id')->take(6)->get(),
            'chartLabels' => $days->map(fn ($day) => $day->format('M j'))->values(),
            'borrowedSeries' => $perDay('borrow_date'),
            'returnedSeries' => $perDay('return_date'),
            'topBooks' => $topBooks,
            'maxBorrowCount' => max(1, (int) ($topBooks->first()->borrow_count ?? 1)),
        ]);
    }
}
