# Déploiement du site MBK ISOLATION — design

Date : 2026-11-09 · Auteur : Mehdi Mebarki (avec Claude)

## Intention

Mettre en ligne le site vitrine MBK ISOLATION (Laravel 13 + Inertia v3 + Vue 3, déjà mergé dans `main` sur `github.com/DevMeb/mbk-isolation`) sur le VPS IONOS de Mehdi, à l'adresse **https://mbkisolation.com**, avec un déploiement automatique à chaque push sur `main`.

Le pourquoi : le site est prêt fonctionnellement ; Mehdi veut une v1 en ligne pour l'améliorer ensuite, sans avoir à taper de commandes sur le serveur à chaque mise à jour.

## Objectifs

1. Le site répond en HTTPS sur `mbkisolation.com` ; `www.mbkisolation.com` redirige (301) vers `mbkisolation.com`.
2. Le formulaire de devis envoie réellement l'email à `contact@mbkisolation.com`, via le serveur mail de Mehdi.
3. Un push sur `main` lance la CI (tests + Pint) ; si elle passe, le CD déploie via SSH sans intervention.
4. Le déploiement suit **le même modèle que le site `lum`** déjà en production sur ce VPS (Dockerfile multi-stage, `docker-compose.prod.yml`, `deploy.sh`, `ci.yml` + `deploy.yml`), qui applique le `CLAUDE.md` global de Mehdi.
5. La première mise en place sur le serveur tient en une liste courte de commandes que Mehdi exécute une seule fois, guidé pas à pas.

## Non-objectifs

- Pas de mentions légales / RGPD dans ce plan (en attente des informations de l'entreprise) — **bloquant pour une mise en ligne publique « officielle »**, mais pas pour le déploiement technique.
- Pas d'identité visuelle définitive (logo, palette) ni de contenu réel (photos, logos des certifications) : on déploie la v1 telle quelle.
- Pas de `docker-compose.yml` de développement dans le dépôt : le dev local continue via le wrapper `~/.local/bin/dphp` (PHP 8.4.27 dans Docker). Raison (audit du 08/11) : un compose de dev présent dans un dossier de prod a failli lancer phpMyAdmin/Mailpit et des bases vides en production.
- Pas de sauvegarde spécifique : le script nocturne `/usr/local/bin/backup-mysql.sh` du VPS détecte automatiquement tout container dont l'image est `mysql:*`.
- Pas de SSR Inertia.

## Anti-objectifs (ce qui serait un échec même si « ça marche »)

- Un secret (`.env`, mots de passe) présent dans une image Docker ou en clair dans un fichier versionné.
- La base de données ou `storage` effacés par un redéploiement.
- Un déploiement qui touche ou redémarre les autres sites du serveur (hors le rechargement du reverse proxy).
- Un formulaire de devis qui « réussit » côté visiteur alors qu'aucun email ne part (file d'attente sans worker).

## Contraintes (faits établis)

**Serveur** : VPS IONOS `87.106.98.119`, Debian 12, Docker 29.9.3, Compose 5.7, noyau 6.1.0-54. Pare-feu IONOS : 22, 80, 443, 25, 587, 465, 993 ouverts. `/etc/docker/daemon.json` fixe `nofile=1048576` et les logs `json-file` 20m×5 pour tout container créé.

**Reverse proxy existant** : container `nginx_proxy` (projet compose `/var/www/proxy/docker-compose.yaml`, service `proxy`), un fichier par domaine dans `/var/www/proxy/conf.d/`, certificats Let's Encrypt dans `/var/www/proxy/letsencrypt/` (webroot `/var/www/proxy/www` monté en `/var/www/certbot`), renouvellement par la cron `/usr/local/bin/renew-certbot.sh` (03h, `docker compose run --rm certbot renew` puis restart du proxy). Le proxy joint les sites par leur nom de container sur le réseau externe `sites_network`.

**Modèle à copier** : `/var/www/lum` (Dockerfile `docker/php/Dockerfile` en 4 stages vite_builder → base → production → nginx ; compose app/web/db avec réseau interne + `sites_network` pour app et web ; `.dockerignore` excluant `.env*` ; `deploy.sh` : git pull, build, up, `docker cp .env`, config:clear, attente BDD bornée, key:generate la 1re fois, storage:link, migrate, db:seed, cache:clear, chown, config/route/view:cache ; CI GitHub `ci.yml` (Pint + PHPUnit) et `deploy.yml` (`workflow_run` sur CI réussie → `appleboy/ssh-action@v1` → `bash /var/www/<projet>/deploy.sh`, secrets `VPS_HOST`, `VPS_USERNAME`, `VPS_SSH_KEY`).

**DNS (fait, vérifié le 09/11)** : `mbkisolation.com` et `www` → A `87.106.98.119` ; MX 10 `mail.soboothparis.com` ; SPF `v=spf1 a mx ip4:87.106.98.119 ~all` ; DKIM `mail._domainkey` (clé rspamd identique au serveur) ; DMARC `p=quarantine`. Reverse DNS de l'IP = `mail.soboothparis.com`.

**Mail (fait)** : boîtes `contact@mbkisolation.com` (réception des devis) et `noreply@mbkisolation.com` (envoi par le site uniquement) créées sur `docker-mailserver` v15 (container `mailserver`, rspamd, DKIM signé). Test mail-tester : 9,6/10. Le site envoie en SMTP authentifié : hôte `mail.soboothparis.com`, port 587, STARTTLS, compte `noreply@mbkisolation.com`.

**Application** (état de `main`) : Laravel 13, PHP `^8.4.27`, MySQL en prod, `QUEUE_CONNECTION=database` (le mail de devis est en file, `$tries=5`, backoff 60/300/900 s), `trustProxies(at: '*')` déjà en place, seeders de contenu idempotents (`updateOrCreate` sur slug + purge) prévus pour être rejoués à chaque déploiement, `lang/fr` présent, meta SEO/OG rendues côté serveur, `config/company.php` (`COMPANY_EMAIL`, `COMPANY_PHONE`), `MAIL_QUOTE_RECIPIENT`. 26 tests PHPUnit verts.

**Sécurité PHP** : version ≥ 8.4.27 obligatoire (CVE-2026-109618/109619) — à vérifier dans l'image buildée.

## Décisions de Mehdi

- Domaine `mbkisolation.com`.
- Emails via **son propre serveur mail** (pas la messagerie IONOS), adresse de réception `contact@mbkisolation.com`.
- Suivre le modèle de déploiement existant (CD comme ses autres sites).
- Sauvegarde hors serveur payante reportée.

## Décisions de Claude (à valider en relisant)

1. **Projet** `/var/www/mbk-isolation`, projet compose `mbk-isolation`, containers `mbk_app`, `mbk_web`, `mbk_db`, `mbk_queue` ; réseau interne `mbk` ; volumes `mbk_db_data`, `mbk_storage`.
2. **MySQL `8.4` figé sur une version précise** (ex. `mysql:8.4.x`, la dernière 8.4 disponible au moment du plan) — pas `8.0` (fin de vie avril 2026) ni de tag flottant. `nginx` et `node` également sur des tags précis.
3. **Service `queue`** : même image que `app`, commande `php artisan queue:work --tries=5 --backoff=60 --max-time=3600`, `restart: unless-stopped`, réseau `mbk` uniquement (il doit joindre la BDD et le SMTP, pas le proxy). `deploy.sh` exécute `php artisan queue:restart` en fin de déploiement.
4. **Seuls `web` (et pas `app`) sur `sites_network`** : le proxy n'a besoin que de nginx ; `app`, `queue` et `db` restent sur le réseau interne. Écart volontaire par rapport à `lum` (qui met aussi `app` sur `sites_network`), dans le sens recommandé par l'audit.
5. **www → apex** : redirection 301 dans le fichier proxy ; un seul certificat couvrant `mbkisolation.com` et `www.mbkisolation.com`.
6. **Vérification PHP2Shell dans le Dockerfile** : une étape `RUN php -r 'exit(version_compare(PHP_VERSION, "8.4.27", ">=") ? 0 : 1);'` qui fait échouer le build si la version est inférieure.
7. **`.env` de prod** : `APP_ENV=production`, `APP_DEBUG=false`, `APP_URL=https://mbkisolation.com`, `APP_LOCALE=fr`, `LOG_CHANNEL=stderr`, `DB_CONNECTION=mysql` / `DB_HOST=db`, `QUEUE_CONNECTION=database`, `SESSION_DRIVER=database`, `CACHE_STORE=database`, `MAIL_MAILER=smtp`, `MAIL_HOST=mail.soboothparis.com`, `MAIL_PORT=587`, `MAIL_SCHEME=null` (STARTTLS), `MAIL_USERNAME=noreply@mbkisolation.com`, `MAIL_FROM_ADDRESS=noreply@mbkisolation.com`, `MAIL_FROM_NAME="MBK ISOLATION"`, `MAIL_QUOTE_RECIPIENT=contact@mbkisolation.com`, `COMPANY_EMAIL=contact@mbkisolation.com`. Le fichier `.env.production.example` versionné documente toutes ces clés sans valeurs secrètes ; le `.env` réel est créé une fois par Mehdi sur le serveur (`chmod 600`).
8. **Corrections dans le dépôt** : `.env.example` et le test unitaire utilisent encore `contact@mbk-isolation.fr` → remplacer par `contact@mbkisolation.com`.
9. **CI** : PHP 8.4 via `shivammathur/setup-php`, `composer install`, `pint --test`, `npm ci && npm run build` (les tests Inertia exigent le manifest Vite), `php artisan test` sur SQLite en mémoire. Pas de tests E2E Playwright (le projet n'en a pas).
10. **Utilisateur SSH du CD** : le même que les autres sites (`VPS_USERNAME` existant de Mehdi, membre du groupe `docker`) ; le dossier `/var/www/mbk-isolation` lui appartient.
11. **Certificat** : obtention initiale par `docker compose -f /var/www/proxy/docker-compose.yaml run --rm certbot certonly --webroot -w /var/www/certbot -d mbkisolation.com -d www.mbkisolation.com` après avoir posé un fichier proxy HTTP-only (challenge ACME), puis ajout du bloc 443. Renouvellement : la cron existante s'en charge.
12. **Vérification post-déploiement** dans `deploy.sh` : `curl` local de la page d'accueil à travers le proxy (`--resolve mbkisolation.com:443:127.0.0.1`) et échec du script si le code n'est pas 200.

## Précisions (issues de la relecture du design)

**Fichiers de référence** : les fichiers de `lum` qui tournent en production ont été copiés tels quels (aucun secret : les mots de passe passent par des variables `${…}`) dans `docs/superpowers/specs/reference-lum/` : `deploy.sh`, `docker-compose.prod.yml`, `.dockerignore`, `docker/php/Dockerfile` (4 stages), `docker/nginx/default.prod.conf`, `.github/workflows/ci.yml` et `deploy.yml`, et côté proxy `proxy/lum.devmeb.conf`, `proxy/proxy-docker-compose.yaml`, `proxy/renew-certbot.sh`. Le builder **adapte ces fichiers** ; il n'en écrit pas de nouveaux à partir de zéro.

**Faits établis sur le modèle `lum`** :
- Le stage `nginx` du Dockerfile copie `public/` depuis le stage `production` ; la conf nginx du site fait `fastcgi_pass app:9000` (nom de **service** compose, résolu sur le réseau interne) ; `web` monte aussi le volume `storage` (pour `/storage/` → `storage/app/public`). MBK ISOLATION **n'a aucun upload utilisateur** (pas d'upload dans le formulaire de devis, cf. spec du site) : le volume `storage` sert aux sessions/caches de fichiers et à la robustesse, `storage:link` est conservé par cohérence.
- Les identifiants MySQL du service `db` passent par **substitution compose** depuis le `.env` du dossier projet (`MYSQL_ROOT_PASSWORD: "${DB_ROOT_PASSWORD}"`, etc.) ; ce même `.env` est ensuite injecté dans le container par `docker cp`. Ce couplage est voulu (c'est le modèle `lum`) ; pas d'`env_file`.
- Chaque fichier de domaine du proxy porte **son propre** bloc `location /.well-known/acme-challenge/ { root /var/www/certbot; }` sur le port 80.
- Le script de sauvegarde `/usr/local/bin/backup-mysql.sh` (écrit le 08/11) sélectionne les containers dont l'image correspond à `^mysql(:|$)` et lit `MYSQL_ROOT_PASSWORD` **dans l'environnement du container** : le service `db` doit donc définir `MYSQL_ROOT_PASSWORD` (c'est le cas du modèle) ; aucun nom de container imposé.
- Le dépôt n'a que deux occurrences de l'ancien domaine (`.env.example` ligne `MAIL_QUOTE_RECIPIENT`, et `tests/Unit/Quotes/SubmitQuoteRequestActionTest.php`) — vérifié par `git grep`.

**Décisions complémentaires (Claude)** :
13. **Le `.env` est injecté dans `app` ET dans `queue`** (`docker cp` vers les deux containers), puis `deploy.sh` fait `docker compose restart queue` (au premier lancement, le worker redémarre en boucle tant que le `.env` est absent : c'est attendu et borné par `restart: unless-stopped`). `queue:restart` reste en fin de script.
14. **Le fichier proxy est versionné dans le dépôt** sous `deploy/proxy/mbkisolation.com.conf` (gabarit HTTPS final) et `deploy/proxy/mbkisolation.com.http-only.conf` (étape certificat), à copier une fois par Mehdi dans `/var/www/proxy/conf.d/`. `deploy.sh` **ne touche pas** au proxy : le rechargement (`docker compose -f /var/www/proxy/docker-compose.yaml exec proxy nginx -s reload`, précédé de `nginx -t`) fait partie des étapes manuelles uniques.
15. **Contrôle post-déploiement** : `curl` de `https://mbkisolation.com/` via `--resolve mbkisolation.com:443:127.0.0.1`, jusqu'à 10 essais espacés de 3 s ; échec du script si aucun 200. Vérification que le container `mbk_queue` est `running` ; échec sinon.
16. **Accès git au dépôt privé** : même méthode que `lum` (dossier appartenant à `mehdi`, remote SSH `git@github.com:DevMeb/mbk-isolation.git`). Étape manuelle : vérifier `ssh -T git@github.com` avec le compte du serveur ; si la clé du serveur est une **clé de déploiement par dépôt** (et non une clé du compte GitHub), en ajouter une pour `mbk-isolation` (lecture seule) — le plan décrit les deux cas.
17. **Seeders** : uniquement le contenu public (services, chantiers, certifications) ; aucun compte utilisateur. Le premier `deploy.sh` génère `APP_KEY` (étape 5 du modèle).
18. **Durcissement des workflows GitHub** (écart volontaire par rapport à `lum`, signalé par une revue de sécurité) : toute action tierce est **épinglée sur un SHA de commit complet** (40 caractères) avec la version en commentaire (`uses: appleboy/ssh-action@<sha> # v1.x.y`) — le SHA réel est relevé au moment du plan sur la release officielle ; actions officielles `actions/*` également épinglées. Chaque workflow déclare `permissions: contents: read` (CI) / `permissions: {}` (deploy). La même correction est à reporter sur les CD des autres sites (ajouté au rapport d'audit). Option non retenue pour la v1 : clé SSH du CD restreinte par une *forced command* limitée à `deploy.sh` (plus sûr, mais impose une clé dédiée au CD) — à reconsidérer lors du chantier « CD de tous les sites ».

## Laissé au builder

- Le contenu exact du Dockerfile, de la conf nginx du site et du `deploy.sh`, tant qu'ils reprennent le modèle `lum` et les décisions ci-dessus.
- La version précise des tags d'images (dernière stable au moment du plan).
- Le découpage en tâches et l'ordre de vérification.

## Étapes manuelles prévues pour Mehdi (une seule fois)

1. Cloner le dépôt dans `/var/www/mbk-isolation` (accès au dépôt privé : clé de déploiement GitHub ou clé SSH existante du serveur — à préciser dans le plan).
2. Créer `/var/www/mbk-isolation/.env` à partir de `.env.production.example` (mots de passe BDD générés, mot de passe SMTP de `noreply@`), `chmod 600`.
3. Poser le fichier proxy HTTP, obtenir le certificat, poser le bloc HTTPS, recharger le proxy.
4. Lancer `deploy.sh` une première fois à la main.
5. Ajouter les 3 secrets GitHub au dépôt `DevMeb/mbk-isolation` (mêmes valeurs que pour `lum`).
6. Push sur `main` pour valider le CD de bout en bout ; tester un vrai devis jusqu'à la boîte `contact@`.
