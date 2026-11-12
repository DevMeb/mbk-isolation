# ChantierCard

A portfolio card for a completed job site: cover photo, title and service.

Static rendition (showing the « Photo à venir » fallback) of `resources/js/components/showcase/ChantierCard.vue`.

## Props (Vue)
`chantier` (required: `title`, `cover_image`, `service.title`).

## Rules
- 1px `neutre-200` border, `radius-sm`, white ground, `space-4` body padding.
- Photo 192px high, cover-cropped. If missing or broken, show the `marine-50` placeholder with « Photo à venir » in `marine-700`.
- Title `texte-fort` `marine-900`; service in `petit` `neutre-600`.
- State facts only: place, type of building, service. Never show a client's logo without agreement.
