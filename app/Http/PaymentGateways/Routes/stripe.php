<?php

use Illuminate\Support\Facades\Route;
use App\Http\PaymentGateways\Gateways\Stripe;

/*
|--------------------------------------------------------------------------
| Stripe Payment Gateway Routes
|--------------------------------------------------------------------------
|
| Webhook route for Stripe payment notifications
|
*/

Route::prefix('payment')->name('payment.')->middleware(['installed'])->group(function () {
    Route::match(['get', 'post'], '/stripe/webhook', [Stripe::class, 'webhook'])->name('stripe.webhook');
});
