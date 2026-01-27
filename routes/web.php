<?php

use App\Http\Controllers\WebhookController;
use Illuminate\Support\Facades\Route;
use Inertia\Inertia;
use Laravel\Fortify\Features;

Route::post('/stripe/webhook', [WebhookController::class, '__invoke'])->name('cashier.webhook');

Route::get('/', function () {
    return Inertia::render('Welcome', [
        'canRegister' => Features::enabled(Features::registration()),
    ]);
})->name('home');

Route::get('dashboard', function () {
    return Inertia::render('Dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::get('tokens', function () {
    return Inertia::render('Tokens');
})->middleware(['auth', 'verified'])->name('tokens');

Route::get('payment', function () {
    // Parse payment request from query parameters
    $paymentRequest = null;
    
    if (request()->has('payment_request')) {
        $paymentRequest = [
            'id' => request('payment_request'),
            'amount' => (int) request('amount', 0),
            'description' => request('description', 'Payment'),
            'origin' => request('origin', 'Unknown'),
        ];
    }
    
    return Inertia::render('PaymentHandler', [
        'paymentRequest' => $paymentRequest,
    ]);
})->middleware(['auth', 'verified'])->name('payment');

Route::get('billing', function () {
    return request()->user()->redirectToBillingPortal(route('dashboard'));
})->middleware(['auth', 'verified'])->name('billing');

Route::get('api-docs', function () {
    return Inertia::render('ApiDocs');
})->name('api-docs');

require __DIR__.'/settings.php';
