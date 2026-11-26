@extends('layouts.app')

@section('title', __('Customer details'))

@section('page-title', __('Customer details'))
@section('page-description', __('Complete customer information'))

@section('content')
<div class="max-w-4xl mx-auto">
    <div class="bg-white rounded-xl shadow-sm">
        <div class="p-6 border-b border-gray-200">
            <div class="flex items-center justify-between">
                <h1 class="text-2xl font-bold text-gray-800">{{ $client->nom }}</h1>
                <div class="flex space-x-2">
                    <a href="{{ route('clients.edit', $client) }}" class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-lg font-medium flex items-center space-x-2 transition-colors">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path>
                        </svg>
                        <span>Modifier</span>
                    </a>
                    <a href="{{ route('clients.index') }}" class="bg-gray-200 hover:bg-gray-300 text-gray-800 px-4 py-2 rounded-lg font-medium transition-colors">
                        Retour
                    </a>
                </div>
            </div>
        </div>

        <div class="p-6">
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                <!-- Informations personnelles -->
                <div class="md:col-span-2 space-y-4">
                    <div>
                        <p class="text-sm text-gray-500">Email</p>
                        <p class="text-gray-800">{{ $client->email ?? 'Non renseigné' }}</p>
                    </div>

                    <div>
                        <p class="text-sm text-gray-500">Téléphone</p>
                        <p class="text-gray-800">{{ $client->telephone ?? 'Non renseigné' }}</p>
                    </div>

                    <div>
                        <p class="text-sm text-gray-500">Adresse</p>
                        <p class="text-gray-800">{{ $client->adresse ?? 'Non renseignée' }}</p>
                    </div>

                    <div>
                        <p class="text-sm text-gray-500">Numéro de carte fidélité</p>
                        <p class="text-gray-800 font-medium">{{ $client->numero_carte_fidelite ?? 'Non défini' }}</p>
                    </div>

                    <div>
                        <p class="text-sm text-gray-500">Date d'inscription</p>
                        <p class="text-gray-800">{{ $client->date_inscription ? $client->date_inscription->format('d/m/Y') : 'Non renseignée' }}</p>
                    </div>

                    @if($client->notes)
                        <div>
                            <p class="text-sm text-gray-500">Notes</p>
                            <p class="text-gray-800">{{ $client->notes }}</p>
                        </div>
                    @endif
                </div>

                <!-- Statistiques fidélité -->
                <div class="bg-purple-50 rounded-lg p-6">
                    <h3 class="text-lg font-semibold text-purple-800 mb-4">Fidélité</h3>
                    <div class="space-y-4">
                        <div>
                            <p class="text-sm text-purple-600">Points fidélité</p>
                            <p data-client-loyalty-points class="text-3xl font-bold text-purple-900">{{ $client->points_fidelite }}</p>
                        </div>
                        <div>
                            <p class="text-sm text-purple-600">Crédit disponible</p>
                            <p class="text-2xl font-bold text-purple-900">{{ number_format($client->credit, 2) }} DH</p>
                        </div>
                        <div>
                            <p class="text-sm text-purple-600">Statut</p>
                            @if($client->is_active)
                                <span class="px-3 py-1 inline-flex text-sm leading-5 font-semibold rounded-full bg-green-100 text-green-800">
                                    Actif
                                </span>
                            @else
                                <span class="px-3 py-1 inline-flex text-sm leading-5 font-semibold rounded-full bg-red-100 text-red-800">
                                    Inactif
                                </span>
                            @endif
                        </div>
                    </div>
                </div>
            </div>

            <!-- Actions rapides -->
            <div class="mt-8 pt-6 border-t border-gray-200">
                <h3 class="text-lg font-semibold text-gray-800 mb-4">Actions rapides</h3>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <form data-loyalty-form action="{{ route('clients.ajouter-points', $client) }}" method="POST" class="bg-green-50 p-4 rounded-lg">
                        @csrf
                        <div class="flex items-center space-x-4">
                            <input type="number" name="points" min="1" placeholder="Points" required class="flex-1 px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-500 focus:border-transparent">
                            <button type="submit" class="bg-green-600 hover:bg-green-700 text-white px-4 py-2 rounded-lg font-medium transition-colors">
                                Ajouter points
                            </button>
                        </div>
                    </form>

                    <form data-loyalty-form action="{{ route('clients.deduire-points', $client) }}" method="POST" class="bg-red-50 p-4 rounded-lg">
                        @csrf
                        <div class="flex items-center space-x-4">
                            <input type="number" name="points" min="1" placeholder="Points" required class="flex-1 px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-red-500 focus:border-transparent">
                            <button type="submit" class="bg-red-600 hover:bg-red-700 text-white px-4 py-2 rounded-lg font-medium transition-colors">
                                Déduire points
                            </button>
                        </div>
                    </form>

                    <form action="{{ route('clients.ajouter-credit', $client) }}" method="POST" class="bg-blue-50 p-4 rounded-lg">
                        @csrf
                        <div class="flex items-center space-x-4">
                            <input type="number" name="montant" step="0.01" min="0.01" placeholder="Montant ( DH)" required class="flex-1 px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                            <button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-lg font-medium transition-colors">
                                Ajouter crédit
                            </button>
                        </div>
                    </form>
                </div>
            </div>

            <!-- Historique des achats -->
            <div class="mt-8 pt-6 border-t border-gray-200">
                <h3 class="text-lg font-semibold text-gray-800 mb-4">Historique des achats</h3>
                @if($client->factures->count() > 0)
                    <div class="space-y-3">
                        @foreach($client->factures->take(5) as $facture)
                            <div class="flex items-center justify-between p-3 bg-gray-50 rounded-lg">
                                <div>
                                    <p class="font-medium text-gray-800">{{ $facture->numero_facture }}</p>
                                    <p class="text-sm text-gray-500">{{ $facture->created_at->format('d/m/Y H:i') }}</p>
                                </div>
                                <div class="text-right">
                                    <p class="font-bold text-blue-600">{{ number_format($facture->montant_net, 2) }} DH</p>
                                    <p class="text-xs text-gray-500">{{ $facture->statut }}</p>
                                </div>
                            </div>
                        @endforeach
                    </div>
                @else
                    <p class="text-gray-500 text-center py-4">Aucun achat enregistré</p>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    document.querySelectorAll('[data-loyalty-form]').forEach((form) => {
        form.addEventListener('submit', async (event) => {
            event.preventDefault();

            const button = form.querySelector('button[type="submit"]');
            const originalText = button.textContent.trim();
            button.disabled = true;
            button.textContent = 'Mise à jour...';

            try {
                const response = await fetch(form.action, {
                    method: 'POST',
                    headers: {
                        'Accept': 'application/json',
                        'X-CSRF-TOKEN': form.querySelector('input[name="_token"]').value,
                    },
                    body: new FormData(form),
                });
                const result = await response.json();

                if (!response.ok) {
                    const validationMessage = Object.values(result.errors || {}).flat()[0];
                    throw new Error(validationMessage || result.message || 'Impossible de modifier les points.');
                }

                document.querySelectorAll('[data-client-loyalty-points]').forEach((points) => {
                    points.textContent = result.points_fidelite;
                });
                form.reset();
                window.alert(result.message);
            } catch (error) {
                window.alert(error.message || 'Une erreur est survenue pendant la mise à jour des points.');
            } finally {
                button.disabled = false;
                button.textContent = originalText;
            }
        });
    });
</script>
@endpush