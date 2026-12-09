@extends(auth()->user()?->isPlatformAdministrator() ? 'layouts.superadmin' : 'layouts.app')

@section('title', ($user->exists ? __('Edit user') : __('Add user')) . ' | CaissePro')
@section('page-title', $user->exists ? __('Edit user') : __('Add user'))
@section('page-description', __('Manage account details, role, access, and password.'))

@php
    $isPlatformAdministrator = auth()->user()?->isPlatformAdministrator() ?? false;
    $userIndexRoute = $isPlatformAdministrator ? 'admin.utilisateurs.index' : 'utilisateurs.index';
    $userStoreRoute = $isPlatformAdministrator ? 'admin.utilisateurs.store' : 'utilisateurs.store';
    $userUpdateRoute = $isPlatformAdministrator ? 'admin.utilisateurs.update' : 'utilisateurs.update';
    $roleLabels = [
        'super_admin' => 'Super administrateur',
        'superviseur' => 'Superviseur',
        'admin_systeme' => 'Administrateur système',
        'administrateur' => 'Administrateur',
        'gerant' => 'Gérant',
        'caissier' => 'Caissier',
    ];
@endphp

@section('content')
<div class="mx-auto max-w-4xl space-y-6">
    @if($isPlatformAdministrator)
        <div>
            <a href="{{ route('admin.utilisateurs.index') }}" class="inline-flex items-center gap-2 text-sm font-semibold text-slate-500 transition hover:text-blue-700">
                <svg aria-hidden="true" class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="m15 18-6-6 6-6"/></svg>
                {{ __('Comptes système') }}
            </a>
            <div class="mt-4">
                <p class="text-xs font-bold uppercase tracking-[0.16em] text-blue-700">{{ __('Administration de la plateforme') }}</p>
                <h1 class="mt-1 text-2xl font-bold tracking-tight text-slate-900 sm:text-3xl">{{ $user->exists ? 'Modifier un compte système' : 'Ajouter un compte système' }}</h1>
                <p class="mt-2 text-sm text-slate-500">{{ $user->exists ? $user->name . ' · ' . $user->email : 'Créez un accès pour un superviseur ou un administrateur.' }}</p>
            </div>
        </div>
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

    <form method="POST" action="{{ $user->exists ? route($userUpdateRoute, $user) : route($userStoreRoute) }}" class="overflow-hidden rounded-2xl border border-slate-200/80 bg-white shadow-sm" autocomplete="off">
        @csrf
        @if($user->exists)
            @method('PUT')
        @endif

        <div class="border-b border-slate-100 px-5 py-5 sm:px-7">
            <h2 class="text-base font-bold text-slate-900">{{ __('Informations du compte') }}</h2>
            <p class="mt-1 text-sm text-slate-500">{{ __('Renseignez l’identité, le rôle et les droits d’accès.') }}</p>
        </div>

        <div class="grid gap-5 p-5 sm:grid-cols-2 sm:p-7">
            <div>
                <label for="name" class="mb-1.5 block text-sm font-semibold text-slate-700">{{ __('Nom complet') }} <span class="text-rose-600">*</span></label>
                <input id="name" name="name" value="{{ old('name', $user->name) }}" required maxlength="255" autocomplete="name" class="w-full rounded-xl border border-slate-300 bg-white px-3.5 py-2.5 text-sm shadow-sm focus:border-blue-500 focus:outline-none focus:ring-4 focus:ring-blue-500/10 @error('name') border-rose-400 @enderror">
                @error('name')<p class="mt-1.5 text-xs font-medium text-rose-700">{{ $message }}</p>@enderror
            </div>
            <div>
                <label for="email" class="mb-1.5 block text-sm font-semibold text-slate-700">{{ __('Adresse e-mail') }} <span class="text-rose-600">*</span></label>
                <input id="email" type="email" name="email" value="{{ old('email', $user->email) }}" required maxlength="255" autocomplete="off" class="w-full rounded-xl border border-slate-300 bg-white px-3.5 py-2.5 text-sm shadow-sm focus:border-blue-500 focus:outline-none focus:ring-4 focus:ring-blue-500/10 @error('email') border-rose-400 @enderror">
                @error('email')<p class="mt-1.5 text-xs font-medium text-rose-700">{{ $message }}</p>@enderror
            </div>
            <div>
                <label for="role" class="mb-1.5 block text-sm font-semibold text-slate-700">{{ __('Rôle') }} <span class="text-rose-600">*</span></label>
                <select id="role" name="role" required class="w-full rounded-xl border border-slate-300 bg-white px-3.5 py-2.5 text-sm shadow-sm focus:border-blue-500 focus:outline-none focus:ring-4 focus:ring-blue-500/10 @error('role') border-rose-400 @enderror">
                    @foreach($roles as $role)
                        <option value="{{ $role }}" @selected(old('role', $user->role) === $role)>{{ $roleLabels[$role] ?? ucfirst(str_replace('_', ' ', $role)) }}</option>
                    @endforeach
                </select>
                @error('role')<p class="mt-1.5 text-xs font-medium text-rose-700">{{ $message }}</p>@enderror
            </div>
            <div>
                <span class="mb-1.5 block text-sm font-semibold text-slate-700">{{ __('Accès au système') }}</span>
                <input type="hidden" name="is_active" value="0">
                <label class="flex min-h-11 items-center gap-3 rounded-xl border border-slate-300 px-3.5 py-2.5 transition hover:bg-slate-50">
                    <input type="checkbox" name="is_active" value="1" @checked((bool) old('is_active', $user->is_active)) class="rounded border-slate-300 text-blue-700 focus:ring-blue-600">
                    <span class="text-sm font-medium text-slate-700">{{ __('Compte actif') }}</span>
                </label>
                @error('is_active')<p class="mt-1.5 text-xs font-medium text-rose-700">{{ $message }}</p>@enderror
            </div>
        </div>

        <div class="border-t border-slate-100 px-5 py-5 sm:px-7">
            <div class="rounded-2xl border border-amber-200 bg-amber-50/70 p-5">
                <h2 class="text-sm font-bold text-amber-950">{{ $user->exists ? 'Réinitialiser le mot de passe (facultatif)' : 'Mot de passe initial' }}</h2>
                <p class="mt-1 text-sm leading-5 text-amber-800">{{ __('Au moins 8 caractères.') }} {{ $user->exists ? 'Laissez ces champs vides pour conserver le mot de passe actuel.' : 'L’utilisateur devra le modifier à sa première connexion.' }}</p>
                <div class="mt-4 grid gap-4 sm:grid-cols-2">
                    <div>
                        <label for="password" class="mb-1.5 block text-sm font-semibold text-slate-700">{{ $user->exists ? 'Nouveau mot de passe' : 'Mot de passe' }} @unless($user->exists)<span class="text-rose-600">*</span>@endunless</label>
                        <input id="password" type="password" name="password" @required(!$user->exists) minlength="8" autocomplete="new-password" class="w-full rounded-xl border border-slate-300 bg-white px-3.5 py-2.5 text-sm shadow-sm focus:border-blue-500 focus:outline-none focus:ring-4 focus:ring-blue-500/10 @error('password') border-rose-400 @enderror">
                        @error('password')<p class="mt-1.5 text-xs font-medium text-rose-700">{{ $message }}</p>@enderror
                    </div>
                    <div>
                        <label for="password_confirmation" class="mb-1.5 block text-sm font-semibold text-slate-700">{{ __('Confirmer le mot de passe') }}</label>
                        <input id="password_confirmation" type="password" name="password_confirmation" @required(!$user->exists) minlength="8" autocomplete="new-password" class="w-full rounded-xl border border-slate-300 bg-white px-3.5 py-2.5 text-sm shadow-sm focus:border-blue-500 focus:outline-none focus:ring-4 focus:ring-blue-500/10">
                    </div>
                </div>
            </div>
        </div>

        <div class="flex flex-col-reverse gap-3 border-t border-slate-100 bg-slate-50/70 px-5 py-4 sm:flex-row sm:justify-end sm:px-7">
            <a href="{{ route($userIndexRoute) }}" class="inline-flex items-center justify-center rounded-xl border border-slate-300 bg-white px-5 py-2.5 text-sm font-semibold text-slate-700 transition hover:bg-slate-50 focus:outline-none focus:ring-2 focus:ring-blue-600">
                {{ __('Annuler') }}
            </a>
            <button type="submit" class="inline-flex items-center justify-center gap-2 rounded-xl bg-blue-700 px-5 py-2.5 text-sm font-semibold text-white shadow-sm transition hover:bg-blue-800 focus:outline-none focus:ring-2 focus:ring-blue-600 focus:ring-offset-2">
                <svg aria-hidden="true" class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="m5 12 4 4L19 6"/></svg>
                {{ __('Enregistrer') }}
            </button>
        </div>
    </form>
</div>
@endsection
