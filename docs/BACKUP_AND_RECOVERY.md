# Backup and recovery

Hostbeak's terms make backups the customer's responsibility, so the site ships its own backup routine.

## What is backed up

| Data | Where | Backup |
|---|---|---|
| Database (content, enquiries, applications, users, audit log, settings) | MySQL | `db-<timestamp>.sql.gz` (mysqldump, consistent snapshot) |
| Uploaded media and CVs | `storage/app` | `files-<timestamp>.tar.gz` |
| Configuration and `APP_KEY` | `~/ravhold/shared/.env` | **Not** in the nightly archive — keep a copy in the company password manager |
| Application code | Git repository | Every release can be rebuilt from its commit (`RELEASE` file holds the commit) |

## Schedule and retention

- `deployment/backup.sh` runs nightly at 02:30 from cron (`deployment/crontab.txt`).
- Archives are written to `~/backups` with owner-only permissions, verified (`gzip -t`, `tar -t`),
  and kept for 14 days (`KEEP_DAYS`).
- **Off-site copy:** at least weekly, download the newest pair of archives to company storage outside
  Hostbeak (encrypted drive or company cloud storage). Hostbeak may delete large archives, so do not
  rely on on-server copies alone.
- Backups contain personal data (enquiries, applications, CVs). Store them encrypted, restrict access,
  and delete off-site copies on the same retention schedule as the live data.

## Restore

1. Put the site in maintenance mode: `php artisan down`.
2. Database:
   ```bash
   gunzip -c ~/backups/db-<timestamp>.sql.gz | mysql -u <user> -p <database>
   ```
3. Files:
   ```bash
   tar -xzf ~/backups/files-<timestamp>.tar.gz -C ~/ravhold/shared/storage/app
   ```
4. Make sure `.env` contains the **same `APP_KEY`** as when the backup was taken.
5. `php artisan optimize:clear && php artisan optimize && php artisan up`.
6. Check the homepage, admin sign-in, an enquiry and a CV download.

## Restoring onto a new server

Follow [HOSTBEAK_DEPLOYMENT.md](HOSTBEAK_DEPLOYMENT.md) sections 2–4 with the release built from the commit
in the backup's `RELEASE` file, skip the seeding step, then restore the database and files as above.

## Testing backups

Once per quarter, restore the latest backup into a separate database on a local or staging copy and
confirm the site starts and the latest content is present. Record the date of the test.
