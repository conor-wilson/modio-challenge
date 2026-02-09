<?php

namespace Tests\Feature;

use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\Response;
use Tests\TestCase;

class GameTest extends TestCase
{
    # Seed the database before each test
    use RefreshDatabase;
    protected $seed = true;

    public function testBrowseSucceeds(): void
    {
        $this->authenticateTestUser();

        $this
            ->get(uri: 'api/games')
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
            ->assertJsonCount(10, 'data'); # There are 11 games seeded in the seeder, but we expect 10 per page in the response
    }

    public function testCreateSucceedsWhileAuthenticated(): void
    {
        $this->authenticateTestUser();

        $this
            ->post(
                uri: 'api/games',
                data: ['name' => 'Rogue Knight']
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
        $this->authenticateTestUser();

        # Create a game first
        $response = $this
            ->post(
                uri: 'api/games',
                data: ['name' => 'Rogue Knight']
            );

        # Read the game
        $this
            ->get(uri: 'api/games/' . $response->json('id'))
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
        $this->authenticateTestUser();

        # Create the game first
        $response = $this
            ->post(
                uri: 'api/games',
                data: ['name' => 'Rogue Knight']
            );

        # Update the game
        $this
            ->put(
                uri: 'api/games/' . $response->json('id'),
                data: ['name' => 'Rogue Knight Remastered']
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
        $this->authenticateTestUser();

        # Create the game first
        $response = $this
            ->post(
                uri: 'api/games',
                data: ['name' => 'Rogue Knight']
            );

        # Clear authentication
        $this->clearAuthentication();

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
        $this->authenticateTestUser();

        # Create the game first
        $response = $this
            ->post(
                uri: 'api/games',
                data: ['name' => 'Rogue Knight']
            );

        # Ensure the game actually exists
        $this
            ->get(uri: 'api/games/' . $response->json('id'))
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
            ->delete(uri: 'api/games/' . $response->json('id'))
            ->assertStatus(Response::HTTP_NO_CONTENT);
    }

    public function testDeleteFailsWhileUnauthenticated(): void
    {
        $this->authenticateTestUser();

        # Create the game first
        $response = $this
            ->post(
                uri: 'api/games',
                data: ['name' => 'Rogue Knight']
            );

        # Ensure the game actually exists
        $this
            ->get(uri: 'api/games/' . $response->json('id'))
            ->assertStatus(Response::HTTP_OK)
            ->assertJsonStructure([
                'id',
                'name',
                'user_id'
            ])
            ->assertJsonFragment([
                'name' => 'Rogue Knight'
            ]);

        # Clear authentication
        $this->clearAuthentication();

        # Attempt to delete the game while unauthenticated
        $this
            ->delete(
                uri: 'api/games/' . $response->json('id')
            )
            ->assertStatus(Response::HTTP_UNAUTHORIZED);
    }

    public function testCreateFailsWhenNameIsNotProvided(): void
    {
        $this->authenticateTestUser();

        $this
            ->post(
                uri: 'api/games',
                data: [],
                headers: ['Accept' => 'application/json']
            )
            ->assertStatus(Response::HTTP_UNPROCESSABLE_ENTITY)
            ->assertJsonValidationErrors(['name']);
    }

    public function testCreateFailsWhenNameIsWrongDataType(): void
    {
        $this->authenticateTestUser();

        $this
            ->post(
                uri: 'api/games',
                data: ['name' => 12345],
                headers: ['Accept' => 'application/json']
            )
            ->assertStatus(Response::HTTP_UNPROCESSABLE_ENTITY)
            ->assertJsonValidationErrors(['name']);
    }

    public function testCreateFailsWhenNameIsTooLong(): void
    {
        $this->authenticateTestUser();

        // Create a name with 256 characters (exceeds the max:255 validation rule)
        $longName = str_repeat('a', 256);

        $this
            ->post(
                uri: 'api/games',
                data: ['name' => $longName],
                headers: ['Accept' => 'application/json']
            )
            ->assertStatus(Response::HTTP_UNPROCESSABLE_ENTITY)
            ->assertJsonValidationErrors(['name']);
    }

    public function testUpdateFailsWhenNameIsNotProvided(): void
    {
        $this->authenticateTestUser();

        // Create the game first
        $response = $this
            ->post(
                uri: 'api/games',
                data: ['name' => 'Rogue Knight']
            )
            ->assertStatus(Response::HTTP_CREATED);

        // Attempt to update without providing name
        $this
            ->put(
                uri: 'api/games/' . $response->json('id'),
                data: [],
                headers: ['Accept' => 'application/json']
            )
            ->assertStatus(Response::HTTP_UNPROCESSABLE_ENTITY)
            ->assertJsonValidationErrors(['name']);
    }

    public function testUpdateFailsWhenNameIsWrongDataType(): void
    {
        $this->authenticateTestUser();

        // Create the game first
        $response = $this
            ->post(
                uri: 'api/games',
                data: ['name' => 'Rogue Knight']
            )
            ->assertStatus(Response::HTTP_CREATED);

        // Attempt to update with wrong data type
        $this
            ->put(
                uri: 'api/games/' . $response->json('id'),
                data: ['name' => 12345],
                headers: ['Accept' => 'application/json']
            )
            ->assertStatus(Response::HTTP_UNPROCESSABLE_ENTITY)
            ->assertJsonValidationErrors(['name']);
    }

    public function testUpdateFailsWhenNameIsTooLong(): void
    {
        $this->authenticateTestUser();

        // Create the game first
        $response = $this
            ->post(
                uri: 'api/games',
                data: ['name' => 'Rogue Knight']
            )
            ->assertStatus(Response::HTTP_CREATED);

        // Create a name with 256 characters (exceeds the max:255 validation rule)
        $longName = str_repeat('a', 256);

        // Attempt to update with name that's too long
        $this
            ->put(
                uri: 'api/games/' . $response->json('id'),
                data: ['name' => $longName],
                headers: ['Accept' => 'application/json']
            )
            ->assertStatus(Response::HTTP_UNPROCESSABLE_ENTITY)
            ->assertJsonValidationErrors(['name']);
    }
}
