<?php

use App\Http\Controllers\Admin\StatsController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\PhimController;
use Illuminate\Support\Facades\Route;

Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/phim', [PhimController::class, 'index'])->name('phim.index');
Route::get('/phim/{id}', [PhimController::class, 'show'])->whereNumber('id')->name('phim.show');

Route::middleware('auth')->group(function () {
    Route::get('/thong-ke', [StatsController::class, 'index'])->name('admin.stats');
});
