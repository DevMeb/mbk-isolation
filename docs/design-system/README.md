MBK ISOLATION isole les gaines de ventilation (calorifuge, isolation acoustique, protection incendie) en Île-de-France, en direct ou en sous-traitance. L'identité est marine et blanche avec un peu d'orange : sérieuse, technique, lisible de loin comme la signalétique routière. Tout ce qui suit provient du code du site (`resources/css/app.css`, les composants Vue) et de la charte graphique (`docs/marque/charte.html`).

## Rédaction

- Écrire en français et vouvoyer le lecteur. Phrases courtes ; vocabulaire du métier expliqué simplement.
- Mettre en avant des faits vérifiables : surfaces posées, délais, types de réseaux (rectangulaires, circulaires), secteurs (industrie, entrepôts, écoles, hôpitaux).
- Ne jamais annoncer une certification, une qualification, une assurance ou une conformité (incendie, acoustique) que MBK ne détient pas, ni des chiffres de performance non mesurés. Les pages comme Certifications restent masquées tant qu'il n'y a rien de réel à montrer.
- Boutons et liens commencent par un verbe, majuscule en début de phrase seulement : « Demander un devis », « En savoir plus », « Envoyer la demande ».
- Les promesses restent concrètes : « Réponse sous 48 h », « Interventions dans toute l'Europe ».
- Pas d'emoji dans les textes de la marque. Seule exception : le ❤️ de la ligne de crédit du pied de page (« Fait avec ❤️ par … »), masqué aux lecteurs d'écran avec l'équivalent texte « amour ».
- Nom de l'entreprise en capitales : **MBK ISOLATION**.

## Couleurs

- Trois gammes issues de `app.css` : `marine-*` (la marque, `marine-900` = logo), `accent-*` (orange, `accent-500` = flèche du logo) et `neutre-*` (gris légèrement bleutés). Les couleurs d'état `red-*` / `green-*` n'apparaissent que dans les formulaires et les pastilles de l'espace de gestion.
- La règle : beaucoup de `marine-900` et de `white`, un peu d'orange. L'orange ne marque que l'essentiel : la flèche du logo, le bouton principal, un chiffre clé, la barre inclinée.
- Texte sur blanc : `marine-900` pour les titres et le texte courant, `neutre-600` pour le texte secondaire, `neutre-700` pour les libellés de formulaire.
- Texte sur les bandeaux marine (`marine-900`, `marine-950`) : `white` pour les titres, `marine-100` pour les introductions, `marine-200` dans le pied de page, `accent-500` pour le lien de navigation actif.
- Les boutons et liens sur blanc utilisent `accent-600` / `accent-700`, jamais `accent-500` : l'orange sur blanc donne 3,3:1, réservé aux grands titres et aux graphismes.
- Contrastes mesurés : blanc sur `marine-900` 16,9:1 · `accent-500` sur `marine-900` 5,1:1 · blanc sur `accent-600` 4,6:1 · `accent-500` sur blanc 3,3:1 (graphismes seulement).
- Pas de dégradé, sauf le voile photo du `HomeHero` (`marine-950`, de 95 % à 35 %).
- Le site a un seul thème clair. Il n'y a pas de mode sombre.

## Typographie

- Une seule famille, **Barlow** (licence SIL OFL), inspirée de la signalétique routière.
- Titres : Barlow Semi Condensed ExtraBold *italique* (`titre-accueil`, `titre-page`) et Bold *italique* (`titre-section`, `titre-carte`, `sous-titre`). Les titres sont toujours en italique.
- Textes : Barlow Regular (`texte`, `chapo`, `petit`), Medium (`navigation`, `libelle`) et SemiBold (`texte-fort`, boutons, `pastille`).
- Les tailles de titre se réduisent sur téléphone : `titre-accueil` 60 → 36 px, `titre-page` 48 → 30 px, `titre-section` 36 → 30 px, `titre-carte` 24 → 20 px.
- Police de remplacement quand Barlow n'est pas disponible (Word, signature de mail) : Arial, en gras pour les titres. Jamais de police manuscrite, fantaisie ou à empattements.

## Mise en page et espacements

- Chaque bande centre son contenu dans `container` (72rem) avec des gouttières `space-4`. Les sections respirent avec une marge verticale `space-16`.
- Les espacements suivent l'échelle de 4 px de Tailwind ; les pas utilisés sont listés dans Espacements.
- Les paragraphes d'introduction s'arrêtent à `measure-intro`, les titres à `measure-title`.
- Les bandeaux marine (`PageBanner`, `HomeHero`) se terminent par une coupe en diagonale (`diagonal-cut`, utilitaire `coupe-diagonale`) ; leur marge basse doit dépasser la coupe.

## La barre inclinée

- L'élément graphique de la marque, issu de la flèche du logo : une barre `accent-500` pleine, inclinée de `bar-skew` (-35°, la pente de l'italique du logo).
- Usages : au-dessus d'un titre de bandeau (`bar-height` × `bar-width`), dans l'angle bas gauche des photos de service (56 × 6 px), en petit repère dans le pied de page (20 × 4 px), dans un angle de page à l'impression.
- Une à deux par page au plus, en orange plein ou à 50 %, jamais en dégradé.

## Formes, bordures, ombres

- `radius-sm` (4 px) presque partout : boutons, champs, cartes, pastilles, toasts. `radius-md` et `radius-lg` existent mais restent rares.
- Les cartes se détachent par une bordure `neutre-200` de 1 px, ou par leur seule photo (`ServiceCard`). Pas de carte à bordure gauche colorée.
- Ombres : `shadow-sm` sur les champs, `shadow-lg` sur le toast. Rien d'autre ne flotte.

## États et animations

- Focus : anneau plein de 2 px avec un décalage de 2 px, `accent-600` sur blanc, `accent-500` avec un décalage `marine-950` sur les bandeaux marine.
- Le survol fonce d'un cran (`accent-600` → `accent-700` ; `marine-100` → `white`). Les transitions de couleur durent `duration-fast` (150 ms) ou `duration-base` ; les photos des cartes zooment à 1,03 en `duration-image`.
- Les contrôles désactivés passent à 50 % d'opacité.
- Les cibles tactiles du pied de page et du menu mobile atteignent environ 44 px.

## Photographies

- D'abord les vrais chantiers MBK : gaines calorifugées, finitions aluminium, locaux techniques, équipe en tenue de travail ; lumière naturelle, cadrage net, chantier rangé.
- En attendant, des photos libres de droits de réseaux de ventilation et de locaux techniques, avec la source citée.
- Jamais de photos floues ou sombres, de logos de clients ou de marques sans accord, de personnes identifiables sans leur accord, ni de filtres excessifs.
- Une photo manquante affiche l'emplacement `marine-50` « Photo à venir » en `marine-700`.

## Logo

- Utiliser les fichiers du groupe **Logos**, jamais un logo redessiné. Version couleur sur fond clair, négatif sur marine, blanc une couleur sur photo.
- Zone de protection = hauteur de « ISOLATION ». Largeur minimale de 150 px à l'écran ; en dessous, le sigle « MBK » (60 px), et l'icône pour les formats carrés (16 px).
- Ne jamais déformer, recolorer, pivoter, ajouter d'effet ni poser sur de l'orange.

## Pictogrammes

- **Pictogrammes** : icônes au trait issues de Lucide (licence ISC), grille de 24 unités, trait de 1,75, extrémités arrondies. Dessinées en `currentColor` dans le code (`ServiceIcon`) ; les fichiers SVG ici sont en `marine-900`.
- Les icônes sont décoratives et toujours accompagnées d'un libellé écrit.
- Pas d'emoji en guise d'icône.

## Composants

Les composants sont des composants monofichiers Vue 3 stylés avec Tailwind 4. Les fiches présentées ici en sont des reproductions statiques, écrites dans `components/bundle.css` (classes `mbk-*`) à partir des classes de ces composants. Il n'y a pas de bundle JavaScript.
