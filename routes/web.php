<?php

use App\Http\Controllers\Api\SeatHoldController;
use App\Http\Controllers\BookingController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\PhimController;
use Illuminate\Support\Facades\Route;

Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/phim', [PhimController::class, 'index'])->name('phim.index');
Route::get('/phim/{id}', [PhimController::class, 'show'])->whereNumber('id')->name('phim.show');

Route::middleware('auth')->group(function () {
    Route::match(['post', 'delete'], '/api/giu-ghe', [SeatHoldController::class, 'handle'])->name('api.seat-hold');
    Route::post('/dat-ve', [BookingController::class, 'store'])->name('booking.store');
    Route::get('/thanh-toan-vietqr/{maDon}', [BookingController::class, 'vietqr'])->name('booking.vietqr');
    Route::post('/thanh-toan-vietqr/{maDon}', [BookingController::class, 'simulateVietqr'])->name('booking.vietqr.simulate');
    Route::post('/don-ve/{maDon}/huy', [BookingController::class, 'cancelOrder'])->name('booking.cancel');
    Route::get('/api/kiem-tra-thanh-toan', [BookingController::class, 'checkPayment'])->name('api.payment.check');
});

Route::post('/api/webhook-vietqr', [BookingController::class, 'webhookVietqr'])->name('api.webhook.vietqr');
