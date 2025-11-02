<?php

use App\Http\Controllers\AdminController;
use App\Http\Controllers\AnimeMoviesController;
use App\http\Controllers\HomeController;
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

Route::resource('/', HomeController::class);

Route::resource('anime_movies', AnimeMoviesController::class);

Route::resource('admin', AdminController::class);


Route::get('/search', [AnimeMoviesController::class, 'search'])->name('search');

Route::post('anime_movies/{animeMovie}/toggleActive', [AnimeMoviesController::class, 'toggleActive'])->name('anime_movies.toggleActive');


Route::get('/contact', function () {
    return view('contact');
});


Route::get('/about', function () {

    //     return ['foo' => 'bar'];
    return view('about');
});


Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');


Route::middleware('auth')->group(function () {
    Route::get('/register', function () {
        return view('auth.register');
    });
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__ . '/auth.php';
