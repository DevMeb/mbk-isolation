# Input

A labelled single-line text field with an optional hint and error message, both linked to the field for screen readers.

Static rendition transcribed from `resources/js/components/ui/Input.vue`.

## Props (Vue)
`modelValue` (v-model), `label` (required), `type` (default `text`), `error`, `hint`, `required`. Other attributes pass to the `<input>`.

## Rules
- The label sits above the field in `libelle` (14px Medium), `neutre-700`. A required field adds a `red-600` asterisk hidden from screen readers; keep the `required` attribute for assistive tech.
- The field: 1px `neutre-500` border, `radius-sm`, `shadow-sm`, `space-2` × `space-3` padding, `texte` in `marine-900`.
- Focus replaces the outline with a 2px `accent-600` ring.
- Error state: border `red-400`, message below in `red-700` SemiBold. The message says what to type, not just that it is wrong.
- Hints go below in `petit`, `neutre-600`.
