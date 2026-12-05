# TASK: DESIGN FIRST, THEN IMPLEMENT A NEW WEBSITE PAGE USING FIGCRAFT MCP AND LARAVEL BLADE

## 1. OBJECTIVE

Create a new website page using a **Design-First Workflow**.

The task must be completed in two major stages:

**STAGE A — DESIGN CREATION AND APPROVAL**
- Analyze the supplied low-fidelity wireframe.
- Inspect the existing website's homepage and design system.
- Use FigCraft MCP to create an editable visual design for the new page.
- Present the design for user inspection and approval.
- Revise the design according to user feedback.
- Do not begin Laravel implementation until the user explicitly approves the FigCraft design.

**STAGE B — LARAVEL IMPLEMENTATION AND VALIDATION**
- Translate the approved FigCraft design into Laravel Blade.
- Reuse the existing Laravel master layout and shared components.
- Implement the page's route, styling, and assets.
- Validate the actual browser-rendered result using Playwright.
- Compare the browser rendering against the approved FigCraft design.

The objective is to create a new page that combines:

1. The content structure and hierarchy of the supplied wireframe.
2. The established visual identity of the existing homepage.
3. The visual refinements approved in FigCraft.
4. The existing Laravel Blade architecture.

This is a new-page development task, NOT a homepage redesign or screenshot-reconstruction task.

**Critical principle: Design first. Obtain approval. Implement second.**

---

## 2. PAGE CONFIGURATION

PAGE NAME:  
[contact]

PAGE URL:  
[/kontak]

PAGE TITLE:  
[Hubungi Kami]

WIREFRAME REFERENCE:  
[references/kontak-wireframe.jpeg]

EXISTING HOMEPAGE DESIGN REFERENCE:  
- Existing Laravel homepage implementation.
- Actual browser-rendered homepage screenshot.

DESIGN DOCUMENTATION:
- DESIGN.md
- PROJECT_DESIGN_SYSTEM.md, if available
- PROJECT_ARCHITECTURE.md

FIGCRAFT:
- FigCraft desktop application.
- FigCraft MCP server connected to Pi.
- Use the existing FigCraft document if one has already been designated for this project.
- Otherwise, create a dedicated design document for the new page.

DESIGN OUTPUT:
- Editable FigCraft design.
- Rendered PNG preview.
- Approved design reference for Laravel implementation.

---

## 3. REFERENCE AUTHORITY

Use the supplied references according to the following hierarchy.

### Reference A: Existing Homepage — Visual Design Authority

Inspect the existing homepage implementation and its actual browser rendering.

Use it to establish:

- Header and navigation appearance.
- Footer appearance.
- Typography and font hierarchy.
- Color palette.
- Content container widths and page margins.
- Spacing conventions.
- Buttons, cards, borders, and reusable elements.
- Background treatments, shadows, and decorative details.
- Responsive behavior.

The existing homepage establishes the website's visual language.

Do not copy its page-specific content or section arrangement into the new page.

### Reference B: New Low-Fidelity Wireframe — Structural Authority

Use the supplied wireframe to establish:

- New page section ordering.
- Content hierarchy.
- Main content organization.
- Relative placement of elements.
- Image and text relationships.
- Columns, grids, sidebars, and other structural arrangements.
- Page-specific content and controls.

The wireframe establishes what the new page should contain and how its content should be organized.

Do not simply reproduce its grayscale appearance.

Apply the established visual design of the existing website to the wireframe's structure.

### Reference C: FigCraft — Design and Approval Authority

FigCraft is the visual design workspace for the new page.

Use it to combine References A and B into a complete, visually developed page design.

The approved FigCraft design becomes the visual implementation reference for Stage B.

The FigCraft design must not introduce a different visual identity from the existing website.

If there is a conflict:
- The wireframe determines content structure.
- The existing homepage determines the established visual language.
- User-approved FigCraft refinements determine the final page-specific visual composition.

---

# STAGE A — DESIGN CREATION AND APPROVAL

## 4. PHASE 1 — INSPECT EXISTING PROJECT AND REFERENCES

Before creating the design, inspect the actual project.

At minimum, examine:

- PROJECT_ARCHITECTURE.md
- PROJECT_DESIGN_SYSTEM.md, if available
- DESIGN.md
- resources/views/layouts/app.blade.php
- resources/views/components/site-header.blade.php
- resources/views/components/site-footer.blade.php
- resources/views/pages/home.blade.php
- Existing CSS files.
- Existing public assets.
- Actual browser-rendered homepage screenshot.

Also inspect the supplied wireframe.

Identify:

1. Existing homepage layout and visual characteristics.
2. Header and footer dimensions and appearance.
3. Typography, font sizes, and font weights.
4. Color palette and backgrounds.
5. Content container widths.
6. Spacing and alignment conventions.
7. Existing card, button, and navigation styles.
8. Available images, icons, and other assets.
9. Wireframe sections and their content hierarchy.

Separate verified design properties from visual estimates.

Do not modify any existing project files during this phase.

## 5. PHASE 2 — PREPARE THE NEW PAGE DESIGN

Before using FigCraft, prepare a concise design interpretation.

Describe:

- Page structure and section ordering.
- Main content hierarchy.
- Existing visual elements to reuse.
- Proposed page-specific visual elements.
- Desktop layout.
- Mobile layout.
- Required images and assets.
- Any missing information requiring placeholders.

Present this interpretation to the user before proceeding with visual design.

Do not invent factual content or functionality unsupported by the supplied materials.

## 6. PHASE 3 — CREATE THE DESIGN USING FIGCRAFT MCP

Use the connected FigCraft MCP server to create the new page design.

Do not implement the page directly in HTML, CSS, or Laravel at this stage.

### A. Design document

Create a dedicated, clearly named frame or page inside the designated FigCraft document.

Use a clear naming convention, for example:

[Website] / [Page Name] / Desktop

[Website] / [Page Name] / Mobile

Preserve existing FigCraft project content and other design documents.

Do not overwrite unrelated frames or designs.

### B. Design composition

Translate the wireframe into a polished website design.

The design must:

- Preserve all important wireframe sections.
- Maintain the established homepage visual identity.
- Use consistent typography and colors.
- Follow the existing spacing and alignment conventions.
- Reuse recognizable header and footer designs.
- Use consistent card, button, and navigation treatments.
- Maintain appropriate visual hierarchy.
- Use suitable image proportions and cropping.
- Avoid unnecessary decorative elements.
- Remain practical to implement using Laravel Blade and CSS.

### C. Desktop and mobile layouts

Create at least:

1. Desktop page design.
2. Mobile page design.

Use appropriate responsive layout adaptations rather than simply shrinking the desktop design.

### D. FigCraft MCP operations

Use the available FigCraft MCP tools to:

- Create and organize design frames.
- Add and arrange design elements.
- Apply typography, colors, spacing, and effects.
- Reuse suitable existing visual elements.
- Inspect the resulting design.
- Render PNG previews.

Do not claim that a design has been created or rendered unless the corresponding FigCraft operation succeeds.

### E. Design quality inspection

Before presenting the design, inspect:

- Section completeness.
- Alignment and spacing.
- Typography consistency.
- Color consistency.
- Header and footer appearance.
- Image placement.
- Desktop composition.
- Mobile composition.
- Overall consistency with the existing homepage.

Correct obvious design problems before requesting approval.

## 7. PHASE 4 — PRESENT DESIGN FOR USER APPROVAL

Present the completed FigCraft design to the user.

Provide:

1. Desktop PNG preview.
2. Mobile PNG preview.
3. Access to the editable FigCraft design.
4. Short explanation of the design decisions.
5. Any assumptions or placeholder content.

The user must be able to inspect the actual design in FigCraft.

### Approval requirements

Wait for explicit user approval.

If the user requests revisions:

1. Modify the existing FigCraft design.
2. Render updated previews.
3. Present the revised design.
4. Wait for approval again.

Do not proceed to Laravel implementation merely because the design has been rendered or inspected.

**Only an explicit user approval authorizes Stage B.**

If the user does not approve, remain in the design stage.

---

# STAGE B — LARAVEL IMPLEMENTATION AND VALIDATION

## 8. PHASE 5 — INSPECT IMPLEMENTATION REQUIREMENTS

After the user approves the FigCraft design, inspect the Laravel project again as necessary.

At minimum, examine:

- PROJECT_ARCHITECTURE.md
- PROJECT_DESIGN_SYSTEM.md, if available
- resources/views/layouts/app.blade.php
- resources/views/components/site-header.blade.php
- resources/views/components/site-footer.blade.php
- resources/views/pages/home.blade.php
- routes/web.php
- Existing CSS files.
- Existing JavaScript files, if any.
- Existing public assets.
- Existing Playwright configuration and capture scripts.

Identify:

1. How the master layout works.
2. How the Header and Footer components are included.
3. Which CSS files control the existing visual design.
4. Which existing components and CSS classes can be reused.
5. How assets are referenced in Laravel.
6. How routes and navigation links are currently defined.
7. How the existing homepage is rendered and tested.

Prepare a concise implementation plan.

Identify:
- New Blade view.
- New route.
- Existing components to reuse.
- Existing CSS and assets to reuse.
- Any necessary new page-specific CSS or components.
- How the approved FigCraft design maps to Blade sections.

Do not modify the homepage or shared components unnecessarily.

## 9. PHASE 6 — IMPLEMENT THE APPROVED DESIGN IN LARAVEL

Implement the approved FigCraft design faithfully using the existing Laravel Blade architecture.

### A. Blade architecture

Create the page under:

resources/views/pages/[page-name].blade.php

Use the existing master layout:

```php
@extends('layouts.app')

@section('title', '[Page Title]')

@section('content')

    {{-- Page-specific content --}}

@endsection
```

Use the existing Header and Footer through the master layout.

Do not duplicate their HTML.

Do not create another master layout unless there is a genuine architectural requirement.

### B. Reusable components

Reuse existing components where appropriate.

If the new page introduces a genuinely reusable element, such as a news card or gallery item, consider creating a dedicated Blade component.

Avoid unnecessary components for elements that appear only once.

### C. Styling

Translate the approved FigCraft design into CSS.

Requirements:

- Reuse existing design tokens and CSS variables.
- Reuse existing typography and component styles.
- Match the approved colors, dimensions, spacing, and alignment.
- Reproduce the approved desktop and mobile layouts.
- Add page-specific styling only where necessary.
- Keep styles organized.
- Avoid unnecessary changes to global CSS.
- Do not introduce a new CSS framework or frontend framework.

Do not substitute your own design decisions for the approved FigCraft design without user authorization.

### D. Assets

Reuse existing website assets where appropriate.

Use Laravel's asset() helper for public assets.

Do not duplicate existing assets unnecessarily.

If new images are required but unavailable, use clearly identifiable placeholders rather than unrelated or misleading images.

### E. Routing and navigation

Register the new page in routes/web.php using the existing routing conventions.

For a simple static page, use an appropriate route definition such as Route::view().

Use named routes where appropriate for internal navigation.

Ensure the new page URL works through the Laravel application.

Do not break existing routes or homepage navigation.

## 10. PHASE 7 — PLAYWRIGHT BROWSER VALIDATION

Use the existing Playwright setup.

Validate the new page through the actual running Laravel application.

### A. Functional validation

Check:

1. The new page URL loads successfully.
2. The shared Header renders correctly.
3. The shared Footer renders correctly.
4. Page-specific sections appear in the intended order.
5. Images and assets load correctly.
6. Existing navigation works.
7. No obvious horizontal overflow occurs.
8. The page remains usable at desktop and mobile viewport sizes.

### B. Visual validation

Capture actual browser-rendered screenshots.

Compare the results against the approved FigCraft design.

Check:

- Overall layout and composition.
- Section dimensions and positioning.
- Typography and text hierarchy.
- Colors and backgrounds.
- Spacing and alignment.
- Images and cropping.
- Header and Footer.
- Desktop and mobile responsiveness.

Correct significant differences between the browser rendering and approved design.

Repeat the screenshot comparison when necessary.

The approved FigCraft design is the visual reference for this validation.

### C. Homepage regression validation

Also verify that:

- The existing homepage still works.
- Its appearance has not been unintentionally changed.
- Existing navigation and shared components remain functional.

Do not claim browser validation based only on source-code inspection.

---

## 11. DELIVERABLES

### Stage A — Design deliverables

1. Editable FigCraft design.
2. Desktop PNG preview.
3. Mobile PNG preview.
4. Short design report.
5. User approval.

### Stage B — Implementation deliverables

1. New Laravel Blade page.
2. New route.
3. Any necessary page-specific Blade components.
4. Any necessary page-specific CSS.
5. Actual Playwright-rendered desktop screenshot.
6. Actual Playwright-rendered mobile screenshot.
7. Short implementation report.

The implementation report should explain:

- Files created or modified.
- Existing components reused.
- How the wireframe was translated into the approved design.
- How the approved design was implemented.
- Browser validation results.
- Homepage regression test results.
- Any missing content or assets requiring later attention.

---

## 12. STRICT RESTRICTIONS

### Design restrictions

- Do not redesign the existing homepage.
- Do not ignore the supplied wireframe.
- Do not create a completely unrelated visual identity.
- Do not skip FigCraft MCP for design creation.
- Do not begin Laravel implementation before explicit design approval.
- Do not overwrite unrelated FigCraft documents or frames.
- Do not invent factual content.
- Do not claim successful design operations without verifying their results.

### Implementation restrictions

- Do not redesign the existing homepage.
- Do not modify the shared Header or Footer unnecessarily.
- Do not duplicate Header or Footer markup in individual pages.
- Do not bypass the Laravel Blade master layout.
- Do not create standalone HTML pages outside the Laravel architecture.
- Do not introduce React, Vue, or another frontend framework.
- Do not introduce unnecessary dependencies.
- Do not invent factual content.
- Do not replace the existing design system with a new one.
- Do not overwrite existing homepage screenshots or reference materials.
- Work on one new page at a time.

---

## 13. COMPLETION CRITERIA

The overall task is complete when:

1. The new page has an approved editable FigCraft design.
2. Desktop and mobile designs have been created and reviewed.
3. The new page is implemented as a functioning Laravel Blade page.
4. It follows the supplied wireframe's structure.
5. It maintains the existing website's visual design.
6. It faithfully implements the approved FigCraft design.
7. It reuses the shared master layout, Header, and Footer.
8. Its actual browser-rendered screenshots have been captured.
9. The browser rendering has been compared against the approved design.
10. The existing homepage remains functional and visually intact.

**STOP CONDITIONS**

- Before design approval: stop after presenting the FigCraft design.
- After design approval: proceed with Laravel implementation.
- After implementation and validation: stop and report the results.

Do not skip approval gates or automatically advance between the two major stages.

**Final principle: FigCraft is the design workspace. Laravel is the implementation environment. Playwright is the verification environment.**

