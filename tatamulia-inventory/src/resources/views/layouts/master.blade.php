<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>TIMS Inventory</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body>

<nav class="navbar navbar-expand-lg navbar-dark bg-primary shadow">
    <div class="container-fluid">

        <a class="navbar-brand fw-bold" href="{{ route('dashboard') }}">
            TIMS Inventory
        </a>

        <button class="navbar-toggler"
                type="button"
                data-bs-toggle="collapse"
                data-bs-target="#navbarNav">

            <span class="navbar-toggler-icon"></span>

        </button>

        <div class="collapse navbar-collapse" id="navbarNav">

            <ul class="navbar-nav me-auto">

                <li class="nav-item">
                    <a class="nav-link"
                       href="{{ route('dashboard') }}">
                        Dashboard
                    </a>
                </li>

                <li class="nav-item">
                    <a class="nav-link"
                       href="{{ route('kategori.index') }}">
                        Master Kategori
                    </a>
                </li>

            </ul>

            <span class="navbar-text me-3">

                {{ Auth::user()->name }}

            </span>

            <form method="POST"
                  action="{{ route('logout') }}">

                @csrf

                <button class="btn btn-light btn-sm">

                    Logout

                </button>

            </form>

        </div>

    </div>
</nav>

<div class="container mt-4">

    @yield('content')

</div>

</body>

</html>