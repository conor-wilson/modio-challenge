<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Contracts\ModControllerInterface;
use App\Models\Game;
use App\Models\Mod;
use App\Services\ModService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/**
 * Class ModController
 * 
 * Controller responsible for handling CRUD operations for game mods.
 * 
 * @package App\Http\Controllers
 */
class ModController extends Controller implements ModControllerInterface
{
    /**
     * The mod service instance.
     * 
     * @var ModService
     */
    private ModService $modService;

    /**
     * Create a new ModController instance.
     * 
     * @param ModService $modService The mod service for business logic
     * @return void
     */
    public function __construct(ModService $modService)
    {
        $this->modService = $modService;
    }

    /**
     * Browse mods for a game.
     * 
     * @OA\Get(
     *     path="/api/games/{game}/mods",
     *     summary="Get all mods for a game",
     *     tags={"Mods"},
     *     security={{"oauth2": {}}},
     *     @OA\Parameter(
     *         name="game",
     *         in="path",
     *         description="Game ID",
     *         required=true,
     *         @OA\Schema(type="integer")
     *     ),
     *     @OA\Parameter(
     *         name="page_size",
     *         in="query",
     *         description="Number of mods per page",
     *         required=false,
     *         @OA\Schema(type="integer", default=10)
     *     ),
     *     @OA\Response(
     *         response=200,
     *         description="Successful operation",
     *         @OA\JsonContent(
     *             @OA\Property(property="data", type="array", @OA\Items(ref="#/components/schemas/Mod")),
     *             @OA\Property(property="current_page", type="integer"),
     *             @OA\Property(property="per_page", type="integer"),
     *             @OA\Property(property="total", type="integer")
     *         )
     *     ),
     *     @OA\Response(response=401, description="Unauthorized"),
     *     @OA\Response(response=404, description="Game not found")
     * )
     * 
     * @param Request $request
     * @param Game $game
     * @return JsonResponse
     */
    public function browse(Request $request, Game $game): JsonResponse
    {
        # Ensure correct Authorization
        $this->authorize('viewAny', Mod::class);

        # Browse mods for the specified game
        $mods = $this->modService->browse(
            $game,
            (int) $request->get("page_size", 10)
        );

        # Response
        return response()->json($mods);
    }

    /**
     * Create a mod.
     *
     * @OA\Post(
     *     path="/api/games/{game}/mods",
     *     summary="Create a new mod for a game",
     *     tags={"Mods"},
     *     security={{"oauth2": {}}},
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
     *             @OA\Property(property="name", type="string", maxLength=255, example="My Awesome Mod")
     *         )
     *     ),
     *     @OA\Response(
     *         response=201,
     *         description="Mod created successfully",
     *         @OA\JsonContent(ref="#/components/schemas/Mod")
     *     ),
     *     @OA\Response(response=401, description="Unauthorized"),
     *     @OA\Response(response=404, description="Game not found"),
     *     @OA\Response(response=422, description="Validation error")
     * )
     *
     * @param Request $request
     * @param Game $game
     * @return JsonResponse
     */
    public function create(Request $request, Game $game)
    {
        # Ensure correct Authorization
        $this->authorize('create', Mod::class);

        # Validate the request
        $request->validate([
            'name' => 'required|string|max:255',
        ]);

        # Create the mod
        $mod = $this->modService->create(
            user: $request->user(),
            game: $game,
            data: $request->only(['name'])
        );

        # Response
        return response()->json($mod, Response::HTTP_CREATED);
    }

    /**
     * Read a mod.
     * 
     * @OA\Get(
     *     path="/api/games/{game}/mods/{mod}",
     *     summary="Get a specific mod",
     *     tags={"Mods"},
     *     security={{"oauth2": {}}},
     *     @OA\Parameter(
     *         name="game",
     *         in="path",
     *         description="Game ID",
     *         required=true,
     *         @OA\Schema(type="integer")
     *     ),
     *     @OA\Parameter(
     *         name="mod",
     *         in="path",
     *         description="Mod ID",
     *         required=true,
     *         @OA\Schema(type="integer")
     *     ),
     *     @OA\Response(
     *         response=200,
     *         description="Successful operation",
     *         @OA\JsonContent(ref="#/components/schemas/Mod")
     *     ),
     *     @OA\Response(response=401, description="Unauthorized"),
     *     @OA\Response(response=404, description="Game or Mod not found")
     * )
     * 
     * @param Request $request
     * @param Game $game
     * @param Mod $mod
     * @return JsonResponse
     */
    public function read(Request $request, Game $game, Mod $mod): JsonResponse
    {
        # Ensure correct Authorization
        $this->authorize('view', $mod);

        # Response
        return response()->json($mod);
    }

    /**
     * Update a mod.
     * 
     * @OA\Put(
     *     path="/api/games/{game}/mods/{mod}",
     *     summary="Update a mod",
     *     tags={"Mods"},
     *     security={{"oauth2": {}}},
     *     @OA\Parameter(
     *         name="game",
     *         in="path",
     *         description="Game ID",
     *         required=true,
     *         @OA\Schema(type="integer")
     *     ),
     *     @OA\Parameter(
     *         name="mod",
     *         in="path",
     *         description="Mod ID",
     *         required=true,
     *         @OA\Schema(type="integer")
     *     ),
     *     @OA\RequestBody(
     *         required=true,
     *         @OA\JsonContent(
     *             required={"name"},
     *             @OA\Property(property="name", type="string", maxLength=255, example="Updated Mod Name")
     *         )
     *     ),
     *     @OA\Response(
     *         response=200,
     *         description="Mod updated successfully",
     *         @OA\JsonContent(ref="#/components/schemas/Mod")
     *     ),
     *     @OA\Response(response=401, description="Unauthorized"),
     *     @OA\Response(response=403, description="Forbidden - Not the creator"),
     *     @OA\Response(response=404, description="Game or Mod not found"),
     *     @OA\Response(response=422, description="Validation error")
     * )
     * 
     * @param Request $request
     * @param Game $game
     * @param Mod $mod
     * @return JsonResponse
     */
    public function update(Request $request, Game $game, Mod $mod): JsonResponse
    {
        # Confirm correct Authorization
        $this->authorize('update', $mod);

        # Validate the request
        $request->validate([
            'name' => 'required|string|max:255',
        ]);

        # Update the mod
        $updatedMod = $this->modService->update(
            $mod,
            $request->only(['name'])
        );

        # Response
        return response()->json($updatedMod);
    }

    /**
     * Delete a mod.
     * 
     * @OA\Delete(
     *     path="/api/games/{game}/mods/{mod}",
     *     summary="Delete a mod",
     *     tags={"Mods"},
     *     security={{"oauth2": {}}},
     *     @OA\Parameter(
     *         name="game",
     *         in="path",
     *         description="Game ID",
     *         required=true,
     *         @OA\Schema(type="integer")
     *     ),
     *     @OA\Parameter(
     *         name="mod",
     *         in="path",
     *         description="Mod ID",
     *         required=true,
     *         @OA\Schema(type="integer")
     *     ),
     *     @OA\Response(
     *         response=204,
     *         description="Mod deleted successfully"
     *     ),
     *     @OA\Response(response=401, description="Unauthorized"),
     *     @OA\Response(response=403, description="Forbidden - Not the creator"),
     *     @OA\Response(response=404, description="Game or Mod not found")
     * )
     * 
     * @param Request $request
     * @param Game $game
     * @param Mod $mod
     * @return JsonResponse
     */
    public function delete(Request $request, Game $game, Mod $mod): JsonResponse
    {
        # Confirm correct Authorization
        $this->authorize('delete', $mod);

        # Delete the mod
        $this->modService->delete($mod);

        # Response
        return response()->json(null, Response::HTTP_NO_CONTENT);
    }
}
