<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::middleware('auth:sanctum')->get('/user', function (Request $request) {
    return $request->user();
});

Route::post('/payments/{gateway}/callback', [App\Http\Controllers\Portal\PaymentWebhookController::class, 'handle'])
    ->where('gateway', 'mtn_momo|vodafone_cash|airtel_tigo');
