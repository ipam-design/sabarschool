import { createRequire } from 'node:module';
import { mkdirSync, writeFileSync } from 'node:fs';
import { dirname, resolve } from 'node:path';
import { fileURLToPath } from 'node:url';

const require = createRequire(import.meta.url);
const { chromium } = require('/home/ipam/.npm/_npx/e41f203b7505f1fb/node_modules/playwright');
const chrome = '/home/ipam/.cache/ms-playwright/chromium-1248/chrome-linux64/chrome';
const out = resolve(dirname(fileURLToPath(import.meta.url)), '../../../output/screenshots');
const base = process.argv[2] || 'http://127.0.0.1:8000';
mkdirSync(out, { recursive: true });
const browser = await chromium.launch({ executablePath: chrome, headless: true });
const results = [];
try {
  for (const [name, width, height, path] of [
    ['desktop', 752, 1120, '/persyaratan'],
    ['mobile', 390, 1370, '/persyaratan'],
    ['home', 752, 2474, '/'],
  ]) {
    const page = await browser.newPage({ viewport: { width, height }, deviceScaleFactor: 1 });
    const errors = [];
    page.on('pageerror', e => errors.push(`pageerror: ${e.message}`));
    page.on('console', m => { if (m.type() === 'error') errors.push(`console: ${m.text()}`); });
    page.on('requestfailed', r => errors.push(`request: ${r.url()} ${r.failure()?.errorText}`));
    const response = await page.goto(base + path, { waitUntil: 'networkidle' });
    await page.evaluate(() => document.fonts.ready);
    await page.screenshot({ path: resolve(out, `persyaratan-phase-c-${name}.png`), fullPage: true });
    const checks = await page.evaluate(() => ({
      title: document.querySelector('h1')?.innerText,
      header: !!document.querySelector('.site-header'),
      footer: !!document.querySelector('footer'),
      listItems: document.querySelectorAll('.requirements-list li').length,
      imageLoaded: [...document.images].every(i => i.complete && i.naturalWidth > 0),
      horizontalOverflow: document.documentElement.scrollWidth > innerWidth,
      pageWidth: Math.round(document.querySelector('.page-frame').getBoundingClientRect().width),
      pageHeight: Math.round(document.querySelector('.page-frame').getBoundingClientRect().height),
      fontHeading: getComputedStyle(document.querySelector('h1')).fontFamily,
      fontBody: getComputedStyle(document.querySelector('body')).fontFamily,
    }));
    results.push({ name, status: response.status(), url: response.url(), checks, errors });
    await page.close();
  }
} finally { await browser.close(); }
writeFileSync(resolve(out, 'persyaratan-phase-c-results.json'), JSON.stringify(results, null, 2));
console.log(JSON.stringify(results, null, 2));
if (results.some(r => r.status !== 200 || !r.checks.header || !r.checks.footer || !r.checks.imageLoaded || r.checks.horizontalOverflow || r.errors.length)) process.exitCode = 1;
