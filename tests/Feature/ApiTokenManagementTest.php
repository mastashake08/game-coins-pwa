<?php

use App\Models\User;
use Laravel\Sanctum\PersonalAccessToken;

uses(\Illuminate\Foundation\Testing\RefreshDatabase::class);

test('users can view their api tokens page', function () {
    $user = User::factory()->create();

    $response = $this->actingAs($user)->get('/settings/api-tokens');

    $response->assertOk();
    $response->assertInertia(fn ($page) => $page->component('settings/ApiTokens'));
});

test('users can create a new api token', function () {
    $user = User::factory()->create();

    $response = $this->actingAs($user)->post('/settings/api-tokens', [
        'name' => 'Test Token',
    ]);

    $response->assertRedirect('/settings/api-tokens');
    $response->assertSessionHas('flash.plainTextToken');

    expect($user->tokens()->count())->toBe(1);
    expect($user->tokens()->first()->name)->toBe('Test Token');
});

test('token name is required when creating a token', function () {
    $user = User::factory()->create();

    $response = $this->actingAs($user)->post('/settings/api-tokens', [
        'name' => '',
    ]);

    $response->assertSessionHasErrors(['name']);
    expect($user->tokens()->count())->toBe(0);
});

test('token name must be unique for the user', function () {
    $user = User::factory()->create();

    $user->createToken('Test Token');

    $response = $this->actingAs($user)->post('/settings/api-tokens', [
        'name' => 'Test Token',
    ]);

    $response->assertSessionHasErrors(['name']);
    expect($user->tokens()->count())->toBe(1);
});

test('users can delete their own api tokens', function () {
    $user = User::factory()->create();
    $token = $user->createToken('Test Token');

    $response = $this->actingAs($user)->delete("/settings/api-tokens/{$token->accessToken->id}");

    $response->assertRedirect('/settings/api-tokens');
    expect($user->tokens()->count())->toBe(0);
});

test('users cannot delete another users api token', function () {
    $user = User::factory()->create();
    $otherUser = User::factory()->create();
    $token = $otherUser->createToken('Test Token');

    $response = $this->actingAs($user)->delete("/settings/api-tokens/{$token->accessToken->id}");

    $response->assertForbidden();
    expect($otherUser->tokens()->count())->toBe(1);
});

test('guests cannot access api token management', function () {
    $response = $this->get('/settings/api-tokens');

    $response->assertRedirect('/login');
});

test('newly created token is only shown once', function () {
    $user = User::factory()->create();

    $response = $this->actingAs($user)->post('/settings/api-tokens', [
        'name' => 'Test Token',
    ]);

    $plainTextToken = session('flash.plainTextToken');
    expect($plainTextToken)->not->toBeNull();
    expect($plainTextToken)->toContain('|');

    // Second request should not have the token
    $response = $this->actingAs($user)->get('/settings/api-tokens');
    expect(session('flash.plainTextToken'))->toBeNull();
});
