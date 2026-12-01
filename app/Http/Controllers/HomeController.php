<?php

namespace App\Http\Controllers;

use App\Models\Book;
use Illuminate\Http\Request;
use Illuminate\View\View; //!added

class HomeController extends Controller
{
    /**
     * Create a new controller instance.
     *
     * @return void
     */
    public function __construct()
    {
        // $this->middleware(['auth']);
    }
//!added below all
    /**
     * Show the application dashboard.
     *
     * @return \Illuminate\Contracts\Support\Renderable
     */
    public function index(): View
    {
        $totalBooks = Book::count();
        $availableCopies = (int) Book::where('copies', '>', 0)->sum('copies');
        $featuredBooks = Book::orderByDesc('copies')
            ->orderBy('title')
            ->take(6)
            ->get();

        $data = [
            'totalBooks' => $totalBooks,
            'availableCopies' => $availableCopies,
            'featuredBooks' => $featuredBooks,
        ];

        if (auth()->check()) {
            $data['role'] = auth()->user()->role->name;
        }

        return view('welcome', $data);
    } 

     /**
     * Show the application dashboard.
     *
     * @return \Illuminate\Contracts\Support\Renderable
     */

     public function superadminHome(): View
     {
         return view('superadmin.dashboard');
     }

    public function adminHome(): View
    {
        return view('admin.dashboard');
    }
  
    /**
     * Show the application dashboard.
     *
     * @return \Illuminate\Contracts\Support\Renderable
     */
    public function userHome(): View
    {
        return view('user.dashboard');
    }


 
  
}
