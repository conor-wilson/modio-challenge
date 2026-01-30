<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Contracts\ModControllerInterface;
use App\Models\Game;
use App\Models\Mod;
use App\Services\ModService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

# TODO: We could be validating the request data more.

class ModController extends Controller implements ModControllerInterface
{
    private $modService;

    public function __construct(ModService $modService)
    {
        $this->modService = $modService;
    }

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

    public function read(Request $request, Game $game, Mod $mod): JsonResponse
    {
        # Ensure correct Authorization
        $this->authorize('view', $mod);

        # Response
        return response()->json($mod);
    }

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
