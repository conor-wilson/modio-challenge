<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\Response;
use Tests\TestCase;

class GameTest extends TestCase
{
    use RefreshDatabase; # This trait ensures the database is reset for each test

    public function testBrowseSucceeds(): void
    {
        // Create a user and API key for authentication
        $user = \App\Models\User::factory()->create();
        \App\Models\ApiKey::create([
            'user_id' => $user->id,
            'key_hash' => hash('sha256', 'test-api-key-1'),
        ]);

        // Seed 3 games for the paginated response
        \App\Models\Game::factory()->count(3)->create();

        $this
            ->get(
                uri: 'api/games',
                headers: ['X-API-Key' => 'test-api-key-1'],
            )
            ->assertStatus(Response::HTTP_OK)
            ->assertJsonStructure([
                'current_page',
                'data' => [
                    '*' => [
                        'id',
                        'name',
                        'user_id',
                        'created_at',
                        'updated_at'
                    ]
                ],
                'first_page_url',
                'from',
                'last_page',
                'last_page_url',
                'links',
                'next_page_url',
                'path',
                'per_page',
                'prev_page_url',
                'to',
                'total'
            ])
            ->assertJsonCount(3, 'data');
    }

    public function testCreateSucceedsWhileAuthenticated(): void
    {
        $this
            ->post(
                uri: 'api/games',
                data: ['name' => 'Rogue Knight'],
                headers: ['X-API-Key' => 'test-api-key-1'],
            )
            ->assertStatus(Response::HTTP_CREATED)
            ->assertJsonStructure([
                'id',
                'name',
                'user_id',
                'created_at',
                'updated_at'
            ])
            ->assertJsonFragment([
                'name' => 'Rogue Knight'
            ]);
    }

    public function testReadSucceeds(): void
    {
        # Create a game first
        $response = $this
            ->post(
                uri: 'api/games',
                data: ['name' => 'Rogue Knight'],
                headers: ['X-API-Key' => 'test-api-key-1'],
            );

        # Read the game
        $this
            ->get(
                uri: 'api/games/' . $response->json('id'),
                headers: ['X-API-Key' => 'test-api-key-1'],
            )
            ->assertStatus(Response::HTTP_OK)
            ->assertJsonStructure([
                'id',
                'name',
                'user_id',
                'created_at',
                'updated_at'
            ])
            ->assertJsonFragment([
                'name' => 'Rogue Knight',
            ]);
    }

    public function testCreateFailsWhileUnauthenticated(): void
    {
        $this
            ->post(
                uri: 'api/games',
                data: ['name' => 'Rogue Knight']
            )
            ->assertStatus(Response::HTTP_UNAUTHORIZED);
    }

    public function testUpdateSucceedsWhileAuthenticated(): void
    {
        # Create the game first
        $response = $this
            ->post(
                uri: 'api/games',
                data: ['name' => 'Rogue Knight'],
                headers: ['X-API-Key' => 'test-api-key-1'],
            );

        # Update the game
        $this
            ->put(
                uri: 'api/games/' . $response->json('id'),
                data: ['name' => 'Rogue Knight Remastered'],
                headers: ['X-API-Key' => 'test-api-key-1'],
            )
            ->assertStatus(Response::HTTP_OK)
            ->assertJsonStructure([
                'id',
                'name',
                'user_id',
                'created_at',
                'updated_at'
            ])
            ->assertJsonFragment([
                'name' => 'Rogue Knight Remastered'
            ]);
    }

    public function testUpdateFailsWhileUnauthenticated(): void
    {
        # Create the game first
        $response = $this
            ->post(
                uri: 'api/games',
                data: ['name' => 'Rogue Knight'],
                headers: ['X-API-Key' => 'test-api-key-1'],
            );

        # Attempt to update the game while unauthenticated
        $this
            ->put(
                uri: 'api/games/' . $response->json('id'),
                data: ['name' => 'Rogue Knight Remastered']
            )
            ->assertStatus(Response::HTTP_UNAUTHORIZED);
    }

    public function testDeleteSucceedsWhileAuthenticated(): void
    {
        # Create the game first
        $response = $this
            ->post(
                uri: 'api/games',
                data: ['name' => 'Rogue Knight'],
                headers: ['X-API-Key' => 'test-api-key-1'],
            );

        # Ensure the game actually exists
        $this
            ->get(
                uri: 'api/games/' . $response->json('id'),
                headers: ['X-API-Key' => 'test-api-key-1'],
            )
            ->assertStatus(Response::HTTP_OK)
            ->assertJsonStructure([
                'id',
                'name',
                'user_id',
                'created_at',
                'updated_at'
            ])
            ->assertJsonFragment([
                'name' => 'Rogue Knight'
            ]);

        # Delete the game
        $this
            ->delete(
                uri: 'api/games/' . $response->json('id'),
                headers: ['X-API-Key' => 'test-api-key-1'],
            )
            ->assertStatus(Response::HTTP_NO_CONTENT);
    }

    public function testDeleteFailsWhileUnauthenticated(): void
    {
        # Create the game first
        $response = $this
            ->post(
                uri: 'api/games',
                data: ['name' => 'Rogue Knight'],
                headers: ['X-API-Key' => 'test-api-key-1'],
            );

        # Ensure the game actually exists
        $this
            ->get(
                uri: 'api/games/' . $response->json('id'),
                headers: ['X-API-Key' => 'test-api-key-1'],
            )
            ->assertStatus(Response::HTTP_OK)
            ->assertJsonStructure([
                'id',
                'name',
                'user_id'
            ])
            ->assertJsonFragment([
                'name' => 'Rogue Knight'
            ]);

        # Attempt to delete the game while unauthenticated
        $this
            ->delete(
                uri: 'api/games/' . $response->json('id')
            )
            ->assertStatus(Response::HTTP_UNAUTHORIZED);
    }
}
