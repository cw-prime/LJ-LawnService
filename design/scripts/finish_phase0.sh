#!/usr/bin/env bash
# finalize Phase 0: verify exports, update README.md Phase 0 status to COMPLETE, and create a git commit

set -euo pipefail

repo_root=$(cd "$(dirname "$0")/.." && pwd)
cd "$repo_root"

echo "Running verification..."
python3 design/scripts/verify_design_exports.py

echo "Updating design/README.md Phase 0 status to COMPLETE"
tmpfile=$(mktemp)
awk '
  BEGIN{phase=1}
  /## Phase 0 Status: IN PROGRESS - PLACEHOLDERS COMMITTED/ { print "## Phase 0 Status: COMPLETE - ASSETS COMMITTED"; phase=0; next }
  { print }
' design/README.md > "$tmpfile"
mv "$tmpfile" design/README.md

# add version history entry
cat >> design/README.md <<'EOF'

- v1.4 (October 2025): Phase 0 COMPLETE - real mockups & Figma committed
  - Replaced placeholder PNG mockups with real 2x Stitch exports for all 7 pages.
  - Replaced Figma export with LJ-LawnService-Mockups.fig exported from Figma after Paste-to-Figma.
  - QA validated images and updated mapping in STITCH_PROMPTS_RICH_UI.md.
  - Ready for Phase 1: Project Infrastructure & Version Control Setup.
EOF

echo "Staging changes and committing"
git add design/mockups || true
git add design/figma-exports || true
git add design/README.md || true
git commit -m "feat(design): replace mockup placeholders with real PNGs + Figma .fig (all pages)" || { echo "No changes to commit or git failed"; exit 0; }

echo "Commit created. Phase 0 marked COMPLETE in design/README.md"
