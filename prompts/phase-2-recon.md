# Phase 2 — Crop Path Reconciliation and Evidence Verification

## 1. Objective

Resolve the crop-path inconsistencies reported during Phase 2 of the website UI reverse-engineering workflow.

The previous Phase 2 report stated:

- 10 section crops missing.
- 0 of 10 section crops inspected.
- No component crops listed in the manifest.
- Measurements JSON references a different manifest path.
- Existing Phase 2 analysis was generated using the original screenshot without crop-based inspection.

However, the actual crop directory is:

`output/crops/`

Its existing structure is:

```text
output/
└── crops/
    ├── components/
    ├── crop_overview.png
    └── sections/
```

The previous validation expected:

`output/reference-analysis/crops/`

The primary objective is to determine whether this is a path-resolution problem or an actual crop-generation failure.

This task must preserve existing valid artifacts and avoid unnecessary regeneration.

---

## 2. Operating rules

1. Do not restart Phase 2.
2. Do not regenerate crops before completing the audit.
3. Do not delete, move, or overwrite existing crop images.
4. Do not invent crop coordinates or component boundaries.
5. Treat the original screenshot as the authoritative visual source.
6. Treat the canonical crop manifest as the authoritative source of crop coordinates.
7. Do not claim visual inspection based solely on file existence.
8. Preserve original screenshot hashes.
9. Report discrepancies instead of silently correcting them.
10. Do not proceed to Phase 3.


Command Output Management

The agent MUST minimize unnecessary command output to prevent
excessive context consumption and oversized provider requests.

### 1. General rules

- Never dump an entire directory listing when a targeted listing is sufficient.
- Never print an entire large JSON, Markdown, log, or source file
  unless explicitly necessary.
- Prefer targeted inspection using `jq`, `rg`, `sed`, `awk`,
  `head`, and `tail`.
- Limit routine command output to approximately 100 lines.
- Prefer concise summaries over raw diagnostic output.
- Do not repeatedly print information already inspected.

### 2. Large command output

Before executing commands that may produce large output:

1. Estimate the expected output size.
2. Narrow the search scope.
3. Add line limits where appropriate.
4. Save extensive output to a temporary file instead of
   printing everything into the conversation.
5. Inspect only the relevant portions.

### 3. Diagnostic output

For large diagnostic operations, report:

- Number of files examined.
- Number of matches.
- Number of errors.
- Relevant file paths.
- A concise summary of findings.

Do not automatically expose every match.

### 4. Tool output discipline

- Never treat truncated output as complete evidence.
- If output is truncated, inspect the omitted region selectively.
- Do not use `head` or `tail` as proof that all entries were inspected.
- Preserve complete diagnostic results on disk when necessary.
- Never delete diagnostic files without authorization.

### 5. Context protection

Before a substantial multi-step operation:

- Review whether previous tool outputs are still necessary.
- Avoid repeating large results in subsequent reasoning.
- Prefer concise evidence summaries.
- Split extensive analysis into smaller, independently verifiable stages.

### 6. Error handling

If the model rejects a request:

1. Do not immediately assume the image caused the failure.
2. Do not immediately repeat the same large request.
3. Determine whether the preceding command generated excessive output.
4. Retry a small text-only operation in a fresh session.
5. Test image input separately.
6. Report the actual error and available evidence.

---

## 3. Step A — Audit actual crop directories

Inspect:

`output/crops/sections/`

`output/crops/components/`

`output/crops/crop_overview.png`

Enumerate all files recursively where appropriate.

Record:

- Filename.
- File type.
- File size.
- Image dimensions.
- Whether the image opens successfully.
- Whether the filename matches a manifest crop ID.

Identify all ten expected section IDs:

- section-01
- section-02
- section-03
- section-04
- section-05
- section-06
- section-07
- section-08
- section-09
- section-10

Determine which files actually exist.

Do not assume that all ten files are missing merely because the previous validator could not find them.

---

## 4. Step B — Audit manifest and path references

Locate the existing:

- Measurements JSON.
- Crop manifest JSON.
- Phase 2 instruction file.
- Crop-generation scripts.
- Validation scripts.
- Visual analysis.
- Component analysis.
- Design tokens.

Inspect all references to:

- `output/crops/`
- `output/reference-analysis/crops/`
- Section crop filenames.
- Component crop filenames.
- Manifest locations.

Determine:

1. Where the canonical manifest actually exists.
2. Which manifest path is referenced by measurements.
3. Which manifest path is used by the validator.
4. Which crop directory is used by the generation scripts.
5. Whether multiple conflicting directory conventions exist.

Do not create another manifest simply to resolve a path discrepancy.

---

## 5. Step C — Establish canonical paths

Prefer the existing project structure:

```text
output/
├── crops/
│   ├── sections/
│   ├── components/
│   └── crop_overview.png
│
└── reference-analysis/
    └── phase-2/
        ├── visual-analysis.md
        ├── design-tokens.json
        ├── component-analysis.json
        └── uncertainties.md
```

Use `output/crops/` as the canonical crop root unless the audit reveals a concrete technical reason not to.

Use the existing authoritative manifest.

Update inconsistent path references in the affected artifacts and scripts.

Important:

- Preserve all crop IDs.
- Preserve existing crop coordinates.
- Preserve existing measurements unless new evidence proves them incorrect.
- Use project-root-relative paths consistently.
- Ensure all consumers resolve paths relative to the same project root.
- Avoid machine-specific absolute paths.

Document every correction.

---

## 6. Step D — Verify section crop integrity

For each expected section crop:

1. Find its corresponding manifest entry.
2. Verify that its image file exists.
3. Open the image.
4. Check that its dimensions match the manifest bounding box.
5. Verify that it corresponds to the correct region of the original screenshot.
6. Check for truncation or incorrect cropping.

Classify each crop as:

- VALID
- MISSING
- CORRUPTED
- DIMENSION_MISMATCH
- MANIFEST_MISMATCH

Produce a table containing all ten section IDs and their verification results.

---

## 7. Step E — Verify component crop integrity

Inspect the component directory and component-related manifest entries.

Determine whether:

- Component crops already exist.
- Component IDs are present in the manifest.
- Component crop paths are valid.
- Their coordinates are grounded in the original screenshot.

Do not classify the absence of component entries as a path error.

If component crops were never defined, report this separately.

Do not invent component crops merely to make validation pass.

---

## 8. Step F — Visual inspection

After resolving paths, actually open and inspect every valid section crop.

Inspect the component crops separately.

Record:

- Layout structure.
- Section boundaries.
- Background and surface distinctions.
- Typography observations.
- Spacing and alignment.
- Borders and corner radii.
- Shadows.
- Component hierarchy.
- Repeated visual patterns.
- Uncertainties.

Clearly distinguish:

- Directly observed properties.
- Measured properties.
- Inferred properties.
- Unconfirmed properties.

Do not claim exact font families, shadow parameters, radii, or interaction states without sufficient evidence.

The inspection report must identify the actual crop IDs inspected.

---

## 9. Step G — Conditional recovery

Only after Steps A–F, determine whether crop recovery is necessary.

### Case 1: All crops exist and are valid

Do not regenerate anything.

Correct the path references, inspect the crops, and continue to final validation.

### Case 2: Some crops are missing or invalid

Regenerate only the affected crops.

Use the existing canonical manifest coordinates and the original screenshot.

Preserve valid existing crops.

### Case 3: All ten section crops are missing

Regenerate all ten section crops using their existing manifest coordinates.

### Case 4: Manifest coordinates or component definitions are genuinely missing

Do not fabricate them.

Identify the missing information and document the required recovery separately.

All regenerated crops must pass the same integrity checks as existing crops.

---

## 10. Step H — Reconcile Phase 2 analysis

Review:

- `visual-analysis.md`
- `design-tokens.json`
- `component-analysis.json`
- `uncertainties.md`

Update findings only when visual evidence justifies changes.

Pay particular attention to:

1. Whole-page contour versus actual component surfaces.
2. Page background versus section backgrounds.
3. Nested cards and component surfaces.
4. Typography candidates contaminated by illustrations.
5. Unsupported measurements.
6. Missing evidence references.

Do not automatically change design tokens simply because the crop paths have been corrected.

---

## 11. Step I — Final validation

Run two independent validation levels.

### Structural validation

Verify:

- All manifest references resolve.
- All referenced image files exist.
- All image dimensions match recorded bounds.
- JSON files parse.
- Paths are consistent.
- Crop IDs are unique.
- Original screenshot hash is unchanged.

### Evidence validation

Verify:

- Every section crop has actually been opened and inspected.
- Every relevant component crop has actually been opened and inspected.
- Inspection records reference valid crop IDs.
- Visual observations are grounded in the original screenshot.
- Uncertainties remain documented.
- No unsupported design properties have been introduced.

A file-existence check must never count as visual inspection.

---

## 12. Required reports

Create:

`output/reference-analysis/phase-2-reconciliation/`

With:

1. `crop-directory-audit.md`
2. `manifest-path-audit.md`
3. `path-reconciliation-report.md`
4. `crop-integrity-report.md`
5. `visual-inspection-report.md`
6. `final-validation.md`

Preserve existing Phase 2 deliverables and update them only when justified.

---

## 13. Final completion criteria

Phase 2 can be marked COMPLETE only when:

- Canonical paths are established.
- All ten section crops exist and are valid.
- All ten section crops are visually inspected.
- Relevant component crops are inspected.
- Manifest inconsistencies are resolved.
- Visual analysis is reconciled against actual evidence.
- Structural validation passes.
- Evidence validation passes.
- Original screenshot remains unchanged.

If any condition remains unsatisfied, report:

`PHASE 2: INCOMPLETE`

Do not report completion based solely on successful JSON parsing or corrected file paths.

At the end, provide:

- Root cause of the original failure.
- Number of existing crops recovered.
- Number of crops regenerated.
- Number of section crops inspected.
- Number of component crops inspected.
- Path inconsistencies corrected.
- Artifacts modified.
- Remaining uncertainties.
- Final validation results.

Do not proceed to Phase 3 automatically.
