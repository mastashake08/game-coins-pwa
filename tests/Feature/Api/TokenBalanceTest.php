<?php

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

beforeEach(function () {
    $this->user = User::factory()->create();
});

test('authenticated user can get their token balance', function () {
    $this->user->createAsStripeCustomer();
    $this->user->creditBalance(1000); // 1000 cents = 1000 tokens

    $response = $this->actingAs($this->user, 'sanctum')
        ->getJson('/api/v1/tokens/balance');

    $response->assertOk()
        ->assertJsonStructure([
            'data' => [
                'balance',
                'balance_in_cents',
                'balance_in_dollars',
            ],
        ])
        ->assertJson([
            'data' => [
                'balance' => 1000,
                'balance_in_cents' => 1000,
                'balance_in_dollars' => '10.00',
            ],
        ]);
});

test('unauthenticated user cannot get token balance', function () {
    $response = $this->getJson('/api/v1/tokens/balance');

    $response->assertUnauthorized();
});

test('authenticated user can add tokens to their balance', function () {
    $this->user->createAsStripeCustomer();

    $response = $this->actingAs($this->user, 'sanctum')
        ->postJson('/api/v1/tokens/add', [
            'amount' => 500,
        ]);

    $response->assertOk()
        ->assertJsonStructure([
            'data' => [
                'balance',
                'balance_in_cents',
                'balance_in_dollars',
                'added',
            ],
            'message',
        ])
        ->assertJson([
            'data' => [
                'balance' => 500,
                'added' => 500,
            ],
            'message' => 'Tokens added successfully',
        ]);

    expect($this->user->balance())->toBe(500);
});

test('adding tokens requires a positive amount', function () {
    $response = $this->actingAs($this->user, 'sanctum')
        ->postJson('/api/v1/tokens/add', [
            'amount' => -100,
        ]);

    $response->assertUnprocessable()
        ->assertJsonValidationErrors(['amount']);
});

test('authenticated user can deduct tokens from their balance', function () {
    $this->user->createAsStripeCustomer();
    $this->user->creditBalance(1000);

    $response = $this->actingAs($this->user, 'sanctum')
        ->postJson('/api/v1/tokens/deduct', [
            'amount' => 300,
        ]);

    $response->assertOk()
        ->assertJsonStructure([
            'data' => [
                'balance',
                'balance_in_cents',
                'balance_in_dollars',
                'deducted',
            ],
            'message',
        ])
        ->assertJson([
            'data' => [
                'balance' => 700,
                'deducted' => 300,
            ],
            'message' => 'Tokens deducted successfully',
        ]);

    expect($this->user->balance())->toBe(700);
});

test('cannot deduct more tokens than available', function () {
    $this->user->createAsStripeCustomer();
    $this->user->creditBalance(100);

    $response = $this->actingAs($this->user, 'sanctum')
        ->postJson('/api/v1/tokens/deduct', [
            'amount' => 200,
        ]);

    $response->assertUnprocessable()
        ->assertJson([
            'message' => 'Insufficient token balance',
        ]);

    expect($this->user->balance())->toBe(100);
});

test('deducting tokens requires a positive amount', function () {
    $response = $this->actingAs($this->user, 'sanctum')
        ->postJson('/api/v1/tokens/deduct', [
            'amount' => 0,
        ]);

    $response->assertUnprocessable()
        ->assertJsonValidationErrors(['amount']);
});

test('authenticated user can get token transaction history', function () {
    $this->user->createAsStripeCustomer();
    
    // Add some tokens
    $this->actingAs($this->user, 'sanctum')
        ->postJson('/api/v1/tokens/add', ['amount' => 500]);

    // Deduct some tokens
    $this->actingAs($this->user, 'sanctum')
        ->postJson('/api/v1/tokens/deduct', ['amount' => 200]);

    $response = $this->actingAs($this->user, 'sanctum')
        ->getJson('/api/v1/tokens/transactions');

    $response->assertOk()
        ->assertJsonStructure([
            'data' => [
                '*' => [
                    'id',
                    'type',
                    'amount',
                    'balance_after',
                    'description',
                    'created_at',
                ],
            ],
        ])
        ->assertJsonCount(2, 'data');
});

test('user can deduct tokens and transfer to merchant', function () {
    $merchant = User::factory()->create();
    $merchant->createAsStripeCustomer();
    
    $this->user->createAsStripeCustomer();
    $this->user->creditBalance(1000);

    $response = $this->actingAs($this->user, 'sanctum')
        ->postJson('/api/v1/tokens/deduct', [
            'amount' => 300,
            'merchant_id' => $merchant->stripe_id,
            'description' => 'Purchase from merchant',
        ]);

    $response->assertOk()
        ->assertJson([
            'data' => [
                'balance' => 700,
                'deducted' => 300,
                'merchant_credited' => 300,
            ],
            'message' => 'Tokens deducted and transferred to merchant successfully',
        ]);

    expect($this->user->fresh()->balance())->toBe(700);
    expect($merchant->fresh()->balance())->toBe(300);
});

test('merchant id must exist when transferring tokens', function () {
    $this->user->createAsStripeCustomer();
    $this->user->creditBalance(1000);

    $response = $this->actingAs($this->user, 'sanctum')
        ->postJson('/api/v1/tokens/deduct', [
            'amount' => 300,
            'merchant_id' => 'cus_nonexistent',
        ]);

    $response->assertUnprocessable()
        ->assertJsonValidationErrors(['merchant_id']);
});

test('cannot transfer tokens to self as merchant', function () {
    $this->user->createAsStripeCustomer();
    $this->user->creditBalance(1000);

    $response = $this->actingAs($this->user, 'sanctum')
        ->postJson('/api/v1/tokens/deduct', [
            'amount' => 300,
            'merchant_id' => $this->user->stripe_id,
        ]);

    $response->assertUnprocessable()
        ->assertJsonValidationErrors(['merchant_id']);
});

test('deduct without merchant id works as before', function () {
    $this->user->createAsStripeCustomer();
    $this->user->creditBalance(1000);

    $response = $this->actingAs($this->user, 'sanctum')
        ->postJson('/api/v1/tokens/deduct', [
            'amount' => 300,
        ]);

    $response->assertOk()
        ->assertJson([
            'data' => [
                'balance' => 700,
                'deducted' => 300,
            ],
            'message' => 'Tokens deducted successfully',
        ]);

    expect($this->user->balance())->toBe(700);
});

test('user can request payout with sufficient balance', function () {
    $this->user->createAsStripeCustomer();
    $this->user->creditBalance(2000);

    $response = $this->actingAs($this->user, 'sanctum')
        ->postJson('/api/v1/tokens/payout');

    $response->assertOk()
        ->assertJsonStructure([
            'data' => [
                'payout_amount',
                'payout_in_dollars',
                'platform_fee',
                'original_balance',
                'payout_id',
            ],
            'message',
        ]);

    expect($this->user->fresh()->balance())->toBe(0);
});

test('payout requires minimum 1000 tokens', function () {
    $this->user->createAsStripeCustomer();
    $this->user->creditBalance(500);

    $response = $this->actingAs($this->user, 'sanctum')
        ->postJson('/api/v1/tokens/payout');

    $response->assertUnprocessable()
        ->assertJson([
            'message' => 'Minimum balance of 1000 tokens required for payout',
        ]);

    expect($this->user->fresh()->balance())->toBe(500);
});

test('payout calculates 80 percent correctly', function () {
    $this->user->createAsStripeCustomer();
    $this->user->creditBalance(1000);

    $response = $this->actingAs($this->user, 'sanctum')
        ->postJson('/api/v1/tokens/payout');

    $response->assertOk()
        ->assertJson([
            'data' => [
                'payout_amount' => 800,
                'platform_fee' => 200,
                'original_balance' => 1000,
            ],
        ]);

    expect($this->user->fresh()->balance())->toBe(0);
});

test('payout fails without stripe customer', function () {
    $response = $this->actingAs($this->user, 'sanctum')
        ->postJson('/api/v1/tokens/payout');

    $response->assertStatus(422);
});
