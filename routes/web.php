<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HoroscopeController;

Route::get('/', [HoroscopeController::class, 'index'])->name('horoscope.form');
Route::post('/horoscope', [HoroscopeController::class, 'getHoroscope'])->name('horoscope.get');
