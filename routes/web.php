<?php

use App\Http\Controllers\AjaxController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\BillingController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;


Route::middleware('web')->group(function () {
    Route::middleware('guest')->group(function () {
        Route::get('/', [LoginController::class, 'showLoginForm'])->name('login');
        Route::post('/login-submit', [LoginController::class, 'login'])->name('loginStore');
    });
});

Route::middleware(['web', 'oracle.auth'])->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'dashboard'])->name('dashboard');
    Route::post('/logout', [LoginController::class, 'logout'])->name('logout');

    //For Profile Update
    Route::get('/profile', [ProfileController::class, 'profilePageShow'])->name('profile_page_show');
    Route::post('/profile-update/{id:id}', [ProfileController::class, 'profileUpdate'])->name('profile.update');


    Route::group(['prefix' => 'dashboard'], function () {
        Route::controller(DashboardController::class)->group(function () {
            Route::get('/ic-sms-dashboard', 'icSmsDashboard')->name('IC_SMS_DASHBOARD');
        });
    });
    Route::group(['prefix' => 'billing'], function () {
        Route::controller(BillingController::class)->group(function () {
            Route::get('/bill-print', 'billPrint')->name('bill_print');
            Route::post('/bill-print-search', 'billPrintSearch')->name('bill_print_search');
        });
    });

    ##API
    Route::group(['prefix' => 'ajax'], function () {
        Route::controller(AjaxController::class)->group(function () {
            Route::get('/get-division', 'getDivision')->name('get_division');
            Route::get('/get-users', 'getUsers')->name('get_users');
        });
    });
});
