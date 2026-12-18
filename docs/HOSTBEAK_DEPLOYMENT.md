# Deploying to Hostbeak

Production deployment guide for the RAVHOLD website on Hostbeak cPanel web hosting
(CloudLinux, Apache, MySQL/MariaDB).

> **Status: not yet deployed.** These steps were prepared from Hostbeak's public documentation
> and standard cPanel behaviour. Items marked **verify** were not confirmed by Hostbeak; check
> them in the control panel or with Hostbeak support before go-live.

## 1. Requirements

| Requirement | Value | Hostbeak |
|---|---|---|
| Plan | Web Hosting **Mega** or **Peak** (SSH access documented for these plans) | Confirmed in Hostbeak knowledge base |
| PHP | 8.3 or 8.4, CLI and web the same version | **Verify** in *Select PHP Version* |
| PHP extensions | ctype, curl, dom, fileinfo, filter, gd (with WebP), intl, mbstring, openssl, pdo_mysql, session, tokenizer, xml, zip, bcmath, exif, sodium | **Verify** / enable in the extensions tab |
| PHP functions | `proc_open`, `symlink`, `putenv` enabled | **Verify** |
| Database | MySQL 8.0+ or MariaDB 10.6+, utf8mb4 | MySQL confirmed, version **verify** |
| Cron | every minute | **Verify** minimum interval |
| TLS | free SSL (AutoSSL) on the domain | Confirmed "Free SSL"; AutoSSL renewal **verify** |
| Node.js / Composer on the server | **not needed**: releases are built locally | — |

Questions to send to Hostbeak support are listed in the internal hosting research (not published).

## 2. One-time server setup

1. **Domain and TLS.** Add the domain (addon domain if possible, so its document root can be chosen),
   run AutoSSL and confirm `https://` works.
2. **Database.** cPanel → *MySQL Databases*: create a database and a user with a long random password,
   grant ALL PRIVILEGES on that database only.
3. **Mailbox.** Create a sending mailbox on the domain for notifications (SMTP, port 465).
4. **Directory layout** (via SSH):
   ```
   ~/ravhold/releases/          timestamped releases
   ~/ravhold/shared/.env        production configuration (chmod 600)
   ~/ravhold/shared/storage/    uploads, CVs, logs, cache (persist across releases)
   ~/ravhold/current            symlink to the live release
   ~/backups/                   nightly backups (copied off-server regularly)
   ```
5. **Environment.** Copy `deployment/.env.production.example` to `~/ravhold/shared/.env`, fill in
   every `<…>` value. After the first release is unpacked: `php artisan key:generate --force`
   (run inside `~/ravhold/current`). Keep a copy of `APP_KEY` in the company password manager —
   without it encrypted data (sessions, two-factor secrets) cannot be read after a restore.
6. **Document root** — choose one:
   - **Option A (preferred):** set the domain's document root to `/home/<user>/ravhold/current/public`.
     If the primary domain is fixed to `public_html`, replace it with a symlink:
     `mv ~/public_html ~/public_html.bak && ln -s ~/ravhold/current/public ~/public_html`.
   - **Option B (no symlinks/docroot change):** copy the contents of the release's `public/` into
     `public_html/`, then replace `public_html/index.php` with `deployment/public_html-index.php`.
     Re-copy `public/build/` on every release. Run `php artisan storage:link` after the first deploy.
   - Never place the whole application inside `public_html`.
7. **Cron.** Add the two entries from `deployment/crontab.txt` (scheduler every minute, backup nightly),
   using the PHP CLI path shown by cPanel.

## 3. Building a release (local machine)

```bash
git checkout main && git pull
deployment/build-release.sh          # → release/ravhold-<sha>.zip
```

The script exports the committed tree (no `.env`, no uncommitted files), installs production Composer
dependencies, builds the Vite assets and removes development material (tests, tooling, Docker files,
design sources). Upload the zip to the server home directory with SFTP.

## 4. Deploying

```bash
ssh <user>@<server>
# Use the deploy script from the release being installed (works for the first deployment too):
unzip -p ~/ravhold-<sha>.zip deployment/deploy-on-server.sh > ~/deploy.sh
bash ~/deploy.sh ~/ravhold-<sha>.zip
```

The script unpacks the release, links shared `.env` and `storage`, briefly enables maintenance mode,
runs migrations, caches configuration/routes/views, switches `current` atomically, and keeps the last
three releases.

**First deployment only:**
```bash
cd ~/ravhold/current
php artisan db:seed --force          # roles and permissions, pages, activities, articles, settings
php artisan ravhold:create-admin     # interactive: name, e-mail, password (prompted, never stored in .env)
```
Leave the `ADMIN_*` variables in `.env` empty (they are only read when configuration is not cached).
Sign in at `https://<domain>/<ADMIN_PATH>` (the private admin path from `.env`; `/admin` does not exist in production) and enable two-factor authentication under *Account security* straight away.

## 5. Post-deployment checks

- [ ] `https://<domain>/` loads; `http://` redirects to `https://`.
- [ ] Response headers include `Content-Security-Policy`, `Strict-Transport-Security`, `X-Frame-Options: DENY`
      (`curl -sI https://<domain>/`).
- [ ] `https://<domain>/.env` and `https://<domain>/../.env` return 403/404.
- [ ] `/robots.txt` shows the sitemap line and does not mention the admin path; `/sitemap.xml` is valid.
- [ ] `https://<domain>/admin` returns 404; the admin opens only at the private `ADMIN_PATH`.
- [ ] Contact form: submit a test enquiry, confirm the notification e-mail arrives (sent by the cron queue within a minute) and the enquiry appears in the admin.
- [ ] Careers form: submit a test application with a PDF; confirm the CV downloads in the admin and
      `https://<domain>/storage/...` does **not** expose it. Delete the test records afterwards.
- [ ] Admin sign-in, two-factor, password reset e-mail.
- [ ] `php artisan schedule:list` shows the retention, reset-token and queue tasks.
- [ ] First backup run: `deployment/backup.sh` and check `~/backups/backup.log`.
- [ ] `APP_DEBUG=false`: an unknown URL shows the branded 404 page with no stack trace.

## 6. Rollback

```bash
~/ravhold/current/deployment/deploy-on-server.sh --rollback
```
Re-points `current` to the previous release and rebuilds caches. Database migrations are not reverted;
if a release changed the schema, restore the pre-deployment database backup (see
[BACKUP_AND_RECOVERY.md](BACKUP_AND_RECOVERY.md)). Take a manual backup (`deployment/backup.sh`)
immediately before every deployment that includes migrations.

## 7. Without SSH

If the plan has no SSH: unzip the release with File Manager into `~/ravhold/releases/<name>`, create the
`current` symlink with a one-off cron job (`ln -sfn …`), and run `php …/artisan migrate --force` and
`php …/artisan optimize` the same way, deleting each one-off cron job afterwards. Do not add web-accessible
deployment endpoints.

## 8. Operations

| Task | How |
|---|---|
| Maintenance mode | `php artisan down --secret=<random>` / `php artisan up` |
| Clear caches after editing `.env` | `php artisan optimize:clear && php artisan optimize` |
| Logs | `~/ravhold/shared/storage/logs/laravel-YYYY-MM-DD.log` (30 days kept) |
| Failed notification e-mails | `php artisan queue:failed`, `php artisan queue:retry all` |
| Data retention | Automatic daily (`ravhold:prune-personal-data`); periods (24 / 6 / 24 months) are stored in the `settings` table — there is no admin screen for them yet |
| Dependency updates | Locally: `composer update`, `npm update`, run tests, `composer audit`, `npm audit`, rebuild and deploy |
