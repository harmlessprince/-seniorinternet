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

// Dashboard
Route::get('/', function () {
    return view('dashboard');
})->name('dashboard');

// Onboarding
Route::get('/onboarding', function () {
    return view('onboarding');
})->name('onboarding');

// Links
Route::get('/links/create', function () {
    return view('links.create');
})->name('links.create');

// Orders
Route::get('/orders', function () {
    return view('orders.index');
})->name('orders.index');

Route::get('/orders/{id}', function ($id) {
    return view('orders.show', compact('id'));
})->name('orders.show');

// Settings
Route::get('/settings/delivery', function () {
    return view('settings.delivery');
})->name('settings.delivery');

// Customer Checkout Flow
Route::get('/p/{id}', function ($id) {
    return view('checkout.index', compact('id'));
})->name('checkout.index');

Route::get('/p/{id}/success', function ($id) {
    return view('checkout.success', compact('id'));
})->name('checkout.success');
