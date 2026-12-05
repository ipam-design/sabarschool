# Phase 2 — Uncertainties and missing evidence

## Input validation and scope

Primary screenshot references/reference.png opens as PNG, 752 × 2474. Both requested JSON files parse successfully; embedded and standalone manifest entries agree. The phase instruction file was read completely. **Section crops inspected: 0 of 10. Component crops inspected: 0 of 0 listed. Missing section crops: 10.** The original was inspected and used to discuss the corresponding coordinate bands, not represented as crop inspection.

The manifest declares no base directory. The supplied current project structure establishes output/reference-analysis/crops/ for section/component paths; the explicit primary image instruction maps the reference entry to references/reference.png. No alternative base was guessed. To complete focused inspection, provide the files at the paths below or supply an explicit corrected base/manifest. No replacement crops were created.

| Crop ID | Manifest file | Expected project path | Source bbox | Status |
|---|---|---|---|---|
| section-01 | sections/section-01.png | output/reference-analysis/crops/sections/section-01.png | [0,0,752,476] | Missing; cannot open |
| section-02 | sections/section-02.png | output/reference-analysis/crops/sections/section-02.png | [0,452,752,601] | Missing; cannot open |
| section-03 | sections/section-03.png | output/reference-analysis/crops/sections/section-03.png | [0,577,752,744] | Missing; cannot open |
| section-04 | sections/section-04.png | output/reference-analysis/crops/sections/section-04.png | [0,720,752,902] | Missing; cannot open |
| section-05 | sections/section-05.png | output/reference-analysis/crops/sections/section-05.png | [0,878,752,1268] | Missing; cannot open |
| section-06 | sections/section-06.png | output/reference-analysis/crops/sections/section-06.png | [0,1244,752,1461] | Missing; cannot open |
| section-07 | sections/section-07.png | output/reference-analysis/crops/sections/section-07.png | [0,1437,752,1779] | Missing; cannot open |
| section-08 | sections/section-08.png | output/reference-analysis/crops/sections/section-08.png | [0,1755,752,2029] | Missing; cannot open |
| section-09 | sections/section-09.png | output/reference-analysis/crops/sections/section-09.png | [0,2005,752,2202] | Missing; cannot open |
| section-10 | sections/section-10.png | output/reference-analysis/crops/sections/section-10.png | [0,2178,752,2474] | Missing; cannot open |

All ten crop classifications therefore remain provisional with respect to crop-specific detail, even where original-screenshot semantic evidence is strong. No component candidates were emitted: absence of component crops does not imply absence of UI components. Supply component crops and their manifest entries to enable detailed candidate classification and false-positive review.

## Conflicting and qualified measurement evidence

### MC-01 — artifact_path_conflict

- Affected source: measurements.json:crop_manifest_path.
- Recorded evidence: `"output/crops/crop_manifest.json"`.
- Other evidence: The supplied standalone manifest is output/reference-analysis/crop_manifest.json; its entries agree with the embedded manifest.
- Handling: Use the explicitly requested standalone manifest; retain the recorded path unchanged.
- Status: unresolved. Additional evidence needed: A corrected extraction configuration or explicit artifact base path; do not alter the recorded path by inference.

### MC-02 — heuristic_geometry_vs_visual_interpretation

- Affected source: measurements.json:surfaces[0].
- Recorded evidence: `{"bbox_px":[38,38,718,2440],"fill_color_median":"#F5F1FD","corner_cut_in_proxy_css_px":0}`.
- Other evidence: The screenshot shows an overall page frame containing light content, a yellow signup band and a dark footer, not one uniformly filled component. Many interior panels visibly have rounded corners.
- Handling: Preserve the contour and proxy as extracted candidate evidence; do not apply its fill or radius to every panel.
- Status: unresolved. Additional evidence needed: Debug surface overlay and localized component segmentation to distinguish page contour statistics from interior surfaces.

### MC-03 — text_candidate_contamination

- Affected source: measurements.json:typography.text_line_candidates.
- Recorded evidence: `{"bbox_px":[133,487,590,532],"ink_height_css_px":45,"estimated_font_size_css_px":62.5,"confidence":"higher"}`.
- Other evidence: These coordinates fall inside the illustrated Programs strip, spanning graphics and multiple entries rather than a single large text line.
- Handling: Keep extracted bounds and estimate; do not turn this candidate or the heuristic scale into confirmed font sizes.
- Status: unresolved. Additional evidence needed: Text detector debug overlay/OCR segmentation or actual typography specifications to distinguish text from illustrations.


The standalone/embedded manifests have no numerical disagreement in dimensions, DPR or bounding boxes. No numerical correction has been guessed. The supplied 0.0 corner-cut proxy is retained only as a whole-contour heuristic, not an interior radius measurement.

## Section boundaries and component parentage

- **section-03 [0,577,752,744] and section-04 [0,720,752,902]:** resources heading and books form one visual group across overlapping bands. Some book-row tail appears in section-05 [0,878,752,1268]. Parent IDs in JSON identify evidence bands, not actual source parents. A semantically annotated segmentation would resolve this.
- **section-06 [0,1244,752,1461] / section-07 [0,1437,752,1779]:** quiz banner and spotlight transition sit near a band overlap; exact semantic boundary is unknown. Inspect original-scale section crops or provide semantic region annotations.
- **section-08 [0,1755,752,2029], section-09 [0,2005,752,2202], section-10 [0,2178,752,2474]:** paired cards, signup photograph and footer fall across overlapping automated bands. A crop edge is not a component edge. Exact boxes for email control, cards, profile rows and individual footer groups are unavailable.
- **All component classifications:** section IDs are reused solely as evidence references because no component IDs exist. Exact component source_bbox is null; evidence_region_bbox is the unchanged containing/nearby manifest band, not an invented element box. Supply measured element bounds to resolve.

## Styling and interpretation uncertainties

| Affected evidence | Uncertainty / confidence | Evidence needed |
|---|---|---|
| Title/body text across full-page and section-01, section-03, section-05–section-10 | Mixed serif/sans categories are clear; exact families unknown, no named guess. Numeric weights, line heights and letter spacing unknown. | Font files, design specification or source styles. |
| measurements.json typography.scale and text_line_candidates | Supplied sizes are detector heuristics, not confirmed text tokens. No semantic size assignment made. | Text-only segmentation and actual typography specification. |
| Palette across full-page | HEX cluster representatives are measured, but region/role assignments are inferred. Muted text candidate #6C637E has relatively low role confidence 0.66; it may also represent decoration/image content. | Localized swatches or extraction sample coordinates. |
| section-02, section-06, section-10 | Dark surface tonal shifts may be gradients (0.80), not confirmed stops or a specific implementation. | High-resolution crops and/or source artwork/style specification. |
| section-01, section-04, section-06, section-07 | Soft elevation is likely (0.85), but exact shadow color, offset, blur and spread are unknown. | Original-scale focused crops and style specification. |
| section-02 Career Planning and section-04 resource cover | Emphasis and pointer graphics visible; whether hover, selection, focus or illustration is unknown. visible_states is empty. | Interaction recordings or state-labelled screenshots. |
| section-03 paired arrows | Directional controls likely support resource browsing (0.94); carousel operation and disabled endpoints unknown. | Interaction testing or state-labelled references. |
| section-09 signup | Email-input and submission roles are strong contextual inferences (0.98). Validation, loading, success and keyboard behavior unknown. | Functional reference or interaction requirements. |
| All interior panels and spacing | Rounded contours and aligned groups are visible, but numerical radii, borders and spacing scale unavailable. | Local measurements or design specification. |
| Repeated families across sections | Visual similarity does not establish shared implementation. | Source implementation, if implementation questions become relevant. |

DPR 1.0 is supplied rather than independently recovered; CSS dimensions remain estimates. A single screenshot cannot establish responsive behavior, DOM, source CSS, exact asset transparency, hidden content, actual accessibility semantics or invisible states. Browser context and additional viewport/state captures would be needed.

Design rationale (approachability, rhythm and social proof) is explicitly inferential, confidence 0.90–0.92, based on portraits/doodles, alternating surfaces and student/metric content. Author intent is unknown.

## Instruction naming differences

prompts/phase-2-vision-crops.md references full-page.png and design_analysis.json. The current explicit request instead establishes references/reference.png and four deliverables under output/reference-analysis/phase-2/. The current contract was followed; no extra design_analysis.json or substitute screenshot was generated.

## Completion limitations

All four requested output files can be produced and validated, but the requirement to inspect available section crops cannot be fulfilled because every listed section crop is missing. No crop is silently omitted. Restore the ten files and rerun focused inspection to complete the evidence review. Primary inputs and extraction artifacts are left unchanged.
