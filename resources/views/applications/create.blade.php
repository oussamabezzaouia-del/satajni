@extends('layouts.app')

@section('title', 'Postuler · '.$internship->title)

@section('content')
    <div class="mx-auto max-w-4xl px-5 py-10">
        <a href="{{ route('internships.show', $internship) }}" class="text-sm font-semibold text-blue-700 hover:text-blue-900">← Retour à l’offre</a>

        <div class="mt-5 grid gap-7 lg:grid-cols-[1fr_18rem]">
            <section class="rounded-2xl border border-slate-200 bg-white p-7 shadow-sm sm:p-9">
                <p class="text-sm font-semibold uppercase tracking-widest text-blue-700">Candidature</p>
                <h1 class="mt-2 text-2xl font-bold tracking-tight">Postuler à {{ $internship->title }}</h1>
                <p class="mt-2 text-slate-600">{{ $internship->company->company_name }} · {{ $internship->location }}</p>

                @if ($errors->any())
                    <div role="alert" class="mt-6 rounded-lg border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-700">
                        <p class="font-semibold">Veuillez corriger les erreurs suivantes :</p>
                        <ul class="mt-2 list-inside list-disc">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <form method="POST" action="{{ route('applications.store', $internship) }}" enctype="multipart/form-data" class="mt-7 space-y-6">
                    @csrf
                    <div>
                        <label for="cv" class="mb-2 block text-sm font-semibold">Votre CV (PDF, 5 Mo maximum) <span class="text-red-600">*</span></label>
                        <input id="cv" name="cv" type="file" accept=".pdf,application/pdf" required
                            class="block w-full rounded-lg border border-slate-300 bg-white text-sm text-slate-700 file:mr-4 file:border-0 file:bg-blue-50 file:px-4 file:py-3 file:font-semibold file:text-blue-700 hover:file:bg-blue-100">
                        <p class="mt-2 text-xs text-slate-500">Le document sera conservé de manière privée et transmis uniquement dans le cadre du recrutement.</p>
                        @error('cv')<p class="mt-1 text-sm text-red-700">{{ $message }}</p>@enderror
                    </div>

                    <div>
                        <label for="cover_letter" class="mb-2 block text-sm font-semibold">Lettre de motivation <span class="font-normal text-slate-500">(facultative)</span></label>
                        <textarea id="cover_letter" name="cover_letter" rows="7" maxlength="5000" placeholder="Présentez brièvement votre motivation pour cette offre."
                            class="w-full rounded-lg border border-slate-300 px-3 py-2.5 outline-none focus:border-blue-600 focus:ring-2 focus:ring-blue-100">{{ old('cover_letter') }}</textarea>
                        <p class="mt-1 text-xs text-slate-500">5 000 caractères maximum.</p>
                        @error('cover_letter')<p class="mt-1 text-sm text-red-700">{{ $message }}</p>@enderror
                    </div>

                    <div class="flex flex-col-reverse gap-3 border-t border-slate-100 pt-5 sm:flex-row sm:justify-end">
                        <a href="{{ route('internships.show', $internship) }}" class="rounded-lg border border-slate-300 px-5 py-3 text-center font-semibold text-slate-700 hover:bg-slate-50">Annuler</a>
                        <button type="submit" class="rounded-lg bg-blue-700 px-5 py-3 font-semibold text-white hover:bg-blue-800">Envoyer ma candidature</button>
                    </div>
                </form>
            </section>

            <aside class="h-fit rounded-xl border border-slate-200 bg-white p-5 shadow-sm">
                <h2 class="font-semibold">Votre profil</h2>
                <p class="mt-4 text-sm font-medium">{{ $student->user->name }}</p>
                <p class="mt-1 text-sm text-slate-600">{{ $student->user->email }}</p>
                @if ($student->specialization)
                    <p class="mt-3 text-sm text-slate-600">{{ $student->specialization }}{{ $student->study_level ? ' · '.$student->study_level : '' }}</p>
                @endif
                <p class="mt-4 text-xs leading-5 text-slate-500">Vérifiez que votre profil contient vos informations à jour avant l’envoi.</p>
            </aside>
        </div>
    </div>
@endsection
