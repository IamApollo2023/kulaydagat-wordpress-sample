# Kulaydagat design system

Derived from the shipped theme (`theme/kulaydagat`). The theme.json presets are the source of truth; this file explains them.

## World
A sticker-book studio site: peach paper, cobalt ink, fruit-coloured accents, smiling die-cut stickers with thick white outlines. Playful, never childish: one ground colour, no gradients behind text, generous space.

## Colour (theme.json slugs)
| Role | Slug | Hex |
|---|---|---|
| Ground | base | #fff5ec |
| Ink, headings, big fields (ribbon, footer card) | contrast | #1d2b7a |
| Primary buttons, ticks | accent-1 mango | #ffb23f |
| Hand-lettered accent on dark | accent-1 mango | #ffb23f |
| Hand-lettered accent on paper | accent-8 coral text | #d6402b |
| Portrait card, success | accent-3 sea glass | #7fd3c7 |
| Notes card | accent-4 ube | #cbb8ff |
| Body copy, captions | accent-5 soft ink | #46508f |

## Type
- Gabarito (400–900), self-hosted: everything. Headlines 800, tracking -0.035 to -0.04em.
- Shantell Sans (300–800), self-hosted: the hand-lettered phrase in each headline (`.kulaydagat-hand`), card disciplines, the "Psst!" hint. Never for body copy.

## Shape and depth
- Card radius 28px; feature images 36px; portrait card has one 140px corner.
- One shadow family: soft, offset downward, cobalt-tinted (`--k-shadow`). No hard offset shadows.
- Slight rotations (±1–3deg) on cards, ribbon and notes; never on text blocks.

## Motion
- One signature: stickers that can be dragged (pointer or arrow keys), and work rows that slide in opposite directions with scroll.
- Ribbon marquee, 38s loop, pauses on hover.
- `prefers-reduced-motion`: rows become scrollable, ribbon wraps and stops, transitions off.

## Components
Hero (portrait card + stickers), work card (featured image, title, category), moving rows (two Query Loops), ribbon (List block), ruled services menu, three step cards, start-a-project form (CF7 with chip checkboxes), FAQ (Details blocks, feeds FAQPage schema), footer card with standing cutout.
