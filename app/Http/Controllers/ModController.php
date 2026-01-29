<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Contracts\ModControllerInterface;
use App\Models\Game;
use App\Models\Mod;
use App\Services\ModService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

# TODO: We could be validating the request data more.

class ModController implements ModControllerInterface
{
    private $modService;

    public function __construct(ModService $modService)
    {
        $this->modService = $modService;
    }

    public function browse(Request $request, Game $game): JsonResponse
    {
        $mods = $this->modService->browse(
            $game,
            (int) $request->get("page_size", 10)
        );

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
        $mod = $this->modService->create(
            user: $request->user(),
            game: $game,
            data: $request->only(['name'])
        );

        return response()->json($mod);
    }

    public function read(Request $request, Game $game, Mod $mod): JsonResponse
    {
        // TODO: Implement read() method.
    }

    public function update(Request $request, Game $game, Mod $mod): JsonResponse
    {
        // TODO: Implement update() method.
    }

    public function delete(Request $request, Game $game, Mod $mod): JsonResponse
    {
        // TODO: Implement delete() method.
    }
}
