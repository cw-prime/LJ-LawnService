#!/usr/bin/env python3
"""
verify_design_exports.py

Checks that the expected PNG mockups and the Figma .fig file exist and are valid files.

Usage: python3 verify_design_exports.py
Run from repository root.
"""
import os
import sys
import imghdr

repo_root = os.path.abspath(os.path.join(os.path.dirname(__file__), '..'))

expected = {
    'design/mockups/01-homepage/homepage-variant-1-SELECTED.png',
    'design/mockups/01-homepage/homepage-variant-2.png',
    'design/mockups/02-about/about-variant-1-SELECTED.png',
    'design/mockups/02-about/about-variant-2.png',
    'design/mockups/03-services/services-variant-1-SELECTED.png',
    'design/mockups/03-services/services-variant-2.png',
    'design/mockups/04-contact/contact-variant-1-SELECTED.png',
    'design/mockups/04-contact/contact-variant-2.png',
    'design/mockups/05-client-dashboard/client-dashboard-variant-1-SELECTED.png',
    'design/mockups/05-client-dashboard/client-dashboard-variant-2.png',
    'design/mockups/06-booking-form/booking-form-variant-1-SELECTED.png',
    'design/mockups/06-booking-form/booking-form-variant-2.png',
    'design/mockups/07-admin-panel/admin-panel-variant-1-SELECTED.png',
    'design/mockups/07-admin-panel/admin-panel-variant-2.png',
    'design/figma-exports/LJ-LawnService-Mockups.fig',
}

errors = []

print(f"Verifying design exports in repo: {repo_root}")

for rel in sorted(expected):
    path = os.path.join(repo_root, rel)
    if not os.path.exists(path):
        errors.append(f"MISSING: {rel}")
        continue
    # For PNGs, check imghdr
    if rel.endswith('.png'):
        kind = imghdr.what(path)
        if kind != 'png':
            errors.append(f"INVALID IMAGE (not PNG): {rel} (detected: {kind})")
        else:
            # check file size > small threshold (10KB)
            size = os.path.getsize(path)
            if size < 10_000:
                errors.append(f"IMAGE TOO SMALL (<10KB): {rel} (size: {size} bytes)")
    elif rel.endswith('.fig'):
        # basic check: file exists and is not the placeholder .txt
        size = os.path.getsize(path)
        if size < 100:
            errors.append(f"FIG FILE TOO SMALL (<100 bytes): {rel} (size: {size} bytes)")

if errors:
    print("Verification FAILED:\n")
    for e in errors:
        print(' -', e)
    print('\nPlease replace placeholders with real exports and re-run this script.')
    sys.exit(1)

print("All expected export files are present and superficially valid.")
print("Next steps: run design/scripts/finish_phase0.sh to update README and commit.")
