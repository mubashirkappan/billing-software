<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Auditorium;
use App\Models\Booking;
use Illuminate\Http\Request;

class BookingController extends Controller
{
    public function store(Request $request)
    {
        $request->validate([
            'auditorium_id' => 'required|exists:auditoriums,id',
            'start_time' => 'required|date|after:now',
            'end_time' => 'required|date|after:start_time',
        ]);

        // 1. Fetch the auditorium to check status and approval
        $auditorium = Auditorium::findOrFail($request->auditorium_id);

        // 2. Check if the auditorium is active and approved
        if ($auditorium->status !== 'active' || ! $auditorium->is_approved) {
            return response()->json([
                'success' => false,
                'message' => 'This auditorium is currently not available for bookings (Inactive or Pending Approval).',
            ], 422);
        }

        // 3. Proceed with existing Overlap Logic
        $exists = Booking::where('auditorium_id', $request->auditorium_id)
            ->where(function ($query) use ($request) {
                $query->where(function ($q) use ($request) {
                    $q->where('start_time', '>=', $request->start_time)
                        ->where('start_time', '<', $request->end_time);
                })->orWhere(function ($q) use ($request) {
                    $q->where('end_time', '>', $request->start_time)
                        ->where('end_time', '<=', $request->end_time);
                });
            })->exists();

        if ($exists) {
            return response()->json(['message' => 'Slot already booked!'], 422);
        }

        // 4. Create the booking
        $booking = Booking::create([
            'user_id' => auth()->id(),
            'auditorium_id' => $request->auditorium_id,
            'start_time' => $request->start_time,
            'end_time' => $request->end_time,
            'total_price' => 12 * $auditorium->price_per_hour,
            'status' => 'confirmed',
        ]);

        return response()->json($booking, 201);
    }

    public function index()
    {
        return response()->json(Booking::with(['user', 'auditorium'])->latest()->get());
    }

    public function userBookings()
    {
        return response()->json(Booking::where('user_id', auth()->user()->id)->with(['user', 'auditorium'])->latest()->get());
    }
}
