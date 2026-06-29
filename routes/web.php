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




// ShopSynch Routes
Route::prefix('shopsynch')->name('shopsynch.')->group(function () {
    // Merchant Flow 0: Onboarding
    Route::get('merchant/onboarding', function () {
        return view('shopsynch.merchant.onboarding');
    })->name('merchant.onboarding');

    // Merchant Flow 1: Quick Link Creation
    Route::get('merchant/dashboard', function () {
        return view('shopsynch.merchant.dashboard');
    })->name('merchant.dashboard');

    Route::get('merchant/link-create', function () {
        return view('shopsynch.merchant.link-create');
    })->name('merchant.link-create');

    // Merchant Flow 2: Order Management
    Route::get('merchant/orders', function () {
        return view('shopsynch.merchant.orders');
    })->name('merchant.orders');

    Route::get('merchant/order-details', function () {
        return view('shopsynch.merchant.order-details');
    })->name('merchant.order-details');

    // Merchant Flow 3: Delivery Settings
    Route::get('merchant/delivery-settings', function () {
        return view('shopsynch.merchant.delivery-settings');
    })->name('merchant.delivery-settings');

    Route::get('merchant/delivery-add', function () {
        return view('shopsynch.merchant.delivery-add');
    })->name('merchant.delivery-add');

    // Customer Flow 1: Checkout Experience
    Route::get('p/{id}', function ($id) {
        return view('shopsynch.customer.checkout');
    })->name('customer.checkout');

    Route::get('p/{id}/success', function ($id) {
        return view('shopsynch.customer.success');
    })->name('customer.success');
});
