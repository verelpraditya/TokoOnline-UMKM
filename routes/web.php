<?php

use App\Http\Controllers\Store\CartController;
use App\Http\Controllers\Store\CheckoutController;
use App\Http\Controllers\Store\CustomerAccessController;
use App\Http\Controllers\Store\HomeController;
use App\Http\Controllers\Store\OrderTrackingController;
use App\Http\Controllers\Store\PaymentController;
use App\Http\Controllers\Store\StoreInfoController;
use Illuminate\Support\Facades\Route;

Route::get('/', HomeController::class)->name('store.home');
Route::get('/info', [StoreInfoController::class, 'show'])->name('store.info');

Route::prefix('cart')->name('store.cart.')->group(function (): void {
    Route::get('/summary', [CartController::class, 'summary'])->name('summary');
    Route::post('/items', [CartController::class, 'store'])->name('items.store');
    Route::patch('/items/{variant}', [CartController::class, 'update'])->name('items.update');
    Route::delete('/items/{variant}', [CartController::class, 'destroy'])->name('items.destroy');
});

Route::get('/checkout', [CheckoutController::class, 'show'])->name('store.checkout.show');
Route::post('/checkout', [CheckoutController::class, 'store'])->name('store.checkout.store');

Route::get('/login', [CustomerAccessController::class, 'login'])->name('store.customer.login');
Route::get('/orders/history', [OrderTrackingController::class, 'history'])->name('store.orders.history');

Route::get('/orders/{order:order_code}/{token}/success', [OrderTrackingController::class, 'success'])->name('store.orders.success');
Route::get('/orders/{order:order_code}/{token}', [OrderTrackingController::class, 'show'])->name('store.orders.show');
Route::get('/orders/{order:order_code}/{token}/payments/{payment}/qris', [PaymentController::class, 'showQris'])->name('store.payments.qris.show');
Route::get('/orders/{order:order_code}/{token}/payments/{payment}/status', [PaymentController::class, 'pollStatus'])->name('store.payments.status');
Route::post('/orders/{order:order_code}/{token}/payments/retry', [PaymentController::class, 'retry'])->name('store.payments.retry');

require __DIR__.'/admin.php';
require __DIR__.'/webhooks.php';
