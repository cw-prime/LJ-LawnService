This folder contains mockup exports (PNG) from Google Stitch for review and handoff.

IMPORTANT: This commit contains text placeholders for PNG files (filenames ending with `.png.txt`) and a placeholder `.fig` text file. These are intentional stand-ins because binary exports cannot be generated from this environment.

When replacing placeholders with real exports, follow these steps:
1. Replace `*.png.txt` files with the actual `*.png` files exported at 2x resolution from Google Stitch. Keep filenames exact.
2. Replace `figma-exports/LJ-LawnService-Mockups.fig.txt` with the real `.fig` file exported from Figma after using "Paste to Figma".
3. Commit the binary files and remove the corresponding `.txt` placeholders.

Mapping: Each page folder contains two variants; the chosen variant is suffixed with `-SELECTED` in the intended final filename.
