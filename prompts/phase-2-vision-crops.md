# Phase 2 — Screenshot Vision Analysis

## Inputs

- `references/reference.png`: complete screenshot; always use as global reference. All artifact paths resolve relative to the project root.
- `output/reference-analysis/measurements.json`: Python evidence including pixel dimensions, DPR, sampled palette, detected surfaces, typography candidates, spacing, and crop metadata.
- `output/reference-analysis/crop_manifest.json`: authoritative crop IDs (all file fields are project-root-relative), relative paths, source bounding boxes, crop type, and confidence.
- `output/crops/sections/*.png`: broad visual bands; semantic names are intentionally unknown.
- `output/crops/components/*.png`: padded unclassified surface candidates; they may be cards, buttons, panels, image containers, or false positives.

## Processing order

1. Inspect the full screenshot first and establish global hierarchy.
2. Inspect section crops in manifest order. Identify semantic sections and preserve crop IDs.
3. Inspect component crops. Assign a type only when visible evidence supports it.
4. Consolidate repeated patterns into shared component families.
5. Return findings keyed to manifest crop IDs.

## Authority rules

- `measurements.json` and the crop manifest are authoritative for measured coordinates, dimensions, DPR conversion, and sampled HEX values.
- Do not re-estimate or silently overwrite measured values.
- Crops provide semantic/stylistic evidence, not more accurate absolute measurements.
- Report discrepancies as `measurement_conflicts`; do not resolve them by guessing.
- Font family, component role, shadow interpretation, and design rationale are inferences; include confidence and evidence.
- Do not invent invisible hover, focus, active, or disabled states.
- Do not infer source DOM/CSS or responsive rules from one screenshot.

## Output contract: `design_analysis.json`

Return valid JSON only, with these keys:

```json
{
  "page_structure": [
    {"crop_id":"section-01","semantic_label":"header","order":1,"confidence":0.9}
  ],
  "component_classification": [
    {"crop_id":"surface-01","component_name":"primary action","semantic_type":"button","parent_section_id":"section-02","confidence":0.85,"visible_states":["default"]}
  ],
  "color_role_mapping": [
    {"hex":"#FFFFFF","role":"surface","confidence":0.95,"evidence":"flat interior region"}
  ],
  "typography_analysis": {
    "font_category":"grotesk",
    "font_family_guess":"Inter",
    "confidence":0.5,
    "hierarchy": [],
    "observations": []
  },
  "component_styling": [],
  "repeated_patterns": [],
  "inferred_properties": [],
  "measurement_conflicts": [],
  "design_rationale": []
}
```

The example values are illustrative, not instructions to reuse those labels or colors. Include no invented measurements. Do not generate CSS, HTML, Tailwind, DESIGN.md, or layout-spec.json in this phase.
