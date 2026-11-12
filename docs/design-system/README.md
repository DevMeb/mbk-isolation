MBK ISOLATION insulates ventilation ductwork (calorifuge, acoustic insulation, fire protection) in Île-de-France, directly or as a subcontractor. The identity is marine and white with a little orange: serious, technical, legible from a distance like road signage. Everything below is taken from the website code (`resources/css/app.css`, the Vue components) and the brand charter (`docs/marque/charte.html`).

## Content fundamentals

- Write in French, addressing the reader as **vous**. Short sentences; trade vocabulary explained simply.
- Lead with verifiable facts: surfaces installed, lead times, network types (rectangulaires, circulaires), sectors (industrie, entrepôts, écoles, hôpitaux).
- Never claim a certification, qualification, insurance or compliance (fire, acoustic) MBK does not hold, and no unmeasured performance figures. Pages such as Certifications stay hidden until there is real content.
- Buttons and links start with a verb, sentence case: « Demander un devis », « En savoir plus », « Envoyer la demande ».
- Promises stay concrete: « Réponse sous 48 h », « Interventions dans toute l'Europe ».
- No emoji in brand copy. The single exception is the ❤️ in the footer credit line (« Fait avec ❤️ par … »), hidden from screen readers with an « amour » text alternative.
- Company name in capitals: **MBK ISOLATION**.

## Colour

- Three scales from `app.css`: `marine-*` (brand, `marine-900` = logo), `accent-*` (orange, `accent-500` = logo arrow) and `neutre-*` (slightly blue greys). Status colours `red-*` / `green-*` appear only in forms and admin badges.
- The rule: lots of `marine-900` and `white`, a little orange. Orange marks only the essential: the logo arrow, the main button, a key figure, the slanted bar.
- Text on white: `marine-900` for headings and body, `neutre-600` for secondary copy, `neutre-700` for form labels.
- Text on marine bands (`marine-900`, `marine-950`): `white` for titles, `marine-100` for intros, `marine-200` in the footer, `accent-500` for the active nav link.
- Buttons and links on white use `accent-600` / `accent-700`, never `accent-500`: orange on white is 3.3:1 and allowed only for large headings and graphics.
- Measured contrasts: white on `marine-900` 16.9:1 · `accent-500` on `marine-900` 5.1:1 · white on `accent-600` 4.6:1 · `accent-500` on white 3.3:1 (graphics only).
- No gradients except the photo veil of `HomeHero` (`marine-950`, 95 % → 35 %).
- The site has one light theme. There is no dark mode.

## Type

- One family, **Barlow** (SIL OFL), inspired by road signage.
- Titles: Barlow Semi Condensed ExtraBold *italic* (`titre-accueil`, `titre-page`) and Bold *italic* (`titre-section`, `titre-carte`, `sous-titre`). Titles are always italic.
- Text: Barlow Regular (`texte`, `chapo`, `petit`), Medium (`navigation`, `libelle`) and SemiBold (`texte-fort`, buttons, `pastille`).
- Display sizes step down on phones: `titre-accueil` 60 → 36px, `titre-page` 48 → 30px, `titre-section` 36 → 30px, `titre-carte` 24 → 20px.
- Fallback when Barlow is unavailable (Word, e-mail signatures): Arial, bold for titles. Never a script, decorative or serif face.

## Layout and spacing

- Every band centres its content in `container` (72rem) with `space-4` gutters. Sections breathe with `space-16` vertical padding.
- Spacing follows Tailwind's 4px scale; the steps in use are listed under Spacing.
- Intro paragraphs stop at `measure-intro`, titles at `measure-title`.
- Marine bands (`PageBanner`, `HomeHero`) end in a diagonal cut (`diagonal-cut`, utility `coupe-diagonale`); their bottom padding must exceed the cut.

## The slanted bar

- The brand's graphic element, taken from the logo arrow: a solid `accent-500` bar skewed by `bar-skew` (-35°, the slope of the logo italics).
- Uses: above a banner title (`bar-height` × `bar-width`), on the bottom-left corner of service photos (56 × 6px), as a small tick in the footer (20 × 4px), at a page corner in print.
- One or two per page at most, solid or 50 % orange, never a gradient.

## Shape, borders, shadows

- `radius-sm` (4px) on almost everything: buttons, fields, cards, badges, toasts. `radius-md` and `radius-lg` exist but are rare.
- Cards are set off by a 1px `neutre-200` border, or by their photo alone (`ServiceCard`). No coloured left-border cards.
- Shadows: `shadow-sm` on form controls, `shadow-lg` on the toast. Nothing else floats.

## States and motion

- Focus: a 2px solid ring with a 2px offset: `accent-600` on white, `accent-500` with a `marine-950` offset on marine bands.
- Hover darkens one step (`accent-600` → `accent-700`; `marine-100` → `white`). Colour transitions use `duration-fast` (150ms) or `duration-base`; card photos zoom to 1.03 over `duration-image`.
- Disabled controls drop to 50 % opacity.
- Touch targets in the footer and mobile menu reach about 44px.

## Imagery

- Real MBK job sites first: insulated ducts, aluminium finishes, plant rooms, the team in work clothes; natural light, sharp framing, a tidy site.
- Until then, credited royalty-free photos of ventilation networks and plant rooms.
- Never blurry or dark photos, client or brand logos without agreement, identifiable people without consent, or heavy filters.
- Missing photos show the `marine-50` placeholder « Photo à venir » in `marine-700`.

## Logo

- Use the files in **Logos**, never a redrawing. Colour version on light grounds, negative on marine, white one-colour on photos.
- Clear zone = height of « ISOLATION ». Minimum 150px wide on screen; under that the « MBK » sigle (60px), and the icon for square formats (16px).
- Never stretch, recolour, rotate, add effects, or set it on orange.

## Iconography

- **Pictogrammes**: line icons from Lucide (ISC), 24-unit grid, 1.75 stroke, round caps. Drawn in `currentColor` in the code (`ServiceIcon`); the SVG files here are inked `marine-900`.
- Icons are decorative and always sit next to a written label.
- No emoji as icons.

## Components

The components are Vue 3 single-file components styled with Tailwind 4. The cards here are static renditions written in `components/bundle.css` (classes `mbk-*`) from those components' classes. There is no JavaScript bundle.
