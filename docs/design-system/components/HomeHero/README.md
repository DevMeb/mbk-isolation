# HomeHero

Le grand bandeau marine de l'accueil : photo de gaines de ventilation sous un voile marine, barre inclinée, `titre-accueil`, introduction et bouton de devis.

Reproduction statique (sans la photo) de `resources/js/components/brand/HomeHero.vue`.

## Règles
- Le header s'y pose en transparent : le haut de la photo reçoit un fondu `marine-950` à 80 %.
- Voile : `marine-950` à 85 % sur téléphone ; sur ordinateur, un dégradé de gauche à droite de 95 % à 35 % pour laisser voir les gaines à droite. Le texte repose toujours sur au moins 80 % de voile.
- Titre `titre-accueil` (36 px sur téléphone, 60 px à partir de 640 px), largeur maximale `measure-title`. Barre de 96 × 8 px, 128 × 10 px à partir de 640 px.
- Un grand bouton `primary` (« Demander un devis », marges 14 × 28 px) à côté de la promesse « Réponse sous 48 h » en blanc SemiBold.
- Bas coupé avec `diagonal-cut`, comme le `PageBanner`.
- Photos : vrais chantiers MBK ou photos libres de droits de gaines et de locaux techniques, avec la source citée. Pas d'image floue, sombre ou trop retouchée, pas de logo de client visible.
