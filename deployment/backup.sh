#!/usr/bin/env bash
# Nightly backup of the database and private uploads (CVs, media) on the server.
#   Cron: 30 2 * * * /home/<user>/ravhold/current/deployment/backup.sh >> /home/<user>/backups/backup.log 2>&1
# Reads database credentials from the application's .env. Keeps 14 daily copies.
# Copy backups off the server regularly (see docs/BACKUP_AND_RECOVERY.md).
set -euo pipefail
umask 077

APP_DIR="${APP_DIR:-$(cd "$(dirname "$0")/.." && pwd)}"
DEST="${BACKUP_DIR:-$HOME/backups}"
KEEP_DAYS="${KEEP_DAYS:-14}"
STAMP="$(date +%Y%m%d-%H%M%S)"

env_value() { grep -E "^$1=" "$APP_DIR/.env" | tail -1 | cut -d= -f2- | sed -e 's/^"//' -e 's/"$//'; }

DB_HOST="$(env_value DB_HOST)"; DB_PORT="$(env_value DB_PORT)"
DB_NAME="$(env_value DB_DATABASE)"; DB_USER="$(env_value DB_USERNAME)"; DB_PASS="$(env_value DB_PASSWORD)"

mkdir -p "$DEST"
CNF="$(mktemp)"; trap 'rm -f "$CNF"' EXIT
printf '[client]\nuser=%s\npassword=%s\nhost=%s\nport=%s\n' "$DB_USER" "$DB_PASS" "${DB_HOST:-localhost}" "${DB_PORT:-3306}" > "$CNF"

mysqldump --defaults-extra-file="$CNF" --single-transaction --quick --routines --no-tablespaces "$DB_NAME" \
  | gzip -9 > "$DEST/db-$STAMP.sql.gz"
tar -czf "$DEST/files-$STAMP.tar.gz" -C "$APP_DIR/storage/app" .

# Integrity check, then rotation.
gzip -t "$DEST/db-$STAMP.sql.gz"
tar -tzf "$DEST/files-$STAMP.tar.gz" > /dev/null
find "$DEST" -maxdepth 1 -type f \( -name 'db-*.sql.gz' -o -name 'files-*.tar.gz' \) -mtime +"$KEEP_DAYS" -delete

echo "$(date -Iseconds) backup ok: db-$STAMP.sql.gz files-$STAMP.tar.gz"
