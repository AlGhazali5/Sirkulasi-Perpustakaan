<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\BookController;
use App\Http\Controllers\BookCopyController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\FineController;
use App\Http\Controllers\LoanController;
use App\Http\Controllers\MemberController;
use App\Http\Controllers\ReportsController;
use Illuminate\Support\Facades\Route;

Route::get('/', fn () => redirect('/login'));

Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login']);
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

Route::middleware('auth')->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    Route::resource('books', BookController::class);

    // Book copy routes
    Route::get('/book-copies', [BookCopyController::class, 'index'])->name('book-copies.index');
    Route::get('/books/{book}/copies/create', [BookCopyController::class, 'create'])->name('book-copies.create');
    Route::post('/books/{book}/copies', [BookCopyController::class, 'store'])->name('book-copies.store');
    Route::get('/book-copies/{bookCopy}/edit', [BookCopyController::class, 'edit'])->name('book-copies.edit');
    Route::put('/book-copies/{bookCopy}', [BookCopyController::class, 'update'])->name('book-copies.update');
    Route::delete('/book-copies/{bookCopy}', [BookCopyController::class, 'destroy'])->name('book-copies.destroy');

    Route::resource('members', MemberController::class);

    Route::resource('loans', LoanController::class)->only(['create', 'store', 'show']);
    Route::post('/loans/{loan}/extend', [LoanController::class, 'extend'])->name('loans.extend');
    Route::post('/loans/{loan}/return', [LoanController::class, 'return'])->name('loans.return');
    
    // Circulation route (combines loans and returns)
    Route::get('/circulation', [LoanController::class, 'index'])->name('circulation.index');

    Route::get('/fines', [FineController::class, 'index'])->name('fines.index');
    Route::get('/fines/{fine}', [FineController::class, 'show'])->name('fines.show');
    Route::post('/fines/{fine}/mark-paid', [FineController::class, 'markPaid'])->name('fines.mark-paid');

    Route::resource('categories', CategoryController::class)->only(['index', 'store', 'update', 'destroy']);
    
    // Reports routes
    Route::get('/reports', [ReportsController::class, 'index'])->name('reports.index');
    Route::get('/reports/generate-pdf', [ReportsController::class, 'generatePDF'])->name('reports.generate-pdf');
});
