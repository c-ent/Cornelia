<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\RegisterController;
use App\Http\Controllers\Auth\LogoutController;
use App\Http\Middleware\CheckRole;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\StaffDashboardController;
use App\Http\Controllers\Management\UserManagementController;
use App\Http\Controllers\Management\BooksController;
use App\Http\Controllers\Management\BorrowHistoryController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/


//Home
Route::get('/', [HomeController::class, 'index'])->name('home');


// Routes for guests
Route::middleware(['guest'])->group(function () {
    Route::get('/login', [LoginController::class, 'showLoginForm'])->name('login');
    Route::get('/register', [RegisterController::class, 'showRegisterForm'])->name('register');
    // Five attempts a minute per visitor, to slow password guessing and bulk sign-ups.
    Route::middleware('throttle:5,1')->group(function () {
        Route::post('/login', [LoginController::class, 'login']);
        Route::post('/register', [RegisterController::class, 'register']);
    });
});

//Routes for authenticated users
Route::middleware(['auth'])->group(function () {
    Route::get('/logout', [LogoutController::class, 'perform'])->name('logout');
});


// Routes for Superadmins
Route::middleware(['auth', 'CheckRole:superadmin'])->group(function () {
    Route::get('/superadmin', StaffDashboardController::class)->name('superadmin.home');
});

// Routes for Admins
Route::middleware(['auth', 'CheckRole:admin'])->group(function () {
    Route::get('/admin', StaffDashboardController::class)->name('admin.home');
});

// Routes for Users
Route::middleware(['auth', 'CheckRole:user'])->group(function () {
    Route::get('/user', [HomeController::class, 'userHome'])->name('user.home');
});

// Management. Creating, editing and deleting happen in the Livewire managers on the list pages.
Route::middleware(['auth', 'CheckRole:admin,superadmin'])->group(function () {
    Route::view('/manage/users', 'Management.Usermanagement.users')->name('user.manage');
    Route::get('/view/user/{id}', [UserManagementController::class, 'details'])->name('user.details');

    Route::view('/manage/books', 'Management.BooksManagement.books')->name('book.manage');
    Route::get('/view/book/{id}', [BooksController::class, 'details'])->name('book.details');

    Route::view('/manage/bbh', 'Management.BorrowHistoryManagement.bbh')->name('bbh.manage');
    Route::view('/manage/borrowed', 'Management.BorrowHistoryManagement.bbh-borrowed')->name('bbh.borrowed');
    Route::view('/manage/returned', 'Management.BorrowHistoryManagement.bbh-returned')->name('bbh.returned');
    Route::get('/view/bbh/{id}', [BorrowHistoryController::class, 'details'])->name('bbh.details');
});

// Borrowing and Returning Books
Route::middleware(['auth', 'CheckRole:superadmin,admin,user'])->group(function () {
    Route::view('/books', 'Management.Books.books')->name('books');
    Route::get('/book/{id}', [BorrowHistoryController::class, 'viewBook'])->name('book.view'); //View
    Route::view('/books/borrowhistory', 'Management.Books.borrowinghistory')->name('borrow.history');
    Route::post('/books/return/{loan}', [BorrowHistoryController::class, 'returnBook'])->name('book.return');
});
