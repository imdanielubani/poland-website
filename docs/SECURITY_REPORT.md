# Security assessment report

| | |
|---|---|
| Scope | RAVHOLD corporate website: public site, contact and careers forms, administration area, deployment configuration |
| Commit assessed | `7602246` plus the changes in the commit that adds this report |
| Date | 2026-12-18 |
| Method | Automated dependency audits, automated feature tests, manual review against the OWASP Top 10 (2021), browser checks of headers and policy |
| Environment | Local Docker (PHP 8.3, MariaDB 10.11 / SQLite), headless Chrome |
| Not covered | The production server (not yet deployed); penetration testing by an independent party; Hostbeak infrastructure |

## 1. Summary

No critical or high-severity issues are open. Two medium items are accepted risks with documented
mitigations (CSP `unsafe-eval`, inline styles). Several items require action at deployment time and are
listed in section 6.

## 2. Dependency audits

| Tool | Scope | Result |
|---|---|---|
| `npm audit` | all packages | **0 vulnerabilities** |
| `npm audit --omit=dev` | runtime packages | **0 vulnerabilities** |
| `composer audit` | all packages (after removing the unused `laravel/pao`) | **No security vulnerability advisories found** |

## 3. Automated tests

PHPUnit, SQLite in-memory database, run inside the development container:

- Full suite: **169 tests passed, 965 assertions, 0 failures**.
- `ContentComplianceTest` (added with this report, run separately): **2 tests passed, 91 assertions**.
  A deliberate probe file containing a prohibited term was detected by the test and then removed.

### Manual checks (local server, headless browser and curl)

| Check | Result |
|---|---|
| Response headers on `/` | CSP with nonce, `X-Frame-Options: DENY`, `nosniff`, Referrer-Policy, Permissions-Policy, COOP/CORP present |
| Session cookie | `HttpOnly`, `SameSite=Lax` (`Secure` applies in production over HTTPS) |
| `GET /.env` | 404 |
| `GET /admin` unauthenticated (default path) | 302 to the sign-in page; with a private `ADMIN_PATH` set, `/admin/login` returns 404 and the private path returns 200 |
| Browser console on 8 public pages and 3 admin pages under the enforced CSP | No policy violations; Alpine initialised on every page; mobile menu opens |

Security-relevant test classes:

| Test class | Covers |
|---|---|
| `SecurityHeadersTest` | CSP present with a per-request nonce, every inline script carries it, no `'unsafe-inline'` scripts, `object-src 'none'`, `frame-ancestors 'none'`; HSTS only over HTTPS; report-only mode; session cookie flags |
| `AdminAuthTest` | Generic sign-in errors, lockout, session regeneration, two-factor challenge and recovery codes, password reset without account enumeration, sessions revoked on reset |
| `AdminAccessTest` | Role permissions on every admin area, user management guards (self-demotion, last super administrator), audit log |
| `AdminContentTest`, `AdminMediaTest`, `AdminEnquiriesTest` | Authorisation per action, publishing rules, upload re-encoding and limits, CSV formula-injection protection |
| `EnquiryTest`, `CareersTest` | Validation, CSRF middleware, honeypot and time-trap, rate limiting, file type and content checks, rejection of macro-enabled documents, private CV storage |
| `PrunePersonalDataTest` | Retention deletes expired records and CV files only; zero/negative periods rejected |
| `SeoTest` | No admin URLs in the sitemap; robots blocks non-production; structured data contains no address or contact properties |
| `ContentComplianceTest` | No prohibited terms in the repository or rendered pages; no e-mail, telephone, postal address or map data on public pages |
| `LegalPagesTest`, `InsightsTest` | Markdown rendered with raw HTML stripped and unsafe links removed |

## 4. OWASP Top 10 review

| # | Category | Controls | Status |
|---|---|---|---|
| A01 | Broken access control | Every admin route behind `auth`, `admin.active` and a `can:` permission; `Gate::before` maps permissions; CV files on a non-served private disk with authorised, audited download; IDs not trusted for privilege decisions | Pass |
| A02 | Cryptographic failures | HTTPS forced and HSTS in production; encrypted session payload and cookies; two-factor secrets and recovery codes encrypted at rest; bcrypt (12 rounds) for passwords; IPs stored only as HMAC | Pass |
| A03 | Injection | Eloquent/query builder only, `LIKE` wildcards escaped; Blade escaping; Markdown with HTML stripped; JSON-LD hex-escaped; CSV cells prefixed against formula injection | Pass |
| A04 | Insecure design | Honeypot + encrypted time-trap + rate limits on public forms; retention limits on personal data; deny-by-default roles; no public deploy endpoints | Pass |
| A05 | Security misconfiguration | Security headers on every response; `APP_DEBUG=false` template; directory listing disabled; dotfiles blocked; admin `noindex`/`no-store`; robots blocks non-production hosts | Pass (verify on server) |
| A06 | Vulnerable components | Audits in section 2; lock files committed; update procedure in HOSTBEAK_DEPLOYMENT.md | Pass |
| A07 | Identification and authentication | Lockout (5 attempts per email+IP), generic messages, 14-character passwords with breach check in production, optional TOTP 2FA with replay protection, idle timeout, session regeneration and revocation | Pass |
| A08 | Software and data integrity | Releases built from committed tree only; uploads re-encoded (images) or structure-checked (DOCX/PDF magic bytes, no macros) | Pass |
| A09 | Logging and monitoring | Audit log for sign-ins, failures, content changes, personal-data views, exports, downloads and retention; daily application logs (30 days) | Pass |
| A10 | Server-side request forgery | The application makes no outbound requests based on user input | Not applicable |

## 5. Findings

| ID | Severity | Finding | Resolution |
|---|---|---|---|
| F-01 | Medium (accepted) | CSP allows `'unsafe-eval'` because Alpine.js evaluates directive expressions at runtime. | Accepted. All expressions are authored templates; scripts without the nonce and all third-party origins remain blocked. Revisit if the front end moves to the Alpine CSP build. |
| F-02 | Low (accepted) | CSP allows inline style attributes (`style-src 'unsafe-inline'`). | Accepted. Required by the animation library and CSS custom properties; style injection cannot execute script under this policy. |
| F-03 | Low (fixed) | Session payload encryption depended on the `.env` file. | Default changed to encrypted; secure cookie defaults to on in production. |
| F-04 | Low (fixed) | `robots.txt` was static and allowed indexing of every host, including staging copies. | Replaced by a route that disallows everything outside production. The admin path is private (`ADMIN_PATH`) and deliberately not listed. |
| F-05 | Info (fixed) | Development dependency `laravel/pao` was unused. | Removed. |
| F-06 | Info | Polish law (art. 206 KSH) may require the company seat and registry court on business letters and the website; the brief forbids location data. | Legal decision for the client; see stationery guide. |

## 6. Actions required at deployment

1. Use `deployment/.env.production.example`; confirm `APP_DEBUG=false`, `SESSION_SECURE_COOKIE=true`, `HSTS_ENABLED=true`.
2. Confirm the document root is the application's `public/` folder (or option B) so that `.env`, `storage/` and `vendor/` are never web-accessible; test `https://<domain>/.env` returns 403/404.
3. Create the first administrator with `php artisan ravhold:create-admin` (unique 14+ character password, never stored in `.env`) and enable two-factor authentication immediately.
4. Set `RAVHOLD_NOTIFY_ADDRESS` and SMTP credentials; send a test enquiry.
5. Enable the cron entries; confirm the nightly backup and retention tasks run.
6. After go-live, check response headers with `curl -sI https://<domain>/` and a browser console with no CSP violations.
7. Re-run `composer audit` and `npm audit` before every release.
