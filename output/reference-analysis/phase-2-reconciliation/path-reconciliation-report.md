# Path reconciliation report

## Canonical contract

- Original screenshot: `references/reference.png`.
- Existing authoritative manifest: `output/reference-analysis/crop_manifest.json`.
- Images: `output/crops/sections/`, `output/crops/components/`, `output/crops/crop_overview.png`.
- Analysis: `output/reference-analysis/phase-2/`.
- Every manifest `source`/crop `file` and measurements manifest reference is project-root-relative. `path_base: project_root` and `crop_root: output/crops` make this explicit.
- Python consumers resolve relative artifact paths using `artifact_paths.PROJECT_ROOT`, derived from the project script location, not caller cwd. The wrapper changes to the same root. No machine-specific absolute paths are stored.

## Corrections, exhaustively grouped by artifact

| Artifact | Correction |
|---|---|
| crop_manifest.json | Explicit source and 11 file paths; added base/root metadata. Kept same file, IDs, types, bounds and confidence. |
| measurements.json | Fixed crop_manifest_path; synchronized embedded manifest and ten section candidate file paths. All numerical measurements unchanged. |
| artifact_paths.py (new) | Shared root resolver. |
| design_extract.py | Root-relative source/image files, separate canonical manifest destination (`--manifest-path` override), root-stable CLI I/O. Not executed to generate images. |
| run_extract.sh | Root-stable invocation; measurements/manifest in reference-analysis, images in output/crops; custom output root forwarded to manifest destination. Not executed. |
| assemble_specs.py | Measurements/analysis/output and manifest fallback use shared project root. No layout spec generated. |
| README.md | Documented canonical paths and corrected manifest/measurements examples. |
| phase-2-vision-crops.md | Corrected screenshot, measurements, manifest and image inputs; explicit root convention. |
| phase-2_newer.md; phase-2-vision-analysis-merged.md | Replaced incorrect reference-analysis/crops base with output/crops. |
| phase-2/visual-analysis.md | Removed false missing-crop status and wrong base, linked actual inspection, resolved MC-01. Existing qualitative observations supported by crop review. |
| phase-2/component-analysis.json | Ten valid/inspected sections, updated evidence sources and counts, no missing files, resolved MC-01. No exact component bounds added. |
| phase-2/design-tokens.json | Only MC-01 path-conflict metadata resolved; every styling/token value unchanged. |
| phase-2/uncertainties.md | Replaced false missing evidence and path conflict with findings; retained genuine typography, styling, semantics and component-bound uncertainties. |

The reconciliation directory contains the six required reports, baseline/results JSON, reproducible read-only audit/validation scripts, update preparation diagnostics and archival originals. These are evidence records, not a new authoritative manifest. Historical incorrect paths remain only where explicitly described as history, in original snapshots, or in historical `recorded_value` fields.

## Recovery decision after audit and visual review

Case 1 applies: all ten crops already valid. **Existing section crops recovered by path reconciliation: 10. Regenerated: 0. Component crops: 0 defined / 0 present / 0 inspected.** No images deleted, moved, overwritten or regenerated. Coordinates and numerical measurements were not changed. No Phase 3 work performed.
