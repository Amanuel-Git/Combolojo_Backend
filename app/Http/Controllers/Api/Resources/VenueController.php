<?php

namespace App\Http\Controllers\Api\Resources;

use App\Http\Controllers\Controller;
use App\Models\Venue;
use App\Http\Requests\StoreVenueRequest;
use App\Http\Requests\UpdateVenueRequest;
use Illuminate\Http\Request;

class VenueController extends Controller
{
    /**
     * Get all venues (public)
     * GET /api/venues
     */
    public function index(Request $request)
    {
        $venues = Venue::where('is_active', true)->paginate(15);

        return response()->json([
            'success' => true,
            'data' => $venues
        ]);
    }

    /**
     * Get venue by ID (public)
     * GET /api/venues/:id
     */
    public function show($id)
    {
        $venue = Venue::findOrFail($id);
        
        $this->authorize('view', $venue);

        return response()->json([
            'success' => true,
            'data' => $venue->load('owner', 'bookings')
        ]);
    }

    /**
     * Create a new venue (owner/admin only)
     * POST /api/venues
     */
    public function store(StoreVenueRequest $request)
    {
        $this->authorize('create', Venue::class);

        $venue = Venue::create([
            ...$request->validated(),
            'owner_id' => $request->user()->id,
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Venue created successfully',
            'data' => $venue
        ], 201);
    }

    /**
     * Update a venue (owner/admin only)
     * PUT /api/venues/:id
     */
    public function update(UpdateVenueRequest $request, $id)
    {
        $venue = Venue::findOrFail($id);
        
        $this->authorize('update', $venue);

        $venue->update($request->validated());

        return response()->json([
            'success' => true,
            'message' => 'Venue updated successfully',
            'data' => $venue
        ]);
    }

    /**
     * Delete a venue (owner/admin only)
     * DELETE /api/venues/:id
     */
    public function destroy($id)
    {
        $venue = Venue::findOrFail($id);
        
        $this->authorize('delete', $venue);

        $venue->delete();

        return response()->json([
            'success' => true,
            'message' => 'Venue deleted successfully'
        ]);
    }

    /**
     * Get owner's venues
     * GET /api/my-venues
     */
    public function myVenues(Request $request)
    {
        $user = $request->user();
        $venues = Venue::where('owner_id', $user->id)->paginate(15);

        return response()->json([
            'success' => true,
            'data' => $venues
        ]);
    }
}
