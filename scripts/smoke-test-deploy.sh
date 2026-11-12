#!/bin/bash
# Smoke test LOCAL de deploy.sh, de bout en bout (jamais utilisé en production).
# Lance deploy.sh deux fois sur une stack Docker locale, puis vérifie : site
# joignable, worker actif, contenu non dupliqué, devis réellement traité par la
# file, app injoignable depuis sites_network. Nettoie tout à la fin (down -v).
set -uo pipefail

ROOT="$(cd "$(dirname "$0")/.." && pwd)"
cd "$ROOT" || exit 1

COMPOSE="docker compose -p mbk-isolation -f docker-compose.prod.yml"
CURL_IMAGE="curlimages/curl:8.17.0"
export CURL="docker run --rm --network sites_network $CURL_IMAGE"
FAILS=0
CREATED_NETWORK=0
ENV_BACKUP=""

pass() { echo "  OK   $1"; }
fail() { echo "  FAIL $1"; FAILS=$((FAILS + 1)); }
check() { if [ "$2" = "$3" ]; then pass "$1 ($2)"; else fail "$1 : attendu '$3', obtenu '$2'"; fi; }

# shellcheck disable=SC2329 # appelée par trap EXIT
cleanup() {
    echo "== Nettoyage"
    $COMPOSE down -v --remove-orphans >/dev/null 2>&1
    [ "$CREATED_NETWORK" = 1 ] && docker network rm sites_network >/dev/null 2>&1
    rm -f .env
    if [ -n "$ENV_BACKUP" ]; then mv "$ENV_BACKUP" .env; fi
}
trap cleanup EXIT

# Réseau externe attendu par le compose (existe sur le VPS)
if ! docker network inspect sites_network >/dev/null 2>&1; then
    docker network create sites_network >/dev/null
    CREATED_NETWORK=1
fi

# .env de test (le .env de développement local est mis de côté puis restauré)
if [ -f .env ]; then
    ENV_BACKUP="$(mktemp "$ROOT/.env.smoke-backup.XXXXXX")"
    mv .env "$ENV_BACKUP"
fi
ROOT_PW="$(head -c 24 /dev/urandom | base64 | tr -dc A-Za-z0-9)"
sed -e "s|^APP_URL=.*|APP_URL=http://mbk_web|" \
    -e "s|^MAIL_MAILER=.*|MAIL_MAILER=log|" \
    -e "s|^SESSION_SECURE_COOKIE=.*|SESSION_SECURE_COOKIE=false|" \
    -e "s|^DB_PASSWORD=.*|DB_PASSWORD=$(head -c 24 /dev/urandom | base64 | tr -dc A-Za-z0-9)|" \
    -e "s|^DB_ROOT_PASSWORD=.*|DB_ROOT_PASSWORD=$ROOT_PW|" \
    -e "s|^ADMIN_EMAIL=.*|ADMIN_EMAIL=gerant@example.com|" \
    -e "s|^ADMIN_PASSWORD=.*|ADMIN_PASSWORD=Smoke-test-gerant-42|" \
    -e "s|^COMPANY_LEGAL_FORM=.*|COMPANY_LEGAL_FORM=SAS|" \
    -e "s|^COMPANY_ADDRESS=.*|COMPANY_ADDRESS=\"1 rue du Test, 75001 Paris\"|" \
    -e "s|^COMPANY_SIRET=.*|COMPANY_SIRET=12345678900011|" \
    -e "s|^COMPANY_VAT=.*|COMPANY_VAT=FR00123456789|" \
    .env.production.example > .env
chmod 600 .env

run_deploy() {
    SKIP_GIT_PULL=1 APP_DIR="$ROOT" HEALTH_URL="http://mbk_web/" HEALTH_RESOLVE="" ./deploy.sh > "$1" 2>&1
}
count() { docker exec mbk_db mysql -uroot -p"$ROOT_PW" -N -e "SELECT COUNT(*) FROM mbk_isolation.$1" 2>/dev/null; }
http() { $CURL -s -o /dev/null -w '%{http_code}' "$1"; }

LOG_DIR="$(mktemp -d)"

echo "== 1. Premier déploiement"
run_deploy "$LOG_DIR/deploy1.log"; rc=$?
check "deploy.sh (1) code de sortie" "$rc" 0
[ "$rc" = 0 ] || tail -20 "$LOG_DIR/deploy1.log"
check "mbk_queue en marche" "$(docker inspect -f '{{.State.Running}}' mbk_queue 2>/dev/null)" true
check "mbk_scheduler en marche" "$(docker inspect -f '{{.State.Running}}' mbk_scheduler 2>/dev/null)" true
check "GET /login" "$(http http://mbk_web/login)" 200
check "GET /admin sans connexion → redirection" "$(http http://mbk_web/admin)" 302
check "compte de gestion créé" "$(count users)" 1
check "GET /" "$(http http://mbk_web/)" 200
check "GET /services" "$(http http://mbk_web/services)" 200
check "GET /index.php → 301 (doublon de l'accueil)" "$(http http://mbk_web/index.php)" 301
check "GET /realisations vide → 404" "$(http http://mbk_web/realisations)" 404
# lecture complète avant grep : `grep -q` fermerait le tube en cours de transfert (pipefail → faux échec)
home_html=$($CURL -s http://mbk_web/)
if grep -q "MBK ISOLATION" <<<"$home_html"; then pass "accueil contient MBK ISOLATION"; else fail "accueil sans MBK ISOLATION"; fi
# Rendu serveur : le contenu (H1) est dans le HTML envoyé, et les meta ne sont pas doublées
check "mbk_ssr en bonne santé" "$(docker inspect -f '{{.State.Health.Status}}' mbk_ssr 2>/dev/null)" healthy
check "accueil pré-rendu (H1 dans le HTML)" "$(grep -c '<h1' <<<"$home_html")" 1
# Dans le <head> seulement : les SVG du corps (carte, gaine) ont leur propre <title> d'accessibilité
home_head=$(sed -n '/<head>/,/<\/head>/p' <<<"$home_html")
check "une seule balise title dans le head" "$(grep -o '<title' <<<"$home_head" | wc -l)" 1
check "une seule meta description" "$(grep -o 'name="description"' <<<"$home_head" | wc -l)" 1

echo "== 1b. app recréé seul avec une autre IP (déploiement de code PHP seul) : le site doit répondre"
APP_NET=$(docker inspect -f '{{range $k, $v := .NetworkSettings.Networks}}{{$k}}{{end}}' mbk_app)
ip_avant=$(docker inspect -f '{{range .NetworkSettings.Networks}}{{.IPAddress}}{{end}}' mbk_app)
docker rm -f mbk_app >/dev/null
# Un container de passage prend l'IP libérée : app en reçoit forcément une autre
docker run -d --rm --name mbk_ip-test --network "$APP_NET" "$CURL_IMAGE" sleep 120 >/dev/null
$COMPOSE up -d --no-start --no-deps app >/dev/null 2>&1
tar -C "$ROOT" --owner=82 --group=82 --mode=600 -cf - .env | docker cp -a - mbk_app:/var/www/html/
$COMPOSE start app >/dev/null 2>&1
ip_apres=$(docker inspect -f '{{range .NetworkSettings.Networks}}{{.IPAddress}}{{end}}' mbk_app)
if [ "$ip_avant" != "$ip_apres" ]; then pass "IP de app changée ($ip_avant → $ip_apres)"; else fail "IP de app inchangée, test non concluant"; fi
code=""; for _ in $(seq 1 10); do code=$(http http://mbk_web/); [ "$code" = 200 ] && break; sleep 2; done
check "GET / après recréation de app seul" "$code" 200
docker rm -f mbk_ip-test >/dev/null 2>&1

echo "== 1c. SSR injoignable juste avant le contrôle de fin de déploiement : pas d'échec à tort"
# Une requête pendant que mbk_ssr est arrêté pose la pause de 30 s (App\Seo\ServiceSsr) ;
# le service revient aussitôt, mais un contrôle en un seul essai échouerait pendant la pause.
docker stop mbk_ssr >/dev/null
$CURL -s -o /dev/null http://mbk_web/
docker start mbk_ssr >/dev/null
for _ in $(seq 1 30); do [ "$(docker inspect -f '{{.State.Health.Status}}' mbk_ssr)" = healthy ] && break; sleep 2; done
ESSAIS=1 HEALTH_RESOLVE="" scripts/verifier-prerendu.sh http://mbk_web/ >/dev/null 2>&1; rc_unique=$?
check "un seul essai pendant la pause échoue (preuve que la pause est active)" "$rc_unique" 1
HEALTH_RESOLVE="" scripts/verifier-prerendu.sh http://mbk_web/ >/dev/null 2>&1; rc=$?
check "contrôle du pré-rendu avec nouveaux essais : réussit après la pause" "$rc" 0

echo "== 2. Contenu seedé"
check "services" "$(count services)" 4
check "chantiers" "$(count chantiers)" 0
check "certifications" "$(count certifications)" 0

echo "== 3. Second déploiement (base conservée, pas de doublon)"
run_deploy "$LOG_DIR/deploy2.log"; rc=$?
check "deploy.sh (2) code de sortie" "$rc" 0
[ "$rc" = 0 ] || tail -20 "$LOG_DIR/deploy2.log"
check "services après redéploiement" "$(count services)" 4
check "chantiers après redéploiement" "$(count chantiers)" 0
check "certifications après redéploiement" "$(count certifications)" 0

echo "== 4. Devis traité par la file d'attente"
SERVICE_ID="$(docker exec mbk_db mysql -uroot -p"$ROOT_PW" -N -e "SELECT id FROM mbk_isolation.services ORDER BY id LIMIT 1" 2>/dev/null)"
code=$(docker run --rm --network sites_network --entrypoint sh "$CURL_IMAGE" -c '
    j=/tmp/jar
    curl -s -c $j -b $j -o /dev/null http://mbk_web/devis
    t=$(grep XSRF-TOKEN $j | awk "{print \$7}" | sed "s/%3D/=/g")
    curl -s -c $j -b $j -o /dev/null -w "%{http_code}" -X POST http://mbk_web/devis \
      -H "X-XSRF-TOKEN: $t" -H "Referer: http://mbk_web/devis" \
      --data-urlencode "name=Jean Test" --data-urlencode "email=jean.test@example.com" \
      --data-urlencode "phone=0601020304" --data-urlencode "client_type=professionnel" \
      --data-urlencode "service_id='"$SERVICE_ID"'" --data-urlencode "location=Lyon" \
      --data-urlencode "message=Smoke test du déploiement"')
check "POST /devis" "$code" 302
done_seen=0
for _ in $(seq 1 15); do
    if docker logs mbk_queue 2>&1 | grep -q "NewQuoteRequestMail.*DONE"; then done_seen=1; break; fi
    sleep 2
done
check "mail traité par mbk_queue (DONE)" "$done_seen" 1
check "table jobs vide" "$(count jobs)" 0
check "demande enregistrée" "$(count quote_requests)" 1

echo "== 4b. Demande → devis → facture d'acompte, PDF conservé dans le volume storage"
facture=$(docker exec -u www-data mbk_app php artisan tinker --execute='
    $devis = app(App\Billing\Actions\CreerDevisDepuisDemande::class)->handle(App\Quotes\Models\QuoteRequest::firstOrFail());
    $devis = app(App\Billing\Actions\EnregistrerDevis::class)->handle(["client_id" => $devis->client_id, "chantier_code_postal" => "69001", "chantier_ville" => "Lyon",
        "lignes" => [["designation" => "Calorifuge", "quantite" => "100", "unite" => "m²", "prix_unitaire_centimes" => 1300]]], $devis);
    $devis->client->update(["adresse" => "1 rue du Test", "code_postal" => "69001", "ville" => "Lyon", "siren" => "123456789"]);
    $devis->update(["statut" => App\Billing\StatutDevis::Accepte]);
    $f = app(App\Billing\Actions\EmettreFactureAcompte::class)->handle($devis->fresh());
    echo $f->numero, " ", strlen(Illuminate\Support\Facades\Storage::disk("local")->get($f->pdf_path));' 2>&1 | tail -1)
check "facture F-AAAA-001 émise" "$(cut -d' ' -f1 <<<"$facture")" "F-$(date +%Y)-001"
if [ "$(cut -d' ' -f2 <<<"$facture")" -gt 10000 ] 2>/dev/null; then pass "PDF de facture non vide ($(cut -d' ' -f2 <<<"$facture") octets)"; else fail "PDF de facture absent : $facture"; fi

echo "== 4c. Deux émissions simultanées (MySQL) : numéros distincts et consécutifs, aucune erreur"
emettre() { docker exec -u www-data mbk_app php artisan tinker --execute='
    echo app(App\Billing\Actions\EmettreFactureAcompte::class)->handle(App\Billing\Models\Devis::firstOrFail(), 1000)->numero;' 2>&1 | tail -1; }
emettre > "$LOG_DIR/conc1" & p1=$!
emettre > "$LOG_DIR/conc2" & p2=$!
wait "$p1" "$p2"
numeros=$(cat "$LOG_DIR/conc1" "$LOG_DIR/conc2" | sort | tr '\n' ' ')
check "numéros des émissions simultanées" "$numeros" "F-$(date +%Y)-002 F-$(date +%Y)-003 "

echo "== 5. Isolation réseau"
$CURL -s -o /dev/null --max-time 5 http://mbk_app:9000/ >/dev/null 2>&1; rc=$?
if [ "$rc" != 0 ]; then pass "mbk_app injoignable depuis sites_network (curl rc=$rc)"; else fail "mbk_app joignable depuis sites_network"; fi

echo "== 6. Worker en échec permanent : le déploiement doit échouer"
sed -i "s|^QUEUE_CONNECTION=.*|QUEUE_CONNECTION=redis|" .env
run_deploy "$LOG_DIR/deploy3.log"; rc=$?
if [ "$rc" != 0 ] && grep -q "worker" "$LOG_DIR/deploy3.log"; then pass "deploy.sh échoue sur worker en boucle (rc=$rc)"; else fail "worker en boucle non détecté (rc=$rc)"; tail -5 "$LOG_DIR/deploy3.log"; fi

rm -rf "$LOG_DIR"
echo "== Résultat : $FAILS échec(s)"
exit "$FAILS"
