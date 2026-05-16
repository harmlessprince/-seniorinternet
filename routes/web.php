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

// Flow 0: Onboarding
Route::view('/onboarding/bank', 'onboarding.bank')->name('onboarding.bank');
Route::view('/onboarding/verify', 'onboarding.verify')->name('onboarding.verify');

// Flow 1: Create Quick Link (Dashboard)
Route::view('/', 'dashboard.home')->name('dashboard.home');
Route::view('/dashboard', 'dashboard.home')->name('dashboard');
Route::view('/link/create', 'dashboard.create_link')->name('link.create');
Route::view('/link/success', 'dashboard.success')->name('link.success');

// Flow 2: Order Management
Route::view('/orders', 'orders.index')->name('orders.index');
Route::view('/orders/1', 'orders.show')->name('orders.show'); // Mocking an ID

// Flow 3: Settings
Route::view('/settings/delivery', 'settings.delivery')->name('settings.delivery');
Route::view('/settings/delivery/add', 'settings.delivery_add')->name('settings.delivery_add');

// Customer Flow 1: Checkout Experience
Route::view('/p/xyz123', 'customer.product')->name('customer.product');
Route::view('/p/xyz123/summary', 'customer.summary')->name('customer.summary');
Route::view('/p/xyz123/success', 'customer.success')->name('customer.success');

