<?php

namespace App\Http\Controllers;

use App\Models\AnimeMovie;
use App\Models\Studio;
use App\Models\Category;
use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Gate;


class AnimeMoviesController extends Controller
{




    public function index(Request $request)
    {

        $studios = Studio::all();


        $animeMovies = AnimeMovie::where('active', 1); // Get only active anime movies


        if ($request->has('query') && $request->input('query') != '') {
            $animeMovies->where('name', 'LIKE', '%' . $request->input('query') . '%');
        }


        if ($request->has('studio') && $request->input('studio') != '') {
            $animeMovies->where('studio_id', $request->input('studio'));
        }


        $animeMovies = $animeMovies->paginate(10);

        // Pass anime movies and studios to the view
        return view('anime_movies.index', compact('animeMovies', 'studios'));
    }


    public function search(Request $request)
    {
        $query = $request->input('query'); // Search query
        $studio = $request->input('studio'); // Selected studio


        $animeMovies = AnimeMovie::query();


        if ($query) {
            $animeMovies->where('name', 'LIKE', "%{$query}%")
                ->orWhere('year', 'like', "%{$query}%");
        }


        if ($studio) {
            $animeMovies->where('studio_id', $studio);
        }


        $animeMovies = $animeMovies->paginate(10);


        $studios = Studio::all();


        return view('anime_movies.index', compact('animeMovies', 'studios', 'query', 'studio'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        if (auth()->check()) {
            $studio = Studio::all();
            $categories = Category::all();

            return view('anime_movies.create', compact('studio', 'categories'));
        } else {
            return view('auth.login');
        }

    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {

        if (!auth()->check()) {
            return redirect()->route('login')->with('error', 'You must be logged in to store anime movies!');
        }
        //
        $request->validate([
            'name' => 'required',
            'year' => 'required',
            'active' => 'required',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
            'studio_id' => 'required|exists:studios,id',
            'categories' => 'nullable|array',
            'categories.*' => 'exists:categories,id',

        ]);

        $animeMovie = new AnimeMovie();
        $animeMovie->name = $request->input('name');
        $animeMovie->year = $request->input('year');

        if ($request->file('image')) {
            $request['image'] = $request->file('image')->store('images', 'public'); // Save in 'storage/images'
            $animeMovie->image = $request['image'];

        }

        if ($request->has('active')) {
            $animeMovie->active = 1;
        } else {
            $animeMovie->active = 0;
        }

        $animeMovie->studio_id = $request->input('studio_id');
        $animeMovie->user_id = auth()->id();

        $animeMovie->save();


        if ($request->has('categories')) {
            $animeMovie->categories()->sync($request->input('categories'));
        }

        return redirect()->route('anime_movies.index')->with('success', 'Anime movie created successfully!');
    }

    /**
     * Display the specified resource.
     */
    public function show(AnimeMovie $animeMovie)
    {
        return view('anime_movies.details', compact('animeMovie'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //



        if (auth()->check()) {
            $animeMovie = AnimeMovie::findOrFail($id);


            if (auth()->id() === $animeMovie->user_id) {
                $studio = Studio::all();
                $categories = Category::all();


                return view('anime_movies.edit', compact('animeMovie', 'studio', 'categories'));
            } else {

                return redirect()->route('anime_movies.index')->with('error', 'You do not have permission to edit this anime movie.');
            }
        } else {

            return redirect()->route('login')->with('error', 'You must be logged in to edit this anime movie.');
        }
    }

    /**
     * Update the specified resource in storage.
     */

    public function update(Request $request, AnimeMovie $animeMovie)
    {
        // Validatie van de data
        $request->validate([
            'name' => 'required',
            'year' => 'required',
            'active' => 'required',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
            'studio_id' => 'required|exists:studios,id',
            'categories' => 'nullable|array',
            'categories.*' => 'exists:categories,id',

        ]);


        $animeMovie->name = $request->input('name');
        $animeMovie->year = $request->input('year');
        $animeMovie->active = $request->input('active') ? 1 : 0;
        $animeMovie->studio_id = $request->input('studio_id');


        if ($request->file('image')) {

            if ($animeMovie->image) {
                Storage::delete(str_replace('/storage/', 'public/', $animeMovie->image));
            }


            $imagePath = $request->file('image')->store('images', 'public');
            $animeMovie->image = $imagePath;
        }


        $animeMovie->save();


        if ($request->has('categories')) {
            $animeMovie->categories()->sync($request->input('categories'));
        } else {
            $animeMovie->categories()->sync([]);
        }


        return redirect()->route('anime_movies.index')->with('success', 'Anime movie updated successfully!');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        // check login
        if (!auth()->check()) {
            return redirect()->route('login')->with('error', 'You must be logged in to delete an anime movie.');
        }

        // zoek anime movie of fail
        $animeMovie = AnimeMovie::findOrFail($id);

//         Check of de gebruiker hoort bij de anime film
        if (auth()->user()->id !== $animeMovie->user_id && auth()->user()->role !== 1) {
            return redirect()->route('anime_movies.index')->with('error', 'You do not have permission to delete this anime movie.');
        }

        // verwijder anime movie
        $animeMovie->delete();

        // Redirect na verwijderen
        return redirect()->route('anime_movies.index')->with('success', 'Anime movie deleted successfully!');
    }

    public function toggleActive(Request $request, AnimeMovie $animeMovie)
    {
        // Validate van incoming request
        $request->validate([
            'active' => 'required|boolean',
        ]);

        // Update active status
        $animeMovie->active = $request->input('active'); // Set active status based on the request
        $animeMovie->save(); // Save the updated anime movie

        // Redirect success bericht
        return redirect()->route('admin.index')->with('success', 'Anime movie active status updated successfully!');
    }

}

