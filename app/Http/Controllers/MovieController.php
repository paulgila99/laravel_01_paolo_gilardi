<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class MovieController extends Controller
{
    public  $movies = [
        ['id' => 1, 'title' => 'Inception', 'director' => 'Christopher Nolan', 'img' => '/media/poster/inception.webp', 'genres' => 'action'],
        ['id' => 2, 'title' => 'The Dark Knight', 'director' => 'Christopher Nolan', 'img' => '/media/poster/the-dark-knight-trilogy-batman-i198201.jpg', 'genres' => 'action'],
        ['id' => 3, 'title' => 'Interstellar', 'director' => 'Christopher Nolan', 'img' => '/media/poster/interstellar.jpg', 'genres' => 'sci-fi'],
        ['id' => 4, 'title' => 'The Matrix', 'director' => 'Lana Wachowski, Lilly Wachowski', 'img' => '/media/poster/matrix.webp', 'genres' => 'action'],
        ['id' => 5, 'title' => 'Pulp Fiction', 'director' => 'Quentin Tarantino', 'img' => '/media/poster/pulp-fiction.webp', 'genres' => 'crime'],
    ];
    public function movieList()
    {
        return view('movies', ['movies' => $this->movies]);
    }
    public function movieDetail($id)
    {
        foreach ($this->movies as $movie) {
            if ($id == $movie['id']) {
                return view('movies-detail', ['movie' => $movie]);
            }
        }
    }
}
