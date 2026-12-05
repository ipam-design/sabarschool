# PHASE 4 — RECOVERY INSTRUCTION

Continue the existing Phase 4 implementation. Do not restart the project or discard existing work.

## Objective

Complete the two essential Phase 4 deliverables:

1. A functioning frontend application.
2. An actual browser-rendered screenshot captured using Playwright.

## 1. Preserve Existing Work

- Inspect the existing project before making changes.
- Preserve existing source files and completed implementation.
- Do not recreate files unnecessarily.
- Do not overwrite working components.
- Continue from the current implementation state.

## 2. Handle Safety Classifier Timeouts

Previous attempts encountered intermittent errors:

`claude-sonnet-5.5 is temporarily unavailable (timed out), so auto mode cannot determine the safety of Bash`

Treat this as a potentially transient harness/classifier failure, not proof that the underlying command failed.

When this happens:

- Do not repeatedly execute the same command without investigating.
- Retry the operation after a reasonable interval.
- Prefer simpler, narrowly scoped commands where appropriate.
- Use Python or another suitable execution method when it is appropriate and permitted.
- Verify whether the operation actually executed before attempting it again.
- Never bypass safety controls or use an unauthorized execution method.

Do not abandon a required Phase 4 task solely because of an intermittent classifier timeout.

## 3. Use Local Playwright

The previous `npm view playwright version` command was rejected by user permission.

Do not perform npm-registry lookups.

Instead:

- Inspect the existing project dependencies.
- Check whether Playwright is already installed.
- Use the locally cached Playwright installation.
- Avoid unnecessary package downloads or dependency changes.

## 4. Correct Chromium Executable Path

The previous Chromium path was incorrect.

Incorrect:

`chrome-linux/chrome`

Actual directory:

`chrome-linux64/chrome`

Inspect the local Playwright browser installation and use the actual executable path.

Do not assume other browser paths without checking.

## 5. Recover the Blocked Python Task

The Python crop-offset verification script was previously blocked by the classifier timeout.

Inspect the existing script and determine whether it is still necessary for the current Phase 4 implementation.

If required:

- Execute it safely.
- Verify its output.
- Preserve the existing reference screenshot and crop files.

Do not allow this auxiliary task to prevent completion of the two essential Phase 4 deliverables.

## 6. Complete Browser Rendering

Once the frontend is ready:

1. Start the application.
2. Launch Chromium using the available local Playwright installation.
3. Open the frontend.
4. Wait for the page and essential assets to load.
5. Verify that the page is not blank and that its main content is rendered.
6. Capture the actual browser-rendered viewport screenshot using the original reference dimensions.
7. Capture the full-page screenshot if appropriate.

## 7. Final Deliverables

Produce:

- Functioning frontend source code.
- `rendered-viewport.png`
- `rendered-fullpage.png` (if successfully captured).
- A concise `PHASE-4-REPORT.md`.

The report must identify the frontend location, startup command, browser viewport, screenshot paths, and any unresolved execution problems.

## Final Instruction

Keep the scope strictly limited to Phase 4.

Do not restart completed work, redesign the page, introduce unnecessary dependencies, or expand the task into Phase 5 visual comparison.

The priority is to finish the functioning frontend and produce the real browser-rendered screenshot.
