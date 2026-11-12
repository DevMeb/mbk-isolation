# CertificationBadge

Carte d'une certification : le logo de l'organisme (ou une tuile écusson générique), son nom et l'organisme qui la délivre.

Reproduction statique (avec l'écusson de remplacement) de `resources/js/components/showcase/CertificationBadge.vue`.

## Props (Vue)
`certification` (obligatoire : `name`, `issuing_body`, `logo`).

## Règles
- Bordure `neutre-200` de 1 px, `radius-sm`, marge intérieure `space-6`, contenu centré.
- Logo de 64 px de haut. Sans logo, une tuile `marine-900` de 64 px avec le pictogramme `certification` en `accent-500`.
- Ne lister que les certifications que MBK détient réellement. La page Certifications et son lien restent masqués tant qu'il n'y en a aucune.
