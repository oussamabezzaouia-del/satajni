@extends('layouts.app')

@section('title', 'Administration')

@section('content')
    <div class="mx-auto max-w-7xl px-5 py-10">
        <p class="text-sm font-semibold uppercase tracking-widest text-blue-700">Administration</p>
        <h1 class="mt-2 text-3xl font-bold tracking-tight">Vue générale</h1>
        <p class="mt-2 text-slate-600">Statistiques globales de StageConnect.</p>
        <div class="mt-8 grid gap-4 sm:grid-cols-2 lg:grid-cols-4">
            @foreach ([
                ['Étudiants', $studentCount],
                ['Entreprises', $companyCount],
                ['Offres', $internshipCount],
                ['Candidatures', $applicationCount],
            ] as [$label, $value])
                <article class="rounded-xl border border-slate-200 bg-white p-5 shadow-sm">
                    <p class="text-sm text-slate-500">{{ $label }}</p>
                    <p class="mt-2 text-3xl font-bold text-blue-950">{{ $value }}</p>
                </article>
            @endforeach
        </div>
        <div class="mt-10 grid gap-8 lg:grid-cols-2">
            <section>
                <h2 class="text-xl font-bold">Derniers utilisateurs</h2>
                <div class="mt-4 rounded-xl border border-slate-200 bg-white">
                    @foreach ($latestUsers as $user)
                        <div class="flex justify-between gap-3 border-b border-slate-100 px-5 py-4 last:border-0">
                            <span class="font-medium">{{ $user->name }}</span>
                            <span class="text-sm capitalize text-slate-500">{{ $user->role }}</span>
                        </div>
                    @endforeach
                </div>
            </section>
            <section>
                <h2 class="text-xl font-bold">Dernières offres</h2>
                <div class="mt-4 rounded-xl border border-slate-200 bg-white">
                    @foreach ($latestInternships as $internship)
                        <div class="border-b border-slate-100 px-5 py-4 last:border-0">
                            <p class="font-medium">{{ $internship->title }}</p>
                            <p class="text-sm text-slate-500">{{ $internship->company->company_name }}</p>
                        </div>
                    @endforeach
                </div>
            </section>
        </div>
    </div>
@endsection
