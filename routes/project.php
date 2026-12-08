<?php

use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\ListingAdminController;
use App\Http\Controllers\Admin\ViewingAdminController;
use App\Http\Controllers\BuyerController;
use App\Http\Controllers\ListingController;
use Illuminate\Support\Facades\Route;

Route::get('/', [ListingController::class, 'home'])->name('home');
Route::get('/properti', [ListingController::class, 'index'])->name('listings.index');
Route::get('/properti/{listing}', [ListingController::class, 'show'])->name('listings.show');

Route::middleware(['auth', 'role:user'])->group(function () {
    Route::get('/dashboard', [BuyerController::class, 'dashboard'])->name('dashboard');
    Route::get('/tersimpan', [BuyerController::class, 'saved'])->name('saved');
    Route::post('/properti/{listing}/simpan', [BuyerController::class, 'toggleSave'])->name('listings.save');
    Route::post('/properti/{listing}/survei', [BuyerController::class, 'requestViewing'])->name('viewings.store');
    Route::get('/survei', [BuyerController::class, 'viewings'])->name('viewings.index');
    Route::post('/survei/{viewing}/batal', [BuyerController::class, 'cancelViewing'])->name('viewings.cancel');
});

Route::middleware(['auth', 'role:admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/', DashboardController::class)->name('dashboard');
    Route::resource('listings', ListingAdminController::class)->except('show');
    Route::get('viewings', [ViewingAdminController::class, 'index'])->name('viewings.index');
    Route::patch('viewings/{viewing}', [ViewingAdminController::class, 'update'])->name('viewings.update');
});
