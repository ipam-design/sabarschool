#!/usr/bin/env python3
"""Stage-by-stage benchmark for design_extract.py, including crop generation."""
import argparse
import time
from pathlib import Path

from design_extract import (
    load_rgb, quantize_colors, estimate_background, detect_surfaces,
    detect_text_lines, typography_scale, spacing_metrics, horizontal_regions,
    detect_section_bands, generate_crops
)


def run(label, fn):
    t = time.perf_counter()
    value = fn()
    print(f"{label:30s} {time.perf_counter()-t:8.3f}s")
    return value


def main():
    p = argparse.ArgumentParser(description=__doc__)
    p.add_argument("image")
    p.add_argument("--dpr", type=float, default=1.0)
    p.add_argument("--crop-dir", default="crops_bench")
    p.add_argument("--max-component-crops", type=int, default=30)
    a = p.parse_args()

    img, (w, h) = run("load", lambda: load_rgb(a.image))
    print(f"Image: {w}x{h}; DPR={a.dpr}; pixels={w*h:,}")
    palette = run("palette", lambda: quantize_colors(img))
    bg, perimeter = run("background", lambda: estimate_background(img, palette))
    surfaces = run("surface detection", lambda: detect_surfaces(img, bg, a.dpr))
    lines = run("text line detection", lambda: detect_text_lines(img, a.dpr))
    run("typography scale", lambda: typography_scale(lines))
    run("spacing", lambda: spacing_metrics(surfaces, a.dpr))
    run("horizontal regions", lambda: horizontal_regions(img, a.dpr))
    sections = run("section crop planning", lambda: detect_section_bands(img, a.dpr))
    manifest, manifest_path = run(
        "write section/component crops",
        lambda: generate_crops(img, a.image, surfaces, a.dpr, a.crop_dir,
                               max_component_crops=a.max_component_crops)
    )
    print(f"Detected {len(surfaces)} surface candidates, {len(lines)} text-line candidates.")
    print(f"Generated {len(sections)} section candidates and "
          f"{sum(c['type']=='component_candidate' for c in manifest['crops'])} component crops.")
    print(f"Manifest: {manifest_path}")


if __name__ == "__main__":
    main()
