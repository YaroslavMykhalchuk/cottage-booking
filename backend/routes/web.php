<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\BookingController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

//Route::middleware(['guest'])->group(function () {
//    Route::get('register', [AuthController::class, 'registerForm'])->name('register');
//    Route::post('register', [AuthController::class, 'register'])->name('registration');
//    Route::get('login', [AuthController::class, 'loginForm'])->name('login-form');
//    Route::post('login', [AuthController::class, 'login'])->name('login');
//});
//
//Route::middleware(['auth'])->group(function () {
//    Route::get('dashboard', function () {
//        return view('welcome');
//    })->name('dashboard');
//    Route::get('booking', [BookingController::class, 'index'])->name('booking');
//
//    Route::post('logout', [AuthController::class, 'logout'])->name('logout');
//});
//
//Route::prefix(\App\Helpers\Langs::getLocale())->middleware('langs')->group(function () {
//
//});
