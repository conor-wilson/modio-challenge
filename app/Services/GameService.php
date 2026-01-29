<?php

namespace App\Services;

use App\Models\User;
use App\Models\Game;
use Illuminate\Pagination\LengthAwarePaginator;

/**
 * GameService
 *
 * @todo Fill this class with business logic relating to games, the service layer is responsible for solving
 *   the problems and producing the result.
 */
class GameService
{
    /**
     * Browse games.
     * 
     * @return null
     */
    public function browse(int $perPage): LengthAwarePaginator
    {
        return Game::query()
            ->orderByDesc("created_at")
            ->paginate($perPage);
    }

    /**
     * Create a game.
     * 
     * @return Game
     */
    public function create(User $user, array $data): Game
    {
        return Game::create([
            'user_id' => $user->id,
            'name' => $data['name'],
        ]);
    }

    /**
     * Read a game.
     * 
     * @param Game $game
     * @return Game
     */
    public function read(Game $game): Game
    {
        # TODO
        return $game;
    }

    /**
     * Update a game.
     * 
     * @param Game $game
     * @return Game
     */
    public function update(Game $game): Game
    {
        # TODO
        return $game;
    }

    /**
     * Delete a game.
     * 
     * @param Game $game
     * @return Game
     */
    public function delete(Game $game): Game
    {
        # TODO
        return $game;
    }
}
