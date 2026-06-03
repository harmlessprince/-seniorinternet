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
    Route::get('/onboarding', [\App\Http\Controllers\ShopSynchController::class, 'onboarding'])->name('onboarding');
    Route::get('/dashboard', [\App\Http\Controllers\ShopSynchController::class, 'dashboard'])->name('dashboard');
    Route::get('/link/create', [\App\Http\Controllers\ShopSynchController::class, 'createLink'])->name('link.create');
    Route::get('/orders', [\App\Http\Controllers\ShopSynchController::class, 'orders'])->name('orders');
    Route::get('/orders/{id}', [\App\Http\Controllers\ShopSynchController::class, 'orderDetails'])->name('orders.details');
    Route::get('/settings/delivery', [\App\Http\Controllers\ShopSynchController::class, 'deliverySettings'])->name('settings.delivery');

    Route::get('/p/{id}', [\App\Http\Controllers\ShopSynchController::class, 'checkout'])->name('checkout');
    Route::get('/p/{id}/success', [\App\Http\Controllers\ShopSynchController::class, 'success'])->name('checkout.success');
});


