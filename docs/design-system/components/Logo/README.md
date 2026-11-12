# Logo

Le logo MBK ISOLATION en `<img>` : `dark` est la version couleur pour fond clair, `light` la version négative pour fond marine.

Reproduction statique de `resources/js/components/brand/Logo.vue` ; fichiers dans le groupe de ressources **Logos**.

## Props (Vue)
| prop | valeurs | défaut |
|---|---|---|
| `variant` | `dark` (mbk-isolation-logo.svg) · `light` (mbk-isolation-logo-negatif.svg) | `dark` |
| `size` | `sm` 32 px · `md` 40 px · `lg` 64 px de haut, largeur selon le dessin 545 × 145 | `md` |

## Règles
- Toujours reproduire à partir des fichiers ; ne jamais le redessiner ni le recomposer avec une police.
- Version couleur uniquement sur fond blanc ou très clair ; sur `marine-900`/`marine-950`, le négatif. Sur photo ou fond coloré, le fichier blanc une couleur.
- Garder tout autour une zone de protection égale à la hauteur de « ISOLATION » (environ un quart de la hauteur du logo).
- Largeur minimale 150 px à l'écran (35 mm imprimé). En dessous, le sigle « MBK » (60 px minimum) ; pour les icônes carrées plus petites, l'icône K et flèche (16 px minimum).
- Ne jamais déformer, recolorer, pivoter, ajouter ombre ou contour, ni poser sur de l'orange.
