<?php

namespace Database\Seeders;

// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        /* 
        User seeds 
        */

        # One specific test user
        $testUser = \App\Models\User::factory()->create([
            'name' => 'Test User',
            'email' => 'test@example.com',
            'password'=> 'password123',
        ]);

        # Ten random test users
        $randomUsers = \App\Models\User::factory()->count(10)->create();
        $allUsers = $randomUsers->push($testUser);

        /*
        Game seeds 
        */

        # One specific test game
        $testGame = \App\Models\Game::factory()
            ->forUser($testUser)
            ->create([
                'name' => 'Test Game 1',
            ]);

        # Ten random games - distribute them among all users
        $randomGames = \App\Models\Game::factory()->count(10)->create(
            fn() => ['user_id' => $allUsers->random()->id]
        );
        $allGames = $randomGames->push($testGame);

        /*
        Mod seeds 
        */

        # One specific test mod for the test game
        \App\Models\Mod::factory()
            ->forUser($testUser)
            ->forGame($testGame)
            ->create([
                'name' => 'Test Mod 1',
            ]);

        # Ensure every game has at least one mod
        $allGames->each(
            fn($game) =>
            \App\Models\Mod::factory()
                ->forUser($allUsers->random())
                ->forGame($game)
                ->create()
        );

        # Add some additional random mods
        \App\Models\Mod::factory()->count(10)->create(
            fn() => [
                'user_id' => $allUsers->random()->id,
                'game_id' => $allGames->random()->id,
            ]
        );
    }
}
