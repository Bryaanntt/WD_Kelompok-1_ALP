<?php

namespace App\Http\Middleware;

use App\Models\ApiToken;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

// Middleware pengecekan header auth_key ke tabel api_tokens agar tiap akun hanya bisa akses datanya sendiri
class AuthenticateApiToken
{
    /**
     * @param  Closure(Request): (Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        $authKey = $request->header('auth_key');

        if ($authKey === null || $authKey === '') {
            return response()->json(['error' => 'Invalid Auth key.'], 401);
        }

        // Cocokkan token dari header dengan data yang tersimpan di tabel api_tokens
        $apiToken = ApiToken::findActiveToken($authKey);

        if ($apiToken === null || $apiToken->user === null) {
            return response()->json(['error' => 'Invalid Auth key.'], 401);
        }

        $apiToken->forceFill(['last_used_at' => now()])->save();

        // Set user yang sedang login supaya controller bisa langsung ambil $request->user()
        Auth::setUser($apiToken->user);
        $request->setUserResolver(static fn () => $apiToken->user);
        $request->attributes->set('api_token', $apiToken);

        return $next($request);
    }
}
