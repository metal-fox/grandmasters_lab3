<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Гроссмейстеры')</title>
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
</head>
<body>
<nav class="navbar navbar-expand-md navbar-dark site-navbar">
    <div class="container">
        <a class="navbar-brand" href="{{ route('grandmasters.index') }}">♞ Гроссмейстеры</a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#mainNavbar">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="mainNavbar">
            <ul class="navbar-nav me-auto">
                <li class="nav-item"><a class="nav-link" href="{{ route('grandmasters.index') }}">Главная</a></li>
            </ul>
            <a class="btn upload-button" href="{{ route('grandmasters.create') }}">Добавить</a>
        </div>
    </div>
</nav>

<main class="py-5">
    <div class="container">
        @if (session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif
        @yield('content')
    </div>
</main>

<script src="{{ asset('js/app.js') }}"></script>
</body>
</html>
