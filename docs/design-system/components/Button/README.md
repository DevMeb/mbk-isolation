# Button

The site's action button: `primary` (orange) carries the page's main action, `secondary` (marine outline), `ghost` and `danger` cover the rest.

Static rendition transcribed from `resources/js/components/ui/Button.vue`.

## Props (Vue)
| prop | values | default |
|---|---|---|
| `variant` | `primary` · `secondary` · `ghost` · `danger` | `primary` |
| `size` | `sm` · `md` · `lg` | `md` |
| `type` | `button` · `submit` · `reset` | `button` |
| `disabled` | boolean | `false` |
| `loading` | boolean: shows a spinner, disables the button and sets `aria-busy` | `false` |

The consumer supplies the label as the default slot.

## Rules
- `primary` is `accent-600` with white text (4.6:1) and `accent-700` on hover. Never use `accent-500` as a button fill behind white text (3.3:1).
- One `primary` per view, for « Demander un devis » or the form's submit. Everything else is `secondary` or `ghost`.
- Corners are always `radius-sm`; labels are `texte-fort` (Barlow SemiBold), verb first, sentence case: « Demander un devis », « Envoyer la demande ».
- Focus shows a 2px `accent-600` ring with a 2px white offset. On marine bands, use `accent-500` with a `marine-950` offset.
- On a marine hero where an orange button already exists, the header uses the light outline (`mbk-btn--outline-light`, white at 70 %) rather than a second orange button.
- The admin `BoutonLien` (`resources/js/components/admin/BoutonLien.vue`) is the same look rendered as a link: `principal` = primary, any other value = secondary, with 10px vertical padding.
