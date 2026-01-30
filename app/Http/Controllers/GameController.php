<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Contracts\GameControllerInterface;
use App\Models\Game;
use App\Services\GameService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;

/**
 * Class GameController
 * 
 * Controller responsible for handling CRUD operations for games.
 * 
 * @package App\Http\Controllers
 */
class GameController extends Controller implements GameControllerInterface
{
    /**
     * The game service instance.
     * 
     * @var GameService
     */
    private GameService $gameService;

    /**
     * Create a new GameController instance.
     * 
     * @param GameService $gameService The game service for business logic
     * @return void
     */
    public function __construct(GameService $gameService)
    {
        $this->gameService = $gameService;
    }

    /**
     * Browse games.
     * 
     * @OA\Get(
     *     path="/api/games",
     *     summary="Get all games",
     *     tags={"Games"},
     *     security={{"apiKey": {}}},
     *     @OA\Parameter(
     *         name="page_size",
     *         in="query",
     *         description="Number of games per page",
     *         required=false,
     *         @OA\Schema(type="integer", default=10)
     *     ),
     *     @OA\Response(
     *         response=200,
     *         description="Successful operation",
     *         @OA\JsonContent(
     *             @OA\Property(property="data", type="array", @OA\Items(ref="#/components/schemas/Game")),
     *             @OA\Property(property="current_page", type="integer"),
     *             @OA\Property(property="per_page", type="integer"),
     *             @OA\Property(property="total", type="integer")
     *         )
     *     ),
     *     @OA\Response(response=401, description="Unauthorized")
     * )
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
     * @OA\Post(
     *     path="/api/games",
     *     summary="Create a new game",
     *     tags={"Games"},
     *     security={{"apiKey": {}}},
     *     @OA\RequestBody(
     *         required=true,
     *         @OA\JsonContent(
     *             required={"name"},
     *             @OA\Property(property="name", type="string", maxLength=255, example="My Awesome Game")
     *         )
     *     ),
     *     @OA\Response(
     *         response=201,
     *         description="Game created successfully",
     *         @OA\JsonContent(ref="#/components/schemas/Game")
     *     ),
     *     @OA\Response(response=401, description="Unauthorized"),
     *     @OA\Response(response=422, description="Validation error")
     * )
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
     * @OA\Get(
     *     path="/api/games/{game}",
     *     summary="Get a specific game",
     *     tags={"Games"},
     *     security={{"apiKey": {}}},
     *     @OA\Parameter(
     *         name="game",
     *         in="path",
     *         description="Game ID",
     *         required=true,
     *         @OA\Schema(type="integer")
     *     ),
     *     @OA\Response(
     *         response=200,
     *         description="Successful operation",
     *         @OA\JsonContent(ref="#/components/schemas/Game")
     *     ),
     *     @OA\Response(response=401, description="Unauthorized"),
     *     @OA\Response(response=404, description="Game not found")
     * )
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
     * @OA\Put(
     *     path="/api/games/{game}",
     *     summary="Update a game",
     *     tags={"Games"},
     *     security={{"apiKey": {}}},
     *     @OA\Parameter(
     *         name="game",
     *         in="path",
     *         description="Game ID",
     *         required=true,
     *         @OA\Schema(type="integer")
     *     ),
     *     @OA\RequestBody(
     *         required=true,
     *         @OA\JsonContent(
     *             required={"name"},
     *             @OA\Property(property="name", type="string", maxLength=255, example="Updated Game Name")
     *         )
     *     ),
     *     @OA\Response(
     *         response=200,
     *         description="Game updated successfully",
     *         @OA\JsonContent(ref="#/components/schemas/Game")
     *     ),
     *     @OA\Response(response=401, description="Unauthorized"),
     *     @OA\Response(response=403, description="Forbidden - Not the creator"),
     *     @OA\Response(response=404, description="Game not found"),
     *     @OA\Response(response=422, description="Validation error")
     * )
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
     * @OA\Delete(
     *     path="/api/games/{game}",
     *     summary="Delete a game",
     *     tags={"Games"},
     *     security={{"apiKey": {}}},
     *     @OA\Parameter(
     *         name="game",
     *         in="path",
     *         description="Game ID",
     *         required=true,
     *         @OA\Schema(type="integer")
     *     ),
     *     @OA\Response(
     *         response=204,
     *         description="Game deleted successfully"
     *     ),
     *     @OA\Response(response=401, description="Unauthorized"),
     *     @OA\Response(response=403, description="Forbidden - Not the creator"),
     *     @OA\Response(response=404, description="Game not found")
     * )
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
