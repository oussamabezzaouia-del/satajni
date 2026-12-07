@extends('layouts.app')

@section('title', 'Candidatures reçues')

@section('content')
    <div class="mx-auto max-w-7xl px-5 py-10">
        <p class="text-sm font-semibold uppercase tracking-widest text-blue-700">Espace entreprise</p>
        <h1 class="mt-2 text-3xl font-bold tracking-tight">Candidatures reçues</h1>
        <p class="mt-2 text-slate-600">Consultez les candidats et acceptez ou refusez leurs candidatures.</p>

        <div class="mt-8 space-y-4">
            @forelse ($applications as $application)
                <article class="flex flex-col justify-between gap-5 rounded-xl border border-slate-200 bg-white p-5 shadow-sm sm:flex-row sm:items-center">
                    <div>
                        <h2 class="font-semibold">{{ $application->student->user->name }}</h2>
                        <p class="mt-1 text-sm text-slate-600">{{ $application->internship->title }}</p>
                        <p class="mt-1 text-xs text-slate-500">Envoyée le {{ $application->applied_at->format('d/m/Y à H:i') }}</p>
                    </div>
                    <div class="flex items-center gap-3">
                        @php
                            $statusClasses = [
                                'pending' => 'bg-amber-50 text-amber-800',
                                'accepted' => 'bg-emerald-50 text-emerald-700',
                                'rejected' => 'bg-red-50 text-red-700',
                            ];
                        @endphp
                        <span class="rounded-full px-3 py-1 text-xs font-semibold {{ $statusClasses[$application->status] }}">{{ ucfirst($application->status) }}</span>
                        <a href="{{ route('company.applications.show', $application) }}" class="rounded-lg border border-blue-200 px-4 py-2 text-sm font-semibold text-blue-700 hover:bg-blue-50">Consulter</a>
                        @if ($application->status === 'pending')
                            <form method="POST" action="{{ route('company.applications.accept', $application) }}">
                                @csrf
                                @method('PATCH')
                                <button type="submit" onclick="return confirm('Accepter cette candidature ?')" class="rounded-lg bg-emerald-600 px-4 py-2 text-sm font-semibold text-white hover:bg-emerald-700">Accepter</button>
                            </form>
                            <form method="POST" action="{{ route('company.applications.reject', $application) }}">
                                @csrf
                                @method('PATCH')
                                <button type="submit" onclick="return confirm('Refuser cette candidature ?')" class="rounded-lg bg-red-600 px-4 py-2 text-sm font-semibold text-white hover:bg-red-700">Refuser</button>
                            </form>
                        @endif
                    </div>
                </article>
            @empty
                <div class="rounded-xl border border-dashed border-slate-300 bg-white px-6 py-12 text-center text-slate-600">
                    Aucune candidature reçue pour le moment.
                </div>
            @endforelse
        </div>

        <div class="mt-8">{{ $applications->links() }}</div>
    </div>
@endsection
