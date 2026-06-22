<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Genre;
use App\Models\Movie;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class MovieController extends Controller
{
    public function index()
    {
        $movies = Movie::with('genre')->orderBy('title')->paginate(15);

        return inertia('Admin/Movies/Index', [
            'movies' => $movies,
        ]);
    }

    public function create()
    {
        return inertia('Admin/Movies/Create', [
            'genres' => Genre::orderBy('name')->get(),
        ]);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'genre_id' => ['required', Rule::exists('genres', 'id')],
            'release_date' => 'nullable|date',
            'duration_minutes' => 'nullable|integer|min:1',
            'price' => 'required|numeric|min:0',
            'available_copies' => 'required|integer|min:0',
        ]);

        Movie::create($validated);

        return redirect()->route('admin.movies.index')
            ->with('success', 'Movie created successfully.');
    }

    public function edit(Movie $movie)
    {
        return inertia('Admin/Movies/Edit', [
            'movie' => $movie->load('genre'),
            'genres' => Genre::orderBy('name')->get(),
        ]);
    }

    public function update(Request $request, Movie $movie)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'genre_id' => ['required', Rule::exists('genres', 'id')],
            'release_date' => 'nullable|date',
            'duration_minutes' => 'nullable|integer|min:1',
            'price' => 'required|numeric|min:0',
            'available_copies' => 'required|integer|min:0',
        ]);

        $movie->update($validated);

        return redirect()->route('admin.movies.index')
            ->with('success', 'Movie updated successfully.');
    }

    public function destroy(Movie $movie)
    {
        $movie->delete();

        return redirect()->route('admin.movies.index')
            ->with('success', 'Movie deleted successfully.');
    }
}