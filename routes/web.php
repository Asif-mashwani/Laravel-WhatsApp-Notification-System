<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\CustomerController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\WhatsappLogController;
use App\Http\Controllers\DashboardController;

Route::get('/', [DashboardController::class, 'index']);

Route::resource('customers', CustomerController::class);
Route::resource('orders', OrderController::class);

Route::get('/whatsapp-logs', [WhatsappLogController::class, 'index'])
    ->name('whatsapp.logs');

