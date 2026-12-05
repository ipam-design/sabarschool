# Edukids Project Design System

## Scope and source of truth

This document records the reusable visual conventions in the **existing** static homepage. It is a reference for future pages; it does not define a redesign or a new component library.

Primary implementation sources:

- `src/index.html` — current semantic structure, content, classes, anchors, and `data-spec-id` traceability attributes.
- `src/css/theme.css` — the implemented color custom properties.
- `src/css/app.css` — all current layout and component rules.
- `src/app.js` — the only current interactive behavior.
- `src/assets/` — the existing raster image set.
- `src/playwright/rendered-fullpage.png` and `rendered-viewport.png` — rendered baseline.
- `DESIGN.md`, Phase 2 analysis files, and `output/layout-spec.json` — evidence and analysis, not source CSS contracts.

The current baseline is a static, single-page Edukids marketing site. It is implemented with plain HTML, CSS, and vanilla JavaScript: no framework, bundler, web-font dependency, or backend is present.

## Visual foundation

### Surfaces and colors

These are the actual custom properties in `src/css/theme.css`; reuse the variables rather than duplicating hex values:

| Variable | Value | Existing use |
|---|---|---|
| `--color-primary` | `#6C3DD6` | Action pills and emphasized program tile |
| `--color-surface` | `#F4F1FC` | Main pale-lavender page surface |
| `--color-surface-light` | `#F9F7FE` | Lighter spotlight/promotions surface |
| `--color-framing` | `#FEFDFF` | Light text, image frames, badges, form interior |
| `--color-surround` | `#231C31` | Dark body surround outside the page frame |
| `--color-panel` | `#1A0742` | Deep-purple program/quiz/footer panels |
| `--color-panel-mid` | `#28164C` | Dark panel gradient variation |
| `--color-panel-light` | `#352657` | Footer gradient variation |
| `--color-yellow` | `#FDD15B` | E-book signup surface and warm emphasis |
| `--color-coral` | `#FE7C53` | Arrow disks, check markers, accents |
| `--color-ink` | `#090513` | Headline and body text |
| `--color-muted-candidate` | `#6C637E` | Muted profile metadata |
| `--color-cyan` | `#24B9F9` | Small icon and image-backdrop accent |

The palette values originated as measured palette representatives and their semantic roles are partly inferred. They are implemented in the current page, but should not be treated as proof of the original design source.

### Typography

- Display headings use `Georgia, 'Times New Roman', serif`.
- Body, navigation, metadata, controls, and labels use `Arial, sans-serif`.
- The global body size is `9px`; the page uses explicit pixel sizes for each role rather than a declared type scale.
- Headings are reset globally (`h1`, `h2`, `h3` have no default margin); `h1`/`h2` use the serif stack.
- The visual hierarchy is serif display headings, compact sans-serif supporting copy, bold-looking statistic values, and small sans-serif metadata/footer links.
- No external fonts are loaded. Exact source font identity, canonical weights, and a general-purpose type scale are unknown.

### Page frame and content edge

- `body` has no margin, uses `--color-surround`, and centers the page visually against the dark surround.
- `.page-frame` is `680px` wide, centered, has a `38px` top and `34px` bottom margin, uses `--color-surface`, and clips overflow.
- Most inner content uses a `63px` horizontal inset (`site-header`, program panel, quiz panel, resource gallery, spotlight, promotions, signup copy, footer).
- The captured Playwright baseline is a `752px × 2474px` viewport; the rendered main content reports `680px` wide and about `2397px` high.
- The only responsive rule is `@media (max-width: 700px)`, which changes page-frame side margins to `16px`. The fixed `680px` layout and absolute positioning otherwise remain; this is not a complete mobile layout.

## Reusable building blocks

### Header and navigation

The reusable header is `.site-header` inside the hero:

- Flex row with brand, primary navigation, and YouTube link.
- Height `48px`, horizontal margin `0 63px`, and a subtle bottom border.
- `.brand` is a bold sans-serif wordmark; the period is coral (`.brand span`).
- Header navigation is a compact flex row (`gap: 20px`, `8px` type).
- The YouTube link has a small circular `.youtube span` badge.
- Existing links are mostly in-page anchors; only the YouTube link is external.

For future pages, preserve the brand treatment and compact navigation styling. The current navigation does not implement an active-page state, dropdown behavior, menu toggle, or mobile navigation.

### Action buttons and controls

- `.pill` is the shared primary action: purple background, near-white text, rounded pill shape, compact type, and a coral circular arrow disk in `.pill span`. It has a soft purple shadow.
- Current uses are “Get Started” and “See All”; use it for similarly prominent links rather than ordinary inline links.
- `.gallery-controls button` is a coral circular previous/next control with a near-white border and shadow.
- The signup submit button is a related but separate compact purple circular/rounded control inside the light form field.
- Focus-visible behavior is globally implemented for links, buttons, and inputs: a `2px` primary outline with `3px` offset.

### Panel and tile patterns

- `.program-panel` is a dark rounded horizontal panel with a dark-purple linear gradient, light text, an intro block, and three program tiles.
- `.program-tile` is an icon-led vertical entry. `.program-tile.emphasized` is the only visibly emphasized tile: purple background, rounded corners, and stronger shadow.
- `.quiz-panel` is a split rounded promotion: image on the left and dark gradient copy on the right. `.badge` circles overlap its edges; `.chat`, `.heart`, and `.trophy` provide individual placement/colors.
- `.promo-card` is a pale rounded card with a serif heading, purple link, and a full-width badge image anchored at the bottom. `.card-pair` places two cards in a row.

These patterns are reusable visual families, but their current dimensions and absolute placements are tuned to the homepage.

### Image cards and content groups

- `.book-gallery` is a four-item horizontal row. Each `figure` has a near-white frame, padding, small radius, and shadow; `.featured` receives stronger elevation.
- `.profile` is a compact horizontal image-and-metadata item. `.profiles` lays out three items across the spotlight section.
- Benefit rows use a plain `ul`; `.classroom-copy li::before` renders a coral circular check marker.
- The signup is a two-part yellow surface: `.signup-copy` contains heading, supporting text, and form; `.signup-photo` is positioned at the right and may extend beyond the section's nominal height.

### Footer

`footer` is the reusable dark closing surface:

- Deep-purple linear gradient, light foreground, `63px` side padding.
- `.footer-grid` places the brand/contact block alongside four navigation groups.
- Navigation groups use small vertically stacked links with compact gaps.
- `.footer-bottom` is absolutely positioned along the bottom, separated by a subtle top border.
- Contact links are in a semantic `address`; footer navigation uses labeled `nav` elements.

For future pages, the footer can be retained as-is while changing link destinations. It currently has no generated navigation, CMS data, or social functionality; social marks are text glyphs.

## Existing utility and class inventory

There is no utility framework. The principal reusable classes are:

- Layout/frame: `.page-frame`, `.site-header`, `.footer-grid`, `.footer-bottom`
- Brand/navigation: `.brand`, `.youtube`
- Actions: `.pill`, `.gallery-controls`, `.gallery-controls button`
- Dark/pale panels: `.program-panel`, `.program-tile`, `.emphasized`, `.quiz-panel`, `.quiz-copy`, `.promo-card`
- Hero/content groups: `.hero-heading`, `.hero-portraits`, `.statistics`, `.stat`, `.stat-icon`
- Media groups: `.book-gallery`, `.featured`, `.profiles`, `.profile`, `.signup-photo`
- Decorative/markers: `.planet`, `.badge`, `.chat`, `.heart`, `.trophy`, `.rule`, `.sr-only`

The CSS is component-like by naming convention, but there are no CSS custom properties for spacing, typography, radii, shadows, or breakpoints beyond the single media query.

## Asset inventory

All current assets are PNGs and are referenced by the homepage. Their current dimensions are useful when reusing the same visual material:

| Asset | Dimensions | Current role |
|---|---:|---|
| `hero-girl.png` | 189 × 214 | Hero child portrait |
| `hero-boy.png` | 155 × 216 | Hero child portrait |
| `planet.png` | 41 × 43 | Hero decorative planet |
| `book-cat.png` | 113 × 160 | Resource cover |
| `book-wings.png` | 112 × 160 | Resource cover |
| `book-dog.png` | 112 × 160 | Resource cover; initially featured |
| `book-wild.png` | 112 × 160 | Resource cover |
| `skateboard.png` | 209 × 253 | Classroom benefit illustration |
| `quiz-family.png` | 288 × 193 | Quiz promotion image |
| `student-jaydn.png` | 91 × 117 | Profile portrait |
| `student-lisa.png` | 94 × 117 | Profile portrait |
| `student-sophia.png` | 93 × 117 | Profile portrait |
| `platform-badges.png` | 269 × 90 | Integration card artwork |
| `company-badges.png` | 265 × 90 | Company-story card artwork |
| `classroom.png` | 340 × 210 | Signup photo |

Several assets contain their own cropped/baked-in background treatment. They should not be assumed to be transparent, independently recolorable illustrations. Licensing/provenance is not established in the repository.

## Homepage-specific rules versus shared rules

### Safe to reuse as design conventions

- Pale lavender content against a dark outer surround.
- Deep-purple panels with yellow, coral, cyan, and bright-purple accents.
- Serif headings paired with compact Arial supporting text.
- `63px` content-edge alignment within the current `680px` frame, if a future page intentionally retains this desktop canvas.
- Purple pill actions with coral arrow disks.
- Rounded panels/cards, framed image cards, circular accent badges, and soft localized shadows.
- Dark gradient panel treatment and light footer navigation treatment.
- Brand, header, footer, and the general image/card language.

### Homepage-specific and not a global contract

- Hero fixed height (`426px`), portrait coordinates, planet location, hero copy line breaks, and statistic positions.
- The exact ten-section order and all section heights (`.program-section`, `.resources-heading`, `.resources-gallery`, `.classroom`, `.quiz`, `.spotlight`, `.promotions`, `.signup`, and `footer`).
- Homepage copy, IDs, anchor destinations, `data-spec-id` values, and the three named student profiles.
- Four-book row contents, initial featured cover, and resource carousel ordering.
- Exact quiz badge positions and glyphs.
- Fixed desktop widths, absolute positioning, hard-coded line breaks, and current breakpoint behavior.
- Screenshot-derived section bands and crop bounds in `output/layout-spec.json`; those are evidence for this homepage, not reusable component bounds.

## JavaScript and development artifacts

### Reusable runtime behavior

`src/app.js` contains two local behaviors:

1. The signup form prevents submission and writes `Preview only — no email has been sent.` to `#signup-status`. There is no endpoint, persistence, validation flow beyond the HTML `required`/email input type, or email delivery.
2. Buttons with `[data-direction]` rotate the four existing book figures by moving the first/last child in `.book-gallery`.

Future pages can reuse the vanilla-JS approach and the signup behavior as a placeholder, but should not assume a backend contract exists.

### Reusable inspection/regression artifacts

- `src/playwright/capture.mjs` captures the static page.
- `src/playwright/execution-results.json` verifies the baseline: main present, 10 sections, no broken images, loaded fonts, and no runtime errors.
- `src/playwright/rendered-fullpage.png` is the current visual baseline.
- `compare_screenshots.py` can support visual regression checks, subject to its existing path/runtime assumptions.
- `DESIGN.md` is the concise evidence-based visual reference; Phase 2 JSON files preserve palette, typography-category, and uncertainty evidence.

The Python extraction/assembly scripts and `output/` analysis artifacts are offline reverse-engineering tools, not frontend runtime dependencies. Do not import them into future page code.

## Known limitations and implementation guidance

- Exact original font family, spacing scale, radii, shadow recipes, and responsive breakpoints were not recoverable. Current CSS values are implementation estimates, even where they are explicit.
- The layout is largely fixed-pixel and uses absolute positioning; it is suitable as a desktop visual reference but is not a robust responsive system.
- Component analysis has no component-specific crops or verified component bounding boxes. Semantic component names in `output/layout-spec.json` should not be treated as measured geometry.
- Hover, pressed, selected, disabled, loading, and validation states are not established. The brighter Career Planning tile and featured book are visual emphasis in the current implementation, not evidence of a shared selected state.
- The page has no backend, authentication, API, database, package manifest, or build pipeline.
- Preserve the existing HTML/CSS/JS baseline when using this document as a reference. Add new page-specific structure deliberately rather than changing the homepage to accommodate an unverified global system.
