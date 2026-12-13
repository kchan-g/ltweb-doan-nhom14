<?php

use App\Http\Controllers\Api\SeatStatusController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\PhimController;
use App\Http\Controllers\SeatMapController;
use Illuminate\Support\Facades\Route;

Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/phim', [PhimController::class, 'index'])->name('phim.index');
Route::get('/phim/{id}', [PhimController::class, 'show'])->whereNumber('id')->name('phim.show');

Route::get('/chon-ghe/{suatId}', [SeatMapController::class, 'show'])->whereNumber('suatId')->name('booking.seats');
Route::get('/api/so-do-ghe', [SeatStatusController::class, 'index'])->name('api.seats.index');
Route::get('/api/suat-chieu/{id}/ghe', [SeatStatusController::class, 'show'])->whereNumber('id')->name('api.seats.show');
