<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use App\Models\Payment;
use Illuminate\Http\Request;
use Inertia\Inertia;

class BookingController extends Controller
{
    /**
     * List user's rentals
     */
    public function index()
    {
        $bookings = auth()->user()
            ->bookings()
            ->with('movie')
            ->paginate(10);

        return Inertia::render('Rentals/Index', ['bookings' => $bookings]);
    }

    /**
     * Create new booking
     */
    public function create(Request $request)
    {
        $movie = $request->query('movie');
        return Inertia::render('Rentals/Create', ['movieId' => $movie]);
    }

    /**
     * Store booking
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'movie_id' => 'required|exists:movies,id',
            'rental_date' => 'required|date',
            'return_date' => 'required|date|after:rental_date',
        ]);

        $booking = auth()->user()->bookings()->create($validated);

        return redirect()->route('payments.create', ['booking' => $booking->id]);
    }

    /**
     * Show booking details
     */
    public function show(Booking $booking)
    {
        return Inertia::render('Rentals/Show', ['booking' => $booking->load('movie')]);
    }

    /**
     * Cancel booking
     */
    public function cancel(Booking $booking)
    {
        $this->authorize('cancel', $booking);
        $booking->update(['status' => 'cancelled']);
        return back()->with('success', 'Booking cancelled!');
    }
}