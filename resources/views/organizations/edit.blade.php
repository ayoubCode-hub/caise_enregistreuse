@extends('layouts.superadmin')

@section('title', 'Modifier ' . $organization->name . ' | CaissePro')

@section('content')
<div class="mx-auto max-w-5xl space-y-6 px-4 py-6 sm:px-6 lg:px-8 lg:py-9">
    <div>
        <a href="{{ route('admin.organizations.show', $organization) }}" class="inline-flex items-center gap-2 text-sm font-semibold text-slate-500 transition hover:text-blue-700">
            <svg aria-hidden="true" class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="m15 18-6-6 6-6"/></svg>
            {{ __('Fiche de l’organisation') }}
        </a>
        <div class="mt-4">
            <p class="text-xs font-bold uppercase tracking-[0.16em] text-blue-700">{{ __('Paramètres de l’espace client') }}</p>
            <h1 class="mt-1 text-2xl font-bold tracking-tight text-slate-900 sm:text-3xl">{{ __('Modifier l’organisation') }}</h1>
            <p class="mt-2 text-sm text-slate-500">{{ $organization->name }} <span class="text-slate-300">·</span> {{ $organization->slug }}</p>
        </div>
    </div>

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

    <form action="{{ route('admin.organizations.update', $organization) }}" method="POST" class="space-y-6">
        @csrf
        @method('PUT')
        <section aria-labelledby="edit-organization-information-heading" class="overflow-hidden rounded-2xl border border-slate-200/80 bg-white shadow-sm">
            <div class="border-b border-slate-100 px-5 py-5 sm:px-7">
                <h2 id="edit-organization-information-heading" class="text-base font-bold text-slate-900">{{ __('Coordonnées et formule') }}</h2>
                <p class="mt-1 text-sm text-slate-500">{{ __('Les limites d’utilisateurs et de terminaux suivent la formule sélectionnée.') }}</p>
            </div>
            <div class="grid gap-5 p-5 sm:grid-cols-2 sm:p-7">
                <div>
                    <label for="name" class="mb-1.5 block text-sm font-semibold text-slate-700">{{ __('Nom de l’organisation') }} <span class="text-rose-600">*</span></label>
                    <input id="name" type="text" name="name" value="{{ old('name', $organization->name) }}" required maxlength="255" autocomplete="organization" class="w-full rounded-xl border border-slate-300 bg-white px-3.5 py-2.5 text-sm shadow-sm focus:border-blue-500 focus:ring-4 focus:ring-blue-500/10 @error('name') border-rose-400 @enderror">
                    @error('name')<p class="mt-1.5 text-xs font-medium text-rose-700">{{ $message }}</p>@enderror
                </div>
                <div>
                    <label for="email" class="mb-1.5 block text-sm font-semibold text-slate-700">{{ __('E-mail') }} <span class="text-rose-600">*</span></label>
                    <input id="email" type="email" name="email" value="{{ old('email', $organization->email) }}" required maxlength="255" autocomplete="email" class="w-full rounded-xl border border-slate-300 bg-white px-3.5 py-2.5 text-sm shadow-sm focus:border-blue-500 focus:ring-4 focus:ring-blue-500/10 @error('email') border-rose-400 @enderror">
                    @error('email')<p class="mt-1.5 text-xs font-medium text-rose-700">{{ $message }}</p>@enderror
                </div>
                <div>
                    <label for="phone" class="mb-1.5 block text-sm font-semibold text-slate-700">{{ __('Téléphone') }}</label>
                    <input id="phone" type="tel" name="phone" value="{{ old('phone', $organization->phone) }}" maxlength="20" autocomplete="tel" class="w-full rounded-xl border border-slate-300 bg-white px-3.5 py-2.5 text-sm shadow-sm focus:border-blue-500 focus:ring-4 focus:ring-blue-500/10 @error('phone') border-rose-400 @enderror">
                    @error('phone')<p class="mt-1.5 text-xs font-medium text-rose-700">{{ $message }}</p>@enderror
                </div>
                <div>
                    <label for="city" class="mb-1.5 block text-sm font-semibold text-slate-700">{{ __('Ville') }}</label>
                    <input id="city" type="text" name="city" value="{{ old('city', $organization->city) }}" maxlength="100" autocomplete="address-level2" class="w-full rounded-xl border border-slate-300 bg-white px-3.5 py-2.5 text-sm shadow-sm focus:border-blue-500 focus:ring-4 focus:ring-blue-500/10 @error('city') border-rose-400 @enderror">
                    @error('city')<p class="mt-1.5 text-xs font-medium text-rose-700">{{ $message }}</p>@enderror
                </div>
                <div class="sm:col-span-2">
                    <label for="address" class="mb-1.5 block text-sm font-semibold text-slate-700">{{ __('Adresse') }}</label>
                    <input id="address" type="text" name="address" value="{{ old('address', $organization->address) }}" maxlength="255" autocomplete="street-address" class="w-full rounded-xl border border-slate-300 bg-white px-3.5 py-2.5 text-sm shadow-sm focus:border-blue-500 focus:ring-4 focus:ring-blue-500/10 @error('address') border-rose-400 @enderror">
                    @error('address')<p class="mt-1.5 text-xs font-medium text-rose-700">{{ $message }}</p>@enderror
                </div>
                <div>
                    <label for="country" class="mb-1.5 block text-sm font-semibold text-slate-700">{{ __('Pays') }}</label>
                    <input id="country" type="text" name="country" value="{{ old('country', $organization->country) }}" maxlength="100" autocomplete="country-name" class="w-full rounded-xl border border-slate-300 bg-white px-3.5 py-2.5 text-sm shadow-sm focus:border-blue-500 focus:ring-4 focus:ring-blue-500/10 @error('country') border-rose-400 @enderror">
                    @error('country')<p class="mt-1.5 text-xs font-medium text-rose-700">{{ $message }}</p>@enderror
                </div>
                <div>
                    <label for="plan" class="mb-1.5 block text-sm font-semibold text-slate-700">{{ __('Formule') }} <span class="text-rose-600">*</span></label>
                    <select id="plan" name="plan" required class="w-full rounded-xl border border-slate-300 bg-white px-3.5 py-2.5 text-sm shadow-sm focus:border-blue-500 focus:ring-4 focus:ring-blue-500/10 @error('plan') border-rose-400 @enderror">
                        <option value="trial" @selected(old('plan', $organization->plan) === 'trial')>{{ __('Essai gratuit') }}</option>
                        <option value="starter" @selected(old('plan', $organization->plan) === 'starter')>{{ __('Starter') }}</option>
                        <option value="pro" @selected(old('plan', $organization->plan) === 'pro')>{{ __('Pro') }}</option>
                        <option value="enterprise" @selected(old('plan', $organization->plan) === 'enterprise')>{{ __('Enterprise') }}</option>
                    </select>
                    @error('plan')<p class="mt-1.5 text-xs font-medium text-rose-700">{{ $message }}</p>@enderror
                </div>
                <div>
                    <label for="status" class="mb-1.5 block text-sm font-semibold text-slate-700">{{ __('Statut') }} <span class="text-rose-600">*</span></label>
                    <select id="status" name="status" required class="w-full rounded-xl border border-slate-300 bg-white px-3.5 py-2.5 text-sm shadow-sm focus:border-blue-500 focus:ring-4 focus:ring-blue-500/10 @error('status') border-rose-400 @enderror">
                        <option value="active" @selected(old('status', $organization->status) === 'active')>{{ __('Active') }}</option>
                        <option value="suspended" @selected(old('status', $organization->status) === 'suspended')>{{ __('Suspendue') }}</option>
                        <option value="cancelled" @selected(old('status', $organization->status) === 'cancelled')>{{ __('Annulée') }}</option>
                    </select>
                    @error('status')<p class="mt-1.5 text-xs font-medium text-rose-700">{{ $message }}</p>@enderror
                </div>
                <div>
                    <label for="primary_color" class="mb-1.5 block text-sm font-semibold text-slate-700">{{ __('Couleur principale') }}</label>
                    <div class="flex items-center gap-3">
                        <input id="primary_color" type="color" name="primary_color" value="{{ old('primary_color', $organization->primary_color ?: '#3b82f6') }}" class="h-11 w-14 cursor-pointer rounded-lg border border-slate-300 bg-white p-1">
                        <span class="text-xs text-slate-500">{{ __('Couleur de marque associée à l’organisation.') }}</span>
                    </div>
                    @error('primary_color')<p class="mt-1.5 text-xs font-medium text-rose-700">{{ $message }}</p>@enderror
                </div>
            </div>
        </section>

        <div class="flex flex-col-reverse gap-3 sm:flex-row sm:justify-end">
            <a href="{{ route('admin.organizations.show', $organization) }}" class="inline-flex items-center justify-center rounded-xl border border-slate-300 bg-white px-5 py-3 text-sm font-semibold text-slate-700 transition hover:bg-slate-50 focus:outline-none focus:ring-2 focus:ring-blue-600">{{ __('Annuler') }}</a>
            <button type="submit" class="inline-flex items-center justify-center gap-2 rounded-xl bg-blue-700 px-5 py-3 text-sm font-semibold text-white shadow-sm transition hover:bg-blue-800 focus:outline-none focus:ring-2 focus:ring-blue-600 focus:ring-offset-2">
                <svg aria-hidden="true" class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="m5 12 4 4L19 6"/></svg>
                {{ __('Enregistrer les modifications') }}
            </button>
        </div>
    </form>
</div>
@endsection
