#!/usr/bin/env bash
set -euo pipefail

ROOT_DIR="$(cd "$(dirname "${BASH_SOURCE[0]}")/.." && pwd)"
PUBLIC_DIR="$ROOT_DIR/public"
HOST="enotechentertainment.vercel.app"

routes=(
  "home:/"
  "artists:/artists"
  "releases:/releases"
  "news:/news"
  "about:/about"
  "booking:/booking"
  "artist-detail:/artist-detail"
  "404:/404"
)

rm -rf "$PUBLIC_DIR"
mkdir -p "$PUBLIC_DIR"
cp -R "$ROOT_DIR/assets" "$PUBLIC_DIR/assets"

for route in "${routes[@]}"; do
  name="${route%%:*}"
  uri="${route#*:}"

  if [[ "$name" == "home" ]]; then
    output_dir="$PUBLIC_DIR"
  else
    output_dir="$PUBLIC_DIR/$name"
  fi

  mkdir -p "$output_dir"
  REQUEST_URI="$uri" HTTP_HOST="$HOST" php "$ROOT_DIR/index.php" > "$output_dir/index.html"
done
