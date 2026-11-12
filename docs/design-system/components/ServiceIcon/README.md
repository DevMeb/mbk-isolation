# ServiceIcon

Line pictograms for the services (Lucide paths, ISC licence), drawn in `currentColor` so a text colour class sets their ink.

Static rendition of `resources/js/components/brand/ServiceIcon.vue`; SVG files in the **Pictogrammes** asset group.

## Props (Vue)
`name`: `thermometer` (calorifuge), `speaker-wave` (acoustique), `fire` (incendie), `certification`, `zap`, `droplet`, `wrench` (maintenance). Unknown names fall back to a simplified gear (`engrenage`).

## Rules
- 24-unit grid, 1.75 stroke, round caps and joins. Size with width/height; never fill.
- `marine-900` on light grounds; `accent-500` on a `marine-900` tile (64px, `radius-sm`), as in `CertificationBadge`.
- Always decorative (`aria-hidden`): the service name is written next to it.
- The certification shield is a generic badge, never a certifying body's logo.
