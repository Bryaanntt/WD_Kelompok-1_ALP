<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureApiKeyIsValid
{
    /**
     * Memvalidasi header `api_key` yang wajib dikirim pada setiap request API C-Metric.
     *
     * @param  Closure(Request): (Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        $providedKey = $request->header('api_key') ?? $request->header('X-API-KEY');

        if ($providedKey === null || $providedKey === '') {
            return response()->json([
                'error' => 'API key is missing.',
            ], 403);
        }

        $expectedKey = (string) config('cmetric.api_key', '');

        if ($expectedKey === '' || ! hash_equals($expectedKey, $providedKey)) {
            return response()->json([
                'error' => 'Invalid API key.',
            ], 401);
        }

        return $next($request);
    }
}
