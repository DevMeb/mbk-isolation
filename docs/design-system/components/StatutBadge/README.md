# StatutBadge

A small status label for quotes (devis) and invoices (factures) in the admin area.

Static rendition transcribed from `resources/js/components/admin/StatutBadge.vue`.

## Props (Vue)
`statut` (key) and `libelle` (the text shown).

| statut | ground / text |
|---|---|
| `brouillon`, `a_envoyer` | `neutre-100` / `neutre-700` |
| `envoye`, `envoyee` | `marine-50` / `marine-800` |
| `accepte`, `payee` | `green-50` / `green-800` |
| `refuse`, `en_retard` | `red-50` / `red-800` |
| `expire`, `annulee` | `neutre-100` / `neutre-600` |

## Rules
- Always print the word; colour alone never carries the status.
- `pastille` type (12px SemiBold), `radius-sm`, `space-1` × `space-2` padding.
