#!/usr/bin/env bash
# Boot the Kulaydagat WordPress site locally with WordPress Playground.
# Everything (plugins, theme, pages, settings) is rebuilt from blueprint.json
# on each start, so the repo is the single source of truth.
set -euo pipefail
cd "$(dirname "$0")/.."
ROOT="$PWD"
mkdir -p static-export
exec pnpm dlx @wp-playground/cli@latest server \
  --port=4451 \
  --site-url="http://localhost:4451" \
  --php=8.3 \
  --blueprint=./blueprint.json \
  --blueprint-may-read-adjacent-files \
  --mount="$ROOT/theme/kulaydagat:/wordpress/wp-content/themes/kulaydagat" \
  --mount="$ROOT/plugins/kulaydagat-site:/wordpress/wp-content/plugins/kulaydagat-site" \
  --mount="$ROOT/content:/kulaydagat-content" \
  --mount="$ROOT/static-export:/static-export"
