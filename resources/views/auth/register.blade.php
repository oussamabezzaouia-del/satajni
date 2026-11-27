@extends('layouts.auth')

@section('title', 'Créer un compte')

@section('content')
    <section class="rounded-2xl border border-slate-200 bg-white p-8 shadow-sm">
        <h1 class="text-2xl font-bold tracking-tight">Rejoignez StageConnect</h1>
        <p class="mt-2 text-sm text-slate-600">Créez un compte étudiant ou entreprise en quelques instants.</p>

        @if ($errors->any())
            <div class="mt-5 rounded-lg border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-700">
                <ul class="list-inside list-disc">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form method="POST" action="{{ route('register.store') }}" class="mt-6 space-y-4">
            @csrf
            <div>
                <label id="name-label" for="name" class="mb-1.5 block text-sm font-medium">Nom complet</label>
                <input id="name" name="name" value="{{ old('name') }}" required autocomplete="name"
                    class="w-full rounded-lg border border-slate-300 px-3 py-2.5 outline-none focus:border-blue-600 focus:ring-2 focus:ring-blue-100">
            </div>
            <div>
                <label id="email-label" for="email" class="mb-1.5 block text-sm font-medium">Adresse e-mail</label>
                <input id="email" name="email" type="email" value="{{ old('email') }}" required autocomplete="email"
                    class="w-full rounded-lg border border-slate-300 px-3 py-2.5 outline-none focus:border-blue-600 focus:ring-2 focus:ring-blue-100">
            </div>
            <div>
                <label for="role" class="mb-1.5 block text-sm font-medium">Je suis</label>
                <select id="role" name="role" required class="w-full rounded-lg border border-slate-300 bg-white px-3 py-2.5 focus:border-blue-600 focus:ring-2 focus:ring-blue-100">
                    <option value="student" @selected(old('role', 'student') === 'student')>Étudiant(e)</option>
                    <option value="company" @selected(old('role') === 'company')>Une entreprise</option>
                </select>
            </div>
            <div id="company-name-field" class="{{ old('role') === 'company' ? '' : 'hidden' }}">
                <label for="company_name" class="mb-1.5 block text-sm font-medium">Nom de l’entreprise</label>
                <input id="company_name" name="company_name" value="{{ old('company_name') }}"
                    class="w-full rounded-lg border border-slate-300 px-3 py-2.5 outline-none focus:border-blue-600 focus:ring-2 focus:ring-blue-100">
            </div>
            <div id="company-location-field" class="{{ old('role') === 'company' ? '' : 'hidden' }}">
                <label for="location" class="mb-1.5 block text-sm font-medium">Localisation de l’entreprise</label>
                <input id="location" name="location" value="{{ old('location') }}" autocomplete="street-address"
                    class="w-full rounded-lg border border-slate-300 px-3 py-2.5 outline-none focus:border-blue-600 focus:ring-2 focus:ring-blue-100">
            </div>
            <div id="company-phone-field" class="{{ old('role') === 'company' ? '' : 'hidden' }}">
                <label for="phone" class="mb-1.5 block text-sm font-medium">Téléphone du contact RH</label>
                <input id="phone" name="phone" type="tel" value="{{ old('phone') }}" autocomplete="tel"
                    class="w-full rounded-lg border border-slate-300 px-3 py-2.5 outline-none focus:border-blue-600 focus:ring-2 focus:ring-blue-100">
            </div>
            <div>
                <label for="password" class="mb-1.5 block text-sm font-medium">Mot de passe</label>
                <input id="password" name="password" type="password" required minlength="8" autocomplete="new-password"
                    class="w-full rounded-lg border border-slate-300 px-3 py-2.5 outline-none focus:border-blue-600 focus:ring-2 focus:ring-blue-100">
            </div>
            <div>
                <label for="password_confirmation" class="mb-1.5 block text-sm font-medium">Confirmer le mot de passe</label>
                <input id="password_confirmation" name="password_confirmation" type="password" required minlength="8" autocomplete="new-password"
                    class="w-full rounded-lg border border-slate-300 px-3 py-2.5 outline-none focus:border-blue-600 focus:ring-2 focus:ring-blue-100">
            </div>
            <button type="submit" class="w-full rounded-lg bg-blue-700 px-4 py-3 font-semibold text-white hover:bg-blue-800">Créer mon compte</button>
        </form>
        <p class="mt-6 text-center text-sm text-slate-600">Vous avez déjà un compte ?
            <a href="{{ route('login') }}" class="font-semibold text-blue-700 hover:text-blue-900">Connexion</a>
        </p>
    </section>
    <script>
        const roleField = document.getElementById('role');
        const companyNameField = document.getElementById('company-name-field');
        const companyNameInput = document.getElementById('company_name');
        const companyLocationField = document.getElementById('company-location-field');
        const companyLocationInput = document.getElementById('location');
        const companyPhoneField = document.getElementById('company-phone-field');
        const companyPhoneInput = document.getElementById('phone');
        const nameLabel = document.getElementById('name-label');
        const emailLabel = document.getElementById('email-label');

        function updateCompanyField() {
            const isCompany = roleField.value === 'company';
            companyNameField.classList.toggle('hidden', !isCompany);
            companyLocationField.classList.toggle('hidden', !isCompany);
            companyPhoneField.classList.toggle('hidden', !isCompany);
            companyNameInput.required = isCompany;
            companyLocationInput.required = isCompany;
            companyPhoneInput.required = isCompany;
            nameLabel.textContent = isCompany ? 'Nom complet du contact RH' : 'Nom complet';
            emailLabel.textContent = isCompany ? 'E-mail du contact RH' : 'Adresse e-mail';
        }

        roleField.addEventListener('change', updateCompanyField);
        updateCompanyField();
    </script>
@endsection
