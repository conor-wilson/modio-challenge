<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * Class Mod
 * 
 * Model representing a mod for a game.
 * 
 * @package App\Models
 * 
 * @property int $id The primary key
 * @property int $game_id The ID of the game this mod belongs to
 * @property int $user_id The ID of the user who created this mod
 * @property string $name The name of the mod
 * @property \Illuminate\Support\Carbon $created_at
 * @property \Illuminate\Support\Carbon $updated_at
 * @property-read User $user The user who created this mod
 * @property-read Game $game The game this mod belongs to
 * 
 * @OA\Schema(
 *     schema="Mod",
 *     title="Mod",
 *     description="Mod model",
 *     @OA\Property(property="id", type="integer", description="Mod ID", example=1),
 *     @OA\Property(property="game_id", type="integer", description="Parent game ID", example=1),
 *     @OA\Property(property="user_id", type="integer", description="Creator user ID", example=1),
 *     @OA\Property(property="name", type="string", description="Mod name", example="Enhanced Graphics Overhaul"),
 *     @OA\Property(property="created_at", type="string", format="date-time", description="Creation timestamp"),
 *     @OA\Property(property="updated_at", type="string", format="date-time", description="Last update timestamp")
 * )
 */
class Mod extends Model
{
    use HasFactory;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'game_id',
        'user_id',
        'name',
    ];

    /**
     * Get the user that owns the mod.
     * 
     * @return BelongsTo
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Get the game that owns the mod.
     * 
     * @return BelongsTo
     */
    public function game(): BelongsTo
    {
        return $this->belongsTo(Game::class);
    }
}
