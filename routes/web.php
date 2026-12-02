<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
})->name('homepage');

Route::get('/chi-siamo', function () {
    $users = [
        ['name' => 'Paolo', 'surname' => 'Gilardi', 'role' => 'Developer'],
        ['name' => 'Mario', 'surname' => 'Rossi', 'role' => 'Designer'],
        ['name' => 'Luca', 'surname' => 'Verdi', 'role' => 'Manager']
    ];
    return view('about-us', ['users' => $users]);
})->name('about-us');

Route::get('/chi-siamo/detail/{name}', function ($name) {
    $users = [
        ['name' => 'Paolo', 'surname' => 'Gilardi', 'role' => 'Developer'],
        ['name' => 'Mario', 'surname' => 'Rossi', 'role' => 'Designer'],
        ['name' => 'Luca', 'surname' => 'Verdi', 'role' => 'Manager']
    ];
    foreach ($users as $user) {
        if ($name === $user['name']) {
            return view('about-us-detail', ['user' => $user]);
        }
    }
})->name('about-us-detail');

Route::get('/contatti', function () {
    return view('contacts');
})->name('contacts');

Route::get('/movies', function () {
    $movies = [
        ['id' => 1, 'title' => 'Inception', 'director' => 'Christopher Nolan', 'img' => '/media/poster/inception.webp', 'genres' => 'action'],
        ['id' => 2, 'title' => 'The Dark Knight', 'director' => 'Christopher Nolan', 'img' => '/media/poster/the-dark-knight-trilogy-batman-i198201.jpg', 'genres' => 'action'],
        ['id' => 3, 'title' => 'Interstellar', 'director' => 'Christopher Nolan', 'img' => '/media/poster/interstellar.jpg', 'genres' => 'sci-fi'],
        ['id' => 4, 'title' => 'The Matrix', 'director' => 'Lana Wachowski, Lilly Wachowski', 'img' => '/media/poster/matrix.webp', 'genres' => 'action'],
        ['id' => 5, 'title' => 'Pulp Fiction', 'director' => 'Quentin Tarantino', 'img' => '/media/poster/pulp-fiction.webp', 'genres' => 'crime'],
    ];

    return view('movies', ['movies' => $movies]);
})->name('movies');

Route::get('/movies/detail/{id}', function ($id) {
     $movies = [
        ['id' => 1, 'title' => 'Inception', 'director' => 'Christopher Nolan', 'img' => '/media/poster/inception.webp', 'genres' => 'action'],
        ['id' => 2, 'title' => 'The Dark Knight', 'director' => 'Christopher Nolan', 'img' => '/media/poster/the-dark-knight-trilogy-batman-i198201.jpg', 'genres' => 'action'],
        ['id' => 3, 'title' => 'Interstellar', 'director' => 'Christopher Nolan', 'img' => '/media/poster/interstellar.jpg', 'genres' => 'sci-fi'],
        ['id' => 4, 'title' => 'The Matrix', 'director' => 'Lana Wachowski, Lilly Wachowski', 'img' => '/media/poster/matrix.webp', 'genres' => 'action'],
        ['id' => 5, 'title' => 'Pulp Fiction', 'director' => 'Quentin Tarantino', 'img' => '/media/poster/pulp-fiction.webp', 'genres' => 'crime'],
    ];
    foreach ($movies as $movie) {
        if ($id == $movie['id']) {
            return view('movies-detail', ['movie' => $movie]);
        }
    }
})->name('movies-detail');