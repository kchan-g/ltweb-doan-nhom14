<?php

use App\Http\Controllers\Admin\AdminController;
use App\Http\Controllers\Admin\StatsController;
use App\Http\Controllers\Api\SeatHoldController;
use App\Http\Controllers\Api\SeatStatusController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\BookingController;
use App\Http\Controllers\CheckinController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\MyTicketController;
use App\Http\Controllers\PhimController;
use App\Http\Controllers\SeatMapController;
use Illuminate\Support\Facades\Route;

Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/phim', [PhimController::class, 'index'])->name('phim.index');
Route::get('/phim/{id}', [PhimController::class, 'show'])->whereNumber('id')->name('phim.show');

Route::get('/chon-ghe/{suatId}', [SeatMapController::class, 'show'])->whereNumber('suatId')->name('booking.seats');
Route::get('/api/so-do-ghe', [SeatStatusController::class, 'index'])->name('api.seats.index');
Route::get('/api/suat-chieu/{id}/ghe', [SeatStatusController::class, 'show'])->whereNumber('id')->name('api.seats.show');

Route::middleware('guest')->group(function () {
    Route::get('/dang-nhap', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/dang-nhap', [AuthController::class, 'login']);
    Route::get('/dang-ky', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/dang-ky', [AuthController::class, 'register']);
});

Route::middleware('auth')->group(function () {
    Route::post('/dang-xuat', [AuthController::class, 'logout'])->name('logout');
    Route::get('/doi-mat-khau', [AuthController::class, 'showPassword'])->name('password.edit');
    Route::post('/doi-mat-khau', [AuthController::class, 'updatePassword'])->name('password.update');
    Route::get('/ve-cua-toi', [MyTicketController::class, 'index'])->name('tickets.index');

    Route::match(['post', 'delete'], '/api/giu-ghe', [SeatHoldController::class, 'handle'])->name('api.seat-hold');
    Route::post('/dat-ve', [BookingController::class, 'store'])->name('booking.store');
    Route::get('/thanh-toan-vietqr/{maDon}', [BookingController::class, 'vietqr'])->name('booking.vietqr');
    Route::post('/thanh-toan-vietqr/{maDon}', [BookingController::class, 'simulateVietqr'])->name('booking.vietqr.simulate');
    Route::post('/don-ve/{maDon}/huy', [BookingController::class, 'cancelOrder'])->name('booking.cancel');
    Route::get('/api/kiem-tra-thanh-toan', [BookingController::class, 'checkPayment'])->name('api.payment.check');

    Route::get('/quan-tri', [AdminController::class, 'index'])->name('admin.index');
    Route::post('/quan-tri/phim', [AdminController::class, 'storeMovie'])->name('admin.movies.store');
    Route::put('/quan-tri/phim/{id}', [AdminController::class, 'updateMovie'])->whereNumber('id')->name('admin.movies.update');
    Route::delete('/quan-tri/phim/{id}', [AdminController::class, 'destroyMovie'])->whereNumber('id')->name('admin.movies.destroy');
    Route::post('/quan-tri/the-loai', [AdminController::class, 'storeGenre'])->name('admin.genres.store');
    Route::put('/quan-tri/the-loai/{id}', [AdminController::class, 'updateGenre'])->whereNumber('id')->name('admin.genres.update');
    Route::delete('/quan-tri/the-loai/{id}', [AdminController::class, 'destroyGenre'])->whereNumber('id')->name('admin.genres.destroy');
    Route::post('/quan-tri/suat-chieu', [AdminController::class, 'storeShowtime'])->name('admin.showtimes.store');
    Route::delete('/quan-tri/suat-chieu/{id}', [AdminController::class, 'destroyShowtime'])->whereNumber('id')->name('admin.showtimes.destroy');
    Route::post('/quan-tri/phong-chieu', [AdminController::class, 'storeRoom'])->name('admin.rooms.store');
    Route::post('/quan-tri/bo-cuc-ghe', [AdminController::class, 'saveSeatLayout'])->name('admin.seats.save');

    Route::get('/soat-ve', [CheckinController::class, 'index'])->name('checkin.index');
    Route::post('/api/soat-ve', [CheckinController::class, 'scan'])->name('api.checkin.scan');

    Route::get('/thong-ke', [StatsController::class, 'index'])->name('admin.stats');
});

Route::post('/api/webhook-vietqr', [BookingController::class, 'webhookVietqr'])->name('api.webhook.vietqr');
