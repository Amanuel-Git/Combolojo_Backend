<?php

namespace App\Http\Controllers\Api\Resources;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use App\Models\Venue;
use App\Http\Requests\StoreBookingRequest;
use App\Http\Requests\UpdateBookingRequest;
use Illuminate\Http\Request;

class BookingController extends Controller
{
    /**
     * Get all bookings for user
     * GET /api/bookings
     */
    public function index(Request $request)
    {
        $user = $request->user();
        $bookings = Booking::where('user_id', $user->id)->with('venue')->paginate(15);

        return response()->json([
            'success' => true,
            'data' => $bookings
        ]);
    }

    /**
     * Get booking by ID
     * GET /api/bookings/:id
     */
    public function show($id)
    {
        $booking = Booking::findOrFail($id);
        
        $this->authorize('view', $booking);

        return response()->json([
            'success' => true,
            'data' => $booking->load('user', 'venue')
        ]);
    }

    /**
     * Create a new booking
     * POST /api/bookings
     */
    public function store(StoreBookingRequest $request)
    {
        $this->authorize('create', Booking::class);

        $venue = Venue::findOrFail($request->venue_id);

        // Check venue availability
        if (!$venue->isAvailable($request->start_time, $request->end_time)) {
            return response()->json([
                'success' => false,
                'message' => 'Venue is not available for the selected time period'
            ], 409);
        }

        $totalPrice = $this->calculatePrice($venue, $request->start_time, $request->end_time);

        $booking = Booking::create([
            ...$request->validated(),
            'user_id' => $request->user()->id,
            'total_price' => $totalPrice,
            'status' => 'pending',
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Booking created successfully',
            'data' => $booking
        ], 201);
    }

    /**
     * Update a booking
     * PUT /api/bookings/:id
     */
    public function update(UpdateBookingRequest $request, $id)
    {
        $booking = Booking::findOrFail($id);
        
        $this->authorize('update', $booking);

        $booking->update($request->validated());

        return response()->json([
            'success' => true,
            'message' => 'Booking updated successfully',
            'data' => $booking
        ]);
    }

    /**
     * Cancel a booking
     * POST /api/bookings/:id/cancel
     */
    public function cancel(Request $request, $id)
    {
        $booking = Booking::findOrFail($id);
        
        $this->authorize('cancel', $booking);

        if ($booking->status === 'completed') {
            return response()->json([
                'success' => false,
                'message' => 'Cannot cancel a completed booking'
            ], 400);
        }

        $booking->status = 'cancelled';
        $booking->save();

        return response()->json([
            'success' => true,
            'message' => 'Booking cancelled successfully',
            'data' => $booking
        ]);
    }

    /**
     * Confirm a booking (venue owner/admin only)
     * POST /api/bookings/:id/confirm
     */
    public function confirm(Request $request, $id)
    {
        $booking = Booking::findOrFail($id);
        
        $this->authorize('confirm', $booking);

        $booking->status = 'confirmed';
        $booking->save();

        return response()->json([
            'success' => true,
            'message' => 'Booking confirmed successfully',
            'data' => $booking
        ]);
    }

    /**
     * Delete a booking (admin only)
     * DELETE /api/bookings/:id
     */
    public function destroy($id)
    {
        $booking = Booking::findOrFail($id);
        
        $this->authorize('delete', $booking);

        $booking->delete();

        return response()->json([
            'success' => true,
            'message' => 'Booking deleted successfully'
        ]);
    }

    /**
     * Calculate price for booking
     */
    private function calculatePrice(Venue $venue, $startTime, $endTime): float
    {
        $hours = \Carbon\Carbon::parse($startTime)->diffInHours(\Carbon\Carbon::parse($endTime));
        return $hours * $venue->price_per_hour;
    }
}
