# Delivery report

RAVHOLD Sp. z o.o. corporate website and corporate identity package — delivery of milestones M1–M10.
Date: 2026-12-18.

## 1. Commit log

All 45 commits are on the `main` branch of the project repository. Every commit is a self-contained change;
history was never rewritten or force-pushed. Commits carry no tool attribution trailers, because the brief's
prohibited-terms rule applies to the repository.

| # | Commit | Message | Milestone | Push status |
|---|---|---|---|---|
| 1 | `a2f0384` | chore: scaffold Laravel 13 application | M1 Foundation | Pushed |
| 2 | `9d9f06f` | docs: add internal research dossier | M1 Foundation | Pushed |
| 3 | `b28ab40` | chore: add Docker development environment and environment template | M1 Foundation | Pushed |
| 4 | `c57954a` | feat: add verified corporate facts configuration | M1 Foundation | Pushed |
| 5 | `082479e` | chore: configure frontend toolchain | M1 Foundation | Pushed |
| 6 | `592e869` | feat: establish design tokens and base styles | M2 Design and branding | Pushed |
| 7 | `cd201e8` | feat: design RH monogram and vector logo family | M2 Design and branding | Pushed |
| 8 | `882a254` | feat: export logo package to PNG, PDF and favicon set | M2 Design and branding | Pushed |
| 9 | `b3e220c` | docs: add corporate brand guidelines (HTML and PDF) | M2 Design and branding | Pushed |
| 10 | `589ce22` | feat: add UI component library | M2 Design and branding | Pushed |
| 11 | `2abaeba` | feat: add site layout and SEO metadata layer | M3 Frontend and navigation | Pushed |
| 12 | `7293a64` | feat: add public route map, controllers and navigation config | M3 Frontend and navigation | Pushed |
| 13 | `9fa782d` | feat: build site header with mega menu and mobile navigation | M3 Frontend and navigation | Pushed |
| 14 | `1c01349` | feat: build corporate footer | M3 Frontend and navigation | Pushed |
| 15 | `cf92695` | feat: add branded error pages | M3 Frontend and navigation | Pushed |
| 16 | `1f5f645` | feat: build corporate home page | M4 Corporate pages | Pushed |
| 17 | `1afc69b` | feat: build About RAVHOLD corporate profile | M4 Corporate pages | Pushed |
| 18 | `65d4399` | feat: build Investments & Business Development page | M4 Corporate pages | Pushed |
| 19 | `4268acd` | feat: build business activities overview and nine area pages | M4 Corporate pages | Pushed |
| 20 | `b7a34c7` | feat: add legal pages and cookie preferences | M4 Corporate pages | Pushed |
| 21 | `f221e54` | feat: add responsive AVIF/WebP image pipeline and licence register | M5 Images and animations | Pushed |
| 22 | `417d9d8` | feat: add smooth scrolling, split-text and scroll reveal system | M5 Images and animations | Pushed |
| 23 | `9147e80` | feat: add image reveals, parallax, hero entrance and counters | M5 Images and animations | Pushed |
| 24 | `31f7f32` | feat: add page transitions, scroll progress and scroll timelines | M5 Images and animations | Pushed |
| 25 | `05466a0` | feat: add micro-interactions, ambient movement and motion guide | M5 Images and animations | Pushed |
| 26 | `e0b2400` | feat: add content database schema and Eloquent models | M6 Backend and database | Pushed |
| 27 | `d552c1c` | feat: add enquiries, careers, audit and role-based access schema | M6 Backend and database | Pushed |
| 28 | `e8c020f` | feat: seed baseline content and serve pages from the database | M6 Backend and database | Pushed |
| 29 | `2bbd5d9` | feat: add secure business enquiry form and processing | M6 Backend and database | Pushed |
| 30 | `8418d26` | feat: add Insights publication and verified project portfolio | M6 Backend and database | Pushed |
| 31 | `e40c815` | feat: add secure administrator authentication | M7 Administration / CMS | Pushed |
| 32 | `d4705eb` | feat: add role-based access, dashboard, administrators and audit log | M7 Administration / CMS | Pushed |
| 33 | `2f0f586` | feat: add content management for pages, activities, articles and projects | M7 Administration / CMS | Pushed |
| 34 | `4284076` | feat: add media library and enquiry management | M7 Administration / CMS | Pushed |
| 35 | `29664e9` | feat: add careers, vacancies and secure job applications | M7 Administration / CMS | Pushed |
| 36 | `66deb9a` | feat: add A4 corporate letterhead in DOCX, HTML, PDF, SVG and PNG | M8 Stationery | Pushed |
| 37 | `75167e2` | feat: add proposed corporate stamp designs | M8 Stationery | Pushed |
| 38 | `d14d3c2` | docs: add stationery guide in DOCX, PDF and HTML | M8 Stationery | Pushed |
| 39 | `9349389` | feat: add security headers with nonce-based CSP, HSTS and secure cookies | M9 Security, testing, SEO | Pushed |
| 40 | `06ea8e0` | feat: schedule GDPR retention pruning, reset-token cleanup and queued mail | M9 Security, testing, SEO | Pushed |
| 41 | `7602246` | feat: add XML sitemap, dynamic robots.txt and organisation schema | M9 Security, testing, SEO | Pushed |
| 42 | `0774b80` | docs: add security documentation, assessment report and compliance test | M9 Security, testing, SEO | Pushed |
| 43 | `89a69a3` | feat: add release build, server deployment, rollback and backup scripts | M10 Deployment and delivery | Pushed |
| 44 | `fa512f5` | docs: add Hostbeak deployment guide and backup and recovery procedures | M10 Deployment and delivery | Pushed |
| 45 | (this commit) | docs: finalise README and delivery report | M10 Deployment and delivery | Pushed |

Note on commit 39: it also contains the deletion of the static `public/robots.txt`, which belongs with
commit 41 (dynamic robots route). Commit 41's message records this.

## 2. Verification status

| Area | Status |
|---|---|
| Automated tests | Final full run: **171 tests passed, 1,056 assertions, 0 failures** (PHPUnit, SQLite in-memory); includes the repository-wide compliance scan |
| Dependency audits | `npm audit` and `composer audit`: no advisories |
| Browser checks | Public and admin pages checked in headless Chrome under the enforced CSP; responsive and motion QA performed during M3–M5 |
| Corporate documents | Letterhead DOCX rendered with an independent word processor (header, footer, page numbering correct); stamp and stationery files rendered and inspected |
| Deployment scripts | Syntax-checked only; **not yet executed on the Hostbeak server** |
| Production deployment | **Not deployed.** No claim of a live site is made |

## 3. Decisions required from the company

1. **Company seat on business documents (art. 206 KSH).** Polish law may require business letters, order
   forms and the website to state the company's seat and address and the registry court. The brief prohibits
   location data, so none is shown. The management board should confirm the approach with its legal adviser.
2. **Proposed stamp.** The three stamp designs are proposals, not a registered or issued seal. Approve a design
   in writing before ordering, and check the identifiers on the stamp maker's proof.
3. **Legal pages** (privacy, cookies, terms, GDPR, accessibility) are drafts and must be reviewed by a lawyer
   before publication.
4. **Unpublished registry facts.** The shareholding and branch details found in the KRS extract are recorded in
   the internal research but deliberately not published. Decide whether any of them should appear.
5. **Licences and concessions.** Entries in the KRAZ register (employment agency) and a URE fuel concession
   could not be verified; the site therefore makes no claim that these services are currently offered.
6. **Insights articles** are industry commentary with cited sources. Facts the research could not confirm are
   marked in the research notes; review them before publishing.
7. **Images.** Check stock images for visible third-party brand marks before launch (see IMAGE_REGISTER.md).
8. **Domain and hosting.** Confirm domain ownership and the Hostbeak items marked "verify" in
   HOSTBEAK_DEPLOYMENT.md (PHP version, SSH, `proc_open`, cron interval, document root).

## 4. Known gaps

- Data-retention periods are stored in the `settings` table, but there is no admin screen to edit them yet.
- The site is English-only.
- Projects and vacancies are empty until the company publishes verified entries.
- Notification e-mails need SMTP credentials and `RAVHOLD_NOTIFY_ADDRESS` in production.
