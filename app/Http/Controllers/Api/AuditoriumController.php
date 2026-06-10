<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Auditorium;
use App\Models\AuditoriumImage;
use App\Models\Booking;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class AuditoriumController extends Controller
{
    // List all auditoriums (GET /api/auditoriums)
    public function index(Request $request)
    {
        $query = Auditorium::where('is_approved', true)->where('status', 'active')->with('images');

        // Filter by dining capacity
        if ($request->has('min_dining')) {
            $query->where('dining_capacity', '>=', $request->min_dining);
        }

        // Filter for halls with restaurants only
        if ($request->has('has_restaurant')) {
            $query->where('has_restaurant', true);
        }

        return response()->json($query->get());
    }

    public function pending()
    {
        // You should protect this with an Admin middleware later
        $pending = Auditorium::where('is_approved', false)->get();

        return response()->json($pending, 200);
    }

    public function checkAvailability(Request $request, $id)
    {
        $request->validate([
            'date' => 'required|date|after_or_equal:today',
        ]);

        $date = $request->date;

        // Fetch bookings for that specific date
        $bookings = Booking::where('auditorium_id', $id)
            ->whereDate('start_time', $date)
            ->get(['start_time', 'end_time']);

        return response()->json([
            'auditorium_id' => $id,
            'date' => $date,
            'booked_slots' => $bookings,
            'message' => $bookings->isEmpty() ? 'Fully available' : 'Some slots are taken',
        ]);
    }

    public function availableAuditoriums(Request $request)
    {
        $request->validate([
            'date' => 'required|date|after_or_equal:today',
        ]);

        $date = $request->date;

        // 1. Find IDs of auditoriums that HAVE a booking on this date
        $bookedAuditoriumIds = Booking::whereDate('start_time', $date)
            ->where('status', 'confirmed')
            ->pluck('auditorium_id');

        // 2. Fetch auditoriums NOT in that list, and ensure they are active/approved
        $available = Auditorium::whereNotIn('id', $bookedAuditoriumIds)
            ->where('is_approved', true)
            ->where('status', 'active')
            ->get();

        return response()->json([
            'date' => $date,
            'count' => $available->count(),
            'auditoriums' => $available,
        ]);
    }

    public function adminIndex()
    {
        // Admin sees everything: approved, unapproved, active, and inactive
        return response()->json(Auditorium::withTrashed()->latest()->get());
    }

    public function toggleStatus(Request $request, $id)
    {
        $auditorium = Auditorium::findOrFail($id);

        // Dynamically update based on what the admin clicked in the UI
        if ($request->has('is_approved')) {
            $auditorium->is_approved = $request->is_approved;
        }

        if ($request->has('status')) {
            $auditorium->status = $request->status; // e.g., 'active' or 'maintenance'
        }

        $auditorium->save();

        return response()->json(['message' => 'Updated successfully', 'data' => $auditorium]);
    }

    public function approve($id)
    {
        $auditorium = Auditorium::findOrFail($id);
        $auditorium->update(['is_approved' => true]);

        return response()->json(['message' => 'Auditorium approved successfully!']);
    }

    public function getBookings($id)
    {
        // Find the auditorium or fail
        $auditorium = Auditorium::with(['bookings' => function ($query) {
            $query->orderBy('start_time', 'asc');
        }])->findOrFail($id);

        return response()->json([
            'auditorium' => $auditorium->name,
            'bookings' => $auditorium->bookings,
        ], 200);
    }

    // Create a new auditorium (POST /api/auditoriums)
    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'name' => 'required|string|max:255',
            'location' => 'required|string',
            'capacity' => 'required|integer',
            'dining_capacity' => 'required|integer',
            'price_per_hour' => 'required|numeric',
            'image' => 'required|image|mimes:jpeg,png,jpg|max:2048',
            'g_map_link' => 'required',
        ]);
        if ($request->hasFile('image')) {
            // 2. Save the file to 'storage/app/public/venues'
            // This will automatically give the file a unique name
            $path = $request->file('image')->store('venues', 'public');
        }
        if ($validator->fails()) {
            return response()->json($validator->errors(), 400);
        }

        $auditorium = Auditorium::create($request->all());
        AuditoriumImage::create(['auditorium_id' => $auditorium->id, 'image' => $path]);

        return response()->json($auditorium, 201);
    }

    // Show single auditorium (GET /api/auditoriums/{id})
    public function show(Auditorium $auditorium)
    {
        return response()->json($auditorium->load(['bookings', 'images']), 200);
    }

    // Update (PUT /api/auditoriums/{id})
    public function update(Request $request, Auditorium $auditorium)
    {
        $auditorium->update($request->all());

        return response()->json($auditorium, 200);
    }

    // Delete (DELETE /api/auditoriums/{id})
    public function destroy(Auditorium $auditorium)
    {
        $auditorium->delete();

        return response()->json(['message' => 'Auditorium deleted'], 204);
    }
}
