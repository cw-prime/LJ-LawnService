#!/usr/bin/env bash
# Replace placeholder text files with real binary exports provided by the user.
# Usage: ./replace_placeholders.sh /absolute/path/to/exports_dir

set -euo pipefail

if [ "$#" -ne 1 ]; then
  echo "Usage: $0 /path/to/exports_dir" >&2
  exit 2
fi

EXPORTS_DIR="$1"

if [ ! -d "$EXPORTS_DIR" ]; then
  echo "Exports directory does not exist: $EXPORTS_DIR" >&2
  exit 2
fi

repo_root=$(cd "$(dirname "$0")/.." && pwd)
echo "Repo root: $repo_root"

declare -a expected=(
  "homepage-variant-1-SELECTED.png"
  "homepage-variant-2.png"
  "about-variant-1-SELECTED.png"
  "about-variant-2.png"
  "services-variant-1-SELECTED.png"
  "services-variant-2.png"
  "contact-variant-1-SELECTED.png"
  "contact-variant-2.png"
  "client-dashboard-variant-1-SELECTED.png"
  "client-dashboard-variant-2.png"
  "booking-form-variant-1-SELECTED.png"
  "booking-form-variant-2.png"
  "admin-panel-variant-1-SELECTED.png"
  "admin-panel-variant-2.png"
  "LJ-LawnService-Mockups.fig"
)

declare -A dest_map
dest_map["homepage-variant-1-SELECTED.png"]="$repo_root/design/mockups/01-homepage/homepage-variant-1-SELECTED.png"
dest_map["homepage-variant-2.png"]="$repo_root/design/mockups/01-homepage/homepage-variant-2.png"
dest_map["about-variant-1-SELECTED.png"]="$repo_root/design/mockups/02-about/about-variant-1-SELECTED.png"
dest_map["about-variant-2.png"]="$repo_root/design/mockups/02-about/about-variant-2.png"
dest_map["services-variant-1-SELECTED.png"]="$repo_root/design/mockups/03-services/services-variant-1-SELECTED.png"
dest_map["services-variant-2.png"]="$repo_root/design/mockups/03-services/services-variant-2.png"
dest_map["contact-variant-1-SELECTED.png"]="$repo_root/design/mockups/04-contact/contact-variant-1-SELECTED.png"
dest_map["contact-variant-2.png"]="$repo_root/design/mockups/04-contact/contact-variant-2.png"
dest_map["client-dashboard-variant-1-SELECTED.png"]="$repo_root/design/mockups/05-client-dashboard/client-dashboard-variant-1-SELECTED.png"
dest_map["client-dashboard-variant-2.png"]="$repo_root/design/mockups/05-client-dashboard/client-dashboard-variant-2.png"
dest_map["booking-form-variant-1-SELECTED.png"]="$repo_root/design/mockups/06-booking-form/booking-form-variant-1-SELECTED.png"
dest_map["booking-form-variant-2.png"]="$repo_root/design/mockups/06-booking-form/booking-form-variant-2.png"
dest_map["admin-panel-variant-1-SELECTED.png"]="$repo_root/design/mockups/07-admin-panel/admin-panel-variant-1-SELECTED.png"
dest_map["admin-panel-variant-2.png"]="$repo_root/design/mockups/07-admin-panel/admin-panel-variant-2.png"
dest_map["LJ-LawnService-Mockups.fig"]="$repo_root/design/figma-exports/LJ-LawnService-Mockups.fig"

echo "Scanning exports directory: $EXPORTS_DIR"
found_any=0
for name in "${expected[@]}"; do
  # Look for file in exports dir with exact name
  src="$EXPORTS_DIR/$name"
  if [ -f "$src" ]; then
    dest="${dest_map[$name]}"
    dest_dir=$(dirname "$dest")
    mkdir -p "$dest_dir"
    echo "Copying $src -> $dest"
    cp "$src" "$dest"
    found_any=1
    # Remove corresponding .txt placeholder if present
    placeholder="$dest.txt"
    if [ -f "$placeholder" ]; then
      echo "Removing placeholder $placeholder"
      rm -f "$placeholder"
    fi
  else
    # Also accept files that are named with page prefix, e.g. 01-homepage-... or similar
    # skip for now
    :
  fi
done

if [ "$found_any" -eq 0 ]; then
  echo "No expected files found in $EXPORTS_DIR. Make sure you exported the files with exact filenames listed in the scripts README." >&2
  exit 3
fi

echo "Done copying files. Run verify_design_exports.py to validate."
