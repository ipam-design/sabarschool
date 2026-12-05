# Phase 2 --- Screenshot Vision Analysis

## 1. Objective

Execute Phase 2 --- Screenshot Vision Analysis for the reference UI.

Analyze the original screenshot together with the measurements, crop
manifest, section crops, and component crops produced by the extraction
pipeline. Establish the page's visual hierarchy, classify visible UI
elements, identify reusable component patterns, and document design
characteristics.

The original reference screenshot is the visual source of truth.
Extracted measurements and crop metadata are the authoritative sources
for numerical measurements and source coordinates.

## 2. Project Context and Input Paths

Run from the project root.

### Primary reference screenshot

``` text
references/reference.png
```

This is the **single authoritative original screenshot**. Always inspect
it first and use it as the global visual reference throughout the
analysis.

### Derived analysis artifacts

``` text
output/reference-analysis/measurements.json
output/reference-analysis/crop_manifest.json
```

`measurements.json` contains the extraction pipeline's available
numerical evidence, which may include:

-   Original pixel dimensions and image metadata
-   Device-pixel-ratio (DPR) information, if available
-   Sampled color palette and HEX values
-   Detected surfaces
-   Typography candidates
-   Spacing measurements
-   Crop-related metadata

`crop_manifest.json` identifies generated crops and, where available,
records their crop IDs, relative paths, source bounding boxes, crop
types, and confidence values.

### Supporting visual evidence

``` text
output/reference-analysis/crops/sections/
output/reference-analysis/crops/components/
```

-   `sections/` contains broad visual bands. Their semantic names are
    intentionally unknown; determine their meaning from the visible
    evidence.
-   `components/` contains padded, unclassified surface candidates. A
    candidate may be a card, button, panel, image container, another UI
    element, or a false positive. Do not assume that every candidate is
    a component.

### Phase instruction file

``` text
prompts/phase-2-vision-crops.md
```

Read this file completely before beginning the analysis. Do not confuse
the instruction file with the screenshot or with the generated crop
artifacts.

## 3. Source-of-Truth and Evidence Hierarchy

Use the following hierarchy and keep the roles of the sources distinct.

1.  **Original screenshot --- visual authority**
    -   `references/reference.png` is the authoritative visual reference
        for the page's appearance and overall composition.
    -   Use it to understand global hierarchy, relationships between
        sections, visual context, and the appearance of visible
        elements.
    -   Never modify, replace, or treat a generated crop as a substitute
        for this file.
2.  **Measurements --- numerical authority**
    -   `measurements.json` is authoritative for numerical measurements
        explicitly extracted by the pipeline, including pixel
        dimensions, coordinates, DPR conversion data, and sampled HEX
        values when those values are present.
    -   Do not silently re-estimate, overwrite, or replace recorded
        values with visual guesses.
    -   If a value appears inconsistent with the screenshot, preserve
        the extracted value and report the discrepancy.
3.  **Crop manifest --- crop identity and coordinate authority**
    -   `crop_manifest.json` is authoritative for crop IDs, recorded
        source bounding boxes, crop types, relative paths, and
        confidence metadata when those fields are present.
    -   Preserve crop IDs exactly. Use the manifest's source coordinates
        to maintain traceability to the original screenshot.
    -   Do not invent missing manifest fields or assume a crop's
        dimensions or location.
4.  **Section and component crops --- focused visual evidence**
    -   Crops help reveal semantic and stylistic details that may be
        difficult to inspect at full-page scale.
    -   Use them to classify visible content, inspect component
        appearance, and compare repeated patterns.
    -   Crops do not supersede the original screenshot or provide more
        authoritative absolute measurements than the measurement data
        and manifest.

When sources disagree, do not guess which numerical value is correct.
Record the issue under `measurement_conflicts`, explain the evidence on
each side, and leave it unresolved unless the supplied data itself
establishes the answer.

## 4. Required Input Validation

Before visual analysis:

1.  Confirm that `references/reference.png` exists and can be opened as
    an image.
2.  Confirm that `measurements.json` exists and contains valid, readable
    JSON.
3.  Confirm that `crop_manifest.json` exists and contains valid,
    readable JSON.
4.  Resolve every crop path in the manifest relative to the manifest's
    documented base or project structure. Do not silently guess a
    different path.
5.  Check that referenced section and component crop files exist and can
    be opened.
6.  Record missing, unreadable, malformed, or unresolvable inputs.

If the primary screenshot, measurements file, or crop manifest is
missing or unreadable, stop the dependent analysis and report the
blocking issue. If individual crops are missing or unreadable, continue
with the available evidence but list every affected crop ID and path in
the output.

Do not create substitute input files or modify extraction artifacts to
make validation pass.

## 5. Processing Order

Follow this order so that detailed crop observations remain grounded in
the complete page.

### Step 1 --- Inspect the original screenshot

-   Inspect `references/reference.png` first.
-   Establish the overall page composition and visual hierarchy.
-   Identify the apparent reading order and broad regions without
    prematurely assigning semantic labels.
-   Note the screenshot's full dimensions and coordinate space from the
    supplied measurements.
-   Use the original screenshot as the global reference for every later
    step.

### Step 2 --- Inspect section crops

-   Inspect all available section crops in the order specified by the
    manifest.
-   Identify the likely semantic purpose of each section only when
    visible evidence supports the classification.
-   Preserve each section crop ID exactly.
-   Record its order, likely semantic label, confidence, and supporting
    observations.
-   Relate each section back to its source bounding box and position in
    the original screenshot.

### Step 3 --- Inspect component crops

-   Inspect all available component crops referenced by the manifest.
-   Assign a component type only when visible evidence supports it.
-   Candidates may be cards, buttons, panels, image containers, or false
    positives.
-   Preserve each component crop ID exactly.
-   Where possible, identify the containing or nearest relevant section
    using the section crop ID.
-   If the component's role is ambiguous, describe its visible
    characteristics and record the uncertainty instead of forcing a
    classification.

### Step 4 --- Analyze visual styling

Examine the evidence for:

-   Color usage and likely color roles
-   Typography hierarchy, weight, size relationships, and alignment
-   Surface fills and background relationships
-   Borders, dividers, corner radii, and visible shadows
-   Spacing and alignment patterns
-   Image treatment, icon appearance, and other visible decorative
    details

Use measured values from `measurements.json` where available. Clearly
distinguish those values from visual interpretations or estimates.

### Step 5 --- Identify repeated patterns

-   Compare components across the screenshot and crops.
-   Group visually consistent instances into candidate shared component
    families.
-   Record the crop IDs supporting each repeated pattern.
-   Do not assume that two elements share an implementation merely
    because they look similar.
-   Describe visual similarity, not unobservable source-code structure.

### Step 6 --- Consolidate and cross-check

-   Compare crop observations with the original screenshot.
-   Cross-check measured coordinates and dimensions against the manifest
    and measurement data.
-   Identify conflicting, incomplete, or ambiguous evidence.
-   Keep all findings traceable to crop IDs and, where available,
    original screenshot coordinates.
-   Prepare the required output files using the output contract below.

## 6. Analysis and Confidence Rules

### Measured facts versus inferences

Keep these categories separate:

-   **Measured fact:** explicitly present in `measurements.json` or
    `crop_manifest.json`.
-   **Visual observation:** directly visible in the original screenshot
    or a crop, such as alignment, shape, or apparent hierarchy.
-   **Inference:** an interpretation not directly established by the
    supplied evidence, such as a likely font family, component role,
    shadow treatment, or design rationale.
-   **Unknown:** information that cannot be established from the
    available screenshot and artifacts.

For inferred properties, include a confidence value and explain the
evidence. Do not present an inference as a measured fact.

### Specific restrictions

-   Do not invent measurements, colors, crop IDs, coordinates, or
    manifest entries.
-   Do not silently overwrite extracted numerical values.
-   Do not resolve conflicting measurements by guessing.
-   Do not invent invisible hover, focus, active, disabled, loading, or
    selected states.
-   Record only states that are visibly evidenced in the screenshot. A
    visible state may be described as `default` only when that is a
    reasonable description of the captured appearance; do not claim that
    other states were tested.
-   Do not infer source DOM, CSS, component implementation, or
    responsive rules from a single screenshot.
-   Do not claim a font family with certainty from visual appearance
    alone. Use a qualified guess and confidence where appropriate.
-   Do not assign semantic labels to section or component crops solely
    from their filenames.
-   Do not treat a crop's padded bounds as the exact bounds of the
    visible UI element unless the evidence establishes that
    relationship.

## 7. Output Directory and Required Deliverables

Write Phase 2 results only to:

``` text
output/reference-analysis/phase-2/
```

Create the directory if it does not exist. Do not overwrite or modify
the original screenshot, measurements, manifest, or crop files.

Generate these files:

  -----------------------------------------------------------------------
  File                                Purpose
  ----------------------------------- -----------------------------------
  `visual-analysis.md`                Human-readable explanation of page
                                      structure, visual hierarchy,
                                      styling observations, repeated
                                      patterns, and evidence

  `design-tokens.json`                Structured color-role mapping and
                                      typography analysis, separating
                                      measured values from inferred
                                      classifications

  `component-analysis.json`           Structured section classification,
                                      component classification and
                                      styling, repeated patterns,
                                      inferred properties, measurement
                                      conflicts, and design rationale

  `uncertainties.md`                  Missing evidence, ambiguous
                                      classifications, conflicting
                                      measurements, low-confidence
                                      inferences, and unresolved
                                      questions
  -----------------------------------------------------------------------

### 7.1 `visual-analysis.md`

Include:

-   Overall page composition and visual hierarchy
-   Section sequence and semantic interpretation
-   Important component types and their visible roles
-   Typography and color observations
-   Spacing, alignment, borders, radii, and shadows
-   Repeated visual patterns
-   Measurement conflicts and uncertain interpretations
-   References to relevant crop IDs and original screenshot coordinates
    where available

Clearly label measured facts, direct visual observations, and
inferences.

### 7.2 `design-tokens.json`

Return valid JSON. Use this structure as a guide:

``` json
{
  "color_role_mapping": [
    {
      "hex": "#FFFFFF",
      "role": "surface",
      "confidence": 0.95,
      "evidence": "Flat interior region visible in the screenshot",
      "source": "measurements.json"
    }
  ],
  "typography_analysis": {
    "font_category": "grotesk",
    "font_family_guess": "Inter",
    "confidence": 0.5,
    "hierarchy": [],
    "observations": []
  },
  "spacing_tokens": [],
  "border_tokens": [],
  "radius_tokens": [],
  "shadow_tokens": [],
  "other_visual_tokens": [],
  "measurement_conflicts": []
}
```

The values above are illustrative only. Do not reuse the example color,
font, role, or confidence unless the supplied evidence independently
supports it. Include only supported values. If a category cannot be
established, use an empty array or an explicit `null` where appropriate;
do not fabricate tokens.

### 7.3 `component-analysis.json`

Return valid JSON. Use this structure as a guide:

``` json
{
  "page_structure": [
    {
      "crop_id": "section-01",
      "semantic_label": "header",
      "order": 1,
      "confidence": 0.9,
      "source_bbox": null,
      "evidence": []
    }
  ],
  "component_classification": [
    {
      "crop_id": "surface-01",
      "component_name": "primary action",
      "semantic_type": "button",
      "parent_section_id": "section-02",
      "confidence": 0.85,
      "visible_states": ["default"],
      "source_bbox": null,
      "evidence": []
    }
  ],
  "component_styling": [],
  "repeated_patterns": [],
  "inferred_properties": [],
  "measurement_conflicts": [],
  "design_rationale": []
}
```

The values above are illustrative only. Preserve actual crop IDs from
the manifest. Use recorded source bounding boxes when available;
otherwise use `null`. Do not invent labels, component types, states,
coordinates, or measurements. For inferences, include confidence and
evidence.

### 7.4 `uncertainties.md`

Document:

-   Missing or unreadable input files and crops
-   Crop IDs that could not be classified confidently
-   Ambiguous component-to-section relationships
-   Conflicts between visual appearance and extracted measurements
-   Uncertain font-family or styling interpretations
-   Any conclusion that cannot be established from a static screenshot
-   Questions or additional evidence needed to resolve each uncertainty

For every issue, identify the affected file, crop ID, or coordinate
range when available. Do not silently omit unresolved issues.

## 8. Output Quality and Validation

Before completing Phase 2:

1.  Confirm that all four required output files exist in
    `output/reference-analysis/phase-2/`.
2.  Validate `design-tokens.json` and `component-analysis.json` as
    syntactically valid JSON.
3.  Confirm that every referenced crop ID exists in the crop manifest.
4.  Confirm that every reported source bounding box is supported by the
    manifest or measurement data.
5.  Confirm that measured values have not been replaced with visual
    estimates.
6.  Confirm that inferred properties include confidence and evidence.
7.  Confirm that unresolved conflicts and ambiguities are documented.
8.  Confirm that no original input or extraction artifact was modified.

Do not generate CSS, HTML, Tailwind, `DESIGN.md`, or `layout-spec.json`
in this phase. Phase 2 is for visual analysis and evidence-backed
documentation, not implementation.

## 9. Completion Report

When finished, report:

-   Whether all required inputs were validated
-   Number of section crops inspected
-   Number of component crops inspected
-   Number of missing or unreadable crops, with IDs and paths
-   Any measurement conflicts found
-   Any important low-confidence or unresolved interpretations
-   Paths to all four generated output files
-   Whether JSON validation passed

If an input or output requirement could not be completed, state that
explicitly. Do not claim full completion when required evidence is
missing.

## 10. Start

Begin by validating all input files and confirming the primary
screenshot path.

Proceed with the processing order only after the required primary inputs
have been verified.
