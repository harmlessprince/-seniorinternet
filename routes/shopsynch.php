<?php

use Illuminate\Support\Facades\Route;

Route::prefix('shopsynch')->name('shopsynch.')->group(function () {
    Route::get('/onboarding', function () {
        return view('shopsynch.onboarding');
    })->name('onboarding');

    Route::get('/', function () {
        return view('shopsynch.dashboard');
    })->name('dashboard');

    Route::get('/create-link', function () {
        return view('shopsynch.create-link');
    })->name('create-link');

    Route::get('/orders', function () {
        return view('shopsynch.orders');
    })->name('orders');

    Route::get('/orders/{id}', function ($id) {
        return view('shopsynch.order-details', ['id' => $id]);
    })->name('order-details');

    Route::get('/settings/delivery', function () {
        return view('shopsynch.settings.delivery');
    })->name('settings.delivery');

    Route::get('/p/{id}', function ($id) {
        return view('shopsynch.checkout', ['id' => $id]);
    })->name('checkout');
});
