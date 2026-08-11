<?php

namespace App\Http\Controllers\Api\Dashboard;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Venue;
use App\Models\Booking;
use App\Models\Event;
use Illuminate\Http\Request;

class AdminDashboardController extends Controller
{
    /**
     * Get admin dashboard statistics
     * GET /api/admin/dashboard
     */
    public function index(Request $request)
    {
        $user = $request->user();

        $stats = [
            'total_users' => User::count(),
            'total_venues' => Venue::count(),
            'total_bookings' => Booking::count(),
            'total_events' => Event::count(),
            'active_venues' => Venue::where('is_active', true)->count(),
            'pending_bookings' => Booking::where('status', 'pending')->count(),
            'confirmed_bookings' => Booking::where('status', 'confirmed')->count(),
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
     * Get all users
     * GET /api/admin/users
     */
    public function users(Request $request)
    {
        $users = User::paginate(15);

        return response()->json([
            'success' => true,
            'data' => $users
        ]);
    }

    /**
     * Get user by ID
     * GET /api/admin/users/:id
     */
    public function userDetail($id)
    {
        $user = User::findOrFail($id);

        return response()->json([
            'success' => true,
            'data' => $user
        ]);
    }

    /**
     * Update user role
     * PUT /api/admin/users/:id/role
     */
    public function updateUserRole(Request $request, $id)
    {
        $request->validate([
            'role' => 'required|in:user,owner,admin'
        ]);

        $user = User::findOrFail($id);
        $user->role = $request->role;
        $user->save();

        return response()->json([
            'success' => true,
            'message' => 'User role updated successfully',
            'data' => $user
        ]);
    }

    /**
     * Get all venues
     * GET /api/admin/venues
     */
    public function venues(Request $request)
    {
        $venues = Venue::with('owner')->paginate(15);

        return response()->json([
            'success' => true,
            'data' => $venues
        ]);
    }

    /**
     * Get all bookings
     * GET /api/admin/bookings
     */
    public function bookings(Request $request)
    {
        $bookings = Booking::with(['user', 'venue'])->paginate(15);

        return response()->json([
            'success' => true,
            'data' => $bookings
        ]);
    }
}
