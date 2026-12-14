<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\BusinessController;
use App\Http\Controllers\TransactionController;
use App\Http\Controllers\QrisController;
use App\Http\Controllers\CapitalController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\ReportPdfController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\SettingsController;
use App\Http\Controllers\PaymentController;

Route::get('/register', [AuthController::class, 'showRegister'])
    ->name('register');

Route::post('/register', [AuthController::class, 'register'])
    ->name('register.store');

Route::get('/login', [AuthController::class, 'showLogin'])
    ->name('login');

Route::post('/login', [AuthController::class, 'login'])
    ->name('login.store');

Route::get('/bayar/{token}', [PaymentController::class, 'show'])
    ->name('payment.show');

Route::post('/bayar/{token}', [PaymentController::class, 'store'])
    ->middleware('throttle:10,1')
    ->name('payment.store');

Route::middleware('auth')->group(function () {

    Route::get('/', [DashboardController::class, 'index'])
        ->name('dashboard');

    Route::get('/bisnis-saya', [BusinessController::class, 'index'])
        ->name('business.index');

    Route::post('/bisnis-saya', [BusinessController::class, 'store'])
        ->name('business.store');

    Route::get('/bisnis-saya/{business}/edit', [BusinessController::class, 'edit'])
        ->name('business.edit');

    Route::put('/bisnis-saya/{business}', [BusinessController::class, 'update'])
        ->name('business.update');

    Route::delete('/bisnis-saya/{business}', [BusinessController::class, 'destroy'])
        ->name('business.destroy');

    Route::get('/bisnis-saya/{business}', [BusinessController::class, 'show'])
        ->name('business.show');

    Route::get('/transactions', [TransactionController::class, 'index'])
        ->name('transactions.index');

    Route::get('/transactions/create', [TransactionController::class, 'create'])
        ->name('transactions.create');

    Route::post('/transactions', [TransactionController::class, 'store'])
        ->name('transactions.store');

    Route::get('/transactions/{transaction}/edit', [TransactionController::class, 'edit'])
        ->name('transactions.edit');

    Route::put('/transactions/{transaction}', [TransactionController::class, 'update'])
        ->name('transactions.update');

    Route::delete('/transactions/{transaction}', [TransactionController::class, 'destroy'])
        ->name('transactions.destroy');

    Route::get('/qris', [QrisController::class, 'index'])
        ->name('qris.index');

    Route::post('/qris', [QrisController::class, 'store'])
        ->name('qris.store');

    Route::get('/qris/{qris}/edit', [QrisController::class, 'edit'])
        ->name('qris.edit');

    Route::put('/qris/{qris}', [QrisController::class, 'update'])
        ->name('qris.update');

    Route::get('/qris/{qris}/download', [QrisController::class, 'download'])
        ->name('qris.download');

    Route::get('/modal', [CapitalController::class, 'index'])
        ->name('capital.index');

    Route::post('/modal', [CapitalController::class, 'store'])
        ->name('capital.store');

    Route::delete('/modal/{capital}', [CapitalController::class, 'destroy'])
        ->name('capital.destroy');

    Route::get('/modal/{capital}/edit', [CapitalController::class, 'edit'])
        ->name('capital.edit');

    Route::put('/modal/{capital}', [CapitalController::class, 'update'])
        ->name('capital.update');

    Route::get('/laporan', [ReportController::class, 'index'])
        ->name('reports.index');

    Route::get('/laporan/riwayat-transaksi', [ReportController::class, 'transactionHistory'])
        ->name('reports.transactions');

    Route::get('/laporan/riwayat-transaksi/excel', [ReportController::class, 'transactionExcel'])
        ->name('reports.transactions.excel');

    Route::get('/laporan/riwayat-modal', [ReportController::class, 'capitalHistory'])
        ->name('reports.capitals');

    Route::get('/laporan/riwayat-modal/excel', [ReportController::class, 'capitalExcel'])
        ->name('reports.capitals.excel');

    Route::get('/laporan/riwayat-transaksi/pdf', [ReportPdfController::class, 'transactionHistory'])
        ->name('reports.transactions.pdf');

    Route::get('/laporan/riwayat-modal/pdf', [ReportPdfController::class, 'capitalHistory'])
        ->name('reports.capitals.pdf');

    Route::get('/laporan/pdf', [ReportPdfController::class, 'download'])
        ->name('reports.pdf');

    Route::get('/pengaturan', [SettingsController::class, 'index'])
        ->name('settings.index');

    Route::put('/pengaturan/profil', [SettingsController::class, 'updateProfile'])
        ->name('settings.profile.update');

    Route::put('/pengaturan/password', [SettingsController::class, 'updatePassword'])
        ->name('settings.password.update');

    Route::post('/logout', [AuthController::class, 'logout'])
        ->name('logout');

    Route::get('/notifikasi/pembayaran', [PaymentController::class, 'notifications'])
        ->name('payment.notifications');

    Route::post('/pembayaran/simulasi/{payment_code}', [PaymentController::class, 'confirm'])
        ->name('payment.simulate');

    
});