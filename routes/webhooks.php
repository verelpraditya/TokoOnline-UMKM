<?php

use App\Http\Controllers\Webhooks\PakasirWebhookController;
use Illuminate\Support\Facades\Route;

Route::prefix('webhooks')->name('webhooks.')->group(function (): void {
    Route::post('/pakasir', PakasirWebhookController::class)->name('pakasir');
});
