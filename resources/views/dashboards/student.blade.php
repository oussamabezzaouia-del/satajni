@extends('layouts.app')

@section('title', 'Espace étudiant')

@section('content')
    <div class="mx-auto max-w-7xl px-5 py-10">
        <div>
            <p class="text-sm font-semibold uppercase tracking-widest text-blue-700">Espace étudiant</p>
            <h1 class="mt-2 text-3xl font-bold tracking-tight">Bonjour {{ $profile->user->name }}</h1>
            <p class="mt-2 text-slate-600">Suivez vos candidatures et découvrez de nouvelles opportunités.</p>
        </div>
        <div class="mt-8 grid gap-4 sm:grid-cols-2 lg:grid-cols-5">
            @foreach ([
                ['Candidatures', $applicationCount],
                ['En attente', $pendingCount],
                ['Acceptées', $acceptedCount],
                ['Refusées', $rejectedCount],
                ['Favoris', $favoriteCount],
            ] as [$label, $value])
                <article class="rounded-xl border border-slate-200 bg-white p-5 shadow-sm">
                    <p class="text-sm text-slate-500">{{ $label }}</p>
                    <p class="mt-2 text-3xl font-bold text-blue-950">{{ $value }}</p>
                </article>
            @endforeach
        </div>
        <section class="mt-10">
            <h2 class="text-xl font-bold">Offres récentes</h2>
            <div class="mt-4 grid gap-4 md:grid-cols-2">
                @forelse ($latestInternships as $internship)
                    <article class="rounded-xl border border-slate-200 bg-white p-5">
                        <h3 class="font-semibold">{{ $internship->title }}</h3>
                        <p class="mt-1 text-sm text-slate-600">{{ $internship->company->company_name }} · {{ $internship->location }}</p>
                    </article>
                @empty
                    <p class="text-slate-600">Aucune offre active pour le moment.</p>
                @endforelse
            </div>
        </section>
    </div>
@endsection
