<?php

use App\Http\Controllers\CartController;
use Illuminate\Support\Facades\Route;

Route::prefix('cart')->name('cart.')->group(function (): void {
    Route::get('/items', [CartController::class, 'index'])->name('items.index');
    Route::post('/items', [CartController::class, 'store'])->name('items.store');
    Route::patch('/items/{productId}', [CartController::class, 'update'])->whereNumber('productId')->name('items.update');
    Route::delete('/items/{productId}', [CartController::class, 'destroy'])->whereNumber('productId')->name('items.destroy');

    Route::post('/combos', [CartController::class, 'storeCombo'])->name('combos.store');
    Route::patch('/combos/{offerId}', [CartController::class, 'updateCombo'])->whereNumber('offerId')->name('combos.update');
    Route::delete('/combos/{offerId}', [CartController::class, 'destroyCombo'])->whereNumber('offerId')->name('combos.destroy');
});
