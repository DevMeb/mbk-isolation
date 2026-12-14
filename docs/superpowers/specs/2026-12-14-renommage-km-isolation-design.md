# Renommage MBK ISOLATION → KM ISOLATION — conception

Date : 14/12/2026 · Branche : `feat/renommage-km-isolation` · Validé par Mehdi le 14/12/2026

## Intention
L'entreprise change de nom : MBK ISOLATION devient KM ISOLATION. La bascule technique est déjà faite : domaine `kmisolation.com`, Gmail Workspace, redirection 301 (voir le rapport `~/DevMeb/docs/rapports/2026-12-14-bascule-kmisolation.md`).

Il reste à remplacer le nom et le logo affichés.

Deux raisons à cela :
- la cohérence de la marque ;
- la délivrabilité : aujourd'hui, l'expéditeur « KM ISOLATION » envoie un contenu signé « MBK », ce qui ressemble à de l'hameçonnage pour Outlook.

KM ISOLATION est un **nom commercial** du même entrepreneur (réponse de Mehdi). Le SIRET, la numérotation des factures et l'éditeur du site ne changent pas.

## Objectifs
- Logo KM ISOLATION :
  - même dessin que MBK, sans le B ; K puis M ;
  - sigle agrandi de 15 % ;
  - ISOLATION resserré, en réduisant proportionnellement l'espacement d'origine ;
  - équilibre « B » choisi par Mehdi.
- Palette « Marine affirmé » et typographie Barlow inchangées. L'icône carrée (le K et sa flèche) est inchangée.
- Le nom affiché passe à « KM ISOLATION » partout où un visiteur, un client ou Google le voit :
  - site, SEO et données structurées, `og:site_name` ;
  - pages d'erreur, pied de page, pages légales ;
  - mails, PDF de devis et de factures ;
  - signature, plaquette, charte et kit.
- Commentaires et messages internes : « MBK » devient « KM ».
- Production : un bloc préparé selon `vps-intervention` pour `APP_NAME`, `MAIL_FROM_NAME`, `COMPANY_NAME` et `ADMIN_EMAIL`.

## Hors périmètre (décision de Mehdi)
- Noms internes :
  - dépôt GitHub `mbk-isolation` ;
  - `/var/www/mbk-isolation` ;
  - containers `mbk_*` et base `mbk_isolation` ;
  - groupe de déploiement CI ;
  - `deploy.sh`, `scripts/smoke-test-deploy.sh`, `docker-compose.prod.yml`, `deploy/README.md`.

  Les renommer est risqué, sans bénéfice visible.
- Documentation historique : `docs/superpowers/` (anciens plans et specs), anciens rapports.
- Redirection `mbkisolation.com` (déjà en place).
- Nom de projet local (`MbkClimax`).

## Approches considérées (fichiers nommés `mbk-…`)
1. **Retenue : tout renommer en `km-…`, sauf `mbk-isolation-logo-480.png`, gardé figé avec l'ancien logo.**
   - Les mails déjà envoyés chargent ce PNG par son URL, via la 301 de l'ancien domaine : sans ce fichier, leur image serait cassée.
   - Les SVG ne servent qu'au site, à la charte et aux PDF.
2. Garder les noms `mbk-…` avec le nouveau dessin : aucun risque de lien cassé, mais des noms faux pour toujours, et une source de confusion.
3. Tout renommer, sans doublon : propre, mais les mails déjà envoyés affichent une image cassée.

## Décisions
- **Fichiers :**
  - `public/images/marque/km-isolation-logo{,-negatif,-noir,-blanc}.svg`, `km-sigle{,-negatif}.svg`, `km-icone{,-clair}.svg`, `km-profil.svg` ;
  - PNG de signature `km-isolation-logo-480.png`. Il est aussi utilisé par le logo des données structurées (`DonneesStructurees`), qui passe donc au nouveau nom ;
  - kit `docs/marque/kit-logo/*/km-*` ;
  - `charte-graphique-km-isolation.pdf`, `plaquette-km-isolation.pdf`, `KM-ISOLATION-identite-visuelle.zip`.
  - Les anciens fichiers `mbk-*` du kit et de `public/` sont supprimés, sauf `public/images/marque/mbk-isolation-logo-480.png` (ancien logo, conservé tel quel).
- **Cache :**
  - le logo du site passe à `?v=2` (nouveau nom de fichier de toute façon) ;
  - l'image de partage (`og:image`) passe de `?v=3` à `?v=4` ;
  - le favicon reste en `?v=2` : c'est le K et sa flèche seuls, dont le dessin ne change pas.
- **Légal :**
  - mentions : « KM ISOLATION, nom commercial de Younes MEBARKI, entrepreneur individuel » ;
  - la phrase « entreprise en cours de création » est retirée ;
  - la bascule automatique vers la société (quand `COMPANY_SIRET` est rempli) est conservée.

  La formulation est à confirmer par le frère : point signalé dans le rapport.
- **Factures :** une facture émise est figée en PDF (`pdf_path`) et reste au nom de MBK. Rien à faire.
- **Devis :** leurs PDF sont recalculés à chaque téléchargement. Un devis déjà envoyé s'affichera au nom de KM : jugé acceptable (même entrepreneur, même SIRET).
- **`config/company.php` :** la valeur par défaut de `COMPANY_NAME` devient `KM ISOLATION`.
- **`phpunit.xml` :** `gerant@mbk.test` devient `gerant@km.test`.
- **`.env.production.example` :** `APP_NAME`, `MAIL_FROM_NAME` et `COMPANY_NAME` passent en « KM ISOLATION ». Les noms internes (`DB_DATABASE`, `DB_USERNAME`, containers) restent.
- **Exports** (`exporter.mjs`) : les dimensions sont lues dans le SVG. Elles ne sont plus fixées à 545 × 145, parce que le nouveau logo mesure 457,5 × 158 et le sigle 457,5 × 112,5.

## Contraintes
- Les tests vérifient des textes : ils sont mis à jour. Ordre : `npm run build`, puis `dphp php artisan test`.
- Tout se régénère par `bash scripts/brand-assets/render.sh` : aucun fichier de marque n'est modifié à la main.
- Aucun `!` dans les blocs de production ; utiliser `docker exec -i` avec un heredoc ; jamais de `set -e`.
- PR sans fusion avant l'accord de Mehdi.

## Laissé au constructeur
- Formulations exactes des commentaires.
- Contrôle final par une recherche (`git grep -i mbk`) : chaque occurrence restante est soit hors périmètre, soit justifiée.
