<?php

use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
*/

// Add ShopSynch routes here later.

// Merchant Dashboard Flow 0 & 1
Route::get('/merchant/onboarding', [\App\Http\Controllers\MerchantController::class, 'onboarding'])->name('merchant.onboarding');
Route::get('/merchant/dashboard', [\App\Http\Controllers\MerchantController::class, 'dashboard'])->name('merchant.dashboard');
Route::get('/merchant/quick-link', [\App\Http\Controllers\MerchantController::class, 'quickLink'])->name('merchant.quick-link');

// Merchant Dashboard Flow 2 & 3
Route::get('/merchant/orders', [\App\Http\Controllers\MerchantController::class, 'orders'])->name('merchant.orders');
Route::get('/merchant/orders/{id}', [\App\Http\Controllers\MerchantController::class, 'orderDetails'])->name('merchant.order-details');
Route::get('/merchant/settings', [\App\Http\Controllers\MerchantController::class, 'settings'])->name('merchant.settings');

// Customer Checkout Flow
Route::get('/p/success', [\App\Http\Controllers\CustomerController::class, 'success'])->name('customer.success');
Route::get('/p/{id}', [\App\Http\Controllers\CustomerController::class, 'checkout'])->name('customer.checkout');
