@extends('layouts.superadmin')

@section('title', 'Créer une organisation | CaissePro')

@section('content')
<div class="mx-auto max-w-5xl space-y-6 px-4 py-6 sm:px-6 lg:px-8 lg:py-9">
    <div>
        <a href="{{ route('admin.organizations.index') }}" class="inline-flex items-center gap-2 text-sm font-semibold text-slate-500 transition hover:text-blue-700">
            <svg aria-hidden="true" class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="m15 18-6-6 6-6"/></svg>
            {{ __('Organisations') }}
        </a>
        <div class="mt-4">
            <p class="text-xs font-bold uppercase tracking-[0.16em] text-blue-700">{{ __('Nouvel espace client') }}</p>
            <h1 class="mt-1 text-2xl font-bold tracking-tight text-slate-900 sm:text-3xl">{{ __('Créer une organisation') }}</h1>
            <p class="mt-2 text-sm text-slate-500">{{ __('Configurez l’espace et son compte administrateur principal.') }}</p>
        </div>
    </div>

    @if(session('error'))
        <div role="alert" class="rounded-xl border border-rose-200 bg-rose-50 px-4 py-3 text-sm text-rose-800">{{ session('error') }}</div>
    @endif
    @if($errors->any())
        <div role="alert" class="rounded-xl border border-rose-200 bg-rose-50 px-4 py-3 text-sm text-rose-800">
            <p class="font-semibold">{{ __('Vérifiez les informations suivantes :') }}</p>
            <ul class="mt-2 list-inside list-disc space-y-1">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('admin.organizations.store') }}" method="POST" class="space-y-6">
        @csrf
        <section aria-labelledby="organization-information-heading" class="overflow-hidden rounded-2xl border border-slate-200/80 bg-white shadow-sm">
            <div class="border-b border-slate-100 px-5 py-5 sm:px-7">
                <h2 id="organization-information-heading" class="text-base font-bold text-slate-900">{{ __('Informations de l’organisation') }}</h2>
                <p class="mt-1 text-sm text-slate-500">{{ __('Identité et coordonnées utilisées pour cet espace client.') }}</p>
            </div>
            <div class="grid gap-5 p-5 sm:grid-cols-2 sm:p-7">
                <div>
                    <label for="name" class="mb-1.5 block text-sm font-semibold text-slate-700">{{ __('Nom de l’organisation') }} <span class="text-rose-600">*</span></label>
                    <input id="name" type="text" name="name" value="{{ old('name') }}" required maxlength="255" autocomplete="organization" aria-describedby="name-error" class="w-full rounded-xl border border-slate-300 bg-white px-3.5 py-2.5 text-sm shadow-sm focus:border-blue-500 focus:ring-4 focus:ring-blue-500/10 @error('name') border-rose-400 @enderror">
                    @error('name')<p id="name-error" class="mt-1.5 text-xs font-medium text-rose-700">{{ $message }}</p>@enderror
                </div>
                <div>
                    <label for="slug" class="mb-1.5 block text-sm font-semibold text-slate-700">Identifiant unique (slug) <span class="text-rose-600">*</span></label>
                    <input id="slug" type="text" name="slug" value="{{ old('slug') }}" required maxlength="255" aria-describedby="slug-help slug-error" class="w-full rounded-xl border border-slate-300 bg-white px-3.5 py-2.5 text-sm shadow-sm focus:border-blue-500 focus:ring-4 focus:ring-blue-500/10 @error('slug') border-rose-400 @enderror">
                    <p id="slug-help" class="mt-1.5 text-xs text-slate-500">{{ __('Utilisé pour identifier la base de données de l’organisation.') }}</p>
                    @error('slug')<p id="slug-error" class="mt-1.5 text-xs font-medium text-rose-700">{{ $message }}</p>@enderror
                </div>
                <div>
                    <label for="email" class="mb-1.5 block text-sm font-semibold text-slate-700">{{ __('E-mail de l’organisation') }} <span class="text-rose-600">*</span></label>
                    <input id="email" type="email" name="email" value="{{ old('email') }}" required maxlength="255" autocomplete="email" class="w-full rounded-xl border border-slate-300 bg-white px-3.5 py-2.5 text-sm shadow-sm focus:border-blue-500 focus:ring-4 focus:ring-blue-500/10 @error('email') border-rose-400 @enderror">
                    @error('email')<p class="mt-1.5 text-xs font-medium text-rose-700">{{ $message }}</p>@enderror
                </div>
                <div>
                    <label for="phone" class="mb-1.5 block text-sm font-semibold text-slate-700">{{ __('Téléphone') }}</label>
                    <input id="phone" type="tel" name="phone" value="{{ old('phone') }}" maxlength="20" autocomplete="tel" class="w-full rounded-xl border border-slate-300 bg-white px-3.5 py-2.5 text-sm shadow-sm focus:border-blue-500 focus:ring-4 focus:ring-blue-500/10 @error('phone') border-rose-400 @enderror">
                    @error('phone')<p class="mt-1.5 text-xs font-medium text-rose-700">{{ $message }}</p>@enderror
                </div>
                <div class="sm:col-span-2">
                    <label for="address" class="mb-1.5 block text-sm font-semibold text-slate-700">{{ __('Adresse') }}</label>
                    <input id="address" type="text" name="address" value="{{ old('address') }}" maxlength="255" autocomplete="street-address" class="w-full rounded-xl border border-slate-300 bg-white px-3.5 py-2.5 text-sm shadow-sm focus:border-blue-500 focus:ring-4 focus:ring-blue-500/10 @error('address') border-rose-400 @enderror">
                    @error('address')<p class="mt-1.5 text-xs font-medium text-rose-700">{{ $message }}</p>@enderror
                </div>
                <div>
                    <label for="city" class="mb-1.5 block text-sm font-semibold text-slate-700">{{ __('Ville') }}</label>
                    <input id="city" type="text" name="city" value="{{ old('city') }}" maxlength="100" autocomplete="address-level2" class="w-full rounded-xl border border-slate-300 bg-white px-3.5 py-2.5 text-sm shadow-sm focus:border-blue-500 focus:ring-4 focus:ring-blue-500/10 @error('city') border-rose-400 @enderror">
                    @error('city')<p class="mt-1.5 text-xs font-medium text-rose-700">{{ $message }}</p>@enderror
                </div>
                <div>
                    <label for="country" class="mb-1.5 block text-sm font-semibold text-slate-700">{{ __('Pays') }}</label>
                    <input id="country" type="text" name="country" value="{{ old('country', 'Maroc') }}" maxlength="100" autocomplete="country-name" class="w-full rounded-xl border border-slate-300 bg-white px-3.5 py-2.5 text-sm shadow-sm focus:border-blue-500 focus:ring-4 focus:ring-blue-500/10 @error('country') border-rose-400 @enderror">
                    @error('country')<p class="mt-1.5 text-xs font-medium text-rose-700">{{ $message }}</p>@enderror
                </div>
                <div class="sm:col-span-2">
                    <label for="plan" class="mb-1.5 block text-sm font-semibold text-slate-700">{{ __('Formule d’abonnement') }} <span class="text-rose-600">*</span></label>
                    <select id="plan" name="plan" required class="w-full rounded-xl border border-slate-300 bg-white px-3.5 py-2.5 text-sm shadow-sm focus:border-blue-500 focus:ring-4 focus:ring-blue-500/10 @error('plan') border-rose-400 @enderror">
                        <option value="trial" @selected(old('plan', 'trial') === 'trial')>{{ __('Essai gratuit — 14 jours, 2 utilisateurs et 1 terminal') }}</option>
                        <option value="starter" @selected(old('plan') === 'starter')>{{ __('Starter — 2 utilisateurs et 1 terminal') }}</option>
                        <option value="pro" @selected(old('plan') === 'pro')>{{ __('Pro — 5 utilisateurs et 3 terminaux') }}</option>
                        <option value="enterprise" @selected(old('plan') === 'enterprise')>{{ __('Enterprise — utilisateurs et terminaux illimités') }}</option>
                    </select>
                    @error('plan')<p class="mt-1.5 text-xs font-medium text-rose-700">{{ $message }}</p>@enderror
                </div>
            </div>
        </section>

        <section aria-labelledby="administrator-heading" class="overflow-hidden rounded-2xl border border-slate-200/80 bg-white shadow-sm">
            <div class="border-b border-slate-100 px-5 py-5 sm:px-7">
                <h2 id="administrator-heading" class="text-base font-bold text-slate-900">{{ __('Administrateur principal') }}</h2>
                <p class="mt-1 text-sm text-slate-500">{{ __('Un compte administrateur sera créé dans la base de données de cette organisation.') }}</p>
            </div>
            <div class="grid gap-5 p-5 sm:grid-cols-2 sm:p-7">
                <div>
                    <label for="admin_name" class="mb-1.5 block text-sm font-semibold text-slate-700">{{ __('Nom complet') }} <span class="text-rose-600">*</span></label>
                    <input id="admin_name" type="text" name="admin_name" value="{{ old('admin_name') }}" required maxlength="255" autocomplete="name" class="w-full rounded-xl border border-slate-300 bg-white px-3.5 py-2.5 text-sm shadow-sm focus:border-blue-500 focus:ring-4 focus:ring-blue-500/10 @error('admin_name') border-rose-400 @enderror">
                    @error('admin_name')<p class="mt-1.5 text-xs font-medium text-rose-700">{{ $message }}</p>@enderror
                </div>
                <div>
                    <label for="admin_email" class="mb-1.5 block text-sm font-semibold text-slate-700">{{ __('E-mail de connexion') }} <span class="text-rose-600">*</span></label>
                    <input id="admin_email" type="email" name="admin_email" value="{{ old('admin_email') }}" required maxlength="255" autocomplete="email" class="w-full rounded-xl border border-slate-300 bg-white px-3.5 py-2.5 text-sm shadow-sm focus:border-blue-500 focus:ring-4 focus:ring-blue-500/10 @error('admin_email') border-rose-400 @enderror">
                    @error('admin_email')<p class="mt-1.5 text-xs font-medium text-rose-700">{{ $message }}</p>@enderror
                </div>
                <div class="sm:col-span-2">
                    <label for="admin_password" class="mb-1.5 block text-sm font-semibold text-slate-700">{{ __('Mot de passe temporaire') }} <span class="text-rose-600">*</span></label>
                    <input id="admin_password" type="password" name="admin_password" required minlength="16" autocomplete="new-password" aria-describedby="admin-password-help" class="w-full rounded-xl border border-slate-300 bg-white px-3.5 py-2.5 text-sm shadow-sm focus:border-blue-500 focus:ring-4 focus:ring-blue-500/10 @error('admin_password') border-rose-400 @enderror">
                    <p id="admin-password-help" class="mt-1.5 text-xs text-slate-500">{{ __('16 caractères minimum. L’administrateur devra le modifier à sa première connexion.') }}</p>
                    @error('admin_password')<p class="mt-1.5 text-xs font-medium text-rose-700">{{ $message }}</p>@enderror
                </div>
            </div>
        </section>

        <div class="flex flex-col-reverse gap-3 sm:flex-row sm:justify-end">
            <a href="{{ route('admin.organizations.index') }}" class="inline-flex items-center justify-center rounded-xl border border-slate-300 bg-white px-5 py-3 text-sm font-semibold text-slate-700 transition hover:bg-slate-50 focus:outline-none focus:ring-2 focus:ring-blue-600">{{ __('Annuler') }}</a>
            <button type="submit" class="inline-flex items-center justify-center gap-2 rounded-xl bg-blue-700 px-5 py-3 text-sm font-semibold text-white shadow-sm transition hover:bg-blue-800 focus:outline-none focus:ring-2 focus:ring-blue-600 focus:ring-offset-2">
                <svg aria-hidden="true" class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 5v14m-7-7h14"/></svg>
                {{ __('Créer l’organisation') }}
            </button>
        </div>
    </form>
</div>
@endsection
