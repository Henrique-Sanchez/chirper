<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>{{ config('app.name', 'Chirper') }}</title>
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="font-sans antialiased">
        <div class="mx-auto flex min-h-screen w-full max-w-6xl flex-col justify-center px-6 py-10">
            <header class="mb-10 flex items-center justify-between">
                <h1 class="text-3xl font-bold text-slate-900">{{ config('app.name', 'Chirper') }}</h1>
                @if (Route::has('login'))
                    <nav class="flex items-center gap-3">
                        @auth
                            <a href="{{ url('/dashboard') }}" class="rounded-xl border border-slate-300 bg-white/80 px-4 py-2 text-sm font-medium text-slate-700 hover:bg-white">
                                {{ __('Painel') }}
                            </a>
                        @else
                            <a href="{{ route('login') }}" class="rounded-xl border border-slate-300 bg-white/80 px-4 py-2 text-sm font-medium text-slate-700 hover:bg-white">
                                {{ __('Entrar') }}
                            </a>
                            @if (Route::has('register'))
                                <a href="{{ route('register') }}" class="rounded-xl bg-indigo-600 px-4 py-2 text-sm font-semibold text-white hover:bg-indigo-500">
                                    {{ __('Criar conta') }}
                                </a>
                            @endif
                        @endauth
                    </nav>
                @endif
            </header>

            <main class="rounded-3xl border border-slate-200/70 bg-white/90 p-8 shadow-xl shadow-indigo-100/60 backdrop-blur sm:p-12">
                <h2 class="text-4xl font-bold tracking-tight text-slate-900 sm:text-5xl">
                    Compartilhe pensamentos em segundos
                </h2>
                <p class="mt-4 max-w-2xl text-lg text-slate-600">
                    O Chirper e um microblog simples para publicar mensagens rapidas, acompanhar outros usuarios e manter conversas leves com sua comunidade.
                </p>

                <div class="mt-8 flex flex-wrap gap-3">
                    <a href="{{ route('chirps.index') }}" class="rounded-xl bg-indigo-600 px-5 py-2.5 text-sm font-semibold text-white hover:bg-indigo-500">
                        Ver mensagens
                    </a>
                    <a href="https://laravel.com/docs" target="_blank" class="rounded-xl border border-slate-300 bg-white px-5 py-2.5 text-sm font-semibold text-slate-700 hover:bg-slate-50">
                        Documentacao Laravel
                    </a>
                </div>
            </main>
        </div>
    </body>
</html>
