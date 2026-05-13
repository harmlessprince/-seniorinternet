<?php

use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/

// Redirect root to merchant dashboard for MVP purposes
Route::redirect('/', '/merchant/dashboard');

// Merchant Routes
Route::prefix('merchant')->group(function () {
    Route::view('/onboarding', 'shopsynch.merchant.onboarding');
    Route::view('/dashboard', 'shopsynch.merchant.dashboard');
    Route::view('/link-form', 'shopsynch.merchant.link-form');
    Route::view('/orders', 'shopsynch.merchant.orders');
    Route::view('/order-details', 'shopsynch.merchant.order-details');
    Route::view('/settings', 'shopsynch.merchant.settings');
});

// Customer Routes
Route::prefix('customer')->group(function () {
    Route::view('/checkout', 'shopsynch.customer.checkout');
    Route::view('/summary', 'shopsynch.customer.summary');
    Route::view('/success', 'shopsynch.customer.success');
});

// Mock Smart Order Link
Route::get('/p/{id}', function() {
    return redirect('/customer/checkout');
});
