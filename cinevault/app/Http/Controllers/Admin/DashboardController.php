<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    /**
     * Show admin dashboard
     */
    public function index()
    {
        // Admin dashboard stats
        $stats = [
            'total_movies' => 45,
            'active_bookings' => 128,
            'total_earnings' => 12450,
            'pending_requests' => 8,
        ];

        return $stats;
    }
}
