<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\BusinessController;

Route::get('/', function () {
    return view('dashboard.index');
})->name('dashboard');

Route::get('/bisnis-saya', [BusinessController::calss, 'index'])
->name('business.index');
