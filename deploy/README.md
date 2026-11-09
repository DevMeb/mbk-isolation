# Mise en service de MBK ISOLATION sur le VPS

Guide **à suivre une seule fois**. Ensuite, chaque push sur `main` est déployé automatiquement (CI puis CD).

Prérequis déjà en place (09/11/2026) : DNS de `mbkisolation.com` (A, MX, SPF, DKIM, DMARC) et boîtes `contact@` / `noreply@mbkisolation.com` sur le serveur mail.

Toutes les commandes se lancent **sur le VPS**, avec le compte `mehdi`, sauf mention contraire.

## 1. Accès du serveur au dépôt GitHub privé

```bash
ssh -T git@github.com
```

- Réponse `Hi DevMeb! You've successfully authenticated…` : la clé du serveur est une clé du compte GitHub, passer à l'étape 2.
- Réponse `Hi DevMeb/<autre-depot>!` ou refus : la clé est une *deploy key* propre à un autre dépôt. En créer une pour celui-ci :

```bash
ssh-keygen -t ed25519 -f ~/.ssh/mbk_deploy_key -N "" -C "vps-mbk-isolation"
cat ~/.ssh/mbk_deploy_key.pub   # à ajouter sur GitHub : DevMeb/mbk-isolation → Settings → Deploy keys (lecture seule)
cat >> ~/.ssh/config <<'CONF'
Host github-mbk
  HostName github.com
  User git
  IdentityFile ~/.ssh/mbk_deploy_key
  IdentitiesOnly yes
CONF
ssh -T git@github-mbk          # doit répondre Hi DevMeb/mbk-isolation!
```

Dans ce cas, remplacer `git@github.com:` par `git@github-mbk:` à l'étape 2.

## 2. Clone et `.env` de production

```bash
git clone git@github.com:DevMeb/mbk-isolation.git /var/www/mbk-isolation
cd /var/www/mbk-isolation
cp .env.production.example .env
chmod 600 .env
openssl rand -base64 32   # → DB_PASSWORD
openssl rand -base64 32   # → DB_ROOT_PASSWORD
nano .env                 # remplir DB_PASSWORD, DB_ROOT_PASSWORD, MAIL_PASSWORD (boîte noreply@), COMPANY_PHONE (optionnel)
```

`APP_KEY` reste vide : `deploy.sh` la génère au premier lancement.

## 3. Certificat HTTPS

Pré-requis : `mbkisolation.com` et `www.mbkisolation.com` pointent vers le VPS (vérifier : `getent hosts mbkisolation.com www.mbkisolation.com`). Le challenge Let's Encrypt est servi par le site par défaut du proxy (`00-default.conf`), aucun fichier provisoire n'est à poser.

```bash
# 3a. Obtention du certificat (mbkisolation.com + www) ; --dry-run d'abord pour ne pas consommer le quota en cas d'erreur
docker compose -f /var/www/proxy/docker-compose.yaml run --rm certbot certonly --dry-run \
  --webroot -w /var/www/certbot -d mbkisolation.com -d www.mbkisolation.com
docker compose -f /var/www/proxy/docker-compose.yaml run --rm certbot certonly \
  --webroot -w /var/www/certbot -d mbkisolation.com -d www.mbkisolation.com

# 3b. Configuration HTTPS
cp /var/www/mbk-isolation/deploy/proxy/mbkisolation.com.conf /var/www/proxy/conf.d/mbkisolation.com.conf
docker exec nginx_proxy nginx -t && docker exec nginx_proxy nginx -s reload
```

**Si `nginx -t` échoue : ne pas recharger, et retirer le fichier immédiatement**, sinon le proxy partagé refusera de redémarrer (cron des certificats à 3 h, reboot) et **tous les sites tomberont** :

```bash
rm /var/www/proxy/conf.d/mbkisolation.com.conf && docker exec nginx_proxy nginx -t
```

Le renouvellement du certificat est ensuite assuré par la cron existante (`/usr/local/bin/renew-certbot.sh`, 3 h).

Tant que l'étape 4 n'est pas faite, `https://mbkisolation.com` renvoie une erreur 502 (le container `mbk_web` n'existe pas encore) : c'est normal, et sans effet sur les autres sites (le proxy résout `mbk_web` à chaque requête, pas au démarrage).

## 4. Premier déploiement

```bash
bash /var/www/mbk-isolation/deploy.sh
```

La dernière ligne doit être `Déploiement terminé avec succès.` Le script s'arrête avec un message explicite si la base ne répond pas, si le site ne renvoie pas 200 ou si le worker des emails ne tourne pas.

## 5. Activation du déploiement automatique

Sur GitHub, dépôt `DevMeb/mbk-isolation` → **Settings → Secrets and variables → Actions** :

Le CD utilise une **clé SSH dédiée, restreinte à `deploy.sh`** (elle ne permet ni shell, ni tunnel). Sur le VPS :

```bash
ssh-keygen -t ed25519 -f ~/.ssh/mbk_cd -N "" -C "github-cd-mbk-isolation"
echo "command=\"bash /var/www/mbk-isolation/deploy.sh\",no-port-forwarding,no-agent-forwarding,no-X11-forwarding,no-pty $(cat ~/.ssh/mbk_cd.pub)" >> ~/.ssh/authorized_keys
cat ~/.ssh/mbk_cd   # à copier dans le secret VPS_SSH_KEY, puis : rm ~/.ssh/mbk_cd
```

- **Secrets** : `VPS_HOST` = `87.106.98.119`, `VPS_USERNAME` = `mehdi`, `VPS_SSH_KEY` = la clé privée ci-dessus (de `-----BEGIN` à `-----END` inclus).
- **Variables** : `DEPLOY_ENABLED` = `true`.

Pour révoquer le CD : supprimer la ligne `github-cd-mbk-isolation` de `~/.ssh/authorized_keys` sur le VPS.

Tant que `DEPLOY_ENABLED` n'est pas défini, le workflow `Deploy` est ignoré (la CI tourne quand même).

## 6. Vérifications finales

- `https://mbkisolation.com` s'affiche ; `https://www.mbkisolation.com` redirige vers `https://mbkisolation.com`.
- Un devis envoyé depuis `https://mbkisolation.com/devis` arrive dans la boîte `contact@mbkisolation.com` ; « Répondre » s'adresse au client.
- Un commit sur `main` déclenche `CI` puis `Deploy`, tous deux verts.
- Le lendemain, `/var/backups/mysql/backup.log` contient une ligne `OK mbk_db`.

## En cas de problème

- Logs : `docker logs mbk_app`, `docker logs mbk_queue`, `docker logs mbk_web` (ou Dozzle).
- Emails de devis en attente : `docker exec mbk_app php artisan queue:failed`.
- Le déploiement n'affecte que les containers `mbk_*` ; le proxy n'est jamais rechargé par `deploy.sh`.
