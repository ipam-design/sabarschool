#!/usr/bin/env python3
"""Merge Python measurements and VLM semantic analysis into layout-spec.json.

Measured geometry remains authoritative. This script never invents dimensions or
copies inferred visual styling into the geometry fields.
"""
import argparse
import json
from pathlib import Path


def read_json(path):
    with open(path, "r", encoding="utf-8") as f:
        return json.load(f)


def as_list(value):
    if value is None:
        return []
    if isinstance(value, list):
        return value
    if isinstance(value, dict):
        return [dict(v, id=k) if isinstance(v, dict) and "id" not in v else v
                for k, v in value.items()]
    return []


def crop_index(manifest):
    return {c.get("id"): c for c in manifest.get("crops", []) if c.get("id")}


def main():
    p = argparse.ArgumentParser(description=__doc__)
    p.add_argument("--measurements", required=True)
    p.add_argument("--analysis", required=True, help="VLM design_analysis.json")
    p.add_argument("--out", default="layout-spec.json")
    args = p.parse_args()

    m = read_json(args.measurements)
    a = read_json(args.analysis)
    manifest = a.get("crop_manifest") or m.get("crop_manifest") or {}
    if not manifest and m.get("crop_manifest_path"):
        mp = Path(args.measurements).parent / m["crop_manifest_path"]
        if mp.exists():
            manifest = read_json(mp)
    if not manifest:
        # The extractor keeps a manifest copy inside measurements.json in v3;
        # older output may need the manifest path supplied in VLM analysis.
        manifest = a.get("crop_manifest_data", {})
    crops = crop_index(manifest)

    sections = []
    for i, item in enumerate(as_list(a.get("page_structure")), 1):
        cid = item.get("crop_id") or item.get("id")
        if cid and cid not in crops:
            raise ValueError(f"Unknown section crop_id {cid!r}; it is absent from crop_manifest.json")
        crop = crops.get(cid, {})
        sections.append({
            "id": item.get("id") or item.get("section_id") or cid or f"section-{i:02d}",
            "name": item.get("semantic_label") or item.get("label") or item.get("name") or "unclassified section",
            "crop_id": cid,
            "order": item.get("order", i),
            "bbox_px": crop.get("content_bbox_px") or crop.get("bbox_px") or item.get("bbox_px"),
            "bbox_css_px": crop.get("bbox_css_px") or item.get("bbox_css_px"),
            "confidence": item.get("confidence", crop.get("confidence")),
            "parent": item.get("parent") or crop.get("parent") or "full-page",
            "evidence": "geometry copied from Python crop manifest; semantic label inferred by VLM"
        })

    components = []
    classified_ids = set()
    for i, item in enumerate(as_list(a.get("component_classification")), 1):
        cid = item.get("crop_id") or item.get("id")
        if cid:
            classified_ids.add(cid)
        if cid and cid not in crops:
            raise ValueError(f"Unknown component crop_id {cid!r}; it is absent from crop_manifest.json")
        crop = crops.get(cid, {})
        components.append({
            "id": item.get("component_id") or cid or f"component-{i:02d}",
            "name": item.get("component_name") or item.get("name") or item.get("semantic_type") or "unclassified component",
            "type": item.get("semantic_type") or item.get("type") or "unknown",
            "crop_id": cid,
            "parent_section_id": item.get("parent_section_id") or item.get("parent_crop_id") or crop.get("parent"),
            "bbox_px": crop.get("detected_surface_bbox_px") or crop.get("bbox_px") or item.get("bbox_px"),
            "crop_bbox_px": crop.get("bbox_px"),
            "bbox_css_px": crop.get("detected_surface_bbox_css_px") or crop.get("bbox_css_px") or item.get("bbox_css_px"),
            "confidence": item.get("confidence", crop.get("confidence")),
            "visible_states": item.get("visible_states", []),
            "evidence": "geometry copied from Python crop manifest; semantic type inferred by VLM"
        })

    unclassified = []
    for cid, crop in crops.items():
        if crop.get("type") == "component_candidate" and cid not in classified_ids:
            unclassified.append({
                "id": cid,
                "bbox_px": crop.get("detected_surface_bbox_px") or crop.get("bbox_px"),
                "crop_bbox_px": crop.get("bbox_px"),
                "confidence": crop.get("confidence"),
                "status": "not_semantically_classified"
            })

    src = m.get("source_metadata", {})
    if not src:
        src = {
            "file": m.get("source"),
            "image_size_px": m.get("image_size_px"),
            "css_viewport_estimate_px": m.get("css_viewport_estimate_px"),
            "dpr": m.get("dpr")
        }
    result = {
        "schema_version": "1.0",
        "source": src,
        "coordinate_system": m.get("coordinate_system", {
            "origin": "top_left", "bbox_order": "[x1,y1,x2,y2]",
            "pixel_endpoint": "x2/y2 exclusive", "css_units": "CSS px estimated as image px / DPR"
        }),
        "authority": {
            "geometry": "measurements.json and crop_manifest.json",
            "semantic_labels": "design_analysis.json (VLM inference)",
            "conflicts": "must be reported; measured geometry must not be silently overwritten"
        },
        "sections": sections,
        "components": components,
        "unclassified_component_candidates": unclassified,
        "measurement_conflicts": a.get("measurement_conflicts", []),
        "notes": [
            "This file describes page/component layout, not reusable design tokens.",
            "Null or missing geometry means no reliable measurement was available; do not invent a value.",
            "Visual styling and semantic design tokens belong in DESIGN.md."
        ]
    }
    out = Path(args.out)
    out.parent.mkdir(parents=True, exist_ok=True)
    out.write_text(json.dumps(result, indent=2) + "\n", encoding="utf-8")
    print(f"Wrote {out} ({len(sections)} sections, {len(components)} classified components, {len(unclassified)} unclassified candidates)")


if __name__ == "__main__":
    main()
