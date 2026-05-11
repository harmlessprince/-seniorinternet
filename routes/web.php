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

// Merchant Dashboard and Flow
Route::get('/', function () {
    return view('merchant.dashboard');
})->name('merchant.dashboard');

Route::get('/merchant/onboarding', function () {
    return view('merchant.onboarding');
})->name('merchant.onboarding');

Route::get('/merchant/link/create', function () {
    return view('merchant.link_create');
})->name('merchant.link_create');

Route::get('/merchant/orders', function () {
    return view('merchant.orders');
})->name('merchant.orders');

Route::get('/merchant/delivery-settings', function () {
    return view('merchant.delivery_settings');
})->name('merchant.delivery_settings');

// Customer Checkout Flow
Route::get('/p/{linkId}', function ($linkId) {
    return view('customer.checkout', ['linkId' => $linkId]);
})->name('customer.checkout');

Route::get('/p/{linkId}/success', function ($linkId) {
    return view('customer.success', ['linkId' => $linkId]);
})->name('customer.success');
