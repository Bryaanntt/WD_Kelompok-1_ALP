<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

// Middleware pengecekan header api_key supaya hanya aplikasi resmi yang bisa mengakses API database
class EnsureApiKeyIsValid
{
    /**
     * @param  Closure(Request): (Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        $apiKey = $request->header('api_key') ?? $request->header('X-API-KEY');

        if ($apiKey === null || $apiKey === '') {
            return response()->json(['error' => 'API key is missing.'], 403);
        }

        $expectedKey = (string) config('cmetric.api_key', '');

        if ($expectedKey === '' || ! hash_equals($expectedKey, $apiKey)) {
            return response()->json(['error' => 'Invalid API key.'], 401);
        }

        return $next($request);
    }
}
