<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Vargas Museum</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body {
            font-family: 'Garamond', serif;
            background-color: #f5f5f5;
            color: #333;
        }

        .navbar {
            background-color: #ffffff;
            box-shadow: 0 2px 5px rgba(0,0,0,0.1);
        }

        .navbar-brand, .nav-link {
            color: #444 !important;
            font-weight: 500;
        }

        .navbar-brand {
            font-size: 1.5rem;
        }

        .nav-link:hover {
            color: #000 !important;
        }

        .btn-custom {
            background-color: #6c5b4c;
            color: #fff;
            border-radius: 30px;
            padding: 10px 30px;
            transition: 0.3s;
        }

        .btn-secondary {
            background-color: #696564;
            color: #fff;
            border-radius: 30px;
            padding: 10px 30px;
            transition: 0.3s;
        }

        .btn-custom:hover {
            background-color: #5a4a3e;
            color: #fff;
        }

        footer {
            background-color: #eaeaea;
            color: #555;
            padding: 40px 0;
            text-align: center;
            font-size: 0.9rem;
        }
    </style>
</head>
<body>

<!-- Navbar -->
<nav class="navbar navbar-expand-lg">
    <div class="container">
        <a class="navbar-brand" href="{{ route('home') }}">Vargas Museum</a>

        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav ms-auto">

                @auth
                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('dashboard') }}">Dashboard</a>
                    </li>

                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('exhibits.index') }}">Exhibits</a>
                    </li>

                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('items.index') }}">Items</a>
                    </li>

                    <li class="nav-item">
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button type="submit" class="btn btn-link nav-link">Logout</button>
                        </form>
                    </li>
                @else
                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('login') }}">Login</a>
                    </li>

                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('register') }}">Register</a>
                    </li>
                @endauth

            </ul>
        </div>
    </div>
</nav>

<!-- Main Content -->
<div class="container my-5">
    @yield('content')
</div>

<!-- Footer -->
<footer>
    &copy; {{ date('Y') }} Vargas Museum. All rights reserved.
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
