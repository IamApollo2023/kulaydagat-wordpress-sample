# Kulaydagat: sample WordPress portfolio site

A playful WordPress site for a fictional illustration and brand studio in San Fernando, La Union, Philippines. Built by [Paolo Espero](https://paolo-espero.vercel.app) as a sample of a creative-portfolio build: interactive, owner-editable, secured, and set up for search.

"Kulaydagat" is two Tagalog words run together: *kulay* (colour) and *dagat* (sea).

- **Live site:** https://kulaydagat-wordpress.vercel.app
- **Open the real WordPress dashboard in your browser (no install):** [launch WordPress Playground](https://playground.wordpress.net/?blueprint-url=https://raw.githubusercontent.com/IamApollo2023/kulaydagat-wordpress-sample/main/blueprint.playground.json)

> Kulaydagat is not a real studio. "Mika" and every client project are invented. Photos are public domain; the stickers and all 15 project artworks were drawn for this site.

---

## What this shows

| A client asks for | Where to look in this site |
|---|---|
| **A portfolio that feels like the artist** | Stickers visitors can drag around the page (pointer or arrow keys), two rows of work that slide in opposite directions as you scroll, a tilted ribbon marquee and a footer card with the designer standing behind it. No libraries, about 5 KB of script (2 KB gzipped). |
| **Adding new work without a developer** | Each project is an ordinary post with a featured image and a category. The moving rows, the Work grid, category pages and "More from the drawing table" are Query Loops, so a new post appears everywhere on its own. |
| **Pages you can edit yourself** | Block theme (child of Twenty Twenty-Five) with 9 patterns. Every section is ordinary editable blocks; stickers are Image blocks with a "Draggable sticker" style. |
| **SEO** | Yoast SEO: written titles and descriptions, clean URLs (`/work/`, `/mango-moon/`), XML sitemap, canonical links, one H1 per page, alt text on every artwork. |
| **AI-search visibility** | JSON-LD: the studio as a ProfessionalService on every page, CreativeWork on each project, and FAQPage on the contact page, read from the FAQ blocks so it follows the owner's edits. |
| **An enquiry form that doesn't get spammed** | Contact Form 7 with project-type chips, a honeypot field and a link-count check, tested with a real and a bot submission. No paid captcha. |
| **Accessible and phone-first** | Keyboard-movable stickers, visible focus, rows that hand over to normal scrolling for keyboard users, full reduced-motion support, WCAG AA text contrast. |
| **Speed** | Two fonts self-hosted as WOFF2, artwork as WebP, no page builder, no jQuery. |

## Security checklist

| Hardening step | How |
|---|---|
| Dashboard file editing off | `DISALLOW_FILE_EDIT` |
| XML-RPC off | `plugins/kulaydagat-site/includes/security.php` |
| Login attempts limited (5 tries, then a 15-minute lockout) | same file |
| Same error for a wrong username or password | same file |
| Usernames not guessable (`/?author=1` and the public users API blocked) | same file |
| WordPress version hidden, security headers sent | same file |
| Content-Security-Policy and HSTS | `vercel.json` (written by `scripts/build-static.mjs`) |
| On a real host I also add | Automatic updates, daily offsite backups, 2FA for admins, a firewall (Cloudflare free or Wordfence), and SMTP for form email |

## Run it locally

Needs Node and pnpm. Everything (WordPress, plugins, theme, pages, projects and settings) is rebuilt from `blueprint.json` on each start.

```bash
bash scripts/dev.sh          # WordPress on http://localhost:4451
```

Publish the static copy:

```bash
node scripts/static-export.mjs   # Simply Static writes ./static-export
node scripts/build-static.mjs    # cleans it into ./dist with vercel.json
cd dist && vercel deploy --prod
```

## Folders

| Folder | What's in it |
|---|---|
| `theme/kulaydagat` | Block theme: `theme.json`, templates, parts, patterns, CSS, JS, fonts, stickers and artwork |
| `plugins/kulaydagat-site` | Site plugin: security hardening, structured data, form spam checks |
| `content` | Page bodies and `setup.php`, which builds the pages, the 15 projects and the form |
| `assets-src` | `art.html` (the project artwork, drawn in HTML/SVG) and the CC0 source photos with credits |
| `scripts` | Dev server, artwork renderer, static export, form test and screenshots |
