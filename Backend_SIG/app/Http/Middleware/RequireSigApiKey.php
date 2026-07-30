<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class RequireSigApiKey
{
    public function handle(Request $request, Closure $next): Response
    {
        $expectedKey = (string) config('sig.api_key', '');

        // Boleh dikosongkan saat development lokal. Untuk server publik wajib diisi.
        if ($expectedKey === '') {
            return $next($request);
        }

        $providedKey = (string) $request->header('X-SIG-API-Key', '');

        if ($providedKey === '' || ! hash_equals($expectedKey, $providedKey)) {
            return new JsonResponse([
                'message' => 'API key tidak valid atau belum dikirim.',
                'code' => 'INVALID_API_KEY',
            ], 401);
        }

        return $next($request);
    }
}
