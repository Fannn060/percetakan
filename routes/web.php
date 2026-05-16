<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\CustomerController;
use App\Http\Controllers\HomeController;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;

// Dashboard redirect berdasarkan role
Route::get('/dashboard', function () {
    if (Auth::user()->role === 'admin') {
        return redirect()->route('admin.dashboard');
    } else {
        return redirect()->route('customer.dashboard');
    }
})->middleware('auth')->name('dashboard');

// Public Routes
Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/layanan', [HomeController::class, 'layanan'])->name('layanan');
Route::get('/review', [HomeController::class, 'review'])->name('review');
Route::get('/kontak', [HomeController::class, 'kontak'])->name('kontak');

// Simpan Review (Auth required)
Route::middleware('auth')->group(function () {
    Route::post('/review/store', [HomeController::class, 'storeReview'])->name('review.store');
});

// Auth Routes (dari Breeze)
Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
    
    // Customer Routes
    Route::middleware('role:customer')->group(function () {
        Route::get('/dashboard', [CustomerController::class, 'index'])->name('customer.dashboard');
        Route::get('/pesan', [CustomerController::class, 'create'])->name('customer.pesan');
        Route::post('/pesan', [CustomerController::class, 'store'])->name('customer.pesan.store');
        Route::get('/pesanan/saya', [CustomerController::class, 'myOrders'])->name('customer.orders');
    });
    
    // Admin Routes
    Route::middleware('role:admin')->prefix('admin')->name('admin.')->group(function () {
        Route::get('/dashboard', [AdminController::class, 'index'])->name('dashboard');
        Route::get('/pesanan', [AdminController::class, 'pesanan'])->name('pesanan');
        Route::get('/layanan', [AdminController::class, 'layanan'])->name('layanan');
        Route::get('/reviews', [AdminController::class, 'reviews'])->name('reviews');
        
        // Update status pesanan
        Route::patch('/pesanan/{id}/update-status', [AdminController::class, 'updateStatus'])->name('pesanan.updateStatus');
        
        // Hapus pesanan
        Route::delete('/pesanan/{id}/delete', [AdminController::class, 'deletePesanan'])->name('pesanan.delete');
        
        // CRUD Layanan
        Route::post('/layanan/store', [AdminController::class, 'storeLayanan'])->name('layanan.store');
        Route::patch('/layanan/{id}/update', [AdminController::class, 'updateLayanan'])->name('layanan.update');
        Route::delete('/layanan/{id}/delete', [AdminController::class, 'deleteLayanan'])->name('layanan.delete');
        
        // Approve dan delete review
        Route::post('/reviews/{id}/approve', [AdminController::class, 'approveReview'])->name('reviews.approve');
        Route::delete('/reviews/{id}/delete', [AdminController::class, 'deleteReview'])->name('reviews.delete');
    });
});

require __DIR__.'/auth.php';