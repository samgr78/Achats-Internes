<?php

use App\Http\Controllers\Auth\SessionController;
use App\Http\Controllers\BudgetController;
use App\Http\Controllers\DashboardController;
use App\Http\Middleware\EnsureAccountIsActive;
use App\Http\Middleware\HandleInertiaRequests;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::middleware(HandleInertiaRequests::class)->group(function () {
    Route::get('/connexion', [SessionController::class, 'create'])->middleware('guest')->name('login');
    Route::post('/connexion', [SessionController::class, 'store'])->middleware('throttle:10,1')->name('login.store');

    Route::middleware(['auth', EnsureAccountIsActive::class])->group(function () {
        Route::get('/tableau-de-bord', DashboardController::class)->name('dashboard');
        Route::post('/deconnexion', [SessionController::class, 'destroy'])->name('logout');

        Route::middleware('can:manage-budgets')->group(function () {
            Route::get('/budgets', [BudgetController::class, 'index'])->name('budgets.index');
            Route::post('/budgets', [BudgetController::class, 'store'])->name('budgets.store');
        });
    });
});
