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
            return response()-> json(['message' => 'API key missing'], Response::HTTP_UNAUTHORIZED);
        }

        # Hash the raw key
        $hashedKey = hash('sha256', $rawKey);

        # Validate the hashed key
        $validApiKeys = [
            hash('sha256', 'test-api-key-value') # TODO: This should be stored in a database.
        ];
        if (!in_array($hashedKey, $validApiKeys, true)) {
            return response()->json(['message' => 'Invalid API key'], Response::HTTP_UNAUTHORIZED);
        }

        # Authorize the request
        return $next($request);
    }
}
