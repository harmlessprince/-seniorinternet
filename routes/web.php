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
    // Merchant Routes
    Route::get('/onboarding', function () {
        return view('shopsynch.onboarding');
    })->name('onboarding');

    Route::get('/dashboard', function () {
        return view('shopsynch.dashboard');
    })->name('dashboard');

    Route::get('/links/create', function () {
        return view('shopsynch.links.create');
    })->name('links.create');

    Route::get('/orders', function () {
        return view('shopsynch.orders.index');
    })->name('orders.index');

    Route::get('/orders/{id}', function ($id) {
        return view('shopsynch.orders.show', compact('id'));
    })->name('orders.show');

    Route::get('/settings/delivery', function () {
        return view('shopsynch.settings.delivery');
    })->name('settings.delivery');

    // Customer Routes
    Route::get('/p/{link_id}', function ($link_id) {
        return view('shopsynch.checkout.show', compact('link_id'));
    })->name('checkout.show');

    Route::get('/checkout/success', function () {
        return view('shopsynch.checkout.success');
    })->name('checkout.success');
});


