<?php

use App\Http\Controllers\AdminController;
use App\Http\Controllers\BookController;
use App\Http\Controllers\ProfileController;
use App\Models\Book;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/dashboard', function () {
    $user = auth()->user();

    if ($user && $user->role === 'admin') {
        return redirect()->route('admin.dashboard');
    }

    return redirect()->route('beranda'); // kalau pengguna biasa
})->middleware(['auth'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

Route::middleware(['auth', 'verified'])->group(function () {

    // Route pengguna
    Route::middleware('role:pengguna')->group(function () {
        Route::get('/beranda', [BookController::class, 'index'])->name('beranda');
        Route::get('/buku/{book}', [BookController::class, 'show'])->name('book.show');
    });

    // Route admin
    Route::middleware(['auth'])->group(function () {
    Route::get('/admin/dashboard', [AdminController::class, 'index'])->name('admin.dashboard'); // <--- dashboard
    Route::get('/admin/buku/create', [AdminController::class, 'create'])->name('admin.book.create'); // <--- form tambah
    Route::post('/admin/buku', [AdminController::class, 'store'])->name('admin.book.store');
    Route::get('/admin/buku/{book}/edit', [AdminController::class, 'edit'])->name('admin.book.edit');
    Route::put('/admin/buku/{book}', [AdminController::class, 'update'])->name('admin.book.update');
    Route::delete('/admin/buku/{book}', [AdminController::class, 'destroy'])->name('admin.book.destroy');
});
});

require __DIR__.'/auth.php';
