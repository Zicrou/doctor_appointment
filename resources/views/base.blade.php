<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <meta name="author" content="Mark Otto, Jacob Thornton, and Bootstrap contributors">
     
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css" rel="stylesheet">

    <link rel="stylesheet" href="{{ asset('css/colors.css') }}">
    
    <title>@yield('title') | Ruqiya</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/flatpickr/dist/flatpickr.min.css">
    <script src="https://cdn.jsdelivr.net/npm/flatpickr"></script>
</head>
<body>
  @php
    $route = request()->route()->getName();
  @endphp
  <header>
    <nav class="navbar navbar-expand-lg shadow-sm bg-white">
      <div class="container">
        <a class="navbar-brand fw-bold text-success" href="#">Ruqiya</a>
        <button class="navbar-toggler"data-bs-toggle="collapse"data-bs-target="#navbar">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navbar">
          <ul class="navbar-nav ms-auto">
            <li class="nav-item">
              <a href="{{ route("admin.appointments.index")}}" @class(["nav-link", "text-warning", "fs-5", "active" => str_contains($route, 'appointment.')]) aria-current="page" >Rendez-vous</a>
            </li>
          </ul>
          <ul class="navbar-nav ms-auto mb-2 mb-lg-0">
            {{-- Login And Registration button --}}
            @guest
            <li class="nav-item">
              <a href="{{ route("login")}}" @class(["nav-link", "bg-info btn","mx-2 px-4","link-underline-info", "text-white", "fs-5", "active" => str_contains($route, 'login.')]) aria-current="page">Se connecter</a>
            </li> 
            <li class="nav-item">
              <a href="{{ route("register")}}" @class(["nav-link", "btn","mx-2 px-4", "text-white", "fs-5", "active" => str_contains($route, 'login.')]) aria-current="page">S'inscrire</a>
            </li> 
            @else  
              <li class="nav-item">
                <a href="{{ route("dashboard")}}" @class(["nav-link", "bg-warning btn","mx-2 px-4","link-underline-info", "text-white", "fs-5", "active" => str_contains($route, 'dashboard.')]) aria-current="page">Mon compte</a>
              </li> 
            @endguest
          </ul>
        </div>
      </div>
    </nav>
  </header>
  <section class="py-5" style="background:#E8F5E9">

    <div class="container">

        <div class="row align-items-center">

            <div class="col-lg-6">

                <h1 class="display-5 fw-bold">
                    Book Your Appointment Easily
                </h1>

                <p class="lead">
                    Schedule your consultation online in just a few clicks.
                </p>

                <a href="{{ route('admin.appointments.create') }}" class="btn btn-success btn-lg">
                    Prendre un rendez-vous
                </a>

            </div>

            <div class="col-lg-6 text-center">

                <img src="{{ asset("images.jpeg") }}"
                     class="img-fluid" height="200" width="200" alt="Appointment Image">

            </div>

        </div>

    </div>

</section>
    <div class="container mt-5">
        @if (session('success'))
            <div class="alert alert-success">
                {{ session(key: 'success') }}
            </div>
        @endif

        @if ($errors->any())
            <div class="alert alert-danger">
                <ul class="my-0">
                    @foreach($errors->all() as $error)
                        <li>{{ $error}}</li>
                    @endforeach
                </ul>
            </div>
        @endif
        @yield('content')
    </div>

    <script>
        // new TomSelect('select');
        // new TomSelect('selectProduit');
    </script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous"></script>
    <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.11.8/dist/umd/popper.min.js" integrity="sha384-I7E8VVD/ismYTF4hNIPjVp/Zjvgyol6VFvRkX/vR+Vc4jQkC+hVqc2pM8ODewa9r" crossorigin="anonymous"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.min.js" integrity="sha384-0pUGZvbkm6XF6gxjEnlmuGrJXVbNuzT9qBBavbLwCsOGabYfZo0T0to5eqruptLy" crossorigin="anonymous"></script>
</body>
</html>