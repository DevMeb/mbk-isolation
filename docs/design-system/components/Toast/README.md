# Toast

Court message de confirmation sur marine avec un bord gauche orange, fermé par son bouton × ou au bout de 5 secondes.

Reproduction statique transcrite de `resources/js/components/ui/Toast.vue`.

## Props (Vue)
`message` (obligatoire), `duration` en ms (défaut 5000). Émet `dismiss`.

## Règles
- Fixé en bas à droite à partir de 640 px (`space-6` des bords, 28rem de large au plus) ; pleine largeur moins `space-4` sur téléphone.
- Fond `marine-900`, texte `white`, bord gauche `accent-500` de 4 px, `radius-sm`, `shadow-lg`.
- `role="status"` : dire ce qui s'est passé en une phrase complète (« Votre demande de devis a bien été envoyée. »). Les erreurs vont à côté du champ, pas dans un toast.
