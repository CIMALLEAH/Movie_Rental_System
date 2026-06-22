<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use Illuminate\Http\Request;
use Inertia\Inertia;

class BookingController extends Controller
{
    /**
     * List all bookings (Admin/Staff)
     */
    public function index()
    {
        $bookings = Booking::with('user', 'movie')
            ->paginate(20);

        return Inertia::render('Admin/Bookings/Index', ['bookings' => $bookings]);
    }

    /**
     * Show booking details
     */
    public function show(Booking $booking)
    {
        $booking->load('user', 'movie');
        return Inertia::render('Admin/Bookings/Show', ['booking' => $booking]);
    }

    /**
     * Approve booking request
     */
    public function approve(Booking $booking)
    {
        $booking->update(['status' => 'approved']);

        return back()->with('success', 'Booking approved!');
    }

    /**
     * Reject booking request (Admin only)
     */
    public function reject(Booking $booking)
    {
        $booking->update(['status' => 'rejected']);

        return back()->with('success', 'Booking rejected!');
    }

    /**
     * Cancel booking
     */
    public function cancel(Booking $booking)
    {
        $booking->update(['status' => 'cancelled']);

        return back()->with('success', 'Booking cancelled!');
    }
}
