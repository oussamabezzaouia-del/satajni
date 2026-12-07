@extends('layouts.app')

@section('title', 'Espace entreprise')

@section('content')
    <div class="mx-auto max-w-7xl px-5 py-10">
        <p class="text-sm font-semibold uppercase tracking-widest text-blue-700">Espace entreprise</p>
        <h1 class="mt-2 text-3xl font-bold tracking-tight">{{ $profile->company_name }}</h1>
        <p class="mt-2 text-slate-600">Suivez les offres et les candidatures reçues par votre entreprise.</p>
        <div class="mt-5 flex flex-wrap gap-3">
            <a href="{{ route('company.internships.index') }}" class="rounded-lg border border-blue-200 px-4 py-2.5 font-semibold text-blue-700 hover:bg-blue-50">Gérer mes offres</a>
            <a href="{{ route('company.internships.create') }}" class="rounded-lg bg-blue-700 px-4 py-2.5 font-semibold text-white hover:bg-blue-800">Ajouter une offre</a>
            <a href="{{ route('company.applications.index') }}" class="rounded-lg border border-slate-300 px-4 py-2.5 font-semibold text-slate-700 hover:bg-slate-50">Voir les candidatures</a>
        </div>
        <div class="mt-8 grid gap-4 sm:grid-cols-2 lg:grid-cols-4">
            @foreach ([
                ['Offres publiées', $internshipCount],
                ['Offres actives', $activeCount],
                ['Candidatures reçues', $applicationCount],
                ['En attente', $pendingCount],
            ] as [$label, $value])
                <article class="rounded-xl border border-slate-200 bg-white p-5 shadow-sm">
                    <p class="text-sm text-slate-500">{{ $label }}</p>
                    <p class="mt-2 text-3xl font-bold text-blue-950">{{ $value }}</p>
                </article>
            @endforeach
        </div>
        <section class="mt-10">
            <h2 class="text-xl font-bold">Dernières candidatures</h2>
            <div class="mt-4 overflow-hidden rounded-xl border border-slate-200 bg-white">
                @forelse ($latestApplications as $application)
                    <div class="flex flex-wrap items-center justify-between gap-2 border-b border-slate-100 px-5 py-4 last:border-0">
                        <div>
                            <p class="font-medium">{{ $application->student->user->name }}</p>
                            <p class="text-sm text-slate-500">{{ $application->internship->title }}</p>
                        </div>
                        <span class="rounded-full bg-amber-50 px-3 py-1 text-xs font-semibold text-amber-800">{{ ucfirst($application->status) }}</span>
                    </div>
                @empty
                    <p class="px-5 py-6 text-slate-600">Aucune candidature reçue pour le moment.</p>
                @endforelse
            </div>
        </section>
    </div>
@endsection
