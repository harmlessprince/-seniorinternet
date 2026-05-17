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

// Merchant Routes
Route::get('/', function () {
    return redirect('/onboarding');
});

Route::get('/onboarding', function () {
    return view('merchant.onboarding');
})->name('onboarding');

Route::get('/dashboard', function () {
    return view('merchant.dashboard');
})->name('dashboard');

Route::get('/orders', function () {
    return view('merchant.orders');
})->name('orders');

Route::get('/settings', function () {
    return view('merchant.settings');
})->name('settings');

// Customer Routes (Smart Links)
Route::get('/p/{id}', function ($id) {
    return view('customer.checkout');
})->name('checkout');

Route::get('/p/{id}/success', function ($id) {
    return view('customer.success');
})->name('checkout.success');
