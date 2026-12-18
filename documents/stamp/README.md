# RAVHOLD corporate stamp — proposed designs

> **Proposed corporate design.** These files are design proposals. They are **not** an officially
> registered or legally issued seal, and no stamp should be produced from them until the management
> board of RAVHOLD Sp. z o.o. has approved the design in writing.

## Designs

| Design | Size | Content |
|---|---|---|
| Circular | 40 × 40 mm | Full company name, KRS, NIP, REGON, monogram |
| Rectangular | 60 × 24 mm | RAVHOLD, legal form in full, NIP, REGON, KRS, monogram |
| Minimal seal | 22 × 22 mm | RAVHOLD SP. Z O.O., monogram |

No address or contact details appear on any design.

## Versions and formats

| Folder | Contents |
|---|---|
| `svg/` | Outlined vector artwork — `-production-` (pure black, for stamp makers) and `-digital-` (brand ink) |
| `svg-editable/` | Same designs with live text (Host Grotesk, Geist Mono) for adjustment in a vector editor |
| `pdf/` | Vector PDF at true size, for stamp makers |
| `png/` | Transparent PNG at 1200 px and high resolution (4800 px) |
| `ravhold-stamp-specimen-proposed.*` | Presentation sheet for approval (PDF, PNG, HTML) |
| `ravhold-stamps-editable.docx` | Word document with each design on its own page at true size; text editable, stamp pictures movable and resizable |

Production notes: supply the `-production-proposed` PDF or SVG at 100% scale; all type is outlined;
minimum line weight 0.25 mm; ask for a proof and check every identifier against the National Court
Register before ordering.

Regenerate all files with `npm run brand:stamp` (sources: `tools/branding/stamp.mjs`, `tools/branding/stamp-document.mjs`).
