# Motion and interaction system

All motion is **two-dimensional** (transform, opacity, clip-path). There is no 3D transform, WebGL or
3D library. Libraries: GSAP 3 (ScrollTrigger, SplitText) for motion, Lenis for smooth scrolling and
Alpine.js for UI state. No other animation libraries are installed.

## Loading and safety

- `resources/js/motion/*` is a separate chunk loaded only when `prefers-reduced-motion` is **not** set.
- A head script adds `motion-ok`; elements are pre-hidden only under that class. If the motion chunk
  has not initialised within 3.5 s the class is removed, so content can never stay hidden.
- Reduced motion: no smooth scrolling, no reveals, no transitions; CSS transitions are reduced to ~0 ms.
- Touch devices use native scrolling (Lenis disabled); parallax is halved below 768 px; pointer effects
  run only with a fine pointer.
- QA: `node tools/qa-motion.mjs <url> [shot.png] [width] [reduced 0|1]` scrolls a page and reports
  console errors and any element left hidden.

## Techniques and where they are used

| # | Technique | Implementation | Where |
|---|---|---|---|
| 1 | Smooth scrolling | `motion/smooth-scroll.js` (Lenis on GSAP ticker) | All pages, desktop |
| 2 | Scroll-triggered reveals | `data-reveal="fade"` | Throughout |
| 3 | Staggered entrances | `data-reveal="stagger"`, `"row"` (batched) | Card grids, lists, activity index |
| 4 | Split-text entrances | `data-reveal="split"`, `[data-hero-title]` (masked lines) | Headings, hero titles |
| 5 | Image reveal transitions | `[data-hero-media]` inset-to-full clip | Page heroes |
| 6 | Mask-based image reveals | `data-reveal="mask"` (clip-path + counter-scale) | Overview, context, growth images |
| 7 | Parallax (2D) | `data-parallax="0.06–0.12"` (yPercent scrub) | Hero and feature images |
| 8 | Section transitions | Panels widen into place; stacked cards recede | All dark/light panels, home focus areas |
| 9 | Number counters (verified only) | `data-count` | Home hero: 2009, 10, 9 |
| 10 | Page transitions | Ink curtain (`motion/transitions.js`) | Same-origin navigation |
| 11 | Navigation hover | Underline grows from the left | Header nav, mega menu |
| 12 | Animated underlines | `.link-u`, `.link-u-static` (redraw) | Text links, footer |
| 13 | Button micro-interactions | Rolling label, rotating chip, press scale, magnetic drift | `.btn` |
| 14 | Card hover transitions | Lift, shadow, image zoom, chip colour | `.card` |
| 15 | Animated accordions | Alpine `x-collapse`, rotating plus icon | FAQs |
| 16 | Subtle background movement | `data-ambient` drifting light; hero fades on scroll | Footer, values panel, hero |
| 17 | Progress indicator | Lime reading-progress bar | All pages |
| 18 | Scroll-based timeline | Line draws with scroll, stages activate | Home philosophy, investments |
| 19 | Hero image entrance | Clip and scale settle | Home and inner heroes |
| 20 | Mobile menu transition | Clip-path wipe + staggered links | Mobile navigation |

Easing: `power3.out` / `cubic-bezier(.165,.84,.44,1)` for entrances, `power4.inOut` for wipes.
