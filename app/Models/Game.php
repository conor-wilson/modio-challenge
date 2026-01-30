<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

/**
 * Class Game
 * 
 * Model representing a game in the system.
 * 
 * @package App\Models
 * 
 * @property int $id The primary key
 * @property int $user_id The ID of the user who created this game
 * @property string $name The name of the game
 * @property \Illuminate\Support\Carbon $created_at
 * @property \Illuminate\Support\Carbon $updated_at
 * @property-read User $user The user who created this game
 * @property-read \Illuminate\Database\Eloquent\Collection|Mod[] $mods The mods belonging to this game
 * @property-read int|null $mods_count The count of mods for this game
 * 
 * @OA\Schema(
 *     schema="Game",
 *     title="Game",
 *     description="Game model",
 *     @OA\Property(property="id", type="integer", description="Game ID", example=1),
 *     @OA\Property(property="user_id", type="integer", description="Creator user ID", example=1),
 *     @OA\Property(property="name", type="string", description="Game name", example="The Elder Scrolls V: Skyrim"),
 *     @OA\Property(property="created_at", type="string", format="date-time", description="Creation timestamp"),
 *     @OA\Property(property="updated_at", type="string", format="date-time", description="Last update timestamp")
 * )
 */
class Game extends Model
{
    use HasFactory;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'user_id',
        'name',
    ];

    /**
     * Get the user that owns the game.
     * 
     * @return BelongsTo
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Get the mods for the game.
     * 
     * @return HasMany
     */
    public function mods(): HasMany
    {
        return $this->hasMany(Mod::class);
    }
}
