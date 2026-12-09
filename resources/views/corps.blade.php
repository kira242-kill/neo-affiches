<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Néo Affiches')</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Orbitron:wght@500;800&family=Rajdhani:wght@400;500;600&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])

</head>
<body class="@yield('page')">
    <header class="topbar" id="topbar">
        <a class="logo" href="{{ url('/') }}">Néo Affiches</a>

        <nav>
            <a href="{{ route('home') }}">Accueil</a>
            <a href="{{ route('galerie') }}">Galerie</a>
            <a href="{{ route('a-propos') }}">À propos</a>
            <a href="{{ route('contact') }}">Contact</a>
        </nav>

    </header>

    <main>@yield('content')</main>

    <footer class="footer"><p>Néo Affiches : films, séries et mangas en images.</p></footer>

    @stack('scripts')
</body>
</html>
