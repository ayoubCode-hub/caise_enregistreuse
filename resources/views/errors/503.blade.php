<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}" dir="{{ app()->getLocale() === 'ar' ? 'rtl' : 'ltr' }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ __('Maintenance en cours — Caisse Enregistreuse') }}</title>
    <style>
        body {
            margin: 0;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            font-family: system-ui, -apple-system, BlinkMacSystemFont, "Segoe UI", sans-serif;
            background: #f8fafc;
            color: #0f172a;
            padding: 1.5rem;
        }
        .card {
            max-width: 480px;
            width: 100%;
            background: #ffffff;
            border: 1px solid #e2e8f0;
            border-radius: 12px;
            padding: 2rem;
            box-shadow: 0 10px 25px rgba(15, 23, 42, 0.06);
            text-align: center;
        }
        .badge {
            display: inline-block;
            padding: 0.25rem 0.75rem;
            border-radius: 9999px;
            background: #fef3c7;
            color: #92400e;
            font-size: 0.8rem;
            font-weight: 600;
            margin-bottom: 1rem;
        }
        h1 {
            margin: 0 0 0.75rem;
            font-size: 1.5rem;
        }
        p {
            margin: 0;
            color: #475569;
            line-height: 1.6;
        }
    </style>
</head>
<body>
    <div class="card">
        <span class="badge">{{ __('Maintenance planifiée') }}</span>
        <h1>{{ __('Mise à jour en cours') }}</h1>
        <p>
            {{ __('L\'application est temporairement indisponible pendant le déploiement d\'une mise à jour. Cette page se rechargera automatiquement dans quelques instants.') }}
        </p>
    </div>
</body>
</html>
