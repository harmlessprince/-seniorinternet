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
    Route::get('/kyc', function () {
        return view('shopsynch.kyc');
    })->name('kyc');

    Route::get('/dashboard', function () {
        return view('shopsynch.dashboard');
    })->name('dashboard');

    Route::prefix('link')->name('link.')->group(function () {
        Route::get('/create', function () {
            return view('shopsynch.link.create');
        })->name('create');
        Route::get('/success', function () {
            return view('shopsynch.link.success');
        })->name('success');
    });

    Route::prefix('orders')->name('orders.')->group(function () {
        Route::get('/', function () {
            return view('shopsynch.orders.index');
        })->name('index');
        Route::get('/{id}', function () {
            return view('shopsynch.orders.show');
        })->name('show');
    });

    Route::prefix('settings')->name('settings.')->group(function () {
        Route::prefix('delivery')->name('delivery.')->group(function () {
            Route::get('/', function () {
                return view('shopsynch.settings.delivery.index');
            })->name('index');
            Route::get('/create', function () {
                return view('shopsynch.settings.delivery.create');
            })->name('create');
        });
    });

    // Customer Routes
    Route::prefix('p')->name('customer.')->group(function () {
        Route::get('/{id}', function () {
            return view('shopsynch.customer.checkout');
        })->name('checkout');
        Route::get('/{id}/summary', function () {
            return view('shopsynch.customer.summary');
        })->name('summary');
        Route::get('/{id}/success', function () {
            return view('shopsynch.customer.success');
        })->name('success');
    });
});


