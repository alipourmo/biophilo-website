#!/usr/bin/env bash
set -euo pipefail

ROOT="$(cd "$(dirname "${BASH_SOURCE[0]}")/.." && pwd)"
OUTPUT="${1:-$ROOT/biophilo-deploy.zip}"

cd "$ROOT"
rm -f "$OUTPUT"
zip -q -r "$OUTPUT" \
  app config core public resources routes database storage scripts \
  README.md DEPLOYMENT.md .htaccess .gitignore \
  -x 'config/*.local.php' \
     'storage/*.sqlite' \
     'storage/setup.lock' \
     'storage/setup-race.lock' \
     'storage/logs/*.log' \
     'public/uploads/*'
# Re-add the two required placeholders after excluding user uploads.
zip -q "$OUTPUT" public/uploads/.gitkeep public/uploads/.htaccess

printf 'Created %s\n' "$OUTPUT"
