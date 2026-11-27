<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'StageConnect') · StageConnect</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-slate-50 text-slate-900 antialiased">
    <header class="border-b border-slate-200 bg-white">
        <nav class="mx-auto flex max-w-7xl items-center justify-between px-5 py-4">
            <a href="{{ route('home') }}" class="text-xl font-bold tracking-tight text-blue-950">Stage<span class="text-blue-600">Connect</span></a>
            <div class="flex items-center gap-3 text-sm font-medium">
                <a href="{{ route('home') }}" class="text-slate-600 hover:text-blue-700">Accueil</a>
                <a href="{{ route('internships.index') }}" class="text-slate-600 hover:text-blue-700">Offres</a>
                @auth
                    <a href="{{ route('dashboard.redirect') }}" class="rounded-lg bg-blue-700 px-4 py-2 text-white hover:bg-blue-800">Mon espace</a>
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button class="text-slate-600 hover:text-blue-700" type="submit">Déconnexion</button>
                    </form>
                @else
                    <a href="{{ route('login') }}" class="text-slate-600 hover:text-blue-700">Connexion</a>
                    <a href="{{ route('register') }}" class="rounded-lg bg-blue-700 px-4 py-2 text-white hover:bg-blue-800">Créer un compte</a>
                @endauth
            </div>
        </nav>
    </header>

    @if (session('status'))
        <div class="mx-auto mt-5 max-w-7xl rounded-lg border border-emerald-200 bg-emerald-50 px-4 py-3 text-emerald-800">
            {{ session('status') }}
        </div>
    @endif

    <main>
        @yield('content')
    </main>

    <footer class="mt-16 border-t border-slate-200 bg-white">
        <div class="mx-auto max-w-7xl px-5 py-6 text-sm text-slate-500">
            StageConnect — connectons les talents aux opportunités.
        </div>
    </footer>
</body>
</html>
