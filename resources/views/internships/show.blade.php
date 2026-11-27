@extends('layouts.app')

@section('title', $internship->title)

@section('content')
    <div class="mx-auto max-w-5xl px-5 py-10">
        <a href="{{ route('internships.index') }}" class="text-sm font-semibold text-blue-700 hover:text-blue-900">← Retour aux offres</a>

        @if (session('status'))
            <div class="mt-5 rounded-lg border border-emerald-200 bg-emerald-50 px-4 py-3 text-emerald-800">{{ session('status') }}</div>
        @endif

        <div class="mt-5 grid gap-8 lg:grid-cols-[1fr_19rem]">
            <article class="rounded-2xl border border-slate-200 bg-white p-7 shadow-sm sm:p-9">
                <div class="flex flex-wrap items-start justify-between gap-4">
                    <div>
                        <p class="text-sm font-semibold text-blue-700">{{ $internship->company->company_name }}</p>
                        <h1 class="mt-2 text-3xl font-bold tracking-tight">{{ $internship->title }}</h1>
                        <p class="mt-2 text-slate-600">{{ $internship->location }} · {{ $internship->internship_type }}</p>
                    </div>
                    <span class="rounded-full {{ $isOpen ? 'bg-emerald-50 text-emerald-700' : 'bg-slate-100 text-slate-600' }} px-3 py-1 text-sm font-semibold">
                        {{ $isOpen ? 'Candidatures ouvertes' : 'Candidatures clôturées' }}
                    </span>
                </div>

                @if ($internship->category)
                    <p class="mt-6 inline-flex rounded-full bg-blue-50 px-3 py-1 text-sm font-medium text-blue-700">{{ $internship->category->name }}</p>
                @endif

                <section class="mt-8">
                    <h2 class="text-lg font-semibold">À propos du stage</h2>
                    <p class="mt-3 whitespace-pre-line leading-7 text-slate-700">{{ $internship->description }}</p>
                </section>

                @if ($internship->requirements)
                    <section class="mt-8 border-t border-slate-100 pt-6">
                        <h2 class="text-lg font-semibold">Profil recherché</h2>
                        <p class="mt-3 whitespace-pre-line leading-7 text-slate-700">{{ $internship->requirements }}</p>
                    </section>
                @endif
            </article>

            <aside class="h-fit rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">
                <h2 class="text-lg font-semibold">Détails de l’offre</h2>
                <dl class="mt-5 space-y-4 text-sm">
                    <div><dt class="text-slate-500">Durée</dt><dd class="mt-1 font-medium">{{ $internship->duration }}</dd></div>
                    @if ($internship->start_date)
                        <div><dt class="text-slate-500">Début prévu</dt><dd class="mt-1 font-medium">{{ $internship->start_date->format('d/m/Y') }}</dd></div>
                    @endif
                    <div><dt class="text-slate-500">Date limite</dt><dd class="mt-1 font-medium">{{ $internship->deadline->format('d/m/Y') }}</dd></div>
                    <div><dt class="text-slate-500">Entreprise</dt><dd class="mt-1 font-medium">{{ $internship->company->company_name }}</dd></div>
                </dl>

                @auth
                    @if (auth()->user()->role === 'student')
                        @if ($hasApplied)
                            <div class="mt-6 rounded-lg bg-emerald-50 px-4 py-3 text-sm font-medium text-emerald-800">Votre candidature a déjà été envoyée.</div>
                        @elseif ($isOpen)
                            <a href="{{ route('applications.create', $internship) }}" class="mt-6 block rounded-lg bg-blue-700 px-4 py-3 text-center font-semibold text-white hover:bg-blue-800">
                                Postuler à cette offre
                            </a>
                        @endif
                    @endif
                @else
                    @if ($isOpen)
                        <a href="{{ route('login') }}" class="mt-6 block rounded-lg bg-blue-700 px-4 py-3 text-center font-semibold text-white hover:bg-blue-800">Connectez-vous pour postuler</a>
                    @endif
                @endauth
            </aside>
        </div>
    </div>
@endsection
