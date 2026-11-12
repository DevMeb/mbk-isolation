# PageBanner

Le bandeau marine qui ouvre chaque page intérieure : barre orange inclinée, titre, introduction facultative, coupe diagonale en bas.

Reproduction statique transcrite de `resources/js/components/brand/PageBanner.vue`.

## Props (Vue)
`title` (obligatoire, rendu comme h1 de la page), `intro`. Le slot par défaut accueille des actions sous l'introduction.

## Règles
- Fond `marine-900`, titre `titre-page` en blanc (30 px sur téléphone, 48 px à partir de 640 px), introduction `chapo` en `marine-100`, largeur maximale `measure-intro`.
- La barre inclinée (`accent-500`, `bar-height` × `bar-width`, `skewX(bar-skew)`) se place juste au-dessus du titre. Une à deux barres inclinées par page au plus, en orange plein ou à 50 %, jamais en dégradé.
- Le bas est coupé en diagonale (`diagonal-cut`, utilitaire `coupe-diagonale`). La marge basse (`space-20`) doit rester plus grande que la coupe.
- Le contenu se place dans `container` avec des gouttières `space-4`, comme toutes les bandes.
