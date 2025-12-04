<?php

use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\EntityController as AdminEntityController;
use App\Http\Controllers\Admin\ItemController as AdminItemController;
use App\Http\Controllers\Admin\MarketingController as AdminMarketingController;
use Illuminate\Support\Facades\Route;

Route::prefix('admin')->name('admin.')->group(function() {

    // ======== Dashboard ========
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // ======== Stores / Entities ========
    Route::get('/stores', [AdminEntityController::class, 'index'])->name('stores.index');
    Route::get('/store/create', [AdminEntityController::class, 'create'])->name('stores.create');
    Route::post('/store', [AdminEntityController::class, 'store'])->name('stores.store');
    Route::get('/store/{id}/edit', [AdminEntityController::class, 'edit'])->name('stores.edit');
    Route::put('/store/{id}', [AdminEntityController::class, 'update'])->name('stores.update');
    Route::delete('/store/{id}', [AdminEntityController::class, 'destroy'])->name('stores.destroy');

    // ======== Items (Categories / Products) ========
    Route::get('/items', [AdminItemController::class, 'index'])->name('items.index');
    Route::get('/item/create', [AdminItemController::class, 'create'])->name('items.create');
    Route::post('/item', [AdminItemController::class, 'store'])->name('items.store');
    Route::get('/item/{id}/edit', [AdminItemController::class, 'edit'])->name('items.edit');
    Route::put('/item/{id}', [AdminItemController::class, 'update'])->name('items.update');
    Route::delete('/item/{id}', [AdminItemController::class, 'destroy'])->name('items.destroy');

    // ======== Marketing / Ads ========
    Route::get('/ads', [AdminMarketingController::class, 'index'])->name('ads.index');
    Route::get('/ad/create', [AdminMarketingController::class, 'create'])->name('ads.create');
    Route::post('/ad', [AdminMarketingController::class, 'store'])->name('ads.store');
    Route::get('/ad/{id}/edit', [AdminMarketingController::class, 'edit'])->name('ads.edit');
    Route::put('/ad/{id}', [AdminMarketingController::class, 'update'])->name('ads.update');
    Route::delete('/ad/{id}', [AdminMarketingController::class, 'destroy'])->name('ads.destroy');

});
