---
version: alpha
name: Edukids Evidence-Based Visual System
description: Screenshot-supported visual language; sampled colors and inferred roles, not recovered source CSS.
omitted:
  - section: typography
    reason: Exact font families and semantic metrics are unknown; category guidance is in prose.
  - section: spacing
    reason: No measured reusable spacing scale is available.
  - section: rounded
    reason: Rounded contours are visible but numeric radii are unknown.
colors:
  primary: "#6C3DD6"
  surface: "#F4F1FC"
  surface-light: "#F9F7FE"
  framing: "#FEFDFF"
  surround: "#231C31"
  panel: "#1A0742"
  panel-mid: "#28164C"
  panel-light: "#352657"
  yellow: "#FDD15B"
  coral: "#FE7C53"
  ink: "#090513"
  muted-candidate: "#6C637E"
  cyan: "#24B9F9"
components:
  action-pill:
    backgroundColor: "{colors.primary}"
    textColor: "{colors.framing}"
  light-content:
    backgroundColor: "{colors.surface}"
    textColor: "{colors.ink}"
  light-content-variation:
    backgroundColor: "{colors.surface-light}"
  page-surround:
    backgroundColor: "{colors.surround}"
  dark-panel:
    backgroundColor: "{colors.panel}"
    textColor: "{colors.framing}"
  dark-panel-mid-variation:
    backgroundColor: "{colors.panel-mid}"
  dark-panel-light-variation:
    backgroundColor: "{colors.panel-light}"
  accent-arrow-disk:
    backgroundColor: "{colors.coral}"
  signup-surface:
    backgroundColor: "{colors.yellow}"
    textColor: "{colors.ink}"
  image-backdrop:
    backgroundColor: "{colors.cyan}"
---

# Edukids Visual System

## Overview

An approachable educational identity combines editorial serif headlines, compact sans-serif supporting copy, child photography, playful space-themed line art and saturated accents. Pale lavender content contrasts with deep-purple panels; yellow, coral and cyan bring warmth and energy. Photographic cutouts, circular backdrops and floating icon medallions recur as a visual family, not proof of shared implementation.

Evidence: `references/reference.png`, `output/reference-analysis/measurements.json`, and `output/reference-analysis/phase-2/design-tokens.json`, with `visual-analysis.md` and `uncertainties.md` in the same Phase 2 directory. The original screenshot was visually reviewed during recovery. Numeric colors are Python-measured palette-cluster representatives; semantic roles and qualitative treatments are visual inferences. They are not verified flat CSS fills. Machine-readable component entries express these inferred color roles only, not dimensions or implementation contracts.

## Colors

All quoted six-digit HEX values above are preserved exactly from the measured palette and Phase 2 role mapping. No pure-white substitute or new swatch is introduced.

| Token reference | Role interpretation | Phase 2 role confidence |
|---|---|---|
| `{colors.primary}` | Purple actions and emphasized tiles | 0.94 |
| `{colors.surface}` | Dominant pale lavender content surface | 0.96 |
| `{colors.surface-light}` | Lighter content variation; exact region mapping uncertain | 0.80 |
| `{colors.framing}` | Near-white frames, badges and light foreground candidate | 0.85 |
| `{colors.surround}` | Dark surrounding backdrop, not the interior surface | 0.99 |
| `{colors.panel}` | Deep-purple panel and footer surface | 0.93 |
| `{colors.panel-mid}` | Dark-purple tonal variation | 0.88 |
| `{colors.panel-light}` | Lighter dark-purple tonal variation | 0.83 |
| `{colors.yellow}` | Warm emphasis, portrait backdrops and signup surface | 0.97 |
| `{colors.coral}` | Arrow/check accents and image-panel surface | 0.96 |
| `{colors.ink}` | Near-black headline and body ink candidate | 0.88 |
| `{colors.muted-candidate}` | Possible subdued text or decorative line art; not reliably localized | 0.66 |
| `{colors.cyan}` | Photographic backdrop and small-icon accent | 0.88 |

The muted candidate is deliberately not assigned to a component: it may include decoration or image content. Dark panel variations are samples, not established gradient stops or separate interaction states. A light text role is inferred from appearance; sampling does not establish exact foreground CSS. Contrast must be verified on actual rendered text before implementation is accepted.

## Typography

**Category inference:** high-contrast serif display paired with sans-serif supporting text, confidence **0.98** from Phase 2. Exact font-family identity is **unknown**: a named-family best guess would be speculative, so none is asserted. Generic serif/sans-serif categories are descriptive guidance, not a recovered font stack.

- Main display: the strongest, visually bold serif hierarchy, often centered.
- Section titles: bold serif, subordinate to the main display; alignment varies by content family.
- Feature and card titles: compact, multiline serif.
- Navigation, body and action labels: smaller sans-serif, visually regular to medium.
- Statistics: prominent bold-looking sans-serif numbers with subordinate explanatory copy.
- Metadata and footer links: small sans-serif, lower in the hierarchy.

These role classifications have Phase 2 confidence **0.95**; numeric weights, line heights, tracking and role-specific sizes remain unknown. No machine-readable typography tokens are asserted. The detector's heuristic size scale is not a confirmed design scale. **MC-03 remains unresolved:** an illustration-contaminated text candidate must not be promoted into a large font-size token.

## Layout

Use shared inset content edges, generous separation between content groups, regular repeated rows and comparatively compact spacing within cards. These conventions are visual interpretations, confidence **0.96**, not a measured spacing scale. Containment, contrast and alignment organize related content; photographs and icon badges may overlap their visual containers.

Repeated families include horizontal cover galleries, profile groups, paired promotional cards and grouped navigation links. The screenshot alone cannot establish breakpoints, mobile stacking, a fixed maximum width or responsive behavior. No numeric spacing, gutter, padding or border tokens are supported. Empty source token lists mean missing measurement evidence, not zero spacing.

Page-specific ordering, geometry and evidence-band relationships belong exclusively in `output/layout-spec.json`. Automatic crop bands are not exact semantic section edges or source DOM relationships.

## Elevation & Depth

Soft localized elevation is visible around some action controls, framed covers and floating badges; the shadow interpretation has confidence **0.85**. Contrast between pale and dark surfaces also creates hierarchy. No blur, spread, offset or shadow color is established, so no numeric shadow recipe is supplied.

Dark panels show tonal shifts consistent with possible gradients, confidence **0.80**; stops and directions are unknown. **MC-02 remains unresolved:** a whole-page contour and its aggregate fill/corner proxy must not become a universal panel fill or radius. The visual page contains distinct light, yellow and dark regions.

## Shapes

The observed family includes pill-like actions, softly rounded rectangular panels, circular backdrops and circular icon medallions, confidence **0.99**. Cutout photography can extend outside a colored circle. Thin separators and pale book frames provide structure without a measured border specification.

Numeric corner radii are unknown. The `rounded` token group is intentionally omitted; no rounded-token reference is used because no supported numeric target exists. Circular or pill appearance does not justify inventing an arbitrary large radius.

## Components

Only captured appearance is documented. Phase 2 `visible_states` lists are empty for all semantic classifications; hover, focus, pressed, disabled, selected, loading, validation and success states are not established.

- **Navigation and brand:** compact sans-serif links, a wordmark, a dropdown indicator and a video/social badge, divided from adjacent content by a thin rule. Behavior is unknown.
- **Action family:** purple pill-like control using `{colors.primary}` with a light label candidate `{colors.framing}`; some examples include a contrasting `{colors.coral}` arrow disk and apparent soft elevation. The email action is related visually but not an identical control.
- **Statistics and profiles:** bold numbers or compact name/metadata text paired with photography or small circular badges. Portrait cutouts overlap colored circular fields.
- **Program panels:** dark rounded containment with icon-led entries. One brighter purple tile is visibly emphasized; a nearby pointer does not prove hover or selection.
- **Resource covers and browsing controls:** pale framed artwork, repeated row alignment and coral circular directional controls. One cover has stronger elevation and a pointer graphic; no interaction state or browsing behavior is proven.
- **Benefit lists:** compact text rows with coral check markers. These are visual list markers, not evidence of interactive checkboxes.
- **Split promotional panels:** photography and dark text surfaces share a rounded visual container; floating circular badges provide playful accents.
- **Pale promotional cards:** serif heading, small purple link and a cluster of circular platform/logo badges. Shared styling does not establish shared code.
- **Email signup:** yellow surface, light input-like field and inset purple arrow control. Submission, validation and keyboard behavior are unknown.
- **Footer navigation:** deep-purple surface with light brand/contact/link groups, subtle separators and social marks. Precise accessibility semantics are not recoverable from appearance alone.

The component tokens cover supported color-role candidates only. Missing padding, dimensions, typography metrics and radii must remain unspecified rather than be filled with defaults presented as measurements.

## Do's and Don'ts

- **Do** preserve the serif/sans hierarchy, pale-versus-dark contrast, warm accent palette and playful photography/line-art language.
- **Do** distinguish measured color samples from inferred semantic use and verify rendered contrast before shipping.
- **Do** retain unknown metrics and unresolved MC-02/MC-03 limitations until new evidence is available.
- **Do** use the existing token references for supported color roles.
- **Don't** turn whole-page surface statistics into universal component styling.
- **Don't** infer a font family, spacing scale, border width, radius or shadow recipe from a heuristic detector result.
- **Don't** interpret emphasized artwork or pointer graphics as demonstrated interaction states.
- **Don't** treat crop bands as component bounds, source hierarchy or responsive specifications.
