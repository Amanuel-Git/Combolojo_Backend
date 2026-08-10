<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Game extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'name',
        'description',
        'start_time',
        'end_time',
        'venue_id',
        'organizer_id',
        'max_players',
        'image_url',
        'is_active',
        'sport_type',
    ];

    protected $casts = [
        'is_active' => 'boolean',
        'start_time' => 'datetime',
        'end_time' => 'datetime',
        'max_players' => 'integer',
    ];

    /**
     * Relationship: Game has a Venue
     */
    public function venue()
    {
        return $this->belongsTo(Venue::class);
    }

    /**
     * Relationship: Game belongs to an Organizer (User)
     */
    public function organizer()
    {
        return $this->belongsTo(User::class, 'organizer_id');
    }

    /**
     * Relationship: Game has many players
     */
    public function players()
    {
        return $this->belongsToMany(User::class, 'game_players', 'game_id', 'user_id')
                    ->withTimestamps();
    }

    /**
     * Check if organized by user
     */
    public function isOrganizedBy(User $user): bool
    {
        return $this->organizer_id === $user->id;
    }

    /**
     * Check if game is full
     */
    public function isFull(): bool
    {
        return $this->players()->count() >= $this->max_players;
    }

    /**
     * Check if user has joined
     */
    public function hasUserJoined(User $user): bool
    {
        return $this->players()->where('user_id', $user->id)->exists();
    }
}
