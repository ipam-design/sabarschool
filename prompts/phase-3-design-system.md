# Phase 3 — DESIGN.md and Layout Specification

You are a design-system architect. Inputs: `measurements.json`, `design_analysis.json`, `crop_manifest.json`, and the original screenshot.

Produce TWO separate artifacts with distinct responsibilities:

1. `DESIGN.md`: reusable visual language and design tokens only.
2. `layout-spec.json`: page-specific section/component geometry and semantic names only. Use `assemble_specs.py` to generate this file from Python measurements and VLM analysis; do not hand-invent coordinates.

## DESIGN.md rules

- Follow the installed `@google/design.md` alpha schema exactly. Confirm current CLI schema if available; do not assume undocumented fields.
- Begin with YAML front matter delimited by `---`.
- Include only colors supported by measured palette evidence. Preserve exact quoted six-digit HEX values.
- Include typography, rounded, spacing, and component tokens only when evidence supports them. If a token is unknown, omit it rather than fabricate it.
- Font family is a best-guess inference; state category and confidence in prose.
- Derive component states only when visible in the screenshot. Never invent hover/focus/active states.
- Use `{colors.x}` and `{rounded.x}` references where supported by the schema.
- Canonical body sections, when applicable: Overview, Colors, Typography, Layout, Elevation & Depth, Shapes, Components, Do's and Don'ts.
- Explain token roles and appropriate use in prose without duplicating numeric token values.
- Do not include per-component x/y coordinates, bounding boxes, or one-off screenshot dimensions in DESIGN.md.

## layout-spec.json rules

- Geometry must come from `measurements.json` / `crop_manifest.json`.
- Semantic labels and component classifications may come from `design_analysis.json`.
- Keep original screenshot pixel coordinates and CSS-pixel estimates distinct.
- Preserve crop IDs and parent relationships.
- If a measurement is absent, use null/omit it. Never estimate a missing value to make the schema look complete.
- Keep unresolved candidates and measurement conflicts visible.

## Consistency checks

- Every semantic crop ID must exist in the crop manifest.
- No VLM-derived geometry may overwrite Python-measured geometry.
- No one-off page coordinates belong in design tokens.
- No token should exist solely because a schema example contains it.
