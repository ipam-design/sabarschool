# PHASE 3 — RECOVERY EXECUTION REPORT

## 1. Recovery Status

**COMPLETE WITH LIMITATIONS**

Both deliverables were generated and verified. The evidence/geometry integration failure is resolved. Missing component measurements and uncertain design properties remain explicitly unknown; no Phase 1 or Phase 2 work was restarted.

## 2. Assembler Replacement

- The supplied corrected implementation was already present at project-root `assemble_specs.py` when recovery began. Its docstring and implementation explicitly distinguish evidence crops from component geometry. No separate corrected file was needed or reconstructed, and no artificial replacement of an identical file was performed.
- Preserved the exact supplied root file before modification as `assemble_specs.py.phase-3-supplied.bak` (SHA-256 `98a93f7560eaa04224d617231735cd6baeb4039d567501cb071390d952979a6e`).
- The historical pre-recovery assembler remains untouched at `output/reference-analysis/phase-2-reconciliation/originals/assemble_specs.py`. This is an existing historical backup, not a newly recovered byte-for-byte copy of the script inspected during the blocked attempt.
- Inspected the complete supplied script: explicit `--crop-manifest`, distinct evidence reference/role fields, null component bounds, unique semantic IDs, parent-section mapping, measured-record/component-crop-only geometry, preserved measurement conflicts and unclassified-candidate handling are implemented.
- **One minimal reproducible correction:** the supplied implementation combined unpadded section `content_bbox_px` with padded crop `bbox_css_px`. For section-01 at DPR 1 it emitted `[0,0,752,464]` versus `[0,0,752,476]`. Section CSS bounds now derive from the selected measured pixel bounds divided by the recorded positive DPR. No measurement or crop was changed; no component geometry was added. This matches the same measured region in both coordinate systems.
- File mode remains **0644**, matching the supplied-file backup; no executable permission existed to restore.
- Final assembler SHA-256: `cd87370aabca01fb16237a8dc3ae62386ed2923b986dcfb62e9d9a7a1288529f`.
- **Regression PASS:** four components using section-01 retain the evidence role/reference and parent section-01, have distinct IDs, and have null pixel/CSS bounds: `site-brand-and-navigation-01`, `get-started-action-02`, `hero-student-program-statistics-03`, `hero-child-portrait-pair-04`. Tested before final generation and again on the final artifact.

## 3. Input Verification

| Input | Status | Notes |
|---|---|---|
| `references/reference.png` | PASS | Exists, decodes successfully, opened for visual review; dimensions match measurements. Despite its extension, the image reader identifies JPEG content. No conversion performed. |
| `output/reference-analysis/measurements.json` | PASS | Valid/readable JSON; palette, source metadata, coordinate system and measured bands inspected. No explicit component measurement records in supported collections. |
| `output/reference-analysis/phase-2/component-analysis.json` | PASS | Valid JSON; 10 section interpretations, 16 semantic classifications; evidence roles, names/types, confidence, parents and empty state lists verified against output. All 16 input component bounds explicitly null. |
| `output/reference-analysis/phase-2/design-tokens.json` | PASS | Valid JSON; measured palette references, inferred roles, typography uncertainty, empty numeric styling-token lists and conflicts inspected. |
| `output/reference-analysis/crop_manifest.json` | PASS | Valid JSON; 11 unique entries: one full reference and 10 section crops, zero component crops. All file paths resolve. All 10 section images are pixel-identical extracts of original manifest bounds. |

Supporting Phase 2 visual analysis and uncertainties were read. All referenced output crop IDs exist in the manifest. Existing evidence-reference fields in authoritative inputs were preserved without edits; the output retains each component crop ID and its explicit evidence-only role as `evidence_crop_id` and `evidence_crop_role`. Additional prose/source-region details remain available in the authoritative input rather than being claimed as a lossless copy in the layout output.

Before/after SHA-256 verification covers **44 protected files**, including the screenshot, all existing reference-analysis files and crop/debug images. **Zero changes.** Baseline hashes: `output/phase-3-recovery/input-hashes.json`.

## 4. Generated Artifacts

| Artifact | Status | Description |
|---|---|---|
| `DESIGN.md` | Generated; validated | Reusable visual system: verified alpha-format YAML, 13 measured color samples, 10 color-role component families and eight ordered prose sections. Unsupported metrics intentionally omitted. |
| `output/layout-spec.json` | Generated; validated | Page-specific layout schema version 1.1: measured section bands, semantic components, evidence references, preserved parents and conflicts; unknown component geometry remains null. |

Validation results are saved in `output/phase-3-recovery/validation-results.json`. The previous blocked execution report is preserved as `PHASE-3-REPORT.pre-recovery.md`.

Command executed after regression verification and the documented correction:

```bash
python assemble_specs.py \
  --measurements output/reference-analysis/measurements.json \
  --analysis output/reference-analysis/phase-2/component-analysis.json \
  --crop-manifest output/reference-analysis/crop_manifest.json \
  --out output/layout-spec.json
```

## 5. Critical Geometry Verification

| Metric | Verified result |
|---|---:|
| Sections | 10 |
| Semantic components | 16 |
| Unique component IDs | 16 |
| Components with measured geometry | 0 |
| Components with unknown geometry | 16 |
| Evidence-only component crop-reference occurrences | 16 |
| Distinct section crops referenced by components | 10 |
| Duplicate component IDs | 0 |
| Section-to-component geometry inheritance errors | 0 |
| Component crops | 0 |
| Unclassified component candidates | 0 |

All components have `bbox_px = null`, `bbox_css_px = null`, `component_crop_bbox_px = null` and `geometry_status = unknown_not_inferred`. IDs are also disjoint from section IDs.

## 6. DESIGN.md Validation

**Schema verified:** no local installation was found. Retrieved the pinned npm package **`@google/design.md@0.4.0`**, unpacked outside the project at `/tmp/sabar-phase3-schema/package`, and read its bundled alpha specification and CLI README. Used only documented front-matter keys, component properties, omission declarations and reference syntax.

Executed the actual package CLI:

```bash
node /tmp/sabar-phase3-schema/package/dist/index.js lint DESIGN.md
```

Result: **0 errors, 1 warning, 4 informational findings**, exit status 0. The warning is the deliberately unassigned `colors.muted-candidate`: Phase 2 gives only 0.66 role confidence, so it is not forced into a component to silence lint. Informational findings record token totals and intentional typography/spacing/rounded omissions. This is alpha-format validation against this pinned package, not a guarantee about future schema revisions or actual implementation accessibility.

Independent checks confirmed:

- Front matter and all eight prescribed headings exist in canonical order.
- All 13 quoted six-digit HEX samples exactly equal the Phase 2 role-mapping values and occur in the Python-measured palette.
- Every color reference resolves; no broken references or undocumented front-matter properties were introduced.
- Role inference and sample measurement are distinguished. Named font family is unknown; mixed high-contrast serif/sans category confidence is 0.98, role hierarchy confidence 0.95.
- No exact semantic typography sizes, numeric weights, spacing scale, radii, borders or shadow parameters were invented.
- No rounded references are emitted because no numeric radius token exists. Supported color references are used throughout.
- Captured emphasis is described without inventing hover, selection, focus or hidden states.
- No component coordinates, bounding boxes, numeric CSS dimensions, crop coordinates or screenshot dimensions occur in DESIGN.md.
- MC-02 and MC-03 remain explicit qualitative cautions, without importing their page geometry into the reusable specification.

## 7. layout-spec.json Validation

**PASS — actual output parsed and assertions executed.**

- JSON integrity and consistency with the inspected assembler's output contract checked. No separate published JSON Schema was supplied; external schema certification is not claimed.
- Section identities, names, parent `full-page`, source metadata and coordinate-system object match authoritative inputs.
- Every section pixel bound equals its manifest `content_bbox_px`; every CSS bound equals that same pixel band divided by recorded DPR. These are automatic measured bands, not exact semantic section rectangles.
- All 16 names, types, confidence values, evidence IDs/roles, parent-section relationships and state lists match their Phase 2 records.
- Every component evidence ID and parent section resolves. No component has inherited section geometry, and no VLM geometry replaces Python measurements.
- Zero unclassified candidates is expected because zero component-specific manifest entries exist; this is not proof that every visual element is segmented.
- The complete `measurement_conflicts` list equals Phase 2 component analysis and design-token analysis: **MC-01 resolved**, **MC-02 unresolved**, **MC-03 unresolved**. Historical conflict details and handling are retained without rewriting measurements.
- Reusable token values remain in DESIGN.md; layout retains page geometry and necessary historical conflict evidence, not a duplicate design-token registry.

**Visual consistency review:** opened the original screenshot and compared its visible language and reading sequence with both documents and Phase 2 supporting evidence. Pale lavender surfaces, deep-purple panels/footer, yellow signup treatment, coral/purple/cyan accents, serif titles, sans supporting text, rounded controls, photographic circles, resource covers and floating badges agree at the supported qualitative level. The layout sequence agrees with navigation/hero, Programs, resources across two bands, classroom benefits, quiz promotion, student spotlights, paired cards, signup and footer. Independently verified section crops match the original pixels. No pixel-perfect reconstruction, interactive behavior or element positioning validation is claimed from null component geometry.

## 8. Remaining Limitations

1. No component-specific geometry exists. All 16 components are semantic evidence records; exact element placement and relative element dimensions are not determined by the layout output.
2. Automatic section bands overlap and sometimes split a single visual region. Preserved Phase 2 parent-section IDs are evidence-band assignments, not independently verified DOM/source hierarchy. The resource gallery spans multiple bands.
3. Color values are measured cluster representatives, with inferred roles rather than localized CSS swatches. The muted candidate remains intentionally unassigned. Possible dark gradients and exact shadow recipes remain unknown.
4. Exact fonts, typography metrics, spacing, radius and border scales are unavailable. MC-02 whole-contour interpretation and MC-03 contaminated text detection remain unresolved, not silently repaired. DPR is supplied, so CSS dimensions are estimates.
5. One screenshot does not establish responsive rules, accessibility semantics, interaction behavior or hidden states. Schema linting does not validate these.

## 9. Final Assessment

Both artifacts are reliable as **evidence-qualified Phase 4 inputs**, subject to explicit approval. DESIGN.md provides supported reusable visual direction without fabricated numeric tokens. layout-spec.json preserves measured section geometry, unique semantic identities, crop evidence, parent assignments and unresolved conflicts without inventing element bounds.

They are not sufficient to claim fully measured component placement, recovered source styles or pixel-perfect reconstruction. Any later implementation choices for unknown values must be clearly identified as new decisions rather than recovered evidence.

**STOP — Phase 3 recovery ends here. Phase 4 has not begun; explicit human approval is required before proceeding.**
