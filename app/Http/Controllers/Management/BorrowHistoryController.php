<?php

namespace App\Http\Controllers\Management;

use App\Http\Controllers\Controller;
use App\Models\Book;
use App\Models\BorrowHistory;

class BorrowHistoryController extends Controller
{
    public function details(BorrowHistory $id)
    {
        return view('Management.BorrowHistoryManagement.view-bbh', ['bbh' => $id]);
    }

    public function viewBook(Book $id)
    {
        return view('Management.Books.book-details', ['book' => $id]);
    }

    public function returnBook(BorrowHistory $loan)
    {
        // Only the borrower may return it.
        abort_unless((int) $loan->user_id === (int) auth()->id(), 404);

        if (! $loan->markReturned()) {
            return redirect()->back()->with('error', 'This book was already returned');
        }

        return redirect()->back()->with('success', 'Book returned successfully');
    }
}
