# ServiceCard

Carte entièrement cliquable vers la page d'un service : photo marquée de la barre orange d'angle, titre, résumé, bénéfice facultatif et un lien explicite « En savoir plus ».

Reproduction statique (photo remplacée par son emplacement `marine-50`) de `resources/js/components/showcase/ServiceCard.vue`.

## Props (Vue)
`service` (obligatoire : `slug`, `title`, `summary`, `image`), `gain` (phrase de bénéfice facultative).

## Règles
- Ni bordure ni ombre : la photo porte la carte. Une barre `accent-500` de 56 × 6 px se pose dans son angle bas gauche.
- Titre `titre-carte` en `marine-900` ; résumé `texte` en `neutre-600` ; bénéfice en `petit` avec « Vous y gagnez : » en SemiBold.
- Le lien est en `accent-700`, souligné 4 px en dessous, `accent-800` au survol. La photo zoome à 1,03 en `duration-image` au survol.
- Sur téléphone : vignette de 112 px de large à gauche, texte à droite, titre en 20 px, sans la ligne de bénéfice.
