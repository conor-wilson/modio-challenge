<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail; # TODO: This looks like an easter egg to me
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Laravel\Passport\HasApiTokens;

/**
 * Class User
 * 
 * Model representing an authenticated user in the system.
 * 
 * @package App\Models
 * 
 * @property int $id The primary key
 * @property string $name The user's name
 * @property string $email The user's email address
 * @property \Illuminate\Support\Carbon|null $email_verified_at
 * @property string $password The hashed password
 * @property string|null $remember_token
 * @property \Illuminate\Support\Carbon $created_at
 * @property \Illuminate\Support\Carbon $updated_at
 * @property-read \Illuminate\Database\Eloquent\Collection|ApiKey[] $apiKeys The API keys belonging to this user
 * @property-read int|null $api_keys_count
 * @property-read \Illuminate\Database\Eloquent\Collection|Game[] $games The games created by this user
 * @property-read int|null $games_count
 * @property-read \Illuminate\Database\Eloquent\Collection|Mod[] $mods The mods created by this user
 * @property-read int|null $mods_count
 * @property-read \Illuminate\Notifications\DatabaseNotificationCollection|\Illuminate\Notifications\DatabaseNotification[] $notifications
 * @property-read int|null $notifications_count
 */
class User extends Authenticatable
{
    use HasApiTokens, HasFactory, Notifiable;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'name',
        'email',
        'password',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var array<int, string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'email_verified_at' => 'datetime',
        'password' => 'hashed',
    ];

    /**
     * Get the API keys for the user.
     * 
     * @return HasMany
     */
    public function apiKeys(): HasMany
    {
        return $this->hasMany(ApiKey::class);
    }

    /**
     * Get the games for the user.
     * 
     * @return HasMany
     */
    public function games(): HasMany
    {
        return $this->hasMany(Game::class);
    }

    /**
     * Get the mods for the user.
     * 
     * @return HasMany
     */
    public function mods(): HasMany
    {
        return $this->hasMany(Mod::class);
    }
}
