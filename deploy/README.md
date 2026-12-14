# Mise en service de MBK ISOLATION sur le VPS

Guide **à suivre une seule fois**. Ensuite, chaque push sur `main` est déployé automatiquement (CI puis CD).

Domaine : `kmisolation.com` depuis le 14/12/2026 (DNS chez Squarespace, mail dans Google Workspace : boîte `contact@`, alias `noreply@`, relais SMTP de Google autorisé pour l'IP du VPS). L'ancien domaine `mbkisolation.com` redirige en 301 jusqu'à son échéance (section 8).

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
nano .env                 # remplir DB_PASSWORD, DB_ROOT_PASSWORD, COMPANY_PHONE (optionnel)
```

`APP_KEY` reste vide : `deploy.sh` la génère au premier lancement.

## 3. Certificat HTTPS

Pré-requis : `kmisolation.com` et `www.kmisolation.com` pointent vers le VPS (vérifier : `getent hosts kmisolation.com www.kmisolation.com`). Le challenge Let's Encrypt est servi par le site par défaut du proxy (`00-default.conf`), aucun fichier provisoire n'est à poser.

```bash
# 3a. Obtention du certificat (kmisolation.com + www) ; --dry-run d'abord pour ne pas consommer le quota en cas d'erreur
docker compose -f /var/www/proxy/docker-compose.yaml run --rm certbot certonly --dry-run \
  --webroot -w /var/www/certbot -d kmisolation.com -d www.kmisolation.com
docker compose -f /var/www/proxy/docker-compose.yaml run --rm certbot certonly \
  --webroot -w /var/www/certbot -d kmisolation.com -d www.kmisolation.com

# 3b. Configuration HTTPS
cp /var/www/mbk-isolation/deploy/proxy/kmisolation.com.conf /var/www/proxy/conf.d/kmisolation.com.conf
docker exec nginx_proxy nginx -t && docker exec nginx_proxy nginx -s reload
```

**Si `nginx -t` échoue : ne pas recharger, et retirer le fichier immédiatement**, sinon le proxy partagé refusera de redémarrer (cron des certificats à 3 h, reboot) et **tous les sites tomberont** :

```bash
rm /var/www/proxy/conf.d/kmisolation.com.conf && docker exec nginx_proxy nginx -t
```

Le renouvellement du certificat est ensuite assuré par la cron existante (`/usr/local/bin/renew-certbot.sh`, 3 h).

Tant que l'étape 4 n'est pas faite, `https://kmisolation.com` renvoie une erreur 502 (le container `mbk_web` n'existe pas encore) : c'est normal, et sans effet sur les autres sites (le proxy résout `mbk_web` à chaque requête, pas au démarrage).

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

- `https://kmisolation.com` s'affiche ; `https://www.kmisolation.com` redirige vers `https://kmisolation.com`.
- Un devis envoyé depuis `https://kmisolation.com/devis` arrive dans la boîte `contact@kmisolation.com` ; « Répondre » s'adresse au client.
- Un commit sur `main` déclenche `CI` puis `Deploy`, tous deux verts.
- Le lendemain, `/var/backups/mysql/backup.log` contient une ligne `OK mbk_db`.

## 7. Espace de gestion (devis et factures)

L'espace privé `https://kmisolation.com/admin` (connexion sur `/login`) sert à créer devis, factures d'acompte, factures finales et avoirs. Depuis cette version, `deploy.sh` lance `admin:check` **avant** de mettre la nouvelle version en ligne : sans compte de gestion dans le `.env`, le déploiement s'arrête et l'ancienne version reste en ligne. Avant le premier déploiement de cette version, compléter le `.env` du VPS :

```bash
cd /var/www/mbk-isolation
openssl rand -base64 24   # un mot de passe par compte (12 caractères minimum en production)
nano .env
```

| Variable | Rôle |
|---|---|
| `ADMIN_NAME`, `ADMIN_EMAIL`, `ADMIN_PASSWORD` | compte du gérant (obligatoire) |
| `ADMIN2_NAME`, `ADMIN2_EMAIL`, `ADMIN2_PASSWORD` | second compte, facultatif (Mehdi) ; vider `ADMIN2_EMAIL` puis redéployer supprime ce compte |
| `COMPANY_LEGAL_FORM`, `COMPANY_ADDRESS`, `COMPANY_SIRET`, `COMPANY_VAT` (+ `COMPANY_NAME`) | mentions obligatoires des factures : **tant qu'elles manquent, aucune facture ne peut être émise** (les devis restent possibles) |
| `COMPANY_CAPITAL`, `COMPANY_RCS` | affichés en pied de page s'ils sont renseignés |
| `COMPANY_INSURANCE_NAME`, `COMPANY_INSURANCE_POLICY`, `COMPANY_INSURANCE_ZONE` | assurance professionnelle, affichée si renseignée |
| `BILLING_INVOICE_START` | numéro de la **toute première** facture (ex. `15` pour continuer une numérotation Word arrêtée à F-2026-014) ; les années suivantes repartent de 1. À fixer **avant** la première facture : il n'a plus d'effet ensuite |

Les comptes sont alignés sur le `.env` à chaque déploiement (mot de passe changé = appliqué). Un changement de `.env` seul se prend en compte par un redéploiement : `bash deploy.sh`.

Points à connaître :

- Une facture émise ne se modifie ni ne se supprime (obligation légale) : on la corrige par un avoir. La numérotation des factures et avoirs est continue, sans trou.
- Le PDF de chaque facture est conservé à l'émission dans le volume `mbk_storage` (`storage/app/private/factures/`) : c'est lui qui part par mail. Ce volume n'est pas encore dans la sauvegarde nocturne (seule la base l'est) ; les factures restent régénérables depuis la base.
- Les demandes du formulaire du site sont enregistrées en base (en plus du mail), visibles dans « Demandes » et purgées après 12 mois par le service `mbk_scheduler` (`model:prune` quotidien). À mentionner dans la politique de confidentialité.

## 8. Changement de domaine mbkisolation.com → kmisolation.com (14/12/2026)

- `deploy/proxy/kmisolation.com.conf` : le site (certificat `kmisolation.com` + `www`, obtenu comme en section 3).
- `deploy/proxy/mbkisolation.com-redirection.conf` : copié **à la place** de `/var/www/proxy/conf.d/mbkisolation.com.conf`, il redirige toutes les adresses de l'ancien domaine (http, https, www, chemin conservé) en 301 vers `https://kmisolation.com`. Son certificat continue d'être renouvelé par la cron.
- Mail : plus de boîte sur le serveur mail du VPS. Le site envoie par `smtp-relay.gmail.com:587` sans mot de passe (voir `.env.production.example`) ; les demandes de devis arrivent dans Gmail (`contact@kmisolation.com`).
- **À l'échéance de `mbkisolation.com` chez IONOS** : retirer `conf.d/mbkisolation.com.conf` (sauvegarde, `nginx -t`, reload), puis `docker compose -f /var/www/proxy/docker-compose.yaml run --rm certbot delete --cert-name mbkisolation.com`.

## En cas de problème

- Rendu serveur (SSR) : le container `mbk_ssr` (Node, lecture seule, 256 Mo, réseau interne seulement) produit le HTML des pages publiques pour les robots. S'il est arrêté, le site reste en ligne (rendu par le navigateur, une seule page lente puis 30 s de pause du SSR) ; `deploy.sh` échoue alors en fin de déploiement avec un message explicite (`scripts/verifier-prerendu.sh`, plusieurs essais sur 45 s pour ne pas échouer à tort pendant la pause de 30 s). Contrôle : `curl -s https://kmisolation.com/ | grep -c '<h1'` doit afficher 1.
- Logs : `docker logs mbk_app`, `docker logs mbk_queue`, `docker logs mbk_scheduler`, `docker logs mbk_web`, `docker logs mbk_ssr` (ou Dozzle).
- Déploiement refusé par `admin:check` : compléter `ADMIN_*` dans le `.env` (section 7) puis relancer `bash deploy.sh`.
- Emails de devis en attente : `docker exec mbk_app php artisan queue:failed`.
- Le déploiement n'affecte que les containers `mbk_*` ; le proxy n'est jamais rechargé par `deploy.sh`.
