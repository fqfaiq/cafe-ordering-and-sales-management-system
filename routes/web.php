<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\CafeController;
use App\Http\Controllers\CashierController;

Route::get('/', [CafeController::class, 'index'])->name('home');
Route::post('/cart/add/{menuItem}', [CafeController::class, 'addToCart'])->name('cart.add');

Route::middleware('auth')->group(function () {
    Route::get('dashboard', [CafeController::class, 'dashboard'])->name('dashboard');
    Route::post('cart/update/{menuItem}', [CafeController::class, 'updateCart'])->name('cart.update');
    Route::post('orders/pay-at-counter', [CafeController::class, 'placeOrder'])->name('orders.pay-at-counter');
    Route::get('cashier', [CashierController::class, 'index'])->name('cashier.index');
    Route::post('cashier/orders/{order}/payment-done', [CashierController::class, 'markPaymentDone'])->name('cashier.payment-done');
});

require __DIR__.'/settings.php';
