<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\LoginController;
use App\Http\Controllers\LoggedController;

use App\Http\Controllers\MqttController;
Route::post('/send-mqtt', [MqttController::class, 'sendMessage']);

Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/logged', [LoggedController::class, 'logged'])->name('logged')->middleware('auth');


Route::controller(LoginController::class)->group(function () {
    Route::get('/login', 'index')->name('login');
    Route::post('/login', 'store')->name('login.store');
    Route::get('/logout', 'destroy')->name('logout');
});
