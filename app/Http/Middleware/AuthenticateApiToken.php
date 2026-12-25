<?php

namespace App\Http\Middleware;

use App\Models\ApiToken;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class AuthenticateApiToken
{
    /**
     * Mengautentikasi request menggunakan header `auth_key` hasil dari `POST /api/login`.
     *
     * @param  Closure(Request): (Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        $authKey = $request->header('auth_key');

        if ($authKey === null || $authKey === '') {
            return response()->json([
                'error' => 'Invalid Auth key.',
            ], 401);
        }

        $apiToken = ApiToken::findValidToken($authKey);

        if ($apiToken === null || $apiToken->user === null) {
            return response()->json([
                'error' => 'Invalid Auth key.',
            ], 401);
        }

        $apiToken->forceFill(['last_used_at' => now()])->save();

        Auth::setUser($apiToken->user);
        $request->setUserResolver(static fn () => $apiToken->user);
        $request->attributes->set('api_token', $apiToken);

        return $next($request);
    }
}
