# PHASE 3 RECOVERY — FIX ASSEMBLER & COMPLETE DESIGN SYSTEM GENERATION

## 1. OBJECTIVE

Resume the previously blocked Phase 3 execution.

The previous Phase 3 attempt identified a genuine integration problem between the Phase 2 semantic component analysis and `assemble_specs.py`.

A corrected version of `assemble_specs.py` has been supplied.

Your objective is to:

1. Replace the problematic assembler with the supplied corrected implementation.
2. Verify compatibility with the existing authoritative Phase 1 and Phase 2 artifacts.
3. Generate `DESIGN.md`.
4. Generate `output/layout-spec.json`.
5. Validate both artifacts.
6. Produce a final Phase 3 recovery report.

**Do not restart Phase 1 or Phase 2.**

All existing authoritative artifacts must be preserved.

---

## 2. PROJECT CONTEXT

PROJECT ROOT:

`.`

ORIGINAL SCREENSHOT:

`references/reference.png`

PHASE 1 MEASUREMENTS:

`output/reference-analysis/measurements.json`

PHASE 2 COMPONENT ANALYSIS:

`output/reference-analysis/phase-2/component-analysis.json`

PHASE 2 DESIGN-TOKEN ANALYSIS:

`output/reference-analysis/phase-2/design-tokens.json`

CROP MANIFEST:

`output/reference-analysis/crop_manifest.json`

ASSEMBLER:

`assemble_specs.py`

REQUIRED OUTPUTS:

1. `DESIGN.md`
2. `output/layout-spec.json`

Previous execution report:

`PHASE-3-REPORT.md`

The filenames above are based on the previous execution report. Verify their actual existence before proceeding.

---

## 3. STEP 1 — BACKUP AND REPLACE ASSEMBLER

Locate the existing project-root `assemble_specs.py`.

Before modifying it:

1. Verify that the supplied corrected version is available.
2. Inspect the existing script.
3. Preserve a backup of the original script.
4. Replace the existing script with the supplied corrected implementation.
5. Preserve its executable permissions where applicable.
6. Do not modify unrelated project files.

Do not reconstruct or manually rewrite the supplied corrected implementation.

Verify that the replacement contains the following capabilities:

- Explicit `--crop-manifest` support.
- Separation between evidence crop references and component geometry.
- Preservation of null component bounding boxes.
- Unique component IDs.
- Preservation of parent-section relationships.
- Component-specific geometry only from actual measurement records or component crops.
- Preservation of measurement conflicts.

If the supplied file cannot be located, stop and report the problem. Do not invent another implementation.

---

## 4. STEP 2 — REVALIDATE EXISTING INPUTS

Inspect the actual Phase 1 and Phase 2 artifacts.

Verify:

- All required JSON files are valid.
- The measurement data is readable.
- The Phase 2 component classifications are readable.
- The crop manifest is readable.
- All referenced crop paths resolve.
- The original screenshot exists.
- The Phase 2 evidence-reference fields are preserved.

Pay particular attention to the existing Phase 2 contract:

- 10 section interpretations.
- 16 semantic component classifications.
- 11 crop manifest entries.
- Zero component-level crops.
- Evidence-only section crop references.
- Explicitly unknown component bounding boxes.

These are the previously reported figures. Verify them against the actual files rather than assuming they remain unchanged.

Do not regenerate any Phase 1 or Phase 2 artifacts.

---

## 5. STEP 3 — VERIFY THE CORRECTED ASSEMBLER

Before producing the final output, inspect the corrected implementation.

The critical behavior must be:

### A. Evidence crop handling

A component may reference a section crop as visual evidence.

Such a reference must:

- Remain available in the output.
- Be explicitly identified as an evidence reference.
- Never become the component's bounding box.
- Never become the component's identity.

### B. Component geometry

Component geometry must only come from:

- Explicit Python-measured component records; or
- Actual component-specific crop manifest entries.

If neither exists:

`bbox_px = null`

`bbox_css_px = null`

Do not substitute enclosing section geometry.

### C. Component identity

Each semantic component must have a unique ID.

Multiple components referencing the same evidence crop must not receive duplicate IDs.

### D. Parent relationships

Preserve the relationship between each component and its actual parent section.

Do not confuse evidence crop IDs with parent component IDs.

### E. Regression verification

Verify the previous failure scenario:

Multiple semantic components referencing `section-01` must:

- Have unique component IDs.
- Preserve `section-01` as their evidence reference.
- Retain null component bounding boxes when no component geometry exists.
- Preserve their parent-section relationships.

If any of these conditions fail, stop and investigate before generating the final layout specification.

---

## 6. STEP 4 — GENERATE layout-spec.json

Execute the corrected assembler.

Use the verified project paths.

Expected command:

```bash
python assemble_specs.py \
  --measurements output/reference-analysis/measurements.json \
  --analysis output/reference-analysis/phase-2/component-analysis.json \
  --crop-manifest output/reference-analysis/crop_manifest.json \
  --out output/layout-spec.json
```

If the actual project paths differ, use the verified paths.

After execution, inspect the generated output.

### Essential validation

1. JSON integrity.
2. Schema consistency.
3. Section count and identities.
4. Component count and unique IDs.
5. Evidence crop references.
6. Parent-section relationships.
7. Component bounding boxes.
8. Measurement conflicts.
9. Unclassified component candidates.

Pay particular attention to this requirement:

**No semantic component may inherit the bounding box of a section merely because it references that section as visual evidence.**

The absence of component-level geometry is acceptable and must remain explicitly represented.

Do not modify authoritative Phase 1 or Phase 2 inputs.

---

## 7. STEP 5 — GENERATE DESIGN.md

Generate the reusable design-system specification.

Use:

- `references/reference.png`
- `output/reference-analysis/measurements.json`
- `output/reference-analysis/phase-2/design-tokens.json`
- Relevant Phase 2 supporting Markdown analysis.

### Schema verification

Follow the installed `@google/design.md` alpha schema exactly.

Inspect the available package, CLI, schema documentation, or installed tooling.

Do not invent undocumented schema fields.

If the schema cannot be verified, report the limitation and do not claim schema compliance.

### Design extraction requirements

Generate `DESIGN.md` with:

1. YAML front matter.
2. Overview.
3. Colors.
4. Typography.
5. Layout.
6. Elevation & Depth.
7. Shapes.
8. Components.
9. Do's and Don'ts.

Include sections only when applicable.

Follow these rules:

- Include only evidence-supported colors.
- Preserve exact quoted six-digit HEX values.
- Distinguish measured properties from inferred properties.
- Treat font family as a best-guess inference.
- State font category and confidence.
- Include spacing, radius, and shadow tokens only when supported.
- Document component states only when visible in the screenshot.
- Use `{colors.x}` and `{rounded.x}` references where supported by the verified schema.
- Explain token roles in prose.
- Never invent missing tokens.

### Strict exclusions

Do not include:

- Component x/y coordinates.
- Component bounding boxes.
- Crop-specific coordinates.
- One-off screenshot dimensions.
- Page-specific element positioning.

These belong exclusively in `layout-spec.json`.

---

## 8. STEP 6 — CROSS-ARTIFACT VALIDATION

Validate both deliverables together.

### DESIGN.md

Check:

- Schema compliance.
- YAML front matter.
- Evidence-supported colors.
- Typography confidence and uncertainty.
- Supported spacing and shape tokens.
- Visible component states.
- Correct token references.
- Absence of page-specific geometry.

### layout-spec.json

Check:

- Valid JSON.
- Correct section geometry.
- Unique component IDs.
- Preserved crop evidence references.
- Correct parent relationships.
- Null component geometry where measurements are unavailable.
- No inherited section bounding boxes.
- Preserved measurement conflicts.

### Cross-artifact consistency

Verify:

1. Reusable design tokens belong in `DESIGN.md`.
2. Page-specific geometry belongs in `layout-spec.json`.
3. Semantic component IDs remain unique.
4. Every referenced crop ID exists in the manifest.
5. No VLM-derived geometry overwrites Python-measured geometry.
6. Unknown properties remain unknown rather than fabricated.

---

## 9. STEP 7 — VISUAL CONSISTENCY REVIEW

Compare the generated artifacts against:

`references/reference.png`

Use Phase 1 and Phase 2 outputs as supporting evidence.

Focus only on essential objectives:

**DESIGN.md**
- Overall visual language.
- Color palette.
- Typography.
- Spacing conventions.
- Shapes.
- Component styling.

**layout-spec.json**
- Overall page structure.
- Major sections.
- Component hierarchy.
- Positioning.
- Relative dimensions.
- Parent-child relationships.

Do not demand pixel-perfect reconstruction from these documents alone.

Preserve unresolved Phase 2 uncertainties, including MC-02 and MC-03, where relevant.

Do not reopen already resolved issues without new evidence.

---

## 10. EXECUTION CONSTRAINTS

1. Do not restart Phase 1.
2. Do not restart Phase 2.
3. Do not regenerate measurements.
4. Do not regenerate crops.
5. Do not invent component bounding boxes.
6. Do not invent design tokens.
7. Do not modify authoritative Phase 1 or Phase 2 inputs.
8. Do not create unnecessary helper scripts.
9. Do not implement the website.
10. Do not begin Phase 4.
11. Do not perform Phase 5 verification.
12. Do not claim validation without actual verification.

Minimal corrections to the supplied assembler are allowed only if a reproducible defect is discovered. Report any such correction.

---

## 11. REQUIRED RECOVERY REPORT

Produce:

# PHASE 3 — RECOVERY EXECUTION REPORT

### 1. Recovery Status

Choose:

- COMPLETE
- COMPLETE WITH LIMITATIONS
- BLOCKED
- FAILED

### 2. Assembler Replacement

Report:

- Original script backup location.
- Replacement status.
- Corrected script verification.
- Regression test result.

### 3. Input Verification

| Input | Status | Notes |
|---|---|---|
| reference.png | | |
| measurements.json | | |
| component-analysis.json | | |
| design-tokens.json | | |
| crop_manifest.json | | |

### 4. Generated Artifacts

| Artifact | Status | Description |
|---|---|---|
| DESIGN.md | | Reusable design system |
| output/layout-spec.json | | Page-specific layout |

### 5. Critical Geometry Verification

Report:

- Number of sections.
- Number of semantic components.
- Number of unique component IDs.
- Number of components with measured geometry.
- Number of components with unknown geometry.
- Number of evidence-only crop references.
- Number of duplicate IDs.
- Number of section-to-component geometry inheritance errors.

### 6. DESIGN.md Validation

Report schema compliance and evidence-based token validation.

### 7. layout-spec.json Validation

Report JSON integrity, geometry consistency, semantic relationships, crop references, and measurement conflicts.

### 8. Remaining Limitations

List only meaningful unresolved issues.

### 9. Final Assessment

Explain whether both artifacts are reliable enough to serve as Phase 4 inputs.

Do not overstate confidence.

---

## 12. APPROVAL GATE

After producing the recovery report:

**STOP. DO NOT PROCEED TO PHASE 4.**

Wait for explicit human approval.

Both deliverables must be generated and validated before Phase 3 can be declared complete.

---

## FINAL INSTRUCTION

Resume the blocked Phase 3 workflow using the supplied corrected `assemble_specs.py`.

Preserve all existing authoritative Phase 1 and Phase 2 artifacts.

Fix the integration problem without introducing fabricated component geometry.

Generate both `DESIGN.md` and `output/layout-spec.json`.

Validate their structural integrity, semantic correctness, and consistency with the original screenshot.

Prioritize data integrity and evidence traceability over completeness.

Do not confuse successful assembler execution with successful Phase 3 completion.
