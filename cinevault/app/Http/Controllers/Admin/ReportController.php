<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Inertia\Inertia;

class ReportController extends Controller
{
    /**
     * Show reports dashboard (Admin only)
     */
    public function index()
    {
        $earningsData = $this->getEarningsData();
        $topMovies = $this->getTopMovies();
        $userStats = $this->getUserStats();

        return Inertia::render('Admin/Reports/Index', [
            'earnings' => $earningsData,
            'topMovies' => $topMovies,
            'userStats' => $userStats,
        ]);
    }

    /**
     * Generate Excel report with watermark
     */
    public function exportExcel()
    {
        // This will use Laravel Excel (Maatwebsite)
        // Placeholder for now
        return response()->json(['message' => 'Excel export feature coming soon']);
    }

    /**
     * Get earnings data filtered by date range
     */
    private function getEarningsData($startDate = null, $endDate = null)
    {
        // Placeholder: will calculate actual earnings from Payment model
        return [
            'total' => 12450,
            'monthly' => 12450,
            'daily' => 420,
        ];
    }

    /**
     * Get top rented movies
     */
    private function getTopMovies()
    {
        // Placeholder: will query top movies
        return [
            ['title' => 'Avatar: The Way of Water', 'rentals' => 45],
            ['title' => 'Oppenheimer', 'rentals' => 38],
            ['title' => 'Inception', 'rentals' => 32],
        ];
    }

    /**
     * Get user statistics
     */
    private function getUserStats()
    {
        return [
            'total_users' => 156,
            'active_users' => 89,
            'new_this_month' => 12,
        ];
    }
}
