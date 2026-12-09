<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ __('Référence de paiement') }} {{ $payment->reference }}</title>
    <style>
        body { font-family: Arial, sans-serif; color: #0f172a; margin: 0; background: #f1f5f9; }
        .receipt { max-width: 640px; margin: 40px auto; padding: 32px; background: white; border: 1px solid #cbd5e1; border-radius: 16px; }
        .muted { color: #475569; }
        .reference { margin: 24px 0; padding: 18px; text-align: center; border: 2px dashed #047857; border-radius: 12px; font-size: 24px; font-weight: 800; letter-spacing: 2px; }
        .amount { font-size: 28px; font-weight: 800; }
        button { padding: 12px 18px; color: white; background: #047857; border: 0; border-radius: 8px; font-weight: 700; cursor: pointer; }
        @media print {
            body { background: white; }
            .receipt { margin: 0 auto; border: 0; }
            button { display: none; }
        }
    </style>
</head>
<body>
    <main class="receipt">
        <p class="muted">{{ __('Demande de règlement d’abonnement') }}</p>
        <h1>{{ __('Référence de paiement') }}</h1>
        <p><strong>{{ __('Organisation :') }}</strong> {{ $payment->organization->name }}</p>
        <p><strong>{{ __('Formule :') }}</strong> {{ ucfirst($payment->plan) }} —{{ __('mois') }}</p>
        <p class="amount">{{ number_format((float) $payment->amount, 2, ',', ' ') }} {{ $payment->currency }}</p>
        <div class="reference">{{ $payment->reference }}</div>
        <p><strong>{{ __('Référence interne :') }}</strong> {{ __('présentez-la lors du règlement chez Cash Plus afin que le paiement puisse être rapproché de votre organisation.') }}</p>
        <p class="muted"><strong>{{ __('Important :') }}</strong> {{ __('cette référence est interne à l’application. Ce document n’est pas une confirmation de paiement. L’abonnement sera activé après vérification de la réception des fonds.') }}</p>
        <p class="muted">{{ __('Émis le') }} {{ $payment->created_at->format('d/m/Y à H:i') }}</p>
        <button type="button" onclick="window.print()">{{ __('Imprimer la référence') }}</button>
    </main>
</body>
</html>
