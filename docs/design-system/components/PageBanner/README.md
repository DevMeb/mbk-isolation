# PageBanner

The marine band that opens every inner page: slanted orange bar, display title, optional intro, diagonal cut at the bottom.

Static rendition transcribed from `resources/js/components/brand/PageBanner.vue`.

## Props (Vue)
`title` (required, rendered as the page's h1), `intro`. The default slot takes actions placed under the intro.

## Rules
- Ground `marine-900`, title `titre-page` in white (30px on phones, 48px from 640px), intro `chapo` in `marine-100`, max `measure-intro`.
- The slanted bar (`accent-500`, `bar-height` × `bar-width`, `skewX(bar-skew)`) sits directly above the title. One or two slanted bars per page at most, solid or 50 % orange, never a gradient.
- The bottom is cut on a diagonal (`diagonal-cut`, the `coupe-diagonale` utility). Bottom padding (`space-20`) must stay larger than the cut.
- Content sits in the `container` with `space-4` gutters, like every band.
