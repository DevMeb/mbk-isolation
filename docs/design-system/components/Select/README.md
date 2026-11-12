# Select

Liste déroulante native avec libellé, même cadre que `Input`, qui commence sur une option désactivée « Sélectionner… ».

Reproduction statique transcrite de `resources/js/components/ui/Select.vue`.

## Props (Vue)
`modelValue`, `label` (obligatoire), `options` (obligatoire, `[{ value, label }]`), `error`, `required`.

## Règles
- Même libellé, bordure, focus et erreur que `Input`.
- Garder le `<select>` natif ; ne pas le remplacer par une liste personnalisée.
