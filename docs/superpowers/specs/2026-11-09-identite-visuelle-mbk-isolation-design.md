# Identité visuelle MBK ISOLATION — design

Date : 2026-11-09 · Auteur : Mehdi Mebarki (avec Claude)

## Intention

Remplacer l'habillage provisoire du site (bleu Tailwind `#2563eb`, gris, titre texte « MBK ISOLATION ») par une identité tirée du logo de l'entreprise, pour que le site paraisse **sérieux et professionnel** (choix de Mehdi) et cohérent avec le logo.

Direction choisie par Mehdi parmi trois maquettes : **« B — Marine affirmé »** (maquette conservée dans `.superpowers/brainstorm/…/content/pistes-visuelles.html`).

## Objectifs

1. Palette, typographie et éléments graphiques de la piste B appliqués à **toutes les pages** (Accueil, Services index/show, Réalisations, Certifications, Devis, erreurs 404/500), header et footer compris.
2. Logo provisoire en SVG dans le header et le footer, favicon et image de partage (Open Graph) dérivées.
3. Aucune régression : structure des pages, contenus, accessibilité (contrastes WCAG AA, focus visibles, navigation clavier), états UI (chargement, vide, erreur, succès), SEO et tests existants.

## Non-objectifs

- Pas de refonte de structure ni de nouveau contenu (textes, photos réelles, logos de certifications : en attente du client).
- Pas de reproduction approximative du logo d'origine à partir de la capture d'écran.
- Pas de mode sombre.

## Anti-objectifs

- Texte orange sur fond blanc ou texte gris clair qui échoue au contraste WCAG AA.
- Polices chargées depuis Google (fuite d'IP visiteurs vers un tiers ; RGPD).
- Une identité « générique » qui ne rappelle pas le logo.

## Faits établis

- **Logo** (capture d'écran, `MBK ISOLATION LOGO.jpeg`, non versionnée, 739×1600) : « MBK » en capitales grasses géométriques **inclinées**, « ISOLATION » en capitales espacées dessous ; marine mesuré **`#001E36`** ; flèche orange sur le K, mesurée **`#E8650A`**. Fichier source (vectoriel) **non disponible** pour l'instant.
- **Site actuel** : Tailwind v4, palette provisoire `primary-*` (bleu) et `secondary-*` (gris ardoise) dans `@theme` de `resources/css/app.css`, police `Inter` (déclarée mais non chargée). Composants : `layouts/PublicLayout.vue`, `components/layout/Header.vue` / `Footer.vue`, `components/ui/*` (Button, Input, Select, Textarea, Toast), `components/showcase/*` (ServiceCard, ChantierCard, CertificationBadge, PortfolioFilter), pages Inertia sous `resources/js/Pages/`. Les classes `primary-*` / `secondary-*` sont utilisées partout.

## Décisions de Mehdi

- Piste **B — Marine affirmé**.
- Ton : sérieux et professionnel.
- Logo provisoire accepté en attendant le fichier d'origine.

## Décisions de Claude (à valider en relisant)

1. **Palettes** dans `@theme` :
   - `--color-marine-50 … 950` construite autour de `#001E36` (= `marine-900`) ;
   - `--color-orange-50 … 950` (nom `accent-*` pour ne pas écraser l'orange de Tailwind) construite autour de `#E8650A` (= `accent-500`) ;
   - neutres légèrement bleutés `--color-neutre-50 … 900` ;
   - les anciennes palettes `primary-*` / `secondary-*` sont **remplacées** (pas d'alias) : chaque usage est revu, page par page.
2. **Contrastes (mesurés)** : blanc sur `#E8650A` = **3,33:1** (échoue en AA pour du texte de bouton) ; blanc sur `#C2540A` = **4,6:1** ; marine `#001E36` sur `#E8650A` = 5,08:1 ; `#E8650A` sur marine = 5,08:1 ; blanc sur marine = 16,95:1. Donc :
   - **boutons d'action** : fond **`accent-600 = #C2540A`**, texte blanc (4,6:1), survol `accent-700` ;
   - **`#E8650A` (accent-500)** réservé aux éléments graphiques (flèche, filets, puces) et au **texte orange sur fond marine** (5,08:1) ;
   - texte orange sur fond blanc : interdit sauf `accent-700` ou plus foncé (≥ 4,5:1, mesuré par le plan) ;
   - texte courant marine ou neutre ≥ 4,5:1.
3. **Typographie** : titres **Barlow Semi Condensed** italique 700/800 ; texte **Barlow** 400/500/600 ; fichiers `woff2` **auto-hébergés** dans `public/fonts/` (sous-ensemble latin), `font-display: swap`, préchargement des deux fichiers critiques. Licence SIL OFL (libre).
4. **Accueil** : bandeau marine plein (hauteur ~ 70 vh desktop, contenu mobile-first), flèche orange en biais décorative (`aria-hidden`), bas du bandeau en **coupe diagonale** (`clip-path`), puis sections sur fond blanc / neutre-50 en alternance.
5. **Pages intérieures** : bandeau marine court (titre de page + fil d'accroche) avec la même coupe diagonale.
6. **Header** : sur l'accueil, transparent sur le bandeau marine (texte blanc) ; ailleurs fond marine-950 ; menu mobile conservé (mêmes comportements d'accessibilité).
7. **Footer** : fond marine-950, texte neutre clair, coordonnées (`COMPANY_EMAIL`, `COMPANY_PHONE`, zone d'intervention), liens de navigation.
8. **Cartes** : services avec filet orange à gauche ; chantiers et certifications harmonisés (bordures neutres, titres marine) ; placeholders « Photo à venir » / initiale restylés aux nouvelles couleurs.
9. **Boutons** (`ui/Button`) : variante `primary` = fond accent + texte (selon décision 2), `secondary` = contour marine, `ghost`, `danger` conservées ; focus visible orange sur fond marine, marine sur fond clair.
10. **Logo provisoire** : composant `components/brand/Logo.vue` (SVG texte inline, `role="img"` + `aria-label="MBK ISOLATION"`), variantes claire (sur marine) et foncée (sur blanc) ; un seul fichier à remplacer quand le logo d'origine arrivera.
11. **Favicon** : monogramme « M » italique blanc sur carré marine avec angle orange, en `favicon.svg` + `favicon.ico` 32 px + `apple-touch-icon.png` 180 px. **Image de partage** `public/images/og-default.png` 1200×630 (fond marine, logo, accroche), référencée par les meta `og:image` existantes.
12. **`theme-color`** marine dans le layout Blade.

## Précisions (issues de la relecture du design)

13. **Logo provisoire = wordmark de la maquette B** : « MBK » (Barlow Semi Condensed italique 800) suivi d'un **parallélogramme orange incliné** (`#E8650A`) évoquant la flèche du K, « ISOLATION » en capitales espacées (Barlow 600) en dessous ou à côté selon la place. SVG inline avec `<text>` utilisant les polices auto-hébergées (le site les charge déjà) ; pas de conversion en tracés. Composant unique `components/brand/Logo.vue`, props `variant: 'light' | 'dark'` et `size`.
14. **Polices** : paquets npm **`@fontsource/barlow`** (400, 500, 600) et **`@fontsource/barlow-semi-condensed`** (700-italic, 800-italic), importés dans `resources/js/app.js` → servis par Vite depuis le site (auto-hébergement, aucune requête Google). Sous-ensemble `latin` de Fontsource (couvre les accents français, « œ », « € »). Pas de préchargement manuel. Versions npm figées dans `package-lock.json`. IBM Plex Mono (piste C) abandonnée.
15. **Remplacement des couleurs** : remplacement mécanique des classes `primary-*` / `secondary-*` vers `marine-*` / `accent-*` / `neutre-*` selon une table de correspondance fixée dans le plan, **puis** ajustement à la main des éléments clés (bandeaux, boutons, header, footer, cartes). Vérification visuelle de chaque page par capture d'écran (desktop 1280 px et mobile 390 px) et contrôle automatique des contrastes.
16. **Header** : non collant (comme aujourd'hui). Sur l'accueil (`page.component === 'Home'`), positionné en absolu au-dessus du bandeau marine, texte blanc ; ailleurs, fond `marine-950`, texte blanc — donc **jamais de texte blanc sur fond blanc**. Panneau du menu mobile : fond `marine-950`. Comportements d'accessibilité inchangés (Échap, `aria-expanded`, `aria-current`, lien d'évitement).
17. **Coupe diagonale** : `clip-path` à angle constant défini en `vw` (bas du bandeau de `100%` à gauche à `calc(100% - 5vw)` à droite, borné entre 24 px et 72 px), sans chevauchement de la section suivante. Bandeau d'accueil : `min-height` 70 vh à partir de `md`, hauteur au contenu sur mobile.
18. **Bandeaux intérieurs** : le `h1` existant de chaque page monte dans le bandeau, avec le paragraphe d'introduction existant s'il y en a un ; **aucun nouveau texte**. Services/Show : titre = nom du service, résumé = `summary`. Pages d'erreur : textes actuels.
19. **Favicon** : « M » italique blanc sur carré marine, petit parallélogramme orange dans l'angle supérieur droit. **Image OG** 1200×630 : fond marine, logo clair, accroche = titre actuel de l'accueil « L'isolation de vos réseaux aérauliques, partout en France », flèche orange en biais. Les PNG (favicon 32/180, OG) et l'`.ico` sont produits en rendant une page HTML avec les mêmes polices dans **Chromium headless (image Docker Playwright)**, puis versionnés dans `public/`.
20. **Tests** : aucun test n'inspecte de classe CSS ni le titre du header (vérifié). Les assertions SEO (`<title inertia>MBK ISOLATION…`, `og:site_name`) restent valides. Ajout d'un test feature vérifiant la présence de `og:image` (URL absolue vers `/images/og-default.png`), de `theme-color` et des liens favicon dans le HTML serveur.

## Laissé au builder

Valeurs intermédiaires exactes des palettes (tant que les ancres et les contrastes sont respectés), espacements, tailles de titres par breakpoint, outil de génération des PNG (favicon, OG) tant que les fichiers produits sont versionnés.
