#!/usr/bin/env python3
"""Compare a reference UI screenshot with a rendered implementation.

Creates quantitative metrics and visual diagnostics. Screenshots should be captured
at the same viewport, DPR, scroll position, browser zoom, and page state.
"""
import argparse
import json
from pathlib import Path

import cv2
import numpy as np
from PIL import Image

try:
    from skimage.metrics import structural_similarity
except Exception:  # optional dependency
    structural_similarity = None


def load_rgb(path):
    im = Image.open(path).convert("RGB")
    return np.asarray(im, dtype=np.uint8)


def edge_f1(a, b, tolerance=2):
    ga = cv2.cvtColor(a, cv2.COLOR_RGB2GRAY)
    gb = cv2.cvtColor(b, cv2.COLOR_RGB2GRAY)
    ea = cv2.Canny(ga, 80, 160) > 0
    eb = cv2.Canny(gb, 80, 160) > 0
    if not ea.any() and not eb.any():
        return 1.0, 1.0, 1.0
    if not ea.any() or not eb.any():
        return 0.0, 0.0, 0.0
    kernel = cv2.getStructuringElement(cv2.MORPH_ELLIPSE,
                                       (2*tolerance+1, 2*tolerance+1))
    da = cv2.dilate(ea.astype(np.uint8), kernel) > 0
    db = cv2.dilate(eb.astype(np.uint8), kernel) > 0
    precision = float((eb & da).sum() / max(1, eb.sum()))
    recall = float((ea & db).sum() / max(1, ea.sum()))
    f1 = 2*precision*recall/max(1e-12, precision+recall)
    return precision, recall, f1


def main():
    p = argparse.ArgumentParser(description=__doc__)
    p.add_argument("reference", help="Original target screenshot")
    p.add_argument("rendered", help="Screenshot of the implemented page")
    p.add_argument("--out-dir", default="comparison", help="Output directory")
    p.add_argument("--resize-rendered", action="store_true",
                   help="Resize rendered image to reference dimensions (not recommended for final scoring)")
    p.add_argument("--mask", default=None,
                   help="Optional grayscale mask: white pixels are compared, black pixels ignored")
    p.add_argument("--diff-threshold", type=int, default=24,
                   help="Per-channel absolute difference threshold for changed-pixel ratio")
    p.add_argument("--edge-tolerance", type=int, default=2,
                   help="Pixel tolerance for edge matching")
    args = p.parse_args()

    ref = load_rgb(args.reference)
    got = load_rgb(args.rendered)
    rh, rw = ref.shape[:2]
    gh, gw = got.shape[:2]
    resized = False
    if (rh, rw) != (gh, gw):
        if not args.resize_rendered:
            raise SystemExit(
                f"Image dimensions differ: reference={rw}x{rh}, rendered={gw}x{gh}. "
                "Capture at the same viewport/DPR or explicitly pass --resize-rendered."
            )
        got = np.asarray(Image.fromarray(got).resize((rw, rh), Image.Resampling.LANCZOS))
        resized = True

    out = Path(args.out_dir)
    out.mkdir(parents=True, exist_ok=True)
    absdiff = np.abs(ref.astype(np.int16) - got.astype(np.int16)).astype(np.uint8)
    pixel_error = absdiff.astype(np.float32)
    include = np.ones((rh, rw), dtype=bool)
    if args.mask:
        mask = np.asarray(Image.open(args.mask).convert("L"))
        if mask.shape != (rh, rw):
            raise SystemExit(f"Mask dimensions {mask.shape[1]}x{mask.shape[0]} do not match screenshot {rw}x{rh}")
        include = mask > 0
        if not include.any():
            raise SystemExit("Mask excludes every pixel")

    selected = pixel_error[include]
    mae = float(selected.mean())
    rmse = float(np.sqrt(np.mean(selected ** 2)))
    mse_255 = float(np.mean((selected / 255.0) ** 2))
    psnr = float("inf") if mse_255 == 0 else float(10*np.log10(1.0/mse_255))
    changed = np.any(absdiff > args.diff_threshold, axis=2) & include
    changed_ratio = float(changed.sum() / include.sum())

    ssim = None
    if structural_similarity is not None:
        ssim_value, ssim_map = structural_similarity(
            ref, got, channel_axis=2, data_range=255, full=True
        )
        # skimage returns a per-channel map for color input; average channels first.
        if ssim_map.ndim == 3:
            ssim_map = ssim_map.mean(axis=2)
        ssim = float(ssim_map[include].mean())

    ep, er, ef1 = edge_f1(ref, got, max(0, args.edge_tolerance))
    metrics = {
        "schema_version": "1.0",
        "reference": {"file": str(Path(args.reference)), "width": rw, "height": rh},
        "rendered": {"file": str(Path(args.rendered)), "original_width": gw,
                     "original_height": gh, "resized_to_reference": resized},
        "comparison": {
            "compared_pixels": int(include.sum()),
            "mask_applied": bool(args.mask),
            "mae_0_255": round(mae, 4),
            "rmse_0_255": round(rmse, 4),
            "psnr_db": None if not np.isfinite(psnr) else round(psnr, 4),
            "ssim": round(ssim, 6) if ssim is not None else None,
            "changed_pixel_ratio": round(changed_ratio, 6),
            "changed_pixel_threshold_per_channel": args.diff_threshold,
            "edge_precision": round(ep, 6),
            "edge_recall": round(er, 6),
            "edge_f1": round(ef1, 6),
            "edge_tolerance_px": args.edge_tolerance
        },
        "interpretation": [
            "Lower MAE/RMSE and changed-pixel ratio are better.",
            "Higher SSIM and edge F1 are better.",
            "These are diagnostic metrics, not a universal perceptual quality score.",
            "Text anti-aliasing, font rendering, dynamic content, and tiny capture shifts can affect pixel metrics.",
            "A perfect pixel match has infinite PSNR; psnr_db is null in JSON for that case."
        ]
    }
    (out / "comparison.json").write_text(json.dumps(metrics, indent=2) + "\n", encoding="utf-8")

    # Diff image: amplify differences for inspection; masked-out pixels are neutral gray.
    diff_vis = np.clip(absdiff.astype(np.float32) * 3.0, 0, 255).astype(np.uint8)
    diff_vis[~include] = 96
    Image.fromarray(diff_vis).save(out / "diff_amplified.png")

    # Blend reference and render; misaligned edges appear doubled.
    blend = cv2.addWeighted(ref, 0.5, got, 0.5, 0)
    Image.fromarray(blend).save(out / "overlay_50_50.png")

    # Heatmap of mean channel error.
    err = absdiff.mean(axis=2).astype(np.uint8)
    heat = cv2.applyColorMap(err, cv2.COLORMAP_JET)
    heat = cv2.cvtColor(heat, cv2.COLOR_BGR2RGB)
    heat[~include] = (96, 96, 96)
    Image.fromarray(heat).save(out / "error_heatmap.png")

    # Side-by-side visual reference.
    canvas = Image.new("RGB", (rw*2, rh), "white")
    canvas.paste(Image.fromarray(ref), (0, 0))
    canvas.paste(Image.fromarray(got), (rw, 0))
    canvas.save(out / "side_by_side.png", optimize=True)

    print(f"Wrote comparison report to {out}")
    print(f"MAE={mae:.3f} | RMSE={rmse:.3f} | SSIM={ssim if ssim is not None else 'n/a'} | changed={changed_ratio:.1%} | edge-F1={ef1:.3f}")


if __name__ == "__main__":
    main()
