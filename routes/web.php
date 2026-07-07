<?php

use App\Http\Controllers\CourseController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\LecturerController;
use App\Http\Controllers\SemesterController;
use App\Http\Controllers\StudentController;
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

Route::get('/', HomeController::class)->name('dashboard');
Route::prefix('semesters')->name('semesters.')->group(function () {
    Route::get('/', [SemesterController::class, 'index'])->name('index');
    Route::get('/{semester}', [SemesterController::class, 'show'])->name('show');
});
Route::prefix('courses')->name('courses.')->group(function () {
    Route::get('/', [CourseController::class, 'index'])->name('index');
    Route::get('/{course}', [CourseController::class, 'show'])->name('show');
});

Route::prefix('students')->name('students.')->group(function () {
    Route::get('/', [StudentController::class, 'index'])->name('index');
    Route::get('/{student}', [StudentController::class, 'show'])->name('show');
});

Route::prefix('lecturers')->name('lecturers.')->group(function () {
    Route::get('/', [LecturerController::class, 'index'])->name('index');
    Route::get('/{lecturer}', [LecturerController::class, 'show'])->name('show');
});

// ShopSynch MVP Routes
Route::prefix('shopsynch')->name('shopsynch.')->group(function () {

    // Merchant Flow 0: Onboarding & Payout Setup
    Route::get('/onboarding/bank', function () {
        return view('shopsynch.merchant.onboarding.bank');
    })->name('merchant.onboarding.bank');

    Route::get('/onboarding/verify', function () {
        return view('shopsynch.merchant.onboarding.verify');
    })->name('merchant.onboarding.verify');

    // Merchant Flow 1: Quick Link Creation (Dashboard & Link Form)
    Route::get('/dashboard', function () {
        return view('shopsynch.merchant.dashboard');
    })->name('merchant.dashboard');

    Route::get('/link/create', function () {
        return view('shopsynch.merchant.link.create');
    })->name('merchant.link.create');

    // Merchant Flow 2: Order Management
    Route::get('/orders', function () {
        return view('shopsynch.merchant.orders.index');
    })->name('merchant.orders.index');

    Route::get('/orders/{id}', function ($id) {
        return view('shopsynch.merchant.orders.show', compact('id'));
    })->name('merchant.orders.show');

    // Merchant Flow 3: Delivery Settings
    Route::get('/settings/delivery', function () {
        return view('shopsynch.merchant.settings.delivery');
    })->name('merchant.settings.delivery');

    // Customer Flow 1: Checkout Experience
    Route::get('/p/{link_id}', function ($link_id) {
        return view('shopsynch.customer.checkout', compact('link_id'));
    })->name('customer.checkout');

    Route::get('/success', function () {
        return view('shopsynch.customer.success');
    })->name('customer.success');
});


