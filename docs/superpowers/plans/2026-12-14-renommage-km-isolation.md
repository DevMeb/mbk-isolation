# Renommage KM ISOLATION — plan d'exécution

> **For agentic workers:** REQUIRED SUB-SKILL: Use superpowers:subagent-driven-development (recommended) or superpowers:executing-plans to implement this plan task-by-task. Steps use checkbox (`- [ ]`) syntax for tracking.

**Goal :** remplacer le nom et le logo affichés MBK ISOLATION par KM ISOLATION (site, SEO, mails, PDF, légal, signature, charte, plaquette, kit).

**Architecture :**
- Le logo se calcule dans `scripts/brand-assets/logo.py`. Composition KM déjà écrite sur la branche : `NOM`, `LARGEUR` = 457,5, `HAUTEUR` = 158, `HAUTEUR_SIGLE` = 112,5.
- `render.sh` produit tout le reste : SVG, PNG et PDF du kit, favicon, image de partage, charte et plaquette.
- Dans le site, le nom vient de `config('company.name')` quand il y est déjà lu. Les textes figés deviennent « KM ISOLATION ».

**Tech Stack :** Laravel 13, Vue 3 / Inertia v3, Python 3 (logo), Playwright/Chromium en Docker (exports).

**Spec :** `docs/superpowers/specs/2026-12-14-renommage-km-isolation-design.md`

## Global Constraints
- Nom affiché exact : `KM ISOLATION` (capitales, une espace).
- Préfixe des fichiers de marque : `km-` (`km-isolation-logo*.svg`, `km-sigle*.svg`, `km-icone*.svg`, `km-profil.svg`, `km-isolation-logo-480.png`).
- `public/images/marque/mbk-isolation-logo-480.png` est conservé **tel quel** : c'est l'ancien logo, chargé par les mails déjà envoyés. C'est le seul fichier `mbk` toléré dans `public/`.
- Hors périmètre, à ne pas toucher :
  - `deploy.sh`, `scripts/smoke-test-deploy.sh`, `docker-compose.prod.yml`, `deploy/`, `.github/workflows/deploy.yml` ;
  - `docs/superpowers/` (sauf ce plan et sa spec), `DB_DATABASE`, `DB_USERNAME`, les noms `mbk_*`.
- PHP uniquement par `~/.local/bin/dphp`. Pages Inertia testées : `npm run build` avant `dphp php artisan test`.
- Commits en français, au format `type: description`, terminés par `Co-Authored-By: Claude Opus 5.5 <noreply@anthropic.com>`.

## Review Focus
1. Une URL `/images/marque/…` citée dans le code (Vue, Blade, PHP) pointe vers un fichier supprimé : le logo serait cassé sur le site, dans les PDF ou dans la signature. → Test `MarqueKmTest::test_every_brand_image_referenced_in_code_exists` (tâche 2).
2. Il reste un « MBK » visible dans un texte que la recherche initiale n'a pas vu. → Test `MarqueKmTest::test_no_legacy_name_in_application_code` (tâche 2), qui parcourt `app/`, `config/`, `database/`, `resources/` et `routes/`.
3. Les mails déjà envoyés affichent une image cassée. → Test `test_legacy_signature_png_is_still_served` (tâche 2) : le fichier existe toujours.
4. L'image de partage reste en cache chez Facebook ou LinkedIn avec l'ancien logo. → `og:image` passe à `?v=4`, vérifié dans `SeoMetaTest` (tâche 2).
5. Les exports PNG et PDF du kit sont déformés, parce que leurs dimensions étaient fixées à 545 × 145. → Contrôle visuel de la planche du kit (tâche 1, étape 4).

---

### Tâche 1 : logo, kit, charte et plaquette en KM

**Fichiers :**
- Modifier :
  - `scripts/brand-assets/logo.py`, dictionnaire `fichiers` : préfixe `km-`, commentaire « KM seul » ;
  - `scripts/brand-assets/exporter.mjs` : listes `logos` et `carres` en `km-…` ; dimensions lues dans le `viewBox` de chaque SVG pour le PDF (plus de 545/145/99 en dur) ; PNG de signature `km-isolation-logo-480.png` ;
  - `scripts/brand-assets/render.sh` : `km-icone.svg` vers `favicon.svg` ; noms `charte-graphique-km-isolation.pdf`, `plaquette-km-isolation.pdf`, `KM-ISOLATION-identite-visuelle.zip` ;
  - `scripts/brand-assets/favicon.html` et `og.html` : sources `km-…`, `alt="KM ISOLATION"` ;
  - `docs/marque/charte.html` : images `km-…`, texte « KM » ;
  - la description du logo (ligne ~111) devient : « Le logo associe le nom « KM », en capitales italiques très grasses, à une flèche orange qui prolonge le K. » ;
  - le sigle s'appelle « KM » ;
  - `scripts/brand-assets/plaquette.html` : « KM ISOLATION », `kmisolation.com`, `kmisolation.com/devis`, `contact@kmisolation.com` ;
  - `scripts/brand-assets/plaquette.py`, si un nom de fichier y figure.
- Supprimer (`git rm`) :
  - `public/images/marque/mbk-*.svg` ;
  - `docs/marque/kit-logo/{svg,png,pdf}/mbk-*` ;
  - `docs/marque/charte-graphique-mbk-isolation.pdf`, `docs/marque/plaquette-mbk-isolation.pdf`, `docs/marque/MBK-ISOLATION-identite-visuelle.zip` ;
  - `scripts/brand-assets/out/mbk-*` s'ils sont suivis.
- Garder : `public/images/marque/mbk-isolation-logo-480.png`.

- [ ] **Étape 1 : modifier les scripts et gabarits ci-dessus.**
- [ ] **Étape 2 : régénérer.** Commande : `bash scripts/brand-assets/render.sh`. Résultat attendu : les deux messages « Fichiers générés » et « Charte, plaquette et archive », sans erreur.
- [ ] **Étape 3 : contrôler les SVG.**
  - Commande : `for f in public/images/marque/km-*.svg; do bash ~/.claude/skills/identite-visuelle/scripts/verifier-svg.sh "$f"; done`.
  - Résultat attendu : « aucune image incorporée » pour chaque fichier ; couleurs limitées à `#001e36`, `#e8650a`, `#ffffff`, `#000000`.
- [ ] **Étape 4 : contrôle visuel.**
  - Ouvrir `docs/marque/kit-logo/png/km-isolation-logo-1200.png`, `km-sigle-480.png`, `public/images/og-default.png`, puis les pages 1 et 2 de la charte (`pdftoppm` en conteneur, voir `rendu.md`).
  - Vérifier : aucune déformation, aucune troncature, « KM » partout.
  - Vérifier aussi `git grep -n -i mbk -- scripts/brand-assets docs/marque` : le seul résultat restant doit être la mention historique de l'en-tête de `logo.py`.
- [ ] **Étape 5 : commit.** `feat: logo KM ISOLATION (B retiré, K devant M) et kit, charte, plaquette régénérés`

### Tâche 2 : le site affiche KM ISOLATION

**Fichiers :**
- Créer : `tests/Unit/MarqueKmTest.php`.
- Modifier, côté site :
  - `resources/js/components/brand/Logo.vue` : `/images/marque/km-isolation-logo{-negatif}.svg?v=2`, `alt="KM ISOLATION"` ;
  - `app/Seo/DonneesStructurees.php` : logo `/images/marque/km-isolation-logo-480.png` ;
  - `app/Showcase/Http/Controllers/SignatureController.php` : `km-isolation-logo-480.png` ;
  - `resources/views/app.blade.php` : `og:site_name` = `{{ config('company.name') }}`, `og:image` en `?v=4` ;
  - `resources/js/Pages/Errors/NotFound.vue`, `ServerError.vue`, `resources/js/layouts/PublicLayout.vue` (valeur de repli), `resources/js/components/layout/Footer.vue` : « KM ISOLATION » ;
  - `resources/js/layouts/AdminLayout.vue` : « Gestion KM » ;
  - `resources/js/Pages/Admin/Devis/Show.vue`, `Factures/Show.vue` : « l'adresse de KM » ;
  - `resources/js/components/brand/IleDeFranceMap.vue` : titre « KM ISOLATION » ;
  - `resources/js/components/showcase/CoupeGaine.vue` : « calorifugée par KM ».
- Modifier, côté légal :
  - `resources/js/Pages/Legal/Mentions.vue` : la branche « personne » affiche exactement « Ce site présente l'activité de KM ISOLATION, nom commercial de {{ props.editeur.nom }}, entrepreneur individuel, qui en est l'éditeur. » ;
  - dans la même page, propriété intellectuelle : « appartiennent à KM ISOLATION » ;
  - `resources/js/Pages/Legal/Confidentialite.vue` : « KM ISOLATION » (4 endroits).
- Modifier, côté mails et facturation :
  - `app/Quotes/Mail/NewQuoteRequestMail.php` : sujet `'Nouvelle demande de devis — '.config('company.name')` ;
  - `resources/views/emails/quote-request.blade.php` : « depuis le site {{ config('company.name') }} » ;
  - `app/Billing/InformationsLegales.php` : message « Informations légales de KM incomplètes : … » ;
  - `resources/views/billing/pdf/layout.blade.php` : `km-isolation-logo.svg`.
- Modifier, côté configuration et données :
  - `config/company.php` : valeur par défaut `'KM ISOLATION'` ;
  - `app/Seo/Pages.php` : les deux descriptions en « KM ISOLATION » ;
  - commentaires « MBK » devenus « KM » dans `config/admin.php`, `config/showcase.php`, `app/Billing/RegimeTva.php`, `app/Billing/Actions/EnvoyerDevis.php`, `EnvoyerFacture.php`, `database/seeders/*.php`, `resources/css/app.css`.
- Tests à mettre à jour : les assertions « MBK ISOLATION » deviennent « KM ISOLATION », et `contact@mbkisolation.test` devient `contact@kmisolation.test`, dans :
  - `tests/Feature/Billing/{BillingTestHelpers,DevisPdfTest,SuiviTest,FactureAcompteTest}.php` ;
  - `tests/Feature/Legal/LegalPagesTest.php` ;
  - `tests/Feature/Seo/{MetaPagesTest,ServiceSsrTest}.php` ;
  - `tests/Feature/Showcase/{CertificationsPageTest,HomePageTest,PortfolioPageTest,SeoMetaTest}.php` ;
  - `tests/Feature/SignatureTest.php` (`km-isolation-logo-480.png`) ;
  - `tests/Unit/ZoneInterventionTest.php` (commentaire) ;
  - le nom de méthode `test_home_explains_how_mbk_works_in_four_steps` devient `…how_km_works…`.

  `FactureAcompteTest` attend « Informations légales de KM incomplètes : siret ». `SeoMetaTest` attend `og:site_name" content="KM ISOLATION"` et `og-default.png?v=4`.

**Interfaces :** consomme les fichiers `public/images/marque/km-*` de la tâche 1.

- [ ] **Étape 1 : écrire `tests/Unit/MarqueKmTest.php`** (`Tests\TestCase`, sans base de données), avec quatre tests :
  - `test_no_legacy_name_in_application_code` : aucune occurrence de `/mbk/i` dans les fichiers de `app/`, `config/`, `database/`, `resources/` et `routes/`. Le message d'échec liste `fichier:ligne`.
  - `test_every_brand_image_referenced_in_code_exists` : chaque chaîne `images/marque/[\w.-]+\.(svg|png)` trouvée dans `app/`, `resources/` et `config/` existe dans `public/images/marque/`.
  - `test_legacy_signature_png_is_still_served` : `public_path('images/marque/mbk-isolation-logo-480.png')` existe.
  - `test_mentions_present_km_as_a_trade_name` : `resources/js/Pages/Legal/Mentions.vue` contient « nom commercial » et ne contient plus « en cours de création ».
- [ ] **Étape 2 : mettre à jour les tests existants listés ci-dessus.**
- [ ] **Étape 3 : vérifier l'échec.** Commande : `npm run build && ~/.local/bin/dphp php artisan test`. Résultat attendu : échecs sur `MarqueKmTest` et sur les assertions « KM ISOLATION ».
- [ ] **Étape 4 : modifier le code listé ci-dessus.**
- [ ] **Étape 5 : vérifier la réussite.** Commande : `npm run build && ~/.local/bin/dphp php artisan test`. Résultat attendu : tous les tests passent (212 avant la branche, plus les 4 de `MarqueKmTest`).
- [ ] **Étape 6 : commit.** `feat: le site, les mails et les PDF affichent KM ISOLATION`

### Tâche 3 : modèles d'environnement et contrôle final

**Fichiers :**
- Modifier `.env.production.example` : `APP_NAME="KM ISOLATION"`, `MAIL_FROM_NAME="KM ISOLATION"`, `COMPANY_NAME="KM ISOLATION"`, et le commentaire « Informations légales de KM ». Les noms `mbk_*`, `mbk_isolation`, `mbk` et le chemin `/var/www/mbk-isolation` restent.
- Modifier `.env.example` si un nom MBK y figure.
- Modifier `phpunit.xml` : `gerant@km.test`.
- Modifier les commentaires de `docker/php/Dockerfile` et `.dockerignore` : « KM ISOLATION ».

- [ ] **Étape 1 : faire les modifications.**
- [ ] **Étape 2 : relancer la suite.** Commande : `~/.local/bin/dphp php artisan test`. Résultat attendu : tous les tests passent.
- [ ] **Étape 3 : contrôle final.**
  - Commande : `git grep -n -i mbk -- . ':!docs/superpowers' ':!public/build'`.
  - Résultat attendu : il ne reste que des éléments hors périmètre (déploiement, compose, `deploy/`, workflow, noms internes de `.env.production.example`), l'en-tête historique de `logo.py`, la spec et ce plan.
- [ ] **Étape 4 : commit.** `chore: modèles d'environnement et commentaires au nom de KM ISOLATION`

---

Après les tâches (hors plan d'exécution, fait par l'agent principal) :
- relecture de toute la branche ;
- sous-agent `relecteur-securite` ;
- PR ;
- bloc de production pour Mehdi (`vps-intervention`) ;
- rapport `~/DevMeb/docs/rapports/2026-12-14-renommage-km-isolation.md`.
