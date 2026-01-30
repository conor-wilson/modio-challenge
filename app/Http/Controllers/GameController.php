<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Contracts\GameControllerInterface;
use App\Models\Game;
use App\Services\GameService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;

# TODO: We could be validating the request data more.

class GameController extends Controller implements GameControllerInterface
{
    private GameService $gameService;

    public function __construct(GameService $gameService)
    {
        $this->gameService = $gameService;
    }

    /**
     * Browse games.
     * 
     * @param Request $request
     * @return JsonResponse
     */
    public function browse(Request $request): JsonResponse
    {
        # Ensure correct Authorization
        $this->authorize('viewAny', Game::class);

        # Browse games
        $games = $this->gameService->browse(
            perPage: (int) $request->get('page_size', 10)
        );

        # Response
        return response()->json($games);
    }

    /**
     * Create a game.
     * 
     * @param Request $request
     * @return JsonResponse
     */
    public function create(Request $request): JsonResponse
    {
        # Ensure correct Authorization
        $this->authorize('create', Game::class);

        # Validate the request
        $request->validate([
            'name' => 'required|string|max:255',
        ]);

        # Create the game
        $game = $this->gameService->create(
            user: $request->user(),
            data: $request->only(['name'])
        );

        # Response
        return response()->json($game, Response::HTTP_CREATED);
    }

    /**
     * Read the content of a game.
     * 
     * @param Request $request
     * @param Game $game
     * @return JsonResponse
     */
    public function read(Request $request, Game $game): JsonResponse
    {
        # Ensure correct Authorization
        $this->authorize('view', $game);

        # Response
        return response()->json($game);
    }

    /**
     * Update a game.
     * 
     * @param Request $request
     * @param Game $game
     * @return JsonResponse
     */
    public function update(Request $request, Game $game): JsonResponse
    {
        # Confirm correct Authorization
        $this->authorize('update', $game);

        # Validate the request
        $request->validate([
            'name' => 'required|string|max:255',
        ]);

        # Update the Game
        $updatedGame = $this->gameService->update(
            game: $game,
            data: $request->only(['name']),
        );

        # Response
        return response()->json($updatedGame, Response::HTTP_OK);
    }

    /**
     * Delete a game.
     * 
     * @param Request $request
     * @param Game $game
     * @return JsonResponse
     */
    public function delete(Request $request, Game $game): JsonResponse
    {
        # Confirm correct Authorization
        $this->authorize('delete', $game);

        # Delete the Game
        $this->gameService->delete(game: $game);

        # Response
        return response()->json([], Response::HTTP_NO_CONTENT);
    }
}
