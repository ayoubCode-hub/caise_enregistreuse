<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}">
<head>
    <meta charset="UTF-8">
    <title>{{ __('Facture') }} #{{ $facture->id }}</title>
    <style>
        body { font-family: DejaVu Sans, sans-serif; font-size: 12px; color: #1e293b; }
        .header { border-bottom: 2px solid #0f172a; padding-bottom: 12px; margin-bottom: 16px; }
        .header table { width: 100%; }
        .title { font-size: 22px; font-weight: bold; color: #0f172a; }
        .muted { color: #64748b; }
        table.lines { width: 100%; border-collapse: collapse; margin-top: 12px; }
        table.lines th { background: #f1f5f9; text-align: left; padding: 8px; border-bottom: 1px solid #cbd5e1; font-size: 11px; text-transform: uppercase; }
        table.lines td { padding: 8px; border-bottom: 1px solid #e2e8f0; }
        .totals { margin-top: 12px; margin-left: auto; width: 280px; }
        .totals td { padding: 4px 8px; }
        .totals .label { text-align: right; color: #64748b; }
        .totals .value { text-align: right; font-weight: bold; }
        .badge { display: inline-block; padding: 3px 10px; border-radius: 10px; font-size: 11px; font-weight: bold; }
        .badge-paid { background: #dcfce7; color: #166534; }
        .badge-pending { background: #fef3c7; color: #92400e; }
        .badge-cancelled { background: #fee2e2; color: #991b1b; }
        .footer { margin-top: 30px; font-size: 10px; color: #94a3b8; text-align: center; }
    </style>
</head>
<body>
    <div class="header">
        <table>
            <tr>
                <td>
                    <div class="title">{{ __('FACTURE') }}</div>
                    <div class="muted">N° {{ $facture->numero_facture ?? $facture->id }} — {{ $facture->created_at?->format('d/m/Y H:i') }}</div>
                </td>
                <td style="text-align: right;">
                    @php
                        $badgeClass = match($facture->statut) {
                            'payee' => 'badge-paid',
                            'annulee' => 'badge-cancelled',
                            default => 'badge-pending',
                        };
                    @endphp
                    <span class="badge {{ $badgeClass }}">{{ __($facture->statut) }}</span>
                    <div class="muted" style="margin-top: 6px;">
                        {{ __('Caissier') }} : {{ $facture->user?->name ?? '—' }}<br>
                        {{ __('Client') }} : {{ $facture->client?->nom ?? ($facture->client_nom ?? __('Comptoir')) }}
                    </div>
                </td>
            </tr>
        </table>
    </div>

    <table class="lines">
        <thead>
            <tr>
                <th>{{ __('Article') }}</th>
                <th style="text-align: center;">{{ __('Qté') }}</th>
                <th style="text-align: right;">{{ __('P.U. HT') }}</th>
                <th style="text-align: right;">{{ __('Remise') }}</th>
                <th style="text-align: right;">{{ __('Total HT') }}</th>
            </tr>
        </thead>
        <tbody>
            @foreach($facture->ligneFactures as $ligne)
                <tr>
                    <td>{{ $ligne->article?->nom ?? __('Produit supprimé') }}</td>
                    <td style="text-align: center;">{{ $ligne->quantite }}</td>
                    <td style="text-align: right;">{{ number_format((float) $ligne->prix_unitaire, 2, ',', ' ') }}</td>
                    <td style="text-align: right;">{{ number_format((float) $ligne->remise, 2, ',', ' ') }}</td>
                    <td style="text-align: right;">{{ number_format((float) $ligne->prix_net, 2, ',', ' ') }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>

    <table class="totals">
        <tr><td class="label">{{ __('Total HT') }}</td><td class="value">{{ number_format((float) $facture->montant_total, 2, ',', ' ') }} DH</td></tr>
        <tr><td class="label">{{ __('TVA') }}</td><td class="value">{{ number_format((float) $facture->montant_tva, 2, ',', ' ') }} DH</td></tr>
        @if((float) $facture->remise > 0)
            <tr><td class="label">{{ __('Remise') }}</td><td class="value">-{{ number_format((float) $facture->remise, 2, ',', ' ') }} DH</td></tr>
        @endif
        <tr style="border-top: 1px solid #cbd5e1;"><td class="label" style="font-size: 14px;">{{ __('Total TTC') }}</td><td class="value" style="font-size: 14px;">{{ number_format((float) $facture->montant_net, 2, ',', ' ') }} DH</td></tr>
        <tr><td class="label">{{ __('Payé') }}</td><td class="value" style="color: #166534;">{{ number_format((float) $facture->montant_paye, 2, ',', ' ') }} DH</td></tr>
        <tr><td class="label">{{ __('Reste à payer') }}</td><td class="value" style="color: #991b1b;">{{ number_format((float) $facture->montant_restant, 2, ',', ' ') }} DH</td></tr>
    </table>

    <div class="footer">
        {{ __('Document généré par CaissePro le') }} {{ now()->format('d/m/Y H:i') }}
    </div>
</body>
</html>
