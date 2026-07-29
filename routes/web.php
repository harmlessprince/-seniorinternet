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
    // Merchant Onboarding Flow
    Route::get('/onboarding', function () {
        return view('shopsynch.onboarding');
    })->name('onboarding');

    // Dashboard & Link Creation
    Route::get('/dashboard', function () {
        return view('shopsynch.dashboard');
    })->name('dashboard');

    Route::get('/links/create', function () {
        return view('shopsynch.links.create');
    })->name('links.create');

    // Order Management
    Route::get('/orders', function () {
        return view('shopsynch.orders.index');
    })->name('orders.index');

    Route::get('/orders/{id}', function ($id) {
        return view('shopsynch.orders.show', ['id' => $id]);
    })->name('orders.show');

    // Delivery Settings
    Route::get('/settings/delivery', function () {
        return view('shopsynch.settings.delivery');
    })->name('settings.delivery');

    Route::get('/settings/delivery/create', function () {
        return view('shopsynch.settings.delivery_create');
    })->name('settings.delivery.create');

    // Customer Checkout Flow (Zero friction)
    // IMPORTANT: Specific static route must come before dynamic parameter route
    Route::get('/p/success', function () {
        return view('shopsynch.customer.success');
    })->name('customer.success');

    Route::get('/p/{id}', function ($id) {
        return view('shopsynch.customer.checkout', ['id' => $id]);
    })->name('customer.checkout');
});


