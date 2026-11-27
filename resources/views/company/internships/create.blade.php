@extends('layouts.app')

@section('title', 'Ajouter une offre')

@section('content')
    <div class="mx-auto max-w-4xl px-5 py-10">
        <a href="{{ route('company.internships.index') }}" class="text-sm font-semibold text-blue-700 hover:text-blue-900">← Retour à mes offres</a>

        <section class="mt-5 rounded-2xl border border-slate-200 bg-white p-7 shadow-sm sm:p-9">
            <p class="text-sm font-semibold uppercase tracking-widest text-blue-700">Espace entreprise</p>
            <h1 class="mt-2 text-2xl font-bold tracking-tight">Publier une offre de stage</h1>
            <p class="mt-2 text-slate-600">Renseignez les informations de l’offre. Les champs marqués d’un astérisque sont obligatoires.</p>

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

            <form method="POST" action="{{ route('company.internships.store') }}" class="mt-7 space-y-5">
                @csrf
                <div>
                    <label for="title" class="mb-1.5 block text-sm font-semibold">Titre de l’offre <span class="text-red-600">*</span></label>
                    <input id="title" name="title" value="{{ old('title') }}" required maxlength="255" placeholder="Ex. Développeur web stagiaire"
                        class="w-full rounded-lg border border-slate-300 px-3 py-2.5 outline-none focus:border-blue-600 focus:ring-2 focus:ring-blue-100">
                    @error('title')<p class="mt-1 text-sm text-red-700">{{ $message }}</p>@enderror
                </div>

                <div class="grid gap-5 sm:grid-cols-2">
                    <div>
                        <label for="category_id" class="mb-1.5 block text-sm font-semibold">Catégorie</label>
                        <select id="category_id" name="category_id" class="w-full rounded-lg border border-slate-300 bg-white px-3 py-2.5 focus:border-blue-600 focus:ring-2 focus:ring-blue-100">
                            <option value="">Choisir une catégorie (facultatif)</option>
                            @foreach ($categories as $category)
                                <option value="{{ $category->id }}" @selected(old('category_id') == $category->id)>{{ $category->name }}</option>
                            @endforeach
                        </select>
                        @error('category_id')<p class="mt-1 text-sm text-red-700">{{ $message }}</p>@enderror
                    </div>
                    <div>
                        <label for="domain" class="mb-1.5 block text-sm font-semibold">Domaine <span class="text-red-600">*</span></label>
                        <input id="domain" name="domain" value="{{ old('domain') }}" required maxlength="120" placeholder="Ex. Développement web"
                            class="w-full rounded-lg border border-slate-300 px-3 py-2.5 outline-none focus:border-blue-600 focus:ring-2 focus:ring-blue-100">
                        @error('domain')<p class="mt-1 text-sm text-red-700">{{ $message }}</p>@enderror
                    </div>
                </div>

                <div>
                    <label for="description" class="mb-1.5 block text-sm font-semibold">Description de la mission <span class="text-red-600">*</span></label>
                    <textarea id="description" name="description" rows="6" required maxlength="10000" placeholder="Présentez les missions, l’équipe et l’environnement de travail."
                        class="w-full rounded-lg border border-slate-300 px-3 py-2.5 outline-none focus:border-blue-600 focus:ring-2 focus:ring-blue-100">{{ old('description') }}</textarea>
                    @error('description')<p class="mt-1 text-sm text-red-700">{{ $message }}</p>@enderror
                </div>

                <div>
                    <label for="requirements" class="mb-1.5 block text-sm font-semibold">Profil et compétences recherchés</label>
                    <textarea id="requirements" name="requirements" rows="4" maxlength="10000" placeholder="Formation, compétences, langues… (facultatif)"
                        class="w-full rounded-lg border border-slate-300 px-3 py-2.5 outline-none focus:border-blue-600 focus:ring-2 focus:ring-blue-100">{{ old('requirements') }}</textarea>
                    @error('requirements')<p class="mt-1 text-sm text-red-700">{{ $message }}</p>@enderror
                </div>

                <div class="grid gap-5 sm:grid-cols-2">
                    <div>
                        <label for="location" class="mb-1.5 block text-sm font-semibold">Lieu du stage <span class="text-red-600">*</span></label>
                        <input id="location" name="location" value="{{ old('location') }}" required maxlength="255" placeholder="Ville ou région"
                            class="w-full rounded-lg border border-slate-300 px-3 py-2.5 outline-none focus:border-blue-600 focus:ring-2 focus:ring-blue-100">
                        @error('location')<p class="mt-1 text-sm text-red-700">{{ $message }}</p>@enderror
                    </div>
                    <div>
                        <label for="internship_type" class="mb-1.5 block text-sm font-semibold">Type de stage <span class="text-red-600">*</span></label>
                        <select id="internship_type" name="internship_type" required class="w-full rounded-lg border border-slate-300 bg-white px-3 py-2.5 focus:border-blue-600 focus:ring-2 focus:ring-blue-100">
                            <option value="">Sélectionner un type</option>
                            @foreach ($internshipTypes as $type)
                                <option value="{{ $type }}" @selected(old('internship_type') === $type)>{{ $type }}</option>
                            @endforeach
                        </select>
                        @error('internship_type')<p class="mt-1 text-sm text-red-700">{{ $message }}</p>@enderror
                    </div>
                </div>

                <div class="grid gap-5 sm:grid-cols-3">
                    <div>
                        <label for="duration" class="mb-1.5 block text-sm font-semibold">Durée <span class="text-red-600">*</span></label>
                        <input id="duration" name="duration" value="{{ old('duration') }}" required maxlength="100" placeholder="Ex. 3 mois"
                            class="w-full rounded-lg border border-slate-300 px-3 py-2.5 outline-none focus:border-blue-600 focus:ring-2 focus:ring-blue-100">
                        @error('duration')<p class="mt-1 text-sm text-red-700">{{ $message }}</p>@enderror
                    </div>
                    <div>
                        <label for="start_date" class="mb-1.5 block text-sm font-semibold">Date de début prévue</label>
                        <input id="start_date" name="start_date" type="date" value="{{ old('start_date') }}" min="{{ today()->toDateString() }}"
                            class="w-full rounded-lg border border-slate-300 px-3 py-2.5 outline-none focus:border-blue-600 focus:ring-2 focus:ring-blue-100">
                        @error('start_date')<p class="mt-1 text-sm text-red-700">{{ $message }}</p>@enderror
                    </div>
                    <div>
                        <label for="deadline" class="mb-1.5 block text-sm font-semibold">Date limite <span class="text-red-600">*</span></label>
                        <input id="deadline" name="deadline" type="date" value="{{ old('deadline') }}" min="{{ today()->toDateString() }}" required
                            class="w-full rounded-lg border border-slate-300 px-3 py-2.5 outline-none focus:border-blue-600 focus:ring-2 focus:ring-blue-100">
                        @error('deadline')<p class="mt-1 text-sm text-red-700">{{ $message }}</p>@enderror
                    </div>
                </div>

                <div class="flex flex-col-reverse gap-3 border-t border-slate-100 pt-5 sm:flex-row sm:justify-end">
                    <a href="{{ route('company.internships.index') }}" class="rounded-lg border border-slate-300 px-5 py-3 text-center font-semibold text-slate-700 hover:bg-slate-50">Annuler</a>
                    <button type="submit" class="rounded-lg bg-blue-700 px-5 py-3 font-semibold text-white hover:bg-blue-800">Publier l’offre</button>
                </div>
            </form>
        </section>
    </div>
@endsection
