@extends('layouts.app')

@section('title', 'Offres de stage')

@section('content')
    <div class="mx-auto max-w-7xl px-5 py-10">
        <div class="max-w-2xl">
            <p class="text-sm font-semibold uppercase tracking-widest text-blue-700">Opportunités</p>
            <h1 class="mt-2 text-3xl font-bold tracking-tight">Offres de stage</h1>
            <p class="mt-2 text-slate-600">Explorez les offres disponibles et trouvez celle qui correspond à votre parcours.</p>
        </div>

        <form method="GET" action="{{ route('internships.index') }}" class="mt-7 grid gap-3 sm:grid-cols-[1fr_auto_auto]">
            <div>
                <label for="q" class="sr-only">Rechercher une offre</label>
                <input id="q" name="q" value="{{ $search }}" placeholder="Titre, entreprise, domaine ou ville"
                    class="w-full rounded-lg border border-slate-300 bg-white px-4 py-3 outline-none focus:border-blue-600 focus:ring-2 focus:ring-blue-100">
            </div>
            <div>
                <label for="sort" class="sr-only">Trier les offres</label>
                <select id="sort" name="sort" class="h-full w-full rounded-lg border border-slate-300 bg-white px-4 py-3 focus:border-blue-600 focus:ring-2 focus:ring-blue-100">
                    <option value="recent" @selected($sort === 'recent')>Les plus récentes</option>
                    <option value="oldest" @selected($sort === 'oldest')>Les plus anciennes</option>
                    <option value="deadline" @selected($sort === 'deadline')>Échéance la plus proche</option>
                    <option value="title" @selected($sort === 'title')>Titre (A–Z)</option>
                </select>
            </div>
            <button type="submit" class="rounded-lg bg-blue-700 px-5 py-3 font-semibold text-white hover:bg-blue-800">Rechercher / trier</button>
        </form>

        <div class="mt-8 grid gap-5 md:grid-cols-2 lg:grid-cols-3">
            @forelse ($internships as $internship)
                <article class="flex flex-col rounded-xl border border-slate-200 bg-white p-6 shadow-sm">
                    <div class="flex-1">
                        <div class="flex items-start justify-between gap-3">
                            <h2 class="font-semibold text-slate-900">{{ $internship->title }}</h2>
                            <span class="shrink-0 rounded-full bg-blue-50 px-3 py-1 text-xs font-medium text-blue-700">{{ $internship->internship_type }}</span>
                        </div>
                        <p class="mt-2 text-sm text-slate-600">{{ $internship->company->company_name }}</p>
                        <p class="mt-4 line-clamp-3 text-sm leading-6 text-slate-600">{{ $internship->description }}</p>
                    </div>
                    <div class="mt-5 flex items-center justify-between border-t border-slate-100 pt-4 text-sm text-slate-500">
                        <span>{{ $internship->location }}</span>
                        <span>Limite : {{ $internship->deadline->format('d/m/Y') }}</span>
                    </div>
                    <a href="{{ route('internships.show', $internship) }}" class="mt-4 text-sm font-semibold text-blue-700 hover:text-blue-900">Voir l’offre →</a>
                </article>
            @empty
                <p class="rounded-xl border border-slate-200 bg-white p-6 text-slate-600 md:col-span-2 lg:col-span-3">Aucune offre ne correspond à votre recherche.</p>
            @endforelse
        </div>

        <div class="mt-8">{{ $internships->links() }}</div>
    </div>
@endsection
