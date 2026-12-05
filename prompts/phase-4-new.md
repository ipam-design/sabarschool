# Phase 4 --- Frontend Implementation and Browser Screenshot

## 1. Purpose

Phase 4 has one practical objective:

1.  Produce a functioning frontend implementation of the approved Phase
    3 design specification.
2.  Run that frontend in a real browser and produce an actual
    browser-rendered screenshot.

Phase 4 is not intended to prove pixel-perfect visual similarity. That
comparison and refinement belong to Phase 5.

Keep the workflow focused on producing these two deliverables. Do not
add a separate acceptance-checklist exercise, extensive quality-audit
process, or unnecessary reporting requirements.

## 2. Inputs from Previous Phases

Use the existing Phase 1--3 artifacts as the implementation references:

-   `reference.png` --- original screenshot.
-   Phase 1 measurement outputs --- measured screenshot dimensions and
    positions, where available.
-   Phase 2 analysis and crop outputs --- visual observations and
    supporting image evidence.
-   `DESIGN.md` --- design language, colors, typography, spacing, and
    reusable design rules.
-   `layout-spec.json` --- page hierarchy, sections, elements, layout
    relationships, and geometry.

Use the actual filenames and paths in the project if they differ from
these examples.

### Source-of-truth rules

-   Treat the approved Phase 3 specifications as the primary
    implementation authority.
-   Use the original screenshot and Phase 2 crops as visual evidence
    when interpreting the specifications.
-   Do not independently redesign the page or reinterpret the screenshot
    from scratch.
-   Do not silently change `DESIGN.md` or `layout-spec.json` to make
    implementation easier.
-   If a specification is incomplete or uncertain, make the smallest
    reasonable implementation assumption supported by the available
    evidence and document it briefly.
-   Do not invent measurements and present them as measurements
    extracted from the screenshot.
-   Preserve known limitations from earlier phases. An unknown component
    boundary is not, by itself, a reason to stop implementation.

## 3. Stage 4.1 --- Design Linting and Preparation

Perform only the validation needed to use the Phase 3 specifications
safely in frontend development.

### Inspect

-   Confirm that `layout-spec.json` can be parsed.
-   Check for obvious structural problems, such as missing required
    fields, invalid element references, or duplicate IDs.
-   Check that referenced design tokens and assets can be identified.
-   Identify contradictions between `DESIGN.md` and `layout-spec.json`
    that would materially affect implementation.
-   Distinguish genuine errors from documented uncertainty or missing
    measurements.

Do not turn this stage into a broad design-quality review. Do not reject
the project merely because some details cannot be determined from the
screenshot.

### Prepare

Where useful, convert the approved design tokens into a shared CSS file,
for example:

``` css
:root {
  --color-primary: #2563eb;
  --color-background: #ffffff;
  --color-text-primary: #171717;

  --font-family-primary: "Inter", sans-serif;

  --spacing-sm: 8px;
  --spacing-md: 16px;
  --spacing-lg: 24px;

  --radius-card: 12px;
  --radius-button: 8px;
}
```

The values above are illustrative only. Use the actual values from the
project's approved design specification; do not copy these example
values unless they match the evidence.

### Output

-   A usable CSS design-token file, if needed by the implementation.
-   A short note describing only issues that materially affect frontend
    development.

If no material issue blocks implementation, proceed to Stage 4.2.

## 4. Stage 4.2 --- Frontend Development

Build the webpage using the project's existing frontend stack where one
is already established. If no stack exists, use a practical setup such
as React with Vite.

### Implementation approach

Work from the outside of the page inward:

1.  Establish the page root, overall container, and major layout
    regions.
2.  Implement the main sections in the order defined by
    `layout-spec.json`.
3.  Implement section-level layout, dimensions, positioning, and
    relationships.
4.  Implement smaller elements such as headings, text, buttons, cards,
    icons, and images.
5.  Apply the design tokens and typography from `DESIGN.md`.
6.  Add only the interactions required by the specified interface.
7.  Ensure the page can render at the reference screenshot's viewport
    dimensions.

### Implementation rules

-   Follow the specified page hierarchy and section order.
-   Reuse shared components and design tokens where appropriate.
-   Use the supplied assets rather than substituting unrelated assets.
-   Keep the implementation readable and maintainable, but avoid
    unnecessary abstraction.
-   Preserve specification IDs in the DOM where practical, for example:

``` jsx
<section
  data-spec-id="section-hero"
  className="hero-section"
>
  {/* Section content */}
</section>
```

-   When exact geometry is unavailable, use the best evidence-supported
    implementation and record the assumption. Do not pretend it was
    measured.
-   Do not spend this phase iteratively tuning every pixel. Detailed
    visual discrepancy correction is Phase 5's responsibility.

### Required result

A frontend application that starts and renders the reconstructed page in
a browser.

## 5. Stage 4.3 --- Playwright Browser Execution and Screenshot Capture

Use Playwright to launch the frontend in a real browser, verify that it
renders, and capture the actual result.

Playwright is being used here primarily as a browser execution and
screenshot tool. Keep automated checks practical and limited to problems
that could prevent a usable screenshot or indicate that the application
failed to render.

### A. Start the application

Use the project's existing start command. For a Vite project, an example
is:

``` bash
npm run dev -- --host 127.0.0.1
```

Configure Playwright to launch or reuse the development server. Do not
assume a port without checking the project's actual configuration.

### B. Open the page in Chromium

Set the browser viewport to the same width and height as the reference
screenshot.

Example:

``` javascript
await page.setViewportSize({
  width: 1440,
  height: 900
});

await page.goto("http://127.0.0.1:5173");
```

The dimensions and URL are examples. Use the actual reference dimensions
and application URL.

### C. Wait for the page to be ready

Before capturing the screenshot:

-   Wait for the page to load.
-   Wait for required fonts and images to finish loading where possible.
-   Allow essential layout rendering to settle.
-   Avoid unnecessary fixed delays when a reliable readiness condition
    can be used.

Example:

``` javascript
await page.goto("http://127.0.0.1:5173");

await page.evaluate(async () => {
  await document.fonts.ready;

  const images = Array.from(document.images);

  await Promise.all(
    images.map(image => {
      if (image.complete) return Promise.resolve();

      return new Promise(resolve => {
        image.addEventListener("load", resolve, { once: true });
        image.addEventListener("error", resolve, { once: true });
      });
    })
  );
});
```

### D. Capture the browser-rendered screenshots

Capture at least the reference-sized viewport screenshot:

``` javascript
await page.screenshot({
  path: "phase-4/playwright/rendered-viewport.png",
  fullPage: false
});
```

Also capture the full page when useful:

``` javascript
await page.screenshot({
  path: "phase-4/playwright/rendered-fullpage.png",
  fullPage: true
});
```

The viewport screenshot is the primary output for Phase 5 because it can
be compared with the original screenshot at matching dimensions.

### E. Basic execution checks

Only perform checks that help establish that the page rendered
successfully:

-   The application starts and the page opens.
-   The page is not blank.
-   The main page content is present.
-   Required images and fonts are not obviously missing.
-   There is no critical JavaScript error preventing rendering.

Do not make an extensive test suite, exhaustive interaction audit, or
visual-difference report a prerequisite for completing Phase 4. Those
are outside this phase's essential objective.

If a problem prevents the page from rendering or capturing correctly,
fix it and run Playwright again.

## 6. Output Structure

Keep Phase 4 outputs separate from the original Phase 1--3 evidence and
specifications.

An example structure:

``` text
project/
├── reference.png
├── phase-1/
├── phase-2/
├── phase-3/
│   ├── DESIGN.md
│   └── layout-spec.json
└── phase-4/
    ├── frontend/
    │   ├── src/
    │   ├── public/
    │   ├── package.json
    │   └── ...
    ├── lint/
    │   └── theme.css
    ├── playwright/
    │   ├── rendered-viewport.png
    │   └── rendered-fullpage.png
    └── PHASE-4-REPORT.md
```

Adapt this structure to the existing project rather than moving or
duplicating files unnecessarily.

## 7. Phase 4 Report

Write a concise `PHASE-4-REPORT.md`.

The report should answer only these questions:

1.  Where is the functioning frontend?
2.  What command starts it?
3.  Which URL and viewport were used for browser execution?
4.  Where is the actual browser-rendered viewport screenshot?
5.  Where is the full-page screenshot, if generated?
6.  Were there any unresolved issues that prevented or affected
    rendering?

Do not produce a long narrative or a broad quality scorecard.

## 8. Definition of Completion

Phase 4 is complete when both required outputs exist:

### Deliverable 1 --- Functioning frontend

-   The frontend application starts.
-   The reconstructed page renders in a real browser.
-   No blocking error prevents the page from being displayed.

### Deliverable 2 --- Actual browser-rendered screenshot

-   Playwright has opened the implemented page.
-   The screenshot was captured from the real browser rendering, not
    generated or mocked.
-   The viewport screenshot uses the same dimensions as the original
    reference.
-   The screenshot file exists at the reported project path.

These are the essential completion conditions. Do not introduce
additional approval checklists or unrelated requirements.

## 9. Boundary Between Phase 4 and Phase 5

Keep the responsibilities separate.

**Phase 4:**

-   Validate enough of the design specification to implement it.
-   Build the frontend.
-   Run the frontend in a browser using Playwright.
-   Produce the actual browser-rendered screenshot.

**Phase 5:**

-   Compare the original screenshot with the rendered screenshot.
-   Generate overlays and difference maps.
-   Measure visual discrepancies.
-   Identify mismatched geometry, typography, spacing, colors, and
    assets.
-   Refine the frontend based on comparison evidence.
-   Repeat browser capture and comparison until the visual-fidelity
    objective is reached.

Do not turn Phase 4 into Phase 5. The purpose of Phase 4 is to produce
the functioning frontend and its real browser-rendered screenshot so
Phase 5 has the correct inputs.
