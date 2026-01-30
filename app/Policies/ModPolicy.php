<?php

namespace App\Policies;

use App\Models\User;
use App\Models\Game;
use App\Models\Mod;

/**
 * Class ModPolicy
 * 
 * Authorization policy for Mod model operations.
 * 
 * @package App\Policies
 */
class ModPolicy
{
    /**
     * Determine whether the user can view any models.
     * 
     * @param User $user The authenticated user attempting the action
     * @return bool True if the user can view the mod list
     */
    public function viewAny(User $user): bool
    {
        return true; # From the requirements: "Any user can read/view a mod."
    }

    /**
     * Determine whether the user can view the model.
     * 
     * @param User $user The authenticated user attempting the action
     * @param Mod $mod The mod being accessed
     * @return bool True if the user can view the mod
     */
    public function view(User $user, Mod $mod): bool
    {
        return true; # From the requirements: "Any user can read/view a mod."
    }

    /**
     * Determine whether the user can create models.
     * 
     * @param User $user The authenticated user attempting the action
     * @return bool True if the user can create mods
     */
    public function create(User $user): bool
    {
        return true; # From the requirements: "Any user must be able to create a mod for a game."
    }

    /**
     * Determine whether the user can update the model.
     * 
     * @param User $user The authenticated user attempting the action
     * @param Mod $mod The mod being updated
     * @return bool True if the user is either the mod creator or the game creator
     */
    public function update(User $user, Mod $mod): bool
    {
        return $mod->user_id == $user->id || $mod->game->user_id == $user->id; # From the requirements: "Only the creator of the game or the creator of the mod can update or delete it."
    }

    /**
     * Determine whether the user can delete the model.
     * 
     * @param User $user The authenticated user attempting the action
     * @param Mod $mod The mod being deleted
     * @return bool True if the user is either the mod creator or the game creator
     */
    public function delete(User $user, Mod $mod): bool
    {
        return $mod->user_id == $user->id || $mod->game->user_id == $user->id; # From the requirements: "Only the creator of the game or the creator of the mod can update or delete it."
    }

    /**
     * Determine whether the user can restore the model.
     * 
     * @param User $user The authenticated user attempting the action
     * @param Mod $mod The mod being restored
     * @return bool True if the user is either the mod creator or the game creator
     */
    public function restore(User $user, Mod $mod): bool
    {
        return $mod->user_id == $user->id || $mod->game->user_id == $user->id; # From the requirements: "Only the creator of the game or the creator of the mod can update or delete it."
    }

    /**
     * Determine whether the user can permanently delete the model.
     * 
     * @param User $user The authenticated user attempting the action
     * @param Mod $mod The mod being permanently deleted
     * @return bool True if the user is either the mod creator or the game creator
     */
    public function forceDelete(User $user, Mod $mod): bool
    {
        return $mod->user_id == $user->id || $mod->game->user_id == $user->id; # From the requirements: "Only the creator of the game or the creator of the mod can update or delete it."
    }
}
