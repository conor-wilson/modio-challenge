<?php

namespace App\Http\Middleware;

use Illuminate\Auth\Middleware\Authenticate as Middleware;
use Illuminate\Routing\Exceptions\InvalidSignatureException;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;

class ModBelongsToGame extends Middleware
{
    public function handle($request, \Closure $next, ...$guards): Response
    {
        # Check for mod route param
        $mod = $request->route()->parameter('mod');
        if (!$mod) {
            return response()->json(['message' => 'Mod not found'], Response::HTTP_NOT_FOUND);
        } 

        # Check for game route param
        $game = $request->route()->parameter('game');
        if (!$game) {
            return response()->json(['message' => 'Game not found'], Response::HTTP_NOT_FOUND);
        }

        # Verify that the mod belongs to the game
        if ($mod->game_id !== $game->id) {
            return response()->json(['message' => 'Mod does not belong to the specified game'], Response::HTTP_NOT_FOUND);
        }

        # Authorize the request
        return $next($request);
    }
}
