# CertificationBadge

A card for one certification: the body's logo (or a generic shield tile), its name and the issuing body.

Static rendition (showing the fallback shield) of `resources/js/components/showcase/CertificationBadge.vue`.

## Props (Vue)
`certification` (required: `name`, `issuing_body`, `logo`).

## Rules
- 1px `neutre-200` border, `radius-sm`, `space-6` padding, centred content.
- Logo at 64px high. Without one, a 64px `marine-900` tile with the `certification` pictogram in `accent-500`.
- Only list certifications MBK actually holds. The Certifications page and nav link stay hidden until there is one.
