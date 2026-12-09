#!/bin/bash
# =============================================================
# deploy.sh — Script de déploiement production
# Caisse Enregistreuse SaaS — Laravel
# =============================================================
# Usage : bash deploy.sh
# Pré-requis : .env configuré, composer & npm installés côté serveur
# =============================================================

set -e  # Arrêt immédiat en cas d'erreur

echo "======================================================"
echo " Déploiement Production — Caisse Enregistreuse SaaS  "
echo "======================================================"

# 1. Passer en mode maintenance (bloque les requêtes utilisateurs)
echo "[1/9] Activation du mode maintenance..."
php artisan down --render="errors.503" --refresh=15

# 2. Mise à jour du code source
echo "[2/9] Mise à jour du code source..."
git pull origin main

# 3. Installation des dépendances PHP (sans les packages de dev)
echo "[3/9] Installation des dépendances Composer..."
composer install --no-dev --optimize-autoloader --no-interaction

# 4. Installation et compilation des assets frontend
# NB : npm ci complet requis — vite/tailwind sont des devDependencies
# nécessaires au build. On peut élaguer ensuite avec npm prune --omit=dev.
echo "[4/9] Compilation des assets frontend..."
npm ci
npm run build
npm prune --omit=dev 2>/dev/null || true

# 5. Migrations de base de données
echo "[5/9] Migrations de la base centrale..."
php artisan migrate --force

echo "[5b/9] Migrations des bases tenants..."
php artisan tenant:migrate

# 6. Vider et regénérer les caches Laravel
echo "[6/9] Génération des caches..."
php artisan config:clear
php artisan route:clear
php artisan view:clear
php artisan config:cache
php artisan route:cache
php artisan view:cache
php artisan event:cache

# 7. Recréer le lien symbolique storage
echo "[7/9] Lien symbolique public/storage..."
php artisan storage:link --force

# 8. Permissions des dossiers (Linux/Mac uniquement)
if [ "$(uname)" != "MINGW"* ] && [ "$(uname)" != "CYGWIN"* ]; then
    echo "[8/9] Application des permissions..."
    chown -R www-data:www-data storage bootstrap/cache
    chmod -R 775 storage bootstrap/cache
else
    echo "[8/9] (Windows — permissions ignorées)"
fi

# 9. Sortir du mode maintenance
echo "[9/9] Désactivation du mode maintenance..."
php artisan up

echo ""
echo "======================================================"
echo " Déploiement terminé avec succès ! "
echo "======================================================"
