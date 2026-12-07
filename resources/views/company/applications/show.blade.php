@extends('layouts.app')

@section('title', 'Candidature de '.$application->student->user->name)

@section('content')
    <div class="mx-auto max-w-5xl px-5 py-10">
        <a href="{{ route('company.applications.index') }}" class="text-sm font-semibold text-blue-700 hover:text-blue-900">← Retour aux candidatures</a>

        @if (session('status'))
            <div class="mt-5 rounded-lg border border-emerald-200 bg-emerald-50 px-4 py-3 text-emerald-800">{{ session('status') }}</div>
        @endif

        <div class="mt-5 grid gap-7 lg:grid-cols-[1fr_18rem]">
            <article class="rounded-2xl border border-slate-200 bg-white p-7 shadow-sm">
                <p class="text-sm font-semibold uppercase tracking-widest text-blue-700">Candidature reçue</p>
                <h1 class="mt-2 text-2xl font-bold">{{ $application->student->user->name }}</h1>
                <p class="mt-2 text-slate-600">{{ $application->internship->title }}</p>
                <p class="mt-1 text-sm text-slate-500">Envoyée le {{ $application->applied_at->format('d/m/Y à H:i') }}</p>

                <section class="mt-8 border-t border-slate-100 pt-6">
                    <h2 class="text-lg font-semibold">Lettre de motivation</h2>
                    <p class="mt-3 whitespace-pre-line leading-7 text-slate-700">{{ $application->cover_letter ?: 'Aucune lettre de motivation fournie.' }}</p>
                </section>

                <div class="mt-8 flex flex-wrap gap-3 border-t border-slate-100 pt-6">
                    <a href="{{ route('company.applications.cv', $application) }}" class="rounded-lg border border-blue-200 px-5 py-3 text-center font-semibold text-blue-700 hover:bg-blue-50">
                        Télécharger le CV
                    </a>

                    @if ($application->status === 'pending')
                        <form method="POST" action="{{ route('company.applications.accept', $application) }}">
                            @csrf
                            @method('PATCH')
                            <button type="submit" onclick="return confirm('Accepter cette candidature ?')" class="rounded-lg bg-emerald-600 px-5 py-3 font-semibold text-white hover:bg-emerald-700">Accepter</button>
                        </form>
                        <form method="POST" action="{{ route('company.applications.reject', $application) }}">
                            @csrf
                            @method('PATCH')
                            <button type="submit" onclick="return confirm('Refuser cette candidature ?')" class="rounded-lg bg-red-600 px-5 py-3 font-semibold text-white hover:bg-red-700">Refuser</button>
                        </form>
                    @endif
                </div>
            </article>

            <aside class="h-fit rounded-xl border border-slate-200 bg-white p-5 shadow-sm">
                <h2 class="font-semibold">Profil du candidat</h2>
                <dl class="mt-4 space-y-3 text-sm">
                    <div><dt class="text-slate-500">Email</dt><dd class="mt-1">{{ $application->student->user->email }}</dd></div>
                    @if ($application->student->university)<div><dt class="text-slate-500">Université</dt><dd class="mt-1">{{ $application->student->university }}</dd></div>@endif
                    @if ($application->student->study_level)<div><dt class="text-slate-500">Niveau</dt><dd class="mt-1">{{ $application->student->study_level }}</dd></div>@endif
                    @if ($application->student->specialization)<div><dt class="text-slate-500">Spécialisation</dt><dd class="mt-1">{{ $application->student->specialization }}</dd></div>@endif
                    <div><dt class="text-slate-500">Statut</dt><dd class="mt-1 font-semibold">{{ ucfirst($application->status) }}</dd></div>
                </dl>
            </aside>
        </div>
    </div>
@endsection
