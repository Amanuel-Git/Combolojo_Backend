<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Event extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'name',
        'description',
        'start_date',
        'end_date',
        'location',
        'organizer_id',
        'capacity',
        'image_url',
        'is_active',
    ];

    protected $casts = [
        'is_active' => 'boolean',
        'start_date' => 'datetime',
        'end_date' => 'datetime',
        'capacity' => 'integer',
    ];

    /**
     * Relationship: Event belongs to a User (Organizer)
     */
    public function organizer()
    {
        return $this->belongsTo(User::class, 'organizer_id');
    }

    /**
     * Relationship: Event has many participants
     */
    public function participants()
    {
        return $this->belongsToMany(User::class, 'event_participants', 'event_id', 'user_id')
                    ->withTimestamps();
    }

    /**
     * Check if a user is the organizer
     */
    public function isOrganizedBy(User $user): bool
    {
        return $this->organizer_id === $user->id;
    }

    /**
     * Check if event is full
     */
    public function isFull(): bool
    {
        return $this->participants()->count() >= $this->capacity;
    }

    /**
     * Check if user has joined
     */
    public function hasUserJoined(User $user): bool
    {
        return $this->participants()->where('user_id', $user->id)->exists();
    }
}
