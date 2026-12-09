<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>{{ __('Alerte stock faible') }}</title>
</head>
<body style="font-family: Arial, sans-serif; color: #1e293b; line-height: 1.5;">
    <div style="max-width: 600px; margin: 0 auto; padding: 24px;">
        <h2 style="color: #b91c1c;">{{ __('Alerte stock faible') }}</h2>
        <p>{{ __('Bonjour,') }}</p>
        <p>{{ __('Les articles suivants de l’organisation :organization sont sous leur seuil de stock minimum :', ['organization' => $organizationName]) }}</p>

        <table style="width: 100%; border-collapse: collapse; margin: 16px 0;">
            <thead>
                <tr style="background: #f1f5f9;">
                    <th style="padding: 8px; text-align: left; border-bottom: 1px solid #e2e8f0;">{{ __('Article') }}</th>
                    <th style="padding: 8px; text-align: right; border-bottom: 1px solid #e2e8f0;">{{ __('Stock') }}</th>
                    <th style="padding: 8px; text-align: right; border-bottom: 1px solid #e2e8f0;">{{ __('Seuil') }}</th>
                </tr>
            </thead>
            <tbody>
                @foreach($articles as $article)
                    <tr>
                        <td style="padding: 8px; border-bottom: 1px solid #f1f5f9;">{{ $article['nom'] }}</td>
                        <td style="padding: 8px; text-align: right; border-bottom: 1px solid #f1f5f9; color: #b91c1c; font-weight: bold;">{{ $article['quantite_stock'] }}</td>
                        <td style="padding: 8px; text-align: right; border-bottom: 1px solid #f1f5f9;">{{ $article['stock_minimum'] }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>

        <p>{{ __('Pensez à passer des commandes fournisseurs pour éviter les ruptures.') }}</p>
        <p style="color: #64748b; font-size: 12px;">{{ __('Cet email est envoyé automatiquement chaque jour par CaissePro.') }}</p>
    </div>
</body>
</html>
