<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>{{ config('app.name', 'Laravel') }}</title>
    @vite(['resources/css/app.css','resources/js/app.js'])
</head>
<body class="antialiased font-sans text-gray-800 bg-gray-100 dark:bg-gray-900 dark:text-gray-200">
    <div class="min-h-screen flex flex-col items-center justify-center p-6">
        <h1 class="text-4xl font-bold mb-6">Welcome</h1>
        <p class="mb-8 text-lg">This is a placeholder welcome page. Breeze will customize this during installation.</p>
        <div class="flex gap-4">
            @if (Route::has('login'))
                @auth
                    <a href="{{ url('/dashboard') }}" class="px-4 py-2 rounded bg-blue-600 text-white hover:bg-blue-700">Dashboard</a>
                @else
                    <a href="{{ route('login') }}" class="px-4 py-2 rounded bg-blue-600 text-white hover:bg-blue-700">Log in</a>
                    @if (Route::has('register'))
                        <a href="{{ route('register') }}" class="px-4 py-2 rounded bg-gray-300 hover:bg-gray-400 dark:bg-gray-700 dark:hover:bg-gray-600">Register</a>
                    @endif
                @endauth
            @endif
        </div>
    </div>
</body>
</html>
