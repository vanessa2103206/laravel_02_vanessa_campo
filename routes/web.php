<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\MovieController;

Route::get('/', function () {
    return view('welcome');
})->name('homepage');

Route::get('/movie/create', [MovieController::class, 'create'])->name('movie.create');
Route::post('/movie/store', [MovieController::class, 'store'])->name('movie.store');
Route::get('/movies', [MovieController::class, 'movieList'])->name('movie.list');
