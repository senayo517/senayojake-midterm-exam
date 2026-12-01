<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return redirect()->route('dashboard');
})->name('home');

Route::middleware(['auth'])->group(function () {
    Route::get('dashboard', \App\Http\Controllers\DashboardController::class)->name('dashboard');

    Route::resource('customers', \App\Http\Controllers\CustomerController::class);
    Route::resource('item-categories', \App\Http\Controllers\ItemcategoryController::class);
    Route::resource('pawned-items', \App\Http\Controllers\PawneditemController::class);
    Route::resource('pawn-loans', \App\Http\Controllers\PawnLoansController::class);
});

require __DIR__.'/settings.php';
require __DIR__.'/auth.php';
