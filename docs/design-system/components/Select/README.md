# Select

A labelled native drop-down with the same frame as `Input`, starting on a disabled « Sélectionner… » option.

Static rendition transcribed from `resources/js/components/ui/Select.vue`.

## Props (Vue)
`modelValue`, `label` (required), `options` (required, `[{ value, label }]`), `error`, `required`.

## Rules
- Same label, border, focus and error treatment as `Input`.
- Keep the native `<select>`; do not replace it with a custom list.
