<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\Frame07Controller;
use Illuminate\Support\Facades\Route;

Route::get('/', [Frame07Controller::class, 'index'])->name('home');
Route::post('/bookings', [Frame07Controller::class, 'storeBooking'])->name('bookings.store');

Route::get('/eticket/{code?}', [Frame07Controller::class, 'eticket'])->name('eticket.show');
Route::post('/eticket/{code}/proof', [Frame07Controller::class, 'uploadProof'])->name('eticket.proof');

Route::get('/gallery', [Frame07Controller::class, 'gallery'])->name('gallery');

// Auth Routes
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.post');
Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
Route::post('/register', [AuthController::class, 'register'])->name('register.post');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// Admin Routes (Wajib Login sebagai Admin)
Route::prefix('admin')->name('admin.')->middleware(['auth', 'admin'])->group(function () {
    Route::get('/', [Frame07Controller::class, 'adminIndex'])->name('index');
    Route::post('/bookings/{booking}/confirm', [Frame07Controller::class, 'adminConfirm'])->name('confirm');
    Route::post('/checkin', [Frame07Controller::class, 'adminCheckin'])->name('checkin');
    Route::post('/bookings/{booking}/gallery', [Frame07Controller::class, 'adminGallery'])->name('gallery');
});