<?php

namespace App\Http\Middleware;

use App\Models\Game;
use App\Models\Mod;
use Illuminate\Auth\Middleware\Authenticate as Middleware;
use Illuminate\Routing\Exceptions\InvalidSignatureException;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;

/**
 * Class ModBelongsToGame
 * 
 * Middleware to validate that a mod belongs to the specified game.
 * 
 * @package App\Http\Middleware
 */
class ModBelongsToGame extends Middleware
{
    /**
     * Handle an incoming request.
     * 
     * @param Request $request The incoming HTTP request
     * @param Closure $next The next middleware in the pipeline
     * @param mixed ...$guards Additional authentication guards (inherited)
     * @return Response The HTTP response
     */
    public function handle($request, \Closure $next, ...$guards): Response
    {
        # Get the mod via the route param
        $modId = $request->route()->parameter('mod');
        $mod = Mod::find($modId);
        if (!$mod) {
            return response()->json(['message' => 'Mod not found'], Response::HTTP_NOT_FOUND);
        }

        # Get the game via the route param
        $gameId = $request->route()->parameter('game');
        $game = Game::find($gameId);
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
