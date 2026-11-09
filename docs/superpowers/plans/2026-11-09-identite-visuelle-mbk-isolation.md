# Identité visuelle MBK ISOLATION — Plan d'implémentation

> **For agentic workers:** REQUIRED SUB-SKILL: Use superpowers:subagent-driven-development (recommended) or superpowers:executing-plans to implement this plan task-by-task. Steps use checkbox (`- [ ]`) syntax for tracking.

**Goal:** Remplacer l'habillage provisoire (bleu/gris) par la piste B « Marine affirmé » tirée du logo, sur toutes les pages, sans régression.

**Architecture:** Jetons de design dans `@theme` (`marine-*`, `accent-*`, `neutre-*`, polices), polices Barlow auto-hébergées via Fontsource ; remplacement mécanique des anciennes classes puis composants dédiés (logo, bandeaux) ; favicon et image OG générées par Chromium headless et versionnées ; vérification par script de contraste et captures d'écran.

**Tech Stack:** Tailwind CSS v4 (`@theme`), Vue 3 `<script setup>`, Inertia v3, `@fontsource/barlow@5.3.0`, `@fontsource/barlow-semi-condensed@5.3.0`, Node (scripts `.mjs` sans dépendance), Playwright en Docker pour les captures.

**Spec:** `docs/superpowers/specs/2026-11-09-identite-visuelle-mbk-isolation-design.md` — maquette retenue : option B de `.superpowers/brainstorm/53024-1794184664/content/pistes-visuelles.html`.

## Global Constraints

- Palettes exactes (`resources/css/app.css`, bloc `@theme`) :
  - `marine` : 50 `#EEF4F9`, 100 `#D7E3EE`, 200 `#AFC6DB`, 300 `#7F9FBD`, 400 `#52789B`, 500 `#2F5679`, 600 `#1B4062`, 700 `#0F3050`, 800 `#062641`, **900 `#001E36`** (logo), 950 `#00111F`.
  - `accent` : 50 `#FEF4EC`, 100 `#FDE5D2`, 200 `#FAC7A0`, 300 `#F6A266`, 400 `#F07F34`, **500 `#E8650A`** (logo), **600 `#C2540A`** (boutons), 700 `#9C440B`, 800 `#7C370E`, 900 `#652F10`, 950 `#371505`.
  - `neutre` : 50 `#F5F8FA`, 100 `#EBF0F4`, 200 `#D9E1E8`, 300 `#BCC8D3`, 400 `#8F9EAE`, 500 `#64748A`, 600 `#4B5A6E`, 700 `#3A4758`, 800 `#283342`, 900 `#18212C`.
  - Les palettes `primary-*` et `secondary-*` **disparaissent** (aucun alias).
- Contrastes (mesurés, WCAG AA ≥ 4,5:1 pour le texte) : boutons = `bg-accent-600` + texte blanc (4,6) ; texte orange sur fond clair = `accent-700` minimum (6,47) ; `accent-500` uniquement graphique ou texte sur marine (5,08) ; texte secondaire sur fond `neutre-100` = `neutre-600` minimum (`neutre-500` y échoue : 4,15).
- Polices : `--font-sans: 'Barlow', ui-sans-serif, system-ui, sans-serif` ; `--font-display: 'Barlow Semi Condensed', 'Barlow', ui-sans-serif, sans-serif` ; titres en `font-display italic font-extrabold` (800) ou `font-bold` (700). Imports Fontsource dans `resources/js/app.js` : `@fontsource/barlow/400.css`, `500.css`, `600.css`, `@fontsource/barlow-semi-condensed/700-italic.css`, `800-italic.css`. **Aucune requête vers Google.**
- Aucun nouveau texte : seuls les titres et intros existants sont déplacés.
- Accessibilité conservée : focus visibles (`focus-visible:ring-2` ; `ring-accent-600` sur fond clair, `ring-accent-500` sur fond marine), lien d'évitement, `aria-*` du menu, éléments décoratifs `aria-hidden="true"`.
- PHP via `~/.local/bin/dphp` ; `npm run build` avant `dphp php artisan test`. Commits en français `type: description`.

## Review Focus

1. **Texte blanc sur fond blanc** quand le header transparent de l'accueil est réutilisé ailleurs, ou le menu mobile ouvert sur l'accueil → captures desktop/mobile de chaque page, menu mobile ouvert (tâche 7).
2. **Contraste d'une combinaison non prévue** (ex. orange 500 sur blanc) introduite à la main → `scripts/check-contrast.mjs` refuse toute classe `text-accent-(50…600)` sur fond clair et toute paire non listée (tâche 1 + tâche 7).
3. **Reste d'une ancienne classe** `primary-*` / `secondary-*` (couleur absente → texte noir par défaut sans erreur de build) → test `grep` dans la tâche 2.
4. **Bandeau à coupe diagonale qui masque le contenu** sur petit écran (titre long, ex. un nom de service) → capture mobile 390 px de `services/show` (tâche 7).
5. **Image de partage ou favicon absente en production** (chemin relatif, fichier non versionné) → test feature `BrandAssetsTest` (tâche 6).

---

### Task 1: Jetons de design, polices et contrôle des contrastes

**Files:**
- Modify: `resources/css/app.css` (bloc `@theme`)
- Modify: `resources/js/app.js` (imports Fontsource)
- Modify: `package.json`, `package-lock.json` (`@fontsource/barlow@5.3.0`, `@fontsource/barlow-semi-condensed@5.3.0` en `dependencies`)
- Create: `scripts/check-contrast.mjs`

**Interfaces:**
- Produces: classes Tailwind `bg|text|border|ring|outline-{marine|accent|neutre}-{50…950}`, `font-sans`, `font-display` ; commande `node scripts/check-contrast.mjs` (code 0 si OK).

- [ ] **Step 1: Écrire `scripts/check-contrast.mjs`** (Node pur, sans dépendance) : lit les variables `--color-*` de `resources/css/app.css`, calcule le ratio WCAG et vérifie la liste fixe de paires ; affiche `OK|KO <ratio> <paire>` et sort en code 1 au premier KO. Paires et minimums :
  `marine-900/blanc ≥ 4.5`, `neutre-700/blanc ≥ 4.5`, `neutre-600/blanc ≥ 4.5`, `neutre-600/neutre-50 ≥ 4.5`, `neutre-600/neutre-100 ≥ 4.5`, `blanc/accent-600 ≥ 4.5`, `blanc/accent-700 ≥ 4.5`, `accent-700/blanc ≥ 4.5`, `accent-500/marine-900 ≥ 4.5`, `accent-500/marine-950 ≥ 4.5`, `blanc/marine-950 ≥ 4.5`, `marine-200/marine-950 ≥ 4.5`, `marine-200/marine-900 ≥ 4.5`, `accent-600/blanc ≥ 3` (anneau de focus), `accent-500/marine-950 ≥ 3` (anneau sur marine).
  Second contrôle du même script : aucune classe `text-accent-(50|100|200|300|400|500|600)` dans `resources/js/**/*.vue` hors d'un élément portant aussi `bg-marine-` (fond sombre) — contrôle par ligne : la ligne contenant la classe doit contenir `bg-marine-` ou le fichier doit être listé dans `DARK_CONTEXT = ['components/layout/Footer.vue', 'components/brand/Logo.vue', 'components/brand/PageBanner.vue', 'components/brand/HomeHero.vue']`.
- [ ] **Step 2: Lancer** `node scripts/check-contrast.mjs` → **échec** (variables `--color-marine-*` absentes).
- [ ] **Step 3: Installer les polices** `npm install @fontsource/barlow@5.3.0 @fontsource/barlow-semi-condensed@5.3.0` et ajouter les 5 imports CSS en tête de `resources/js/app.js`.
- [ ] **Step 4: Ajouter dans `@theme`** les palettes `marine`, `accent`, `neutre` et les polices des Global Constraints. **Ne pas encore supprimer** `primary-*` / `secondary-*` (tâche 2).
- [ ] **Step 5: Vérifier** : `node scripts/check-contrast.mjs` → tous `OK`, code 0 ; `npm run build` → OK ; `grep -c "fonts.googleapis" public/build/assets/*.css` → `0` ; `ls public/build/assets | grep -c "barlow.*woff2"` ≥ 5 ; `npm run build && ~/.local/bin/dphp php artisan test` → 26 tests verts.
- [ ] **Step 6: Commit** : `feat: palettes marine/accent/neutre et polices barlow auto-hebergees`.

### Task 2: Remplacement des anciennes classes

**Files:**
- Modify: tous les fichiers de `resources/js/**/*.vue` qui contiennent `primary-` ou `secondary-` ; `resources/css/app.css` (suppression des palettes `primary`/`secondary` et de `--font-sans: 'Inter'…` déjà remplacé)

**Interfaces:**
- Consumes: jetons de la tâche 1.

Table de correspondance (appliquée telle quelle, puis revue) :

| Ancienne classe | Nouvelle |
|---|---|
| `text-secondary-900` | `text-marine-900` |
| `text-secondary-700` | `text-neutre-700` |
| `text-secondary-600` | `text-neutre-600` |
| `text-secondary-500` | `text-neutre-600` |
| `border-secondary-200` / `-300` | `border-neutre-200` / `border-neutre-300` |
| `bg-secondary-50` / `-100` / `-200` | `bg-neutre-50` / `bg-neutre-100` / `bg-neutre-200` |
| `outline-secondary-400` | `outline-neutre-400` |
| `bg-primary-600` / `bg-primary-700` | `bg-accent-600` / `bg-accent-700` |
| `bg-primary-50` | `bg-accent-50` |
| `text-primary-600` | `text-accent-700` |
| `text-primary-700` | `text-accent-800` |
| `ring-primary-600` / `ring-primary-500` | `ring-accent-600` / `ring-accent-500` |
| `outline-primary-600` | `outline-accent-600` |
| (préfixes `hover:`, `focus:`, `focus-visible:` conservés) | |

- [ ] **Step 1: Écrire le test de garde** `tests/Unit/NoLegacyPaletteTest.php` : `test_no_legacy_palette_classes_remain` parcourt `resources/js` (`RecursiveDirectoryIterator`, fichiers `.vue`/`.js`) et `resources/css/app.css`, et `assertSame([], $matches)` où `$matches` liste les fichiers contenant `/\b(?:[a-z-]+:)*(?:bg|text|border|ring|outline|from|to|via|fill|stroke|divide|placeholder|decoration)-(?:primary|secondary)-\d+/` ou `--color-(primary|secondary)-`.
- [ ] **Step 2: Lancer** `~/.local/bin/dphp php artisan test --filter=NoLegacyPaletteTest` → **FAIL** (liste des fichiers concernés).
- [ ] **Step 3: Appliquer la table** à tous les fichiers listés ; supprimer `--color-primary-*`, `--color-secondary-*` et l'ancienne `--font-sans` de `app.css`.
- [ ] **Step 4: Vérifier** : test de garde **PASS** ; `node scripts/check-contrast.mjs` → OK ; `npm run build && ~/.local/bin/dphp php artisan test` → tout vert.
- [ ] **Step 5: Commit** : `refactor: remplacement des palettes provisoires par marine, accent et neutre`.

### Task 3: Logo provisoire, header et footer

**Files:**
- Create: `resources/js/components/brand/Logo.vue`
- Modify: `resources/js/components/layout/Header.vue`, `resources/js/components/layout/Footer.vue`, `resources/js/layouts/PublicLayout.vue`

**Interfaces:**
- Produces: `Logo` — props `variant: { type: String, default: 'dark', validator: v => ['light','dark'].includes(v) }` (`light` = texte blanc pour fond marine, `dark` = texte `marine-900` pour fond clair) et `size: { type: String, default: 'md', validator: v => ['sm','md','lg'].includes(v) }` ; rend un `<svg role="img" aria-label="MBK ISOLATION">` : « MBK » (`font-display`, italique, 800), parallélogramme incliné `fill="#E8650A"` immédiatement après le K, « ISOLATION » (Barlow 600, `letter-spacing` large) dessous. Hauteurs : `sm` 28 px, `md` 40 px, `lg` 64 px.
- Produces: `Header` — prop `overlay: { type: Boolean, default: false }` : `true` = `absolute inset-x-0 top-0 z-20 bg-transparent`, `false` = `bg-marine-950` ; dans les deux cas logo `variant="light"`, liens `text-white` (actif : `text-accent-500` + `aria-current="page"`), CTA « Demander un devis » `bg-accent-600 hover:bg-accent-700 text-white`, anneaux `focus-visible:ring-accent-500 ring-offset-marine-950`. Panneau mobile : `bg-marine-950`. Comportements existants inchangés (Échap, `aria-expanded`, `aria-controls`).
- Produces: `PublicLayout` — calcule `overlay` = `usePage().component === 'Home'` et le passe à `Header`.
- Produces: `Footer` — fond `bg-marine-950`, texte `text-marine-200`, logo `variant="light" size="sm"`, coordonnées et liens existants inchangés, liens `hover:text-white`.

- [ ] **Step 1: Test feature** `tests/Feature/BrandLayoutTest.php` : `test_layout_html_has_lang_and_theme_color` → `GET /` contient `<html lang="fr">` et `<meta name="theme-color" content="#001E36">` ; **FAIL** (theme-color absent). Ajouter la meta dans `resources/views/app.blade.php`. **PASS**.
- [ ] **Step 2: Créer `Logo.vue`**, modifier `Header.vue`, `Footer.vue`, `PublicLayout.vue` selon les Interfaces.
- [ ] **Step 3: Vérifier** : `node scripts/check-contrast.mjs` → OK (Header : pas de `text-accent-500` hors fond marine — le header est toujours sur marine : ajouter `components/layout/Header.vue` à `DARK_CONTEXT` dans le script) ; `npm run build && ~/.local/bin/dphp php artisan test` → vert.
- [ ] **Step 4: Commit** : `feat: logo provisoire, header et footer aux couleurs marine`.

### Task 4: Bandeaux (accueil et pages intérieures)

**Files:**
- Create: `resources/js/components/brand/HomeHero.vue`, `resources/js/components/brand/PageBanner.vue`
- Modify: `resources/js/Pages/Home.vue`, `Services/Index.vue`, `Services/Show.vue`, `Portfolio/Index.vue`, `Certifications/Index.vue`, `Devis/Index.vue`, `Errors/NotFound.vue`, `Errors/ServerError.vue`

**Interfaces:**
- Produces: `PageBanner` — props `title: { type: String, required: true }`, `intro: { type: String, default: null }` ; slot par défaut optionnel (sous l'intro) ; `<section class="bg-marine-900 text-white">` avec `h1` (`font-display italic font-extrabold`, `text-3xl sm:text-4xl`), intro `text-marine-200`, flèche décorative `accent-500` en biais (`aria-hidden="true"`), bas en coupe diagonale : `clip-path: polygon(0 0, 100% 0, 100% calc(100% - clamp(24px, 5vw, 72px)), 0 100%)`, padding bas ≥ hauteur de la coupe + 1rem pour que le texte ne soit jamais rogné.
- Produces: `HomeHero` — reprend le titre, le paragraphe et le bouton « Demander un devis » actuels de `Home.vue` ; même coupe ; `md:min-h-[70vh]` ; contenu décalé sous le header en overlay (`pt-28 md:pt-36`) ; bouton `bg-accent-600 hover:bg-accent-700`.
- Chaque page : le `h1` et l'intro existants passent dans `PageBanner` (Services/Show : `title = service.title`, `intro = service.summary`) ; aucun texte ajouté ni retiré ; le reste du contenu sur fond blanc / `neutre-50` en alternance.

- [ ] **Step 1: Test feature** `tests/Feature/PageHeadingsTest.php` (Inertia, sans rendu Vue) : pour `/`, `/services`, `/services/{slug}`, `/realisations`, `/certifications`, `/devis` → `assertOk()` (non-régression des routes et des props après refonte des pages). Doit **passer avant et après** (filet de sécurité).
- [ ] **Step 2: Créer les deux composants**, modifier les 8 pages.
- [ ] **Step 3: Vérifier** : `npm run build && ~/.local/bin/dphp php artisan test` → vert ; `node scripts/check-contrast.mjs` → OK ; `grep -c "<h1" resources/js/Pages/**/*.vue resources/js/components/brand/*.vue` : exactement **un `h1` par page** rendue (le `h1` vit dans `PageBanner`/`HomeHero`, plus dans les pages).
- [ ] **Step 4: Commit** : `feat: bandeaux marine a coupe diagonale sur toutes les pages`.

### Task 5: Composants (boutons, cartes, formulaire, toast)

**Files:**
- Modify: `resources/js/components/ui/Button.vue`, `Input.vue`, `Select.vue`, `Textarea.vue`, `Toast.vue`, `resources/js/components/showcase/ServiceCard.vue`, `ChantierCard.vue`, `CertificationBadge.vue`, `PortfolioFilter.vue`

**Interfaces:**
- `Button` variantes : `primary` = `bg-accent-600 hover:bg-accent-700 text-white focus-visible:outline-accent-600` ; `secondary` = `border border-marine-900 text-marine-900 hover:bg-marine-50` ; `ghost` = `text-marine-900 hover:bg-neutre-100` ; `danger` = inchangé (`bg-red-600`, 4,83:1). Props et comportements (`loading`, `aria-busy`) inchangés.
- `ServiceCard` : filet `border-l-4 border-accent-500` (graphique), titre `text-marine-900 font-semibold`, résumé `text-neutre-600`, survol `hover:shadow-md hover:-translate-y-0.5 transition duration-200`.
- `ChantierCard` / `CertificationBadge` : bordures `neutre-200`, titres `marine-900` ; placeholders « Photo à venir » et initiale : `bg-marine-50 text-marine-700` (≥ 4,5:1 à vérifier par le script — ajouter la paire `marine-700/marine-50`).
- Champs : bordure `neutre-300`, focus `ring-accent-600`, erreurs inchangées (`red-600`).
- `Toast` : fond `bg-marine-900`, filet `border-l-4 border-accent-500`, texte blanc.

- [ ] **Step 1: Ajouter la paire `marine-700/marine-50 ≥ 4.5`** au script → lancer → OK attendu (sinon ajuster la teinte du placeholder vers `marine-800`).
- [ ] **Step 2: Modifier les 9 composants** selon les Interfaces.
- [ ] **Step 3: Vérifier** : script de contraste OK ; `npm run build && ~/.local/bin/dphp php artisan test` → vert.
- [ ] **Step 4: Commit** : `feat: boutons, cartes et formulaire aux couleurs de la marque`.

### Task 6: Favicon, image de partage, meta

**Files:**
- Create: `public/favicon.svg`, `public/favicon.ico` (remplace l'actuel), `public/apple-touch-icon.png` (180×180), `public/images/og-default.png` (1200×630)
- Create: `scripts/brand-assets/og.html`, `scripts/brand-assets/favicon.html`, `scripts/brand-assets/render.sh` (génération par Chromium headless dans `mcr.microsoft.com/playwright:<tag exact relevé au moment de l'exécution>`, polices chargées depuis `node_modules/@fontsource/*/files/`)
- Modify: `resources/views/app.blade.php`
- Test: `tests/Feature/BrandAssetsTest.php`

**Interfaces:**
- Favicon : « M » italique 800 blanc sur carré `#001E36`, parallélogramme `#E8650A` dans l'angle supérieur droit. OG : fond `#001E36`, logo clair, accroche « L'isolation de vos réseaux aérauliques, partout en France », flèche `#E8650A` en biais.
- Blade : `<link rel="icon" href="/favicon.svg" type="image/svg+xml">`, `<link rel="icon" href="/favicon.ico" sizes="32x32">`, `<link rel="apple-touch-icon" href="/apple-touch-icon.png">`, `<meta data-inertia="og:image" property="og:image" content="{{ url('/images/og-default.png') }}">` + `og:image:width` 1200, `og:image:height` 630, `twitter:card` = `summary_large_image`.

- [ ] **Step 1: Écrire `BrandAssetsTest`** : `test_server_html_declares_brand_assets` → `GET /` contient `rel="icon" href="/favicon.svg"`, `apple-touch-icon`, `property="og:image" content="http://localhost/images/og-default.png"` (URL absolue de l'env de test) ; `test_brand_asset_files_exist` → `file_exists(public_path(...))` pour les 4 fichiers et `getimagesize(public_path('images/og-default.png'))` = `[1200, 630]`, `apple-touch-icon.png` = `[180, 180]`. **FAIL**.
- [ ] **Step 2: Écrire les gabarits HTML et `render.sh`**, générer les 4 fichiers, compléter le Blade.
- [ ] **Step 3: Vérifier** : test **PASS** ; regarder les 4 images générées (lecture des PNG) — logo lisible, pas de police de repli.
- [ ] **Step 4: Commit** : `feat: favicon, image de partage et meta de marque`.

### Task 7: Vérification visuelle et ajustements

**Files:**
- Create: `scripts/screenshots.sh` (lance l'app en local — même méthode que `scripts/smoke-test-deploy.sh` ou `php artisan serve` via `dphp` + `npm run build` — puis Playwright Docker ; sorties dans `.superpowers/` non versionné)
- Modify: tout fichier Vue nécessitant un ajustement constaté.

- [ ] **Step 1: Captures** desktop 1280×800 et mobile 390×844 de `/`, `/services`, `/services/calorifuge-thermique`, `/realisations`, `/certifications`, `/devis` (vide puis soumis vide pour afficher les erreurs), `/page-inexistante` ; plus `/` en mobile **menu ouvert** ; plus navigation au clavier (Tab) sur `/` avec capture du focus du premier lien et du CTA.
- [ ] **Step 2: Lire chaque capture** et lister les défauts (texte illisible, blanc sur blanc, coupe qui rogne, focus invisible, débordement horizontal) ; les corriger ; recapturer jusqu'à zéro défaut.
- [ ] **Step 3: Vérifier** : `node scripts/check-contrast.mjs` OK ; `~/.local/bin/dphp vendor/bin/pint --test` OK ; `npm run build && ~/.local/bin/dphp php artisan test` vert ; `scripts/smoke-test-deploy.sh` vert (la refonte ne casse pas le déploiement).
- [ ] **Step 4: Commit** : `fix: ajustements visuels apres revue des captures` (si des corrections ont été faites).
