# Phase 5 — Frontend Screenshot Comparison

## Capture requirements

Capture the implemented page at the same:

- viewport width and height,
- device pixel ratio,
- browser zoom,
- scroll position,
- font-loading state,
- content/data state,
- animation state (disable or freeze animations).

Use the original screenshot as `reference.png` and the implementation capture as `rendered.png`.

## Compare

```bash
python compare_screenshots.py reference.png rendered.png --out-dir comparison
```

If dimensions differ, first fix the capture setup. `--resize-rendered` exists for exploratory diagnosis only and should not be used for final scoring.

Outputs:

- `comparison.json`: MAE, RMSE, PSNR, SSIM (when scikit-image is installed), changed-pixel ratio, edge precision/recall/F1.
- `side_by_side.png`: original and rendered screenshots.
- `overlay_50_50.png`: alignment/geometry differences appear as doubled edges.
- `diff_amplified.png`: amplified per-pixel differences.
- `error_heatmap.png`: spatial distribution of error.

## Iteration order

1. Fix global viewport and container geometry.
2. Fix section heights, widths, and alignment.
3. Fix large surface/background colors and imagery.
4. Fix typography and line wrapping.
5. Fix component dimensions, padding, radii, borders, and shadows.
6. Fix small icon and micro-spacing differences.

Do not optimize only for a single scalar score. Inspect the overlay and heatmap. Pixel metrics are sensitive to font rasterization, antialiasing, dynamic content, and tiny capture shifts. Use a mask for known dynamic regions when needed, and document the mask.
