<?php

namespace App\Services;

use App\Models\User;
use App\Models\Game;
use App\Models\Mod;
use Illuminate\Pagination\LengthAwarePaginator;

/**
 * ModService
 */
class ModService
{
    /**
     * Browse mods.
     * 
     * @param int $perPage
     * @return \Illuminate\Contracts\Pagination\LengthAwarePaginator
     */
    public function browse(Game $game, int $perPage): LengthAwarePaginator
    {
        return $game->mods()->orderBy("created_at", "desc")->paginate($perPage);
    }

    /**
     * Create a mod.
     * 
     * @param User $user
     * @param Game $game
     * @param array $data
     * @return Mod|\Illuminate\Database\Eloquent\Model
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
     * @param Mod $mod
     * @param array $data
     * @return Mod
     */
    public function update(Mod $mod, array $data): Mod
    {
        # TODO: What if the mod name is empty?
        $mod->update([
            'name' => $data['name'],
        ]);
        return $mod;
    }

    /**
     * Delete a mod.
     * 
     * @param Mod $mod
     * @return void
     */
    public function delete(Mod $mod): void
    {
        $mod->delete();
    }

}
