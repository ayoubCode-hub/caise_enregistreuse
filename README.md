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
| Starter | 2 | 1 | 29€/mois |
| Pro | 5 | 3 | 79€/mois |
| Enterprise | Illimité | Illimité | 199€/mois |

## Configuration DNS

Pour utiliser les sous-domaines (ex: `monmagasin.caisse-saas.com`), configurez un wildcard DNS :

```
*.votre-domaine.com -> votre serveur
```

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
