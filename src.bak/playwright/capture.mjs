// Captures browser-rendered screenshots of the Edukids page using the locally cached Playwright.
// Usage: node src2/playwright/capture.mjs <baseUrl>
import { createRequire } from "node:module";
import { mkdirSync, writeFileSync } from "node:fs";
import { dirname, join } from "node:path";
import { fileURLToPath } from "node:url";

const require = createRequire(import.meta.url);
const { chromium } = require("/home/ipam/.npm/_npx/e41f203b7505f1fb/node_modules/playwright");

const here = dirname(fileURLToPath(import.meta.url));
const outDir = here;
const baseUrl = process.argv[2] ?? "http://127.0.0.1:5174/index.html";
const CHROME = "/home/ipam/.cache/ms-playwright/chromium-1248/chrome-linux64/chrome";

// Reference dimensions (references/reference.png, 752 x 2474).
const VIEWPORT = { width: 752, height: 2474 };

mkdirSync(outDir, { recursive: true });

const errors = [];
const browser = await chromium.launch({ executablePath: CHROME, headless: true });
try {
  const page = await browser.newPage({ viewport: VIEWPORT });
  page.on("pageerror", (e) => errors.push(`pageerror: ${e.message}`));
  page.on("console", (m) => {
    if (m.type() === "error") errors.push(`console.error: ${m.text()}`);
  });
  page.on("requestfailed", (r) => errors.push(`requestfailed: ${r.url()} ${r.failure()?.errorText}`));

  await page.goto(baseUrl, { waitUntil: "load" });

  await page.evaluate(async () => {
    await document.fonts.ready;
    await Promise.all(
      Array.from(document.images).map((img) =>
        img.complete
          ? Promise.resolve()
          : new Promise((res) => {
              img.addEventListener("load", res, { once: true });
              img.addEventListener("error", res, { once: true });
            })
      )
    );
  });

  // Basic execution checks (per phase-4-new.md section E).
  const checks = await page.evaluate(() => {
    const main = document.querySelector("main.page-frame");
    const specIds = Array.from(document.querySelectorAll("[data-spec-id]")).map((el) => el.dataset.specId);
    const sections = specIds.filter((id) => /^section-\d{2}$/.test(id));
    const rect = main?.getBoundingClientRect();
    return {
      mainPresent: !!main,
      mainHeight: rect ? Math.round(rect.height) : 0,
      mainWidth: rect ? Math.round(rect.width) : 0,
      textLength: document.body.innerText.trim().length,
      sectionCount: sections.length,
      sections,
      h1: document.querySelector("h1")?.textContent ?? null,
      bodyBg: getComputedStyle(document.body).backgroundColor,
      brokenImages: Array.from(document.images).filter(img => !img.complete || img.naturalWidth === 0).map(img => img.src),
      fontsStatus: document.fonts.status,
    };
  });

  await page.screenshot({ path: join(outDir, "rendered-viewport.png"), fullPage: false });
  await page.screenshot({ path: join(outDir, "rendered-fullpage.png"), fullPage: true });

  const result = { viewport: VIEWPORT, url: baseUrl, checks, errors };
  writeFileSync(join(outDir, "execution-results.json"), JSON.stringify(result, null, 2) + "\n");
  if (!checks.mainPresent || !checks.h1 || checks.brokenImages.length || errors.length) throw new Error('Browser rendering checks failed');
  console.log(JSON.stringify(result, null, 2));
} finally {
  await browser.close();
}
