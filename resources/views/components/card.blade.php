<div class="card movie-card h-100 border-0 shadow-lg bg-dark text-white" style="width: 18rem">
    <img src="{{ $movie['img'] }}" class="card-img-top cardImg" alt="{{ $title }}">
    <div class="card-body d-flex flex-column">
        <h5 class="card-title">{{ $title }}</h5>
        <p class="card-text">Director: {{ $movie['director'] }}</p>
        <p class="card-text">Genres: {{ $movie['genres'] }}</p>
        <a href="{{ route('movies-detail', ['id' => $movie['id']]) }}" class="btn btn-dark mt-auto">Scopri di più</a>
    </div>
</div>
