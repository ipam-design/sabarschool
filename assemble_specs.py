#!/usr/bin/env python3
"""Build layout-spec.json from measured geometry and semantic analysis.

Geometry is copied only from measurement artifacts or manifest entries that
represent actual component crops. A section crop referenced as visual evidence
is never treated as a component bounding box.
"""
import argparse
import json
import re
from pathlib import Path

from artifact_paths import project_path


def read_json(path):
    with open(path, "r", encoding="utf-8") as f:
        return json.load(f)


def as_list(value):
    """Normalize supported list/dict collections without losing stable IDs."""
    if value is None:
        return []
    if isinstance(value, list):
        return value
    if isinstance(value, dict):
        result = []
        for key, item in value.items():
            if isinstance(item, dict):
                item = dict(item)
                item.setdefault("id", key)
                result.append(item)
        return result
    return []


def crop_index(manifest):
    """Accept the canonical {crops:[...]} manifest and common list wrappers."""
    if isinstance(manifest, list):
        entries = manifest
    elif isinstance(manifest, dict):
        entries = manifest.get("crops", [])
    else:
        entries = []
    return {
        crop.get("id"): crop
        for crop in entries
        if isinstance(crop, dict) and crop.get("id")
    }


def first_present(*values):
    """Return the first value that is not None; preserve valid zero values."""
    for value in values:
        if value is not None:
            return value
    return None


def slug(value):
    value = re.sub(r"[^a-zA-Z0-9]+", "-", str(value).strip().lower()).strip("-")
    return value or "component"


def unique_id(candidate, used):
    base = str(candidate).strip() if candidate is not None else ""
    if not base:
        base = "component"
    result = base
    suffix = 2
    while result in used:
        result = f"{base}-{suffix}"
        suffix += 1
    used.add(result)
    return result


def load_manifest(args, measurements, analysis):
    # Explicit CLI input wins, followed by embedded/path-based copies.
    if args.crop_manifest:
        return read_json(project_path(args.crop_manifest))
    manifest = (
        analysis.get("crop_manifest")
        or analysis.get("crop_manifest_data")
        or measurements.get("crop_manifest")
    )
    if manifest:
        return manifest

    candidates = [
        analysis.get("crop_manifest_path"),
        measurements.get("crop_manifest_path"),
    ]
    for candidate in candidates:
        if candidate:
            path = project_path(candidate)
            if path.exists():
                return read_json(path)
    return {}


def collection(analysis, *keys):
    for key in keys:
        value = analysis.get(key)
        if value is not None:
            return as_list(value)
    return []


def component_measurement_index(measurements):
    """Index explicitly measured component records, if the extractor provides them."""
    records = []
    for key in ("components", "component_measurements", "measured_components"):
        records.extend(as_list(measurements.get(key)))
    index = {}
    for record in records:
        for key in ("component_id", "id", "semantic_id"):
            value = record.get(key)
            if value is not None:
                index[str(value)] = record
    return index


def main():
    parser = argparse.ArgumentParser(description=__doc__)
    parser.add_argument("--measurements", required=True)
    parser.add_argument("--analysis", required=True,
                        help="Phase 2 component/semantic analysis JSON")
    parser.add_argument("--crop-manifest",
                        help="Optional explicit crop_manifest.json path")
    parser.add_argument("--out", default="output/layout-spec.json")
    args = parser.parse_args()

    measurements = read_json(project_path(args.measurements))
    analysis = read_json(project_path(args.analysis))
    manifest = load_manifest(args, measurements, analysis)
    crops = crop_index(manifest)

    # Sections: geometry belongs to the section crop, never to its children.
    page_structure = collection(analysis, "page_structure", "sections",
                                "section_analysis")
    sections = []
    section_ids_by_crop = {}
    used_section_ids = set()

    for i, item in enumerate(page_structure, 1):
        crop_id = item.get("crop_id") or item.get("evidence_crop_id")
        if crop_id and crops and crop_id not in crops:
            raise ValueError(
                f"Unknown section crop_id {crop_id!r}; absent from crop manifest"
            )
        crop = crops.get(crop_id, {})
        section_id = item.get("section_id") or item.get("id") or crop_id or f"section-{i:02d}"
        section_id = unique_id(section_id, used_section_ids)
        if crop_id:
            section_ids_by_crop[crop_id] = section_id

        section_bbox = first_present(crop.get("content_bbox_px"),
                                     crop.get("bbox_px"), item.get("measured_bbox_px"))
        # CSS bounds must describe the same measured region as pixel bounds,
        # not the padded crop when bbox_px uses the unpadded content band.
        dpr = measurements.get("dpr")
        section_css_bbox = (
            [value / dpr for value in section_bbox]
            if section_bbox is not None and isinstance(dpr, (int, float)) and dpr > 0
            else first_present(crop.get("bbox_css_px"), item.get("measured_bbox_css_px"))
        )
        sections.append({
            "id": section_id,
            "name": item.get("semantic_label") or item.get("label") or item.get("name")
                    or "unclassified section",
            "crop_id": crop_id,
            "order": item.get("order", i),
            "bbox_px": section_bbox,
            "bbox_css_px": section_css_bbox,
            "confidence": first_present(item.get("confidence"), crop.get("confidence")),
            "parent": item.get("parent_section_id") or item.get("parent")
                      or crop.get("parent") or "full-page",
            "evidence": "section geometry from Python measurements/crop manifest; "
                        "semantic label from Phase 2 analysis"
        })

    # Only actual component-candidate crops may supply component crop geometry.
    # An evidence-only section crop is retained as a reference, not a bbox source.
    component_records = collection(
        analysis, "component_classification", "component_classifications",
        "components", "semantic_components"
    )
    measured_components = component_measurement_index(measurements)
    components = []
    used_component_ids = set()
    referenced_component_crop_ids = set()

    for i, item in enumerate(component_records, 1):
        evidence_crop_id = (
            item.get("evidence_crop_id")
            or item.get("crop_id")
            or item.get("crop_ref")
        )
        crop_role = item.get("crop_id_role")
        crop = crops.get(evidence_crop_id, {}) if evidence_crop_id else {}

        if evidence_crop_id and crops and evidence_crop_id not in crops:
            raise ValueError(
                f"Unknown component evidence crop {evidence_crop_id!r}; "
                "absent from crop manifest"
            )

        # A crop is component geometry only when the manifest explicitly
        # identifies it as a component candidate/component crop.
        crop_type = str(crop.get("type", "")).lower()
        is_component_crop = (
            crop_type in {"component_candidate", "component", "component_crop"}
            and crop_role not in {"evidence section, not a component crop",
                                  "evidence_only", "section_evidence"}
        )
        if is_component_crop:
            referenced_component_crop_ids.add(evidence_crop_id)

        explicit_component_id = item.get("component_id") or item.get("semantic_id")
        if explicit_component_id is None and item.get("id") != evidence_crop_id:
            explicit_component_id = item.get("id")
        semantic_name = (
            item.get("component_name") or item.get("name")
            or item.get("semantic_type") or item.get("type")
            or f"component-{i:02d}"
        )

        # Prefer source-provided stable IDs. Otherwise generate unique IDs from
        # semantic name and order; never reuse an evidence section crop ID.
        proposed_id = explicit_component_id or f"{slug(semantic_name)}-{i:02d}"
        component_id = unique_id(proposed_id, used_component_ids)

        measured = measured_components.get(str(explicit_component_id), {})
        if not measured and item.get("measurement_id") is not None:
            measured = measured_components.get(str(item["measurement_id"]), {})

        # Geometry precedence: explicitly measured component record, then an
        # actual component crop. Never fall back to an evidence section crop.
        measured_bbox = first_present(
            measured.get("bbox_px"), measured.get("content_bbox_px")
        )
        measured_css_bbox = first_present(
            measured.get("bbox_css_px"), measured.get("content_bbox_css_px")
        )
        if is_component_crop:
            measured_bbox = first_present(
                measured_bbox, crop.get("detected_surface_bbox_px"), crop.get("bbox_px")
            )
            measured_css_bbox = first_present(
                measured_css_bbox, crop.get("detected_surface_bbox_css_px"),
                crop.get("bbox_css_px")
            )

        parent_crop_id = (
            item.get("parent_section_crop_id") or item.get("parent_crop_id")
            or item.get("parent_section_id")
            or (crop.get("parent") if is_component_crop else None)
        )
        parent_section_id = (
            section_ids_by_crop.get(parent_crop_id, parent_crop_id)
            if parent_crop_id else None
        )

        components.append({
            "id": component_id,
            "name": semantic_name,
            "type": item.get("semantic_type") or item.get("type") or "unknown",
            # Evidence reference is intentionally distinct from component geometry.
            "evidence_crop_id": evidence_crop_id,
            "evidence_crop_role": crop_role or (
                "component_crop" if is_component_crop else "evidence_only"
            ),
            "parent_section_id": parent_section_id,
            "bbox_px": measured_bbox,
            "bbox_css_px": measured_css_bbox,
            "component_crop_bbox_px": crop.get("bbox_px") if is_component_crop else None,
            "confidence": first_present(item.get("confidence"), measured.get("confidence")),
            "visible_states": item.get("visible_states", []),
            "geometry_status": "measured" if measured_bbox is not None
                               else "unknown_not_inferred",
            "evidence": (
                "component geometry from explicit Python measurement/component crop; "
                "semantic classification from Phase 2 analysis"
                if measured_bbox is not None else
                "semantic classification from Phase 2 analysis; evidence crop is not "
                "treated as component geometry"
            )
        })

    # Keep genuinely unclassified component-candidate crops available downstream.
    unclassified = []
    for crop_id, crop in crops.items():
        if (str(crop.get("type", "")).lower() in
                {"component_candidate", "component", "component_crop"}
                and crop_id not in referenced_component_crop_ids):
            unclassified.append({
                "id": crop_id,
                "bbox_px": first_present(crop.get("detected_surface_bbox_px"),
                                         crop.get("bbox_px")),
                "crop_bbox_px": crop.get("bbox_px"),
                "confidence": crop.get("confidence"),
                "status": "not_semantically_classified"
            })

    source = measurements.get("source_metadata") or {
        "file": measurements.get("source"),
        "image_size_px": measurements.get("image_size_px"),
        "css_viewport_estimate_px": measurements.get("css_viewport_estimate_px"),
        "dpr": measurements.get("dpr")
    }

    result = {
        "schema_version": "1.1",
        "source": source,
        "coordinate_system": measurements.get("coordinate_system", {
            "origin": "top_left",
            "bbox_order": "[x1,y1,x2,y2]",
            "pixel_endpoint": "x2/y2 exclusive",
            "css_units": "CSS px estimated as image px / DPR"
        }),
        "authority": {
            "geometry": "Python measurements and crop manifest; component geometry "
                        "only from component-specific measurements/crops",
            "semantic_labels": "Phase 2 analysis (VLM inference)",
            "evidence_references": "may reference section crops without implying component bounds",
            "conflicts": "must be reported; measured geometry must not be silently overwritten"
        },
        "sections": sections,
        "components": components,
        "unclassified_component_candidates": unclassified,
        "measurement_conflicts": analysis.get("measurement_conflicts", []),
        "notes": [
            "This file describes page/component layout, not reusable design tokens.",
            "A component evidence_crop_id identifies visual evidence only unless its manifest "
            "entry is explicitly a component crop.",
            "Null component geometry means no reliable component-specific measurement was available.",
            "Section bounding boxes must never be substituted for component bounding boxes.",
            "Visual styling and reusable design tokens belong in DESIGN.md."
        ]
    }

    out = project_path(args.out)
    out.parent.mkdir(parents=True, exist_ok=True)
    # Serialize fully before writing so validation/serialization errors do not
    # leave a partially written output file.
    payload = json.dumps(result, indent=2, ensure_ascii=False) + "\n"
    json.loads(payload)  # final serialization sanity check
    out.write_text(payload, encoding="utf-8")
    print(
        f"Wrote {out} ({len(sections)} sections, {len(components)} classified "
        f"components, {len(unclassified)} unclassified candidates)"
    )


if __name__ == "__main__":
    main()
