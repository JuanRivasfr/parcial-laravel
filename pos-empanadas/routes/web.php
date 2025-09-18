<?php

use App\Http\Controllers\PosController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\ClientController;
use App\Http\Controllers\ReportController;
use Illuminate\Support\Facades\Route;

Route::get('/', fn() => redirect('/pos'));

Route::get('/pos', [PosController::class, 'index'])->name('pos.index');
Route::post('/pos/sell', [PosController::class, 'store'])->name('pos.sell');

Route::prefix('admin')->group(function () {
    Route::get('/', fn() => view('admin.dashboard'))->name('admin.dashboard');
    Route::resource('products', ProductController::class);
    Route::resource('clients', ClientController::class);
    Route::get('reports', [ReportController::class, 'index'])->name('admin.reports');
});
