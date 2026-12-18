# RAVHOLD design system

Source of truth: `resources/css/tokens.css`. The same values are used by the logo files
(`public/branding/logo/`), the letterhead, the stamp and the brand guidelines.

## Colour

| Token | Value | Role |
|---|---|---|
| `ink` | `#131313` | Primary — text, dark panels, logo |
| `ink-soft` | `#2f2f2f` | Secondary dark surface |
| `stone` | `#e6e4e0` | Main background |
| `stone-light` | `#f7f5f1` | Secondary background |
| `surface` | `#ffffff` | Panels, cards, form fields |
| `stone-mid` | `#cbc9c6` | Borders and rules |
| `lime` | `#d6fd70` | Accent — highlights, primary CTA on dark |
| `lime-soft` | `#e3fbb0` | Accent tint — footer wordmark, badges |
| `moss` | `#27470a` | Accent deep — text on lime, focus ring, hover |
| `sand` | `#e9dcc6` | Secondary — call-to-action panels |
| `muted` | `#5b5a57` | Secondary text on light (≥ 4.5:1 on stone) |
| `muted-on-dark` | `#a9a7a2` | Secondary text on ink |
| `error` / `success` | `#b42318` / `#1f7a43` | Form states |

Hover: dark buttons invert to lime with ink text; light buttons invert to ink.
Focus: 3 px lime ring with a 2 px moss outer ring (`--focus-ring`) — visible on light and dark.

## Typography

| Role | Family | Notes |
|---|---|---|
| Display / headings / body | Plus Jakarta Sans (variable) | weight 500 headings, tracking −0.04 to −0.055 em |
| Buttons, wordmark | Host Grotesk (variable) | |
| Labels, navigation, data | Geist Mono (variable) | uppercase, tracking +0.12 em, 12 px |

Scale (fluid `clamp()`): display 48→120 px, h1 40→72 px, h2 32→52 px, h3 24→32 px, lead 18→22 px.
All fonts are self-hosted (no third-party font requests).

## Layout

- Content width 1440 px, gutters 16→52 px, section rhythm 56→128 px.
- Inset rounded panels (24 px radius, 8–12 px inset) separate major sections, echoing the reference.
- Breakpoints follow Tailwind defaults (640 / 768 / 1024 / 1280 / 1536).

## Motion

- Easing `cubic-bezier(.165,.84,.44,1)` for entrances; `cubic-bezier(.76,0,.24,1)` for wipes.
- Durations 200 / 450 / 900 ms. Only `transform`, `opacity` and `clip-path` are animated.
- All motion is 2D and disabled under `prefers-reduced-motion`.
