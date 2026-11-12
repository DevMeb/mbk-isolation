# ChantierCard

Carte de réalisation pour un chantier terminé : photo de couverture, titre et service.

Reproduction statique (avec l'emplacement « Photo à venir ») de `resources/js/components/showcase/ChantierCard.vue`.

## Props (Vue)
`chantier` (obligatoire : `title`, `cover_image`, `service.title`).

## Règles
- Bordure `neutre-200` de 1 px, `radius-sm`, fond blanc, marge intérieure `space-4`.
- Photo de 192 px de haut, recadrée. Si elle manque ou ne se charge pas, afficher l'emplacement `marine-50` avec « Photo à venir » en `marine-700`.
- Titre `texte-fort` `marine-900` ; service en `petit` `neutre-600`.
- Uniquement des faits : lieu, type de bâtiment, service. Jamais le logo d'un client sans son accord.
