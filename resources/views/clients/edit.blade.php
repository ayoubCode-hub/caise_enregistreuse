@extends('layouts.app')

@section('title', __('Edit customer'))

@section('page-title', __('Edit customer'))
@section('page-description', __('Update customer information'))

@section('content')
<div class="mx-auto max-w-3xl space-y-6">
    <section aria-labelledby="customer-information-heading" class="overflow-hidden rounded-2xl border border-slate-200/80 bg-white shadow-sm">
        <div class="border-b border-slate-100 px-5 py-5 sm:px-6">
            <h2 id="customer-information-heading" class="text-base font-bold text-slate-900">{{ __('Informations du client') }}</h2>
            <p class="mt-1 text-sm text-slate-500">{{ __('Les champs marqués d’un astérisque sont obligatoires.') }}</p>
        </div>
        <form action="{{ route('clients.update', $client) }}" method="POST" class="p-5 sm:p-6">
            @csrf
            @method('PUT')

            <div class="grid grid-cols-1 gap-5 md:grid-cols-2">
                <div class="md:col-span-2">
                    <label for="nom" class="mb-1.5 block text-sm font-semibold text-slate-700">{{ __('Nom du client') }} <span class="text-rose-600">*</span></label>
                    <input id="nom" type="text" name="nom" value="{{ old('nom', $client->nom) }}" required class="w-full rounded-xl border border-slate-300 bg-white px-3.5 py-2.5 text-sm shadow-sm focus:border-blue-500 focus:outline-none focus:ring-4 focus:ring-blue-500/10 @error('nom') border-rose-400 @enderror">
                    @error('nom')<p class="mt-1 text-sm text-rose-600">{{ $message }}</p>@enderror
                </div>

                <div>
                    <label for="email" class="mb-1.5 block text-sm font-semibold text-slate-700">{{ __('Email') }}</label>
                    <input id="email" type="email" name="email" value="{{ old('email', $client->email) }}" class="w-full rounded-xl border border-slate-300 bg-white px-3.5 py-2.5 text-sm shadow-sm focus:border-blue-500 focus:outline-none focus:ring-4 focus:ring-blue-500/10 @error('email') border-rose-400 @enderror">
                    @error('email')<p class="mt-1 text-sm text-rose-600">{{ $message }}</p>@enderror
                </div>

                <div>
                    <label for="telephone" class="mb-1.5 block text-sm font-semibold text-slate-700">{{ __('Téléphone') }}</label>
                    <input id="telephone" type="tel" name="telephone" value="{{ old('telephone', $client->telephone) }}" class="w-full rounded-xl border border-slate-300 bg-white px-3.5 py-2.5 text-sm shadow-sm focus:border-blue-500 focus:outline-none focus:ring-4 focus:ring-blue-500/10 @error('telephone') border-rose-400 @enderror">
                    @error('telephone')<p class="mt-1 text-sm text-rose-600">{{ $message }}</p>@enderror
                </div>

                <div class="md:col-span-2">
                    <label for="adresse" class="mb-1.5 block text-sm font-semibold text-slate-700">{{ __('Adresse') }}</label>
                    <input id="adresse" type="text" name="adresse" value="{{ old('adresse', $client->adresse) }}" class="w-full rounded-xl border border-slate-300 bg-white px-3.5 py-2.5 text-sm shadow-sm focus:border-blue-500 focus:outline-none focus:ring-4 focus:ring-blue-500/10 @error('adresse') border-rose-400 @enderror">
                    @error('adresse')<p class="mt-1 text-sm text-rose-600">{{ $message }}</p>@enderror
                </div>

                <div>
                    <label for="numero_carte_fidelite" class="mb-1.5 block text-sm font-semibold text-slate-700">{{ __('Numéro de carte fidélité') }}</label>
                    <input id="numero_carte_fidelite" type="text" name="numero_carte_fidelite" value="{{ old('numero_carte_fidelite', $client->numero_carte_fidelite) }}" class="w-full rounded-xl border border-slate-300 bg-white px-3.5 py-2.5 text-sm shadow-sm focus:border-blue-500 focus:outline-none focus:ring-4 focus:ring-blue-500/10 @error('numero_carte_fidelite') border-rose-400 @enderror">
                    @error('numero_carte_fidelite')<p class="mt-1 text-sm text-rose-600">{{ $message }}</p>@enderror
                </div>

                <div>
                    <label for="plafond_credit" class="mb-1.5 block text-sm font-semibold text-slate-700">{{ __('Plafond de crédit (DH)') }}</label>
                    <input id="plafond_credit" type="number" name="plafond_credit" min="0" step="0.01" value="{{ old('plafond_credit', $client->plafond_credit) }}" placeholder="{{ __('Illimité si vide') }}" class="w-full rounded-xl border border-slate-300 bg-white px-3.5 py-2.5 text-sm shadow-sm focus:border-blue-500 focus:outline-none focus:ring-4 focus:ring-blue-500/10 @error('plafond_credit') border-rose-400 @enderror">
                    @error('plafond_credit')<p class="mt-1 text-sm text-rose-600">{{ $message }}</p>@enderror
                </div>

                <div>
                    <label for="is_active" class="mb-1.5 block text-sm font-semibold text-slate-700">{{ __('Statut') }}</label>
                    <label class="flex h-[46px] items-center gap-2.5 rounded-xl border border-slate-300 bg-white px-3.5 text-sm shadow-sm">
                        <input type="checkbox" name="is_active" value="1" {{ old('is_active', $client->is_active ? '1' : '0') ? 'checked' : '' }} class="h-4 w-4 rounded border-slate-300 text-blue-600 focus:ring-blue-500">
                        <span class="font-medium text-slate-700">{{ __('Client actif') }}</span>
                    </label>
                </div>

                <div class="md:col-span-2">
                    <label for="notes" class="mb-1.5 block text-sm font-semibold text-slate-700">{{ __('Notes') }}</label>
                    <textarea id="notes" name="notes" rows="3" class="w-full rounded-xl border border-slate-300 bg-white px-3.5 py-2.5 text-sm shadow-sm focus:border-blue-500 focus:outline-none focus:ring-4 focus:ring-blue-500/10 @error('notes') border-rose-400 @enderror">{{ old('notes', $client->notes) }}</textarea>
                    @error('notes')<p class="mt-1 text-sm text-rose-600">{{ $message }}</p>@enderror
                </div>
            </div>

            <div class="mt-6 flex flex-col-reverse gap-3 border-t border-slate-100 pt-5 sm:flex-row sm:items-center sm:justify-end">
                <a href="{{ route('clients.index') }}" class="inline-flex items-center justify-center rounded-xl border border-slate-300 bg-white px-5 py-3 text-sm font-semibold text-slate-700 transition hover:bg-slate-50 focus:outline-none focus:ring-2 focus:ring-blue-600">{{ __('Annuler') }}</a>
                <button type="submit" class="inline-flex items-center justify-center gap-2 rounded-xl bg-blue-700 px-5 py-3 text-sm font-semibold text-white shadow-sm transition hover:bg-blue-800 focus:outline-none focus:ring-2 focus:ring-blue-600 focus:ring-offset-2">
                    {{ __('Mettre à jour') }}
                </button>
            </div>
        </form>
    </section>
</div>
@endsection
