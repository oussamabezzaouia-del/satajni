<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title') · StageConnect</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-slate-100 text-slate-900 antialiased">
    <div class="mx-auto flex min-h-screen max-w-7xl items-center justify-center px-5 py-10">
        <div class="w-full max-w-lg">
            <a href="{{ route('home') }}" class="mb-6 block text-center text-2xl font-bold text-blue-950">Stage<span class="text-blue-600">Connect</span></a>
            @yield('content')
            <p class="mt-6 text-center text-sm text-slate-500">Trouvez le stage qui fera avancer votre parcours.</p>
        </div>
    </div>
</body>
</html>
