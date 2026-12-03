<?php

use App\Http\Controllers\AboutController;
use App\Http\Controllers\ContactController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ReviewController;
use App\Http\Controllers\VariantController;
use Illuminate\Support\Facades\Route;

Route::get('/', HomeController::class)->name('home');

Route::get('/menu', [VariantController::class, 'index'])->name('varian.index');
Route::get('/menu/{variant}', [VariantController::class, 'show'])->name('varian.show');
Route::get('/tentang', AboutController::class)->name('tentang');
Route::get('/kontak', ContactController::class)->name('kontak');

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::post('/menu/{variant}/ulasan', [ReviewController::class, 'store'])->name('ulasan.store');
    Route::get('/ulasan-saya', [ReviewController::class, 'mine'])->name('ulasan.mine');
    Route::get('/ulasan/{review}/edit', [ReviewController::class, 'edit'])->name('ulasan.edit');
    Route::patch('/ulasan/{review}', [ReviewController::class, 'update'])->name('ulasan.update');
    Route::delete('/ulasan/{review}', [ReviewController::class, 'destroy'])->name('ulasan.destroy');

    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';