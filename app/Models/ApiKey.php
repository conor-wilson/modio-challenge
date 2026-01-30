<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * Class ApiKey
 * 
 * Model representing an API key for user authentication.
 * 
 * 
 * @package App\Models
 * 
 * @property int $id The primary key
 * @property int $user_id The ID of the user who owns this API key
 * @property string $key_hash The SHA-256 hash of the API key
 * @property \Illuminate\Support\Carbon $created_at
 * @property \Illuminate\Support\Carbon $updated_at
 * @property-read User $user The user who owns this API key
 */
class ApiKey extends Model
{
    use HasFactory;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'user_id',
        'key_hash',
    ];

    /**
     * Get the user that owns the API key.
     * 
     * @return BelongsTo
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
