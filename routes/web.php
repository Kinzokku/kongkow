<?php

use App\Http\Controllers\Admin;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\Host;
use App\Http\Controllers\Player;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\VenueController;
use Illuminate\Support\Facades\Route;

// ---------- Publik ----------
Route::get('/', [VenueController::class, 'home'])->name('home');
Route::get('/venues', [VenueController::class, 'index'])->name('venues.index');
Route::get('/venues/{venue}', [VenueController::class, 'show'])->name('venues.show');

// Ganti bahasa: /lang/id atau /lang/en
Route::get('/lang/{locale}', function (string $locale) {
    session(['locale' => $locale]);

    return back();
})->whereIn('locale', ['id', 'en'])->name('lang.switch');

// ---------- Tamu (belum login) ----------
Route::middleware('guest')->group(function () {
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register']);
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login']);
});

// ---------- Sudah login ----------
Route::middleware('auth')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::put('/profile', [ProfileController::class, 'update'])->name('profile.update');

    // Pemain
    Route::middleware('role:player')->group(function () {
        Route::get('/player', [Player\DashboardController::class, 'index'])->name('player.dashboard');
        Route::get('/my-bookings', [Player\BookingController::class, 'index'])->name('bookings.index');
        Route::post('/bookings', [Player\BookingController::class, 'store'])->name('bookings.store');
        Route::get('/bookings/{booking}', [Player\BookingController::class, 'show'])->name('bookings.show');
        Route::patch('/bookings/{booking}/cancel', [Player\BookingController::class, 'cancel'])->name('bookings.cancel');
        Route::get('/bookings/{booking}/pay', [Player\PaymentController::class, 'create'])->name('payments.create');
        Route::post('/bookings/{booking}/pay', [Player\PaymentController::class, 'store'])->name('payments.store');
        Route::patch('/bookings/{booking}/open-play', [Player\OpenPlayController::class, 'update'])->name('bookings.open-play');
        Route::post('/bookings/{booking}/review', [Player\ReviewController::class, 'store'])->name('reviews.store');
        Route::put('/reviews/{review}', [Player\ReviewController::class, 'update'])->name('reviews.update');
        Route::delete('/reviews/{review}', [Player\ReviewController::class, 'destroy'])->name('reviews.destroy');
        Route::get('/main-bareng', [Player\OpenPlayController::class, 'index'])->name('open-plays.index');
        Route::get('/main-bareng/{booking}', [Player\OpenPlayController::class, 'show'])->name('open-plays.show');
        Route::post('/main-bareng/{booking}/request', [Player\OpenPlayController::class, 'requestJoin'])->name('open-plays.request');
        Route::post('/main-bareng/{booking}/proof', [Player\OpenPlayController::class, 'submitProof'])->name('open-plays.proof');
        Route::delete('/main-bareng/{booking}', [Player\OpenPlayController::class, 'cancel'])->name('open-plays.cancel');
        Route::patch('/main-bareng/{booking}/participants/{user}', [Player\OpenPlayController::class, 'decide'])->name('open-plays.decide');
    });

    // Venue Host
    Route::middleware('role:host')->prefix('host')->name('host.')->group(function () {
        Route::get('/', [Host\DashboardController::class, 'index'])->name('dashboard');
        Route::get('bookings', [Host\BookingController::class, 'index'])->name('bookings.index');
        Route::patch('bookings/{booking}/status', [Host\BookingController::class, 'updateStatus'])->name('bookings.status');
        Route::resource('venues', Host\VenueController::class)->except('show');
        Route::resource('venues.tables', Host\TableController::class)->except('show');
    });

    // Admin
    Route::middleware('role:admin')->prefix('admin')->name('admin.')->group(function () {
        Route::get('/', [Admin\DashboardController::class, 'index'])->name('dashboard');
        Route::resource('amenities', Admin\AmenityController::class)->except(['show', 'create']);
        Route::resource('users', Admin\UserController::class)->except('show');
        Route::get('venues', [Admin\VenueController::class, 'index'])->name('venues.index');
        Route::patch('venues/{venue}/status', [Admin\VenueController::class, 'updateStatus'])->name('venues.status');
        Route::get('bookings', [Admin\BookingController::class, 'index'])->name('bookings.index');
    });
});
