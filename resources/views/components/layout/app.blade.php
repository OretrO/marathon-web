<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>{{isset($title) ? $title : "Marathon Web"}}</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">

    @vite(["resources/css/normalize.css", 'resources/css/app.css', 'resources/js/app.js'])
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
