<?php


use App\Http\Controllers\Admin\StatsController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\MyTicketController;
use App\Http\Controllers\PhimController;
use Illuminate\Support\Facades\Route;

Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/phim', [PhimController::class, 'index'])->name('phim.index');
Route::get('/phim/{id}', [PhimController::class, 'show'])->whereNumber('id')->name('phim.show');
Route::middleware('auth')->group(function () {
    Route::get('/thong-ke', [StatsController::class, 'index'])->name('admin.stats');
});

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
});
