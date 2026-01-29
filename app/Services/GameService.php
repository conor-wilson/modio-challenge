<?php

namespace App\Services;

use App\Models\User;
use App\Models\Game;
use Illuminate\Pagination\LengthAwarePaginator;

/**
 * GameService
 */
class GameService
{
    /**
     * Browse games.
     * 
     * @param int $perPage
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
     * @param User $user
     * @param array $data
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
     * Update a game.
     * 
     * @param Game $game
     * @param array $data
     * @return Game
     */
    public function update(Game $game, array $data): Game
    {
        $game->update([
            'name' => $data['name'],
        ]);
        return $game;
    }

    /**
     * Delete a game.
     * 
     * @param Game $game
     * @return void
     */
    public function delete(Game $game): void
    {
        $game->delete();
    }
}
