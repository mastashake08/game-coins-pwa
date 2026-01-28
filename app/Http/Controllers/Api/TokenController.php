<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\Api\AddTokensRequest;
use App\Http\Requests\Api\DeductTokensRequest;
use App\Http\Requests\Api\PayoutRequest;
use App\Services\TokenService;
use Illuminate\Http\JsonResponse;

class TokenController extends Controller
{
    public function __construct(
        private TokenService $tokenService
    ) {}

    /**
     * Get the authenticated user's token balance.
     */
    public function balance(): JsonResponse
    {
        $balance = $this->tokenService->getBalance(auth()->user());

        return response()->json([
            'data' => $balance,
        ]);
    }

    /**
     * Add tokens to the authenticated user's balance.
     */
    public function add(AddTokensRequest $request): JsonResponse
    {
        try {
            $result = $this->tokenService->addTokens(
                auth()->user(),
                $request->validated('amount'),
                $request->validated('description')
            );

            return response()->json([
                'data' => $result,
                'message' => 'Checkout session created successfully',
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'message' => $e->getMessage(),
            ], 422);
        }
    }

    /**
     * Deduct tokens from the authenticated user's balance.
     * Optionally transfer tokens to a merchant's balance.
     */
    public function deduct(DeductTokensRequest $request): JsonResponse
    {
        try {
            $result = $this->tokenService->deductTokens(
                auth()->user(),
                $request->validated('amount'),
                $request->validated('description'),
                $request->validated('merchant_id')
            );

            $message = isset($result['merchant_credited'])
                ? 'Tokens deducted and transferred to merchant successfully'
                : 'Tokens deducted successfully';

            return response()->json([
                'data' => $result,
                'message' => $message,
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'message' => $e->getMessage(),
            ], 422);
        }
    }

    /**
     * Get the authenticated user's token transaction history.
     */
    public function transactions(): JsonResponse
    {
        $transactions = $this->tokenService->getTransactions(auth()->user());

        return response()->json([
            'data' => $transactions,
        ]);
    }

    /**
     * Process a payout for the authenticated user.
     * User receives 80% of their balance, platform keeps 20%.
     */
    public function payout(PayoutRequest $request): JsonResponse
    {
        try {
            $result = $this->tokenService->processPayout(auth()->user());

            return response()->json([
                'data' => $result,
                'message' => 'Payout processed successfully',
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'message' => $e->getMessage(),
            ], 422);
        }
    }
}
