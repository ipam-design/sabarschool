# TASK: REFACTOR FRONTEND INTO LARAVEL BLADE-READY COMPONENTS

## 1. Objective

Refactor the existing frontend architecture so that the website is organized around reusable PHP Laravel Blade layouts and components.

The main objective is to separate:

- Shared website Header
- Shared website Footer
- Master page layout
- Homepage-specific content

Prepare the frontend for future pages such as News, Curriculum, and Gallery.

This is a structural refactoring task, NOT a visual redesign.

## 2. Inspect the Existing Project First

Inspect:

- `PROJECT_ARCHITECTURE.md`
- `src/index.html`
- `src/app.js`
- `src/css/app.css`
- `src/css/theme.css`
- `src/assets/`
- `src/playwright/`

Also check whether a Laravel application already exists by looking for:

- `artisan`
- `composer.json`
- `routes/web.php`
- `resources/views/`

Determine whether the project is currently a static frontend prototype or an existing Laravel application.

Do not assume Laravel is already installed.

## 3. Target Laravel View Architecture

Use the following Blade structure:

resources/views/
    layouts/
        app.blade.php

    components/
        site-header.blade.php
        site-footer.blade.php

    pages/
        home.blade.php

The responsibilities are:

- `layouts/app.blade.php`: Shared HTML document structure, CSS references, Header, Footer, and content section.
- `components/site-header.blade.php`: Existing website Header and navigation.
- `components/site-footer.blade.php`: Existing website Footer.
- `pages/home.blade.php`: Existing homepage-specific content.

Use Blade's native component and layout mechanisms.

Use `@extends`, `@section`, `@yield`, and Blade components where appropriate.

## 4. Laravel Compatibility

- Use Laravel Blade conventions.
- Use Laravel's `asset()` helper for public assets.
- Keep CSS separate from Blade templates.
- Do not use JavaScript `fetch()` to load Header or Footer.
- Do not create an HTML partial-loading mechanism.
- Do not introduce React, Vue, or another frontend framework.
- Do not introduce unnecessary dependencies.

### JavaScript

The existing `app.js` must not be used to assemble the page or load shared components.

Inspect whether it contains any genuinely necessary interactive functionality.

If it does, identify those functions and report them separately. Do not silently discard required interactions.

Do not create a replacement JavaScript file merely for component loading.

## 5. Laravel Application Availability

If Laravel is already installed:

- Integrate the Blade views into the existing application.
- Update `routes/web.php` as necessary.
- Verify that the homepage route renders correctly.

If Laravel is NOT installed:

- Do not install Laravel or modify Composer dependencies.
- Create the migration-ready Blade templates inside an isolated `laravel-views/` directory.
- Use the following temporary structure:

```text
laravel-views/
    resources/
        views/
            layouts/
                app.blade.php
            components/
                site-header.blade.php
                site-footer.blade.php
            pages/
                home.blade.php
```

- Prepare templates using standard Laravel Blade conventions.
- Use Laravel's `asset()` helper for asset references.
- Preserve the existing static implementation as the visual baseline.
- Do not create a fake Laravel runtime or substitute PHP includes for Blade components.
- Do not claim Blade templates have been executed or browser-validated without an actual Laravel runtime.
- Report the exact files and assets that will need to be integrated into the Laravel application later.

The temporary `laravel-views/` directory is a migration artifact, not a Laravel application. Do not treat it as a runnable application.

## 6. Visual Preservation

Preserve the existing homepage appearance:

- Header dimensions and positioning.
- Navigation appearance and behavior.
- Footer dimensions and positioning.
- Typography and colors.
- Spacing and container widths.
- Existing images and assets.
- Responsive behavior.
- Homepage section ordering and content.

Do not redesign the homepage.

Do not modify the existing design system unnecessarily.

## 7. Validation

If Laravel is available:

1. Run the application using its existing development environment.
2. Open the homepage in a browser.
3. Verify Header and Footer rendering.
4. Verify navigation and existing functionality.
5. Capture an actual Playwright full-page screenshot.
6. Compare it with the previous homepage screenshot.

If Laravel is not available:

1. Preserve the original static implementation.
2. Validate the Blade template structure and references.
3. Do not claim successful browser validation of Blade templates.
4. Report what remains necessary to run the application under Laravel.

## 8. Restrictions

- Preserve the original homepage as a backup.
- Do not overwrite the original browser screenshot before comparison.
- Do not implement News, Curriculum, or Gallery yet.
- Do not introduce a new frontend framework.
- Do not redesign the homepage.
- Do not unnecessarily rewrite existing CSS.
- Do not introduce a new JavaScript component loader.
- Do not install Laravel if it is not already present.

## 9. Deliverables

1. Reusable Blade master layout.
2. Separate Blade Header component.
3. Separate Blade Footer component.
4. Homepage-specific Blade view.
5. Appropriate Laravel route if an application exists.
6. Preserved existing CSS and assets.
7. Validation screenshot if Laravel is available.
8. Short refactoring report describing the resulting structure and any remaining migration requirements.

Stop after completing this refactoring. Do not create additional website pages yet.


