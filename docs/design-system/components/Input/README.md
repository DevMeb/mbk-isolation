# Input

Champ de texte sur une ligne avec libellé, aide et message d'erreur facultatifs, tous deux reliés au champ pour les lecteurs d'écran.

Reproduction statique transcrite de `resources/js/components/ui/Input.vue`.

## Props (Vue)
`modelValue` (v-model), `label` (obligatoire), `type` (défaut `text`), `error`, `hint`, `required`. Les autres attributs sont transmis à l'`<input>`.

## Règles
- Le libellé est au-dessus du champ en `libelle` (14 px Medium), `neutre-700`. Un champ obligatoire ajoute un astérisque `red-600` masqué aux lecteurs d'écran ; garder l'attribut `required` pour les aides techniques.
- Le champ : bordure `neutre-500` de 1 px, `radius-sm`, `shadow-sm`, marges `space-2` × `space-3`, texte `texte` en `marine-900`.
- Au focus, le contour est remplacé par un anneau `accent-600` de 2 px.
- En erreur : bordure `red-400`, message en dessous en `red-700` SemiBold. Le message dit quoi saisir, pas seulement que c'est faux.
- Les aides vont en dessous en `petit`, `neutre-600`.
