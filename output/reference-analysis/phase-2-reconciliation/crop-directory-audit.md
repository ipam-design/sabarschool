# Crop directory audit

Recursive inventory examined **11 files**: ten sections, zero components, one overview. All decode as PNG. No unexpected nested files or duplicate section IDs. Actual counts come from complete recursive enumeration, not a limited listing. All files opened successfully in Pillow; visual-tool inspection is documented separately.

| Path | Type | Bytes | Dimensions | Opens | Manifest ID match |
|---|---|---:|---|---|---|
| output/crops/crop_overview.png | PNG | 1059925 | 752 × 2474 | Yes | None: diagnostic overview |
| output/crops/sections/section-01.png | PNG | 177446 | 752 × 476 | Yes | section-01 |
| output/crops/sections/section-02.png | PNG | 60856 | 752 × 149 | Yes | section-02 |
| output/crops/sections/section-03.png | PNG | 42835 | 752 × 167 | Yes | section-03 |
| output/crops/sections/section-04.png | PNG | 180174 | 752 × 182 | Yes | section-04 |
| output/crops/sections/section-05.png | PNG | 129552 | 752 × 390 | Yes | section-05 |
| output/crops/sections/section-06.png | PNG | 119480 | 752 × 217 | Yes | section-06 |
| output/crops/sections/section-07.png | PNG | 96217 | 752 × 342 | Yes | section-07 |
| output/crops/sections/section-08.png | PNG | 70173 | 752 × 274 | Yes | section-08 |
| output/crops/sections/section-09.png | PNG | 128884 | 752 × 197 | Yes | section-09 |
| output/crops/sections/section-10.png | PNG | 128845 | 752 × 296 | Yes | section-10 |

All ten expected section IDs section-01 through section-10 exist. The overview has source-sized dimensions and annotated bounds; it is not an additional crop entry. Component directory exists but is empty. SHA-256 for every image is preserved in audit-baseline.json.
