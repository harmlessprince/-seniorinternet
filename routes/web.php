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

Route::prefix('shopsynch')->name('shopsynch.')->group(function () {
    // Merchant Routes
    Route::prefix('merchant')->name('merchant.')->group(function () {
        Route::view('onboarding', 'shopsynch.merchant.onboarding')->name('onboarding');
        Route::view('dashboard', 'shopsynch.merchant.dashboard')->name('dashboard');
        Route::view('link/create', 'shopsynch.merchant.link-create')->name('link.create');
        Route::view('orders', 'shopsynch.merchant.orders')->name('orders');
        Route::view('orders/details', 'shopsynch.merchant.order-details')->name('orders.details');
        Route::view('settings', 'shopsynch.merchant.settings')->name('settings');
    });

    // Customer Routes
    Route::prefix('p')->name('customer.')->group(function () {
        // Assume 'xyz123' as a dummy product link ID for now in UI flow
        Route::view('{id}', 'shopsynch.customer.checkout')->name('checkout');
        Route::view('{id}/pay', 'shopsynch.customer.pay')->name('pay');
        Route::view('{id}/success', 'shopsynch.customer.success')->name('success');
    });
});


