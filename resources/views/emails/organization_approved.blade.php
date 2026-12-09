<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ __('Organisation Activée') }}</title>
    <style>
        body { font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, Helvetica, Arial, sans-serif; background-color: #f8fafc; color: #1e293b; margin: 0; padding: 24px; }
        .container { max-width: 600px; margin: 0 auto; background: #ffffff; border-radius: 12px; border: 1px solid #e2e8f0; padding: 32px; }
        .header { text-align: center; border-bottom: 1px solid #f1f5f9; padding-bottom: 20px; margin-bottom: 24px; }
        .logo-title { font-size: 24px; font-weight: bold; color: #1d4ed8; }
        .content { line-height: 1.6; font-size: 15px; }
        .badge { display: inline-block; padding: 4px 10px; font-size: 13px; font-weight: 600; border-radius: 9999px; background-color: #dcfce7; color: #166534; }
        .box { background-color: #f8fafc; border: 1px solid #e2e8f0; border-radius: 8px; padding: 16px; margin: 20px 0; }
        .btn { display: inline-block; padding: 12px 24px; background-color: #1d4ed8; color: #ffffff !important; text-decoration: none; border-radius: 8px; font-weight: 600; text-align: center; margin: 20px 0; }
        .footer { text-align: center; font-size: 12px; color: #64748b; margin-top: 32px; border-top: 1px solid #f1f5f9; padding-top: 16px; }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <div class="logo-title">{{ __('CaissePro') }}</div>
            <p style="margin: 4px 0 0; color: #64748b; font-size: 14px;">{{ __('Plateforme de gestion de caisse et magasin') }}</p>
        </div>

        <div class="content">
            <p>{{ __('Bonjour') }} <strong>{{ $admin->name }}</strong>,</p>

            <p>{{ __('Bonne nouvelle ! Votre organisation') }} <strong>{{ $organization->name }}</strong> {{ __('vient d\'être') }} <strong>{{ __('validée et activée') }}</strong> {{ __('par le superviseur de la plateforme.') }}</p>

            <div class="box">
                <p style="margin: 0 0 8px;"><strong>{{ __('Statut :') }}</strong> <span class="badge">{{ __('Actif') }}</span></p>
                <p style="margin: 0 0 8px;"><strong>{{ __('Organisation :') }}</strong> {{ $organization->name }} ({{ $organization->slug }})</p>
                <p style="margin: 0 0 8px;"><strong>{{ __('Période d\'essai :') }}</strong> {{ __('14 jours gratuits') }}</p>
                <p style="margin: 0;"><strong>{{ __('Identifiant de connexion :') }}</strong> {{ $admin->email }}</p>
            </div>

            <p style="text-align: center;">
                <a href="{{ route('login', ['espace' => 'caisse']) }}" class="btn">{{ __('Accéder à mon espace CaissePro') }}</a>
            </p>

            <p>{{ __('Vous pouvez dès maintenant commencer à :') }}</p>
            <ul>
                <li>{{ __('Créer vos articles, catégories et prix') }}</li>
                <li>{{ __('Ouvrir vos premières sessions de caisse') }}</li>
                <li>{{ __('Enregistrer vos caissiers et gérants') }}</li>
            </ul>

            <p>{{ __('Bienvenue parmi nous !') }}</p>

            <p style="margin-top: 24px;">{{ __('Cordialement,') }}<br><strong>{{ __('L\'équipe CaissePro') }}</strong></p>
        </div>

        <div class="footer">
            {{ __('Cet email a été envoyé automatiquement, merci de ne pas y répondre directement.') }}
        </div>
    </div>
</body>
</html>
