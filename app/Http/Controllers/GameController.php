<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Contracts\GameControllerInterface;
use App\Models\Game;
use App\Services\GameService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class GameController extends Controller implements GameControllerInterface
{
    private GameService $gameService;

    public function __construct(GameService $gameService)
    {
        $this->gameService = $gameService;
    }

    public function browse(Request $request): JsonResponse
    {
        $games = $this->gameService->browse(
            perPage: (int) $request->get('page_size', 10)
        );

        return response()->json($games);
    }

    public function create(Request $request): JsonResponse
    {
        $game = $this->gameService->create(
            user: $request->user(),
            data: $request->only(['name'])
        );

        return response()->json($game, 200);
    }

    public function read(Request $request, Game $game): JsonResponse
    {
        // TODO: Implement read() method.
    }

    public function update(Request $request, Game $game): JsonResponse
    {
        // TODO: Implement update() method.
    }

    public function delete(Request $request, Game $game): JsonResponse
    {
        # TODO: We should authorize the delete here

        # Delete the Game
        $this->gameService->delete(game: $game);
        return response()->json([], 200);
    }
}
