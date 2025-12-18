<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>{{ isset($title) ? $title . " | Blues & Boy's" : "Blues & Boy's - Blog sur le Blues" }}</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description" content="Blues & Boy's - Votre destination pour découvrir l'univers du Blues. Des articles passionnants sur l'histoire, les artistes et la culture blues.">
    <meta name="theme-color" content="#0a1628">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <!-- Favicon -->
    <link rel="icon" type="image/x-icon" href="{{ asset('favicon.ico') }}">
    
    <!-- Preconnect pour les polices Google -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    
    @vite(["resources/css/normalize.css", "resources/css/app.css", "resources/js/app.js"])
    
    <style>
        /* Smooth page transitions */
        .main-content {
            animation: fadeInUp 0.5s ease-out;
        }
    </style>
</head>
<body>
    @include('components.navbar')

    @include('components.characteristics-menu')

    <main class="main-content">
        @yield("contenu")
    </main>

    @include('components.footer')
</body>
</html>
