# Header

The site header on marine: negative logo, main navigation and the « Demander un devis » action; a menu button on phones.

Static rendition of `resources/js/components/layout/Header.vue`.

## Props (Vue)
`overlay`: lay the header transparently over the `HomeHero`. Otherwise its ground is `marine-950`.

## Rules
- Always on marine, so text is light: links `navigation` in `marine-100`, `white` on hover; the current page in `accent-500`, 2px underline 8px below, with `aria-current="page"`.
- The quote link is a `primary` button; in overlay mode, where the hero already has the orange button, it becomes the light outline.
- « Réalisations » and « Certifications » appear only when there is real content to show.
- Below 768px: a menu button (`aria-expanded`, closes on Escape) opens a stacked menu with a full-width primary button.
