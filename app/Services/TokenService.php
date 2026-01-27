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
        $user->creditBalance($amount, $description ?? 'Token credit');

        return [
            'balance' => $user->balance(),
            'balance_in_cents' => $user->balance(),
            'balance_in_dollars' => number_format($user->balance() / 100, 2, '.', ''),
            'added' => $amount,
        ];
    }

    /**
     * Deduct tokens from user's balance.
     *
     * @throws \Exception
     */
    public function deductTokens(User $user, int $amount, ?string $description = null): array
    {
        $currentBalance = $user->balance();

        if ($currentBalance < $amount) {
            throw new \Exception('Insufficient token balance');
        }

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
