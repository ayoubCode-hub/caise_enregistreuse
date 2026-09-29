<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Connexion caisse</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>
        body {
            font-family: Arial, sans-serif;
        }
    </style>
</head>
<body class="bg-[#d9d9d9] min-h-screen flex items-center justify-center px-4 py-10">
    <div class="w-full max-w-[500px]">
        <h1 class="text-3xl font-bold text-[#1f1f1f] text-center mb-2">Connexion caisse</h1>
        <p class="text-center text-lg text-[#3b3b3b] mb-6">Espace administrateur</p>

        @if($errors->any())
            <div class="mb-4 border-2 border-red-500 bg-red-100 text-red-700 rounded-md px-4 py-3 text-center text-sm font-medium">
                {{ $errors->first() }}
            </div>
        @endif

        <form method="POST" action="{{ route('login.submit') }}" class="space-y-4">
            @csrf

            <div class="border-2 border-red-500 bg-red-100 text-red-700 text-center font-semibold px-4 py-4 rounded-md text-base">
                Compte administrateur requis pour accéder à la caisse.
            </div>

            <div>
                <label for="email" class="block text-lg font-bold text-[#1f1f1f] mb-2">Email administrateur</label>
                <input id="email" type="email" name="email" value="admin@caisse.com" required autofocus
                    class="w-full px-4 py-3 border-2 border-[#2d4d6d] rounded-md text-lg focus:outline-none focus:ring-2 focus:ring-blue-500 bg-white">
            </div>

            <div>
                <label for="password" class="block text-lg font-bold text-[#1f1f1f] mb-2">Mot de passe</label>
                <input id="password" type="password" name="password" value="admin123" required
                    class="w-full px-4 py-3 border-2 border-[#2d4d6d] rounded-md text-lg focus:outline-none focus:ring-2 focus:ring-blue-500 bg-white">
            </div>

            <div class="flex items-center pl-1">
                <input type="checkbox" name="remember" class="h-4 w-4 rounded border-gray-300 text-blue-600 focus:ring-blue-500">
                <label class="ml-2 text-base text-[#2c2c2c]">Se souvenir</label>
            </div>

            <button type="submit" class="w-full bg-gradient-to-r from-[#1d6fe9] to-[#3a8bfd] text-white font-bold text-xl py-3 rounded-lg shadow-md hover:opacity-95 transition-opacity">
                Se connecter
            </button>
        </form>

        <div class="mt-5 border-2 border-[#2d4d6d] rounded-md bg-white px-4 py-3 text-center text-base font-medium text-[#1f1f1f]">
            Compte autorisé : <span class="font-bold">admin@caisse.com</span> / <span class="font-bold">admin123</span>
        </div>
    </div>
</body>
</html>
