<?php

namespace App\Http\Controllers\Management;

use App\Http\Controllers\Controller;
use App\Models\Book;

class BooksController extends Controller
{
    public function details(Book $id)
    {
        return view('Management.BooksManagement.viewbook', ['book' => $id]);
    }
}
