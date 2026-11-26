<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Organisation Activée</title>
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
            <div class="logo-title">CaissePro</div>
            <p style="margin: 4px 0 0; color: #64748b; font-size: 14px;">Plateforme de gestion de caisse et magasin</p>
        </div>

        <div class="content">
            <p>Bonjour <strong>{{ $admin->name }}</strong>,</p>

            <p>Bonne nouvelle ! Votre organisation <strong>{{ $organization->name }}</strong> vient d'être <strong>validée et activée</strong> par le superviseur de la plateforme.</p>

            <div class="box">
                <p style="margin: 0 0 8px;"><strong>Statut :</strong> <span class="badge">Actif</span></p>
                <p style="margin: 0 0 8px;"><strong>Organisation :</strong> {{ $organization->name }} ({{ $organization->slug }})</p>
                <p style="margin: 0 0 8px;"><strong>Période d'essai :</strong> 14 jours gratuits</p>
                <p style="margin: 0;"><strong>Identifiant de connexion :</strong> {{ $admin->email }}</p>
            </div>

            <p style="text-align: center;">
                <a href="{{ route('login', ['espace' => 'caisse']) }}" class="btn">Accéder à mon espace CaissePro</a>
            </p>

            <p>Vous pouvez dès maintenant commencer à :</p>
            <ul>
                <li>Créer vos articles, catégories et prix</li>
                <li>Ouvrir vos premières sessions de caisse</li>
                <li>Enregistrer vos caissiers et gérants</li>
            </ul>

            <p>Bienvenue parmi nous !</p>

            <p style="margin-top: 24px;">Cordialement,<br><strong>L'équipe CaissePro</strong></p>
        </div>

        <div class="footer">
            Cet email a été envoyé automatiquement, merci de ne pas y répondre directement.
        </div>
    </div>
</body>
</html>
