#!/usr/bin/env bash
# Builds a production release archive for upload to shared hosting.
#   Usage: deployment/build-release.sh            (run from the repository root)
#   Output: release/ravhold-<git-sha>.zip
# Requires: git, composer, node/npm, zip. Builds from the committed tree only,
# so uncommitted files (including .env) can never be shipped.
set -euo pipefail

ROOT="$(cd "$(dirname "$0")/.." && pwd)"
SHA="$(git -C "$ROOT" rev-parse --short HEAD)"
WORK="$(mktemp -d)"
OUT="$ROOT/release"
trap 'rm -rf "$WORK"' EXIT

echo "Exporting commit $SHA"
git -C "$ROOT" archive --format=tar HEAD | tar -x -C "$WORK"

cd "$WORK"
echo "Installing PHP dependencies (production only)"
composer install --no-dev --prefer-dist --optimize-autoloader --no-interaction --no-progress

echo "Building front-end assets"
npm ci --no-audit --no-fund
npm run build
rm -rf node_modules

# Development-only material that must not reach the server.
rm -rf tests docker docker-compose.yml tools documents .github phpunit.xml .editorconfig \
       vite.config.js package.json package-lock.json .npmrc .env.example
# research/image-sources.json is read at runtime by the image register; keep only that file.
find research -type f ! -name 'image-sources.json' -delete

echo "$SHA" > RELEASE
mkdir -p "$OUT"
zip -qr "$OUT/ravhold-$SHA.zip" . -x '*.DS_Store'
echo "Release written to release/ravhold-$SHA.zip"
