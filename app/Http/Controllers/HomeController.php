<?php

namespace App\Http\Controllers;

use App\Models\Movie;

class HomeController extends Controller
{
    public function index()
    {
        $movies = Movie::with(['tags'])
                       ->visible()
                       ->orderBy('created_at', 'desc')
                       ->paginate(12);

        return view('movies.index', compact('movies'));
    }
}
