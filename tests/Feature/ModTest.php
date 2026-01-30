<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use App\Models\Game;
use App\Models\Mod;
use Illuminate\Http\Response;
use Tests\TestCase;

class ModTest extends TestCase
{

    # Seed the database before each test
    use RefreshDatabase;
    protected $seed = true;

    public function testBrowseSucceeds(): void
    {
        // Obtain a random game and it's most recently created mod
        $game = Game::inRandomOrder()->first();
        $mod = Mod::query()->where('game_id', '=', $game->id)->first();

        $this
            ->get(
                uri: 'api/games/' . $game->id . '/mods',
                headers: ['X-API-Key' => self::TEST_API_KEY],
            )
            ->assertStatus(Response::HTTP_OK)
            ->assertJsonStructure([
                'current_page',
                'data' => [
                    '*' => [
                        'id',
                        'name',
                        'game_id',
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
                'total',
            ])
            ->assertJsonPath('data.0.id', $mod->id)
            ->assertJsonPath('data.0.game_id', $game->id) # Validates that the first mod returned belongs to the correct game
            ->assertJsonPath('data.0.user_id', $mod->user_id); # Validates that the first mod returned belongs to the correct user
    }

    public function testCreateSucceedsWhileAuthenticated(): void
    {
        $game = Game::inRandomOrder()->first();
        $testUser = \App\Models\User::where('email', 'test@example.com')->first(); # TODO: There's probably a better way to do this.

        $this
            ->post(
                uri: 'api/games/' . $game->id . '/mods',
                data: ['name' => 'Lightsaber'],
                headers: ['X-API-Key' => self::TEST_API_KEY]
            )
            ->assertStatus(Response::HTTP_CREATED)
            ->assertJsonStructure([
                'id',
                'name',
                'game_id',
                'user_id',
                'created_at',
                'updated_at'
            ])
            ->assertJsonFragment([
                'name' => 'Lightsaber',
                'game_id' => $game->id,
                'user_id' => $testUser->id,
            ]);
    }

    public function testReadSucceeds(): void
    {
        // Create the game that we are going to add a mod to
        $response = $this
            ->post(
                uri: 'api/games',
                data: ['name' => 'Rogue Knight'],
                headers: ['X-API-Key' => self::TEST_API_KEY]
            )
            ->assertStatus(Response::HTTP_CREATED);
        $game = Game::find($response->json('id'));

        // Create the mod against the game we created above
        $response = $this
            ->post(
                uri: 'api/games/' . $game->id . '/mods',
                data: ['name' => 'Lightsaber'],
                headers: ['X-API-Key' => self::TEST_API_KEY]
            )
            ->assertStatus(Response::HTTP_CREATED);
        $mod = Mod::find($response->json('id'));

        // View the mod
        $this
            ->get(
                uri: 'api/games/' . $game->id . '/mods/' . $mod->id,
                headers: ['X-API-Key' => self::TEST_API_KEY]
            )
            ->assertStatus(Response::HTTP_OK)
            ->assertJsonStructure([
                'id',
                'name',
                'game_id',
                'user_id',
                'created_at',
                'updated_at'
            ])
            ->assertJsonFragment([
                'name' => 'Lightsaber',
                'game_id' => $game->id,
                'user_id' => $mod->user_id,
            ]);


    }

    public function testCreateFailsWhileUnauthenticated(): void
    {
        $game = Game::inRandomOrder()->first();

        $this
            ->post(
                uri: 'api/games/' . $game->id . '/mods',
                data: ['name' => 'Lightsaber']
            )
            ->assertStatus(Response::HTTP_UNAUTHORIZED);
    }

    public function testUpdateSucceedsWhileAuthenticated(): void
    {
        // Create the game.
        $response = $this
            ->post(
                uri: 'api/games',
                data: ['name' => 'Rogue Knight'],
                headers: ['X-API-Key' => self::TEST_API_KEY]
            )
            ->assertStatus(Response::HTTP_CREATED);
        $game = Game::find($response->json('id'));

        // Create the mod.
        $response = $this
            ->post(
                uri: 'api/games/' . $game->id . '/mods',
                data: ['name' => 'Lightsaber'],
                headers: ['X-API-Key' => self::TEST_API_KEY]
            )
            ->assertStatus(Response::HTTP_CREATED);
        $mod = Mod::find($response->json('id'));

        // Update the mod.
        $this
            ->put(
                uri: 'api/games/' . $game->id . '/mods/' . $mod->id,
                data: ['name' => 'Lightsabers (Full set)'],
                headers: ['X-API-Key' => self::TEST_API_KEY]
            )
            ->assertStatus(Response::HTTP_OK)
            ->assertJsonStructure([
                'id',
                'name',
                'game_id',
                'user_id',
                'created_at',
                'updated_at'
            ])
            ->assertJsonFragment([
                'name' => 'Lightsabers (Full set)',
                'game_id' => $game->id,
                'user_id' => $mod->user_id,
            ]);
    }

    public function testUpdateFailsWhileUnauthenticated(): void
    {
        // Create the game, just to create the game successfully.
        $response = $this
            ->post(
                uri: 'api/games',
                data: ['name' => 'Rogue Knight'],
                headers: ['X-API-Key' => self::TEST_API_KEY]
            );
        $game = Game::find($response->json('id'));

        $response = $this
            ->post(
                uri: 'api/games/' . $game->id . '/mods',
                data: ['name' => 'Lightsaber'],
                headers: ['X-API-Key' => self::TEST_API_KEY]
            );
        $mod = Mod::find($response->json('id'));

        // This should fail with 401 Unauthorized, as expected
        $this
            ->put(
                uri: 'api/games/' . $game->id . '/mods/' . $mod->id,
                data: ['name' => 'Lightsabers (Full set)']
            )
            ->assertStatus(Response::HTTP_UNAUTHORIZED);
    }

    public function testDeleteSucceedsWhileAuthenticated(): void
    {
        // Create the game just so that we have something to attempt to delete.
        $response = $this->post(
            uri: 'api/games',
            data: ['name' => 'Rogue Knight'],
            headers: ['X-API-Key' => self::TEST_API_KEY],
        );
        $game = Game::find($response->json('id'));

        // Create the mod.
        $response = $this
            ->post(
                uri: 'api/games/' . $game->id . '/mods',
                data: ['name' => 'Lightsaber'],
                headers: ['X-API-Key' => self::TEST_API_KEY],
            )
            ->assertStatus(Response::HTTP_CREATED);
        $mod = Mod::find($response->json('id'));

        // and just for sanity we make sure it actually got created
        $this
            ->get(
                uri: 'api/games/' . $game->id . '/mods/' . $mod->id,
                headers: ['X-API-Key' => self::TEST_API_KEY],
            )
            ->assertStatus(Response::HTTP_OK);

        // then we finally attempt to delete it without authentication present
        $this
            ->delete(
                uri: 'api/games/' . $game->id . '/mods/' . $mod->id,
            )
            ->assertStatus(Response::HTTP_UNAUTHORIZED);
    }

    public function testDeleteFailsWhileUnauthenticated(): void
    {
        // Create the game just so that we have something to attempt to delete.
        $response = $this
            ->post(
                uri: 'api/games',
                data: ['name' => 'Rogue Knight'],
                headers: ['X-API-Key' => self::TEST_API_KEY],
            );
        $game = Game::find($response->json('id'));

        // Create the mod.
        $response = $this
            ->post(
                uri: 'api/games/' . $game->id . '/mods',
                data: ['name' => 'Lightsaber'],
                headers: ['X-API-Key' => self::TEST_API_KEY],
            )
            ->assertStatus(Response::HTTP_CREATED);
        $mod = Mod::find($response->json('id'));

        // Just for sanity we make sure it actually got created
        $this
            ->get(
                uri: 'api/games/' . $game->id . '/mods/' . $mod->id,
                headers: ['X-API-Key' => self::TEST_API_KEY],
            )
            ->assertStatus(Response::HTTP_OK);

        // Then we finally attempt to delete it without authentication present
        $this
            ->delete(
                uri: 'api/games/' . $game->id . '/mods/' . $mod->id
            )
            ->assertStatus(Response::HTTP_UNAUTHORIZED);
    }

    public function testCreateFailsWhenNameIsNotProvided(): void
    {
        $game = Game::inRandomOrder()->first();

        $this
            ->post(
                uri: 'api/games/' . $game->id . '/mods',
                data: [],
                headers: [
                    'X-API-Key' => self::TEST_API_KEY,
                    'Accept' => 'application/json'
                ]
            )
            ->assertStatus(Response::HTTP_UNPROCESSABLE_ENTITY)
            ->assertJsonValidationErrors(['name']);
    }

    public function testCreateFailsWhenNameIsWrongDataType(): void
    {
        $game = Game::inRandomOrder()->first();

        $this
            ->post(
                uri: 'api/games/' . $game->id . '/mods',
                data: ['name' => 12345],
                headers: [
                    'X-API-Key' => self::TEST_API_KEY,
                    'Accept' => 'application/json'
                ]
            )
            ->assertStatus(Response::HTTP_UNPROCESSABLE_ENTITY)
            ->assertJsonValidationErrors(['name']);
    }

    public function testCreateFailsWhenNameIsTooLong(): void
    {
        $game = Game::inRandomOrder()->first();

        // Create a name with 256 characters (exceeds the max:255 validation rule)
        $longName = str_repeat('a', 256);

        $this
            ->post(
                uri: 'api/games/' . $game->id . '/mods',
                data: ['name' => $longName],
                headers: [
                    'X-API-Key' => self::TEST_API_KEY,
                    'Accept' => 'application/json'
                ]
            )
            ->assertStatus(Response::HTTP_UNPROCESSABLE_ENTITY)
            ->assertJsonValidationErrors(['name']);
    }

    public function testUpdateFailsWhenNameIsNotProvided(): void
    {
        // Create the game.
        $response = $this
            ->post(
                uri: 'api/games',
                data: ['name' => 'Rogue Knight'],
                headers: ['X-API-Key' => self::TEST_API_KEY]
            )
            ->assertStatus(Response::HTTP_CREATED);
        $game = Game::find($response->json('id'));

        // Create the mod.
        $response = $this
            ->post(
                uri: 'api/games/' . $game->id . '/mods',
                data: ['name' => 'Lightsaber'],
                headers: ['X-API-Key' => self::TEST_API_KEY]
            )
            ->assertStatus(Response::HTTP_CREATED);
        $mod = Mod::find($response->json('id'));

        // Attempt to update without providing name.
        $this
            ->put(
                uri: 'api/games/' . $game->id . '/mods/' . $mod->id,
                data: [],
                headers: [
                    'X-API-Key' => self::TEST_API_KEY,
                    'Accept' => 'application/json'
                ]
            )
            ->assertStatus(Response::HTTP_UNPROCESSABLE_ENTITY)
            ->assertJsonValidationErrors(['name']);
    }

    public function testUpdateFailsWhenNameIsWrongDataType(): void
    {
        // Create the game.
        $response = $this
            ->post(
                uri: 'api/games',
                data: ['name' => 'Rogue Knight'],
                headers: ['X-API-Key' => self::TEST_API_KEY]
            )
            ->assertStatus(Response::HTTP_CREATED);
        $game = Game::find($response->json('id'));

        // Create the mod.
        $response = $this
            ->post(
                uri: 'api/games/' . $game->id . '/mods',
                data: ['name' => 'Lightsaber'],
                headers: ['X-API-Key' => self::TEST_API_KEY]
            )
            ->assertStatus(Response::HTTP_CREATED);
        $mod = Mod::find($response->json('id'));

        // Attempt to update with wrong data type.
        $this
            ->put(
                uri: 'api/games/' . $game->id . '/mods/' . $mod->id,
                data: ['name' => 12345],
                headers: [
                    'X-API-Key' => self::TEST_API_KEY,
                    'Accept' => 'application/json'
                ]
            )
            ->assertStatus(Response::HTTP_UNPROCESSABLE_ENTITY)
            ->assertJsonValidationErrors(['name']);
    }

    public function testUpdateFailsWhenNameIsTooLong(): void
    {
        // Create the game.
        $response = $this
            ->post(
                uri: 'api/games',
                data: ['name' => 'Rogue Knight'],
                headers: ['X-API-Key' => self::TEST_API_KEY]
            )
            ->assertStatus(Response::HTTP_CREATED);
        $game = Game::find($response->json('id'));

        // Create the mod.
        $response = $this
            ->post(
                uri: 'api/games/' . $game->id . '/mods',
                data: ['name' => 'Lightsaber'],
                headers: ['X-API-Key' => self::TEST_API_KEY]
            )
            ->assertStatus(Response::HTTP_CREATED);
        $mod = Mod::find($response->json('id'));

        // Create a name with 256 characters (exceeds the max:255 validation rule)
        $longName = str_repeat('a', 256);

        // Attempt to update with name that's too long.
        $this
            ->put(
                uri: 'api/games/' . $game->id . '/mods/' . $mod->id,
                data: ['name' => $longName],
                headers: [
                    'X-API-Key' => self::TEST_API_KEY,
                    'Accept' => 'application/json'
                ]
            )
            ->assertStatus(Response::HTTP_UNPROCESSABLE_ENTITY)
            ->assertJsonValidationErrors(['name']);
    }
}
