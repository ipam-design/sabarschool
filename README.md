# UI Screenshot Reverse-Engineering — Crop-Enabled Extractor

This package extends the previous `design_extract_v2.py` measurement pipeline with automatic section/component crops and a crop manifest.

## Canonical artifact paths

All artifact paths are relative to this project root, regardless of caller working directory.
The authoritative manifest is `output/reference-analysis/crop_manifest.json`; crop images live under `output/crops/`. Manifest `source` and crop `file` fields are project-root-relative. The original screenshot is `references/reference.png`. The reconciliation did not rerun extraction or alter images.

## Install

```bash
python -m pip install numpy pillow opencv-python
```

## Run

```bash
python design_extract.py reference.png \
  --dpr 1 \
  --out output/reference-analysis/measurements.json \
  --crop-dir output/crops \
  --debug-dir output/debug
```

If the screenshot is a 2x device-pixel-ratio capture, use `--dpr 2`. Do not set DPR based only on the image dimensions; use the actual capture/browser scale when known.

## Outputs

```text
output/
├── reference-analysis/
│   ├── measurements.json
│   └── crop_manifest.json
├── crops/
│   ├── crop_overview.png
│   ├── sections/
│   │   ├── section-01.png
│   │   └── ...
│   └── components/
│       ├── surface-01.png
│       └── ...
└── debug/
    ├── detection_overlay.png
    └── surface_*.png
```

- `measurements.json`: measured color, surface, text-line, spacing, and crop summary data.
- `crop_manifest.json`: crop IDs, relative paths, original screenshot bounding boxes, CSS-coordinate equivalents, crop type, parent, and confidence.
- `crop_overview.png`: original screenshot with section candidates (blue) and component candidates (green).
- `sections/`: full-width horizontal bands with modest vertical context padding.
- `components/`: padded surface candidates; these are deliberately unclassified.

## Crop interpretation

Section segmentation uses robust row color/texture/edge signals and whitespace gutters. It is heuristic: a visual boundary is not proof of a DOM section boundary. A section may be split into adjacent crops or several visual regions may be merged. Use the full screenshot to consolidate them.

Component crops are generated from detected rectangular surface candidates. They can include cards, panels, buttons, image containers, or false positives. A VLM or human must classify them. Small text-only controls and transparent/shadow-only elements may not be detected.

See `prompts/phase-2-vision-crops.md` for the recommended VLM input order and output contract.

## Benchmark

```bash
python bench.py reference.png --dpr 1 --crop-dir output/crops_bench
```

## Limitations

A raster screenshot cannot reveal the original DOM, CSS declarations, exact font family, hidden interaction states, or responsive rules. Treat all inferred properties as hypotheses and preserve measured evidence separately from semantic interpretation.

## Extended pipeline: measurements, design tokens, layout, visual validation

The extractor now emits `measurements.json` schema `3.0`. It keeps source metadata,
coordinate conventions, measurement-authority notes, pixel evidence, and the crop
manifest together. This is the bridge passed to the Vision Model; geometry and HEX
samples must not be silently replaced by VLM estimates.

Keep these deliverables separate:

| Artifact | Responsibility | Produced by |
|---|---|---|
| `measurements.json` | Pixel evidence, dimensions, candidate geometry, DPR and crop mapping | Python extractor |
| `design_analysis.json` | Semantic section/component roles, inferred font/style observations, confidence and conflicts | VLM |
| `layout-spec.json` | Page-specific section/component names linked to measured bounding boxes | `assemble_specs.py` |
| `DESIGN.md` | Reusable design tokens and design rationale; no one-off x/y geometry | VLM/agent, guided by `prompts/phase-3-design-system.md` |
| `theme.css` | Exported tokens, if supported by installed design.md CLI | design.md CLI |
| `comparison/` | Render-vs-reference metrics and diagnostic images | `compare_screenshots.py` |

### 1. Extract measurements and crops

```bash
python design_extract.py reference.png --dpr 1 \
  --out output/reference-analysis/measurements.json \
  --crop-dir output/crops \
  --debug-dir output/debug
```

### 2. Run the VLM

Give the VLM the full screenshot, `output/reference-analysis/measurements.json`,
`output/reference-analysis/crop_manifest.json`, and the relevant section/component crops.
Use `prompts/phase-2-vision-crops.md`. Save its JSON response as
`output/design_analysis.json`.

### 3. Assemble page-specific layout geometry

```bash
python assemble_specs.py \
  --measurements output/reference-analysis/measurements.json \
  --analysis output/design_analysis.json \
  --out output/layout-spec.json
```

`layout-spec.json` carries semantic labels from the VLM but obtains all bounding
boxes from Python's crop manifest. `DESIGN.md` is generated separately and contains
reusable visual tokens, not page-specific component coordinates.

### 4. Lint and export DESIGN.md

```bash
npx -y @google/design.md lint output/DESIGN.md
npx -y @google/design.md export --format css-tailwind output/DESIGN.md > output/theme.css
```

Check the installed CLI's help/version if its alpha command syntax differs. Linting
is not screenshot-fidelity validation.

### 5. Compare the frontend render to the original

Capture the implemented page at the same viewport, DPR, zoom, scroll position, and
content state as the reference. Then run:

```bash
python compare_screenshots.py reference.png output/rendered.png \
  --out-dir output/comparison
```

The script writes `comparison.json`, `side_by_side.png`, `overlay_50_50.png`,
`diff_amplified.png`, and `error_heatmap.png`. It reports MAE, RMSE, PSNR, SSIM
(if scikit-image is installed), changed-pixel ratio, and edge F1. Treat these as
diagnostics, not a single absolute quality score. Avoid resizing screenshots for
final scoring; match capture dimensions instead.

Install optional SSIM support with:

```bash
python -m pip install scikit-image
```
