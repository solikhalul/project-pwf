<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Perpustakaan')</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body {
            background: #f0f4fa;
            font-family: Arial, sans-serif;
        }

        .navbar {
            background: #102b50;
        }

        .navbar-brand {
            color: white !important;
            font-weight: bold;
        }

        .auth-card {
            width: 100%;
            max-width: 430px;
            border: none;
            border-radius: 18px;
            box-shadow: 0 10px 35px rgba(16, 43, 80, 0.12);
        }

        .btn-primary {
            background: #153d6b;
            border-color: #153d6b;
        }
    </style>
</head>
<body>

    <nav class="navbar navbar-expand-lg navbar-dark">
        <div class="container">
            <a class="navbar-brand" href="{{ url('/books') }}">
                PERPUSTAKAAN
            </a>

            @auth
                <div class="d-flex align-items-center gap-3">
                    <span class="text-white">
                        {{ Auth::user()->name }}
                    </span>

                    <span class="badge bg-info text-dark">
                        {{ ucfirst(Auth::user()->role) }}
                    </span>

                    <form action="{{ route('logout') }}" method="POST">
                        @csrf
                        <button type="submit" class="btn btn-outline-light btn-sm">
                            Logout
                        </button>
                    </form>
                </div>
            @endauth
        </div>
    </nav>

    <main>
        @yield('content')
    </main>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>