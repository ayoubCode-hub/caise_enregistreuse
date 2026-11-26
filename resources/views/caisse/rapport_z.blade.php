<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Rapport Z - {{ $session->id }}</title>
    <style>
        body { font-family: 'Courier New', Courier, monospace; font-size: 12px; margin: 0; padding: 0; width: 80mm; }
        .ticket { padding: 10px; width: 100%; box-sizing: border-box; }
        .center { text-align: center; }
        .left { text-align: left; }
        .right { text-align: right; }
        table { width: 100%; border-collapse: collapse; margin-top: 10px; }
        th, td { padding: 2px 0; }
        .divider { border-top: 1px dashed #000; margin: 5px 0; }
        .bold { font-weight: bold; }
        @media print {
            body { width: 80mm; margin: 0; padding: 0; }
            .ticket { padding: 0; }
            @page { margin: 0; size: auto; }
        }
    </style>
</head>
<body>
    <div class="ticket">
        <div class="center">
            <h2>RAPPORT Z (CLOTURE)</h2>
            <p>MON MAGASIN</p>
        </div>
        
        <div class="divider"></div>
        
        <div>
            <p>Session #{{ $session->id }}</p>
            <p>Terminal: {{ $session->terminal->nom ?? 'Non spécifié' }}</p>
            <p>Caissier: {{ $session->user->name ?? 'Admin' }}</p>
            <p>Ouverture: {{ $session->ouverture_at->format('d/m/Y H:i') }}</p>
            <p>Fermeture: {{ $session->fermeture_at ? $session->fermeture_at->format('d/m/Y H:i') : now()->format('d/m/Y H:i') }}</p>
        </div>

        <div class="divider"></div>
        <div class="bold">VENTES PAR MODE DE PAIEMENT</div>
        <table>
            <tr><td class="left">Espèces</td><td class="right">{{ number_format($session->total_especes, 2) }} DH</td></tr>
            <tr><td class="left">Carte Bancaire</td><td class="right">{{ number_format($session->total_carte, 2) }} DH</td></tr>
            <tr><td class="left">Chèque</td><td class="right">{{ number_format($session->total_cheque, 2) }} DH</td></tr>
            <tr class="bold">
                <td class="left">TOTAL VENTES NET</td>
                <td class="right">{{ number_format($session->total_ventes, 2) }} DH</td>
            </tr>
        </table>

        <div class="divider"></div>
        <div class="bold">MOUVEMENTS DE CAISSE</div>
        <table>
            @php 
                $entrees = $session->mouvements->where('type_mouvement', 'entree')->sum('montant');
                $sorties = $session->mouvements->where('type_mouvement', 'sortie')->sum('montant');
            @endphp
            <tr><td class="left">Entrées (+)</td><td class="right">{{ number_format($entrees, 2) }} DH</td></tr>
            <tr><td class="left">Sorties (-)</td><td class="right">{{ number_format($sorties, 2) }} DH</td></tr>
        </table>

        <div class="divider"></div>
        <div class="bold">BILAN ESPECES</div>
        <table>
            <tr><td class="left">Fond Initial</td><td class="right">{{ number_format($session->fond_initial, 2) }} DH</td></tr>
            <tr><td class="left">Ventes Espèces</td><td class="right">{{ number_format($session->total_especes, 2) }} DH</td></tr>
            <tr><td class="left">Mouvements Net</td><td class="right">{{ number_format($entrees - $sorties, 2) }} DH</td></tr>
            <tr class="bold">
                <td class="left">THEORIQUE</td>
                <td class="right">{{ number_format($session->fond_initial + $session->total_especes + $entrees - $sorties, 2) }} DH</td>
            </tr>
            <tr>
                <td class="left">DECLARÉ EN CAISSE</td>
                <td class="right">{{ number_format($session->fond_final, 2) }} DH</td>
            </tr>
            <tr class="bold">
                <td class="left">ECART</td>
                <td class="right">{{ number_format($session->ecart, 2) }} DH</td>
            </tr>
        </table>
        
        <div class="divider"></div>
        <div class="center">
            <p>FIN DU RAPPORT</p>
        </div>
    </div>
    <script>
        window.addEventListener('load', async () => {
            const data = {
                sessionId: @json($session->id),
                cashier: @json($session->user->name ?? 'Admin'),
                openedAt: @json($session->ouverture_at->format('d/m/Y H:i')),
                closedAt: @json($session->fermeture_at ? $session->fermeture_at->format('d/m/Y H:i') : now()->format('d/m/Y H:i')),
                total: @json((float) $session->total_ventes),
                lines: [
                    { label: 'Especes', amount: @json((float) $session->total_especes) },
                    { label: 'Carte bancaire', amount: @json((float) $session->total_carte) },
                    { label: 'Cheque', amount: @json((float) $session->total_cheque) },
                ],
            };

            try {
                if (window.electronAPI && await window.electronAPI.printRapportZ(data)) return;
            } catch (error) {
                console.error('Impression thermique indisponible :', error);
            }
            window.print();
        });
    </script>
</body>
</html>
