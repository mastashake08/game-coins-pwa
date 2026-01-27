<?php

use App\Models\User;
use App\Services\TokenService;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

beforeEach(function () {
    $this->service = new TokenService();
    $this->user = User::factory()->create();
    $this->user->createAsStripeCustomer();
});

test('can get user balance', function () {
    $this->user->creditBalance(500);

    $balance = $this->service->getBalance($this->user);

    expect($balance)->toHaveKeys(['balance', 'balance_in_cents', 'balance_in_dollars'])
        ->and($balance['balance'])->toBe(500)
        ->and($balance['balance_in_cents'])->toBe(500)
        ->and($balance['balance_in_dollars'])->toBe('5.00');
});

test('can add tokens to user balance', function () {
    $result = $this->service->addTokens($this->user, 300, 'Test credit');

    expect($result)->toHaveKeys(['balance', 'balance_in_cents', 'balance_in_dollars', 'added'])
        ->and($result['balance'])->toBe(300)
        ->and($result['added'])->toBe(300)
        ->and($this->user->balance())->toBe(300);
});

test('can deduct tokens from user balance', function () {
    $this->user->creditBalance(1000);

    $result = $this->service->deductTokens($this->user, 400, 'Test debit');

    expect($result)->toHaveKeys(['balance', 'balance_in_cents', 'balance_in_dollars', 'deducted'])
        ->and($result['balance'])->toBe(600)
        ->and($result['deducted'])->toBe(400)
        ->and($this->user->balance())->toBe(600);
});

test('throws exception when deducting more than available balance', function () {
    $this->user->creditBalance(100);

    $this->service->deductTokens($this->user, 200);
})->throws(\Exception::class, 'Insufficient token balance');

test('can get transaction history', function () {
    $this->user->creditBalance(500, 'Initial credit');
    $this->user->deductBalance(100, 'Test debit');

    $transactions = $this->service->getTransactions($this->user);

    expect($transactions)->toBeArray()
        ->and(count($transactions))->toBeGreaterThanOrEqual(2);
});
