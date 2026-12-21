<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use App\Models\Payment;

class DashboardController extends Controller
{
    public function index()
    {
        Booking::expireOverdue();

        return view('admin.dashboard', [
            'pendingPayments' => Payment::with('booking.user')->where('status', 'menunggu_verifikasi')->latest()->get(),
            'totalBookings' => Booking::count(),
            'activeBookings' => Booking::active()->count(),
            'revenue' => (int) Payment::where('status', 'terverifikasi')->sum('amount'),
            'upcoming' => Booking::with(['package', 'user', 'photographer', 'videographer'])
                ->active()
                ->whereDate('event_date', '>=', today())
                ->orderBy('event_date')
                ->take(6)
                ->get(),
        ]);
    }
}
