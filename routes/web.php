<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\BookController;
use App\Http\Controllers\BorrowingController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\DashboardController;

Route::get('/register', [AuthController::class, 'showRegister'])
    ->name('register');
Route::post('/register', [AuthController::class, 'register'])
    ->name('register.store');
Route::get('/login', [AuthController::class, 'showLogin'])
    ->name('login');
Route::post('/login', [AuthController::class, 'login'])
    ->name('login.store');
Route::post('/logout', [AuthController::class, 'logout'])
    ->name('logout');

// Home: signed-in users land on the dashboard, guests on the book list
Route::get('/', function () {
    return auth()->check()
        ? redirect()->route('dashboard')
        : redirect()->route('books.index');
})->name('home');

// Signed-in users (staff + admin)
Route::middleware('auth')->group(function () {
    Route::get('/dashboard', DashboardController::class)->name('dashboard');

    // create / store / edit / update (must come BEFORE books/{book})
    Route::resource('books', BookController::class)
        ->except(['index', 'show', 'destroy']);

    Route::post('/books/{book}/borrow', [BorrowingController::class, 'store'])
        ->name('books.borrow');
    Route::get('/borrowings', [BorrowingController::class, 'index'])
        ->name('borrowings.index');
    Route::post('/borrowings/{borrowing}/return', [BorrowingController::class, 'returnBook'])
        ->name('borrowings.return');
});

// Admin only
Route::middleware(['auth', 'admin'])->group(function () {
    Route::delete('/books/{book}', [BookController::class, 'destroy'])
        ->name('books.destroy');

    Route::resource('categories', CategoryController::class)
        ->only(['index', 'store', 'destroy']);
});

// Public: anyone can browse the catalogue
Route::resource('books', BookController::class)->only(['index', 'show']);
