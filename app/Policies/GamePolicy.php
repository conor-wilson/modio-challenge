<?php

namespace App\Policies;

use App\Models\Game;
use App\Models\User;

/**
 * Class GamePolicy
 * 
 * Authorization policy for Game model operations.
 * 
 * @package App\Policies
 */
class GamePolicy
{
    /**
     * Determine whether the user can view any models.
     * 
     * @param User $user The authenticated user attempting the action
     * @return bool True if the user can view the game list
     */
    public function viewAny(User $user): bool
    {
        return true; # From the requirements: "Any user can read/view a game."
    }

    /**
     * Determine whether the user can view the model.
     * 
     * @param User $user The authenticated user attempting the action
     * @param Game $game The game being accessed
     * @return bool True if the user can view the game
     */
    public function view(User $user, Game $game): bool
    {
        return true; # From the requirements: "Any user can read/view a game."
    }

    /**
     * Determine whether the user can create models.
     * 
     * @param User $user The authenticated user attempting the action
     * @return bool True if the user can create games
     */
    public function create(User $user): bool
    {
        return true; # From the requirements: "Any user must be able to create a game."
    }

    /**
     * Determine whether the user can update the model.
     * 
     * @param User $user The authenticated user attempting the action
     * @param Game $game The game being updated
     * @return bool True if the user is the game creator
     */
    public function update(User $user, Game $game): bool
    {
        return $game->user_id == $user->id; # From the requirements: "Only the creator of the game can update or delete it."
    }

    /**
     * Determine whether the user can delete the model.
     * 
     * @param User $user The authenticated user attempting the action
     * @param Game $game The game being deleted
     * @return bool True if the user is the game creator
     */
    public function delete(User $user, Game $game): bool
    {
        return $game->user_id == $user->id; # From the requirements: "Only the creator of the game can update or delete it."
    }

    /**
     * Determine whether the user can restore the model.
     * 
     * @param User $user The authenticated user attempting the action
     * @param Game $game The game being restored
     * @return bool True if the user is the game creator
     */
    public function restore(User $user, Game $game): bool
    {
        return $game->user_id == $user->id; # From the requirements: "Only the creator of the game can update or delete it."
    }

    /**
     * Determine whether the user can permanently delete the model.
     * 
     * @param User $user The authenticated user attempting the action
     * @param Game $game The game being permanently deleted
     * @return bool True if the user is the game creator
     */
    public function forceDelete(User $user, Game $game): bool
    {
        return $game->user_id == $user->id; # From the requirements: "Only the creator of the game can update or delete it."
    }
}
