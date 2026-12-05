# Visual inspection report

## Method and scope

The assistant opened `references/reference.png` first, then each original section PNG separately via image tools (section-01–05 followed by section-06–10), and finally `output/crops/crop_overview.png`. This is a visual inspection record, independent of the Pillow decode/pixel tests. All ten IDs below refer to existing canonical manifest entries; paths are `output/crops/sections/<ID>.png`. The overview visibly confirms overlapping full-width bands, not exact semantic section boundaries. No component images exist or are defined, so separate component inspection is **0 of 0, not applicable**, rather than inferred from section inspection.

## Per-crop observations

### section-01
- **Observed:** dark outer surround, pale inset page, logo/navigation above a thin divider; centered large serif title, small sans-serif subtitle on a light strip, purple pill action. Two child cutouts overlap coral/yellow circles; statistics occupy the center and lower middle. Light circular icon badges and sparse space doodles repeat. Program panel begins at the bottom edge.
- **Surfaces/alignment:** pale main content is not the same surface as the dark surround. Shared content edges and centered headline contrast with asymmetrical portraits/statistics.
- **Inferred:** soft shadow beneath the action; no exact shadow parameters or button interaction state established.
- **Unconfirmed:** font family, numeric weights, exact radius and spacing. Program-panel clipping is the recorded band boundary, not file truncation.

### section-02
- **Observed:** one dark rounded panel with introduction at left and three icon-led entries across it. Career Planning occupies a brighter purple rounded tile, with pointer artwork at its right. White headings and muted small descriptions contrast with the panel. A faint vertical separator sits after the introduction.
- **Inferred:** dark tonal variation may be a gradient, and soft dark falloff beneath the bright tile may indicate elevation. The apparent emphasis does not establish hover/selection.
- **Unconfirmed:** gradient stops, exact border/radius/shadow. Panel remains fully legible inside this band.

### section-03
- **Observed:** bottom of program panel at top, large pale gap, centered serif Resources heading and sans-serif supporting line. Two small coral circular arrow controls align at right above the gallery; space doodle at left. Only tops of light book frames appear at bottom.
- **Inferred:** arrows likely browse resources; behavior unknown. Their halos suggest elevation.
- **Boundary:** intentionally splits the gallery; section-04 supplies continuation. No decode truncation or crop-coordinate error.

### section-04
- **Observed:** four portrait-format illustrated book covers in evenly spaced, pale rounded frames. Cover artwork has many decorative letterforms; it must not supply UI font-family evidence. A purple pointer and soft halo appear near the third cover's bottom.
- **Inferred:** similar frames form one gallery with section-03. Emphasis is visible but its state/interaction cause is unknown.
- **Unconfirmed:** exact frame padding, radius, shadow and book interaction. Frame bottoms are close to the band edge; adjacent section-05 contains the tail.

### section-05
- **Observed:** book-row tail at top; left-aligned multiline serif benefits heading with three compact checkmarked sans-serif rows. At right a child holding a green skateboard overlaps a cyan circle. Coral circular checks and light circular medallions repeat; decorative planet at left and comet at right. Large pale negative space separates content; quiz panel begins at bottom.
- **Inferred:** a two-column benefit/image composition; medallion halos suggest soft shadows.
- **Unconfirmed:** exact column gap, component bounds, icon shadow and font metrics. Adjacent content at edges is expected band context.

### section-06
- **Observed:** rounded split panel, coral photo half at left and dark-purple text half at right, with a strong shared vertical join. White serif heading above small white sans-serif copy. Circular chat/heart/clock-style medallions overlap outer edges, with the lower medallion crossing the bottom crop boundary. Line-art planets remain decoration, not text.
- **Inferred:** dark half may have a gradient; medallions seem elevated.
- **Boundary:** lower badge continues into section-07; do not treat the crop edge as panel/badge geometry. Exact shadow/radius unknown.

### section-07
- **Observed:** quiz panel/badge tail at top, faint horizontal section divider, then a two-line serif spotlight heading at left, long thin horizontal rule and purple See All pill at right. Three portrait-and-metadata groups align across the row on a very light surface. Purple/coral/yellow portrait circles repeat prior cutout treatment. Card tops enter the bottom edge.
- **Inferred:** repeated profile family; action shadow is plausible. No responsive or carousel behavior observed.
- **Unconfirmed:** exact panel background color versus neighboring pale background, line width, radius and spacing.

### section-08
- **Observed:** two pale-lavender rounded cards on a near-white/pale field. Each has a left-aligned serif heading and small purple text link. Circular platform/logo badges overlap/clamp at card edges, some partially hidden at bottom. Card gap and top edges appear aligned. Signup photograph heads begin below the large intervening light gap.
- **Inferred:** cards share a visual family; badge halos suggest shadows. Logo clipping within cards appears in the original and is not crop corruption.
- **Unconfirmed:** overflow implementation and exact card fill/radius. No exact values introduced.

### section-09
- **Observed:** wide signup band with yellow left panel and classroom photograph at right, split near the center. Serif headline, sans-serif invitation, white pill email field with inset purple arrow. Backpack decoration near lower left-panel edge. Child heads at top are cut by this band's edge; section-08 and the original retain context. Thin dark-footer start visible below.
- **Inferred:** email submission role is strongly suggested, but no validation/loading/state behavior is visible. Field shadow is plausible.
- **Unconfirmed:** functional form semantics, input padding and radius. Recorded band is correct despite semantic image split.

### section-10
- **Observed:** signup tail above a dark-purple footer, brand/contact column and four compact link groups, light text and larger sans-serif wordmark. Thin legal-row divider, small credit/copyright and social icons across the bottom; space line art repeats around the edges. Pale page surface is absent here; outer dark surround remains distinct from footer.
- **Inferred:** dark tonal variation may be gradient; navigation/contact roles are semantic interpretations.
- **Unconfirmed:** exact footer gradient, font metrics and link behavior. Page bottom and surrounding margin are present; no source content lost outside manifest bounds.

## Measured versus inferred

Manifest dimensions/bounds and pixel equality are measured independently in `crop-integrity-report.md`. Observations above are direct visual evidence, not numerical measurements. Existing extracted palette/typography candidates remain unchanged. Exact font families, numeric radii, border widths, shadow parameters, implementation hierarchy, interaction states and responsive rules are unconfirmed. The contour `[38,38,718,2440]` encloses multiple surfaces; it is not a uniform card. The typography candidate `[133,487,590,532]` crosses program illustrations/text and is not a confirmed 62.5px headline. Whole-page cluster colors cannot establish individual card fills.

No component crops were fabricated. Existing component descriptions are supported at section level; source component bounds remain null. All ten crops were visually checked for correspondence with the original; edge splits and overlaps above agree with manifest padding rather than indicating incorrect extraction.
