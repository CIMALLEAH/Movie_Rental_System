<?php

namespace App\Http\Controllers;

use App\Models\Movie;
use Illuminate\Http\Request;
use Inertia\Inertia;

class MovieController extends Controller
{
    /**
     * List all movies (Public - for browsing)
     */
    public function browse()
    {
        $movies = Movie::paginate(12);
        return Inertia::render('Movies/Browse', ['movies' => $movies]);
    }

    /**
     * Show movie details
     */
    public function show(Movie $movie)
    {
        return Inertia::render('Movies/Show', ['movie' => $movie]);
    }
}
