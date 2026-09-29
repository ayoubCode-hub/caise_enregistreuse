@extends('layouts.caisse')

@section('title', 'Caisse Enregistreuse')

@section('content')
<div class="flex min-h-screen flex-col overflow-x-hidden lg:h-screen lg:flex-row lg:overflow-hidden">
    <!-- Left Panel - Products -->
    <div class="flex min-w-0 flex-1 flex-col bg-gray-100 lg:min-h-0">
        <!-- Top Bar -->
        <div class="bg-white shadow-sm p-4 border-b">
            <div class="flex flex-wrap items-center gap-2 sm:gap-4">
                <div class="relative min-w-0 basis-full flex-1 sm:basis-0">
                    <input type="text" id="search-input" placeholder="Scanner code-barres ou rechercher article... (F2)"
                        class="w-full pl-10 pr-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-all"
                        autofocus>
                    <svg class="absolute left-3 top-3.5 h-5 w-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
                    </svg>
                </div>
                <button id="scanner-toggle" class="flex w-full shrink-0 items-center justify-center gap-2 rounded-lg bg-indigo-600 px-4 py-3 font-medium text-white transition-colors hover:bg-indigo-700 sm:w-auto">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 9a2 2 0 012-2h.93a2 2 0 001.664-.89l.812-1.22A2 2 0 0110.07 4h3.86a2 2 0 011.664.89l.812 1.22A2 2 0 0018.07 7H19a2 2 0 012 2v9a2 2 0 01-2 2H5a2 2 0 01-2-2V9z"></path>
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 13a3 3 0 11-6 0 3 3 0 016 0z"></path>
                    </svg>
                    Scanner (F3)
                </button>
                @if($currentSession)
                    <button onclick="openMouvementModal()" class="w-full shrink-0 rounded-lg bg-yellow-500 px-3 py-2 text-sm font-medium text-white transition-colors hover:bg-yellow-600 sm:w-auto">
                        Mouvement Caisse
                    </button>
                    <div class="w-full rounded-lg bg-green-100 px-3 py-2 text-center text-sm font-medium text-green-800 sm:w-auto" data-session-id="{{ $currentSession->id }}">
                        🟢 Caisse ouverte (Terminal: {{ $currentSession->terminal->nom ?? 'N/A' }})
                    </div>
                @else
                    <div class="w-full rounded-lg bg-red-100 px-3 py-2 text-center text-sm font-medium text-red-800 sm:w-auto">
                        🔴 Caisse fermée
                    </div>
                @endif
            </div>

            <!-- Scanner Container -->
            <div id="scanner-container" class="hidden mt-4">
                <div id="interactive" class="viewport relative w-full h-64 bg-black rounded-lg overflow-hidden"></div>
                <button id="scanner-close" class="mt-2 text-red-600 hover:text-red-700 text-sm font-medium">
                    Fermer le scanner (ESC)
                </button>
            </div>

            <!-- Search Results -->
            <div id="search-results" class="hidden mt-4">
                <h3 class="text-sm font-medium text-gray-700 mb-2">Résultats de recherche:</h3>
                <div id="results-container" class="space-y-2"></div>
            </div>
        </div>

        <!-- Categories -->
        <div class="bg-white shadow-sm p-4 border-b">
            <div class="flex flex-wrap gap-2">
                <button class="category-btn px-4 py-2 rounded-lg bg-blue-600 text-white hover:bg-blue-700 transition-colors text-sm font-medium" data-category="all">
                    📦 Tous
                </button>
                <button class="category-btn px-4 py-2 rounded-lg bg-gray-200 text-gray-700 hover:bg-gray-300 transition-colors text-sm font-medium" data-category="alimentation">
                    🍎 Alimentation
                </button>
                <button class="category-btn px-4 py-2 rounded-lg bg-gray-200 text-gray-700 hover:bg-gray-300 transition-colors text-sm font-medium" data-category="boissons">
                    🥤 Boissons
                </button>
                <button class="category-btn px-4 py-2 rounded-lg bg-gray-200 text-gray-700 hover:bg-gray-300 transition-colors text-sm font-medium" data-category="snacks">
                    🍿 Snacks
                </button>
            </div>
        </div>

        <!-- Products Grid -->
        <div class="min-h-0 flex-1 overflow-y-auto p-3 sm:p-4">
            <div id="products-grid" class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-4 lg:grid-cols-5 gap-4">
                @foreach($articles as $article)
                    <div class="product-card bg-white rounded-xl shadow-sm hover:shadow-md transition-all cursor-pointer border-2 border-transparent hover:border-blue-500 p-4"
                        data-article-id="{{ $article->id }}"
                        data-article-name="{{ $article->nom }}"
                        data-article-price="{{ $article->prix }}"
                        data-article-stock="{{ $article->quantite_stock }}"
                        data-article-barcode="{{ $article->code_barre }}"
                        data-article-category="{{ $article->categorie ?? '' }}">
                        <div class="aspect-square bg-gradient-to-br from-gray-50 to-gray-100 rounded-lg mb-3 flex items-center justify-center">
                            @if($article->image)
                                <img src="{{ asset('storage/' . $article->image) }}" alt="{{ $article->nom }}" class="w-full h-full object-cover rounded-lg">
                            @else
                                <svg class="w-16 h-16 text-gray-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"></path>
                                </svg>
                            @endif
                        </div>
                        <h3 class="font-semibold text-gray-800 text-sm truncate mb-1">{{ $article->nom }}</h3>
                        <div class="flex justify-between items-center">
                            <p class="text-blue-600 font-bold text-lg">{{ number_format($article->prix, 2) }} €</p>
                            <span class="text-xs px-2 py-1 rounded-full {{ $article->quantite_stock > 10 ? 'bg-green-100 text-green-800' : ($article->quantite_stock > 0 ? 'bg-yellow-100 text-yellow-800' : 'bg-red-100 text-red-800') }}">
                                {{ $article->quantite_stock }}
                            </span>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </div>

    <!-- Right Panel - Cart -->
    <div class="flex w-full min-w-0 flex-col bg-white shadow-xl lg:w-96 lg:shrink-0 lg:min-h-0">
        <!-- Cart Header -->
        <div class="bg-gradient-to-r from-blue-600 to-indigo-700 text-white p-4">
            <div class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
                <h2 class="text-lg font-bold">🛒 Panier</h2>
                <div class="grid grid-cols-2 gap-2 sm:flex">
                    <button id="resume-hold" class="text-white hover:bg-white/20 px-3 py-1 rounded-lg text-sm transition-colors hidden">
                        📂 Reprendre (F6)
                    </button>
                    <button id="clear-cart" class="text-white hover:bg-white/20 px-3 py-1 rounded-lg text-sm transition-colors">
                        🗑️ Vider (F4)
                    </button>
                    <button id="hold-cart" class="text-white hover:bg-white/20 px-3 py-1 rounded-lg text-sm transition-colors">
                        ⏸️ Mettre de côté (F5)
                    </button>
                </div>
            </div>
        </div>

        <div class="flex-1 overflow-y-auto">
            <!-- Cart Items -->
            <div id="cart-items" class="p-4 space-y-3">
                <div class="text-center text-gray-400 py-12">
                    <svg class="w-20 h-20 mx-auto mb-4 text-gray-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z"></path>
                    </svg>
                    <p class="text-lg">Panier vide</p>
                    <p class="text-sm">Scannez ou cliquez sur les articles</p>
                </div>
            </div>

            <!-- Discount Section -->
            <div class="border-t border-gray-200 p-4 space-y-3 bg-gray-50">
                <div class="flex gap-2">
                    <input type="number" id="discount-amount" placeholder="Remise" step="0.01" min="0"
                        class="flex-1 px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent text-sm">
                    <select id="discount-type" class="px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent text-sm">
                        <option value="montant">€</option>
                        <option value="pourcentage">%</option>
                    </select>
                    <button id="apply-discount" class="bg-orange-500 hover:bg-orange-600 text-white px-3 py-2 rounded-lg text-sm font-medium">
                        Appliquer
                    </button>
                </div>
            </div>

            <!-- Cart Summary -->
            <div class="border-t border-gray-200 p-4 space-y-3 bg-gray-50">
                <div class="flex justify-between text-gray-600">
                    <span>Sous-total</span>
                    <span id="subtotal" class="font-medium">0.00 €</span>
                </div>
                <div class="flex justify-between text-gray-600">
                    <span>Remise</span>
                    <span id="discount" class="font-medium text-orange-600">-0.00 €</span>
                </div>
                <div class="flex justify-between text-gray-600">
                    <span>TVA</span>
                    <span id="tax" class="font-medium">0.00 €</span>
                </div>
                <div class="hidden">
                    <div class="flex justify-between text-2xl font-bold text-gray-800 pt-2 border-t">
                        <span>Total Net</span>
                        <span id="total" class="text-blue-600">0.00 €</span>
                    </div>
                </div>
            </div>

            <!-- Customer Info -->
            <div class="border-t border-gray-200 p-4 space-y-3">
                <div class="relative">
                    <input type="text" id="client-search" placeholder="👤 Rechercher client..."
                        class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent text-sm">
                    <div id="client-results" class="absolute top-full left-0 right-0 bg-white border rounded-lg shadow-lg mt-1 hidden z-10 max-h-48 overflow-y-auto"></div>
                </div>
                <input type="text" id="client-nom" placeholder="Nom du client" required
                    class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent text-sm">
                <input type="email" id="client-email" placeholder="📧 Email" required
                    class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent text-sm">
                <input type="tel" id="client-telephone" placeholder="📱 Téléphone" required
                    class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent text-sm">
                <label class="block text-sm font-medium text-gray-700">Type de vente</label>
                <div class="grid grid-cols-2 gap-2">
                    <button type="button" class="sale-mode-btn px-3 py-2 rounded-lg border-2 border-blue-500 bg-blue-50 text-blue-700 font-medium text-sm" data-mode="cash">
                        💵 Cash
                    </button>
                    <button type="button" class="sale-mode-btn px-3 py-2 rounded-lg border-2 border-gray-300 hover:border-blue-500 text-gray-700 font-medium text-sm" data-mode="credit">
                        🧾 Crédit client
                    </button>
                </div>
                <textarea id="notes" placeholder="📝 Notes" rows="2"
                    class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent resize-none text-sm"></textarea>
            </div>

            <!-- Checkout Button -->
            <div class="p-4 bg-white border-t">
                <button id="checkout-btn" class="w-full bg-gradient-to-r from-green-500 to-emerald-600 hover:from-green-600 hover:to-emerald-700 text-white py-4 rounded-xl font-bold text-lg transition-all transform hover:scale-105 disabled:opacity-50 disabled:cursor-not-allowed disabled:transform-none shadow-lg">
                    <span class="flex items-center justify-center gap-2">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                        </svg>
                        Valider la Vente (F9)
                    </span>
                </button>
            </div>
        </div>
    </div>
</div>

<!-- Success Modal -->
<div id="success-modal" class="fixed inset-0 bg-black bg-opacity-50 hidden items-center justify-center z-50">
    <div class="max-h-[90vh] w-full max-w-md transform overflow-y-auto rounded-2xl bg-white p-5 transition-all sm:mx-4 sm:p-8">
        <div class="text-center">
            <div class="w-20 h-20 bg-green-100 rounded-full flex items-center justify-center mx-auto mb-4">
                <svg class="w-10 h-10 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                </svg>
            </div>
            <h3 class="text-2xl font-bold text-gray-800 mb-2">✅ Vente réussie!</h3>
            <p class="text-gray-600 mb-4">Facture #<span id="modal-facture-number" class="font-bold"></span></p>
            <p class="text-3xl font-bold text-green-600 mb-6"><span id="modal-total"></span> €</p>
            <div class="grid grid-cols-3 gap-3">
                <button id="modal-close" class="bg-gray-200 hover:bg-gray-300 text-gray-800 py-3 rounded-lg font-medium transition-colors">
                    ❌ Fermer
                </button>
                <button id="modal-new-sale" class="bg-blue-600 hover:bg-blue-700 text-white py-3 rounded-lg font-medium transition-colors">
                    🆕 Nouvelle Vente (F8)
                </button>
                <button id="modal-print" class="bg-gray-200 hover:bg-gray-300 text-gray-800 py-3 rounded-lg font-medium transition-colors">
                    🖨️ Imprimer
                </button>
            </div>
        </div>
    </div>
</div>

<!-- Mouvement Caisse Modal -->
<div id="mouvement-modal" class="fixed inset-0 bg-black bg-opacity-50 hidden items-center justify-center z-50">
    <div class="max-h-[90vh] w-full max-w-md transform overflow-y-auto rounded-2xl bg-white p-5 transition-all sm:mx-4 sm:p-8">
        <h3 class="text-xl font-bold text-gray-800 mb-4">💰 Mouvement de Caisse</h3>
        <div class="space-y-4">
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Type de Mouvement</label>
                <select id="mouvement-type" class="w-full border-gray-300 rounded-lg p-2 focus:ring-blue-500 focus:border-blue-500">
                    <option value="sortie">🔴 Sortie d'espèces (Retrait)</option>
                    <option value="entree">🟢 Entrée d'espèces (Ajout)</option>
                </select>
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Montant (€)</label>
                <input type="number" id="mouvement-montant" min="0.01" step="0.01" class="w-full border-gray-300 p-2 rounded-lg focus:ring-blue-500 focus:border-blue-500">
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Motif</label>
                <input type="text" id="mouvement-motif" placeholder="Ex: Achats divers, Appoint de monnaie..." class="w-full border-gray-300 p-2 rounded-lg focus:ring-blue-500 focus:border-blue-500">
            </div>
            <div class="flex justify-end gap-3 mt-6">
                <button onclick="closeMouvementModal()" class="px-4 py-2 text-gray-600 hover:text-gray-800 font-medium border border-gray-300 rounded-lg">Annuler</button>
                <button onclick="submitMouvement()" class="px-4 py-2 bg-blue-600 hover:bg-blue-700 text-white rounded-lg font-medium">Enregistrer</button>
            </div>
        </div>
    </div>
</div>

<!-- Print Iframe (Silent Print) -->
<iframe id="print-iframe" name="print-iframe" style="display:none;"></iframe>

<!-- Receipt Template (Hidden) -->
<div id="receipt-template" class="hidden">
    <div class="receipt p-4 bg-white" style="width: 80mm; font-family: monospace; font-size: 12px;">
        <div class="text-center mb-4">
            <h2 class="text-lg font-bold">Caisse Enregistreuse</h2>
            <p class="text-sm">Facture #<span class="facture-number"></span></p>
            <p class="text-sm date"></p>
        </div>
        <div class="border-t border-b py-2 mb-2">
            <div class="client-info"></div>
        </div>
        <div class="items mb-2"></div>
        <div class="border-t pt-2">
            <div class="flex justify-between font-bold">
                <span>Total:</span>
                <span class="total"></span>
            </div>
            <div class="flex justify-between">
                <span>Payé:</span>
                <span class="paid"></span>
            </div>
            <div class="flex justify-between">
                <span>Monnaie:</span>
                <span class="change"></span>
            </div>
        </div>
        <div class="text-center mt-4 text-sm">
            <p>Merci de votre visite!</p>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/quagga@0.12.1/dist/quagga.min.js"></script>
<script>
let cart = [];
let lastInvoiceItems = [];
let lastInvoiceTotal = 0;
let scannerActive = false;
let currentSaleMode = 'cash';
let heldCarts = [];
let globalDiscount = { amount: 0, type: 'montant' };
let selectedClientId = null;

// DOM Elements
const searchInput = document.getElementById('search-input');
const searchResults = document.getElementById('search-results');
const resultsContainer = document.getElementById('results-container');
const scannerToggle = document.getElementById('scanner-toggle');
const scannerContainer = document.getElementById('scanner-container');
const scannerClose = document.getElementById('scanner-close');
const cartItems = document.getElementById('cart-items');
const checkoutBtn = document.getElementById('checkout-btn');
const clearCartBtn = document.getElementById('clear-cart');
const holdCartBtn = document.getElementById('hold-cart');
const resumeHoldBtn = document.getElementById('resume-hold');
const successModal = document.getElementById('success-modal');
const clientSearch = document.getElementById('client-search');
const clientResults = document.getElementById('client-results');

// Initialize
document.addEventListener('DOMContentLoaded', function() {
    initProductCards();
    initScanner();
    initSearch();
    initCart();
    initKeyboardShortcuts();
    initSaleMode();
    initClientSearch();
    checkCurrentSession();
    loadHeldCarts();
});

// Keyboard Shortcuts
let barcodeBuffer = '';
let barcodeTimeout;

function initKeyboardShortcuts() {
    document.addEventListener('keydown', function(e) {
        // Global Barcode Scanner Logic (Acts like very fast typing ending in Enter)
        if (e.target.tagName !== 'INPUT' || e.target.id === 'search-input') {
            if (e.key === 'Enter' && barcodeBuffer.length > 3) {
                e.preventDefault();
                searchByBarcode(barcodeBuffer);
                barcodeBuffer = '';
                return;
            }
            if (e.key !== 'Enter' && e.key.length === 1) {
                barcodeBuffer += e.key;
                clearTimeout(barcodeTimeout);
                barcodeTimeout = setTimeout(() => { barcodeBuffer = ''; }, 100);
            }
        }

        // F2 - Focus search
        if (e.key === 'F2') {
            e.preventDefault();
            searchInput.focus();
        }
        // F3 - Toggle scanner
        if (e.key === 'F3') {
            e.preventDefault();
            scannerToggle.click();
        }
        // F4 - Clear cart
        if (e.key === 'F4') {
            e.preventDefault();
            clearCartBtn.click();
        }
        // F5 - Hold cart
        if (e.key === 'F5') {
            e.preventDefault();
            holdCartBtn.click();
        }
        // F6 - Resume held cart
        if (e.key === 'F6') {
            e.preventDefault();
            if (!resumeHoldBtn.classList.contains('hidden')) {
                resumeHoldBtn.click();
            }
        }
        // F8 - New sale
        if (e.key === 'F8') {
            e.preventDefault();
            if (!successModal.classList.contains('hidden')) {
                document.getElementById('modal-new-sale').click();
            }
        }
        // F9 - Checkout
        if (e.key === 'F9') {
            e.preventDefault();
            if (!checkoutBtn.disabled) {
                checkoutBtn.click();
            }
        }
        // ESC - Close modals/scanner
        if (e.key === 'Escape') {
            if (!successModal.classList.contains('hidden')) {
                document.getElementById('modal-close').click();
            } else if (scannerActive) {
                stopScanner();
            } else if (!clientResults.classList.contains('hidden')) {
                clientResults.classList.add('hidden');
            }
        }
        // Enter in search - search
        if (e.key === 'Enter' && document.activeElement === searchInput) {
            const query = searchInput.value.trim();
            if (query) {
                searchByBarcode(query);
            }
        }
    });
}

// Sale Mode
function setSaleMode(mode) {
    currentSaleMode = mode;
    document.querySelectorAll('.sale-mode-btn').forEach(btn => {
        const isActive = btn.dataset.mode === mode;
        btn.classList.toggle('border-blue-500', isActive);
        btn.classList.toggle('bg-blue-50', isActive);
        btn.classList.toggle('text-blue-700', isActive);
        btn.classList.toggle('border-gray-300', !isActive);
        btn.classList.toggle('text-gray-700', !isActive);
    });
}

function initSaleMode() {
    document.querySelectorAll('.sale-mode-btn').forEach(btn => {
        btn.addEventListener('click', function() {
            setSaleMode(this.dataset.mode);
        });
    });

    setSaleMode('cash');
}

function getCartTotal() {
    const subtotal = cart.reduce((sum, item) => sum + (item.price * item.quantity), 0);
    let discount = globalDiscount.amount;
    if (globalDiscount.type === 'pourcentage') {
        discount = subtotal * (globalDiscount.amount / 100);
    }
    const discountedTotal = subtotal - discount;
    const tax = discountedTotal * 0.20; // Assuming 20% TVA
    return discountedTotal + tax;
}

function validateSaleInputs() {
    const clientNom = document.getElementById('client-nom').value.trim();
    const clientEmail = document.getElementById('client-email').value.trim();
    const clientTelephone = document.getElementById('client-telephone').value.trim();

    if (!clientNom || !clientEmail || !clientTelephone) {
        alert('Veuillez remplir obligatoirement le nom du client, son email et son téléphone.');
        return false;
    }

    if (!/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(clientEmail)) {
        alert('Veuillez saisir un email valide pour le client.');
        return false;
    }

    return true;
}

function processCheckout() {
    if (!validateSaleInputs()) {
        return;
    }

    if (!currentSession) {
        alert('Veuillez ouvrir la caisse d\'abord');
        return;
    }

    processSale(false);
}

// Client Search
function initClientSearch() {
    let debounceTimer;
    clientSearch.addEventListener('input', function() {
        clearTimeout(debounceTimer);
        debounceTimer = setTimeout(() => {
            const query = this.value.trim();
            if (query.length >= 2) {
                searchClients(query);
            } else {
                clientResults.classList.add('hidden');
            }
        }, 300);
    });

    clientSearch.addEventListener('focus', function() {
        if (this.value.trim().length >= 2) {
            searchClients(this.value.trim());
        }
    });
}

async function searchClients(query) {
    try {
        const response = await fetch(`{{ route('clients.search') }}?q=${encodeURIComponent(query)}`);
        const clients = await response.json();

        if (clients.length > 0) {
            displayClientResults(clients);
        } else {
            clientResults.classList.add('hidden');
        }
    } catch (error) {
        console.error('Client search error:', error);
    }
}

function displayClientResults(clients) {
    clientResults.innerHTML = clients.map(client => `
        <div class="client-result p-3 hover:bg-gray-100 cursor-pointer border-b last:border-b-0"
            data-client-id="${client.id}"
            data-client-nom="${client.nom}"
            data-client-email="${client.email || ''}"
            data-client-telephone="${client.telephone || ''}">
            <div class="flex justify-between items-center">
                <div>
                    <p class="font-medium text-gray-800">${client.nom}</p>
                    <p class="text-sm text-gray-500">${client.telephone || ''}</p>
                </div>
                <div class="text-right">
                    <p class="text-xs text-blue-600">${client.points_fidelite} pts</p>
                    <p class="text-xs text-green-600">${Number(client.credit || 0) > 0 ? Number(client.credit).toFixed(2) + '€ crédit' : ''}</p>
                </div>
            </div>
        </div>
    `).join('');

    clientResults.classList.remove('hidden');

    document.querySelectorAll('.client-result').forEach(result => {
        result.addEventListener('click', function() {
            selectedClientId = this.dataset.clientId;
            document.getElementById('client-nom').value = this.dataset.clientNom;
            document.getElementById('client-email').value = this.dataset.clientEmail;
            document.getElementById('client-telephone').value = this.dataset.clientTelephone;
            clientSearch.value = this.dataset.clientNom;
            clientResults.classList.add('hidden');
        });
    });
}

// Check current session
let currentSession = null;
async function checkCurrentSession() {
    try {
        const response = await fetch('{{ route('caisse.current-session') }}');
        const session = await response.json();
        currentSession = session;
    } catch (error) {
        console.error('Session check error:', error);
    }
}

// Load held carts
async function loadHeldCarts() {
    try {
        const response = await fetch('{{ route('caisse.held-carts') }}');
        const carts = await response.json();
        heldCarts = carts;

        if (heldCarts.length > 0) {
            resumeHoldBtn.classList.remove('hidden');
        }
    } catch (error) {
        console.error('Load held carts error:', error);
    }
}

// Apply discount
document.getElementById('apply-discount').addEventListener('click', function() {
    const amount = parseFloat(document.getElementById('discount-amount').value) || 0;
    const type = document.getElementById('discount-type').value;

    if (amount > 0) {
        globalDiscount = { amount, type };
        updateTotals();
        document.getElementById('discount-amount').value = '';
    }
});

// Product Cards
function initProductCards() {
    document.querySelectorAll('.product-card').forEach(card => {
        card.addEventListener('click', function() {
            const articleId = this.dataset.articleId;
            const articleName = this.dataset.articleName;
            const articlePrice = parseFloat(this.dataset.articlePrice);
            const articleStock = parseInt(this.dataset.articleStock);

            addToCart(articleId, articleName, articlePrice, articleStock);
        });
    });

    // Category filtering
    document.querySelectorAll('.category-btn').forEach(btn => {
        btn.addEventListener('click', function() {
            document.querySelectorAll('.category-btn').forEach(b => {
                b.classList.remove('bg-blue-600', 'text-white');
                b.classList.add('bg-gray-200', 'text-gray-700');
            });
            this.classList.remove('bg-gray-200', 'text-gray-700');
            this.classList.add('bg-blue-600', 'text-white');

            const category = this.dataset.category;
            filterProducts(category);
        });
    });
}

function filterProducts(category) {
    const cards = document.querySelectorAll('.product-card');
    cards.forEach(card => {
        if (category === 'all') {
            card.style.display = 'block';
        } else {
            const articleCategory = (card.dataset.articleCategory || '').toLowerCase();
            const matches = articleCategory.includes(category.toLowerCase());
            card.style.display = matches ? 'block' : 'none';
        }
    });
}

// Scanner
function initScanner() {
    scannerToggle.addEventListener('click', function() {
        if (!scannerActive) {
            startScanner();
        } else {
            stopScanner();
        }
    });

    scannerClose.addEventListener('click', stopScanner);
}

function startScanner() {
    if (!window.isSecureContext || !navigator.mediaDevices?.getUserMedia) {
        alert('La caméra nécessite une connexion sécurisée. Ouvrez cette application en HTTPS, puis autorisez l’accès à la caméra dans votre navigateur.');
        return;
    }

    scannerActive = true;
    scannerContainer.classList.remove('hidden');
    scannerToggle.textContent = 'Désactiver Scanner (F3)';

    Quagga.init({
        inputStream: {
            name: "Live",
            type: "LiveStream",
            target: document.querySelector('#interactive'),
            constraints: {
                facingMode: "environment"
            },
        },
        decoder: {
            readers: ["ean_reader", "ean_8_reader", "code_128_reader", "code_39_reader", "code_39_vin_reader", "codabar_reader", "upc_reader", "upc_e_reader"]
        },
    }, function(err) {
        if (err) {
            console.log(err);
            scannerActive = false;
            scannerContainer.classList.add('hidden');
            scannerToggle.textContent = 'Scanner (F3)';

            const errorMessages = {
                NotAllowedError: 'L’accès à la caméra est refusé. Autorisez-le dans les réglages du navigateur.',
                NotFoundError: 'Aucune caméra compatible n’a été détectée.',
                NotReadableError: 'La caméra est déjà utilisée par une autre application.'
            };
            alert(errorMessages[err.name] || `Impossible de démarrer la caméra : ${err.message || 'erreur inconnue'}`);
            return;
        }
        Quagga.start();
    });

    Quagga.onDetected(function(result) {
        const code = result.codeResult.code;
        searchInput.value = code;
        searchByBarcode(code);
        stopScanner();
    });
}

function stopScanner() {
    scannerActive = false;
    scannerContainer.classList.add('hidden');
    scannerToggle.textContent = 'Scanner (F3)';
    Quagga.stop();
}

// Search
function initSearch() {
    let debounceTimer;
    searchInput.addEventListener('input', function() {
        clearTimeout(debounceTimer);
        debounceTimer = setTimeout(() => {
            const query = this.value.trim();
            if (query.length >= 2) {
                searchArticles(query);
            } else {
                searchResults.classList.add('hidden');
            }
        }, 300);
    });
}

async function searchArticles(query) {
    try {
        const response = await fetch(`{{ route('caisse.search') }}?q=${encodeURIComponent(query)}`);
        const articles = await response.json();

        if (articles.length > 0) {
            displaySearchResults(articles);
        } else {
            searchResults.classList.add('hidden');
        }
    } catch (error) {
        console.error('Search error:', error);
    }
}

function displaySearchResults(articles) {
    resultsContainer.innerHTML = articles.map(article => `
        <div class="search-result p-3 bg-white rounded-lg hover:bg-gray-50 cursor-pointer transition-colors border"
            data-article-id="${article.id}"
            data-article-name="${article.nom}"
            data-article-price="${article.prix}"
            data-article-stock="${article.quantite_stock}">
            <div class="flex justify-between items-center">
                <div>
                    <p class="font-medium text-gray-800">${article.nom}</p>
                    <p class="text-sm text-gray-500">${article.code_barre || 'Pas de code-barres'}</p>
                </div>
                <div class="text-right">
                    <p class="font-bold text-blue-600">${number_format(article.prix, 2)} €</p>
                    <p class="text-xs text-gray-500">Stock: ${article.quantite_stock}</p>
                </div>
            </div>
        </div>
    `).join('');

    searchResults.classList.remove('hidden');

    document.querySelectorAll('.search-result').forEach(result => {
        result.addEventListener('click', function() {
            const articleId = this.dataset.articleId;
            const articleName = this.dataset.articleName;
            const articlePrice = parseFloat(this.dataset.articlePrice);
            const articleStock = parseInt(this.dataset.articleStock);

            addToCart(articleId, articleName, articlePrice, articleStock);
            searchInput.value = '';
            searchResults.classList.add('hidden');
        });
    });
}

async function searchByBarcode(code) {
    try {
        const response = await fetch(`{{ route('caisse.search') }}?q=${encodeURIComponent(code)}`);
        const articles = await response.json();

        if (articles.length === 1) {
            const article = articles[0];
            addToCart(article.id, article.nom, article.prix, article.quantite_stock);
            searchInput.value = '';
            searchResults.classList.add('hidden');
        } else if (articles.length > 1) {
            displaySearchResults(articles);
        } else {
            alert('Aucun article trouvé avec ce code-barres');
        }
    } catch (error) {
        console.error('Barcode search error:', error);
    }
}

// Cart
function initCart() {
    clearCartBtn.addEventListener('click', clearCart);
    holdCartBtn.addEventListener('click', holdCart);
    resumeHoldBtn.addEventListener('click', resumeHeldCart);
    checkoutBtn.addEventListener('click', processCheckout);

    document.getElementById('modal-close').addEventListener('click', () => {
        successModal.classList.add('hidden');
        successModal.classList.remove('flex');
    });

    document.getElementById('modal-new-sale').addEventListener('click', () => {
        successModal.classList.add('hidden');
        successModal.classList.remove('flex');
        cart = [];
        globalDiscount = { amount: 0, type: 'montant' };
        selectedClientId = null;
        setSaleMode('cash');
        updateCart();
        document.getElementById('client-nom').value = '';
        document.getElementById('client-email').value = '';
        document.getElementById('client-telephone').value = '';
        document.getElementById('client-search').value = '';
        document.getElementById('notes').value = '';
    });

    document.getElementById('modal-print').addEventListener('click', printReceipt);
}

function holdCart() {
    if (cart.length === 0) {
        alert('Le panier est vide');
        return;
    }

    // Send to server to save as held cart
    processSale(true);
}

async function resumeHeldCart() {
    try {
        if (heldCarts.length === 0) {
            alert('Aucun panier en attente');
            return;
        }

        // Get the first held cart (you can enhance this to show a list)
        const heldCart = heldCarts[0];
        const response = await fetch(`{{ route('caisse.resume-cart', ['facture' => ':id']) }}`.replace(':id', heldCart.id), {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
            }
        });

        const result = await response.json();

        if (result.success) {
            // Load the cart items from the server
            cart = result.facture.ligne_factures.map(item => ({
                id: item.article_id,
                name: item.article.nom,
                price: item.prix_unitaire,
                quantity: item.quantite,
                stock: item.article.quantite_stock
            }));

            heldCarts = heldCarts.filter(c => c.id !== heldCart.id);

            if (heldCarts.length === 0) {
                resumeHoldBtn.classList.add('hidden');
            }

            updateCart();
        }
    } catch (error) {
        console.error('Resume cart error:', error);
        alert('Erreur lors de la reprise du panier');
    }
}

function addToCart(id, name, price, stock) {
    const productId = Number(id);
    const productStock = Number(stock) || 0;
    const productPrice = Number(price) || 0;
    const existingItem = cart.find(item => Number(item.id) === productId);

    if (productId <= 0 || isNaN(productId)) {
        alert('Article invalide');
        return;
    }

    if (existingItem) {
        existingItem.quantity += 1;
    } else {
        cart.push({
            id: productId,
            name: name,
            price: productPrice,
            quantity: 1,
            stock: productStock
        });
    }

    updateCart();
}

function removeFromCart(id) {
    const productId = Number(id);
    cart = cart.filter(item => Number(item.id) !== productId);
    updateCart();
}

function updateQuantity(id, change) {
    const productId = Number(id);
    const item = cart.find(item => Number(item.id) === productId);

    if (!item) {
        return;
    }

    const newQuantity = item.quantity + change;

    if (newQuantity <= 0) {
        removeFromCart(productId);
        return;
    }

    item.quantity = newQuantity;
    updateCart();
}

function updateCart() {
    if (cart.length === 0) {
        cartItems.innerHTML = `
            <div class="text-center text-gray-400 py-12">
                <svg class="w-20 h-20 mx-auto mb-4 text-gray-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z"></path>
                </svg>
                <p class="text-lg">Panier vide</p>
                <p class="text-sm">Scannez ou cliquez sur les articles</p>
            </div>
        `;
        checkoutBtn.disabled = true;
    } else {
        cartItems.innerHTML = cart.map(item => `
            <div class="flex items-center justify-between p-3 bg-gray-50 rounded-lg border">
                <div class="flex-1">
                    <p class="font-medium text-gray-800 text-sm">${item.name}</p>
                    <p class="text-blue-600 font-bold">${number_format(item.price, 2)} € × ${item.quantity}</p>
                </div>
                <div class="flex items-center gap-2">
                    <button class="quantity-btn w-8 h-8 rounded-full bg-white hover:bg-gray-200 transition-colors border" data-id="${item.id}" data-action="decrease">-</button>
                    <span class="w-8 text-center font-bold">${item.quantity}</span>
                    <button class="quantity-btn w-8 h-8 rounded-full bg-white hover:bg-gray-200 transition-colors border" data-id="${item.id}" data-action="increase">+</button>
                    <button class="remove-btn ml-2 text-red-500 hover:text-red-700 p-1" data-id="${item.id}">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path>
                        </svg>
                    </button>
                </div>
            </div>
        `).join('');

        document.querySelectorAll('.quantity-btn').forEach(btn => {
            btn.addEventListener('click', function() {
                const id = this.dataset.id;
                const action = this.dataset.action;
                updateQuantity(id, action === 'increase' ? 1 : -1);
            });
        });

        document.querySelectorAll('.remove-btn').forEach(btn => {
            btn.addEventListener('click', function() {
                const id = this.dataset.id;
                removeFromCart(id);
            });
        });

        checkoutBtn.disabled = false;
    }

    updateTotals();
}

function updateTotals() {
    const subtotal = cart.reduce((sum, item) => sum + (item.price * item.quantity), 0);

    let discount = globalDiscount.amount;
    if (globalDiscount.type === 'pourcentage') {
        discount = subtotal * (globalDiscount.amount / 100);
    }

    const discountedTotal = subtotal - discount;
    const tax = discountedTotal * 0.20; // Assuming 20% TVA
    const total = discountedTotal + tax;

    document.getElementById('subtotal').textContent = number_format(subtotal, 2) + ' €';
    document.getElementById('discount').textContent = '-' + number_format(discount, 2) + ' €';
    document.getElementById('tax').textContent = number_format(tax, 2) + ' €';
    document.getElementById('total').textContent = number_format(total, 2) + ' €';
}

function clearCart() {
    if (cart.length > 0 && confirm('Vider le panier?')) {
        cart = [];
        updateCart();
    }
}

async function processSale(estMiseEnAttente = false) {
    if (cart.length === 0) {
        alert('Le panier est vide');
        return;
    }

    if (!validateSaleInputs()) {
        return;
    }

    checkoutBtn.disabled = true;
    checkoutBtn.innerHTML = '<span class="flex items-center justify-center gap-2"><svg class="animate-spin h-5 w-5" viewBox="0 0 24 24"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path></svg>Traitement en cours...</span>';

    const clientNom = document.getElementById('client-nom').value.trim();
    const clientEmail = document.getElementById('client-email').value.trim();
    const clientTelephone = document.getElementById('client-telephone').value.trim();
    const notes = document.getElementById('notes').value;
    const saleMode = currentSaleMode || 'cash';

    const articles = cart.map(item => ({
        id: item.id,
        quantite: item.quantity
    }));

    try {
        const response = await fetch('{{ route('caisse.process') }}', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
            },
            body: JSON.stringify({
                client_id: selectedClientId,
                client_nom: clientNom,
                client_email: clientEmail,
                client_telephone: clientTelephone,
                mode_vente: saleMode,
                notes: notes,
                articles: articles,
                remise_globale: globalDiscount.amount,
                type_remise_globale: globalDiscount.type,
                montant_especes: saleMode === 'cash' ? getCartTotal() : 0,
                montant_carte: 0,
                montant_cheque: 0,
                est_mise_en_attente: estMiseEnAttente
            })
        });

        const result = await response.json();

        if (!response.ok) {
            throw new Error(result.message || 'Erreur de traitement de la vente');
        }

        if (result.success) {
            if (estMiseEnAttente) {
                alert('Panier mis en attente avec succès');
                cart = [];
                globalDiscount = { amount: 0, type: 'montant' };
                selectedClientId = null;
                updateCart();
                loadHeldCarts();
            } else {
                lastInvoiceItems = cart.map(item => ({
                    name: item.name,
                    quantity: item.quantity,
                    price: Number(item.price),
                    total: Number(item.price) * Number(item.quantity)
                }));
                lastInvoiceTotal = Number(result.montant_total || getCartTotal());

                lastFactureId = result.facture_id;
                document.getElementById('modal-facture-number').textContent = result.numero_facture;
                document.getElementById('modal-total').textContent = number_format(result.montant_total, 2);
                successModal.classList.remove('hidden');
                successModal.classList.add('flex');

                cart = [];
                globalDiscount = { amount: 0, type: 'montant' };
                selectedClientId = null;
                updateCart();
                document.getElementById('client-nom').value = '';
                document.getElementById('client-email').value = '';
                document.getElementById('client-telephone').value = '';
                document.getElementById('client-search').value = '';
                document.getElementById('notes').value = '';
            }
        } else {
            alert('Erreur: ' + result.message);
        }
    } catch (error) {
        console.error('Checkout error:', error);
        alert(error.message || 'Erreur lors du traitement de la vente');
    } finally {
        checkoutBtn.disabled = false;
        checkoutBtn.innerHTML = '<span class="flex items-center justify-center gap-2"><svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>Valider la Vente (F9)</span>';
    }
}

function printReceipt() {
    const factureId = document.getElementById('modal-facture-number').textContent; // Note: Ensure this is the ID or adapt server route if it uses number
    // We'll assume factureId holds the numerical ID, or we fetch the latest.
    // However, in processCheckout, we have facture_id in the result. We need to save it.
    if (!lastFactureId) return;
    
    const iframe = document.getElementById('print-iframe');
    iframe.src = `/caisse/ticket/${lastFactureId}`;
}

let lastFactureId = null;

// Add this line inside processCheckout's success block in your mind: lastFactureId = result.facture_id;

function openMouvementModal() {
    document.getElementById('mouvement-modal').classList.remove('hidden');
    document.getElementById('mouvement-modal').classList.add('flex');
}

function closeMouvementModal() {
    document.getElementById('mouvement-modal').classList.add('hidden');
    document.getElementById('mouvement-modal').classList.remove('flex');
    document.getElementById('mouvement-montant').value = '';
    document.getElementById('mouvement-motif').value = '';
}

async function submitMouvement() {
    const type = document.getElementById('mouvement-type').value;
    const montant = document.getElementById('mouvement-montant').value;
    const motif = document.getElementById('mouvement-motif').value;
    const sessionId = document.querySelector('[data-session-id]')?.dataset.sessionId;

    if (!montant || !motif || !sessionId) {
        alert('Veuillez remplir tous les champs');
        return;
    }

    try {
        const response = await fetch(`/caisse-sessions/${sessionId}/mouvement`, {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
            },
            body: JSON.stringify({
                type_mouvement: type,
                montant: montant,
                motif: motif
            })
        });

        const data = await response.json();
        if (data.success) {
            alert('Mouvement enregistré avec succès');
            closeMouvementModal();
        } else {
            alert('Erreur: ' + (data.message || 'Validation échouée'));
        }
    } catch (err) {
        alert('Erreur serveur');
    }
}

function number_format(number, decimals) {
    const value = Number(number);
    if (Number.isNaN(value)) {
        return Number(0).toFixed(decimals).replace('.', ',');
    }
    return value.toFixed(decimals).replace('.', ',');
}
</script>
@endpush