<?php

namespace App\Http\Controllers;

use App\Models\Movie;

class MovieController extends Controller
{
    public function show(Movie $movie)
    {
        // Check if movie is visible
        if ($movie->status !== 'show') {
            abort(404);
        }

        // Load all relationships
        $movie->load([
            'directors',
            'screenwriters',
            'actors',
            'composers',
            'tags',
            'screenshots'
        ]);

        return view('movies.show', compact('movie'));
    }

    public function index()
    {
        $movies = Movie::paginate(12);
        return view('movies.index', compact('movies'));
    }

}

