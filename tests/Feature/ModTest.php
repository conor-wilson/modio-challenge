<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use App\Models\Game;
use App\Models\Mod;
use Illuminate\Http\Response;
use Tests\TestCase;

class ModTest extends TestCase
{

    // use RefreshDatabase;
    // protected $seeder = DatabaseSeeder::class;

    public function testBrowseSucceeds(): void
    {
        // todo update this test to assert that a paginated response was given.
        //  in order for this test to pass, you will need to seed at least 1 game
        //  and 1 mod
        $game = Game::inRandomOrder()->first();
        $mod = Mod::query()->where('game_id', '=', $game->id)->first();

        $this
            ->get(
                uri: 'api/games/' . $game->id . '/mods',
                headers: ['X-API-Key' => 'test-api-key-1'],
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
                'id' => $mod->id
                // todo assert game is valid
                // todo assert user is valid
            ]);
    }

    public function testCreateSucceedsWhileAuthenticated(): void
    {
        $game = Game::inRandomOrder()->first();

        $this
            ->post(
                uri: 'api/games/' . $game->id . '/mods',
                data: ['name' => 'Lightsaber'],
                headers: ['X-API-Key' => 'test-api-key-1']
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
                'name' => 'Lightsaber'
                // todo assert game is valid
                // todo assert user is valid
            ]);
    }

    public function testReadSucceeds(): void
    {
        // Create the game that we are going to add a mod to
        $response = $this
            ->post(
                uri: 'api/games',
                data: ['name' => 'Rogue Knight'],
                headers: ['X-API-Key' => 'test-api-key-1']
            )
            ->assertStatus(Response::HTTP_CREATED);
        $game = Game::find($response->json('id'));

        // Create the mod against the game we created above
        $response = $this
            ->post(
                uri: 'api/games/' . $game->id . '/mods',
                data: ['name' => 'Lightsaber'],
                headers: ['X-API-Key' => 'test-api-key-1']
            )
            ->assertStatus(Response::HTTP_CREATED);
        $mod = Mod::find($response->json('id'));

        // View the mod
        $this
            ->get(
                uri: 'api/games/' . $game->id . '/mods/' . $mod->id,
                headers: ['X-API-Key' => 'test-api-key-1']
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
                // todo assert game is valid
                // todo assert user is valid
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
                headers: ['X-API-Key' => 'test-api-key-1']
            )
            ->assertStatus(Response::HTTP_CREATED);
        $game = Game::find($response->json('id'));

        // Create the mod.
        $response = $this
            ->post(
                uri: 'api/games/' . $game->id . '/mods',
                data: ['name' => 'Lightsaber'],
                headers: ['X-API-Key' => 'test-api-key-1']
            )
            ->assertStatus(Response::HTTP_CREATED);
        $mod = Mod::find($response->json('id'));

        // Update the mod.
        $this
            ->put(
                uri: 'api/games/' . $game->id . '/mods/' . $mod->id,
                data: ['name' => 'Lightsabers (Full set)'],
                headers: ['X-API-Key' => 'test-api-key-1']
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
                'name' => 'Lightsabers (Full set)'
                // todo assert game is valid
                // todo assert user is valid
            ]);
    }

    public function testUpdateFailsWhileUnauthenticated(): void
    {
        // Create the game, just to create the game successfully.
        $response = $this
            ->post(
                uri: 'api/games',
                data: ['name' => 'Rogue Knight'],
                headers: ['X-API-Key' => 'test-api-key-1']
            );
        $game = Game::find($response->json('id'));

        $response = $this
            ->post(
                uri: 'api/games/' . $game->id . '/mods',
                data: ['name' => 'Lightsaber'],
                headers: ['X-API-Key' => 'test-api-key-1']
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
            headers: ['X-API-Key' => 'test-api-key-1'],
        );
        $game = Game::find($response->json('id'));

        // Create the mod.
        $response = $this
            ->post(
                uri: 'api/games/' . $game->id . '/mods',
                data: ['name' => 'Lightsaber'],
                headers: ['X-API-Key' => 'test-api-key-1'],
            )
            ->assertStatus(Response::HTTP_CREATED);
        $mod = Mod::find($response->json('id'));

        // and just for sanity we make sure it actually got created
        $this
            ->get(
                uri: 'api/games/' . $game->id . '/mods/' . $mod->id,
                headers: ['X-API-Key' => 'test-api-key-1'],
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
                headers: ['X-API-Key' => 'test-api-key-1'],
            );
        $game = Game::find($response->json('id'));

        // Create the mod.
        $response = $this
            ->post(
                uri: 'api/games/' . $game->id . '/mods',
                data: ['name' => 'Lightsaber'],
                headers: ['X-API-Key' => 'test-api-key-1'],
            )
            ->assertStatus(Response::HTTP_CREATED);
        $mod = Mod::find($response->json('id'));

        // Just for sanity we make sure it actually got created
        $this
            ->get(
                uri: 'api/games/' . $game->id . '/mods/' . $mod->id,
                headers: ['X-API-Key' => 'test-api-key-1'],
            )
            ->assertStatus(Response::HTTP_OK);

        // Then we finally attempt to delete it without authentication present
        $this
            ->delete(
                uri: 'api/games/' . $game->id . '/mods/' . $mod->id
            )
            ->assertStatus(Response::HTTP_UNAUTHORIZED);
    }
}
