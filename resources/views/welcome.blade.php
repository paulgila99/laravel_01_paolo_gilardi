<x-layout>


    <header>
        <div class="container-fluid header">
            @if (session()->has('emailSent'))
                <div class="alert alert-success text-center position-absolute top-0 start-0 w-100 m-0 rounded-0"
                    role="alert">
                    {{ session('emailSent') }}
                </div>
           @elseif (session()->has('emailError'))
                <div class="alert alert-danger text-center position-absolute top-0 start-0 w-100 m-0 rounded-0"
                    role="alert">
                    {{ session('emailError') }}
                </div>
            @endif

            <div class="row w-100">
                <div class="col-12 d-flex justify-content-center align-items-center">
                    <h1 class="text-light display-1 fw-bold text-color">MOVIEMANIA</h1>
                </div>
            </div>
        </div>
    </header>
</x-layout>
