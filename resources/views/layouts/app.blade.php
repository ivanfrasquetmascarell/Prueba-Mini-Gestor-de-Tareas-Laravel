<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" x-data="{ darkMode: false }" :class="{ 'dark': darkMode }">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ config('app.name') }}</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @livewireStyles
</head>
<body class="bg-gray-100 dark:bg-gray-900 min-h-screen">

    <nav class="bg-white dark:bg-gray-800 shadow px-6 py-4 flex justify-between items-center">
        <h1 class="text-xl font-bold text-gray-800 dark:text-white">📝 Todo App</h1>
        <button @click="darkMode = !darkMode" class="text-gray-600 dark:text-yellow-400 text-xl">
            <span x-show="!darkMode">🌙</span>
            <span x-show="darkMode">☀️</span>
        </button>
    </nav>

    <main class="max-w-3xl mx-auto py-8 px-4">
        {{ $slot }}
    </main>

    @livewireScripts
</body>
</html>