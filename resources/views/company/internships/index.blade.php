@extends('layouts.app')

@section('title', 'Mes offres')

@section('content')
    <div class="mx-auto max-w-7xl px-5 py-10">
        <div class="flex flex-col justify-between gap-4 sm:flex-row sm:items-end">
            <div>
                <p class="text-sm font-semibold uppercase tracking-widest text-blue-700">Espace entreprise</p>
                <h1 class="mt-2 text-3xl font-bold tracking-tight">Mes offres de stage</h1>
                <p class="mt-2 text-slate-600">Consultez les offres publiées par votre entreprise.</p>
            </div>
            <a href="{{ route('company.internships.create') }}" class="rounded-lg bg-blue-700 px-5 py-3 text-center font-semibold text-white hover:bg-blue-800">Ajouter une offre</a>
        </div>

        @if (session('status'))
            <div class="mt-6 rounded-lg border border-emerald-200 bg-emerald-50 px-4 py-3 text-emerald-800">{{ session('status') }}</div>
        @endif

        <div class="mt-8 space-y-4">
            @forelse ($internships as $internship)
                <article class="flex flex-col justify-between gap-5 rounded-xl border border-slate-200 bg-white p-5 shadow-sm sm:flex-row sm:items-center">
                    <div>
                        <div class="flex flex-wrap items-center gap-2">
                            <h2 class="font-semibold text-slate-900">{{ $internship->title }}</h2>
                            <span class="rounded-full {{ $internship->status === 'active' ? 'bg-emerald-50 text-emerald-700' : 'bg-slate-100 text-slate-600' }} px-3 py-1 text-xs font-semibold">{{ $internship->status === 'active' ? 'Active' : ucfirst($internship->status) }}</span>
                        </div>
                        <p class="mt-2 text-sm text-slate-600">{{ $internship->location }} · {{ $internship->internship_type }} · {{ $internship->duration }}</p>
                        <p class="mt-1 text-sm text-slate-500">{{ $internship->applications_count }} candidature(s) · Date limite : {{ $internship->deadline->format('d/m/Y') }}</p>
                    </div>
                    <div class="flex shrink-0 flex-wrap gap-2 sm:justify-end">
                        <a href="{{ route('internships.show', $internship) }}" class="rounded-lg border border-blue-200 px-4 py-2 text-center text-sm font-semibold text-blue-700 hover:bg-blue-50">Voir l’offre</a>
                        <form method="POST" action="{{ route('company.internships.destroy', $internship) }}">
                            @csrf
                            @method('DELETE')
                            <button type="submit" onclick="return confirm('Retirer définitivement cette offre ? Les candidatures associées seront également supprimées.')"
                                class="rounded-lg border border-red-200 px-4 py-2 text-sm font-semibold text-red-700 hover:bg-red-50">Retirer l’offre</button>
                        </form>
                    </div>
                </article>
            @empty
                <div class="rounded-xl border border-dashed border-slate-300 bg-white px-6 py-12 text-center">
                    <h2 class="text-lg font-semibold">Aucune offre publiée</h2>
                    <p class="mt-2 text-sm text-slate-600">Publiez votre première offre pour recevoir des candidatures.</p>
                    <a href="{{ route('company.internships.create') }}" class="mt-5 inline-flex rounded-lg bg-blue-700 px-5 py-3 font-semibold text-white hover:bg-blue-800">Créer une offre</a>
                </div>
            @endforelse
        </div>

        <div class="mt-8">{{ $internships->links() }}</div>
    </div>
@endsection
