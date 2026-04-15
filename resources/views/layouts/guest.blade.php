<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'Laravel') }}</title>

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />

        <!-- Scripts -->
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="font-sans text-slate-900 antialiased">
        <div class="min-h-screen flex flex-col items-center justify-center px-4 py-8">
            <div>
                <a href="/">
                    <x-application-logo class="h-20 w-20 fill-current text-indigo-600" />
                </a>
            </div>

            <div class="mt-6 w-full overflow-hidden rounded-2xl border border-slate-200/70 bg-white/90 px-6 py-6 shadow-lg shadow-indigo-100/60 backdrop-blur sm:max-w-md">
                {{ $slot }}
            </div>
        </div>
    </body>
</html>
