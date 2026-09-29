<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Caisse Enregistreuse')</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <meta name="csrf-token" content="{{ csrf_token() }}">
</head>
<body class="min-h-screen overflow-x-hidden bg-gray-100 lg:h-screen lg:overflow-hidden">
    @yield('content')

    @stack('scripts')
</body>
</html>