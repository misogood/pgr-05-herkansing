<?php

namespace App\Http\Controllers;

use App\Models\AnimeMovie;
use App\Models\User;
use Illuminate\Http\Request;

class AdminController extends Controller
{
    //
    public function index(AnimeMovie $animeMovies)
    {

        if (!auth()->check()) {
            return redirect()->route('login')->with('error', 'You must be logged in to view this page.');
        }

        if (auth()->user()->role != 1) {
            return redirect('/');

        }

        $animeMovies = AnimeMovie::query();
        $animeMovies = $animeMovies->get();

        return view('admin.index', compact('animeMovies'));
    }
}
