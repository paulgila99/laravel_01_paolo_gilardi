<x-layout>

    <header>
        <div class="container-fluid movies">
            <div class="row h-100 justify-content-center">
                <div class="row">
                    <h2 class="display-5 text-white text-center text-color text-bold">{{ $movie['title'] }}</h2>
                </div>
                <div class="col-12 col-md-6 text-white text-color d-flex flex-column justify-content-center align-items-center">
                    <h3 class="text-white text-color">Titolo: {{ $movie['title'] }}</h3>
                    <h4 class="text-white text-color">Regista: {{ $movie['director'] }}</h4>
                    <h4 class="text-white text-color">Genere: {{ $movie['genres'] }}</h4>
                </div>
               <div class="col-12 col-md-6 d-flex justify-content-center align-items-center">
                    <img src="{{ $movie['img'] }}" class="img-fluid w-50" alt="{{ $movie['title'] }}">
                </div>
            </div>
        </div>
    </header>

</x-layout>
