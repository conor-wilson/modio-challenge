<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class ApiKeyAuth
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        # Obtain the raw API key
        $rawKey = $request->header('X-API-KEY');
        if (empty($rawKey)) {
            return response()->json(['message' => 'API key missing'], Response::HTTP_UNAUTHORIZED);
        }

        # Hash the raw key
        $hashedKey = hash('sha256', $rawKey);

        # Validate the hashed key
        $apiKey = \App\Models\ApiKey::where('key_hash', $hashedKey)->first();
        if (!$apiKey) {
            return response()->json(['message' => 'Invalid API key'], Response::HTTP_UNAUTHORIZED);
        }

        # Set the authenticated user
        $request->setUserResolver(function () use ($apiKey) {
            return $apiKey->user;
        });

        # Authorize the request
        return $next($request);
    }
}
