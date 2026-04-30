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

// ShopSynch Mock Routes
Route::get('/', function () {
    return redirect()->route('dashboard');
});

// Merchant App (Dashboard)
Route::prefix('merchant')->group(function () {
    Route::get('/onboarding', function () {
        return view('shopsynch.onboarding');
    })->name('onboarding');

    Route::get('/dashboard', function () {
        return view('shopsynch.dashboard');
    })->name('dashboard');

    Route::get('/orders', function () {
        return view('shopsynch.orders');
    })->name('orders.index');

    Route::get('/orders/{id}', function ($id) {
        return view('shopsynch.order-details', ['id' => $id]);
    })->name('orders.show');

    Route::get('/settings', function () {
        return view('shopsynch.settings');
    })->name('settings');
});

// Customer App (Payment Link)
Route::get('/p/{link_id}', function ($link_id) {
    return view('shopsynch.checkout', ['link_id' => $link_id]);
})->name('checkout');

Route::get('/p/{link_id}/success', function ($link_id) {
    return view('shopsynch.success', ['link_id' => $link_id]);
})->name('checkout.success');
