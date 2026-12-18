# Hosting Research: Hostbeak (Laravel 11/12 deployment)

Access date for all sources: **2026-12-18**

Legend:
- **[CONFIRMED]**: stated on a Hostbeak-owned page (hostbeak.com).
- **[INFERRED]**: not stated by Hostbeak. Based on what standard cPanel + CloudLinux shared hosting usually provides. **Check with Hostbeak support or in the control panel before relying on it.**
- **[UNKNOWN]**: no evidence either way.

---

## 1. Provider identity

Hostbeak (https://hostbeak.com) is a Nigerian hosting provider. Prices are in NGN, and nameservers are `ns1.hostbeak.com` / `ns2.hostbeak.com`. The client area and store run on WHMCS (`cart.php`, `/store/...`, `/knowledgebase/...`). Be careful not to confuse it with "Hostbreak" (hostbreak.com), which is a different, Pakistan-based company.

## 2. Products on sale [CONFIRMED]

The public store (`/cart.php`) lists only four product groups: **Web Hosting**, **WordPress Hosting**, **Professional Email** and **SSL Certificates**. No VPS, cloud, reseller or dedicated plans are listed in the public store. (The terms of service and one knowledge-base article do mention dedicated, VPS reseller and cloud services, so these may be available through sales or support.)

### 2.1 Web Hosting (cPanel shared hosting), https://hostbeak.com/store/web-hosting

| Plan  | Monthly | Annual   | Websites | Storage   | Bandwidth | Email     | Sub-domains | MySQL DBs |
|-------|---------|----------|----------|-----------|-----------|-----------|-------------|-----------|
| Prime | ₦1,000  | ₦10,000  | 1        | 2 GB      | 16 GB     | Unlimited | Unlimited   | Unlimited |
| Grand | ₦2,000  | ₦20,000  | 4        | 16 GB     | 64 GB     | Unlimited | Unlimited   | Unlimited |
| Mega  | ₦5,000  | ₦50,000  | 8        | 32 GB     | 128 GB    | Unlimited | Unlimited   | Unlimited |
| Peak  | ₦10,000 | ₦100,000 | 16       | Unlimited | Unlimited | Unlimited | Unlimited   | Unlimited |

- "Free SSL & 1-Click Apps" is listed on Prime, and the higher plans include "Everything in Prime". [CONFIRMED]
- The homepage lists these extras: daily malware scans with automatic removal, automatic vulnerability and update checks, a "TrueShield Web Application Firewall", and one-click installs (WordPress, OpenCart, Magento, Joomla, Drupal). [CONFIRMED]

### 2.2 Managed WordPress Hosting, https://hostbeak.com/store/wordpress-hosting

WP Start, WP Professional and WP Unlimited (₦3,000–₦19,000/month). Each plan allows **one WordPress site** and uses a "Modern control panel" that is not cPanel. These plans include free daily backups, CDN and staging. **They are not suitable for Laravel.** Hostbeak's knowledge base also says this platform disables `exec`, `passthru`, `popen`, `proc_open`, `shell_exec`, `system`, `parse_ini_file`, `show_source` and the `opcache_get_*` functions. `proc_open` is needed by Artisan/Symfony Process and by Composer.

### 2.3 Cloud hosting

KB article 46, "Do you provide cPanel on Cloud Hosting?", answers: "No, we do not, but you may contact our support team for more information." [CONFIRMED] Cloud hosting is not sold in the public store.

## 3. Laravel-relevant capabilities (Web Hosting plans)

| Capability | Status | Evidence / notes |
|---|---|---|
| Control panel: **cPanel** | **[CONFIRMED]** | The knowledge base has a "CPanel" category with cPanel how-tos for hosting customers (add domain, Git, Python app). The homepage shared-hosting image is labelled cPanel. |
| **CloudLinux** resource limits (LVE) | **[CONFIRMED]** | KB 21, "508 Resource Limit Is Reached": "Hostbeak uses CloudLinux…" and resource usage can be seen in the "Resource Usage" icon. No limit numbers are published. |
| **SSH access** | **[CONFIRMED, at least on Mega/Peak]** | KB 2 (Python app) tells users to "log in to cPanel via SSH". That feature is "only available for Mega and Peak Hosting Plans". Whether Prime/Grand have SSH is **[UNKNOWN]**. |
| **Git Version Control (cPanel)** | **[CONFIRMED]** | KB 58 covers cloning from GitHub, "Deploy HEAD Commit" and SSH keys for private repositories. `.cpanel.yml` is not mentioned, but it is the standard cPanel deploy mechanism **[INFERRED]**. |
| **Setup Python App** | **[CONFIRMED, Mega/Peak only]** | KB 2. This indicates the CloudLinux app selector stack is installed. |
| **Setup Node.js App / npm on server** | **[UNKNOWN; possible on Mega/Peak]** | KB 57 (React/Next.js on cPanel) tells users to **build locally and upload the `build` folder to `public_html`** through File Manager. It does not use server-side Node. The KB tag cloud contains "nodejs", but no article documents Node on the server. **Assume Node is not available.** |
| **PHP version / PHP selector** | **[INFERRED]** | No published PHP version. CloudLinux + cPanel normally provides "Select PHP Version" (alt-php) or MultiPHP Manager with PHP 8.2–8.4. Laravel 11 needs PHP ≥ 8.2, and Laravel 12 needs PHP ≥ 8.2. **Verify in cPanel.** |
| **PHP extensions** | **[INFERRED]** | Laravel needs: ctype, curl, dom, fileinfo, filter, hash, mbstring, openssl, pcre, pdo, pdo_mysql, session, tokenizer, xml. Recommended: bcmath, intl, gd or imagick, zip, exif, sodium. These can usually be enabled in the PHP Selector "Extensions" tab. |
| **Disabled functions on Web Hosting** | **[UNKNOWN]** | The disabled-functions list in KB 18 is for the WordPress platform. That article says customers who need those functions can use "the Linux platform" (that is, cPanel Web Hosting), which suggests they are enabled there. Verify `proc_open` is enabled, because `php artisan` commands that spawn processes and Composer need it. |
| **Composer** | **[INFERRED]** | Not mentioned. Many cPanel servers ship `/opt/cpanel/composer/bin/composer`. Otherwise `composer.phar` can be uploaded and run over SSH. Plan to **ship `vendor/` from the build machine** so the server does not need Composer. |
| **MySQL / MariaDB** | **[CONFIRMED: MySQL, unlimited DBs]** | Plan pages say "Unlimited MySQL Databases". KB 22/23 cover creating databases and users. Version **[UNKNOWN]**. Typical cPanel servers run MariaDB 10.6+ or MySQL 8.0, and both work with Laravel 11/12. phpMyAdmin is **[INFERRED]**. |
| **Addon domains** | **[CONFIRMED]** | KB 41 covers addon domains and aliases. The website count differs by plan (1/4/8/16). The primary domain document root is always `public_html`. |
| **Changing the document root** | **[PARTLY UNKNOWN]** | The **primary domain is fixed to `public_html`** [CONFIRMED, KB 41]. In standard cPanel the addon domain and subdomain document root is chosen when they are created **[INFERRED]**. |
| **Cron jobs** | **[INFERRED]** | Not mentioned. The standard cPanel "Cron Jobs" tool is almost always present, and the usual minimum interval is 1 minute (some hosts limit it to 5 or 15 minutes). |
| **SSL** | **[CONFIRMED: free SSL on Web Hosting]** | "Free SSL" is listed on the Web Hosting plans. The paid SSL store (RapidSSL from ₦19,900/yr, GeoTrust and others) does not mention Let's Encrypt or AutoSSL. The free SSL is very likely **cPanel AutoSSL (Sectigo or Let's Encrypt)** **[INFERRED]**. KB 57 says to install SSL and force HTTPS. |
| **Queue workers / Supervisor / long-running daemons** | **[INFERRED: not available]** | Not mentioned. Shared CloudLinux hosting does not provide Supervisor, and long-running processes are usually killed by LVE limits. Use cron-driven queue processing (Section 5). |
| **Storage limits** | **[CONFIRMED]** | 2 / 16 / 32 GB / "Unlimited" (Peak). The terms say accounts may not be used for backup or archiving, and archives that affect performance may be deleted. |
| **Inode limits** | **[UNKNOWN]** | Not published. A Laravel deployment with `vendor/` has about 8–15k files. CloudLinux hosts often cap inodes at 100k–250k. |
| **CPU / RAM / entry processes** | **[UNKNOWN]** | CloudLinux LVE limits apply (KB 21), but no numbers are published. Check the "Resource Usage" page in cPanel. |
| **Backups** | **[CONFIRMED: customer responsibility]** | The terms say the customer must "maintain independent archival and backup copies of Your server content". Free daily backups are advertised only for the **WordPress** plans. Whether cPanel's own Backup/JetBackup tools are available on Web Hosting is **[UNKNOWN]**. |
| **Email** | **[CONFIRMED]** | Unlimited email accounts on Web Hosting, so SMTP for Laravel mail can use a cPanel mailbox. KB 54 mentions a per-domain "max defers and failures per hour" limit, so sending volume is rate-limited. |
| **Refunds** | **[CONFIRMED]** | First-time hosting accounts get a 30-day money-back guarantee, and shared hosting has a 14-day cancellation window (terms). |

### Recommended plan

The **Mega** plan (₦5,000/month) or **Peak** is recommended. These are the only plans where Hostbeak's own documentation confirms SSH and the CloudLinux app selector. SSH is needed for running `php artisan migrate`, `storage:link`, cache commands and symlink-based deploys. Mega also gives 32 GB of storage. **Prime (2 GB) is too small** for a Laravel site with a CMS and uploaded media.

## 4. Questions to send Hostbeak support before deployment

1. Which PHP versions are available on Web Hosting (we need 8.2, 8.3 or 8.4), and is the CloudLinux PHP Selector enabled?
2. Is SSH or Terminal enabled on the plan we choose (Prime/Grand/Mega/Peak)?
3. Are `proc_open`, `exec`, `symlink` and `putenv` enabled on cPanel Web Hosting?
4. What are the inode, CPU, RAM, entry-process and process limits for each plan?
5. What is the minimum cron interval (we want every minute)?
6. Is "Setup Node.js App" available? (This is optional; we will not depend on it.)
7. Can the document root of the primary domain be changed, or should we use an addon domain?
8. What MySQL or MariaDB version is used?
9. Do Web Hosting plans include automatic backups (JetBackup or cPanel Backup)? How long are they kept, and can we restore them ourselves?
10. Is the free SSL AutoSSL (Let's Encrypt or Sectigo), and does it renew automatically?

## 5. Recommended deployment strategy

### 5.1 Principles

- **Build everything locally or in CI**: `composer install --no-dev --optimize-autoloader --classmap-authoritative` and `npm ci && npm run build`. This produces `vendor/` and `public/build/` (the Vite manifest and hashed assets). **The server does not need Node.js.**
- Upload one release archive (zip or tar.gz) through SFTP, SSH `scp`, or cPanel File Manager with Extract.
- Do not put the Laravel root (`app/`, `.env`, `storage/`, `vendor/`) inside a web-accessible directory.
- Never commit `.env`. Create it once on the server with `chmod 640` (or `600`).

### 5.2 Target directory layout (option A, preferred)

```
/home/<cpaneluser>/
├── ravhold/                      # Laravel application root (NOT web-accessible)
│   ├── releases/2026xxxxxx/      # optional: timestamped releases
│   ├── current -> releases/...   # optional symlink for atomic switch
│   ├── shared/.env
│   └── shared/storage/
└── public_html/  (or addon-domain docroot)
```

**Option A1: change the document root (preferred where possible).**
- If the site is an **addon domain** (or the primary domain can be changed by support), set its document root to `/home/<user>/ravhold/current/public` (or `ravhold/public`) when creating the domain in cPanel > Domains.
- If cPanel only allows paths inside `public_html`, ask support to change it. On some servers it can be set in cPanel > Domains > Manage.

**Option A2: the primary domain is fixed to `public_html` (Hostbeak confirms this). Replace `public_html` with a symlink.**
```bash
# via SSH, after backing up anything in public_html
mv ~/public_html ~/public_html.bak
ln -s ~/ravhold/current/public ~/public_html
```
- This needs SSH and Apache `FollowSymLinks`/`SymLinksIfOwnerMatch`. CloudLinux/cPanel normally allows symlinks owned by the same user **[INFERRED]**. Test that the site loads afterwards.
- cPanel sometimes recreates `public_html` or warns about it. If the symlink is not allowed, use option B.

### 5.3 Fallback (option B): copy `public/` into `public_html` and adjust `index.php`

Use this when symlinks and document-root changes are both unavailable.

1. Upload the Laravel root to `/home/<user>/ravhold/` (outside `public_html`).
2. Copy the **contents** of `ravhold/public/` (`index.php`, `.htaccess`, `build/`, `favicon.ico`, `robots.txt`, images) into `/home/<user>/public_html/`.
3. Edit `public_html/index.php` so it points to the application root:
   ```php
   // Laravel 11/12 public/index.php
   if (file_exists($maintenance = __DIR__.'/../ravhold/storage/framework/maintenance.php')) {
       require $maintenance;
   }
   require __DIR__.'/../ravhold/vendor/autoload.php';
   /** @var Illuminate\Foundation\Application $app */
   $app = require_once __DIR__.'/../ravhold/bootstrap/app.php';
   $app->handleRequest(Illuminate\Http\Request::capture());
   ```
4. Tell Laravel where the public path is, so that `public_path()`, Vite's manifest lookup and `storage:link` work. In `bootstrap/app.php` (Laravel 11/12), after `Application::configure(...)...->create()`:
   ```php
   $app = Application::configure(basePath: dirname(__DIR__))
       // ...
       ->create();
   $app->usePublicPath(env('APP_PUBLIC_PATH', dirname(__DIR__).'/public'));
   return $app;
   ```
   Then set `APP_PUBLIC_PATH=/home/<user>/public_html` in `.env`. (Do not use `config:cache` with a raw `env()` call outside config files. Read the value with `$_ENV`/`getenv()`, or keep the absolute path in `bootstrap/app.php` itself.)
5. Public storage: create the symlink `public_html/storage -> /home/<user>/ravhold/storage/app/public` (`php artisan storage:link` works once the public path is set). If symlinks are blocked, configure a `public_uploads` disk whose root is `public_html/uploads`.
6. Each deploy must copy the new `public/build/` into `public_html/build/` and remove stale hashed assets.

**Option C (last resort, not recommended):** put the whole project in `public_html` with a root `.htaccess` that rewrites to `public/`. If misconfigured, this can expose `.env`, `storage/` and `vendor/`. If it is used, add `.htaccess` deny rules for `.env`, `composer.*`, `artisan`, `/storage`, `/vendor`, `/bootstrap`, `/config`, `/database`, `/routes` and `/resources`.

### 5.4 Release procedure (with SSH; Mega/Peak)

```bash
# local / CI
composer install --no-dev --prefer-dist --optimize-autoloader
npm ci && npm run build
tar --exclude=node_modules --exclude=.git --exclude=tests --exclude=.env \
    -czf release.tgz .

# server
cd ~/ravhold/releases && mkdir R && tar -xzf ~/release.tgz -C R
ln -sfn ~/ravhold/shared/.env R/.env
rm -rf R/storage && ln -sfn ~/ravhold/shared/storage R/storage
cd R
php artisan migrate --force
php artisan optimize        # config, route, view, event cache
ln -sfn ~/ravhold/releases/R ~/ravhold/current
php artisan queue:restart
```

- Use the CLI PHP binary that matches the web PHP version. On CloudLinux this is often `/opt/alt/php83/usr/bin/php` or `/usr/local/bin/php` (verify with `php -v`).
- Permissions: directories `755`, files `644`, `storage/` and `bootstrap/cache/` writable by the account user (CloudLinux runs PHP as the account user, so `777` is not needed and should not be used).
- **Git alternative**: use cPanel Git Version Control (KB 58) to pull the repository. A `.cpanel.yml` file can copy files into place **[INFERRED]**. Because `vendor/` and `public/build/` are not in Git, either commit them to a dedicated `deploy` branch or run Composer on the server. The recommended approach is a CI-built `deploy` branch that contains `vendor/` and `public/build/`.

### 5.5 Without SSH (Prime/Grand, if SSH is not available)

- Upload a zip and use File Manager > Extract.
- Run migrations from a **one-off cron job** (`php ~/ravhold/current/artisan migrate --force`), then delete the cron. Alternatively, import a SQL dump with phpMyAdmin.
- Avoid web-exposed "deploy" routes. If you must have one, protect it with a long random token, an IP allowlist and a throttle, and remove it afterwards.

### 5.6 Configuration (`.env`, production)

```
APP_ENV=production
APP_DEBUG=false
APP_URL=https://<domain>
LOG_CHANNEL=daily
LOG_LEVEL=warning
SESSION_DRIVER=database          # or file
SESSION_SECURE_COOKIE=true
CACHE_STORE=database             # or file; no Redis on shared hosting
QUEUE_CONNECTION=database
MAIL_MAILER=smtp                 # cPanel mailbox, port 465/587
DB_CONNECTION=mysql
DB_HOST=localhost
```

### 5.7 Queue strategy without Supervisor

Use the **database queue**, processed from cron. Run one cPanel cron job every minute:

```
* * * * * cd /home/<user>/ravhold/current && /usr/local/bin/php artisan schedule:run >> /dev/null 2>&1
```

In `routes/console.php` (Laravel 11/12):

```php
use Illuminate\Support\Facades\Schedule;

Schedule::command('queue:work --stop-when-empty --tries=3 --max-time=50 --memory=128')
    ->everyMinute()
    ->withoutOverlapping(5)
    ->runInBackground();      // drop runInBackground() if proc_open/exec are disabled

Schedule::command('queue:prune-failed --hours=168')->daily();
Schedule::command('model:prune')->daily();
Schedule::command('auth:clear-resets')->everyFifteenMinutes();
```

- `--stop-when-empty` together with `--max-time=50` keeps each worker short-lived, so it is not killed by CloudLinux LVE and does not overlap with the next minute's run.
- `withoutOverlapping()` needs a cache lock store (`database` or `file`).
- If the minimum cron interval is longer than 1 minute (for example 5 minutes), raise `--max-time` to fit within that interval and expect higher latency for emails and notifications.
- Run the `php artisan queue:table` / `make:queue-table` migrations for `jobs`, `job_batches` and `failed_jobs` (Laravel 11/12 include them by default).
- **Fallback:** for critical, low-volume mail such as contact form notifications, consider `QUEUE_CONNECTION=sync` or sending after the response with `dispatch(...)->afterResponse()`, so that submissions still go out if cron stops.

### 5.8 SSL and HTTPS

- Enable the free SSL (AutoSSL, inferred) for the domain and `www`. Force HTTPS in cPanel > Domains, or add a rewrite in `.htaccess`.
- Add HSTS in the app's middleware only after confirming that certificates renew automatically.
- Set `APP_URL` to `https://` and configure trusted proxies only if Cloudflare is used (Hostbeak's KB has a Cloudflare category).

### 5.9 Backups (customer responsibility per the terms)

- Daily cron: `mysqldump` (or `php artisan backup:run` from `spatie/laravel-backup`) of the database and `storage/app`, stored outside the web root, with rotation of about 7–14 copies.
- Copy backups off the server regularly (download, S3-compatible storage, or Google Drive via the backup package's disk). The terms forbid using hosting space for archiving and allow Hostbeak to delete archives that affect performance, so keep few copies on the server.

## 6. Limitations and risks

1. **No published technical specification** (PHP version, extensions, limits, MySQL version, inodes). Everything marked [INFERRED] must be checked in cPanel or with support.
2. **No Node.js on the server can be assumed.** Vite assets must be built before upload.
3. **No Supervisor or persistent workers.** Queue latency is up to the cron interval, and long jobs (large PDF or image processing) must be split into chunks that each finish within about 50 seconds.
4. **CloudLinux LVE limits** (CPU, RAM, entry processes) can return 508 errors under traffic spikes or heavy image processing. Use response and page caching, precompute image variants at upload time, and keep `optimize` caches warm.
5. **No Redis or Memcached** assumed. Use the file or database cache and session drivers.
6. **Primary domain document root fixed to `public_html`.** Use the symlink (A2) or the `index.php` path rewrite (B).
7. **SSH is confirmed only on Mega and Peak.** Smaller plans may need zip and cron-based workflows.
8. **Prime plan storage (2 GB)** is too small for a CMS with media, logs and backups.
9. **Email sending is rate-limited** (KB 54, "max defers and failures per hour"). For reliable transactional email, a third-party SMTP provider with SPF, DKIM and DMARC set up is recommended.
10. **Backups are the customer's responsibility** (terms). Automated backups are advertised only for the WordPress plans.
11. The **Managed WordPress platform is unsuitable** (one WordPress site only, and `proc_open`/`exec` are disabled).
12. Cloud hosting does not include cPanel (KB 46), and VPS is not sold publicly. If requirements outgrow shared hosting, ask Hostbeak about a VPS or cloud server and then deploy with Nginx, PHP-FPM and Supervisor.

## 7. Sources (accessed 2026-12-18)

- Hostbeak homepage: https://hostbeak.com/
- Web Hosting plans: https://hostbeak.com/store/web-hosting
- WordPress Hosting plans: https://hostbeak.com/store/wordpress-hosting
- SSL certificates: https://hostbeak.com/store/ssl-certificates
- Store / product groups: https://hostbeak.com/cart.php
- Terms of Service: https://hostbeak.com/tos.php
- Knowledge base index: https://hostbeak.com/knowledgebase
- KB category cPanel: https://hostbeak.com/knowledgebase/9/CPanel
- KB category Hosting: https://hostbeak.com/knowledgebase/4/Hosting
- KB 2, Setup Python App on cPanel (Mega/Peak only, SSH): https://hostbeak.com/knowledgebase/2/How-to-Install-and-Setup-Python-App-on-CPanel.html
- KB 18, Disabled PHP functions on WordPress platform: https://hostbeak.com/knowledgebase/18/Which-PHP-functions-are-disabled-on-your-WordPress-platform.html
- KB 21, 508 Resource Limit (CloudLinux): https://hostbeak.com/knowledgebase/21/508-Resource-Limit-Is-Reached.html
- KB 41, Add another domain in cPanel: https://hostbeak.com/knowledgebase/41/How-to-Add-Another-Domain-in-cPanel.html
- KB 46, cPanel on Cloud Hosting: https://hostbeak.com/knowledgebase/46/Do-you-provide-cPanel-on-Cloud-Hosting.html
- KB 57, Deploy React/Next.js on cPanel (build locally, upload): https://hostbeak.com/knowledgebase/57/How-To-Deploy-and-Host-any-React-JS-Next-JS-React-Native-Apps-on-cPanel.html
- KB 58, Git Version Control in cPanel: https://hostbeak.com/knowledgebase/58/How-to-use-Git-version-control-in-Control-Panel.html
- KB category SQL: https://hostbeak.com/knowledgebase/15/SQL
- KB category Error Codes: https://hostbeak.com/knowledgebase/14/Error-Codes
- Third-party profile (identity only): https://nz.trustpilot.com/review/hostbeak.com
