<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ __('Demande reçue') }}</title>
    <style>
        body { font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, Helvetica, Arial, sans-serif; background-color: #f8fafc; color: #1e293b; margin: 0; padding: 24px; }
        .container { max-width: 600px; margin: 0 auto; background: #ffffff; border-radius: 12px; border: 1px solid #e2e8f0; padding: 32px; }
        .header { text-align: center; border-bottom: 1px solid #f1f5f9; padding-bottom: 20px; margin-bottom: 24px; }
        .logo-title { font-size: 24px; font-weight: bold; color: #1d4ed8; }
        .content { line-height: 1.6; font-size: 15px; }
        .badge { display: inline-block; padding: 4px 10px; font-size: 13px; font-weight: 600; border-radius: 9999px; background-color: #fef3c7; color: #92400e; }
        .box { background-color: #f8fafc; border: 1px solid #e2e8f0; border-radius: 8px; padding: 16px; margin: 20px 0; }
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

            <p>{{ __('Nous vous remercions d\'avoir créé votre espace organisation') }} <strong>{{ $organization->name }}</strong> {{ __('sur CaissePro.') }}</p>

            <div class="box">
                <p style="margin: 0 0 8px;"><strong>{{ __('Statut de votre demande :') }}</strong> <span class="badge">{{ __('En attente de validation') }}</span></p>
                <p style="margin: 0 0 8px;"><strong>{{ __('Identifiant de l\'organisation :') }}</strong> {{ $organization->slug }}</p>
                <p style="margin: 0;"><strong>{{ __('E-mail administrateur :') }}</strong> {{ $admin->email }}</p>
            </div>

            <p>{{ __('Pour des raisons de conformité et de sécurité, chaque nouvel espace client est vérifié et activé par notre équipe de supervision avant toute opération.') }}</p>

            <p>{{ __('Dès que votre espace sera validé par notre superviseur, vous recevrez un email de confirmation et vous pourrez immédiatement vous connecter et configurer votre caisse.') }}</p>

            <p>{{ __('Si vous avez des questions, notre support reste à votre entière disposition.') }}</p>

            <p style="margin-top: 24px;">{{ __('Cordialement,') }}<br><strong>{{ __('L\'équipe CaissePro') }}</strong></p>
        </div>

        <div class="footer">
            {{ __('Cet email a été envoyé automatiquement, merci de ne pas y répondre directement.') }}
        </div>
    </div>
</body>
</html>
