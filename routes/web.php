<?php


use App\Http\Controllers\Admin\AdminController;
use App\Http\Controllers\CheckinController;

use App\Http\Controllers\AuthController;

use App\Http\Controllers\HomeController;
use App\Http\Controllers\MyTicketController;
use App\Http\Controllers\PhimController;
use Illuminate\Support\Facades\Route;

Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/phim', [PhimController::class, 'index'])->name('phim.index');
Route::get('/phim/{id}', [PhimController::class, 'show'])->whereNumber('id')->name('phim.show');


Route::middleware('auth')->group(function () {
    Route::get('/quan-tri', [AdminController::class, 'index'])->name('admin.index');
    Route::post('/quan-tri/phim', [AdminController::class, 'storeMovie'])->name('admin.movies.store');
    Route::delete('/quan-tri/phim/{id}', [AdminController::class, 'destroyMovie'])->whereNumber('id')->name('admin.movies.destroy');
    Route::post('/quan-tri/suat-chieu', [AdminController::class, 'storeShowtime'])->name('admin.showtimes.store');
    Route::post('/quan-tri/phong-chieu', [AdminController::class, 'storeRoom'])->name('admin.rooms.store');
    Route::post('/quan-tri/bo-cuc-ghe', [AdminController::class, 'saveSeatLayout'])->name('admin.seats.save');

    Route::get('/soat-ve', [CheckinController::class, 'index'])->name('checkin.index');
    Route::post('/api/soat-ve', [CheckinController::class, 'scan'])->name('api.checkin.scan');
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
