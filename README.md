# Caisse Enregistreuse - SaaS Multi-Tenant

Application Laravel SaaS de gestion de caisse, ventes, articles, stocks, commandes fournisseurs, clients et fidélité. Solution multi-tenant avec isolation par base de données pour les clients.

## 🌟 Caractéristiques

- **Multi-tenant** : Chaque client a sa propre base de données isolée
- **Plans d'abonnement** : Trial, Starter, Pro, Enterprise
- **Gestion complète** : Articles, clients, fournisseurs, commandes, factures
- **Rapports avancés** : Ventes, marges, stocks, fidélité
- **Système de caisse** : Sessions, terminaux, mouvements de caisse
- **Fidélité client** : Points de fidélité et crédits
- **Multi-langue** : Français, Anglais, Arabe (RTL supporté)

## Installation

Prérequis : PHP 8.2+, MySQL/MariaDB, Composer et Node.js/npm.

```powershell
composer install
Copy-Item .env.example .env
php artisan key:generate
```

Configurez MySQL dans `.env` :

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=caisse_central
DB_USERNAME=root
DB_PASSWORD=
```

Préparer l'application :

```powershell
php artisan migrate --seed
php artisan storage:link
npm install
npm run build
php artisan serve
```

## Rôles

- **Super-Admin** : Gestion des organisations et du système SaaS
- **Administrateur (Tenant)** : Gestion complète de l'organisation
- **Gérant** : Gestion des articles, stocks, clients, fournisseurs, commandes et rapports
- **Caissier** : Opérations de caisse et accès à ses propres sessions

## Règles métier principales

- Une facture est payée uniquement quand le montant enregistré couvre son montant net
- Les montants sont en dirhams marocains (DH/MAD)
- Points de fidélité : 1 point par 100 DH nets
- Retours : Rembourse au prorata, remise en stock, retrait de points
- Commandes fournisseur : Augmentent le stock à réception
- Coûts d'achat : Enregistrés sur les nouvelles lignes de facture
- Conservation de l'historique : Pas de suppression des factures payées
- Remise gérant : Plafonnée à 500 DH

## Multi-Tenancy

### Créer un nouveau tenant via commande

```bash
php artisan tenant:create
```

### Lister tous les tenants

```bash
php artisan tenant:list
```

### Gestion via interface

1. Connectez-vous en tant que super-admin (`super@caisse.com`)
2. Accédez à `/admin/dashboard`
3. Gérez les organisations via `/admin/organizations`

### Plans d'abonnement

| Plan | Utilisateurs | Terminaux | Prix suggéré |
|------|-------------|-----------|--------------|
| Trial | 2 | 1 | Gratuit (14 jours) |
| Starter | 2 | 1 | 290 DHs/mois |
| Pro | 5 | 3 | 690 DHs/mois |
| Enterprise | Illimité | Illimité | 1 490 DHs/mois |

## Configuration email (SMTP)

L'application envoie des emails transactionnels : confirmation d'inscription d'organisation, approbation et rejet par le super-admin.

**Développement local** : `MAIL_MAILER=log` écrit les emails dans `storage/logs/laravel.log` — aucun serveur SMTP requis.

**Production** : configurez un vrai SMTP dans `.env` :

```env
MAIL_MAILER=smtp
MAIL_HOST=smtp.votre-fournisseur.com
MAIL_PORT=587
MAIL_USERNAME=votre@email.com
MAIL_PASSWORD=mot-de-passe
MAIL_SCHEME=tls
MAIL_FROM_ADDRESS="noreply@votre-domaine.com"
MAIL_FROM_NAME="${APP_NAME}"
```

Vérifier la configuration à tout moment :

```bash
php artisan mail:test votre@email.com
```

## Configuration DNS

Pour utiliser les sous-domaines (ex: `monmagasin.caisse-saas.com`), configurez un wildcard DNS :

```
*.votre-domaine.com -> votre serveur
```

## Déploiement

### Prérequis serveur

- PHP 8.2+ avec extensions : `pdo_mysql`, `mbstring`, `gd` (images), `curl`, `zip`, `bcmath`
- MySQL 8+ ou MariaDB 10.4+
- Node.js 20+ **ou** builder les assets en local et déployer `public/build`
- Composer 2, un serveur web (Nginx/Apache) avec `public/` comme document root
- HTTPS obligatoire en production (`SESSION_SECURE_COOKIE=true`)

### Procédure

```bash
# Sur le serveur (code source + .env production déjà en place)
bash deploy.sh
```

`deploy.sh` effectue : mode maintenance → `git pull` → `composer install --no-dev` → build assets → migrations centrales + tenants → caches → `storage:link` → permissions → sortie de maintenance.

**Notes :**
- Le script suppose un dépôt git sur `main` et un serveur Linux (`www-data`). Adaptez les chemins/la permission si votre utilisateur diffère.
- Les bases tenants sont migrées via `php artisan tenant:migrate` — vérifiez que `TENANT_DB_*` est configuré si vous utilisez l'utilisateur MySQL dédié.
- Après le déploiement : `php artisan super-admin:create <nom> <email>` pour créer le premier compte, puis `php artisan db:seed` si nécessaire (`INITIAL_ADMIN_PASSWORD` requis, ≥16 caractères).
- Sauvegardez `storage/app/public` (images articles) et les dumps `caisse_central` + `caisse_tenant_*`.

## Tests

```powershell
php artisan test
npm test
npm run build
```

## Documentation

Voir `MULTI_TENANCY.md` pour une documentation détaillée du système multi-tenant.

## Sécurité

- Isolation des données par base de données
- Vérification automatique de l'abonnement
- Limites de ressources par plan
- Séparation des rôles (Super-Admin vs Admin Tenant)
