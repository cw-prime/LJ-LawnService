Design exports helper scripts

Usage overview:
- Place real exported files (PNG and .fig) into a temporary folder (e.g. ~/stitch-exports/) or run Stitch/Figma export directly into the repo root.
- Run `replace_placeholders.sh /path/to/exports` to copy the files into the correct `design/mockups/...` and `design/figma-exports/` paths. This script preserves exact filenames.
- Run `verify_design_exports.py` to validate that PNG files are real PNG binaries and that the `.fig` file exists.
- If verification passes, run `finish_phase0.sh` which will update `design/README.md` Phase 0 status to COMPLETE and create a git commit.

Notes:
- These scripts are helpers; they do not call external APIs. Exports must be produced by a designer via Google Stitch and Figma and placed locally.
- `finish_phase0.sh` will attempt to run `git` to commit changes. Run from the repository root and ensure you have write permission and configured git user/email.
