# Déploiement MBK ISOLATION — Plan d'implémentation

> **For agentic workers:** REQUIRED SUB-SKILL: Use superpowers:subagent-driven-development (recommended) or superpowers:executing-plans to implement this plan task-by-task. Steps use checkbox (`- [ ]`) syntax for tracking.

**Goal:** Mettre en ligne le site sur https://mbkisolation.com avec un CD GitHub Actions → SSH → `deploy.sh`, sur le modèle du site `lum`.

**Architecture:** Image multi-stage (Vite → PHP-FPM prod → nginx), 4 services compose (`app`, `web`, `db`, `queue`), seul `web` sur `sites_network` derrière le reverse proxy existant ; `.env` injecté par `docker cp` ; CI (Pint + build + PHPUnit) puis CD par `workflow_run`.

**Tech Stack:** Docker 29 / Compose 5.7, `php:8.4.27-fpm-alpine`, `mysql:8.4.13`, `nginx:1.30.5-alpine`, `node:22.23.4-alpine`, `composer:2.11.1`, GitHub Actions.

**Spec:** `docs/superpowers/specs/2026-11-09-deploiement-mbk-isolation-design.md` — fichiers modèles dans `docs/superpowers/specs/reference-lum/` (à adapter, pas à réécrire).

## Global Constraints

- PHP **≥ 8.4.27** (CVE-2026-109618/109619) : le build de l'image échoue en dessous.
- Aucun secret dans une image ni dans un fichier versionné : `.dockerignore` exclut `.env` et `.env.*` (sauf `.env.example` et `.env.production.example`).
- Pas d'`env_file:` dans le compose de prod ; identifiants MySQL par substitution `${…}` depuis le `.env` du dossier projet ; `.env` injecté par `docker cp` dans `mbk_app` **et** `mbk_queue`.
- Noms : dossier serveur `/var/www/mbk-isolation`, projet compose `mbk-isolation`, containers `mbk_app`, `mbk_web`, `mbk_db`, `mbk_queue`, réseau interne `mbk`, volumes `mbk_db_data`, `mbk_storage`, réseau externe `sites_network`.
- Tags d'images exacts (jamais `latest` ni majeur seul) : `php:8.4.27-fpm-alpine`, `mysql:8.4.13`, `nginx:1.30.5-alpine`, `node:22.23.4-alpine`, `composer:2.11.1`.
- Actions GitHub épinglées par SHA complet : `actions/checkout@3d3c42e5aac5ba805825da76410c181273ba90b1 # v7.0.1`, `actions/setup-node@949feb2413d6458794dcd2491c4babbbce0c15c1 # v7.1.0`, `actions/cache@55cc8345863c7cc4c66a329aec7e433d2d1c52a9 # v6.1.0`, `shivammathur/setup-php@eb7c497e18156a6bbabfef1d3a82760b9eda3962 # 2.40.0`, `appleboy/ssh-action@0ff4204d59e8e51228ff73bce53f80d53301dee2 # v1.2.5`. `permissions: contents: read` (CI), `permissions: {}` (deploy).
- Domaine `mbkisolation.com` ; `www.mbkisolation.com` → 301 vers `https://mbkisolation.com`.
- Mail : `MAIL_HOST=mail.soboothparis.com`, `MAIL_PORT=587`, `MAIL_USERNAME=noreply@mbkisolation.com`, `MAIL_FROM_ADDRESS=noreply@mbkisolation.com`, `MAIL_FROM_NAME="MBK ISOLATION"`, `MAIL_QUOTE_RECIPIENT=contact@mbkisolation.com`, `COMPANY_EMAIL=contact@mbkisolation.com`.
- `LOG_CHANNEL=stderr`, `APP_DEBUG=false`, `APP_LOCALE=fr` en prod.
- Commits en français, format `type: description`.
- PHP local : jamais `php`/`composer` de l'hôte (8.4.1) ; toujours `~/.local/bin/dphp <commande>` (PHP 8.4.27 en Docker). `docker` et `npm` s'exécutent sur l'hôte.
- Aucune action sur le VPS dans les tâches 1 à 5 ; la tâche 6 est exécutée par Mehdi (commandes fournies), Claude ne fait que vérifier en lecture seule (`~/vps-audit/vps`).

## Review Focus

1. **Premier lancement sans `.env` dans les containers** : le worker `queue` démarre avant l'injection du `.env` → il doit redémarrer proprement et tourner après `deploy.sh` (couvert par le smoke test de la tâche 4 : `mbk_queue` `running` après le script).
2. **Redéploiement sur des données existantes** : un second `deploy.sh` ne doit ni effacer la base ni dupliquer le contenu (smoke test tâche 4 : deux exécutions, mêmes comptes de lignes).
3. **Mail réellement envoyé par le worker** : une soumission de devis doit produire un envoi par `mbk_queue`, pas seulement un job en table (smoke test tâche 4 avec `MAIL_MAILER=log` : la trace du mail apparaît dans les logs de `mbk_queue`).
4. **Page en erreur derrière le proxy** (`APP_URL`/`trustProxies`/HTTPS) : les assets et redirections doivent être en `https://` (tâche 6 : `curl` vérifie `https://mbkisolation.com/build/` dans le HTML).
5. **Secrets dans l'image** : `docker run --rm <image> ls -a /var/www/html` ne doit lister aucun `.env` (tâche 2).

---

### Task 1: Préparer le dépôt (domaine, Pint, gabarit `.env` de prod)

**Files:**
- Modify: `.env.example` (ligne `MAIL_QUOTE_RECIPIENT`)
- Modify: `tests/Unit/Quotes/SubmitQuoteRequestActionTest.php` (lignes 19 et 35)
- Modify (formatage Pint uniquement) : `bootstrap/app.php`, `database/seeders/ServiceSeeder.php`, `tests/Unit/Quotes/SubmitQuoteRequestActionTest.php`, `tests/Unit/Showcase/ServiceModelTest.php`
- Create: `.env.production.example`
- Modify: `.gitignore` (ne pas ignorer `.env.production.example` si une règle `.env.*` l'attrape ; la règle actuelle `.env.production` n'ignore que le fichier exact)

**Interfaces:**
- Produces: `.env.production.example` — liste complète des clés de prod lues par `docker-compose.prod.yml` (tâche 3) et `deploy.sh` (tâche 4) : `APP_NAME="MBK ISOLATION"`, `APP_ENV=production`, `APP_KEY=` (vide, généré au 1er deploy), `APP_DEBUG=false`, `APP_URL=https://mbkisolation.com`, `APP_LOCALE=fr`, `APP_FALLBACK_LOCALE=fr`, `APP_FAKER_LOCALE=fr_FR`, `LOG_CHANNEL=stderr`, `LOG_LEVEL=warning`, `DB_CONNECTION=mysql`, `DB_HOST=db`, `DB_PORT=3306`, `DB_DATABASE=mbk_isolation`, `DB_USERNAME=mbk`, `DB_PASSWORD=`, `DB_ROOT_PASSWORD=`, `SESSION_DRIVER=database`, `SESSION_SECURE_COOKIE=true`, `CACHE_STORE=database`, `QUEUE_CONNECTION=database`, `MAIL_MAILER=smtp`, `MAIL_SCHEME=null`, `MAIL_HOST=mail.soboothparis.com`, `MAIL_PORT=587`, `MAIL_USERNAME=noreply@mbkisolation.com`, `MAIL_PASSWORD=`, `MAIL_FROM_ADDRESS=noreply@mbkisolation.com`, `MAIL_FROM_NAME="MBK ISOLATION"`, `MAIL_QUOTE_RECIPIENT=contact@mbkisolation.com`, `COMPANY_EMAIL=contact@mbkisolation.com`, `COMPANY_PHONE=` — chaque valeur secrète vide, avec un commentaire d'une ligne en français (ex. `# openssl rand -base64 32`).

- [ ] **Step 1: Remplacer `contact@mbk-isolation.fr` par `contact@mbkisolation.com`** dans `.env.example` et dans les deux occurrences du test.
- [ ] **Step 2: Lancer Pint** : `~/.local/bin/dphp vendor/bin/pint` puis `~/.local/bin/dphp vendor/bin/pint --test` → aucune ligne `⨯`. Vérifier par `git diff --stat` que seuls des fichiers PHP sont reformatés, sans changement de logique.
- [ ] **Step 3: Créer `.env.production.example`** avec les clés de l'Interfaces block.
- [ ] **Step 4: Vérifier** : `npm run build && ~/.local/bin/dphp php artisan test` → 26 tests passent ; `git check-ignore .env.production.example` → aucune sortie (fichier versionné).
- [ ] **Step 5: Commit** : `chore: domaine mbkisolation.com, formatage pint et gabarit env de prod`.

### Task 2: Image Docker (Dockerfile, nginx du site, `.dockerignore`)

**Files:**
- Create: `docker/php/Dockerfile` (adapté de `reference-lum/docker/php/Dockerfile`)
- Create: `docker/nginx/default.prod.conf` (adapté de `reference-lum/docker/nginx/default.prod.conf`)
- Create: `.dockerignore` (adapté de `reference-lum/.dockerignore` : `.env` et `.env.*` exclus, seule exception `!.env.example` ; `.env.production.example` reste donc hors de l'image)

**Interfaces:**
- Produces: stages `vite_builder`, `base`, `production` (PHP-FPM, `USER www-data` non requis : le modèle tourne root pour artisan, FPM bascule en www-data), `nginx` ; nginx du site écoute `80`, `fastcgi_pass app:9000`, `root /var/www/html/public`, `location ^~ /storage/` → `/var/www/html/storage/app/public/`.

- [ ] **Step 1: Écrire le Dockerfile** avec les tags exacts des Global Constraints (`node:22.23.4-alpine`, `php:8.4.27-fpm-alpine`, `composer:2.11.1` en `COPY --from`, `nginx:1.30.5-alpine`). Extensions PHP : `pdo pdo_mysql bcmath opcache gd intl`. Dans le stage `base`, immédiatement après `FROM` : `RUN php -r 'exit(version_compare(PHP_VERSION, "8.4.27", ">=") ? 0 : 1);'`. Garder `expose_php = Off`.
- [ ] **Step 2: Builder les deux cibles** : `docker build -f docker/php/Dockerfile --target production -t mbk-app:test .` et `--target nginx -t mbk-web:test .` → succès.
- [ ] **Step 3: Vérifier l'image** :
  - `docker run --rm mbk-app:test php -v` → première ligne `PHP 8.4.27`.
  - `docker run --rm mbk-app:test sh -c 'ls -a /var/www/html | grep -E "^\.env"'` → seulement `.env.example`.
  - `docker run --rm mbk-app:test php -m | grep -c -E "^(pdo_mysql|intl|gd|bcmath|Zend OPcache)$"` → `5`.
  - `docker run --rm mbk-web:test nginx -t` échoue uniquement sur la résolution de `app` (attendu hors compose) ; `docker run --rm mbk-web:test ls /var/www/html/public/build/manifest.json` → présent.
- [ ] **Step 4: Commit** : `feat: image docker de production (php 8.4.27, nginx, vite)`.

### Task 3: `docker-compose.prod.yml`

**Files:**
- Create: `docker-compose.prod.yml` (adapté de `reference-lum/docker-compose.prod.yml`)

**Interfaces:**
- Consumes: stages `production` et `nginx` (tâche 2) ; clés `DB_DATABASE`, `DB_USERNAME`, `DB_PASSWORD`, `DB_ROOT_PASSWORD` (tâche 1).
- Produces: services `app` (`mbk_app`), `web` (`mbk_web`), `db` (`mbk_db`), `queue` (`mbk_queue`) ; tous `restart: unless-stopped`.
  - `app` : build target `production`, volume `mbk_storage:/var/www/html/storage`, réseau `mbk`.
  - `web` : build target `nginx`, `expose: ["80"]`, volume `mbk_storage`, réseaux `mbk` + `sites_network`.
  - `db` : `image: mysql:8.4.13`, `MYSQL_ROOT_PASSWORD: "${DB_ROOT_PASSWORD}"`, `MYSQL_DATABASE: "${DB_DATABASE}"`, `MYSQL_USER: "${DB_USERNAME}"`, `MYSQL_PASSWORD: "${DB_PASSWORD}"`, volume `mbk_db_data:/var/lib/mysql`, réseau `mbk`, healthcheck `mysqladmin ping -h 127.0.0.1`.
  - `queue` : même `build` que `app` (target `production`), `user: www-data` (les fichiers qu'il écrit dans `storage` restent lisibles par PHP-FPM), `command: php artisan queue:work --tries=5 --backoff=60 --timeout=60 --max-time=3600`, volume `mbk_storage`, réseau `mbk`, `depends_on: db (service_healthy)`.
  - Réseaux : `mbk` (bridge), `sites_network` (`external: true`). Volumes : `mbk_db_data`, `mbk_storage`. Aucun `ports:`, aucun `env_file:`.

- [ ] **Step 1: Écrire le fichier** selon l'Interfaces block.
- [ ] **Step 2: Valider** : `docker compose -f docker-compose.prod.yml --env-file .env.production.example config --quiet` → code 0 ; `docker compose -f docker-compose.prod.yml config --services` → `app db queue web` (ordre libre) ; `grep -c env_file docker-compose.prod.yml` → `0`.
- [ ] **Step 3: Commit** : `feat: compose de production (app, web, db, queue)`.

### Task 4: `deploy.sh` + smoke test local de bout en bout

**Files:**
- Create: `deploy.sh` (exécutable, adapté de `reference-lum/deploy.sh`)
- Create: `scripts/smoke-test-deploy.sh` (exécutable ; test local, jamais utilisé en prod)

**Interfaces:**
- Consumes: services et noms de la tâche 3.
- Produces: `deploy.sh` — variables en tête : `APP_DIR` (défaut `/var/www/mbk-isolation`, surcharge par variable d'environnement), `COMPOSE="docker compose -p mbk-isolation -f docker-compose.prod.yml"`, `APP_CONTAINER=mbk_app`, `QUEUE_CONTAINER=mbk_queue`, `HEALTH_URL` (défaut `https://mbkisolation.com/`), `HEALTH_RESOLVE` (défaut `mbkisolation.com:443:127.0.0.1`, vide = pas de `--resolve`), `SKIP_GIT_PULL` (défaut `0`). Sortie non nulle à la première erreur (`set -euo pipefail`).
  - Étapes, dans l'ordre : `git pull origin main` (sauf `SKIP_GIT_PULL=1`) ; `$COMPOSE build` ; `$COMPOSE up -d` ; `docker cp .env` vers `mbk_app` **et** `mbk_queue` + `chown www-data:www-data` ; `config:clear` ; attente BDD bornée (40 × 3 s, comme le modèle) ; `key:generate --show` si `.env` sans `APP_KEY=base64:` (puis ré-injection dans les deux containers) ; `storage:link` ; `migrate --force` ; `db:seed --force` ; `cache:clear` ; `chown -R www-data:www-data storage bootstrap/cache` ; `config:cache`, `route:cache`, `view:cache` ; `$COMPOSE restart queue` ; `queue:restart` ; contrôle santé : jusqu'à 10 essais × 3 s de `curl -fsS -o /dev/null -w '%{http_code}'` sur `HEALTH_URL` (avec `--resolve "$HEALTH_RESOLVE"` si non vide) → échec si aucun `200` ; `docker inspect -f '{{.State.Running}}' mbk_queue` → échec si différent de `true`. Message final `Déploiement terminé avec succès.`
  - `scripts/smoke-test-deploy.sh` : crée le réseau `sites_network` s'il n'existe pas, génère un `.env` de test (copie de `.env.production.example` avec `APP_URL=http://mbk_web`, `MAIL_MAILER=log`, `LOG_CHANNEL=stderr`, `SESSION_SECURE_COOKIE=false`, mots de passe aléatoires), lance `SKIP_GIT_PULL=1 APP_DIR=$PWD HEALTH_URL=http://mbk_web/ HEALTH_RESOLVE= ./deploy.sh` en exécutant le `curl` depuis un container sur `sites_network` (le smoke test exporte `CURL="docker run --rm --network sites_network curlimages/curl:8.17.0"` ; `deploy.sh` appelle `${CURL:-curl}` pour son contrôle santé), puis effectue les assertions ci-dessous, puis `down -v` et restaure l'éventuel `.env` local.

- [ ] **Step 1: Écrire `scripts/smoke-test-deploy.sh` avec ses assertions** (le test d'abord) :
  1. après un premier `deploy.sh` : code de sortie 0 ; `docker inspect -f '{{.State.Running}}' mbk_queue` = `true` ; `GET http://mbk_web/` = 200 ; `GET http://mbk_web/services` = 200 ; le HTML de l'accueil contient `MBK ISOLATION`.
  2. comptes `SELECT COUNT(*)` sur `services`, `chantiers`, `certifications` = `4`, `4`, `2`.
  3. un second `deploy.sh` : code 0 et mêmes comptes (pas de duplication, base conservée).
  4. soumission d'un devis : `POST /devis` avec jeton CSRF (récupérer cookie + `XSRF-TOKEN` via un `GET /devis`) et un `service_id` existant → 302 ; dans les 30 s, `docker logs mbk_queue` contient `NewQuoteRequestMail` ou `DONE` pour `App\Quotes\Mail\NewQuoteRequestMail`, et `SELECT COUNT(*) FROM jobs` = `0`.
  5. `docker run --rm --network sites_network curlimages/curl:8.17.0 -s -o /dev/null -w '%{http_code}' http://mbk_app:9000/` échoue (app non joignable depuis `sites_network`).
- [ ] **Step 2: Lancer le smoke test** sans `deploy.sh` → échec (`deploy.sh` absent).
- [ ] **Step 3: Écrire `deploy.sh`** selon l'Interfaces block.
- [ ] **Step 4: Lancer `scripts/smoke-test-deploy.sh`** → toutes les assertions passent ; `bash -n deploy.sh` → OK ; `docker run --rm -v "$PWD:/mnt" koalaman/shellcheck:v0.11.0 /mnt/deploy.sh /mnt/scripts/smoke-test-deploy.sh` → aucune erreur (avertissements de style tolérés s'ils sont justifiés dans le rapport).
- [ ] **Step 5: Vérifier le nettoyage** : `docker ps -a --filter name=mbk_` → vide ; `docker volume ls | grep mbk-isolation` → vide.
- [ ] **Step 6: Commit** : `feat: script de deploiement et smoke test local`.

### Task 5: Reverse proxy, workflows GitHub et guide de mise en service

**Files:**
- Create: `deploy/proxy/mbkisolation.com.http-only.conf` (port 80 : `server_name mbkisolation.com www.mbkisolation.com;`, `location /.well-known/acme-challenge/ { root /var/www/certbot; }`, `location / { return 301 https://mbkisolation.com$request_uri; }`)
- Create: `deploy/proxy/mbkisolation.com.conf` (le bloc 80 ci-dessus + un bloc 443 `www.mbkisolation.com` → `return 301 https://mbkisolation.com$request_uri;` + un bloc 443 `mbkisolation.com` adapté de `reference-lum/proxy/lum.devmeb.conf` : mêmes `ssl_*` et en-têtes de sécurité, certificats `/etc/letsencrypt/live/mbkisolation.com/`, `proxy_pass http://mbk_web:80;` et les 4 `proxy_set_header`)
- Create: `.github/workflows/ci.yml` (jobs `lint` : Pint ; `tests` : `npm ci && npm run build` puis `php artisan test` avec `cp .env.example .env && php artisan key:generate` ; PHP 8.4 extensions `pdo, pdo_sqlite, bcmath, gd, intl, opcache` ; node 22 ; déclencheurs `push`/`pull_request` sur `main`)
- Create: `.github/workflows/deploy.yml` (adapté de `reference-lum/.github/workflows/deploy.yml` : `workflow_run` sur `CI` réussi, branche `main` ; job conditionné par `vars.DEPLOY_ENABLED == 'true'` en plus du succès de CI, pour ne rien tenter avant la mise en service ; `script: bash /var/www/mbk-isolation/deploy.sh`)
- Create: `deploy/README.md` (guide de mise en service unique, en français : les étapes de la tâche 6, dans l'ordre, avec les commandes exactes)

**Interfaces:**
- Consumes: `mbk_web` (tâche 3), `deploy.sh` (tâche 4), SHA des actions (Global Constraints).

- [ ] **Step 1: Écrire les deux fichiers proxy.**
- [ ] **Step 2: Valider la syntaxe nginx** : dans un container `nginx:1.30.5-alpine` avec un certificat auto-signé généré pour `mbkisolation.com` monté à `/etc/letsencrypt/live/mbkisolation.com/` et un faux upstream (`--add-host mbk_web:127.0.0.1`), `nginx -t` → `syntax is ok` / `test is successful` pour chacun des deux fichiers.
- [ ] **Step 3: Écrire `ci.yml` et `deploy.yml`** avec les SHA et `permissions` des Global Constraints.
- [ ] **Step 4: Valider les workflows** : `docker run --rm -v "$PWD:/repo" -w /repo rhysd/actionlint:1.7.8 -color` → aucune erreur ; `grep -h "uses:" .github/workflows/*.yml | grep -v -E "@[0-9a-f]{40} #"` → aucune ligne.
- [ ] **Step 5: Écrire `deploy/README.md`** (contenu = étapes de la tâche 6).
- [ ] **Step 6: Commit** : `feat: proxy, ci/cd github actions et guide de mise en service`.

### Task 6: Mise en service sur le VPS (exécutée par Mehdi, vérifiée par Claude)

Aucun fichier du dépôt modifié. Chaque étape : Claude fournit les commandes exactes, Mehdi les lance et colle la sortie, Claude vérifie en lecture seule.

- [ ] **Step 1: Push** de `main` vers GitHub (validé par Mehdi) → le workflow `CI` passe ; `Deploy` est **ignoré** (`DEPLOY_ENABLED` non défini). Vérif : `gh run list -R DevMeb/mbk-isolation -L 2`.
- [ ] **Step 2: Accès git du serveur** : sur le VPS, `ssh -T git@github.com` (compte `mehdi`). Si le message cite `DevMeb` (clé du compte) → OK ; si refus ou clé de déploiement d'un autre dépôt → générer `~/.ssh/mbk_deploy_key`, l'ajouter en *deploy key* lecture seule du dépôt, et une entrée `Host github-mbk` dans `~/.ssh/config` (remote `git@github-mbk:DevMeb/mbk-isolation.git`).
- [ ] **Step 3: Clone + `.env`** : `git clone … /var/www/mbk-isolation`, `cp .env.production.example .env`, remplir les secrets (`DB_PASSWORD`, `DB_ROOT_PASSWORD` par `openssl rand -base64 32`, `MAIL_PASSWORD` de `noreply@`), `chmod 600 .env`. Vérif Claude : `stat -c %a /var/www/mbk-isolation/.env` = `600`, fichier illisible par `claude-audit`.
- [ ] **Step 4: Certificat** : copier `deploy/proxy/mbkisolation.com.http-only.conf` dans `/var/www/proxy/conf.d/mbkisolation.com.conf`, `nginx -t` + `nginx -s reload` dans `nginx_proxy` ; `docker compose -f /var/www/proxy/docker-compose.yaml run --rm certbot certonly --webroot -w /var/www/certbot -d mbkisolation.com -d www.mbkisolation.com` ; remplacer par `deploy/proxy/mbkisolation.com.conf`, `nginx -t` + reload. Vérif Claude : certificat Let's Encrypt valide sur les deux noms ; les 10 autres sites répondent comme avant.
- [ ] **Step 5: Premier déploiement manuel** : `bash /var/www/mbk-isolation/deploy.sh` → `Déploiement terminé avec succès.` Vérif Claude : `https://mbkisolation.com/` = 200, `https://www.mbkisolation.com/` = 301 → apex, le HTML référence `https://mbkisolation.com/build/`, `mbk_queue` running, logs bornés (`max-size=20m`), `mbk_db` inclus par le script de sauvegarde (présent dans `backup.log` après la nuit suivante ou après un lancement manuel).
- [ ] **Step 6: Activer le CD** : secrets `VPS_HOST`, `VPS_USERNAME`, `VPS_SSH_KEY` (mêmes valeurs que `lum`) et variable `DEPLOY_ENABLED=true` sur le dépôt ; un commit anodin sur `main` → `CI` puis `Deploy` verts.
- [ ] **Step 7: Test métier** : un vrai devis envoyé depuis https://mbkisolation.com/devis arrive dans la boîte `contact@mbkisolation.com` (signé DKIM, expéditeur `noreply@`, réponse adressée au client).
