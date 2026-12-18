# Image source and licence register

All photographs are stock images used under their provider's licence. They are **illustrative** and are not
presented as RAVHOLD facilities, projects or staff. Captions on activity pages say "Illustrative".

- Source files: `storage/app/image-sources/` (local only, not committed)
- Web variants: `public/images/<slug>-<width>.{avif,webp,jpg}` built by `npm run images`
- Machine-readable register with alt text: `research/image-sources.json`

| Image | Used in | Photographer | Source | Licence | Downloaded |
|---|---|---|---|---|---|
| `about-boardroom` | About | Benjamin Child | [Unsplash](https://unsplash.com/photos/GWe0dlVD9e0) | [Unsplash License](https://unsplash.com/license) | 2026-12-18 |
| `business-development` | Business development | Adrien CÉSARD | [Unsplash](https://unsplash.com/photos/gray-concrete-bridge-over-river-HfGEtmnRwuE) | [Unsplash License](https://unsplash.com/license) | 2026-12-18 |
| `careers-workplace` | Careers | LYCS Architecture | [Unsplash](https://unsplash.com/photos/aKij95Mmus8) | [Unsplash License](https://unsplash.com/license) | 2026-12-18 |
| `consulting-meeting` | Business areas - Consulting | Mario Gogh | [Unsplash](https://unsplash.com/photos/VBLHICVh-lI) | [Unsplash License](https://unsplash.com/license) | 2026-12-18 |
| `contact-texture` | Contact | Maarten Deckers | [Unsplash](https://unsplash.com/photos/T5nXYXCf50I) | [Unsplash License](https://unsplash.com/license) | 2026-12-18 |
| `corporate-strategy` | Strategy / approach | Sven Mieke | [Unsplash](https://unsplash.com/photos/fteR0e2BzKo) | [Unsplash License](https://unsplash.com/license) | 2026-12-18 |
| `energy-infrastructure` | Business areas - Energy | Matthew Henry | [Unsplash](https://unsplash.com/photos/yETqkLnhsUI) | [Unsplash License](https://unsplash.com/license) | 2026-12-18 |
| `finance-environment` | Business areas - Finance | Matthew Henry | [Unsplash](https://unsplash.com/photos/low-angle-photography-of-building-VviFtDJakYk) | [Unsplash License](https://unsplash.com/license) | 2026-12-18 |
| `fuel-commodities` | Business areas - Fuels and commodities | Johan Putter | [Unsplash](https://unsplash.com/photos/A7G5i-cdNJY) | [Unsplash License](https://unsplash.com/license) | 2026-12-18 |
| `hero-architecture` | Home hero | Anders Jildén | [Unsplash](https://unsplash.com/photos/low-angle-photography-of-gray-building-at-daytime-Sc5RKXLBjGg) | [Unsplash License](https://unsplash.com/license) | 2026-12-18 |
| `industrial-operations` | Business areas - Industrial | Ricardo Gomez Angel | [Unsplash](https://unsplash.com/photos/industrial-metal-pipes-and-valves-41X6FwTwPh4) | [Unsplash License](https://unsplash.com/license) | 2026-12-18 |
| `investments` | Investments | vegonaise | [Unsplash](https://unsplash.com/photos/PRW8Ls_c_qQ) | [Unsplash License](https://unsplash.com/license) | 2026-12-18 |
| `legal-texture` | Legal pages | Artur Solarz | [Unsplash](https://unsplash.com/photos/light-grey-concrete-wall-texture-FpwR-wfUhDA) | [Unsplash License](https://unsplash.com/license) | 2026-12-18 |
| `management-office` | Business areas - Management | Nastuh Abootalebi | [Unsplash](https://unsplash.com/photos/hallway-between-glass-panel-doors-yWwob8kwOCk) | [Unsplash License](https://unsplash.com/license) | 2026-12-18 |
| `news-default` | News (default image) | JJ Ying | [Unsplash](https://unsplash.com/photos/WmnsGyaFnCQ) | [Unsplash License](https://unsplash.com/license) | 2026-12-18 |
| `professional-services` | Business areas - Professional services | Lucas Kepner | [Unsplash](https://unsplash.com/photos/Yn8D5B8C-eY) | [Unsplash License](https://unsplash.com/license) | 2026-12-18 |
| `public-relations` | Business areas - Public relations | Matthias Wagner | [Unsplash](https://unsplash.com/photos/black-and-gray-microphone-on-black-stand-QrqeusbpFMM) | [Unsplash License](https://unsplash.com/license) | 2026-12-18 |
| `real-estate-architecture` | Business areas - Real estate (detail) | Kimon Maritz | [Unsplash](https://unsplash.com/photos/mQiZnKwGXW0) | [Unsplash License](https://unsplash.com/license) | 2026-12-18 |
| `real-estate-commercial` | Business areas - Real estate | kaleb tapp | [Unsplash](https://unsplash.com/photos/modern-office-building-with-blue-panels-1deQbU6DhBg) | [Unsplash License](https://unsplash.com/license) | 2026-12-18 |
| `recruitment` | Business areas - Recruitment | Cytonn Photography | [Unsplash](https://unsplash.com/photos/two-people-shaking-hands-n95VMLxqM2I) | [Unsplash License](https://unsplash.com/license) | 2026-12-18 |
| `wholesale-logistics` | Business areas - Wholesale and logistics | CHUTTERSNAP | [Unsplash](https://unsplash.com/photos/BNBA1h-NgdY) | [Unsplash License](https://unsplash.com/license) | 2026-12-18 |

Formats: AVIF and WebP at 640 / 1280 / 1920 px, JPEG fallback at 1280 / 1920 px. Each image has a
24 px blurred placeholder in `public/images/manifest.json` to avoid layout shift and blank frames.

Notes from review: `investments` contains a very small illuminated hotel sign on one tower and
`consulting-meeting` a tiny manufacturer mark on an air-conditioning unit; neither is legible at display sizes.
Replace these files if the client requires images to be entirely free of third-party marks.
