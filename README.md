# RAVHOLD Sp. z o.o. — Corporate Website

Corporate website, content management system and corporate identity package for
**RAVHOLD Spółka z ograniczoną odpowiedzialnością** (KRS 0000327549 · NIP 7010177519 · REGON 141801015 ·
share capital PLN 50,000.00).

Built with Laravel 13 (PHP 8.3+), Blade, Tailwind CSS 4, Alpine.js, GSAP with ScrollTrigger, and Vite,
on MySQL/MariaDB. All motion is two-dimensional, respects `prefers-reduced-motion`, and never takes over
native scrolling.

## Contents

| Area | What is included |
|---|---|
| Public website | Home, About, Investments & Business Development, Business Activities overview and nine area pages, Projects (verified entries only), Insights (categories, featured article, search, reading time, related articles, sharing; industry commentary kept separate from company announcements), Careers (vacancies and speculative applications), Contact form, legal pages and cookie preferences |
| Administration (private path set by `ADMIN_PATH`; `/admin` locally) | Dashboard; pages, activities, articles, categories, projects, media, enquiries (notes, status, CSV export), vacancies, applications (private CV downloads); users with roles and permissions; audit log; two-factor authentication |
| Corporate identity | RH monogram and logo family (SVG, PNG, PDF, favicons); brand guidelines; A4 letterhead (DOCX with real header and footer, HTML, PDF, SVG, PNG); **proposed** stamp designs (circular, rectangular, minimal seal; production and digital versions); stationery guide (DOCX, PDF) |
| Operations | Security headers and CSP, rate limiting, data-retention scheduler, sitemap and structured data, release and deployment scripts, backup and rollback procedures |

No address, telephone number, e-mail address, map or location appears on the public website or in the
public corporate documents. No clients, projects, people, vacancies, awards or financial figures are
invented: the projects and vacancies sections show only entries an administrator has verified and published.

## Repository layout

```
app/                    Controllers (Site, Admin), models, services, middleware, console commands
resources/views/        Blade templates — pages/, admin/, components/, partials/, mail/
resources/{css,js}/     Tailwind styles, Alpine components and the GSAP motion system
database/content/       Editorial source content imported by the seeders (pages, activities, articles, legal)
database/{migrations,seeders}/
routes/                 web.php (public), admin.php (administration), console.php (scheduler)
documents/              Corporate identity deliverables: corporate-identity/, letterhead/, stamp/
public/branding/        Logo package and social image used by the site
tools/                  Generators for logos, guidelines, stationery, stamps and responsive images
deployment/             Release build, server deployment/rollback, backup, cron and production env template
docs/                   Technical documentation (below)
research/               Internal research notes — not published; only image-sources.json ships with releases
tests/Feature/          PHPUnit feature tests
```

## Getting started (development)

```bash
cp .env.example .env
touch database/database.sqlite
docker compose build app
docker compose run --rm --no-deps app composer install
docker compose run --rm --no-deps app php artisan key:generate
docker compose run --rm --no-deps app php artisan migrate --seed
docker compose run --rm --no-deps app php artisan ravhold:create-admin
npm install && npm run build
docker compose up app            # http://localhost:8000, administration at /admin (ADMIN_PATH)
```

Tests: `docker compose run --rm --no-deps app php artisan test`.
See [docs/DEVELOPMENT.md](docs/DEVELOPMENT.md) for details.

## Regenerating brand assets

| Command | Output |
|---|---|
| `npm run brand:logos` | `public/branding/logo/` (SVG, PNG, PDF, favicons, social image) |
| `npm run brand:guidelines` | `documents/corporate-identity/ravhold-brand-guidelines.{html,pdf}` |
| `npm run brand:letterhead` | `documents/letterhead/` |
| `npm run brand:stamp` | `documents/stamp/` |
| `npm run brand:stationery` | `documents/corporate-identity/ravhold-stationery-guide.{docx,html,pdf}` |
| `npm run images` | Responsive AVIF/WebP image set and licence register |

## Documentation

| Document | Purpose |
|---|---|
| [docs/HOSTBEAK_DEPLOYMENT.md](docs/HOSTBEAK_DEPLOYMENT.md) | Server requirements, setup, release, deployment, checks, rollback |
| [docs/BACKUP_AND_RECOVERY.md](docs/BACKUP_AND_RECOVERY.md) | Backups, retention, restore and restore testing |
| [docs/SECURITY.md](docs/SECURITY.md) | Security controls and header policy |
| [docs/SECURITY_REPORT.md](docs/SECURITY_REPORT.md) | Audit results, OWASP review, findings, deployment actions |
| [docs/DELIVERY_REPORT.md](docs/DELIVERY_REPORT.md) | Milestones, commit log, verification status and open client decisions |
| [docs/design-system.md](docs/design-system.md) | Design tokens and components |
| [docs/MOTION.md](docs/MOTION.md) | Animation techniques and accessibility rules |
| [docs/IMAGE_REGISTER.md](docs/IMAGE_REGISTER.md) | Image sources and licences |
| [documents/stamp/README.md](documents/stamp/README.md) | Proposed stamp designs and production notes |

## Status

Built and tested locally; **not yet deployed**. Deployment to Hostbeak follows
[docs/HOSTBEAK_DEPLOYMENT.md](docs/HOSTBEAK_DEPLOYMENT.md). Items awaiting the company's decision are listed
in the delivery report.

## Licence

Proprietary. © RAVHOLD Sp. z o.o. All rights reserved. Third-party images are used under the licences
recorded in the image register.
