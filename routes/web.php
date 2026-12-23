<?php

use App\Http\Controllers\Admin;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\BookingController;
use App\Http\Controllers\PageController;
use App\Http\Controllers\PaymentController;
use App\Http\Middleware\AdminOnly;
use Illuminate\Support\Facades\Route;

// ---------- Publik ----------
Route::get('/', [PageController::class, 'home'])->name('home');
Route::get('/portofolio', [PageController::class, 'portofolio'])->name('portofolio');

// ---------- Auth ----------
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login']);
    Route::get('/daftar', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/daftar', [AuthController::class, 'register']);
});
Route::post('/logout', [AuthController::class, 'logout'])->middleware('auth')->name('logout');

// ---------- Pelanggan ----------
Route::middleware('auth')->group(function () {
    // Rute spesifik harus di atas {booking}
    Route::get('/booking/baru', [BookingController::class, 'create'])->name('booking.create');
    Route::get('/booking/ketersediaan', [BookingController::class, 'availability'])->name('booking.availability');
    Route::post('/booking', [BookingController::class, 'store'])->name('booking.store');
    Route::get('/booking', [BookingController::class, 'index'])->name('booking.index');
    Route::get('/booking/{booking}', [BookingController::class, 'show'])->name('booking.show');
    Route::post('/booking/{booking}/batal', [BookingController::class, 'cancel'])->name('booking.cancel');
    Route::post('/booking/{booking}/bayar', [PaymentController::class, 'store'])->name('payment.store');
    Route::get('/bukti/{payment}', [PaymentController::class, 'proof'])->name('payment.proof');
});

// ---------- Admin ----------
Route::prefix('admin')->name('admin.')->middleware(['auth', AdminOnly::class])->group(function () {
    Route::get('/', [Admin\DashboardController::class, 'index'])->name('dashboard');

    Route::get('/booking', [Admin\BookingController::class, 'index'])->name('bookings.index');
    Route::get('/booking/{booking}', [Admin\BookingController::class, 'show'])->name('bookings.show');
    Route::post('/booking/{booking}/status', [Admin\BookingController::class, 'updateStatus'])->name('bookings.status');
    Route::post('/pembayaran/{payment}/verifikasi', [Admin\BookingController::class, 'verify'])->name('payments.verify');
    Route::post('/pembayaran/{payment}/tolak', [Admin\BookingController::class, 'reject'])->name('payments.reject');

    Route::resource('crews', Admin\CrewController::class)->except('show');
    Route::resource('packages', Admin\PackageController::class)->except('show');
    Route::resource('portofolios', Admin\PortofolioController::class)->except('show');
});
