# Manifest and path audit

## Located artifacts and consumers

- Measurements: `output/reference-analysis/measurements.json` (embedded manifest plus section candidate copies).
- Existing authoritative standalone manifest: `output/reference-analysis/crop_manifest.json`. No second authoritative manifest created.
- Source: `references/reference.png`; previous manifest source/reference file used only basename `reference.png`.
- Actual crop root: `output/crops/`; ten section images, empty components directory, one overview.
- Phase 2 instructions: `prompts/phase-2-vision-crops.md`, `prompts/phase-2_newer.md`, `prompts/phase-2-vision-analysis-merged.md`; current reconciliation contract: `prompts/phase-2-recon.md`.
- Generator: `design_extract.py`, wrapper `run_extract.sh`; original generator writes its manifest inside the supplied crop directory. README followed that convention.
- Consumer/ID validator: `assemble_specs.py`; previously its fallback resolved the recorded manifest path against the measurements parent, producing a doubled prefix for project-root-relative paths. Embedded manifest normally masked that fallback defect.
- No standalone prior Phase 2 validation script or prior validation log was found in project scripts. Prior deliverables themselves explicitly document the incorrect expected base `output/reference-analysis/crops/`; a claim about an unavailable validator's implementation cannot be independently verified.
- Existing analysis: `output/reference-analysis/phase-2/{visual-analysis.md,component-analysis.json,design-tokens.json,uncertainties.md}`.

## Conflicts established before modification

1. All ten real images are in `output/crops/sections/`, while newer/merged instructions and prior analysis expected `output/reference-analysis/crops/sections/`.
2. Measurements recorded `output/crops/crop_manifest.json`, a nonexistent file; the standalone canonical manifest already existed in `output/reference-analysis/` and agreed with the embedded data.
3. Manifest `sections/...` paths had no explicit base and `reference.png` did not identify the actual source directory.
4. Older prompt and README used full-page/basename or crop-local manifest conventions; wrapper wrote measurements directly under output.
5. Assembler manifest fallback used measurements-directory-relative paths instead of a shared project root.

Component files and definitions are absent independently of these conflicts. No component path error or generation defect is inferred. The snapshot does not prove why the standalone manifest was placed in reference-analysis originally; historical relocation/configuration is unknown.

All initial contents and hashes are retained in `audit-baseline.json` and `originals/` (archival copies, not additional live manifests).
