<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/**
 * Class ApiKeyAuth
 * 
 * Middleware for API key authentication.
 * 
 * @package App\Http\Middleware
 */
class ApiKeyAuth
{
    /**
     * Handle an incoming request.
     * 
     * @param Request $request The incoming HTTP request
     * @param Closure $next The next middleware in the pipeline
     * @return Response The HTTP response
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
        \Auth::setUser($apiKey->user);

        # Authorize the request
        return $next($request);
    }
}
