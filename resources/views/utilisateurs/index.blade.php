@extends(auth()->user()?->isPlatformAdministrator() ? 'layouts.superadmin' : 'layouts.app')

@section('title', __('User management') . ' | CaissePro')
@section('page-title', __('User management'))
@section('page-description', __('Create accounts and manage roles, access, and passwords.'))

@php
    $isPlatformAdministrator = auth()->user()?->isPlatformAdministrator() ?? false;
    $userIndexRoute = $isPlatformAdministrator ? 'admin.utilisateurs.index' : 'utilisateurs.index';
    $userCreateRoute = $isPlatformAdministrator ? 'admin.utilisateurs.create' : 'utilisateurs.create';
    $userEditRoute = $isPlatformAdministrator ? 'admin.utilisateurs.edit' : 'utilisateurs.edit';
    $userDestroyRoute = $isPlatformAdministrator ? 'admin.utilisateurs.destroy' : 'utilisateurs.destroy';
@endphp

@section('content')
<div class="mx-auto max-w-[1480px] space-y-6">
    @if($isPlatformAdministrator)
        <header class="flex flex-col gap-5 rounded-2xl border border-slate-200/80 bg-white p-6 shadow-sm sm:flex-row sm:items-center sm:justify-between sm:p-8">
            <div>
                <p class="mb-2 text-xs font-bold uppercase tracking-[0.16em] text-blue-700">{{ __('Administration de la plateforme') }}</p>
                <h1 class="text-2xl font-bold tracking-tight text-slate-900 sm:text-3xl">{{ __('Gestion des comptes système') }}</h1>
                <p class="mt-2 max-w-2xl text-sm leading-6 text-slate-500">{{ __('Gérez les accès des superviseurs et administrateurs de la plateforme.') }}</p>
            </div>
            <a href="{{ route('admin.utilisateurs.create') }}" class="inline-flex shrink-0 items-center justify-center gap-2 rounded-xl bg-blue-700 px-5 py-3 text-sm font-semibold text-white shadow-sm transition hover:bg-blue-800 focus:outline-none focus:ring-2 focus:ring-blue-600 focus:ring-offset-2">
                <svg aria-hidden="true" class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 5v14m-7-7h14"/></svg>
                {{ __('Ajouter un compte système') }}
            </a>
        </header>
    @else
        <div class="flex justify-end">
            <a href="{{ route($userCreateRoute) }}" class="inline-flex items-center gap-2 rounded-xl bg-emerald-700 px-4 py-2.5 text-sm font-semibold text-white shadow-sm transition hover:bg-emerald-800 focus:outline-none focus:ring-2 focus:ring-emerald-600 focus:ring-offset-2">
                <svg aria-hidden="true" class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 5v14m-7-7h14"/></svg>
                {{ __('Add user') }}
            </a>
        </div>
    @endif

    <section aria-labelledby="users-list-heading" class="overflow-hidden rounded-2xl border border-slate-200/80 bg-white shadow-sm">
        <div class="flex flex-col gap-4 border-b border-slate-100 px-5 py-5 sm:flex-row sm:items-end sm:justify-between sm:px-6">
            <div>
                <h2 id="users-list-heading" class="text-base font-bold text-slate-900">{{ $isPlatformAdministrator ? 'Comptes système' : __('User management') }}</h2>
                <p class="mt-1 text-sm text-slate-500">{{ number_format($users->total(), 0, ',', ' ') }} compte(s) · {{ $perPage }} par page</p>
            </div>
            <form method="GET" action="{{ route($userIndexRoute) }}" class="flex w-full flex-col gap-2 sm:w-auto sm:flex-row">
                <label for="user-search" class="sr-only">{{ __('Rechercher un utilisateur') }}</label>
                <input id="user-search" type="search" name="q" value="{{ $search }}" placeholder="{{ __('Nom, e-mail ou rôle') }}" class="w-full rounded-xl border border-slate-300 bg-white px-3.5 py-2.5 text-sm shadow-sm focus:border-blue-500 focus:outline-none focus:ring-4 focus:ring-blue-500/10 sm:w-72">
                <label for="user-per-page" class="sr-only">{{ __('Comptes par page') }}</label>
                <select id="user-per-page" name="per_page" class="rounded-xl border border-slate-300 bg-white px-3 py-2.5 text-sm shadow-sm focus:border-blue-500 focus:outline-none focus:ring-4 focus:ring-blue-500/10">
                    @foreach([10, 25, 50, 100] as $pageSize)
                        <option value="{{ $pageSize }}" @selected($perPage === $pageSize)>{{ $pageSize }} {{ __('/ page') }}</option>
                    @endforeach
                </select>
                <button type="submit" class="rounded-xl bg-slate-900 px-4 py-2.5 text-sm font-semibold text-white transition hover:bg-slate-700 focus:outline-none focus:ring-2 focus:ring-slate-700 focus:ring-offset-2">{{ __('Rechercher') }}</button>
            </form>
        </div>

        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-slate-100">
                <thead class="bg-slate-50/80">
                    <tr>
                        <th scope="col" class="px-5 py-3 text-left text-xs font-semibold uppercase tracking-wide text-slate-500 sm:px-6">{{ __('Utilisateur') }}</th>
                        <th scope="col" class="px-5 py-3 text-left text-xs font-semibold uppercase tracking-wide text-slate-500 sm:px-6">{{ __('Rôle') }}</th>
                        <th scope="col" class="px-5 py-3 text-left text-xs font-semibold uppercase tracking-wide text-slate-500 sm:px-6">{{ __('Accès') }}</th>
                        <th scope="col" class="px-5 py-3 text-left text-xs font-semibold uppercase tracking-wide text-slate-500 sm:px-6">{{ __('Mot de passe') }}</th>
                        <th scope="col" class="px-5 py-3 text-right text-xs font-semibold uppercase tracking-wide text-slate-500 sm:px-6">{{ __('Actions') }}</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse($users as $user)
                        @php
                            $roleLabel = match ($user->role) {
                                'super_admin' => 'Super administrateur',
                                'superviseur' => 'Superviseur',
                                'admin_systeme' => 'Administrateur système',
                                'administrateur' => 'Administrateur',
                                'gerant' => 'Gérant',
                                'caissier' => 'Caissier',
                                default => ucfirst(str_replace('_', ' ', $user->role)),
                            };
                        @endphp
                        <tr class="transition hover:bg-slate-50/70">
                            <td class="whitespace-nowrap px-5 py-4 sm:px-6">
                                <div class="flex items-center gap-3">
                                    <span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl {{ $isPlatformAdministrator ? 'bg-blue-50 text-blue-700' : 'bg-emerald-50 text-emerald-700' }}">
                                        <svg aria-hidden="true" class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M16 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2m16 0v-2a4 4 0 0 0-3-3.87M15 3.13a4 4 0 0 1 0 7.75M12 7a4 4 0 1 1-8 0 4 4 0 0 1 8 0Z"/></svg>
                                    </span>
                                    <span>
                                        <span class="block text-sm font-semibold text-slate-800">{{ $user->name }}</span>
                                        <span class="mt-0.5 block text-xs text-slate-500">{{ $user->email }}</span>
                                    </span>
                                </div>
                            </td>
                            <td class="whitespace-nowrap px-5 py-4 sm:px-6">
                                <span class="inline-flex rounded-full px-2.5 py-1 text-xs font-semibold {{ $isPlatformAdministrator ? 'bg-blue-50 text-blue-700' : 'bg-slate-100 text-slate-700' }}">{{ $roleLabel }}</span>
                            </td>
                            <td class="whitespace-nowrap px-5 py-4 sm:px-6">
                                <span class="inline-flex items-center gap-1.5 rounded-full px-2.5 py-1 text-xs font-semibold {{ $user->is_active ? 'bg-emerald-50 text-emerald-700' : 'bg-slate-100 text-slate-600' }}">
                                    <span class="h-1.5 w-1.5 rounded-full {{ $user->is_active ? 'bg-emerald-500' : 'bg-slate-400' }}"></span>
                                    {{ $user->is_active ? 'Actif' : 'Désactivé' }}
                                </span>
                            </td>
                            <td class="whitespace-nowrap px-5 py-4 text-sm text-slate-500 sm:px-6">{{ $user->must_change_password ? 'À modifier à la prochaine connexion' : 'À jour' }}</td>
                            <td class="whitespace-nowrap px-5 py-4 text-right sm:px-6">
                                <a href="{{ route($userEditRoute, $user) }}" class="rounded-lg px-3 py-2 text-xs font-semibold text-blue-700 transition hover:bg-blue-50 hover:text-blue-900 focus:outline-none focus:ring-2 focus:ring-blue-600">{{ __('Modifier') }}</a>
                                @if(auth()->id() !== $user->id && $user->email !== 'admin@caisse.com')
                                    <form action="{{ route($userDestroyRoute, $user) }}" method="POST" class="inline" onsubmit="return confirm('Supprimer cet utilisateur ? Les comptes avec un historique doivent être désactivés.');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="rounded-lg px-3 py-2 text-xs font-semibold text-rose-700 transition hover:bg-rose-50 focus:outline-none focus:ring-2 focus:ring-rose-600">{{ __('Supprimer') }}</button>
                                    </form>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="px-6 py-16 text-center">
                                <span class="mx-auto mb-4 flex h-14 w-14 items-center justify-center rounded-2xl bg-slate-100 text-slate-400">
                                    <svg aria-hidden="true" class="h-7 w-7" viewBox="0 0 24 24" fill="none" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M16 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2m16 0v-2a4 4 0 0 0-3-3.87"/></svg>
                                </span>
                                <p class="text-sm font-semibold text-slate-800">{{ __('Aucun utilisateur trouvé') }}</p>
                                <p class="mt-1 text-sm text-slate-500">{{ __('Modifiez votre recherche ou ajoutez un compte.') }}</p>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if($users->hasPages())
            <div class="border-t border-slate-100 px-5 py-4 sm:px-6">{{ $users->links() }}</div>
        @endif
    </section>
</div>
@endsection
