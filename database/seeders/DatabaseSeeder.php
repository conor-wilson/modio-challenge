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

        # Ten random test users
        \App\Models\User::factory(10)->create();

        # One specific test user
        $testUser = \App\Models\User::factory()->create([
            'name' => 'Test User',
            'email' => 'test@example.com',
        ]);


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

        # Ten random games
        \App\Models\Game::factory(10)->create();

        # One specific test game
        \App\Models\Game::factory()->create([
            'user_id' => $testUser->id,
            'name' => 'Test Game 1',
        ]);
            
    }
}
