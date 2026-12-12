// Renders each <section id> in assets-src/art.html to theme/kulaydagat/assets/img/work/<id>.webp (560 x 700 at 2x).
import { createRequire } from 'node:module';
import { execFileSync } from 'node:child_process';
import fs from 'node:fs';
import { fileURLToPath } from 'node:url';
const { chromium } = createRequire(import.meta.url)(process.env.PLAYWRIGHT_PATH || 'playwright');
const root = fileURLToPath(new URL('..', import.meta.url));
const out = root + 'theme/kulaydagat/assets/img/work/';
fs.mkdirSync(out, { recursive: true });
const b = await chromium.launch({ channel: 'chrome' });
const p = await b.newPage({ viewport: { width: 1300, height: 900 }, deviceScaleFactor: 2 });
await p.goto('file://' + root + 'assets-src/art.html');
await p.evaluate(() => document.fonts.ready);
await p.waitForTimeout(800);
for (const id of await p.$$eval('section', (s) => s.map((x) => x.id))) {
  const png = `/tmp/kulaydagat-${id}.png`;
  await p.locator('#' + id).screenshot({ path: png });
  execFileSync('cwebp', ['-q', '80', '-resize', '840', '0', png, '-o', out + id + '.webp'], { stdio: 'ignore' });
  fs.rmSync(png);
  console.log(id, Math.round(fs.statSync(out + id + '.webp').size / 1024) + ' KB');
}
await b.close();
