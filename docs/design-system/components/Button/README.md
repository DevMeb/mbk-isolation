# Button

Le bouton d'action du site : `primary` (orange) porte l'action principale de la page, `secondary` (contour marine), `ghost` et `danger` couvrent le reste.

Reproduction statique transcrite de `resources/js/components/ui/Button.vue`.

## Props (Vue)
| prop | valeurs | défaut |
|---|---|---|
| `variant` | `primary` · `secondary` · `ghost` · `danger` | `primary` |
| `size` | `sm` · `md` · `lg` | `md` |
| `type` | `button` · `submit` · `reset` | `button` |
| `disabled` | booléen | `false` |
| `loading` | booléen : affiche un indicateur de chargement, désactive le bouton et pose `aria-busy` | `false` |

Le libellé se passe dans le slot par défaut.

## Règles
- `primary` = `accent-600` avec texte blanc (4,6:1), `accent-700` au survol. Ne jamais utiliser `accent-500` en fond de bouton derrière du texte blanc (3,3:1).
- Un seul `primary` par vue, pour « Demander un devis » ou l'envoi du formulaire. Tout le reste est `secondary` ou `ghost`.
- Angles toujours en `radius-sm` ; libellés en `texte-fort` (Barlow SemiBold), verbe en premier, majuscule initiale seulement : « Demander un devis », « Envoyer la demande ».
- Le focus affiche un anneau `accent-600` de 2 px avec un décalage blanc de 2 px. Sur les bandeaux marine : `accent-500` avec un décalage `marine-950`.
- Sur un hero marine qui a déjà un bouton orange, le header utilise le contour clair (`mbk-btn--outline-light`, blanc à 70 %) plutôt qu'un deuxième bouton orange.
- Le `BoutonLien` de l'espace de gestion (`resources/js/components/admin/BoutonLien.vue`) a le même aspect sous forme de lien : `principal` = primary, toute autre valeur = secondary, avec 10 px de marge verticale.
