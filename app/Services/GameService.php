<?php

namespace App\Services;

use App\Models\User;
use App\Models\Game;
use Illuminate\Pagination\LengthAwarePaginator;

/**
 * Class GameService
 * 
 * Service layer for game business logic.
 * 
 * @package App\Services
 */
class GameService
{
    /**
     * Browse games.
     * 
     * @param int $perPage The number of games to display per page
     * @return LengthAwarePaginator The paginated collection of games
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
     * @param User $user The user creating the game
     * @param array $data The game data containing at minimum the 'name' field
     * @return Game The newly created game instance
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
     * @param Game $game The game instance to update
     * @param array $data The updated game data containing at minimum the 'name' field
     * @return Game The updated game instance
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
     * @param Game $game The game instance to delete
     * @return void
     */
    public function delete(Game $game): void
    {
        $game->delete();
    }
}
