@extends('layouts.app')

@section('title', __('Open register session'))
@section('page-title', __('Open register session'))
@section('page-description', __('Start a new register session'))

@section('content')
<div class="max-w-xl mx-auto">
    <div class="bg-white rounded-xl shadow-sm p-6">
        <form action="{{ route('caisse-sessions.store') }}" method="POST">
            @csrf

            <div class="space-y-6">
                <div>
                    <label for="terminal_id" class="block text-sm font-medium text-gray-700 mb-2">{{ __('Terminal') }}</label>
                    <select id="terminal_id" name="terminal_id" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                        <option value="">{{ __('Aucun terminal') }}</option>
                        @foreach($terminals as $terminal)
                            <option value="{{ $terminal->id }}" @selected(old('terminal_id') == $terminal->id)>{{ $terminal->nom }}</option>
                        @endforeach
                    </select>
                    @error('terminal_id')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Fond initial -->
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Fond initial ( DH) *</label>
                    <input type="number" name="fond_initial" value="{{ old('fond_initial') }}" step="0.01" min="0" required class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent text-2xl text-center font-bold">
                    <p class="text-sm text-gray-500 mt-1">{{ __('Montant d\'espèces au démarrage de la caisse') }}</p>
                    @error('fond_initial')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Notes -->
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">{{ __('Notes') }}</label>
                    <textarea name="notes" rows="3" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent" placeholder="{{ __('Informations supplémentaires sur cette session...') }}"></textarea>
                </div>
            </div>

            <div class="mt-6 flex items-center justify-end space-x-4">
                <a href="{{ route('caisse-sessions.index') }}" class="px-4 py-2 border border-gray-300 rounded-lg text-gray-700 hover:bg-gray-50 transition-colors">
                    {{ __('Annuler') }}
                </a>
                <button type="submit" class="px-6 py-2 bg-green-600 hover:bg-green-700 text-white rounded-lg font-medium transition-colors">
                    {{ __('Ouvrir la caisse') }}
                </button>
            </div>
        </form>
    </div>
</div>
@endsection