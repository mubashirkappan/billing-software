<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;

class AdminController extends Controller
{
    public function dashboardStats()
    {
        return response()->json([
            'total_users' => \App\Models\User::count(),
            'pending_auditoriums' => \App\Models\Auditorium::where('is_approved', false)->count(),
            'active_bookings' => \App\Models\Booking::where('start_time', '>', now())->count(),
            'total_revenue' => \App\Models\Booking::join('auditoriums', 'bookings.auditorium_id', '=', 'auditoriums.id')
                ->sum('auditoriums.price_per_hour'), // Simple calculation
        ]);
    }
}
