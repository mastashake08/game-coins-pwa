<?php

namespace App\Services;

use App\Models\User;
use Illuminate\Support\Facades\DB;

class TokenService
{
    /**
     * Get user's token balance information.
     */
    public function getBalance(User $user): array
    {
        $balanceInCents = $user->balance();

        return [
            'balance' => $balanceInCents,
            'balance_in_cents' => $balanceInCents,
            'balance_in_dollars' => number_format($balanceInCents / 100, 2, '.', ''),
        ];
    }

    /**
     * Add tokens to user's balance.
     */
    public function addTokens(User $user, int $amount, ?string $description = null): array
    {
        // Create a Stripe Checkout session for purchasing tokens
        $checkout = $user->checkout([
            'price_data' => [
                'currency' => 'usd',
                'product_data' => [
                    'name' => $description ?? 'Token Purchase',
                    'description' => sprintf('Purchase %d tokens (%s)', $amount, number_format($amount / 100, 2)),
                ],
                'unit_amount' => $amount, // Amount in cents
            ],
            'quantity' => 1,
        ], [
            'success_url' => route('tokens').'?session_id={CHECKOUT_SESSION_ID}',
            'cancel_url' => route('tokens'),
            'metadata' => [
                'token_amount' => $amount,
                'description' => $description ?? 'Token credit',
            ],
        ]);

        return [
            'checkout_url' => $checkout->url,
            'session_id' => $checkout->id,
            'amount' => $amount,
        ];
    }

    /**
     * Deduct tokens from user's balance.
     * If merchant_id is provided, transfer tokens to merchant's balance.
     *
     * @throws \Exception
     */
    public function deductTokens(User $user, int $amount, ?string $description = null, ?string $merchantId = null): array
    {
        $currentBalance = $user->balance();

        if ($currentBalance < $amount) {
            throw new \Exception('Insufficient token balance');
        }

        // If merchant transfer is requested, use a database transaction
        if ($merchantId) {
            $merchant = User::where('stripe_id', $merchantId)->firstOrFail();
            
            DB::transaction(function () use ($user, $merchant, $amount, $description) {
                // Deduct from user
                $user->deductBalance(
                    $amount, 
                    $description ? "Payment: {$description}" : "Payment to merchant {$merchant->stripe_id}"
                );
                
                // Credit to merchant
                $merchant->creditBalance(
                    $amount,
                    $description ? "Received: {$description}" : "Payment from user {$user->stripe_id}"
                );
            });

            return [
                'balance' => $user->balance(),
                'balance_in_cents' => $user->balance(),
                'balance_in_dollars' => number_format($user->balance() / 100, 2, '.', ''),
                'deducted' => $amount,
                'merchant_credited' => $amount,
            ];
        }

        // Standard deduction without merchant transfer
        $user->deductBalance($amount, $description ?? 'Token debit');

        return [
            'balance' => $user->balance(),
            'balance_in_cents' => $user->balance(),
            'balance_in_dollars' => number_format($user->balance() / 100, 2, '.', ''),
            'deducted' => $amount,
        ];
    }

    /**
     * Get user's token transaction history.
     */
    public function getTransactions(User $user): array
    {
        $transactions = $user->balanceTransactions()
            ->latest()
            ->get()
            ->map(function ($transaction) {
                return [
                    'id' => $transaction->id,
                    'type' => $transaction->type,
                    'amount' => abs($transaction->amount),
                    'balance_after' => $transaction->ending_balance,
                    'description' => $transaction->description,
                    'created_at' => $transaction->created,
                ];
            });

        return $transactions->toArray();
    }
}
