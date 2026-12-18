# Design Reference Study: avenira.webflow.io

Source material was retrieved on 2026-12-18:
- Homepage HTML: `https://avenira.webflow.io/`
- Inner pages: `/about`, `/services`, `/case-studies`, `/insights`, `/contact`
- Stylesheet: `https://cdn.prod.website-files.com/6adc4f852bcf6ceb5af0f01d/css/avenira.webflow.shared.706a55de8.css`
- Interaction bundle: `.../js/webflow.af81989a.a54d9b00f9065f9f.js`, which holds the Webflow IX3 timelines

All values below come from that CSS and JS. Variable names are shortened. For example, `--_color---primary-color--400` becomes `primary-400`.

The reference is a consulting and coaching template. It is used here only for **visual direction**. Its copy, statistics, testimonials and pricing are placeholder content and must not be reused.

---

## 1. Overall art direction

- **Panel layout ("bento page")**: the page background is a warm grey (`#e6e4e0`). Every section is a separate rounded **panel** (radius `1.5rem`), inset `0.75rem` from the viewport edges and separated by a `1.25rem` gap. The navbar and footer use the same treatment. The page reads as a stack of soft cards on a stone surface.
- **Calm, editorial and premium**: there is a lot of white space. Headings use a medium weight (500) with tight negative tracking (down to `-0.06em`). Uppercase monospace labels give a technical, consultancy-report feel.
- **One sharp accent**: an acid lime-chartreuse (`#d6fd70`) carries every primary button, the footer wordmark and the highlight cards. Everything else is warm neutrals and near-black.
- **Pastel section tints**: butter, blush, lilac-green and mint panels separate the practice areas on the Services page.
- **Dark bookends**: the hero is a full-bleed video with a dark gradient overlay, and the footer is a near-black panel with a giant lime wordmark.
- **Glassmorphism, used sparingly**: the hero stat "dock" cards and the case-study captions use `backdrop-filter: blur()` with inset highlight borders.
- **2D motion only**: fades, opacity character reveals, small translateY moves, image scale and parallax. There is no 3D.

## 2. Palette

### 2.1 Raw scales (exact values)

| Scale | 100 | 200 | 300 | 400 | 500 | 600 | 700 | 800 | 900 |
|---|---|---|---|---|---|---|---|---|---|
| primary (lime) | `#f1f9dc` | `#eefcd1` | `#e3fbb0` | **`#d6fd70`** | `#b5e655` | `#4f8a10` | `#3b6a0b` | `#27470a` | `#142405` |
| gray | `#f2f2f2` | `#ececec` | `#d7d7d7` | `#c7c7c7` | `#b4b4b4` | `#8f8f8f` | `#585858` | `#2f2f2f` | `#131313` |
| stone | `#f7f5f1` | `#e6e4e0` | `#e4e2de` | `#cbc9c6` | | | | | |
| beige | `#f0e2ca` | `#e9dcc6` | `#3d3a35` (text) | | | | | | |
| yellow | `#fcffa8` | `#fdf0a0` | `#ebf213` | `#f2d64b` | | | | | |
| black alpha | `#0000001a` | `#0000002e` | `#00000059` | `#00000073` | `#0000008c` | `#0000009e` | `#000000b8` | `#000000d1` | `#000` |
| white alpha | `#ffffff0d` | `#ffffff14` | `#ffffff1f` | `#ffffff29` | `#ffffff40` | `#ffffffa6` | `#ffffffbf` | `#ffffffe6` | `#fff` |

Other accents: success `#1f9d55`, error `#b42318`, rating `#f1ee46`, chart-green `#8fd14f`, glass `#12283540`. The hero overlay ink is `#0a0d0c` / `#0c100e` at varying alpha.

### 2.2 Semantic tokens

| Suggested token | Value | Usage in reference |
|---|---|---|
| `--color-page` | `#e6e4e0` (stone-200) | `body` background, the "table" the panels sit on |
| `--color-surface` | `#ffffff` | Default panel, navbar background |
| `--color-surface-sand` | `#f7f5f1` (stone-100) | Alternate panels ("Why us", contact form) |
| `--color-surface-beige` | `#e9dcc6` (beige-200) | CTA panel background and image fade gradient |
| `--color-ink` | `#131313` (gray-900) | Dark panels, footer, secondary button background, primary button hover |
| `--color-ink-2` | `#2f2f2f` (gray-800) | Hero panel and preloader background |
| `--color-text` | `#000000` | Body and heading text |
| `--color-text-muted` | `#000000a8` / `#00000099` / `#0000008c` | Secondary copy, metadata |
| `--color-text-on-dark` | `#ffffff`, `#ffffffe6` (80), `#ffffffa6` (60) | Hero copy, footer copy |
| `--color-accent` | `#d6fd70` (primary-400) | Primary button, highlight post card, text-primary on dark |
| `--color-accent-soft` | `#e3fbb0` (primary-300) | Footer giant wordmark colour, lilac-named panels |
| `--color-accent-deep` | `#4f8a10` (primary-600) | Primary border colour, focus outlines, accent text on light |
| `--color-tint-butter` | `#fcffa8` (yellow-100) | Service card / post card / panel tint |
| `--color-tint-blush` | `#fdf0a0` (yellow-200) | Service card tint |
| `--color-tint-mint` | `#eefcd1` (primary-200) | Service card tint |
| `--color-tint-mist` | `#f1f9dc` (primary-100) | Soft background tint |
| `--color-tertiary-btn` | `#ebf213` (yellow-300) | Tertiary button background |
| `--color-border` | `#e4e2de` (stone-300) | Main hairline borders on light |
| `--color-border-soft` | `color-mix(in srgb, currentcolor 16%, transparent)` | Inherit-colour dividers |
| `--color-border-on-dark` | `#ffffff1f` / `#ffffff40` | Footer divider, glass card borders |

Button colour pairs:
- **Primary**: lime `#d6fd70` background with `#131313` text. On hover the colours swap to a `#131313` background with lime text.
- **Secondary**: `#131313` background with lime text. On hover it becomes lime with dark text.
- **Tertiary**: `#ebf213` background with dark text. On hover it becomes dark with yellow text.
- **On-dark variant**: on hover it becomes a white background with dark text.

## 3. Typography

Fonts are loaded through Google WebFont Loader (`webfont.js 1.6.26`). The loader requests:
- `Plus Jakarta Sans:200,300,400,500,600,700,800`
- `Host Grotesk:300,400,500,600,700,800`
- `Geist Mono:100,...,900`

| Role | Family | Usage |
|---|---|---|
| Heading | **Plus Jakarta Sans** | h1–h6, display, statements |
| Body | **Plus Jakarta Sans** | Paragraphs |
| Accent | **Host Grotesk** | Buttons, footer giant wordmark |
| Label | **Geist Mono** | Nav links, section eyebrows, labels (uppercase, `+0.12em`) |

Base body text: `1rem` / line-height `1.5` / weight 400 / letter-spacing `-0.02em`.

| Style | Desktop | ≤991px | ≤767px | ≤479px | Line-height | Weight | Tracking |
|---|---|---|---|---|---|---|---|
| hero-title | 3.97rem | 3.04rem | 1.85rem | 1.85rem | 1.0 | 400 | -0.04em |
| display | 4.5rem | 3.83rem | 3.33rem | 2.75rem | 1.1 | 500 | -0.06em |
| page-title | 4.71rem | 3.61rem | 3.07rem | 2.6rem | | 500 | |
| h1 | 3.75rem | 3.31rem | 2.95rem | 2.5rem | 1.2 | 500 | -0.06em |
| h2 (style) | 3rem | 2.53rem | 2.29rem | 2rem | 1.2 | 500 | -0.06em |
| h2 (rich text) | 2rem | | | | 1.2 | 500 | -0.04em |
| section-statement | 3.8rem | 2.96rem | 2.54rem | 2.2rem | | 500 | |
| h3 | 1.5rem | | | | 1.33 | 500 | -0.04em |
| h4 | 1.25rem | | | | 1.3 | 500 | -0.02em |
| h5 | 1.125rem | | | | 1.3 | 500 | -0.02em |
| h6 | 1rem | | | | 1.3 | 500 | -0.02em |
| paragraph-1 (lead) | 1.25rem | | | | 1.5 | 400 | -0.02em |
| paragraph-2 (body) | 1rem | | | | 1.5 | 400 | -0.02em |
| paragraph-3 (small) | 0.875rem | | | | 1.5 | | |
| paragraph-4 (micro) | 0.75rem | | | | | | |
| eyebrow / nav label | 1rem, Geist Mono, UPPERCASE | | | | 1.25 | 500 (nav 400) | +0.12em |
| code-label | 0.625rem | | | | | | |
| stat-number-large | 4.5rem | 3.86rem | 3.44rem | 3rem | | | |
| footer wordmark | 28vw (25.5vw mobile) | | | | 0.82 | 400 | -0.03em |

Letter-spacing scale: `-0.06 / -0.04 / -0.03 / -0.02 / -0.01 / 0 / +0.12em`.
Line-height scale: `0.82, 0.9, 1, 1.1, 1.2, 1.25, 1.3, 1.33, 1.5`.

Eyebrow pattern: a 4×4px square "dot" in currentColor, then a `0.75rem` gap, then the uppercase mono label.

## 4. Spacing and layout

- **Breakpoints** (Webflow defaults, desktop-first): `991px`, `767px`, `479px`. Additional upscale breakpoints are `1440px` and `1920px`.
- **Container**: `container-main` is 80rem (`1280px`), although `.container-main` is set to `max-width: none` inside panels. Content width is controlled by panel padding. `container-small` is `48rem`.
- **Container side padding** (`container-pd`): 3.25rem on desktop, 2rem at ≤991px, 1.25rem at ≤767px and 1rem at ≤479px.
- **Section vertical padding** (`spacer-section`): 4.5rem on desktop, 3.5rem at ≤991px and 3rem at ≤767px. `section-small` is 4, 3 and 2.5rem.
- **Panel inset from viewport** (`panel-inset`): 0.75rem on desktop and 0.5rem on mobile.
- **Gap between panels** (`panel-gap`): 1.25rem on desktop and 0.75rem on mobile.
- **Spacer scale**: 0.125, 0.25, 0.5, 0.75, 1, 1.25, 1.5, 1.75, 2, 2.25, 2.5, 2.75, 3, 3.5, 4, 4.5, 5, 6 and 8rem. Fluid variants use `min(Xrem, Ysvh)`.
- **Radius scale**: xs 0.25rem, sm 0.5rem, main 0.75rem, lg 1.25rem, xl 1.5rem (panels), pill 5rem (buttons), full 50%.
- **Blur**: sm 0.625rem, lg 1rem. Glass cards use 16–20px blur with `saturate(1.2–1.5)`.
- **Grids**:
  - Footer top: `1.1fr 1.6fr`
  - Hero dock: `1.15fr 1fr 1fr 1fr`
  - Service card: `0.85fr 1.15fr` (text and media)
  - Post card: `1fr clamp(12rem, 40%, 18rem)`
  - Gaps are mostly 0.75–1.25rem inside components and 3rem between footer columns.

## 5. Components

### Navbar
- **Not** fixed. It is a white rounded bar (radius 1.25rem) with height `4.75rem`, sitting at the top of the page as the first "panel".
- Logo height is 1.75rem.
- Links use Geist Mono, uppercase, 1rem, `+0.12em` tracking, `opacity .7`. On hover the opacity goes to 1, with a `.2s` transition.
- The CTA is a pill button.
- On mobile there is a 2.75rem round grey burger button. The open and close icons cross-fade, and the menu animation lasts 0.3s.

### Buttons
- Pill shape (radius 5rem), Host Grotesk 500 at 1rem.
- Asymmetric padding: `0.25rem 0.25rem 0.25rem 1rem`. The label sits on the left and a **circular icon chip** sits on the right inside the pill.
- Colours swap on hover with a 0.4s transition.
- **Text roll on hover**: a `.button-text-mask` uses `overflow: hidden` and holds two stacked copies of the label (`.button-text` and `.button-text.is-hover`). On hover the label slides up and the duplicate slides in. This is why the HTML repeats labels such as "Book a call Book a call".

### Text link
- Underline drawn with `background-image` at `100% 1px`.
- On hover the underline shrinks to `0%` from the right, over 0.35s with `cubic-bezier(.165,.84,.44,1)`.

### Hero
- A dark panel with height `calc(100svh - 7.5rem)` and a minimum height of 34rem.
- A background video (poster plus mp4/webm) shows a meeting scene, with a play/pause icon.
- A multi-layer overlay sits on top: radial darkening from the bottom-left and bottom-right, a top fade, and a bottom-up `#0c100e` gradient.
- The title sits **bottom-left** (max-width 38rem). It uses weight 400, line-height 1, the lead paragraph at 80% white, and two buttons.
- Along the bottom runs a **glass "dock"**: four cards showing a rating card plus three KPI cards with small inline SVG charts (bars, sparkline, ring).
- Cards use a 1px border at `#ffffff40`, radius 1.25rem, `blur(20px) saturate(1.4)`, a 135° white gradient sheen, `inset 0 1px #ffffff47` and `0 24px 50px -28px #000000bf`.

### Service practices (homepage)
- The panel is `355vh` tall, with a **sticky** inner block (`top: .75rem`, `height: calc(100svh - 1.5rem)`).
- Tabs (01–04) carry progress lines. A horizontal track of tinted cards (butter, blush, lilac, mint) is scrubbed by scroll.
- Each card has text on the left and an image on the right with radius 0.75rem.

### Gantt / approach
- A 16-week timeline grid (W1–W16) with four phases.
- Each phase expands to show "Key activities", "Deliverables" and "Review point". The expand uses a `grid-template-rows` transition of 0.45s.

### Why-us split
- An image with a floating number badge, next to numbered points (01/02/03) separated by hairlines.

### Case cards
- An image with a floating glass caption pinned to the bottom (`bottom/left/right: 1rem`, 80% white, `blur(16px)`).
- Accordion-style case items with a plus/minus toggle line.

### Post cards
- A lime or butter tinted card with the text on the left and an image on the right.
- On hover the image scales 1 → 1.06 (0.8s), the "Read" link shifts `x 6px` and the arrow icon rotates 45°.

### CTA panel
- Beige `#e9dcc6` with min-height 36rem.
- The image covers the right 64%, and a left-to-right beige gradient (`#e9dcc6 0–36%` fading to transparent at 58%) blends it into the panel.
- Content max width is 46rem. The panel has `data-parallax` on its image.

### Footer
- A dark `#131313` rounded panel.
- Top grid `1.1fr / 1.6fr`: brand blurb plus newsletter on one side, link columns on the other.
- A **giant wordmark** of the brand name in Host Grotesk at 28vw, line-height 0.82, coloured `#e3fbb0`. It is non-selectable and decorative.
- A legal row (0.875rem, gray-400) sits under a `#ffffff1f` hairline.

### Other
- Preloader: a dark full-screen layer with a brand word whose characters slide up in a mask, a tagline and a progress bar.
- Cookie banner.
- Contact page: two side-by-side panels (form plus sand-coloured FAQ).
- Every panel uses `overflow: clip`.

## 6. Motion and interaction

- **Engine**: Webflow Interactions (IX3) on **GSAP 3.15 + ScrollTrigger + SplitText**, hosted on Webflow's CDN. Elements opt in through data attributes. There is no custom inline script.
- **Signature easing**: `cubic-bezier(.165, .84, .44, 1)`, an easeOutQuart-like curve used for almost every CSS transition. Durations are 0.25–0.45s for UI and 0.7–1s for larger transforms.

| Attribute | Trigger | Effect |
|---|---|---|
| `data-reveal="fade-up"` | ScrollTrigger enters at `top bottom`, plays once | Opacity 0 → 1, 0.6s, delay 0.4s |
| `data-reveal="stagger"` | Enters at `top bottom` | Block fade, 0.6s |
| `data-reveal="scale"` | Enters at `top bottom` | Media fade, 0.6s |
| `data-reveal="cards"` | `top 85%` | Direct children: opacity 0 → 1, `y 40px → 0`, 0.6s, stagger 0.2s |
| `data-reveal="scrub"` | Scrubbed from `top bottom` to `bottom center`, scrub 0.8 | SplitText **chars**: opacity 0.48 → 1, stagger 0.01. A "reading highlight" on large statements. |
| `data-parallax="true"` | Scrubbed through the viewport | Inner `img` at scale 1.15, `yPercent -6 → 6` |
| `data-hero="eyebrow / title / summary / buttons / visual"` | Page load, after the preloader | Opacity fade-ins at about 2.0–2.1s, 0.6s each, with dock visuals following |
| Preloader | Page load | Brand characters `yPercent 110 → 0`, char-masked, stagger 0.04, 0.8s, then the tagline fades in |
| Services sticky | Scroll scrub 0.6 (`top top` to `bottom bottom`) | Horizontal card track plus active tab progress |

- **Reduced motion**: every scroll interaction has `conditionalPlayback: prefers-reduced-motion → skip-to-end` or `dont-animate`. The background video falls back to a still image.
- **Hover micro-interactions**:
  - Button text roll and colour swap
  - Glass card sheen brightening
  - Post image zoom 1.06
  - Arrow rotate 45°
  - Underline wipe
  - Nav opacity change

## 7. Homepage section order

1. **Navbar**: a white rounded bar.
2. **Hero**: a dark video panel with the headline bottom-left, two CTAs and a glass KPI dock.
3. **About**: a "trusted by" logo strip, a large statement paragraph, avatar overlap and a link to "How we work". Below it sits a dot-grid data visual of client partnerships with filter tabs, KPI stats and a founder quote.
4. **Services**: a sticky, scroll-scrubbed set of four practice cards with numbered tabs.
5. **Approach**: a 16-week Gantt timeline with expandable phases.
6. **Why us** (sand panel): a "15 yrs" image badge and three numbered principles, with a team CTA.
7. **Selected cases**: headline, KPI row, then accordion case items with images and glass captions.
8. **Testimonials**: quote cards.
9. **Pricing**: three plan cards with a one-off / monthly toggle.
10. **Insights**: one large featured post and two smaller post cards.
11. **CTA panel**: beige, with an image fading in from the right and a closing headline.
12. **Footer**: dark, with brand, newsletter and link columns, a giant lime wordmark and a legal row.

The inner pages reuse the same panel system:
- **About**: story, timeline, principles, team (dark panel), CTA.
- **Services**: one tinted panel per practice (butter, lilac, blush, mint), then a dark panel and FAQ.
- **Case studies**: hero, featured, list, lilac panel, CTA.
- **Insights**: hero, featured, list, CTA.
- **Contact**: form panel plus sand FAQ panel.

---

## 8. Recommended adaptation for a diversified European holding company

**Goal**: keep the reference's *feel*, meaning the panelled bento layout, warm neutrals, restrained single accent, mono eyebrows, tight medium-weight headings and calm 2D motion. At the same time, give RAVHOLD its own more institutional and less "startup-coach" identity. Do not reproduce the reference layouts section by section.

### 8.1 Palette direction

Keep the warm stone page and near-black ink. Replace the acid lime with a more corporate signature accent while keeping its role as "one bright note". Two options follow.

**Option A (recommended): "Baltic ink and brass"**

| Token | Value | Role |
|---|---|---|
| `--rh-page` | `#e7e5e0` | Page background (warm stone, close to the reference `#e6e4e0`) |
| `--rh-surface` | `#ffffff` | Default panel |
| `--rh-sand` | `#f6f4ef` | Alternate panel |
| `--rh-ink` | `#0f1720` | Dark panels and footer (blue-black, more institutional than `#131313`) |
| `--rh-ink-2` | `#1b2631` | Hero overlay base |
| `--rh-accent` | `#c9f26b` | Signature accent: a slightly deeper lime that stays recognisably in the reference family. Used on buttons and the wordmark. |
| `--rh-accent-deep` | `#3f6f12` | Accent text and focus rings on light backgrounds (AA contrast on white) |
| `--rh-brass` | `#b08d57` | Secondary heritage accent: hairlines, stamp and seal, stationery |
| Tints | `#eef3e2` sage, `#f3ead8` parchment, `#e4ebf0` mist-blue, `#efe6df` clay | One tint per business division panel |

**Option B (conservative)**: drop the lime entirely and use the brass `#b08d57` as the only accent on `#0f1720` and stone. This is more traditional, with less contrast energy.

Contrast rules:
- Lime and brass are **never** used for body text on white.
- Lime-on-ink and ink-on-lime are the button pairs.
- Use `--rh-accent-deep` for accent text on light surfaces.

### 8.2 Typography

- **Headings**: *Plus Jakarta Sans* works well, but a distinct identity would come from **"Instrument Sans"** or **"Manrope"** at weight 500 with -0.04 to -0.05em tracking. Another option is a restrained serif for display headlines only, such as **"Fraunces"** (optical, 400) or **"Newsreader"**. A serif adds a European "established house" tone.
- **Body**: Plus Jakarta Sans or Inter, 1rem/1.55, -0.01em.
- **Labels**: keep a monospace eyebrow (Geist Mono or **JetBrains Mono / IBM Plex Mono**) in uppercase at +0.12em. Use it to label the KRS, NIP and REGON registry details and the division codes, for example "01 / TRADE".
- Self-host the fonts via `@font-face` (woff2) rather than the WebFont Loader. This removes the render-blocking script and avoids third-party font requests for GDPR reasons.

### 8.3 Layout system

- Keep the **inset rounded panel** architecture: page inset 0.75rem, gap 1.25rem, panel radius 1.5rem, container padding 3.25 / 2 / 1.25 / 1rem, section padding 4.5 / 3.5 / 3rem. Use the same breakpoints: 991, 767 and 479px.
- Make it distinctive with a **visible 12-column hairline grid** in hero and section headers. Thin `currentcolor 12%` rules and registry-style metadata rows evoke corporate filings.
- Add a **"division index"** pattern. Business activity areas are presented as a numbered ledger table (code, area, short description, status tag such as "Registered activity" or "Active service"), not as coaching-style cards. This honestly separates registered PKD activities from verified operations.

### 8.4 Hero

- Avoid the reference's stock video and fabricated KPI dock.
- Use a dark ink panel with an abstract **2D geometric composition** derived from the logo mark: slowly drifting line grids, or a map-free "network of divisions" diagram made of SVG lines and nodes.
- The glass dock idea can be kept but filled only with verifiable facts: "Registered in Poland", "KRS 0000327549", "Share capital PLN 50,000", and the number of business areas. No invented statistics.

### 8.5 Signature components

- **Division panels**: each business area gets a tinted panel (sage, parchment, mist, clay) containing a monospace division code, a heading, a statement and the services list. On the homepage, a sticky stacked-card scroll (cards slide up and stack) can replace the reference's horizontal track.
- **Registry strip**: a full-width mono band carrying the company's legal identifiers. This is unique to this brand.
- **CTA panel**: a parchment background with a large brass outline seal or monogram, instead of a stock photo.
- **Footer**: keep the giant wordmark idea ("RAVHOLD" at about 24vw in accent colour on ink) with the legal identifiers in the legal row. Do not show an address, location or phone number.
- **Buttons**: keep the pill with the right-hand circular arrow chip and the text-roll hover. These are cheap, elegant and clearly 2D.

### 8.6 Motion (strictly 2D)

- Build with GSAP 3 + ScrollTrigger (+ SplitText, now free) or a light vanilla IntersectionObserver alternative. Mirror the attribute API: `data-reveal="fade-up|cards|scrub"` and `data-parallax`.
- Easing: `cubic-bezier(.165,.84,.44,1)`.
- Durations: 0.6s for reveals, 0.2s stagger for cards, 0.4s for UI.
- Statement paragraphs get a character-opacity scrub (0.48 → 1).
- Parallax images run at scale 1.12 with ±5% y movement.
- A short preloader (under 1.2s, skippable, shown once per session) with the brand letters sliding up through a mask.
- Respect `prefers-reduced-motion`: skip straight to the final state.
- No 3D transforms, perspective, WebGL or tilt effects.

### 8.7 Imagery

- Prefer licensed, documented photography (for example, Unsplash or Pexels licences recorded in the image ledger) of European architecture, logistics, offices and materials.
- Apply a unified treatment: slight desaturation, warm grade and `object-fit: cover`, inside radius 0.75rem crops.
- Pair photos with flat 2D line illustrations for divisions where real photography would imply unverified operations.
