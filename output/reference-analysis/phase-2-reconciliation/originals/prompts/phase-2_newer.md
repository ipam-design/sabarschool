# Phase 2 — Screenshot Vision Analysis

## Execution Instructions

Execute Phase 2 — Screenshot Vision Analysis.

### Project Root

```text
.
```

### Primary Reference Screenshot

```text
reference.png
```

### Derived Analysis Artifacts

```text
output/reference-analysis/measurements.json
output/reference-analysis/crop_manifest.json
```

### Supporting Visual Evidence

```text
output/reference-analysis/crops/
```

### Phase Instructions

```text
prompts/phase-2-vision-crops.md
```

---

## 1. Important Source Hierarchy

1. **Primary Reference Screenshot**

   `references/reference.png` is the authoritative visual source of truth.

2. **Measurements**

   `measurements.json` contains extracted numerical measurements from the original screenshot.

3. **Crop Manifest**

   `crop_manifest.json` describes the locations, dimensions, and relationships of generated crops.

4. **Supporting Visual Evidence**

   Section and component crops are supporting visual evidence for detailed inspection.

## 2. Tasks

1. Read the Phase 2 instructions completely.
2. Inspect the original reference screenshot.
3. Read and validate `measurements.json`.
4. Read `crop_manifest.json`.
5. Inspect all referenced section and component crops.
6. Compare extracted measurements with visual evidence.
7. Identify inconsistencies and uncertain observations.
8. Preserve original screenshot coordinates.
9. Distinguish measured values from visual estimates.
10. Never treat a generated crop as a replacement for the original screenshot.

## 3. Output Directory

Save all Phase 2 results in:

```text
output/reference-analysis/phase-2/
```

### Required Output Files

| File | Purpose |
|---|---|
| `visual-analysis.md` | Comprehensive visual analysis of the reference screenshot |
| `design-tokens.json` | Extracted colors, typography, spacing, borders, shadows, and other design tokens |
| `component-analysis.json` | Detailed analysis of identified UI components |
| `uncertainties.md` | Ambiguous observations, inconsistencies, and unresolved questions |

## 4. Constraints

- Never modify `references/reference.png`.
- Never modify the original extraction artifacts.
- Never invent measurements.
- Never silently resolve conflicting evidence.
- Report missing or unreadable crops.
- Maintain traceability to original screenshot coordinates.

## 5. Execution

Begin by validating all input files.

Do not proceed with visual analysis until the required input files have been verified.
