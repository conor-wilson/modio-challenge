<?php

namespace Database\Seeders;

// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

# TODO: Make this a bit better. Currently we create a new user and game for each mod, we should probably
#   create a set of users and games first, then assign mods to those.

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
        ]);

        # Ten random test users
        \App\Models\User::factory(10)->create();

        /* 
        API Key seeds 
        */

        \App\Models\ApiKey::factory()->create([
            'user_id' => $testUser->id,
            'key_hash' => hash('sha256', 'test-api-key-1'),
        ]);

        /*
        Game seeds 
        */

        # One specific test game
        $testGame = \App\Models\Game::factory()->create([
            'user_id' => $testUser->id,
            'name' => 'Test Game 1',
        ]);

        # Ten random games
        \App\Models\Game::factory(10)->create();

        /*
        Mod seeds 
        */

        # Three specific test mods
        \App\Models\Mod::factory()->create([
            'user_id' => $testUser->id,
            'game_id' => $testGame->id,
            'name' => 'Test Mod 1',
        ]);
        \App\Models\Mod::factory()->create([
            'user_id' => $testUser->id,
            'game_id' => $testGame->id,
            'name' => 'Test Mod 2',
        ]);
        \App\Models\Mod::factory()->create([
            'user_id' => $testUser->id,
            'game_id' => $testGame->id,
            'name' => 'Test Mod 3',
        ]);

        # Ten random mods
        \App\Models\Mod::factory(10)->create();
    }
}
