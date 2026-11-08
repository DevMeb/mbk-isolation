#!/bin/bash
set -e
APP_DIR="/var/www/lum"
COMPOSE="docker compose -f docker-compose.prod.yml"
APP_CONTAINER="lum_app"

cd "$APP_DIR"

# 1. Pull + Build + Démarrage
git pull origin main
$COMPOSE build
$COMPOSE up -d

# 2. Injection du .env (jamais bind mount ni env_file)
docker cp .env "$APP_CONTAINER":/var/www/html/.env
docker exec "$APP_CONTAINER" chown www-data:www-data /var/www/html/.env

# 3. Clear config (un cache précédent peut contenir des valeurs obsolètes)
$COMPOSE exec app php artisan config:clear

# 4. Attente de MySQL (bornée : on abandonne après ~2 min plutôt que de boucler
#    indéfiniment sur un .env mal configuré, set -e n'interrompt pas un until).
for i in $(seq 1 40); do
    if $COMPOSE exec app php artisan db:show > /dev/null 2>&1; then
        break
    fi
    if [ "$i" -eq 40 ]; then
        echo "Erreur : base de données injoignable après 2 min (vérifier le .env)." >&2
        exit 1
    fi
    echo "Attente de la base de données... ($i/40)"
    sleep 3
done

# 5. Clé Laravel (première fois seulement)
if ! grep -q "^APP_KEY=base64:" .env; then
    APP_KEY=$($COMPOSE exec app php artisan key:generate --show)
    sed -i "s|^APP_KEY=.*|APP_KEY=$APP_KEY|" .env
    docker cp .env "$APP_CONTAINER":/var/www/html/.env
    docker exec "$APP_CONTAINER" chown www-data:www-data /var/www/html/.env
fi

# 6. Lien de stockage public
$COMPOSE exec app php artisan storage:link 2>/dev/null || true

# 7. Migrations + Seeders (seeders idempotents)
$COMPOSE exec app php artisan migrate --force
$COMPOSE exec app php artisan db:seed --force

# 7b. Purge du cache applicatif (entrées périmées d'un déploiement précédent :
# une valeur cachée par l'ancien code peut être incompatible avec le nouveau).
$COMPOSE exec app php artisan cache:clear

# 8. Permissions storage (les commandes artisan tournent en root)
$COMPOSE exec app chown -R www-data:www-data storage bootstrap/cache

# 9. Cache Laravel (APRÈS le .env complet + les migrations)
$COMPOSE exec app php artisan config:cache
$COMPOSE exec app php artisan route:cache
$COMPOSE exec app php artisan view:cache

echo "Déploiement terminé avec succès."
