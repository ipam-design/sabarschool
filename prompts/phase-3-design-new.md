# PHASE 3 — GENERATE DESIGN SYSTEM & LAYOUT SPECIFICATION

## 1. OBJECTIVE

Execute Phase 3 of the screenshot-to-code reverse engineering workflow.

The primary objective is to produce TWO separate artifacts with distinct responsibilities:

1. `DESIGN.md` — reusable visual language and design tokens.
2. `output/layout-spec.json` — page-specific section/component geometry and semantic structure.

These artifacts will serve as the foundation for Phase 4 implementation.

**Important architectural principle:**

- `assemble_specs.py` is the primary deterministic execution tool for generating `layout-spec.json`.
- Pi Agent is responsible for generating `DESIGN.md`, orchestrating execution, validating both artifacts, performing visual consistency checks, and reporting findings.
- Do not unnecessarily reproduce functionality already implemented in `assemble_specs.py`.
- Do not introduce additional Python scripts unless an existing implementation genuinely cannot perform a required operation.

Phase 3 is exclusively about design-system extraction, layout specification generation, and validation.

Do not implement the website or write application components during this phase.

---

## 2. PROJECT ROOT AND AUTHORITATIVE INPUTS

PROJECT ROOT:

`.`

PRIMARY VISUAL REFERENCE:

`references/reference.png`

PHASE 1 OUTPUT:

`output/measurements.json`

PHASE 2 OUTPUT:

Use the authoritative Phase 2 analysis artifacts and their actual paths established by the project workflow.

EXPECTED PHASE 2 ARTIFACTS INCLUDE:

- `design_analysis.json`
- `crop_manifest.json`

PRIMARY EXECUTION SCRIPT:

`assemble_specs.py`

EXPECTED PHASE 3 OUTPUTS:

1. `DESIGN.md`
2. `output/layout-spec.json`

Before executing anything, inspect the project directory and determine the actual locations of all required inputs and scripts.

Do not assume filenames or directory structures that contradict the existing project.

### Source-of-truth hierarchy

Use the following priority:

1. `reference.png` — authoritative visual reference.
2. Phase 1 measurements — authoritative source for measured geometry and dimensions.
3. Phase 2 visual analysis — authoritative supporting interpretation of visual structure, styling, and component relationships.
4. `crop_manifest.json` — authoritative source for crop identities and parent relationships.
5. Generated Phase 3 artifacts — derived outputs that must remain consistent with the preceding sources.

Do not silently modify authoritative Phase 1 or Phase 2 artifacts.

---

## 3. ARTIFACT A — DESIGN.md

### 3.1 Objective

Generate `DESIGN.md` as the reusable visual language and design-system specification extracted from the reference screenshot.

This artifact describes how the interface looks and how its visual properties should be reused.

It must not contain page-specific component coordinates, bounding boxes, or one-off screenshot dimensions.

### 3.2 Required schema

Follow the installed `@google/design.md` alpha schema exactly.

Before generating the file:

1. Inspect the available `@google/design.md` implementation or installed tooling.
2. Confirm the current CLI schema if available.
3. Inspect any relevant schema documentation or examples.
4. Do not assume undocumented fields or invent unsupported schema properties.

Begin the document with YAML front matter delimited by `---`.

Ensure that the generated document conforms to the verified schema.

If the current schema cannot be verified, report the limitation rather than inventing schema fields.

### 3.3 Design-system extraction rules

Extract only visual properties supported by the screenshot and available analysis evidence.

**A. Colors**

- Include only colors supported by measured palette evidence.
- Preserve exact quoted six-digit HEX values.
- Distinguish primary, secondary, background, surface, border, text, and other roles only when evidence supports those distinctions.
- Do not invent colors to complete a conventional design system.

**B. Typography**

- Extract visible typography characteristics where evidence supports them.
- Include font family, size, weight, line height, and other relevant properties when supported.
- Font family is a best-guess inference.
- State the inferred font category and confidence in prose.
- Do not present an inferred font family as a verified fact.

**C. Rounded corners and shapes**

- Include rounded-corner tokens only when supported by visual or measurement evidence.
- Preserve meaningful distinctions between different corner-radius categories.
- Do not invent shape tokens.

**D. Spacing**

- Extract reusable spacing tokens only when evidence supports them.
- Distinguish observed spacing values from inferred reusable spacing conventions.
- Do not create arbitrary spacing scales merely to complete the design system.

**E. Elevation and depth**

- Document shadows, borders, layering, and elevation only when visible evidence supports them.
- Do not invent shadow levels or elevation conventions.

**F. Components**

- Document visually identifiable component patterns.
- Describe reusable component styling and visual conventions.
- Include component states only when those states are visible in the screenshot.
- Never invent hover, focus, active, selected, disabled, or other interaction states that cannot be established from the available evidence.

### 3.4 Token references

- Use `{colors.x}` and `{rounded.x}` references where supported by the verified schema.
- Maintain consistent token naming.
- Avoid duplicating numeric token values unnecessarily in prose.
- Explain token roles and appropriate usage in prose.

### 3.5 Canonical body sections

Include the following sections when applicable:

1. Overview
2. Colors
3. Typography
4. Layout
5. Elevation & Depth
6. Shapes
7. Components
8. Do's and Don'ts

Only include sections supported by available evidence.

Do not fabricate information simply to populate every section.

### 3.6 DESIGN.md exclusion rules

The following information must NOT appear as design tokens:

- Per-component x/y coordinates.
- Individual component bounding boxes.
- One-off screenshot dimensions.
- Page-specific element positioning.
- Crop-specific coordinates.
- Individual component geometry.

Such information belongs in `layout-spec.json`.

---

## 4. ARTIFACT B — layout-spec.json

### 4.1 Objective

Generate a structured, machine-readable specification describing the page-specific layout and component structure.

This artifact describes where interface elements are located, their dimensions, their relationships, and their semantic identities.

Use `assemble_specs.py` as the primary generation mechanism.

### 4.2 Input responsibilities

Use the following sources:

| Input | Responsibility |
|---|---|
| `measurements.json` | Measured geometry and dimensions |
| `crop_manifest.json` | Crop identities and parent relationships |
| `design_analysis.json` | Semantic labels and component classifications |
| `reference.png` | Authoritative visual reference |

### 4.3 Geometry rules

- Geometry must come from `measurements.json` and/or `crop_manifest.json`.
- Semantic labels and component classifications may come from `design_analysis.json`.
- Keep original screenshot pixel coordinates and CSS-pixel estimates distinct.
- Preserve crop IDs and parent relationships.
- If a measurement is absent, use null or omit it according to the existing schema.
- Never estimate a missing value merely to make the specification appear complete.
- Keep unresolved candidates and measurement conflicts visible.
- Never allow VLM-derived geometry to overwrite Python-measured geometry.

### 4.4 Layout structure

Preserve the available information about:

- Major page sections.
- Containers and nested containers.
- Component hierarchy.
- Parent-child relationships.
- Element positioning.
- Widths and heights.
- Horizontal and vertical alignment.
- Semantic component identities.
- Crop relationships.

Do not invent component relationships that cannot be supported by the source artifacts.

### 4.5 DESIGN.md and layout-spec.json separation

Maintain strict separation between the two artifacts.

| Property | DESIGN.md | layout-spec.json |
|---|---|---|
| Color tokens | Yes | Reference only when schema supports it |
| Typography conventions | Yes | Page-specific assignments if supported |
| Spacing tokens | Yes | Measured spacing and geometry |
| Rounded-corner tokens | Yes | Page-specific geometry if supported |
| Component styling conventions | Yes | Semantic component classification |
| Component coordinates | No | Yes |
| Bounding boxes | No | Yes |
| Parent-child relationships | No | Yes |
| Crop IDs | No | Yes |

Do not duplicate page-specific geometry inside `DESIGN.md`.

Do not turn `layout-spec.json` into a second design-token document.

---

## 5. EXECUTION PROCEDURE

### STEP 1 — PREFLIGHT VALIDATION

Inspect the project structure and verify the availability of:

- `reference.png`
- Phase 1 measurement output.
- Phase 2 design analysis.
- Phase 2 crop manifest.
- `assemble_specs.py`
- Relevant configuration files.
- Required dependencies and schema documentation.

Check:

1. All required input files exist.
2. JSON inputs are syntactically valid.
3. Required fields are present.
4. Referenced files and paths resolve correctly.
5. The assembly script is executable in the available Python environment.
6. The `@google/design.md` alpha schema can be inspected or verified.
7. No unexpected conflicts exist with previously generated Phase 3 artifacts.

If an essential input is missing, stop and report the problem.

Do not fabricate missing measurements, analysis results, or schema requirements.

### STEP 2 — INSPECT THE ASSEMBLY SCRIPT

Read `assemble_specs.py` before executing it.

Determine:

- Its expected command-line arguments.
- Its input file requirements.
- Its output destination.
- Its supported configuration options.
- Its validation behavior.
- Its error-handling behavior.
- Whether it supports crop manifest integration.

Use the existing implementation as the source of truth.

Do not assume command-line arguments without inspecting the script.

Do not modify the script merely to accommodate an assumed workflow.

### STEP 3 — GENERATE DESIGN.md

Using `reference.png`, Phase 1 measurements, and Phase 2 analysis:

1. Extract the supported visual language.
2. Identify reusable design tokens.
3. Determine supported color roles.
4. Document typography characteristics.
5. Identify spacing and shape conventions.
6. Document visible elevation and depth characteristics.
7. Identify visually supported component patterns.
8. Record uncertainties and inferred properties.
9. Validate the document against the installed `@google/design.md` alpha schema.

Generate:

`DESIGN.md`

Place it in the project root unless the existing project structure explicitly establishes another authoritative location.

Important:

- Do not use `assemble_specs.py` to generate DESIGN.md unless its existing implementation explicitly supports this responsibility.
- Do not invent missing tokens.
- Do not add page-specific coordinates.
- Do not silently replace an existing authoritative DESIGN.md.
- If a previous version exists, inspect it and report how it will be handled before overwriting it.

### STEP 4 — GENERATE layout-spec.json

Execute `assemble_specs.py` using the actual paths and arguments established during inspection.

The intended operation is:

Combine:

- Phase 1 measurements.
- Phase 2 visual analysis.
- Crop manifest, if supported by the existing script.

Generate:

`output/layout-spec.json`

Use the existing implementation.

If execution fails:

1. Capture the complete error message.
2. Identify the actual cause.
3. Determine whether it is an input, path, dependency, configuration, or implementation problem.
4. Apply only a necessary and minimal correction.
5. Preserve original source artifacts.
6. Re-execute and verify the result.

Do not create a parallel specification-generation implementation.

If the existing script does not support an essential input, report that limitation rather than silently changing its behavior or inventing a replacement workflow.

### STEP 5 — STRUCTURAL VALIDATION

Validate both generated artifacts independently.

**A. DESIGN.md validation**

Check:

- YAML front matter exists and is properly delimited.
- The verified alpha schema is followed.
- Color tokens have measured evidence.
- Six-digit HEX values are preserved exactly.
- Typography descriptions distinguish inference from observation.
- Rounded, spacing, and component tokens are evidence-based.
- Component states are not invented.
- Token references follow the supported schema.
- Canonical sections are included where applicable.
- Page-specific coordinates and bounding boxes are absent.

**B. layout-spec.json validation**

Check:

- JSON is valid.
- The file is non-empty.
- Its structure matches the intended specification schema.
- Element positions are represented correctly.
- Widths and heights are present where required.
- Coordinate systems are consistent.
- Parent-child relationships are structurally valid.
- Crop IDs are preserved.
- No unexpected duplicate or orphaned elements exist.
- Missing measurements remain null or omitted.
- Unresolved candidates and measurement conflicts remain visible.

Only validate fields and relationships that actually belong to the respective schemas.

Do not invent additional schema requirements.

### STEP 6 — CROSS-ARTIFACT CONSISTENCY CHECKS

Perform the following checks:

1. Every semantic crop ID must exist in the crop manifest.
2. No VLM-derived geometry may overwrite Python-measured geometry.
3. No one-off page coordinates belong in design tokens.
4. No token should exist solely because a schema example contains it.
5. Design tokens and layout geometry must remain separate.
6. Semantic component classifications should not contradict the available visual evidence.
7. DESIGN.md must describe reusable visual conventions rather than individual screenshot positions.
8. layout-spec.json must preserve page-specific geometry rather than duplicate the design system.

Record any conflicts explicitly.

Do not silently resolve conflicts by inventing values.

### STEP 7 — VISUAL CONSISTENCY REVIEW

Perform an independent review of both artifacts against `reference.png`.

Use Phase 1 and Phase 2 artifacts as supporting evidence.

**For DESIGN.md, focus on:**

- Overall visual language.
- Color palette.
- Typography.
- Spacing conventions.
- Shapes and corner treatments.
- Elevation and depth.
- Component styling patterns.

**For layout-spec.json, focus on:**

- Overall page structure.
- Major containers and sections.
- Horizontal and vertical alignment.
- Element positioning.
- Relative dimensions and spacing.
- Component hierarchy.
- Major visual groupings.

Important:

- Do not demand pixel-perfect reconstruction from these artifacts alone.
- Do not treat inferred visual properties as directly measured facts.
- Do not overwrite measured values merely because an interpretation appears more visually appealing.
- Record disagreements between sources explicitly.
- Preserve uncertainty rather than inventing precision.

If visual inspection cannot be completed due to unavailable tools or missing artifacts, report that limitation honestly.

### STEP 8 — FINAL VALIDATION AND ARTIFACT CHECK

Verify that both expected outputs exist:

`DESIGN.md`

`output/layout-spec.json`

Check that:

- Both artifacts are readable.
- Both artifacts contain the expected information.
- Both artifacts follow their respective responsibilities.
- Both artifacts are consistent with the authoritative source files.
- No authoritative input files were unintentionally modified.
- No unrelated project files were modified.
- Both artifacts are ready to serve as inputs for Phase 4.

Do not declare Phase 3 complete if essential validation has failed.

---

## 6. EXECUTION CONSTRAINTS

Follow these rules throughout Phase 3:

1. Do not implement HTML, CSS, JavaScript, React, or other application code.
2. Do not begin Phase 4.
3. Do not perform Phase 5 visual verification.
4. Do not regenerate Phase 1 measurements.
5. Do not repeat Phase 2 screenshot analysis.
6. Do not create unnecessary helper scripts.
7. Do not replace `assemble_specs.py` with an alternative implementation.
8. Do not silently change authoritative input artifacts.
9. Do not fabricate missing information.
10. Do not invent design tokens.
11. Do not invent component states.
12. Do not put page-specific coordinates in DESIGN.md.
13. Do not allow VLM geometry to overwrite Python measurements.
14. Do not claim successful validation without actually performing it.

If a genuine blocker prevents completion, stop at the relevant step and report it.

Minimal corrections to existing tooling are permitted only when necessary to execute Phase 3 correctly.

---

## 7. REQUIRED COMPLETION REPORT

At the end of Phase 3, provide a concise but technically informative report.

Use this structure:

# PHASE 3 — EXECUTION REPORT

### 1. Execution Status

Report one of:

- COMPLETE
- COMPLETE WITH LIMITATIONS
- BLOCKED
- FAILED

### 2. Input Verification

| Input | Status | Notes |
|---|---|---|
| reference.png | | |
| Phase 1 measurements | | |
| Phase 2 design analysis | | |
| Phase 2 crop manifest | | |
| assemble_specs.py | | |
| @google/design.md schema | | |

### 3. Execution Details

Report:

- Actual command executed.
- Python environment used.
- DESIGN.md generation method.
- Execution result.
- Any corrections applied.

### 4. Generated Artifacts

| Artifact | Status | Description |
|---|---|---|
| DESIGN.md | | Reusable visual language and design tokens |
| output/layout-spec.json | | Page-specific geometry and semantic structure |

Include actual file sizes and relevant structural information where available.

### 5. DESIGN.md Validation Results

| Validation | Result | Findings |
|---|---|---|
| YAML front matter | | |
| Alpha schema compliance | | |
| Color evidence | | |
| Typography evidence | | |
| Spacing and shape tokens | | |
| Component states | | |
| Token references | | |
| Coordinate exclusion | | |

### 6. layout-spec.json Validation Results

| Validation | Result | Findings |
|---|---|---|
| JSON integrity | | |
| Schema consistency | | |
| Geometry consistency | | |
| Element relationships | | |
| Crop ID preservation | | |
| Phase 1 consistency | | |
| Phase 2 consistency | | |
| Screenshot consistency | | |

### 7. Cross-Artifact Consistency

Report:

- Design tokens versus layout geometry.
- Crop manifest consistency.
- Semantic classification consistency.
- Python measurements versus VLM geometry.
- Any unresolved discrepancies.

### 8. Discrepancies and Limitations

List only meaningful problems, inconsistencies, uncertainties, or limitations.

If none exist, explicitly state that no significant discrepancies were identified.

### 9. Final Assessment

Explain whether:

- DESIGN.md is sufficiently reliable as the reusable design-system specification.
- layout-spec.json is sufficiently reliable as the page-specific layout specification.
- Both artifacts are suitable inputs for Phase 4.

Do not overstate confidence.

---

## 8. APPROVAL GATE

After completing the report:

**STOP. DO NOT PROCEED TO PHASE 4.**

Wait for explicit human approval.

The human reviewer will inspect:

- Generated DESIGN.md.
- Generated output/layout-spec.json.
- Schema compliance.
- Validation results.
- Any unresolved discrepancies.
- Overall suitability for implementation.

Only proceed to Phase 4 after explicit authorization.

---

## FINAL INSTRUCTION

Execute Phase 3 now.

Prioritize correctness, traceability, evidence-based design extraction, and preservation of authoritative source data over speed.

Produce TWO independent artifacts:

1. `DESIGN.md` — reusable visual language and design tokens.
2. `output/layout-spec.json` — page-specific layout and component specification.

Use Pi Agent for orchestration, design-system extraction, independent validation, and reporting.

Use `assemble_specs.py` as the primary deterministic layout-specification generation mechanism.

Ensure both artifacts are structurally valid, consistent with their source artifacts, and sufficiently reliable for Phase 4.

Do not confuse successful script execution with successful Phase 3 completion.

Do not confuse a valid design system with a valid page-specific layout specification.

**Both deliverables must pass their respective validation requirements before Phase 3 can be declared complete.**
