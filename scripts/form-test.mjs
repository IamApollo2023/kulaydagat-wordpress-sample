// Submits the start-a-project form twice: once as a person, once as a bot (honeypot filled).
import { createRequire } from 'node:module';
const require = createRequire(import.meta.url);
const { chromium } = require(process.env.PLAYWRIGHT_PATH || 'playwright');
const base = process.argv[2] || 'http://localhost:4451';
const browser = await chromium.launch({ channel: 'chrome' });
const ctx = await browser.newContext();
await ctx.addCookies([{ name: 'playground_auto_login_already_happened', value: '1', url: base }]);
const page = await ctx.newPage();
async function submit(bot) {
  await page.goto(base + '/contact/', { waitUntil: 'networkidle' });
  await page.fill('#kulaydagat-name', 'Test Owner');
  await page.fill('#kulaydagat-email', 'owner@example.com');
  await page.fill('#kulaydagat-shop', 'Test Bakeshop');
  await page.click('.kulaydagat-chips label:has-text("Logo and brand")');
  await page.selectOption('#kulaydagat-budget', { index: 2 });
  await page.fill('#kulaydagat-notes', 'We open in March and need a logo and box seal.');
  if (bot) await page.evaluate(() => { const f = document.querySelector('input[name="kulaydagat-website"]'); if (f) f.value = 'http://spam.example'; });
  await page.click('.wpcf7-submit');
  await page.waitForSelector('.wpcf7-response-output:not(:empty)', { timeout: 15000 });
  const msg = await page.textContent('.wpcf7-response-output');
  const cls = await page.getAttribute('form.wpcf7-form', 'class');
  return { bot, state: cls.split(' ').filter(c => ['sent','spam','invalid','failed'].includes(c)).join(), msg: msg.trim() };
}
console.log(JSON.stringify(await submit(false)));
console.log(JSON.stringify(await submit(true)));
await browser.close();
