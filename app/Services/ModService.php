<?php

namespace App\Services;

use App\Models\User;
use App\Models\Game;
use App\Models\Mod;
use Illuminate\Pagination\LengthAwarePaginator;

/**
 * Class ModService
 * 
 * Service layer for mod business logic.
 * 
 * @package App\Services
 */
class ModService
{
    /**
     * Browse mods for a game.
     * 
     * @param Game $game The game whose mods to retrieve
     * @param int $perPage The number of mods to display per page
     * @return LengthAwarePaginator The paginated collection of mods
     */
    public function browse(Game $game, int $perPage): LengthAwarePaginator
    {
        return $game->mods()->orderBy("created_at", "desc")->paginate($perPage);
    }

    /**
     * Create a mod for a game.
     * 
     * @param User $user The user creating the mod
     * @param Game $game The game this mod belongs to
     * @param array $data The mod data containing at minimum the 'name' field
     * @return Mod The newly created mod instance
     */
    public function create(User $user, Game $game, array $data): Mod
    {
        return $game->mods()->create([
            "user_id" => $user->id,
            "name" => $data['name'],
        ]);
    }

    /**
     * Update a mod.
     * 
     * @param Mod $mod The mod instance to update
     * @param array $data The updated mod data containing at minimum the 'name' field
     * @return Mod The updated mod instance
     */
    public function update(Mod $mod, array $data): Mod
    {
        $mod->update([
            'name' => $data['name'],
        ]);
        return $mod;
    }

    /**
     * Delete a mod.
     * 
     * @param Mod $mod The mod instance to delete
     * @return void
     */
    public function delete(Mod $mod): void
    {
        $mod->delete();
    }

}
