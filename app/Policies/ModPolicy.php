<?php

namespace App\Policies;

use App\Models\User;
use App\Models\Game;
use App\Models\Mod;

class ModPolicy
{
    /**
     * Determine whether the user can view any models.
     */
    public function viewAny(User $user): bool
    {
        return true; # From the requirements: "Any user can read/view a mod."
    }

    /**
     * Determine whether the user can view the model.
     */
    public function view(User $user, Mod $mod): bool
    {
        return true; # From the requirements: "Any user can read/view a mod."
    }

    /**
     * Determine whether the user can create models.
     */
    public function create(User $user): bool
    {
        return true; # From the requirements: "Any user must be able to create a mod for a game."
    }

    /**
     * Determine whether the user can update the model.
     */
    public function update(User $user, Mod $mod): bool
    {
        return $mod->user_id == $user->id || $mod->game->user_id == $user->id; # From the requirements: "Only the creator of the game or the creator of the mod can update or delete it."
    }

    /**
     * Determine whether the user can delete the model.
     */
    public function delete(User $user, Mod $mod): bool
    {
        return $mod->user_id == $user->id || $mod->game->user_id == $user->id; # From the requirements: "Only the creator of the game or the creator of the mod can update or delete it."
    }

    /**
     * Determine whether the user can restore the model.
     */
    public function restore(User $user, Mod $mod): bool
    {
        return $mod->user_id == $user->id || $mod->game->user_id == $user->id; # From the requirements: "Only the creator of the game or the creator of the mod can update or delete it."
    }

    /**
     * Determine whether the user can permanently delete the model.
     */
    public function forceDelete(User $user, Mod $mod): bool
    {
        return $mod->user_id == $user->id || $mod->game->user_id == $user->id; # From the requirements: "Only the creator of the game or the creator of the mod can update or delete it."
    }
}
