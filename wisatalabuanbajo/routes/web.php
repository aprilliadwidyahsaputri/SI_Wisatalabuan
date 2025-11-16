<?php

use App\Http\Controllers\AkomodasiController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\DestinasiController;
use App\Http\Controllers\EventController;
use App\Http\Controllers\PaketWisataController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/

Route::middleware(['guest'])->group(function () {
    Route::get('/', [AuthController::class, 'showLoginForm'])->name('login');
    Route::get('login', [AuthController::class, 'showLoginForm'])->name('login');
    Route::post('login', [AuthController::class, 'login']);
    Route::get('register', [AuthController::class, 'showRegisterForm'])->name('register');
    Route::post('register', [AuthController::class, 'register']);
});

Route::middleware(['auth'])->group(function () {
    Route::get('destinasi/export', [DestinasiController::class, 'exportPdf'])->name('destinasi.export');
    Route::get('akomodasi/export', [AkomodasiController::class, 'exportPdf'])->name('akomodasi.export');
    Route::get('event/export', [EventController::class, 'exportPdf'])->name('event.export');
    Route::get('paket_wisata/export', [PaketWisataController::class, 'exportPdf'])->name('paket_wisata.export');

    Route::get('dashboard', [DashboardController::class, 'index'])->name('dashboard');
    Route::get('logout', [AuthController::class, 'logout'])->name('logout');

    Route::resource('destinasi', DestinasiController::class);
    Route::resource('akomodasi', AkomodasiController::class);
    Route::resource('event', EventController::class);
    Route::resource('paket_wisata', PaketWisataController::class);
});
