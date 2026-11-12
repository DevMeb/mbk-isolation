# StatutBadge

Petite pastille de statut pour les devis et les factures de l'espace de gestion.

Reproduction statique transcrite de `resources/js/components/admin/StatutBadge.vue`.

## Props (Vue)
`statut` (clé) et `libelle` (texte affiché).

| statut | fond / texte |
|---|---|
| `brouillon`, `a_envoyer` | `neutre-100` / `neutre-700` |
| `envoye`, `envoyee` | `marine-50` / `marine-800` |
| `accepte`, `payee` | `green-50` / `green-800` |
| `refuse`, `en_retard` | `red-50` / `red-800` |
| `expire`, `annulee` | `neutre-100` / `neutre-600` |

## Règles
- Toujours écrire le mot ; la couleur seule ne porte jamais le statut.
- Texte `pastille` (12 px SemiBold), `radius-sm`, marges `space-1` × `space-2`.
