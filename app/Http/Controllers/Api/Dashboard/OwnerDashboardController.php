<?php

namespace App\Http\Controllers\Api\Dashboard;

use App\Http\Controllers\Controller;
use App\Models\Venue;
use App\Models\Booking;
use Illuminate\Http\Request;

class OwnerDashboardController extends Controller
{
    /**
     * Get owner dashboard
     * GET /api/owner/dashboard
     */
    public function index(Request $request)
    {
        $user = $request->user();

        $stats = [
            'total_venues' => Venue::where('owner_id', $user->id)->count(),
            'total_bookings' => Booking::whereHas('venue', function ($query) use ($user) {
                $query->where('owner_id', $user->id);
            })->count(),
            'pending_bookings' => Booking::where('status', 'pending')
                ->whereHas('venue', function ($query) use ($user) {
                    $query->where('owner_id', $user->id);
                })->count(),
            'confirmed_bookings' => Booking::where('status', 'confirmed')
                ->whereHas('venue', function ($query) use ($user) {
                    $query->where('owner_id', $user->id);
                })->count(),
        ];

        return response()->json([
            'success' => true,
            'data' => [
                'user' => [
                    'id' => $user->id,
                    'name' => $user->name,
                    'email' => $user->email,
                    'role' => $user->role,
                ],
                'stats' => $stats,
            ]
        ]);
    }

    /**
     * Get owner's venues
     * GET /api/owner/venues
     */
    public function venues(Request $request)
    {
        $user = $request->user();
        $venues = Venue::where('owner_id', $user->id)->paginate(15);

        return response()->json([
            'success' => true,
            'data' => $venues
        ]);
    }

    /**
     * Get bookings for owner's venues
     * GET /api/owner/bookings
     */
    public function bookings(Request $request)
    {
        $user = $request->user();
        $bookings = Booking::whereHas('venue', function ($query) use ($user) {
            $query->where('owner_id', $user->id);
        })->with(['user', 'venue'])->paginate(15);

        return response()->json([
            'success' => true,
            'data' => $bookings
        ]);
    }
}
