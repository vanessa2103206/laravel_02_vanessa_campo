<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Movie;

class MovieController extends Controller
{
    public function create()
    {
        return view('movie.create');
    }

    public function store(Request $request)
    {
        $movie = Movie::create([
            'title' => $request->title,
            'director' => $request->director,
            'year' => $request->year,
            'plot' => $request->plot,
        ]);

        return redirect()->route('homepage')->with('successMessage', 'Hai correttamente inserito il tuo film!');
    }

    public function movieList()
    {
        $movies = Movie::all();
        return view('movie.list', compact('movies'));
    }
}
