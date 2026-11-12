# Header

L'en-tête du site sur marine : logo négatif, navigation principale et action « Demander un devis » ; bouton de menu sur téléphone.

Reproduction statique de `resources/js/components/layout/Header.vue`.

## Props (Vue)
`overlay` : pose l'en-tête en transparent sur le `HomeHero`. Sinon son fond est `marine-950`.

## Règles
- Toujours sur marine, donc texte clair : liens `navigation` en `marine-100`, `white` au survol ; la page courante en `accent-500`, soulignée de 2 px à 8 px, avec `aria-current="page"`.
- Le lien de devis est un bouton `primary` ; en mode overlay, où le hero porte déjà le bouton orange, il devient le contour clair.
- « Réalisations » et « Certifications » n'apparaissent que s'il y a du contenu réel à montrer.
- Sous 768 px : un bouton de menu (`aria-expanded`, fermeture par Échap) ouvre un menu empilé avec un bouton principal pleine largeur.
