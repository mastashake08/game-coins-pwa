<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Laravel\Cashier\Cashier;
use Laravel\Cashier\Http\Controllers\WebhookController as CashierWebhookController;

class WebhookController extends CashierWebhookController
{
    /**
     * Handle a successful checkout session.
     */
    public function handleCheckoutSessionCompleted(array $payload): void
    {
        $checkoutSession = $payload['data']['object'];

        // Get the user from the checkout session
        $user = User::where('stripe_id', $checkoutSession['customer'])->first();

        if (!$user) {
            return;
        }

        // Get token amount from metadata
        $tokenAmount = $checkoutSession['metadata']['token_amount'] ?? 0;
        $description = $checkoutSession['metadata']['description'] ?? 'Token credit';

        if ($tokenAmount > 0) {
            // Credit the user's balance
            $user->creditBalance((int) $tokenAmount, $description);
        }
    }
}
