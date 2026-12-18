#!/usr/bin/env bash
# Activates an uploaded release on the server (SSH access required).
#   Usage: deployment/deploy-on-server.sh ~/ravhold-<sha>.zip
# Layout:  ~/ravhold/releases/<sha>/  ~/ravhold/shared/{.env,storage}  ~/ravhold/current -> releases/<sha>
# Rollback: deployment/deploy-on-server.sh --rollback   (re-points current to the previous release)
set -euo pipefail

BASE="${RAVHOLD_BASE:-$HOME/ravhold}"
PHP="${PHP_BIN:-php}"
KEEP="${KEEP_RELEASES:-3}"

activate() {
    ln -sfn "$1" "$BASE/current.tmp" && mv -Tf "$BASE/current.tmp" "$BASE/current"
    echo "current -> $1"
}

if [[ "${1:-}" == "--rollback" ]]; then
    mapfile -t releases < <(ls -1dt "$BASE"/releases/*/)
    current="$(readlink -f "$BASE/current")/"
    for i in "${!releases[@]}"; do
        if [[ "${releases[$i]}" == "$current" && -n "${releases[$((i + 1))]:-}" ]]; then
            activate "${releases[$((i + 1))]%/}"
            (cd "$BASE/current" && "$PHP" artisan optimize:clear && "$PHP" artisan optimize)
            echo "Rolled back. Database migrations are NOT reverted automatically; restore a backup if the schema changed."
            exit 0
        fi
    done
    echo "No previous release to roll back to." >&2; exit 1
fi

ARCHIVE="${1:?Usage: deploy-on-server.sh <release.zip> | --rollback}"
NAME="$(basename "$ARCHIVE" .zip)"
DIR="$BASE/releases/$NAME-$(date +%Y%m%d%H%M%S)"

mkdir -p "$BASE/releases" "$BASE/shared/storage"
[[ -f "$BASE/shared/.env" ]] || { echo "Missing $BASE/shared/.env (see deployment/.env.production.example)" >&2; exit 1; }

unzip -q "$ARCHIVE" -d "$DIR"
# First deploy: seed the shared storage skeleton from the release.
[[ -d "$BASE/shared/storage/framework" ]] || cp -a "$DIR/storage/." "$BASE/shared/storage/"
rm -rf "$DIR/storage"
ln -s "$BASE/shared/storage" "$DIR/storage"
ln -s "$BASE/shared/.env" "$DIR/.env"
chmod -R u=rwX,go=rX "$DIR" && chmod 600 "$BASE/shared/.env"

cd "$DIR"
"$PHP" artisan down --retry=30 2>/dev/null || true   # previous release, if any, goes into maintenance
"$PHP" artisan migrate --force
"$PHP" artisan storage:link --force
"$PHP" artisan optimize
activate "$DIR"
"$PHP" artisan up
"$PHP" artisan queue:restart

# Keep the newest $KEEP releases.
ls -1dt "$BASE"/releases/*/ | tail -n +"$((KEEP + 1))" | xargs -r rm -rf
echo "Deployed $NAME"
