<?php

namespace App\Http\Controllers;

use App\Models\Movie;
use Illuminate\Http\Request;

class MovieController extends Controller
{
    public function index(Request $request)
    {
        $movies = Movie::query()
            ->when($request->q, fn ($query, $kw) => $query->where('title', 'like', '%' . $kw . '%'))
            ->when($request->status, fn ($query, $st) => $query->where('status', $st))
            ->orderByDesc('rating')
            ->get();

        return view('movies.index', compact('movies'));
    }

    public function show(Movie $movie)
    {
        $showtimes = $movie->showtimes()
            ->orderBy('show_date')
            ->orderBy('show_time')
            ->get();

        return view('movies.show', compact('movie', 'showtimes'));
    }
}