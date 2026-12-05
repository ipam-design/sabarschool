#!/usr/bin/env python3
"""
Screenshot -> evidence-based UI measurements and automatic crop manifest (v3).

Measures raster evidence and emits CSS-oriented estimates:
  - palette: dominant colors and approximate roles
  - surfaces: rectangular/card-like regions with bounds, fill, border and radius hints
  - typography: text-line candidates and approximate ink-height/font-size scale
  - spacing: repeated whitespace gaps and distances between detected surfaces
  - regions: horizontal page bands
  - css_tokens: compact token suggestions for implementation

A screenshot does NOT contain the original CSS. Results are estimates, not exact
source styles. Review the debug overlay and crops before treating suggestions
as authoritative.

Dependencies:
  pip install numpy pillow opencv-python

Usage:
  python design_extract.py screenshot.png --dpr 1 --out measurements.json \
      --crop-dir crops --debug-dir debug
"""
import argparse
import json
import os
from collections import Counter
from pathlib import Path
from artifact_paths import project_path, project_relative

import cv2
import numpy as np
from PIL import Image


def load_rgb(path):
    im = Image.open(path).convert("RGB")
    return np.asarray(im, dtype=np.uint8), im.size


def hexs(rgb):
    a = np.clip(np.asarray(rgb, dtype=float), 0, 255)
    return "#{:02X}{:02X}{:02X}".format(*np.rint(a).astype(int))


def rgb_to_lab(rgb):
    arr = np.asarray(rgb, dtype=np.uint8).reshape(-1, 1, 3)
    return cv2.cvtColor(arr, cv2.COLOR_RGB2LAB).reshape(-1, 3).astype(float)


def rgb_dist(a, b):
    return float(np.linalg.norm(rgb_to_lab(np.array(a))[0] -
                                rgb_to_lab(np.array(b))[0]))


def quantize_colors(img, max_colors=32, sample_limit=500_000):
    h, w = img.shape[:2]
    step = max(1, int(np.ceil(np.sqrt(h * w / sample_limit))))
    sample = img[::step, ::step]
    # OpenCV k-means is deterministic enough with fixed seed; samples are capped.
    pixels = sample.reshape(-1, 3).astype(np.float32)
    if len(pixels) > sample_limit:
        rng = np.random.default_rng(7)
        pixels = pixels[rng.choice(len(pixels), sample_limit, replace=False)]
    unique = np.unique(pixels.astype(np.uint8), axis=0)
    k = min(max_colors, len(unique))
    if k == 1:
        centers = unique.astype(float)
        labels = np.zeros(len(pixels), dtype=int)
    else:
        cv2.setRNGSeed(7)
        criteria = (cv2.TERM_CRITERIA_EPS + cv2.TERM_CRITERIA_MAX_ITER, 35, 0.5)
        _, labels, centers = cv2.kmeans(
            pixels, k, None, criteria, 2, cv2.KMEANS_PP_CENTERS
        )
        labels = labels.ravel()
    counts = np.bincount(labels, minlength=len(centers))
    order = np.argsort(counts)[::-1]
    out = []
    for idx in order:
        if counts[idx] == 0:
            continue
        c = np.clip(centers[idx], 0, 255)
        lum = float(0.2126*c[0] + 0.7152*c[1] + 0.0722*c[2])
        chroma = float(np.max(c) - np.min(c))
        if lum > 225 and chroma < 22:
            role = "light_surface_or_background"
        elif lum < 55 and chroma < 35:
            role = "dark_ink_or_surface"
        elif lum < 145 and chroma < 28:
            role = "neutral_border_or_text"
        else:
            role = "accent_or_colored_surface"
        out.append({
            "hex": hexs(c),
            "share": round(float(counts[idx] / counts.sum()), 4),
            "luminance": round(lum, 1),
            "chroma": round(chroma, 1),
            "suggested_role": role
        })
    return out


def estimate_background(img, palette):
    # Use image perimeter as a stronger page-background signal than palette rank.
    h, w = img.shape[:2]
    t = max(2, min(12, int(min(h, w) * 0.01)))
    border = np.concatenate([
        img[:t].reshape(-1, 3), img[-t:].reshape(-1, 3),
        img[:, :t].reshape(-1, 3), img[:, -t:].reshape(-1, 3)
    ])
    med = np.median(border, axis=0)
    # Snap to nearest palette entry in Lab.
    best = min(palette, key=lambda p: rgb_dist(
        med, [int(p["hex"][i:i+2], 16) for i in (1, 3, 5)]
    ))
    return best["hex"], hexs(med)


def build_foreground_mask(img, bg_hex, threshold=18):
    bg = np.array([int(bg_hex[i:i+2], 16) for i in (1, 3, 5)], dtype=np.uint8)
    lab_img = cv2.cvtColor(img, cv2.COLOR_RGB2LAB)
    lab_bg = cv2.cvtColor(bg.reshape(1, 1, 3), cv2.COLOR_RGB2LAB)[0, 0]
    dist = np.linalg.norm(lab_img.astype(np.float32) -
                          lab_bg.astype(np.float32), axis=2)
    return (dist > threshold).astype(np.uint8) * 255


def detect_surfaces(img, bg_hex, dpr, max_surfaces=60):
    """
    Detect large filled/outlined rectangular regions by morphology + contours.
    Text and images can merge into candidates; each candidate includes confidence
    signals and should be checked in the debug overlay.
    """
    h, w = img.shape[:2]
    mask = build_foreground_mask(img, bg_hex, threshold=16)
    # Close small text gaps while preserving larger gutters.
    kx = max(3, int(round(12 * dpr)))
    ky = max(3, int(round(8 * dpr)))
    kernel = cv2.getStructuringElement(cv2.MORPH_RECT, (kx, ky))
    merged = cv2.morphologyEx(mask, cv2.MORPH_CLOSE, kernel, iterations=2)
    contours, _ = cv2.findContours(merged, cv2.RETR_EXTERNAL, cv2.CHAIN_APPROX_SIMPLE)
    surfaces = []
    min_area = max(1200 * dpr * dpr, h * w * 0.00035)
    for c in contours:
        x, y, cw, ch = cv2.boundingRect(c)
        area = cw * ch
        if area < min_area or cw < 50*dpr or ch < 28*dpr:
            continue
        if cw > w * 0.985 and ch > h * 0.92:
            continue
        roi = img[y:y+ch, x:x+cw]
        # Estimate dominant interior fill from a central inset, avoiding borders.
        ix, iy = max(1, int(cw*0.18)), max(1, int(ch*0.18))
        inner = roi[iy:max(iy+1, ch-iy), ix:max(ix+1, cw-ix)]
        if inner.size == 0:
            inner = roi
        med = np.median(inner.reshape(-1, 3), axis=0)
        border_band = np.concatenate([
            roi[:max(1, int(2*dpr))].reshape(-1, 3),
            roi[-max(1, int(2*dpr)):].reshape(-1, 3),
            roi[:, :max(1, int(2*dpr))].reshape(-1, 3),
            roi[:, -max(1, int(2*dpr)):].reshape(-1, 3)
        ])
        border_med = np.median(border_band, axis=0)
        # Border likely when perimeter is more uniform and differs from fill.
        border_delta = rgb_dist(border_med, med)
        aspect = cw / max(1, ch)
        fill_std = float(inner.astype(float).std(axis=(0, 1)).mean())
        # Rounded corner proxy: distance from bbox corner to first foreground
        # pixel in a small corner patch. This is meaningful only if page bg is exposed.
        corner = max(3, int(min(cw, ch) * 0.12))
        sub = mask[y:min(y+corner, h), x:min(x+corner, w)]
        ys, xs = np.where(sub > 0)
        radius_px = None
        if len(xs):
            # Estimate diagonal cut-in as minimum x+y occupied near top-left.
            radius_px = float(max(0, (xs + ys).min()))
        area_ratio = area / float(h*w)
        confidence = 0.35
        if 0.02 <= aspect <= 12:
            confidence += 0.15
        if fill_std < 38:
            confidence += 0.2
        if border_delta > 4:
            confidence += 0.1
        if cw < w*0.95 and ch < h*0.9:
            confidence += 0.1
        surfaces.append({
            "bbox_px": [int(x), int(y), int(x+cw), int(y+ch)],
            "bbox_css_px": [round(x/dpr,1), round(y/dpr,1),
                            round((x+cw)/dpr,1), round((y+ch)/dpr,1)],
            "size_css_px": [round(cw/dpr,1), round(ch/dpr,1)],
            "area_share": round(area_ratio, 4),
            "aspect_ratio": round(aspect, 2),
            "fill_color_median": hexs(med),
            "perimeter_color_median": hexs(border_med),
            "perimeter_fill_deltaE_approx": round(border_delta, 1),
            "fill_variation": round(fill_std, 1),
            "corner_cut_in_proxy_css_px": round(radius_px/dpr,1) if radius_px is not None else None,
            "confidence": round(min(confidence, 0.95), 2),
            "note": "candidate surface; confirm this contour is a card/container"
        })
    # Keep larger candidates and suppress near-duplicate nested rectangles.
    surfaces.sort(key=lambda s: (s["confidence"], s["area_share"]), reverse=True)
    kept = []
    for s in surfaces:
        x1,y1,x2,y2 = s["bbox_px"]
        duplicate = False
        for k in kept:
            a1,b1,a2,b2 = k["bbox_px"]
            inter_w = max(0, min(x2,a2)-max(x1,a1))
            inter_h = max(0, min(y2,b2)-max(y1,b1))
            inter = inter_w*inter_h
            smaller = min((x2-x1)*(y2-y1), (a2-a1)*(b2-b1))
            if smaller and inter/smaller > 0.88:
                duplicate = True
                break
        if not duplicate:
            kept.append(s)
        if len(kept) >= max_surfaces:
            break
    return kept


def detect_text_lines(img, dpr):
    """
    Connected-component based line candidates. Components are grouped by vertical
    center. This excludes many photographic regions but icons may still be detected.
    """
    gray = cv2.cvtColor(img, cv2.COLOR_RGB2GRAY)
    # Adaptive threshold works across light/dark UI areas.
    th = cv2.adaptiveThreshold(gray, 255, cv2.ADAPTIVE_THRESH_GAUSSIAN_C,
                               cv2.THRESH_BINARY_INV, 31, 11)
    # Remove tiny isolated specks; retain glyph-sized components.
    n, labels, stats, centroids = cv2.connectedComponentsWithStats(th, 8)
    comps = []
    for i in range(1, n):
        x,y,w,h,area = stats[i]
        if area < max(3, int(2*dpr*dpr)) or h > 100*dpr or w > 120*dpr:
            continue
        if h < max(2, int(3*dpr)):
            continue
        comps.append((int(x),int(y),int(w),int(h),int(area),float(centroids[i][1])))
    comps.sort(key=lambda a: a[5])
    lines = []
    for comp in comps:
        x,y,w,h,area,cy = comp
        # Group by center-y with tolerance based on DPR.
        target = None
        for line in reversed(lines[-8:]):
            if abs(cy - line["center_y"]) <= max(3*dpr, 0.42*line["median_h"]):
                target = line
                break
        if target is None:
            lines.append({"components":[comp], "center_y":cy, "median_h":h})
        else:
            target["components"].append(comp)
            target["center_y"] = float(np.mean([c[5] for c in target["components"]]))
            target["median_h"] = float(np.median([c[3] for c in target["components"]]))
    out = []
    for line in lines:
        cs = line["components"]
        x0 = min(c[0] for c in cs); y0 = min(c[1] for c in cs)
        x1 = max(c[0]+c[2] for c in cs); y1 = max(c[1]+c[3] for c in cs)
        width, height = x1-x0, y1-y0
        # Exclude very short icon-like groups and huge image-like groups.
        if width < 10*dpr or width > img.shape[1]*0.92 or height > 70*dpr:
            continue
        out.append({
            "bbox_px":[x0,y0,x1,y1],
            "bbox_css_px":[round(x0/dpr,1),round(y0/dpr,1),
                           round(x1/dpr,1),round(y1/dpr,1)],
            "ink_height_css_px":round(height/dpr,1),
            "estimated_font_size_css_px":round(height/dpr/0.72,1),
            "component_count":len(cs),
            "confidence": "low" if len(cs)<3 else ("medium" if len(cs)<7 else "higher")
        })
    out.sort(key=lambda x: (x["bbox_px"][1], x["bbox_px"][0]))
    return out[:250]


def typography_scale(text_lines):
    vals = [x["estimated_font_size_css_px"] for x in text_lines
            if x["component_count"] >= 3 and 7 <= x["estimated_font_size_css_px"] <= 64]
    if not vals:
        return {"status":"no_confident_text", "suggested_sizes_css_px":[]}
    # Cluster to 2px buckets; not semantic heading/body classification.
    buckets = Counter(int(round(v/2)*2) for v in vals)
    return {
        "status":"heuristic",
        "suggested_sizes_css_px":[
            {"px":k,"observations":v} for k,v in buckets.most_common(12)
        ],
        "caveat":"Ink bounds estimate font size only approximately; glyph typeface, weight and antialiasing affect the result."
    }


def spacing_metrics(surfaces, dpr):
    # Gaps between non-overlapping candidate surface boxes on same row/column.
    boxes = [s["bbox_px"] for s in surfaces if s["confidence"] >= 0.55]
    horizontal, vertical = [], []
    for i,a in enumerate(boxes):
        ax1,ay1,ax2,ay2 = a
        for b in boxes[i+1:]:
            bx1,by1,bx2,by2 = b
            overlap_y = max(0,min(ay2,by2)-max(ay1,by1))
            overlap_x = max(0,min(ax2,bx2)-max(ax1,bx1))
            if overlap_y > 0.35*min(ay2-ay1,by2-by1):
                gap = max(bx1-ax2, ax1-bx2)
                if 0 < gap < 500*dpr:
                    horizontal.append(round(gap/dpr,1))
            if overlap_x > 0.35*min(ax2-ax1,bx2-bx1):
                gap = max(by1-ay2, ay1-by2)
                if 0 < gap < 500*dpr:
                    vertical.append(round(gap/dpr,1))
    def summarize(vals):
        if not vals:
            return {"observations":0,"common_gaps_css_px":[]}
        c = Counter(int(round(v)) for v in vals)
        return {"observations":len(vals),
                "median_css_px":round(float(np.median(vals)),1),
                "common_gaps_css_px":[{"px":k,"count":n} for k,n in c.most_common(10)]}
    return {
        "between_candidate_surfaces": {
            "horizontal":summarize(horizontal),
            "vertical":summarize(vertical)
        },
        "caveat":"Only gaps between detected candidate surfaces; this does not directly measure CSS padding or margins."
    }


def horizontal_regions(img, dpr):
    gray = cv2.cvtColor(img, cv2.COLOR_RGB2GRAY)
    row_activity = np.var(gray.astype(np.float32), axis=1)
    smooth = np.convolve(row_activity, np.ones(max(5,int(6*dpr))) /
                         max(5,int(6*dpr)), mode="same")
    threshold = max(4.0, float(np.percentile(smooth,35))*0.5)
    active = smooth > threshold
    # Compress active rows into broad regions.
    regions=[]; start=None
    for y,val in enumerate(np.r_[active,False]):
        if val and start is None: start=y
        elif not val and start is not None:
            if y-start >= 8*dpr:
                regions.append({"y_css_px":round(start/dpr,1),
                                "height_css_px":round((y-start)/dpr,1)})
            start=None
    return regions[:30]


def build_css_tokens(palette, surfaces, text_lines, spacing, bg_hex):
    # Avoid asserting exact values; produce candidates with evidence.
    accent = [p for p in palette if p["suggested_role"] == "accent_or_colored_surface"]
    ink = [p for p in palette if p["suggested_role"] in ("dark_ink_or_surface","neutral_border_or_text")]
    fills = Counter(s["fill_color_median"] for s in surfaces if s["confidence"] >= 0.55)
    radii = [s["corner_cut_in_proxy_css_px"] for s in surfaces
             if s["corner_cut_in_proxy_css_px"] is not None and
             2 <= s["corner_cut_in_proxy_css_px"] <= 40 and s["confidence"] >= 0.6]
    sizes = typography_scale(text_lines)["suggested_sizes_css_px"]
    common_radii = Counter(int(round(r/2)*2) for r in radii)
    return {
        "color":{
            "background_candidate":bg_hex,
            "accent_candidates":[p["hex"] for p in accent[:6]],
            "ink_candidates":[p["hex"] for p in ink[:6]],
            "frequent_surface_fills":[{"hex":c,"count":n} for c,n in fills.most_common(8)]
        },
        "typography":{
            "font_size_candidates_css_px":[x["px"] for x in sizes[:8]],
            "font_family":"not inferable from pixels alone",
            "font_weight":"not reliably inferable from pixels alone"
        },
        "radius":{
            "candidate_values_css_px":[{"px":k,"observations":v}
                                       for k,v in common_radii.most_common(6)],
            "confidence":"low_to_medium; validate individual card crops"
        },
        "spacing":{
            "horizontal_gap_candidates":spacing["between_candidate_surfaces"]["horizontal"]["common_gaps_css_px"][:6],
            "vertical_gap_candidates":spacing["between_candidate_surfaces"]["vertical"]["common_gaps_css_px"][:6]
        }
    }


def save_debug(img, surfaces, text_lines, out_dir):
    os.makedirs(out_dir, exist_ok=True)
    overlay = img.copy()
    for i,s in enumerate(surfaces):
        x1,y1,x2,y2=s["bbox_px"]
        cv2.rectangle(overlay,(x1,y1),(x2,y2),(255,80,20),2)
        cv2.putText(overlay,f"S{i}:{s['confidence']}",(x1,max(15,y1-5)),
                    cv2.FONT_HERSHEY_SIMPLEX,0.45,(255,80,20),1,cv2.LINE_AA)
    for i,t in enumerate(text_lines):
        x1,y1,x2,y2=t["bbox_px"]
        cv2.rectangle(overlay,(x1,y1),(x2,y2),(30,180,60),1)
    Image.fromarray(overlay).save(os.path.join(out_dir,"detection_overlay.png"))
    # Save crops for the largest candidate surfaces.
    for i,s in enumerate(surfaces[:20]):
        x1,y1,x2,y2=s["bbox_px"]
        Image.fromarray(img[y1:y2,x1:x2]).save(
            os.path.join(out_dir,f"surface_{i:02d}.png"))



# ---------------------------------------------------------------- crop planning

def _smooth_1d(values, radius):
    radius = max(1, int(radius))
    kernel = np.ones(radius * 2 + 1, dtype=np.float32)
    kernel /= kernel.sum()
    return np.convolve(np.asarray(values, dtype=np.float32), kernel, mode="same")


def _normalize_signal(values):
    values = np.asarray(values, dtype=np.float32)
    med = float(np.median(values))
    mad = float(np.median(np.abs(values - med)))
    scale = max(1.0, 1.4826 * mad)
    return (values - med) / scale


def detect_section_bands(img, dpr=1.0, min_section_css=90,
                         max_sections=12, padding_css=12):
    """Find broad horizontal page bands using row appearance transitions.

    These are unlabeled crop candidates, not guaranteed DOM sections. The
    algorithm combines color, texture and edge-density transitions with long
    low-activity gutters. Semantic names (hero, feature, footer...) belong to
    the VLM pass.
    """
    h, w = img.shape[:2]
    if h < 2:
        return [{"id": "section-01", "bbox_px": [0, 0, w, h],
                 "confidence": 0.2, "method": "whole_image_fallback"}]

    # Sample rows at a bounded horizontal resolution to keep tall screenshots fast.
    stride = max(1, w // 900)
    sample = img[:, ::stride, :]
    gray = cv2.cvtColor(sample, cv2.COLOR_RGB2GRAY)
    # Use robust horizontal-tile medians rather than whole-row averages. A card,
    # button or illustration occupying a minority of the width should not split
    # an otherwise continuous hero/content section into false page sections.
    tile_count = min(9, max(3, sample.shape[1] // 80))
    x_edges = np.linspace(0, sample.shape[1], tile_count + 1, dtype=int)
    tile_means, tile_stds, tile_edges = [], [], []
    for xa, xb in zip(x_edges, x_edges[1:]):
        if xb <= xa:
            continue
        tile_rgb = sample[:, xa:xb, :].astype(np.float32)
        tile_gray = gray[:, xa:xb]
        tile_means.append(np.median(tile_rgb, axis=1))
        tile_stds.append(tile_gray.astype(np.float32).std(axis=1))
        tile_edge = cv2.Canny(tile_gray, 50, 130)
        tile_edges.append((tile_edge > 0).mean(axis=1).astype(np.float32) * 255.0)
    tile_means_arr = np.stack(tile_means, axis=1)
    tile_stds_arr = np.stack(tile_stds, axis=1)
    tile_edges_arr = np.stack(tile_edges, axis=1)
    row_mean = np.median(tile_means_arr, axis=1)
    row_std = np.median(tile_stds_arr, axis=1)
    edge_density = np.median(tile_edges_arr, axis=1)

    # Require a transition to affect most horizontal tiles. This suppresses
    # false section splits caused by a row of cards/buttons inside a section.
    mean_u8 = np.clip(row_mean, 0, 255).astype(np.uint8).reshape(-1, 1, 3)
    row_lab = cv2.cvtColor(mean_u8, cv2.COLOR_RGB2LAB).reshape(-1, 3).astype(np.float32)
    tile_lab = []
    for tile_mean in tile_means:
        tile_u8 = np.clip(tile_mean, 0, 255).astype(np.uint8).reshape(-1, 1, 3)
        tile_lab.append(cv2.cvtColor(tile_u8, cv2.COLOR_RGB2LAB).reshape(-1, 3).astype(np.float32))
    tile_lab_arr = np.stack(tile_lab, axis=1)
    tile_color_delta = np.linalg.norm(np.diff(tile_lab_arr, axis=0), axis=2)
    color_coverage = (tile_color_delta > 5.0).mean(axis=1)
    color_delta = np.linalg.norm(np.diff(row_lab, axis=0), axis=1)
    color_delta[color_coverage < 0.68] = 0

    tile_texture_delta = np.abs(np.diff(tile_stds_arr, axis=0))
    texture_coverage = (tile_texture_delta > 2.0).mean(axis=1)
    texture_delta = np.abs(np.diff(row_std))
    texture_delta[texture_coverage < 0.68] = 0

    tile_edge_delta = np.abs(np.diff(tile_edges_arr, axis=0))
    edge_coverage = (tile_edge_delta > 4.0).mean(axis=1)
    edge_delta = np.abs(np.diff(edge_density))
    edge_delta[edge_coverage < 0.68] = 0

    smooth_radius = max(2, int(round(4 * dpr)))
    score = (
        0.50 * _normalize_signal(_smooth_1d(color_delta, smooth_radius)) +
        0.25 * _normalize_signal(_smooth_1d(texture_delta, smooth_radius)) +
        0.25 * _normalize_signal(_smooth_1d(edge_delta, smooth_radius))
    )
    score = np.maximum(score, 0)

    min_gap = max(1, int(min_section_css * dpr))
    candidates = []

    # First choice: broad, sustained color-band transitions. Group adjacent rows
    # from one edge into a single boundary. Tile coverage filters out most card
    # grids and buttons that occupy only part of the page width.
    color_transition = color_delta > 5.0
    run_start = None
    for y, active_transition in enumerate(np.r_[color_transition, False]):
        if active_transition and run_start is None:
            run_start = y
        elif not active_transition and run_start is not None:
            run_end = y
            local = color_delta[run_start:run_end]
            center = run_start + int(np.argmax(local)) if local.size else run_start
            strength = 10.0 + (float(np.max(local)) if local.size else 0.0)
            candidates.append((strength, center))
            run_start = None

    # If the screenshot has too few broad color transitions (e.g. mostly white
    # page with content separated by whitespace), fall back to texture/edge peaks
    # and quiet gutters. These are lower-confidence candidates.
    if len(candidates) < 2:
        if len(score) >= 3:
            threshold = max(2.0, float(np.percentile(score, 88)))
            for y in range(1, len(score) - 1):
                if score[y] >= threshold and score[y] >= score[y-1] and score[y] >= score[y+1]:
                    candidates.append((float(score[y]), y))

        activity = 0.55 * _normalize_signal(row_std) + 0.45 * _normalize_signal(edge_density)
        quiet = activity < np.percentile(activity, 22)
        run_start = None
        quiet_min = max(5, int(5 * dpr))
        for y, is_quiet in enumerate(np.r_[quiet, False]):
            if is_quiet and run_start is None:
                run_start = y
            elif not is_quiet and run_start is not None:
                run_len = y - run_start
                if quiet_min <= run_len <= int(0.25 * h) and run_start > 0 and y < h:
                    center = (run_start + y) // 2
                    candidates.append((float(1.0 + min(2.0, run_len/max(1, quiet_min)*0.1)), center))
                run_start = None

    # Prefer strongest candidates while preventing over-segmentation.
    selected = []
    for strength, y in sorted(candidates, reverse=True):
        if y < min_gap or y > h - min_gap:
            continue
        if all(abs(y - other) >= min_gap for other in selected):
            selected.append(y)
        if len(selected) >= max_sections - 1:
            break
    boundaries = [0] + sorted(selected) + [h]

    # Merge residual tiny bands and short, nearly uniform gutters into the
    # preceding visual section. This avoids creating useless crops containing
    # only a strip of blank page background.
    merged = [boundaries[0]]
    for b in boundaries[1:-1]:
        if b - merged[-1] >= min_gap and h - b >= min_gap:
            merged.append(b)
    merged.append(h)

    gray_full = cv2.cvtColor(img, cv2.COLOR_RGB2GRAY)
    edge_full = cv2.Canny(gray_full, 50, 130)
    idx = 1
    while idx < len(merged) - 2:
        y0, y1 = merged[idx], merged[idx+1]
        if y1-y0 < int(180*dpr):
            roi_gray = gray_full[y0:y1]
            roi_edge = edge_full[y0:y1]
            if roi_gray.size and float(roi_gray.std()) < 3.0 and float((roi_edge > 0).mean()) < 0.001:
                merged.pop(idx)  # attach this gutter to the preceding section
                continue
        idx += 1

    bands = []
    pad = int(round(padding_css * dpr))
    for i, (y0, y1) in enumerate(zip(merged, merged[1:]), 1):
        if y1 - y0 < max(40, int(0.45 * min_gap)):
            continue
        py0, py1 = max(0, y0 - pad), min(h, y1 + pad)
        # Confidence is intentionally modest: boundaries are image evidence, not DOM truth.
        local = score[max(0, y0-2):min(len(score), y0+3)] if y0 > 0 else np.array([], dtype=np.float32)
        local_strength = float(np.max(local)) if local.size else 0.0
        local_color = float(np.max(color_delta[max(0, y0-2):min(len(color_delta), y0+3)])) if y0 > 0 else 0.0
        if local_color > 5.0:
            confidence = min(0.85, 0.55 + min(0.30, local_color/100.0*0.30))
        else:
            confidence = min(0.70, 0.35 + max(0.0, local_strength) * 0.04)
        bands.append({
            "id": f"section-{len(bands)+1:02d}",
            "bbox_px": [0, int(py0), int(w), int(py1)],
            "content_bbox_px": [0, int(y0), int(w), int(y1)],
            "bbox_css_px": [0, round(py0/dpr, 1), round(w/dpr, 1), round(py1/dpr, 1)],
            "height_css_px": round((py1-py0)/dpr, 1),
            "confidence": round(confidence, 2),
            "method": "row_color_texture_edge_and_gutter_segmentation",
            "semantic_label": None
        })
    if not bands:
        bands = [{
            "id": "section-01", "bbox_px": [0, 0, w, h],
            "content_bbox_px": [0, 0, w, h],
            "bbox_css_px": [0, 0, round(w/dpr, 1), round(h/dpr, 1)],
            "height_css_px": round(h/dpr, 1), "confidence": 0.2,
            "method": "whole_image_fallback", "semantic_label": None
        }]
    return bands


def _pad_bbox(bbox, image_size, pad_x, pad_y):
    x1, y1, x2, y2 = [int(v) for v in bbox]
    w, h = image_size
    return [max(0, x1-pad_x), max(0, y1-pad_y),
            min(w, x2+pad_x), min(h, y2+pad_y)]


def _save_crop(img, bbox, path):
    x1, y1, x2, y2 = bbox
    if x2 <= x1 or y2 <= y1:
        return False
    Path(path).parent.mkdir(parents=True, exist_ok=True)
    Image.fromarray(img[y1:y2, x1:x2]).save(path, optimize=True)
    return True


def _component_crop_candidates(surfaces, img_size, dpr, limit=30):
    iw, ih = img_size
    candidates = []
    for index, surface in enumerate(surfaces):
        x1, y1, x2, y2 = surface["bbox_px"]
        bw, bh = x2-x1, y2-y1
        aspect = bw / max(1, bh)
        # Keep plausible UI objects, omit page-sized bands and tiny text fragments.
        if bw < 64*dpr or bh < 24*dpr:
            continue
        if bw > iw*0.82 or bh > ih*0.42:
            continue
        if not (0.75 <= aspect <= 14):
            continue
        if surface.get("confidence", 0) < 0.50:
            continue
        candidates.append((surface.get("confidence", 0), bw*bh, index, surface))
    candidates.sort(key=lambda item: (item[0], item[1]), reverse=True)

    kept = []
    for _, _, index, surface in candidates:
        x1, y1, x2, y2 = surface["bbox_px"]
        # Suppress crops that are almost the same as an already-selected crop.
        duplicate = False
        for prior in kept:
            a1, b1, a2, b2 = prior["bbox_px"]
            inter = max(0, min(x2,a2)-max(x1,a1)) * max(0, min(y2,b2)-max(y1,b1))
            area = min((x2-x1)*(y2-y1), (a2-a1)*(b2-b1))
            if area and inter / area > 0.82:
                duplicate = True
                break
        if not duplicate:
            kept.append({"surface_index": index, "bbox_px": [x1,y1,x2,y2],
                         "confidence": surface.get("confidence", 0),
                         "aspect_ratio": surface.get("aspect_ratio")})
        if len(kept) >= limit:
            break
    return kept


def generate_crops(img, source_path, surfaces, dpr, crop_dir,
                   max_component_crops=30, section_padding_css=12,
                   component_padding_css=14,
                   manifest_path="output/reference-analysis/crop_manifest.json"):
    """Write crops using explicit project-root-relative artifact paths."""
    root = project_path(crop_dir)
    section_dir = root / "sections"
    component_dir = root / "components"
    section_dir.mkdir(parents=True, exist_ok=True)
    component_dir.mkdir(parents=True, exist_ok=True)
    h, w = img.shape[:2]

    manifest = {
        "schema_version": "1.0",
        "source": project_relative(source_path),
        "crop_root": project_relative(root),
        "path_base": "project_root",
        "image_size_px": [w, h],
        "dpr": dpr,
        "coordinate_convention": "bbox is [x1, y1, x2, y2], origin at top-left, x2/y2 exclusive",
        "crops": [{"id": "full-page", "type": "reference", "file": project_relative(source_path),
                   "bbox_px": [0, 0, w, h], "semantic_label": "full screenshot"}]
    }

    sections = detect_section_bands(img, dpr, padding_css=section_padding_css)
    for section in sections:
        bbox = section["bbox_px"]
        filename = f"{section['id']}.png"
        path = section_dir / filename
        if _save_crop(img, bbox, path):
            manifest["crops"].append({
                "id": section["id"], "type": "section", "file": project_relative(path),
                "bbox_px": bbox, "content_bbox_px": section.get("content_bbox_px"),
                "bbox_css_px": section.get("bbox_css_px"),
                "confidence": section.get("confidence"),
                "semantic_label": None,
                "parent": "full-page"
            })

    component_candidates = _component_crop_candidates(
        surfaces, (w, h), dpr, limit=max_component_crops)
    for i, candidate in enumerate(component_candidates, 1):
        x1, y1, x2, y2 = candidate["bbox_px"]
        padx = max(int(10*dpr), int((x2-x1)*0.10), int(component_padding_css*dpr))
        pady = max(int(8*dpr), int((y2-y1)*0.14), int(component_padding_css*dpr))
        bbox = _pad_bbox(candidate["bbox_px"], (w, h), padx, pady)
        crop_id = f"surface-{i:02d}"
        filename = f"{crop_id}.png"
        path = component_dir / filename
        if _save_crop(img, bbox, path):
            manifest["crops"].append({
                "id": crop_id, "type": "component_candidate",
                "file": project_relative(path), "bbox_px": bbox,
                "bbox_css_px": [round(v/dpr, 1) for v in bbox],
                "detected_surface_bbox_px": candidate["bbox_px"],
                "detected_surface_bbox_css_px": [round(v/dpr, 1) for v in candidate["bbox_px"]],
                "confidence": round(float(candidate["confidence"]), 2),
                "aspect_ratio": candidate.get("aspect_ratio"),
                "semantic_label": None,
                "parent": "full-page",
                "note": "Unclassified visual surface; VLM must decide whether this is a card, button, panel, image, or other element."
            })

    manifest_path = project_path(manifest_path)
    manifest_path.parent.mkdir(parents=True, exist_ok=True)
    manifest_path.write_text(json.dumps(manifest, indent=2) + "\n", encoding="utf-8")
    return manifest, project_relative(manifest_path)


def save_crop_overview(img, manifest, crop_dir):
    """Draw section/component bounds on the original for human review."""
    overlay = img.copy()
    for item in manifest.get("crops", []):
        if item.get("type") not in ("section", "component_candidate"):
            continue
        x1,y1,x2,y2 = item["bbox_px"]
        color = (40, 150, 245) if item["type"] == "section" else (40, 190, 90)
        cv2.rectangle(overlay, (x1,y1), (x2,y2), color, max(2, int(2)))
        label = item["id"]
        cv2.putText(overlay, label, (x1+4, min(y2-4, y1+20)),
                    cv2.FONT_HERSHEY_SIMPLEX, 0.55, color, 2, cv2.LINE_AA)
    Path(crop_dir).mkdir(parents=True, exist_ok=True)
    Image.fromarray(overlay).save(Path(crop_dir) / "crop_overview.png", optimize=True)

def extract(path, dpr=1.0, debug_dir=None, crop_dir=None, max_component_crops=30,
            manifest_path="output/reference-analysis/crop_manifest.json"):
    if dpr <= 0:
        raise ValueError("DPR must be greater than zero")
    path = project_path(path)
    crop_dir = project_path(crop_dir) if crop_dir else None
    debug_dir = project_path(debug_dir) if debug_dir else None
    img,(w,h)=load_rgb(path)
    palette=quantize_colors(img)
    bg, perimeter=estimate_background(img,palette)
    surfaces=detect_surfaces(img,bg,dpr)
    text_lines=detect_text_lines(img,dpr)
    spacing=spacing_metrics(surfaces,dpr)
    crop_manifest=None
    crop_manifest_path=None
    if crop_dir:
        crop_manifest,crop_manifest_path=generate_crops(
            img,path,surfaces,dpr,crop_dir,max_component_crops=max_component_crops,
            manifest_path=manifest_path
        )
        save_crop_overview(img,crop_manifest,crop_dir)
    result={
        "schema_version":"3.0",
        "source":os.path.basename(path),
        "source_metadata":{
            "file":os.path.basename(path),
            "image_size_px":[w,h],
            "css_viewport_estimate_px":[round(w/dpr),round(h/dpr)],
            "dpr":dpr
        },
        "coordinate_system":{
            "origin":"top_left",
            "bbox_order":"[x1, y1, x2, y2]",
            "pixel_endpoint":"x2/y2 exclusive",
            "image_units":"source image pixels",
            "css_units":"estimated CSS pixels = image pixels / DPR",
            "dpr_is_user_supplied":True
        },
        "measurement_authority":{
            "measured_from_pixels":["image dimensions", "sampled palette clusters", "candidate surface bounds", "text-line candidate bounds", "row-region transitions"],
            "heuristic_candidates":["background role", "surface classification", "font-size scale", "spacing patterns", "section boundaries", "corner-radius proxy"],
            "not_recoverable_from_screenshot":["original DOM", "original CSS declarations", "exact font family", "hidden interaction states", "responsive breakpoints"]
        },
        "image_size_px":[w,h],
        "css_viewport_estimate_px":[round(w/dpr),round(h/dpr)],
        "dpr":dpr,
        "background":{
            "candidate_hex":bg,
            "perimeter_median_hex":perimeter,
            "confidence":"medium; assumes page background reaches screenshot perimeter"
        },
        "palette":palette,
        "surfaces":surfaces,
        "crop_manifest_path": crop_manifest_path,
        "crop_manifest": crop_manifest,
        "section_candidates": ([c for c in crop_manifest["crops"] if c["type"] == "section"] if crop_manifest else []),
        "crop_summary": ({
            "total_crops": len(crop_manifest["crops"]),
            "section_crops": sum(1 for c in crop_manifest["crops"] if c["type"] == "section"),
            "component_candidate_crops": sum(1 for c in crop_manifest["crops"] if c["type"] == "component_candidate")
        } if crop_manifest else None),
        "typography":{
            "scale":typography_scale(text_lines),
            "text_line_candidates":text_lines
        },
        "spacing":spacing,
        "horizontal_regions":horizontal_regions(img,dpr),
        "css_token_candidates":build_css_tokens(palette,surfaces,text_lines,spacing,bg),
        "evidence_index":{
            "color_samples":"palette",
            "background_candidate":"background",
            "component_geometry_candidates":"surfaces",
            "typography_geometry_candidates":"typography.text_line_candidates",
            "spacing_candidates":"spacing",
            "section_geometry_candidates":"section_candidates",
            "crop_to_source_mapping":"crop_manifest.crops"
        },
        "limitations":[
            "A screenshot cannot reveal original CSS declarations or font family.",
            "DPR must be supplied correctly to convert image pixels to CSS pixels.",
            "Surface and text detection are heuristic; inspect debug overlay and crops.",
            "Automatic section boundaries are visual candidates, not confirmed DOM section boundaries.",
            "Component crops are unclassified surface candidates; a VLM or human must assign semantic names.",
            "Photographs, gradients, shadows, overlays and transparent layers can confuse color and surface detection."
        ]
    }
    if debug_dir:
        save_debug(img,surfaces,text_lines,debug_dir)
    return result


def main():
    ap=argparse.ArgumentParser(description=__doc__)
    ap.add_argument("image")
    ap.add_argument("--dpr",type=float,default=1.0)
    ap.add_argument("--out",default=None)
    ap.add_argument("--debug-dir",default=None)
    ap.add_argument("--manifest-path", default="output/reference-analysis/crop_manifest.json")
    ap.add_argument("--crop-dir",default=None, help="write section/component crops; manifest path set separately")
    ap.add_argument("--max-component-crops",type=int,default=30)
    args=ap.parse_args()
    result=extract(args.image,args.dpr,args.debug_dir,args.crop_dir,args.max_component_crops,
                   manifest_path=args.manifest_path)
    output=json.dumps(result,indent=2)
    if args.out:
        project_path(args.out).parent.mkdir(parents=True, exist_ok=True)
        project_path(args.out).write_text(output+"\n",encoding="utf-8")
        print("Wrote",args.out)
    else:
        print(output)


if __name__=="__main__":
    main()
