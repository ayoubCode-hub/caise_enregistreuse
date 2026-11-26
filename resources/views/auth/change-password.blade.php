<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}" dir="{{ app()->getLocale() === 'ar' ? 'rtl' : 'ltr' }}">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ __('Change password') }}</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>
        body {
            font-family: Arial, sans-serif;
        }
    </style>
</head>
<body class="bg-[#d9d9d9] min-h-screen flex items-center justify-center px-4 py-10">
    <div class="w-full max-w-[500px]">
        <h1 class="text-3xl font-bold text-[#1f1f1f] text-center mb-2">{{ __('Change password') }}</h1>
        <p class="text-center text-lg text-[#3b3b3b] mb-6">{{ __('Choose a new password to secure your account.') }}</p>

        @if($errors->any())
            <div class="mb-4 border-2 border-red-500 bg-red-100 text-red-700 rounded-md px-4 py-3 text-center text-sm font-medium">
                {{ $errors->first() }}
            </div>
        @endif

        <form method="POST" action="{{ route('password.change.update') }}" class="space-y-4" autocomplete="off">
            @csrf
            @method('PUT')

            <div>
                <label for="current_password" class="block text-lg font-bold text-[#1f1f1f] mb-2">{{ __('Current password') }}</label>
                <input id="current_password" type="password" name="current_password" required autocomplete="current-password"
                    class="w-full px-4 py-3 border-2 border-[#2d4d6d] rounded-md text-lg focus:outline-none focus:ring-2 focus:ring-blue-500 bg-white">
            </div>

            <div>
                <label for="password" class="block text-lg font-bold text-[#1f1f1f] mb-2">{{ __('New password') }}</label>
                <input id="password" type="password" name="password" required minlength="8" autocomplete="new-password"
                    class="w-full px-4 py-3 border-2 border-[#2d4d6d] rounded-md text-lg focus:outline-none focus:ring-2 focus:ring-blue-500 bg-white">
            </div>

            <div>
                <label for="password_confirmation" class="block text-lg font-bold text-[#1f1f1f] mb-2">{{ __('Confirm new password') }}</label>
                <input id="password_confirmation" type="password" name="password_confirmation" required minlength="8" autocomplete="new-password"
                    class="w-full px-4 py-3 border-2 border-[#2d4d6d] rounded-md text-lg focus:outline-none focus:ring-2 focus:ring-blue-500 bg-white">
            </div>

            <button type="submit" class="w-full bg-gradient-to-r from-[#1d6fe9] to-[#3a8bfd] text-white font-bold text-xl py-3 rounded-lg shadow-md hover:opacity-95 transition-opacity">
                {{ __('Save new password') }}
            </button>
        </form>

        <form method="POST" action="{{ route('logout') }}" class="mt-4 text-center">
            @csrf
            <button type="submit" class="text-[#2d4d6d] underline">{{ __('Log out') }}</button>
        </form>
    </div>
</body>
</html>
