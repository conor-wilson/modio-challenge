<?php

namespace Database\Factories;

use App\Models\User;
use App\Models\Game;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * Class ModFactory
 * 
 * Factory for generating Mod model instances for testing and seeding.
 *
 * @package Database\Factories
 * 
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Mod>
 */
class ModFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed> Array of default model attributes
     */
    public function definition(): array
    {
        return [
            'name' => fake()->word(),
        ];
    }

    /**
     * Set the user for the mod.
     *
     * @param User $user The user who will be the mod creator
     * @return static The factory instance for method chaining
     */
    public function forUser(User $user): static
    {
        return $this->state(fn(array $attributes) => [
            'user_id' => $user->id,
        ]);
    }

    /**
     * Set the game for the mod.
     *
     * @param Game $game The game this mod will belong to
     * @return static The factory instance for method chaining
     */
    public function forGame(Game $game): static
    {
        return $this->state(fn(array $attributes) => [
            'game_id' => $game->id,
        ]);
    }
}
