# PHASE 5 — LARAVEL INSTALLATION & FRONTEND INTEGRATION

## 1. OBJECTIVE

Create a new Laravel application and migrate the existing, refactored frontend into it.

The primary objective is to transform the current static frontend prototype into a functioning Laravel application while preserving the existing website appearance and behavior.

This is an implementation and migration task, NOT a redesign or new frontend development task.

The work must focus exclusively on:

1. Creating a new Laravel application.
2. Integrating the prepared Blade templates.
3. Migrating CSS, JavaScript, fonts (if present), and image assets.
4. Configuring the homepage route.
5. Running the Laravel application.
6. Verifying the homepage using Playwright.
7. Comparing the Laravel-rendered screenshot against the original static frontend screenshot.

Do not develop additional website pages or features.

---

## 2. INSPECT THE EXISTING PROJECT FIRST

Before making any changes, inspect the project structure and identify the following:

### A. Existing frontend

- `src/index.html`
- `src/app.js`
- `src/css/app.css`
- `src/css/theme.css`
- `src/assets/`
- `src/playwright/`

### B. Prepared Blade templates

Inspect all four files:

- `laravel-views/resources/views/layouts/app.blade.php`
- `laravel-views/resources/views/components/site-header.blade.php`
- `laravel-views/resources/views/components/site-footer.blade.php`
- `laravel-views/resources/views/pages/home.blade.php`

These files are the authoritative prepared Blade templates for this migration.

Do not recreate their contents from the original HTML unless a genuine integration problem requires a correction.

### C. Project documentation

Inspect:

- `PROJECT_ARCHITECTURE.md`
- Existing project documentation relevant to frontend structure and execution.

### D. Original screenshot baseline

Locate and identify the original, authoritative Playwright screenshot from the previous frontend validation phase.

Do not assume its filename or location.

Record its exact path, dimensions, and file format.

This screenshot is the visual comparison baseline.

### E. Laravel environment

Check whether the system has:

- PHP
- Composer
- Required PHP extensions
- Available disk space
- A working internet connection for Composer installation

Run:

```bash
php -v
composer --version
```

Check whether Laravel already exists in the project.

Do not overwrite an existing Laravel application.

---

## 3. CREATE A NEW LARAVEL APPLICATION

Laravel is not currently installed in this project.

Create a new Laravel application in a separate directory named:

`website/`

Expected project structure:

```text
project-root/
├── PROJECT_ARCHITECTURE.md
├── src/
│   ├── index.html
│   ├── app.js
│   ├── css/
│   ├── assets/
│   └── playwright/
│
├── laravel-views/
│   └── resources/
│       └── views/
│           ├── layouts/
│           │   └── app.blade.php
│           ├── components/
│           │   ├── site-header.blade.php
│           │   └── site-footer.blade.php
│           └── pages/
│               └── home.blade.php
│
├── output/
│   └── screenshots/
│
└── website/
    ├── app/
    ├── bootstrap/
    ├── config/
    ├── public/
    ├── resources/
    ├── routes/
    ├── storage/
    ├── tests/
    ├── vendor/
    ├── artisan
    ├── composer.json
    └── package.json
```

Installation requirements:

- Use the current stable Laravel release compatible with the installed PHP environment.
- Use Composer to create the application.
- Do not install unnecessary frontend frameworks.
- Do not introduce React, Vue, Inertia, or Livewire.
- Do not install unnecessary packages.
- Preserve the standard Laravel application structure.
- Do not install or configure a database because this phase does not require database functionality.

If PHP, Composer, or required extensions are missing:

- Identify the missing prerequisites.
- Report the exact issue.
- Do not silently skip installation or pretend Laravel was created.
- Do not modify system configuration without authorization.

---

## 4. INTEGRATE THE PREPARED BLADE TEMPLATES

Move the four prepared Blade templates into their actual Laravel destinations.

The following mapping is mandatory:

| Temporary source | Laravel destination |
|---|---|
| `laravel-views/resources/views/layouts/app.blade.php` | `website/resources/views/layouts/app.blade.php` |
| `laravel-views/resources/views/components/site-header.blade.php` | `website/resources/views/components/site-header.blade.php` |
| `laravel-views/resources/views/components/site-footer.blade.php` | `website/resources/views/components/site-footer.blade.php` |
| `laravel-views/resources/views/pages/home.blade.php` | `website/resources/views/pages/home.blade.php` |

Important requirements:

1. Preserve the existing Blade template contents.
2. Use Laravel's native Blade rendering.
3. Preserve `@extends`, `@section`, `@yield`, and component references.
4. Preserve the separation between master layout, shared Header, shared Footer, and homepage content.
5. Do not merge these files back into one HTML document.
6. Do not replace Blade components with PHP includes.
7. Do not introduce JavaScript-based partial loading.
8. If any template requires correction to work in Laravel, make only the necessary changes and document them.

After migration, verify that all four destination files exist and contain the expected content.

---

## 5. MIGRATE CSS, JAVASCRIPT AND ASSETS

Migrate the existing frontend assets into Laravel's `public/` directory.

Use the following mapping:

### CSS

```text
src/css/theme.css
    → website/public/css/theme.css

src/css/app.css
    → website/public/css/app.css
```

### JavaScript

```text
src/app.js
    → website/public/app.js
```

### Images

Copy all 15 existing files from:

```text
src/assets/
```

Into:

```text
website/public/assets/
```

The expected image files are:

- book-cat.png
- book-dog.png
- book-wild.png
- book-wings.png
- classroom.png
- company-badges.png
- hero-boy.png
- hero-girl.png
- planet.png
- platform-badges.png
- quiz-family.png
- skateboard.png
- student-jaydn.png
- student-lisa.png
- student-sophia.png

If additional fonts or assets are referenced by the existing CSS or templates, identify and migrate those as well.

### Asset reference requirements

Verify all Blade asset references.

Use Laravel's `asset()` helper for public assets.

Examples:

```php
{{ asset('css/theme.css') }}
{{ asset('css/app.css') }}
{{ asset('app.js') }}
{{ asset('assets/hero-boy.png') }}
```

Requirements:

- Preserve existing CSS.
- Preserve existing image filenames.
- Preserve existing image paths where practical.
- Do not unnecessarily rewrite CSS selectors.
- Do not redesign or replace existing images.
- Do not introduce a JavaScript bundler solely for this migration.
- Do not create a new `app.js` if the existing file already provides the required behavior.

### JavaScript functionality

The existing `app.js` contains two required client-side behaviors:

1. Signup form preview/status message.
2. Resource-book figure rotation.

Preserve both behaviors.

Verify that:

- The JavaScript file loads successfully.
- Its selectors still match the migrated HTML.
- The signup preview works.
- Book rotation works.
- No JavaScript errors occur in the browser console.

The signup form remains preview-only. Do not implement real registration or data submission.

---

## 6. CONFIGURE THE HOMEPAGE ROUTE

Configure:

`website/routes/web.php`

The homepage must use the prepared homepage Blade view.

Use:

```php
<?php

use Illuminate\Support\Facades\Route;

Route::view('/', 'pages.home');
```

Requirements:

- Homepage URL must be `/`.
- Homepage must render `pages.home`.
- The master layout must render correctly.
- Header and Footer components must appear correctly.
- Do not create News, Curriculum, Gallery, or other routes.
- Do not introduce authentication or database functionality.

---

## 7. RUN THE LARAVEL APPLICATION

Start the application from the Laravel directory:

```bash
cd website
php artisan serve
```

Use the default development address unless it is unavailable.

Expected URL:

`http://127.0.0.1:8000`

If port 8000 is occupied, identify an available port and document the actual URL.

Verify:

- Laravel starts successfully.
- Homepage returns HTTP 200.
- No Blade compilation errors occur.
- CSS files load successfully.
- JavaScript loads successfully.
- Images load successfully.
- No missing asset references occur.

Keep the application running while performing browser validation.

Do not claim successful execution based solely on static inspection.

---

## 8. VERIFY THE HOMEPAGE WITH PLAYWRIGHT

Use the existing Playwright setup if it is compatible with the new Laravel application.

Do not create an unnecessary second browser-testing infrastructure.

If the existing setup requires adjustments, make only the changes necessary to test the Laravel application.

Open the actual Laravel homepage in a browser.

### A. Structural verification

Check:

- Homepage renders successfully.
- Header is visible.
- Navigation is visible.
- Hero section is present.
- Main homepage sections are present.
- Footer is visible.
- No missing content.
- No broken images.

### B. Functional verification

Check:

- Navigation links behave as expected.
- Signup form preview/status behavior works.
- Resource-book rotation works.
- Existing responsive behavior remains functional.
- Browser console has no relevant JavaScript errors.

Do not implement functionality that did not exist in the original prototype.

### C. Responsive verification

At minimum, test:

- Desktop viewport.
- Mobile viewport.

Use the original project's existing Playwright viewport configuration if available. Otherwise, use a representative desktop viewport of 1440 × 900 and mobile viewport of 390 × 844.

### D. Screenshot generation

Capture an actual full-page Playwright screenshot of the Laravel-rendered homepage.

Save it as:

```text
output/screenshots/laravel-homepage.png
```

Do not overwrite the original static frontend screenshot.

---

## 9. COMPARE AGAINST THE ORIGINAL SCREENSHOT BASELINE

The original static frontend screenshot is the authoritative visual reference.

Compare:

```text
ORIGINAL:
Previous static frontend Playwright screenshot

NEW:
output/screenshots/laravel-homepage.png
```

The purpose is to verify that migrating to Laravel has not changed the website's appearance.

Check these visual properties:

1. Header dimensions and positioning.
2. Navigation alignment and appearance.
3. Hero section dimensions and composition.
4. Typography and font rendering.
5. Colors and backgrounds.
6. Content container widths.
7. Section ordering and spacing.
8. Image dimensions and positioning.
9. Footer dimensions and positioning.
10. Overall page height and responsive behavior.

Use image comparison techniques where practical:

- Side-by-side screenshot inspection.
- Overlay comparison.
- Pixel-difference analysis.

Do not rely exclusively on a numerical similarity score.

Distinguish between:

- Genuine layout or styling regressions.
- Minor browser-rendering differences.
- Font-rendering differences.
- Differences caused by viewport or screenshot configuration.

If visual regressions are discovered:

1. Identify their causes.
2. Fix only migration-related problems.
3. Do not redesign the website.
4. Repeat Playwright validation.
5. Capture a new comparison screenshot.

Preserve the original baseline throughout the process.

---

## 10. PRESERVATION AND SAFETY RULES

These restrictions are mandatory.

### Existing frontend

- Do not delete `src/`.
- Do not overwrite `src/index.html`.
- Do not overwrite `src/app.js`.
- Do not overwrite existing CSS.
- Do not delete `src/assets/`.
- Do not modify the original static screenshot.
- Do not delete `src.bak/`.

### Prepared templates

- Preserve `laravel-views/` as the migration source and backup.
- Do not delete the temporary templates after integration.
- Do not move files in a way that removes the original migration source.

### Laravel application

- Create the application in `website/`.
- Do not install Laravel into the project root.
- Do not overwrite unrelated files.
- Do not introduce unnecessary dependencies.
- Do not create a database or authentication system.

### Design

- No redesign.
- No new homepage sections.
- No additional website pages.
- No changes to the existing design system unless necessary to fix a migration regression.

---

## 11. ACCEPTANCE CRITERIA

The phase is considered COMPLETE only when the following essential deliverables are achieved.

| Requirement | Acceptance condition |
|---|---|
| Laravel installation | A functioning Laravel application exists in `website/`. |
| Blade integration | All four prepared Blade templates are in their specified Laravel destinations. |
| CSS migration | Existing stylesheets load successfully. |
| JavaScript migration | Existing JavaScript loads and both required behaviors work. |
| Asset migration | All referenced images and other required assets load successfully. |
| Homepage route | `/` renders `pages.home`. |
| Laravel runtime | Application starts successfully and returns HTTP 200. |
| Playwright validation | Actual browser verification succeeds. |
| Screenshot | Full-page Laravel screenshot is generated. |
| Visual comparison | New screenshot is compared with the original baseline. |
| Preservation | Original static implementation and baseline remain intact. |

Do not mark the phase complete if Laravel installation, runtime execution, or browser validation failed.

If a requirement cannot be completed because of an environmental limitation, report it explicitly and distinguish completed work from pending work.

---

## 12. FINAL DELIVERABLES AND REPORT

At completion, provide:

### A. Laravel application

The complete new Laravel application under:

```text
website/
```

### B. Integrated Blade files

```text
website/resources/views/
├── layouts/
│   └── app.blade.php
├── components/
│   ├── site-header.blade.php
│   └── site-footer.blade.php
└── pages/
    └── home.blade.php
```

### C. Migrated public assets

```text
website/public/
├── css/
│   ├── theme.css
│   └── app.css
├── assets/
│   └── [existing image assets]
└── app.js
```

### D. Playwright screenshots

```text
output/screenshots/
├── [original static baseline screenshot]
└── laravel-homepage.png
```

Keep the original screenshot's actual filename.

### E. Phase report

Create:

`PHASE-5-REPORT.md`

The report must summarize:

1. Laravel version and PHP version.
2. Installation result.
3. Final project structure.
4. Blade template integration.
5. CSS, JavaScript and asset migration.
6. Homepage route configuration.
7. Laravel runtime URL and HTTP status.
8. Playwright test results.
9. Functional verification results.
10. Screenshot comparison findings.
11. Any remaining issues or limitations.

Use clear PASS, FAIL, or DEFERRED statuses.

Include exact file paths and relevant command results where useful.

---

## 13. EXECUTION INSTRUCTIONS

Work sequentially.

Do not skip the initial project inspection.

Do not assume that a command succeeded without checking its output.

Do not claim a screenshot was captured unless an actual Playwright screenshot file exists.

Do not claim visual equivalence without inspecting the comparison.

Prioritize the essential acceptance criteria over optional improvements.

If an unexpected problem occurs, attempt a minimal, safe correction. Do not expand the scope to unrelated improvements.

**STOP CONDITION:**

Stop after the Laravel homepage has been integrated, executed, browser-tested, and compared against the original screenshot baseline.

Do not proceed with News, Curriculum, Gallery, authentication, database integration, or additional website development.

The final goal is simple:

**The existing website must run successfully under Laravel Blade while looking and behaving as closely as possible to the original static frontend.**
