<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Booking extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'venue_id',
        'user_id',
        'start_time',
        'end_time',
        'status',
        'total_price',
        'notes',
    ];

    protected $casts = [
        'start_time' => 'datetime',
        'end_time' => 'datetime',
        'total_price' => 'decimal:2',
    ];

    /**
     * Relationship: Booking belongs to a Venue
     */
    public function venue()
    {
        return $this->belongsTo(Venue::class);
    }

    /**
     * Relationship: Booking belongs to a User
     */
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Check if user owns this booking
     */
    public function isOwnedBy(User $user): bool
    {
        return $this->user_id === $user->id;
    }

    /**
     * Get booking status
     */
    public function getStatus(): string
    {
        return $this->status; // pending, confirmed, cancelled, completed
    }

    /**
     * Calculate price for booking
     */
    public function calculatePrice(): float
    {
        $hours = $this->start_time->diffInHours($this->end_time);
        return $hours * $this->venue->price_per_hour;
    }
}
