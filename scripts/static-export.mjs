// Drives Simply Static's own dashboard to generate the static copy into ./static-export.
import fs from 'node:fs';
import { createRequire } from 'node:module';
const require = createRequire(import.meta.url);
const { chromium } = require(process.env.PLAYWRIGHT_PATH || 'playwright');
const base = process.argv[2] || 'http://localhost:4451';
const browser = await chromium.launch({ channel: 'chrome' });
const page = await (await browser.newContext({ viewport: { width: 1440, height: 900 } })).newPage();
// Local Playground's default admin account (dev-only test credentials).
await page.goto(base + '/wp-login.php', { waitUntil: 'networkidle' });
if (await page.$('#user_login')) {
  await page.fill('#user_login', process.env.WP_USER || 'admin');
  await page.fill('#user_pass', process.env.WP_PASS || 'password');
  await Promise.all([page.waitForNavigation(), page.click('#wp-submit')]);
}
await page.goto(base + '/wp-admin/admin.php?page=simply-static-generate', { waitUntil: 'networkidle' });
await page.getByRole('button', { name: /^\s*push\s*$/i }).first().click();
const t0 = Date.now();
while (Date.now() - t0 < 300000) {
  await page.waitForTimeout(5000);
  const txt = await page.textContent('body');
  if (/(finished|completed|done)\b.*(export|push)|(export|push).*(finished|completed|done)\b|Done!/i.test(txt)) { console.log('finished in', Math.round((Date.now()-t0)/1000), 's'); break; }
}
// Simply Static skips the error page, so save it by hand.
const lost = await (await fetch(base + '/page-not-found/')).text();
fs.writeFileSync('static-export/404.html', lost.replaceAll(base, 'https://kulaydagat-static.invalid').replaceAll(base.replaceAll('/', '\\/'), 'https:\\/\\/kulaydagat-static.invalid'));
await browser.close();
