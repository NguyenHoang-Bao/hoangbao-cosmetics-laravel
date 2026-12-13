<?php

use App\Http\Controllers\Api\SepayWebhookController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| API Routes (stateless, không áp dụng CSRF)
|--------------------------------------------------------------------------
*/

Route::post('/webhooks/sepay', [SepayWebhookController::class, 'handle'])
    ->name('api.webhooks.sepay');
