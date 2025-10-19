# Lawrence Jackson Lawn Service - Image Assets

This directory contains all image assets used throughout the website, organized by category.

## Directory Structure

```
assets/images/
├── logos/              # Company logos and branding
├── icons/              # UI icons and small graphics
├── heroes/             # Full-width hero images
├── services/           # Service-related images
├── gallery/            # Before/after gallery images
├── team/               # Team member photos
├── testimonials/       # Customer testimonial photos
├── neighborhoods/      # Service area neighborhood images
└── favicon/            # Favicon and app icons
```

## Image Specifications

### General Guidelines
- **Format**: Use WebP format with JPEG fallback for better performance
- **Dimensions**: Follow the specifications below for each category
- **File Size**: Optimize to <50KB for most images, <100KB for hero images
- **Alt Text**: Always include descriptive alt text for accessibility
- **Responsive**: Use appropriate srcset and sizes attributes
- **Lazy Loading**: Apply loading="lazy" to images below the fold

### Image Categories

#### Logos (`logos/`)
- **Primary Logo**: 300×100px
- **Logo Variants**: Include versions for different backgrounds
- **Files**: 
  - `logo-primary.svg` (vector format)
  - `logo-primary.png` (PNG with transparency)
  - `logo-dark.png` (for light backgrounds)
  - `logo-light.png` (for dark backgrounds)

#### Icons (`icons/`)
- **Size**: 24×24px, 32×32px, and 48×48px variants
- **Format**: SVG preferred, PNG fallback
- **Files**:
  - `phone.svg`, `email.svg`, `location.svg`
  - `checkmark.svg`, `warning.svg`, `error.svg`
  - `social-facebook.svg`, `social-instagram.svg`, etc.

#### Heroes (`heroes/`)
- **Dimensions**: 1920×1080px (16:9 aspect ratio)
- **Subject**: High-quality lawn care scenes
- **Files**:
  - `placeholder-hero.jpg` (Homepage hero)
  - `placeholder-hero.webp` (WebP version)

#### Services (`services/`)
- **Dimensions**: 800×600px (4:3 aspect ratio)
- **Subject**: Professional lawn care equipment and results
- **Files**:
  - `placeholder-service-mowing.jpg` (Lawn mowing service)
  - `placeholder-service-mowing.webp` (WebP version)
  - `placeholder-service-fertilization.jpg` (Fertilization service)
  - `placeholder-service-fertilization.webp` (WebP version)
  - `placeholder-service-aeration.jpg` (Aeration service)
  - `placeholder-service-aeration.webp` (WebP version)
  - `placeholder-service-weed-control.jpg` (Weed control service)
  - `placeholder-service-weed-control.webp` (WebP version)

#### Gallery (`gallery/`)
- **Dimensions**: 800×600px (4:3 aspect ratio)
- **Subject**: Before/after transformations
- **Files**:
  - `before-after-mowing-1.jpg` (Mowing before/after)
  - `before-after-mowing-1.webp` (WebP version)
  - `before-after-fertilization-1.jpg` (Fertilization before/after)
  - `before-after-fertilization-1.webp` (WebP version)
  - `before-after-aeration-1.jpg` (Aeration before/after)
  - `before-after-aeration-1.webp` (WebP version)
  - `before-after-weed-control-1.jpg` (Weed control before/after)
  - `before-after-weed-control-1.webp` (WebP version)

#### Team (`team/`)
- **Dimensions**: 400×400px (1:1 aspect ratio)
- **Subject**: Professional headshots
- **Files**:
  - `lawrence-jackson-headshot.jpg` (Founder headshot)
  - `lawrence-jackson-headshot.webp` (WebP version)
  - `lawrence-signature.jpg` (Signature)
  - `lawrence-signature.webp` (WebP version)
  - `team-member-1.jpg` (Team member photo)
  - `team-member-1.webp` (WebP version)
  - `team-member-2.jpg` (Team member photo)
  - `team-member-2.webp` (WebP version)

#### Testimonials (`testimonials/`)
- **Dimensions**: 120×120px (1:1 aspect ratio)
- **Subject**: Customer photos (with permission)
- **Files**:
  - `testimonial-customer-1.jpg` (Customer testimonial)
  - `testimonial-customer-1.webp` (WebP version)
  - `testimonial-customer-2.jpg` (Customer testimonial)
  - `testimonial-customer-2.webp` (WebP version)
  - `testimonial-customer-3.jpg` (Customer testimonial)
  - `testimonial-customer-3.webp` (WebP version)
  - `testimonial-customer-4.jpg` (Customer testimonial)
  - `testimonial-customer-4.webp` (WebP version)

#### Neighborhoods (`neighborhoods/`)
- **Dimensions**: 600×400px (3:2 aspect ratio)
- **Subject**: St. Louis neighborhood landmarks
- **Files**:
  - `neighborhood-clayton.jpg`
  - `neighborhood-webster-groves.jpg`
  - `neighborhood-kirkwood.jpg`
  - etc.

#### Favicon (`favicon/`)
- **Files**:
  - `favicon.ico` (16×16px, 32×32px)
  - `favicon-16x16.png`
  - `favicon-32x32.png`
  - `apple-touch-icon.png` (180×180px)
  - `site.webmanifest`

## Image Optimization

### Compression
- Use tools like TinyPNG, ImageOptim, or Squoosh
- Target 70-80% quality for JPEGs
- Use lossless compression for PNGs

### Responsive Images
- Use `srcset` attribute for multiple resolutions
- Use `sizes` attribute to guide browser selection
- Example:
```html
<img src="image-800w.jpg"
     srcset="image-400w.jpg 400w, image-800w.jpg 800w, image-1200w.jpg 1200w"
     sizes="(max-width: 600px) 100vw, 50vw"
     alt="Description of image">
```

### WebP Format
- Create WebP versions of all images
- Use `<picture>` element for fallback:
```html
<picture>
  <source srcset="image.webp" type="image/webp">
  <img src="image.jpg" alt="Description of image">
</picture>
```

## Current Image Inventory

The following images are currently available in the assets/images directory:

**Testimonial Images:**
- `testimonial-customer-1.{webp,jpg,svg}` - Customer testimonial avatar
- `testimonial-customer-2.{webp,jpg,svg}` - Customer testimonial avatar
- `testimonial-customer-3.{webp,jpg,svg}` - Customer testimonial avatar
- `testimonial-customer-4.{webp,jpg,svg}` - Customer testimonial avatar

**Team Images:**
- `lawrence-jackson-headshot.{webp,jpg,svg}` - Founder headshot
- `lawrence-signature.{webp,jpg,svg}` - Signature
- `team-member-1.{webp,jpg,svg}` - Team member photo
- `team-member-2.{webp,jpg,svg}` - Team member photo

**Before/After Images:**
- `before-after-mowing-1.{webp,jpg,svg}` - Mowing before/after
- `before-after-aeration-1.{webp,jpg,svg}` - Aeration before/after
- `before-after-fertilization-1.{webp,jpg,svg}` - Fertilization before/after
- `before-after-weed-control-1.{webp,jpg,svg}` - Weed control before/after

**Placeholder Images:**
- `placeholder-hero.{webp,jpg,svg}` - Hero section placeholder (1920×1080px)
- `placeholder-service-mowing.{webp,jpg}` - Mowing service placeholder (800×600px)
- `placeholder-service-fertilization.{webp,jpg}` - Fertilization service placeholder (800×600px)
- `placeholder-service-aeration.{webp,jpg}` - Aeration service placeholder (800×600px)
- `placeholder-service-weed-control.{webp,jpg}` - Weed control service placeholder (800×600px)

All images include:
- Proper WebP source with JPEG fallback using `<picture>` elements
- Explicit `width` and `height` attributes to prevent CLS
- Descriptive alt text for accessibility
- `loading="lazy"` and `decoding="async"` for performance (where appropriate)
- Optimized file sizes as per performance targets

## Licensing

All images should have appropriate licensing:
- **Stock Photos**: Use licensed stock photos from Unsplash, Pexels, or Pixabay
- **Custom Photos**: Use actual photos of Lawrence Jackson's work
- **Team Photos**: Use professional headshots with permission
- **Customer Photos**: Use only with explicit written permission

## Alt Text Guidelines

Alt text should be descriptive and concise:
- **Good**: "Professional lawn mower cutting grass on residential property in St. Louis"
- **Bad**: "lawn", "image", "photo"

For decorative images, use empty alt text: `alt=""`

## File Naming Convention

Use lowercase with hyphens:
- `service-mowing.jpg` (not `Service_Mowing.jpg` or `service mowing.jpg`)
- `lawrence-jackson-headshot.jpg` (not `LawrenceJackson.jpg`)
- `before-after-aeration-1.jpg` (not `aeration_before_after.jpg`)

## Image Credits

Keep track of image sources and credits:
- Stock photos: Include source and photographer
- Custom photos: Include date and location
- Team photos: Include photographer credit

## Updating Images

When updating images:
1. Optimize the new image
2. Create WebP version
3. Update responsive srcset if needed
4. Test on different screen sizes
5. Verify alt text is appropriate
6. Update any references in documentation

## Storage Considerations

- Monitor total image size to stay within hosting limits
- Consider using a CDN for production deployment
- Implement proper backup strategy for image assets
- Regular review and cleanup of unused images
