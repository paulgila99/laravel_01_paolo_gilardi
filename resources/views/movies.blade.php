<x-layout>

    <header>
        <div class="container-fluid movies">
            <div class="row h-100 justify-content-center">
                <div class="row">
                    <h2 class="display-5 text-white text-center text-color text-bold">Tutti i film</h2>
                </div>
                @foreach ($movies as $movie)
                    <div class="col-12 col-md-4 mb-4 d-flex justify-content-center">
                        <x-card
                         :movie="$movie" 
                         title="{{ $movie['title'] }}"
                         />
                    </div>
                @endforeach
            </div>
        </div>
    </header>

</x-layout>