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

    /**
     * Process a payout for the user.
     * User receives 80% of their balance via Stripe Payout API.
     *
     * @throws \Exception
     */
    public function processPayout(User $user): array
    {
        $balance = $user->balance();

        if ($balance < 1000) {
            throw new \Exception('Minimum balance of 1000 tokens required for payout');
        }

        if (!$user->hasStripeId()) {
            throw new \Exception('User must have a Stripe account to receive payouts');
        }

        // Calculate payout amount (80% of balance)
        $payoutAmount = (int) floor($balance * 0.8);
        $platformFee = $balance - $payoutAmount;

        try {
            // Create Stripe payout (using Stripe's Payout API)
            $payout = $user->stripe()->payouts->create([
                'amount' => $payoutAmount,
                'currency' => 'usd',
                'description' => "Token payout for {$balance} tokens",
                'metadata' => [
                    'user_id' => $user->id,
                    'original_balance' => $balance,
                    'platform_fee' => $platformFee,
                ],
            ]);

            // Clear the user's balance
            $user->deductBalance($balance, "Payout: {$payoutAmount} tokens (80%)");

            return [
                'payout_amount' => $payoutAmount,
                'payout_in_cents' => $payoutAmount,
                'payout_in_dollars' => number_format($payoutAmount / 100, 2, '.', ''),
                'platform_fee' => $platformFee,
                'platform_fee_in_dollars' => number_format($platformFee / 100, 2, '.', ''),
                'original_balance' => $balance,
                'payout_id' => $payout->id,
                'status' => $payout->status,
            ];
        } catch (\Exception $e) {
            throw new \Exception('Failed to process payout: ' . $e->getMessage());
        }
    }
}
