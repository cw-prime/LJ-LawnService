# LJ Lawn Service — Image Assets (Accurate Inventory)

This directory houses all image assets currently committed to the repository. The goal is to ensure zero image 404s across the site, provide performant fallbacks, and preserve accessibility.

Key usage patterns across the site:
- Use the `<picture>` element with a WebP `<source>` and JPEG `<img>` fallback.
- Keep descriptive `alt` text, and explicit `width` and `height` to avoid CLS.
- CSS heroes reference `../images/placeholder-hero.jpg` which exists and is optimized.

Note: Some category subfolders exist only as placeholders for future organization. The files below reflect exactly what is committed today.

## Current Inventory (committed now)

Top-level images (used by public pages and CSS):

- Placeholder hero:
  - `placeholder-hero.{webp,jpg,svg}`

- Testimonials (avatars):
  - `testimonial-customer-1.{webp,jpg,svg}`
  - `testimonial-customer-2.{webp,jpg,svg}`
  - `testimonial-customer-3.{webp,jpg,svg}`
  - `testimonial-customer-4.{webp,jpg,svg}`

- Team:
  - `lawrence-jackson-headshot.{webp,jpg,svg}`
  - `lawrence-signature.{webp,jpg,svg}`
  - `team-member-1.{webp,jpg,svg}`
  - `team-member-2.{webp,jpg,svg}`

- Before/After (gallery blocks):
  - `before-after-mowing-1.{webp,jpg,svg}`
  - `before-after-aeration-1.{webp,jpg,svg}`
  - `before-after-fertilization-1.{webp,jpg,svg}`
  - `before-after-weed-control-1.{webp,jpg,svg}`

- Service placeholders:
  - `placeholder-service-mowing.{webp,jpg}`
  - `placeholder-service-fertilization.{webp,jpg}`
  - `placeholder-service-aeration.{webp,jpg}`
  - `placeholder-service-weed-control.{webp,jpg}`

Existing subfolders (currently placeholders with .gitkeep):
- `gallery/`
- `icons/`
- `logos/`
- `services/`
- `team/`

No other image categories (e.g., neighborhoods, favicon sets) are committed at this time.

## Status and Intent

- The above images are sufficient to prevent any 404s in:
  - `public/index.php`
  - `public/about.php`
  - `public/services.php`
  - CSS backgrounds in `assets/css/homepage.css` and `assets/css/services.css`
- Hero background uses `assets/images/placeholder-hero.jpg` (CSS background-image). WebP is also available for future progressive enhancement when/if refactoring markup to `<picture>`.

All assets are optimized within target budgets:
- Heroes ≤ 100KB
- Others ≤ 50KB

## Usage Conventions

- Prefer WebP with JPEG fallback:
  ```html
  <picture>
    <source srcset="<?php echo BASE_URL; ?>/assets/images/example.webp" type="image/webp">
    <img src="<?php echo BASE_URL; ?>/assets/images/example.jpg"
         alt="Descriptive alt text"
         width="800" height="400"
         loading="lazy" decoding="async">
  </picture>
  ```
- Include explicit dimensions to prevent CLS.
- Keep alt text descriptive and concise.
- Use `loading="lazy"` and `decoding="async"` for non-critical images.

## Licensing and Sources

These images are placeholders pending final assets. When replacing with production imagery:
- Use licensed sources (Unsplash, Pexels, Pixabay, or paid stock) or original photography with permission.
- Maintain a `CREDITS.md` (if applicable) noting source, author, and license.
- Ensure customer/team photos have written consent where required.

## Updating Inventory

When adding or replacing images:
1. Optimize (target ≤ 50KB; hero ≤ 100KB).
2. Export both `.webp` and `.jpg` variants (SVG optional where vector is appropriate).
3. Keep lowercase, hyphenated filenames.
4. Update references in PHP templates and CSS if filenames change.
5. Update this README to reflect the exact, current inventory.

## Verification

To validate the site has zero image 404s, run:
- `verify_images.php` in the project root (CLI-friendly HTML report listing presence and size thresholds).
- Manually load:
  - `/public/index.php`
  - `/public/about.php`
  - `/public/services.php`
  and confirm:
  - No 404s (Network tab).
  - Hero backgrounds render.
  - Testimonial avatars and before/after images load.
  - CLS avoided (dimensions present).
  - Alt text present for a11y.

This document reflects the real, current state of `assets/images/` as committed.
