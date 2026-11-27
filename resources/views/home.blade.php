@extends('layouts.app')

@section('title', 'Accueil')

@section('content')
    <section class="bg-gradient-to-br from-blue-950 via-blue-900 to-blue-700 text-white">
        <div class="mx-auto grid max-w-7xl gap-10 px-5 py-20 md:grid-cols-2 md:items-center md:py-28">
            <div>
                <span class="rounded-full border border-blue-300/30 bg-white/10 px-3 py-1 text-sm text-blue-100">La prochaine étape de votre carrière commence ici</span>
                <h1 class="mt-6 text-4xl font-bold tracking-tight sm:text-5xl">Le bon stage peut tout changer.</h1>
                <p class="mt-5 max-w-xl text-lg leading-8 text-blue-100">Découvrez des opportunités de stage et rencontrez les entreprises qui feront grandir vos talents.</p>
                <div class="mt-8 flex flex-wrap gap-3">
                    <a href="{{ route('register') }}" class="rounded-lg bg-white px-5 py-3 font-semibold text-blue-900 hover:bg-blue-50">Créer mon compte</a>
                    <a href="{{ route('login') }}" class="rounded-lg border border-white/40 px-5 py-3 font-semibold text-white hover:bg-white/10">Se connecter</a>
                </div>
            </div>
            <div class="rounded-2xl border border-white/15 bg-white/10 p-8 backdrop-blur">
                <p class="text-sm font-semibold uppercase tracking-widest text-blue-200">StageConnect</p>
                <p class="mt-4 text-2xl font-semibold">Étudiants et entreprises, réunis autour de nouvelles opportunités.</p>
                <div class="mt-8 grid grid-cols-2 gap-4 text-sm">
                    <div class="rounded-xl bg-white/10 p-4"><span class="block text-2xl font-bold">{{ $internshipCount }}</span><span class="mt-1 block text-blue-100">offres actives</span></div>
                    <div class="rounded-xl bg-white/10 p-4"><span class="block text-2xl font-bold">{{ $companyCount }}</span><span class="mt-1 block text-blue-100">entreprises inscrites</span></div>
                </div>
            </div>
        </div>
    </section>
    <section class="mx-auto max-w-7xl px-5 py-16">
        <div class="flex items-end justify-between gap-4">
            <div>
                <p class="text-sm font-semibold uppercase tracking-widest text-blue-700">Opportunités</p>
                <h2 class="mt-2 text-3xl font-bold tracking-tight">Les offres à découvrir</h2>
            </div>
            <p class="hidden text-sm text-slate-500 sm:block">Les dernières offres publiées sur la plateforme</p>
        </div>
        <div class="mt-8 grid gap-5 md:grid-cols-2 lg:grid-cols-3">
            @forelse ($internships as $internship)
                <article class="rounded-xl border border-slate-200 bg-white p-6 shadow-sm">
                    <div class="flex items-start justify-between gap-3">
                        <div>
                            <h3 class="font-semibold text-slate-900">{{ $internship->title }}</h3>
                            <p class="mt-1 text-sm text-slate-600">{{ $internship->company->company_name }}</p>
                        </div>
                        <span class="rounded-full bg-blue-50 px-3 py-1 text-xs font-medium text-blue-700">{{ $internship->internship_type }}</span>
                    </div>
                    <div class="mt-5 flex items-center justify-between border-t border-slate-100 pt-4 text-sm text-slate-500">
                        <span>{{ $internship->location }}</span>
                        <span>Jusqu’au {{ $internship->deadline->format('d/m/Y') }}</span>
                    </div>
                    <a href="{{ route('internships.show', $internship) }}" class="mt-4 text-sm font-semibold text-blue-700 hover:text-blue-900">Découvrir l’offre →</a>
                </article>
            @empty
                <p class="text-slate-600">Les prochaines offres de stage seront bientôt disponibles.</p>
            @endforelse
        </div>
    </section>
@endsection
