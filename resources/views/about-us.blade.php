<x-layout>

    <header>
        <div class="container-fluid header">
            <div class="row h-100 justify-content-around align-items-center">
                <div class="col-6">
                    <h2 class="text-white text-color text-center">Chi siamo</h2>
                    <p class="text-white text-color">Lorem ipsum dolor sit amet consectetur adipisicing elit. Quaerat
                        dolore molestiae nobis quisquam ratione similique, facilis, laboriosam adipisci voluptates
                        debitis laudantium autem iusto cumque, nisi corrupti ducimus neque quos nam.</p>
                </div>
                <div class="col-6">
                    <img src="/media/team.jpg" alt="" class="shadow rounded">
                </div>

            </div>
        </div>
    </header>

    <section>
        <div class="container userHeight">
            <div class="row h-100 justify-content-around align-items-center">
                @foreach ($users as $user)
                    <div class="col-12 col-md-4 mb-4 d-flex justify-content-center">
                        <div class="card movie-card h-100 border-0 shadow-lg bg-dark text-white" style="width: 18rem;">
                            <div class="card-body d-flex flex-column">
                                <h5 class="card-title">{{ $user['name'] }} {{ $user['surname'] }}</h5>
                                <h6 class="card-subtitle mb-3 text-white-50">{{ $user['role'] }}</h6>
                                <a href="{{ route('about-us-detail', ['name' => $user['name']]) }}"
                                    class="btn btn-dark mt-auto">Leggi di più</a>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </section>
   
</x-layout>