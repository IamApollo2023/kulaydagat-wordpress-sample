// Turns the Simply Static export into a clean folder ready for Vercel.
// Usage: SITE_URL=https://your-domain node scripts/build-static.mjs
import fs from 'node:fs';
import path from 'node:path';

const SRC = 'static-export';
const OUT = 'dist';
const HOST = 'https://kulaydagat-static.invalid'; // set in content/setup.php
const SITE = (process.env.SITE_URL || 'https://kulaydagat-wordpress.vercel.app').replace(/\/$/, '');

const read = (f) => fs.readFileSync(f, 'utf8');
const walk = (d) => fs.readdirSync(d, { withFileTypes: true }).flatMap((e) => (e.isDirectory() ? walk(path.join(d, e.name)) : [path.join(d, e.name)]));
const isText = (f) => /\.(html|xml|css|js|txt|json|xsl)$/.test(f);

fs.rmSync(OUT, { recursive: true, force: true });
fs.cpSync(SRC, OUT, { recursive: true });
fs.rmSync(path.join(OUT, 'author'), { recursive: true, force: true });

// 1. Keep only WordPress core/plugin files that pages or stylesheets actually use.
const keep = new Set();
const addRefs = (text, baseDir) => {
  for (const m of text.matchAll(/\/wp-(?:includes|content)\/[^\s"'()?#<>\\]+/g)) keep.add(m[0].slice(1));
  if (baseDir) for (const m of text.matchAll(/url\((['"]?)(?!data:|https?:|\/)([^'")?#]+)/g)) keep.add(path.posix.normalize(path.posix.join(baseDir, m[2])));
};
const html = walk(OUT).filter((f) => f.endsWith('.html') || f.endsWith('.xml'));
html.forEach((f) => addRefs(read(f)));
let before = -1;
while (keep.size !== before) {
  before = keep.size;
  for (const rel of [...keep]) {
    const f = path.join(OUT, rel);
    if (/\.(css|js)$/.test(rel) && fs.existsSync(f)) addRefs(read(f), path.posix.dirname(rel));
  }
}
let pruned = 0;
for (const f of walk(OUT)) {
  const rel = path.relative(OUT, f);
  if (/^wp-(includes|content)\//.test(rel) && !keep.has(rel)) { fs.unlinkSync(f); pruned++; }
}

// 2. Real URLs: absolute for canonical/social/schema/sitemap, root-relative for everything else.
const STATIC_NOTE = '<p class="kulaydagat-static-note"><strong>Static demo copy:</strong> this version of the form doesn’t send. The working form, with its spam protection, runs in the live WordPress dashboard.</p>';
for (const f of walk(OUT).filter(isText)) {
  let t = read(f);
  if (f.endsWith('.html')) {
    t = t.replace(/<link rel="canonical" href="https:\/\/kulaydagat-static\.invalid/g, '<link rel="canonical" href="@@SITE@@');
    t = t.replace(/(\s(?:href|src|action|srcset|poster)=["'])https:\/\/kulaydagat-static\.invalid/g, '$1');
    // Fonts, scripts and styles load from whichever address the site is on; structured data keeps full URLs.
    t = t.replace(/<(style|script)\b(?![^>]*ld\+json)[^>]*>[\s\S]*?<\/\1>/g, (block) => block.replaceAll(HOST, '').replaceAll(HOST.replaceAll('/', '\\/'), ''));
    // Drop stylesheet links whose file was never exported.
    t = t.replace(/<link\b[^>]*rel=["']stylesheet["'][^>]*>\s*/g, (tag) => {
      const href = tag.match(/href=["'](?:https:\/\/kulaydagat-static\.invalid)?(\/[^"'?]+)/);
      return href && !fs.existsSync(path.join(OUT, href[1])) ? '' : tag;
    });
    t = t.replaceAll('@@SITE@@', SITE);
    if (t.includes('wpcf7-form')) {
      t = t.replace(/<script[^>]+contact-form-7[^>]*><\/script>/g, '');
      t = t.replace(/(<form[^>]*class="[^"]*wpcf7-form)/, `${STATIC_NOTE}$1`);
      t = t.replace('</body>', '<script>document.querySelectorAll("form.wpcf7-form").forEach(function(f){f.addEventListener("submit",function(e){e.preventDefault();f.previousElementSibling&&f.previousElementSibling.scrollIntoView({behavior:"smooth",block:"center"})})})</script></body>');
    }
  }
  t = t.replace(/<link rel='dns-prefetch' href='\/\/(localhost|127\.0\.0\.1)[^']*' \/>\n?/g, '');
  t = t.replaceAll(HOST, SITE).replaceAll(HOST.replaceAll('/', '\\/'), SITE.replaceAll('/', '\\/')).replaceAll('http://localhost:4451', SITE).replaceAll('http://127.0.0.1:4451', SITE);
  fs.writeFileSync(f, t);
}

// 3. Hosting config: clean URLs, security headers, long cache for assets, and a
//    sample 301 map from common old portfolio addresses to the new pages.
const CSP = "default-src 'self'; script-src 'self' 'unsafe-inline'; style-src 'self' 'unsafe-inline'; img-src 'self' data:; font-src 'self' data:; connect-src 'self'; frame-ancestors 'self'; base-uri 'self'; form-action 'self'";
const REDIRECTS = [
  ['/home', '/'],
  ['/portfolio', '/work/'],
  ['/projects', '/work/'],
  ['/about-me', '/about/'],
  ['/contact-us', '/contact/'],
  ['/hire', '/contact/'],
];
const vercel = {
  $schema: 'https://openapi.vercel.sh/vercel.json',
  trailingSlash: true,
  redirects: REDIRECTS.map(([source, destination]) => ({ source: `${source}{/}?`, destination, statusCode: 301 })),
  headers: [
    {
      source: '/(.*)',
      headers: [
        { key: 'Content-Security-Policy', value: CSP },
        { key: 'Strict-Transport-Security', value: 'max-age=63072000; includeSubDomains; preload' },
        { key: 'X-Content-Type-Options', value: 'nosniff' },
        { key: 'X-Frame-Options', value: 'SAMEORIGIN' },
        { key: 'Referrer-Policy', value: 'strict-origin-when-cross-origin' },
        { key: 'Permissions-Policy', value: 'camera=(), microphone=(), geolocation=(), payment=()' },
      ],
    },
    { source: '/wp-(content|includes)/(.*)', headers: [{ key: 'Cache-Control', value: 'public, max-age=31536000, immutable' }] },
  ],
};
fs.writeFileSync(path.join(OUT, 'vercel.json'), JSON.stringify(vercel, null, 2));

const files = walk(OUT);
const kb = Math.round(files.reduce((n, f) => n + fs.statSync(f).size, 0) / 1024);
console.log(`dist: ${files.length} files, ${kb} KB (${pruned} unused core files removed) for ${SITE}`);
