#!/usr/bin/env bash
# Build a static copy of the site into docs/ (plain HTML + CSS + images).
# The PHP pages only assemble shared pieces, so rendering them once gives the
# same HTML every visitor would get. docs/ can be published as-is on GitHub
# Pages, Netlify, Cloudflare Pages or any static host.
#
# Usage (from the project root):  bash tools/build-static.sh
set -euo pipefail

ROOT="$(cd "$(dirname "$0")/.." && pwd)"
OUT="$ROOT/docs"
PAGES=(index clips contact)

rm -rf "$OUT"
mkdir -p "$OUT/img"

for page in "${PAGES[@]}"; do
  # Each page runs in its own PHP process (the pages all declare the same helpers).
  php -d display_errors=stderr "$ROOT/public/$page.php" > "$OUT/$page.html"
  # Internal links: .php pages become .html; the home link points at the folder.
  sed -i -E \
    -e 's/href="index\.php"/href=".\/"/g' \
    -e 's/href="(clips|contact)\.php(#[^"]*)?"/href="\1.html\2"/g' \
    "$OUT/$page.html"
done

cp "$ROOT/public/style.css" "$OUT/style.css"
cp "$ROOT"/public/img/* "$OUT/img/"
touch "$OUT/.nojekyll"   # tell GitHub Pages to serve the files exactly as they are

# Fail loudly if any .php link or PHP error text slipped through.
if grep -n -E 'href="[^"]*\.php|<\?php|Fatal error|Warning:' "$OUT"/*.html; then
  echo "Static build has leftover PHP links or errors (see above)." >&2
  exit 1
fi

echo "Static site written to $OUT:"
ls -1 "$OUT" "$OUT/img"
