<?php

namespace App\Http\Controllers\Settings;

use App\Http\Controllers\Controller;
use App\Http\Requests\Settings\CreateApiTokenRequest;
use Illuminate\Http\RedirectResponse;
use Inertia\Inertia;
use Inertia\Response;
use Laravel\Sanctum\PersonalAccessToken;

class ApiTokenController extends Controller
{
    /**
     * Display the API token management page.
     */
    public function index(): Response
    {
        return Inertia::render('settings/ApiTokens', [
            'tokens' => auth()->user()->tokens()->orderBy('created_at', 'desc')->get()->map(function ($token) {
                return [
                    'id' => $token->id,
                    'name' => $token->name,
                    'abilities' => $token->abilities,
                    'last_used_at' => $token->last_used_at?->toISOString(),
                    'created_at' => $token->created_at->toISOString(),
                ];
            }),
        ]);
    }

    /**
     * Create a new API token.
     */
    public function store(CreateApiTokenRequest $request): RedirectResponse
    {
        $token = $request->user()->createToken($request->name);

        return redirect()
            ->route('settings.api-tokens.index')
            ->with('flash.plainTextToken', $token->plainTextToken)
            ->with('flash.tokenName', $request->name);
    }

    /**
     * Delete an API token.
     */
    public function destroy(string $tokenId): RedirectResponse
    {
        $token = PersonalAccessToken::findOrFail($tokenId);

        // Ensure the token belongs to the authenticated user
        if ($token->tokenable_id !== auth()->id()) {
            abort(403);
        }

        $token->delete();

        return redirect()
            ->route('settings.api-tokens.index')
            ->with('flash.message', 'Token deleted successfully.');
    }
}
