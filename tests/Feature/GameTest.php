<?php

namespace Tests\Feature;

// use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\Response;
use Tests\TestCase;

class GameTest extends TestCase
{
    public function testBrowseSucceeds(): void
    {
        // todo update this test to assert that a paginated response was given
        //  in order for this test to pass, you will need to seed at least 1 game
        $this
            ->get(
                uri: 'api/games',
                headers: ['X-API-Key' => 'test-api-key-1'],
            )
            ->assertStatus(Response::HTTP_OK)
            ->assertJsonStructure([
                'id',
                'name',
                'user_id',
                'created_at',
                'updated_at'
            ]);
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
