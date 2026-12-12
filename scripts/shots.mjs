// Full-page screenshots of every page at desktop and phone size.
// Usage: node scripts/shots.mjs [baseUrl] [outDir]
import { createRequire } from 'node:module';
const require = createRequire(import.meta.url);
const { chromium } = require(process.env.PLAYWRIGHT_PATH || 'playwright');

const base = process.argv[2] || 'http://localhost:4451';
const out = process.argv[3] || 'shots';
const pages = ['/', '/work/', '/about/', '/contact/', '/mango-moon/', '/category/packaging/', '/nope/'];
const sizes = { desktop: { width: 1440, height: 900 }, mobile: { width: 390, height: 844 } };

const browser = await chromium.launch({ channel: 'chrome' });
for (const [name, viewport] of Object.entries(sizes)) {
  const ctx = await browser.newContext({ viewport, reducedMotion: 'reduce', deviceScaleFactor: 1, isMobile: name === 'mobile', hasTouch: name === 'mobile' });
  await ctx.addCookies([{ name: 'playground_auto_login_already_happened', value: '1', url: base }]);
  const page = await ctx.newPage();
  for (const p of pages) {
    await page.goto(base + p, { waitUntil: 'networkidle' });
    await page.waitForSelector('footer');
    await page.evaluate(() => document.fonts.ready);
    // Scroll through so lazy images load before the full-page capture.
    await page.evaluate(async () => { for (let y = 0; y < document.body.scrollHeight; y += 600) { window.scrollTo(0, y); await new Promise(r => setTimeout(r, 120)); } window.scrollTo(0, 0); });
    await page.waitForLoadState('networkidle');
    const slug = p === '/' ? 'home' : p.replaceAll('/', '') ;
    await page.screenshot({ path: `${out}/${name}-${slug}.png`, fullPage: true });
  }
  await ctx.close();
}
await browser.close();
console.log('done');
