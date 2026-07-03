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
    Route::get('/onboarding', function () {
        return view('shopsynch.merchant.onboarding');
    })->name('onboarding');

    Route::get('/', function () {
        return view('shopsynch.merchant.dashboard');
    })->name('dashboard');

    Route::get('/create-link', function () {
        return view('shopsynch.merchant.create-link');
    })->name('create_link');

    Route::get('/orders', function () {
        return view('shopsynch.merchant.orders');
    })->name('orders');

    Route::get('/orders/{id}', function ($id) {
        return view('shopsynch.merchant.order-details', ['id' => $id]);
    })->name('order_details');

    Route::get('/settings', function () {
        return view('shopsynch.merchant.delivery-settings');
    })->name('settings');

    Route::get('/settings/add-zone', function () {
        return view('shopsynch.merchant.add-zone');
    })->name('add_zone');

    // Customer Routes
    Route::get('/p/{id}', function ($id) {
        return view('shopsynch.customer.checkout', ['id' => $id]);
    })->name('checkout');

    Route::get('/success', function () {
        return view('shopsynch.customer.success');
    })->name('checkout.success');
});


