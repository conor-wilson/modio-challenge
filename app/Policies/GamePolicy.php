<?php

namespace App\Policies;

use App\Models\Game;
use App\Models\User;

class GamePolicy
{
    /**
     * Determine whether the user can view any models.
     */
    public function viewAny(User $user): bool
    {
        return true; # From the requirements: "Any user can read/view a game."
    }

    /**
     * Determine whether the user can view the model.
     */
    public function view(User $user, Game $game): bool
    {
        return true; # From the requirements: "Any user can read/view a game."
    }

    /**
     * Determine whether the user can create models.
     */
    public function create(User $user): bool
    {
        return true; # From the requirements: "Any user must be able to create a game."
    }

    /**
     * Determine whether the user can update the model.
     */
    public function update(User $user, Game $game): bool
    {
        return $game->user_id == $user->id; # From the requirements: "Only the creator of the game can update or delete it."
    }

    /**
     * Determine whether the user can delete the model.
     */
    public function delete(User $user, Game $game): bool
    {
        return $game->user_id == $user->id; # From the requirements: "Only the creator of the game can update or delete it."
    }

    /**
     * Determine whether the user can restore the model.
     */
    public function restore(User $user, Game $game): bool
    {
        return $game->user_id == $user->id; # From the requirements: "Only the creator of the game can update or delete it."
    }

    /**
     * Determine whether the user can permanently delete the model.
     */
    public function forceDelete(User $user, Game $game): bool
    {
        return $game->user_id == $user->id; # From the requirements: "Only the creator of the game can update or delete it."
    }
}
