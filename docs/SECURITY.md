# Security

This document describes the security controls of the RAVHOLD website. The vulnerability
assessment with test results is in [SECURITY_REPORT.md](SECURITY_REPORT.md).

## HTTP security headers

`App\Http\Middleware\SecurityHeaders` (appended to the `web` middleware group, configured
in `config/security.php`) sends on every web response:

| Header | Value |
|---|---|
| Content-Security-Policy | Nonce-based policy (below) |
| Strict-Transport-Security | `max-age=31536000` over HTTPS when `HSTS_ENABLED` (default on in production) |
| X-Content-Type-Options | `nosniff` |
| X-Frame-Options | `DENY` (and `frame-ancestors 'none'`) |
| Referrer-Policy | `strict-origin-when-cross-origin` |
| Permissions-Policy | camera, microphone, geolocation, payment, sensors, USB disabled |
| Cross-Origin-Opener-Policy / Resource-Policy | `same-origin` |

### Content Security Policy

```
default-src 'self'; script-src 'self' 'nonce-…' 'unsafe-eval'; style-src 'self' 'unsafe-inline';
img-src 'self' data: blob:; font-src 'self' data:; connect-src 'self'; object-src 'none';
frame-src 'none'; frame-ancestors 'none'; base-uri 'self'; form-action 'self'
```

- A fresh nonce is generated per request (`Vite::useCspNonce()`); Vite bundles and the two
  inline scripts (theme/motion bootstrap and JSON-LD) carry it via the `@cspNonce` Blade
  directive. Inline scripts without the nonce are blocked; a test enforces that every inline
  script on key pages carries it.
- **Accepted risk — `'unsafe-eval'`:** Alpine.js evaluates `x-*` attribute expressions with the
  `Function` constructor. Removing it would require the restricted Alpine CSP build and a
  rewrite of every component. Exposure is limited because all Alpine expressions are authored
  templates, user content is always escaped, and inline/third-party scripts remain blocked.
- **`style-src 'unsafe-inline'`:** needed for inline `style` attributes set by Blade views
  (CSS custom properties) and by the animation library. No external stylesheets are allowed.
- No third-party origins are permitted: fonts, images and scripts are self-hosted, and the site
  loads no analytics, maps or embeds.
- Responses that define their own policy keep it (CV downloads use `sandbox; default-src 'none'`).
- `CSP_REPORT_ONLY=true` switches to `Content-Security-Policy-Report-Only` for trialling changes.
- Locally, while `npm run dev` runs, the Vite dev-server origin is allowed automatically.

## Transport and cookies

- `FORCE_HTTPS` (default on in production) makes every generated URL HTTPS; the web server
  redirects HTTP to HTTPS (see HOSTBEAK_DEPLOYMENT.md).
- Session cookie: `HttpOnly`, `SameSite=Lax`, `Secure` by default in production, encrypted
  payload (`SESSION_ENCRYPT`, default on), database-backed, expires when the browser closes.
- All cookies are encrypted by Laravel's `EncryptCookies` middleware.

## Application controls

| Area | Control |
|---|---|
| CSRF | Laravel request-forgery middleware on every state-changing web route |
| Public forms | Validation via Form Requests, honeypot field, encrypted time-trap token, per-IP rate limits (enquiries 3/min and 10/h; applications 2/min and 6/h) |
| Uploads (CVs) | PDF/DOCX only, 5 MB, magic-byte and DOCX structure check, macros rejected, stored on a private disk under random names, downloaded as attachment with `nosniff` and a sandbox CSP |
| Uploads (media) | Images re-encoded through GD to WebP (strips metadata and payloads), size and pixel limits, random names |
| Output | Blade escaping everywhere; Markdown rendered with HTML stripped and unsafe links removed; JSON-LD encoded with `JSON_HEX_TAG` |
| SQL | Eloquent / query builder only; search terms escaped for `LIKE` |
| CSV export | Formula-injection protection |
| Admin authentication | Generic failure messages, lockout after 5 attempts per email and IP, session regeneration, optional TOTP two-factor with recovery codes, idle timeout, inactive accounts signed out |
| Passwords | Minimum 14 characters with mixed case, numbers and symbols; breached-password check in production; reset links do not reveal whether an account exists; all sessions revoked on reset |
| Authorisation | Role-based permissions checked on every admin route (`can:` middleware); last active super administrator cannot be removed |
| Audit | Sign-ins, failed sign-ins, content changes, enquiry/application views, exports and downloads are recorded in the audit log |
| Admin location | Private URL path from `ADMIN_PATH` (not in code, robots.txt, sitemap or public pages; `/admin` returns 404 when set). This only reduces automated attacks; the controls above remain the real protection |
| Admin indexing | `X-Robots-Tag: noindex` and `Cache-Control: no-store` on admin responses |
| Secrets | Only in `.env` (never committed); `.env.example` contains no values |

## Reporting a vulnerability

Report suspected vulnerabilities privately to the site administrator through the channel agreed
with the company. Do not test against the production site without written authorisation.
