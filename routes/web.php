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
    // Merchant Flow 0: Onboarding
    Route::get('onboarding/bank', function () {
        return view('shopsynch.onboarding.bank');
    })->name('onboarding.bank');

    Route::get('onboarding/verify', function () {
        return view('shopsynch.onboarding.verify');
    })->name('onboarding.verify');

    // Merchant Flow 1: Create a Quick Link
    Route::get('dashboard', function () {
        return view('shopsynch.dashboard');
    })->name('dashboard');

    Route::get('link/create', function () {
        return view('shopsynch.link.create');
    })->name('link.create');

    Route::get('link/success', function () {
        return view('shopsynch.link.success');
    })->name('link.success');

    // Merchant Flow 2: Order Management
    Route::get('orders', function () {
        return view('shopsynch.orders.index');
    })->name('orders.index');

    Route::get('orders/{id}', function () {
        return view('shopsynch.orders.show');
    })->name('orders.show');

    // Merchant Flow 3: Settings - Delivery
    Route::get('settings/delivery', function () {
        return view('shopsynch.settings.delivery');
    })->name('settings.delivery');

    // Customer App Flow: Checkout
    Route::get('p/success', function () {
        return view('shopsynch.checkout.success');
    })->name('checkout.success');

    Route::get('p/{id}', function () {
        return view('shopsynch.checkout.show');
    })->name('checkout.show');
});


