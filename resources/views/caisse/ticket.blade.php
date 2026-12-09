<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>{{ __('Ticket de Caisse -') }} {{ $facture->numero_facture }}</title>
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
        .total-row { font-size: 14px; font-weight: bold; }
        @media print {
            body { width: 80mm; margin: 0; padding: 0; }
            .ticket { padding: 0; }
            /* This is important for silent printing via iframe */
            @page { margin: 0; size: auto; }
        }
    </style>
</head>
<body>
    <div class="ticket">
        <div class="center">
            <h2>{{ __('MON MAGASIN') }}</h2>
            <p>{{ __('123 Rue du Commerce') }}<br>{{ __('75000 Paris') }}</p>
            <p>{{ __('Tél: 01 23 45 67 89') }}</p>
        </div>
        
        <div class="divider"></div>
        
        <div>
            <p>{{ __('Ticket:') }} {{ $facture->numero_facture }}</p>
            <p>{{ __('Date:') }} {{ $facture->created_at->format('d/m/Y H:i') }}</p>
            <p>{{ __('Caissier:') }} {{ $facture->user->name ?? 'Admin' }}</p>
        </div>

        <div class="divider"></div>

        <table>
            <thead>
                <tr>
                    <th class="left">{{ __('Qté x Article') }}</th>
                    <th class="right">{{ __('Total') }}</th>
                </tr>
            </thead>
            <tbody>
                @foreach($facture->ligneFactures as $ligne)
                <tr>
                    <td class="left">{{ $ligne->quantite }} x {{ $ligne->article->nom }}</td>
                    <td class="right">{{ number_format($ligne->prix_total, 2) }} DH</td>
                </tr>
                @endforeach
            </tbody>
        </table>

        <div class="divider"></div>

        <table>
            @if($facture->remise > 0)
            <tr>
                <td class="left">{{ __('Sous-total:') }}</td>
                <td class="right">{{ number_format($facture->montant_total, 2) }} DH</td>
            </tr>
            <tr>
                <td class="left">{{ __('Remise:') }}</td>
                <td class="right">-{{ number_format($facture->remise, 2) }} {{ $facture->type_remise === 'pourcentage' ? '%' : ' DH' }}</td>
            </tr>
            @endif
            <tr class="total-row">
                <td class="left">{{ __('NET À PAYER:') }}</td>
                <td class="right">{{ number_format($facture->montant_net, 2) }} DH</td>
            </tr>
        </table>

        <div class="divider"></div>

        <table>
            @if($facture->montant_especes > 0)
            <tr><td class="left">{{ __('Espèces:') }}</td><td class="right">{{ number_format($facture->montant_especes, 2) }} DH</td></tr>
            @endif
            @if($facture->montant_carte > 0)
            <tr><td class="left">{{ __('Carte:') }}</td><td class="right">{{ number_format($facture->montant_carte, 2) }} DH</td></tr>
            @endif
            @if($facture->montant_cheque > 0)
            <tr><td class="left">{{ __('Chèque:') }}</td><td class="right">{{ number_format($facture->montant_cheque, 2) }} DH</td></tr>
            @endif
            @if($facture->monnaie_rendue > 0)
            <tr><td class="left">{{ __('Rendu:') }}</td><td class="right">{{ number_format($facture->monnaie_rendue, 2) }} DH</td></tr>
            @endif
        </table>

        <div class="divider"></div>
        <div class="center">
            <p>{{ __('Merci de votre visite !') }}</p>
            <p>{{ __('A bientôt') }}</p>
        </div>
    </div>
    @php
        $ticketLines = $facture->ligneFactures->map(fn ($ligne) => [
            'name' => $ligne->article->nom,
            'quantity' => $ligne->quantite,
            'total' => (float) $ligne->prix_total,
        ])->values();
    @endphp
    <script>
        window.addEventListener('load', async () => {
            const returnToRegister = @json(request()->boolean('return_to_register'));
            const data = {
                invoiceNumber: @json($facture->numero_facture),
                date: @json($facture->created_at->format('d/m/Y H:i')),
                total: @json((float) $facture->montant_net),
                lines: @json($ticketLines),
            };

            try {
                if (window.electronAPI && await window.electronAPI.printTicket(data)) {
                    if (returnToRegister) window.history.back();
                    return;
                }
            } catch (error) {
                console.error('Impression thermique indisponible :', error);
            }
            window.print();
            if (returnToRegister) window.history.back();
        });
    </script>
</body>
</html>
