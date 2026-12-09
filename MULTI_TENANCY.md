# Système Multi-Tenant - Caisse Enregistreuse SaaS

## Vue d'ensemble

Le système a été transformé en une solution SaaS multi-tenant avec isolation par base de données. Chaque organisation (client) possède sa propre base de données, garantissant une séparation complète des données.

## Architecture

### Migrations centrales (`database/migrations`)

La commande `php artisan migrate` applique uniquement les migrations centrales.
Elles créent les tables de la plateforme : utilisateurs et authentification,
organisations, connexions aux bases tenant, cache et tâches.

### Migrations tenant (`database/migrations/tenant`)

Chaque base d’organisation reçoit les migrations métier : articles, factures,
clients, fournisseurs, caisse, commandes et rapports. Les migrations communes
des utilisateurs et de l’organisation sont également présentes dans ce dossier
pour créer les copies nécessaires aux relations métier.

Pour mettre à jour le schéma métier de toutes les organisations, utilisez :

```bash
php artisan tenant:migrate
```

Pour ne migrer qu’une organisation (remplacez `1` par son ID) :

```bash
php artisan tenant:migrate 1
```

Ces commandes appliquent les migrations manquantes sans supprimer les tables ou
les données existantes. Les migrations centrales et tenant ont chacune leur
propre historique dans leur base respective.

La séparation des fichiers ne supprime pas les anciennes tables métier déjà
créées dans la base centrale et ne transfère aucune donnée. Leur éventuel
nettoyage nécessite une vérification et une migration de données distinctes.

### Tables Centrales (Base de données principale)
- `organizations` : Informations sur les clients/organisations
- `organization_databases` : Connexions aux bases de données des tenants
- `users` : Utilisateurs du système (avec `organization_id` nullable pour les super-admins)

### Tables Tenant (Une par organisation)
Chaque organisation possède sa propre base de données avec toutes les tables métier :
- articles, factures, ligne_factures, caisse_sessions, clients, fournisseurs, etc.

Les connexions d’authentification et les métadonnées des organisations restent dans la base centrale. Les utilisateurs sont également copiés dans la base de leur organisation avec le même identifiant afin de préserver les relations avec les factures, les sessions de caisse et les autres données métier.

## Composants Créés

### 1. Modèles
- **Organization** : Gère les organisations, plans d'abonnement, limites
- **OrganizationDatabase** : Gère les connexions aux bases de données des tenants
- **User** : Mis à jour avec `organization_id`

### 2. Middleware
- **IdentifyTenant** : Identifie le tenant via le sous-domaine ou slug
- **SetTenantDatabase** : Configure la connexion à la base de données du tenant
- **IsSuperAdmin** : Vérifie si l'utilisateur est un super-administrateur

### 3. Commandes Artisan
```bash
# Créer un nouveau tenant
php artisan tenant:create

# Lister tous les tenants
php artisan tenant:list
```

### 4. Routes Super-Admin
- `/admin/dashboard` : Dashboard super-admin
- `/admin/organizations` : Gestion des organisations
- `/admin/organizations/create` : Créer une organisation via l'interface

## Plans d'Abonnement

| Plan | Utilisateurs | Terminaux | Prix suggéré |
|------|-------------|-----------|--------------|
| Trial | 2 | 1 | Gratuit (14 jours) |
| Starter | 2 | 1 | 29€/mois |
| Pro | 5 | 3 | 79€/mois |
| Enterprise | Illimité | Illimité | 199€/mois |

### Paiement d’un abonnement par Cash Plus

L’administrateur de l’organisation choisit une formule et une durée ; le montant
total est calculé et une demande de paiement en attente est enregistrée avec une
référence interne imprimable. Cette référence sert au rapprochement et n’est pas
un code de paiement Cash Plus.

Après avoir vérifié le versement sur le compte Cash Plus, le super-administrateur
confirme le montant reçu depuis le journal des transactions. Le montant doit
correspondre à la demande ; l’abonnement et ses quotas ne sont activés qu’après
cette confirmation. La vérification est manuelle tant qu’aucune intégration
officielle Cash Plus n’est configurée.

## Configuration Requise

### 1. Base de données MySQL
La connexion centrale doit utiliser MySQL. Elle sert à l’authentification, aux métadonnées de la plateforme et à créer les bases des organisations :

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=caisse_central
DB_USERNAME=root
DB_PASSWORD=
```

Le compte MySQL configuré dans `.env` (`DB_USERNAME`) doit pouvoir créer et supprimer des bases et disposer des droits de lecture/écriture nécessaires sur celles-ci. Il ne devrait idéalement pas être `root`.

#### Utilisateur MySQL dédié aux tenants (recommandé en production)

Par défaut, les connexions tenant réutilisent les identifiants centraux. Pour isoler les tenants de la base centrale, créez un second utilisateur MySQL limité aux bases `caisse_tenant_*` :

```sql
CREATE USER 'caisse_tenant'@'localhost' IDENTIFIED BY 'mot-de-passe-fort';
GRANT ALL PRIVILEGES ON `caisse_tenant_%`.* TO 'caisse_tenant'@'localhost';
FLUSH PRIVILEGES;
```

Puis dans `.env` :

```env
TENANT_DB_HOST=127.0.0.1
TENANT_DB_PORT=3306
TENANT_DB_USERNAME=caisse_tenant
TENANT_DB_PASSWORD=mot-de-passe-fort
```

Toutes les connexions vers les bases `caisse_tenant_*` (migrations, utilisateurs, données métier) utiliseront alors cet utilisateur, qui n'a **aucun droit** sur `caisse_central`. La création/suppression physique des bases reste assurée par la connexion centrale (`DB_USERNAME`).

Si `TENANT_DB_USERNAME` n'est pas défini, les tenants utilisent les identifiants centraux (comportement de repli, acceptable en développement). Les colonnes `database_username` / `database_password` de `organization_databases` sont volontairement ignorées : les identifiants par tenant ne sont pas stockés en base pour des raisons de sécurité.

### 2. Configuration DNS

Pour utiliser les sous-domaines :
- Configurez un wildcard DNS : `*.votre-domaine.com` → votre serveur
- Exemple : `monmagasin.caisse-saas.com` pointe vers votre application

### 3. Configuration Web Server (Apache/Nginx)

**Apache (.htaccess) :**
```apache
RewriteCond %{HTTP_HOST} ^([^.]+)\.votre-domaine\.com$
RewriteRule ^(.*)$ http://votre-domaine.com/$1?tenant=%1 [L,QSA]
```

**Nginx :**
```nginx
server {
    server_name *.votre-domaine.com;
    # ... votre configuration
}
```

## Utilisation

### Créer un tenant via commande

```bash
php artisan tenant:create
```

Le script vous demandera :
- Nom de l'organisation
- Email
- Slug (identifiant unique)
- Plan d'abonnement
- Informations de l'administrateur

Pour provisionner une organisation existante qui n'a pas encore de base dédiée (remplacez `1` par son ID) :

```bash
php artisan tenant:provision 1
```

Cette commande refuse d'écraser une base physique ou une configuration tenant déjà présente. Elle exécute les migrations et copie les comptes de l'organisation depuis la base centrale.

### Créer un tenant via l'interface

1. Connectez-vous en tant que super-admin (utilisateur sans `organization_id`)
2. Allez dans `/admin/organizations`
3. Cliquez sur "Nouvelle Organisation"
4. Remplissez le formulaire
5. Le système crée automatiquement `caisse_tenant_<slug>`, exécute les migrations et crée une copie tenant de l'administrateur

### Accéder à un tenant

L’utilisateur se connecte avec son e-mail et son mot de passe dans la base centrale. L’application retrouve son organisation, puis sélectionne sa base de données pour les requêtes métier. Les opérations du super-admin restent sur la base centrale.

En local, l’accès se fait depuis la page de connexion habituelle. Les sous-domaines nécessitent en plus la configuration DNS et serveur web ci-dessous.

Via sous-domaine :
```
http://monmagasin.caisse-saas.com
```

Via URL avec slug :
```
http://caisse-saas.com/monmagasin
```

## Sécurité

1. **Isolation des données** : Chaque tenant a sa propre base de données
2. **Middleware de protection** : Vérification automatique de l'abonnement
3. **Limites de ressources** : Vérification des limites utilisateurs/terminaux
4. **Séparation des rôles** : Super-admin vs Admin de tenant

## Prochaines Étapes Recommandées

1. **Système de paiement** : Intégrer Stripe pour les abonnements
2. **Domaines personnalisés** : Permettre aux clients d'utiliser leur propre domaine
3. **API pour les applications** : Créer une API REST pour les applications mobiles
4. **Backups automatiques** : Mettre en place des backups par tenant
5. **Monitoring** : Surveiller l'utilisation des ressources par tenant
6. **Emails transactionnels** : Notifications pour les renouvellements, expirations

## Migration de l'existant

Si vous avez des données existantes dans SQLite :

1. Créez une organisation "Migration"
2. Exportez vos données SQLite
3. Importez-les dans la base de données du tenant
4. Supprimez les anciennes tables SQLite ou mettez à jour la connexion

## Déploiement

Pour le déploiement en production :

1. Configurez MySQL avec les permissions nécessaires
2. Configurez le wildcard DNS
3. Configurez le web server pour les sous-domaines
4. Mettez en place des backups automatiques
5. Configurez un système de monitoring
6. Définissez un système de logs par tenant

## Support

Pour toute question ou problème :
- Vérifiez les logs Laravel : `storage/logs/laravel.log`
- Vérifiez les logs MySQL
- Testez la connexion à la base de données du tenant
