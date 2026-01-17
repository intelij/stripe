<?php

use App\Http\Controllers\PaymentController;
use App\Http\Controllers\StripeController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/order', [StripeController::class, 'order'])->name('order');
Route::post('/stripe', [StripeController::class, 'checkout'])->name('checkout');
Route::get('/success/{orderId}', [PaymentController::class, 'success'])->name('success');
Route::get('/fail/{orderId}', [PaymentController::class, 'fail'])->name('fail');
