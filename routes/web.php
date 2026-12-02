<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PublicController;
use App\Http\Controllers\MovieController;

Route::get('/', [PublicController::class, 'homepage'])->name('homepage');

Route::get('/chi-siamo', [PublicController::class, 'aboutUs'])->name('about-us');

Route::get('/chi-siamo/detail/{name}', [PublicController::class, 'aboutUsDetail'])->name('about-us-detail');

Route::get('/contatti', function () {
    return view('contacts');
})->name('contacts');

Route::get('/movies', [MovieController::class, 'movieList'])->name('movies');

Route::get('/movies/detail/{id}', [MovieController::class, 'movieDetail'])->name('movies-detail');