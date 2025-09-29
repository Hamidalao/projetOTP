<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>Laravel</title>

    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Google Fonts (optionnel) -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600&display=swap" rel="stylesheet">

    <style>
    body {
        font-family: 'Inter', sans-serif;
        background-color: #f8f9fa;
    }
    </style>
</head>

<body class="d-flex align-items-center justify-content-center min-vh-100">

    <div class="container text-center">
        <h1 class="mb-4">Bienvenue sur Laravel</h1>

        @if (Route::has('login'))
        <div class="d-flex justify-content-center gap-3">
            @auth
            <a href="{{ url('/dashboard') }}" class="btn btn-primary">Dashboard</a>
            @else
            <a href="{{ route('login') }}" class="btn btn-outline-primary">Se connecter</a>

            @if (Route::has('register'))
            <a href="{{ route('register') }}" class="btn btn-outline-secondary">S'inscrire</a>
            @endif
            @endauth
        </div>
        @endif
    </div>

    <!-- Bootstrap JS (optionnel pour composants interactifs) -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>