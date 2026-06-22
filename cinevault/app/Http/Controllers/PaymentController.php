<?php

namespace App\Http\Controllers;

use App\Models\Payment;
use Illuminate\Http\Request;
use Inertia\Inertia;

class PaymentController extends Controller
{
    /**
     * Show payment history for user
     */
    public function index()
    {
        $payments = auth()->user()
            ->payments()
            ->with('booking')
            ->paginate(15);

        return Inertia::render('Payments/Index', ['payments' => $payments]);
    }

    /**
     * Create payment for booking
     */
    public function create(Request $request)
    {
        $booking = $request->query('booking');
        return Inertia::render('Payments/Create', ['bookingId' => $booking]);
    }

    /**
     * Process payment
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'booking_id' => 'required|exists:bookings,id',
            'amount' => 'required|numeric|min:0.01',
            'payment_method' => 'required|in:credit_card,debit_card,digital_wallet',
        ]);

        $payment = Payment::create([
            ...$validated,
            'user_id' => auth()->id(),
            'status' => 'completed',
        ]);

        return redirect()->route('payments.show', $payment)->with('success', 'Payment processed!');
    }

    /**
     * Show payment receipt
     */
    public function show(Payment $payment)
    {
        return Inertia::render('Payments/Receipt', ['payment' => $payment->load('booking')]);
    }
}