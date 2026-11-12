# ServiceIcon

Pictogrammes au trait des services (tracés Lucide, licence ISC), dessinés en `currentColor` : une classe de couleur de texte règle leur couleur.

Reproduction statique de `resources/js/components/brand/ServiceIcon.vue` ; fichiers SVG dans le groupe de ressources **Pictogrammes**.

## Props (Vue)
`name` : `thermometer` (calorifuge), `speaker-wave` (acoustique), `fire` (incendie), `certification`, `zap`, `droplet`, `wrench` (maintenance). Un nom inconnu affiche un engrenage simplifié (`engrenage`).

## Règles
- Grille de 24 unités, trait de 1,75, extrémités et jonctions arrondies. Dimensionner par largeur/hauteur ; jamais de remplissage.
- `marine-900` sur fond clair ; `accent-500` sur une tuile `marine-900` (64 px, `radius-sm`), comme dans `CertificationBadge`.
- Toujours décoratif (`aria-hidden`) : le nom du service est écrit à côté.
- L'écusson de certification est un badge générique, jamais le logo d'un organisme.
