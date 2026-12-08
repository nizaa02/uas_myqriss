<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\BusinessController;

Route::get('/', function () {
    return view('dashboard.index');
})->name('dashboard');

Route::get('/bisnis-saya', [BusinessController::class, 'index'])
->name('business.index');

Route::post('/bisnis-saya', [BusinessController::class, 'store'])
    ->name('business.store');