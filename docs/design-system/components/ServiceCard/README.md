# ServiceCard

A whole-card link to a service page: photo marked with the orange corner bar, display title, summary, optional benefit and an explicit « En savoir plus ».

Static rendition (photo replaced by its `marine-50` placeholder) of `resources/js/components/showcase/ServiceCard.vue`.

## Props (Vue)
`service` (required: `slug`, `title`, `summary`, `image`), `gain` (optional benefit sentence).

## Rules
- No border or shadow: the photo carries the card. A 56 × 6px `accent-500` bar sits on its bottom-left corner.
- Title `titre-carte` in `marine-900`; summary `texte` in `neutre-600`; benefit in `petit` with « Vous y gagnez : » in SemiBold.
- The link text is `accent-700`, underlined 4px below, `accent-800` on hover. The photo zooms to 1.03 over `duration-image` on hover.
- On phones: thumbnail 112px wide on the left, text on the right, title 20px, no benefit line.
