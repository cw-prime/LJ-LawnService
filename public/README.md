# Public Pages

This directory contains all public-facing pages accessible without authentication.

## Pages

- `index.php` - Homepage with hero, services overview, testimonials, CTAs
- `about.php` - About Lawrence Jackson, company story, credentials, team
- `services.php` - Detailed service descriptions, pricing, FAQs
- `contact.php` - Contact form, phone number, map, business hours

## Features

- Mobile-first responsive design (320px-1440px+)
- WCAG 2.2 Level AA accessibility compliance
- SEO optimized (meta tags, semantic HTML, structured data)
- Fast loading (Core Web Vitals targets: LCP ≤2.5s, INP <200ms, CLS <0.1)
- Click-to-call phone number: 314-258-3229
- Contact form with CSRF protection and spam prevention
- Live chat integration (Tawk.to widget)

## Design System

All pages implement the design system from Phase 0:
- Color palette: Forest green primary, light green accents, dark gray text, white backgrounds
- Typography: Modern sans-serif (Inter or similar), clear hierarchy
- Spacing: 8px base unit, generous margins (64-96px between sections)
- Components: Buttons, cards, forms, navigation following design specifications

See `design/DESIGN_SYSTEM.md` for complete design system documentation.

## Navigation

Consistent navigation across all pages:
- Desktop: Horizontal nav with logo, links (Home, About, Services, Contact), and CTAs (Get Quote, Login)
- Mobile: Hamburger menu with slide-out navigation
- Sticky header on scroll with reduced height
- Active page indicator

## Footer

Consistent footer across all pages:
- Three columns (desktop) / stacked (mobile):
  - Column 1: Logo, tagline, social media icons
  - Column 2: Quick links (Services, About, Contact, Book Now, Client Login)
  - Column 3: Contact info (phone, email, address, business hours)
- Bottom bar: Copyright, Privacy Policy, Terms of Service

## Assets

- CSS: `assets/css/style.css` (main stylesheet)
- JavaScript: `assets/js/main.js` (mobile menu, form validation, interactions)
- Images: `assets/images/` (logos, heroes, services, gallery)

## Security

- Contact form includes CSRF token
- Input validation and sanitization
- Rate limiting on form submissions (5 per IP per hour)
- Spam prevention (honeypot field, time-based validation)

## SEO

- Unique page titles and meta descriptions
- Semantic HTML (header, nav, main, section, article, footer)
- Heading hierarchy (H1 > H2 > H3)
- Alt text for all images
- LocalBusiness structured data (JSON-LD)
- Open Graph tags for social sharing
- Sitemap.xml and robots.txt

## Performance

- Optimized images (WebP format, lazy loading below fold)
- Minified CSS and JavaScript
- Gzip compression enabled
- Browser caching configured
- Critical CSS inlined for above-fold content

## Design Reference

See design mockups for each page:
- Homepage: `design/mockups/01-homepage/`
- About: `design/mockups/02-about/`
- Services: `design/mockups/03-services/`
- Contact: `design/mockups/04-contact/`

## Implementation Phase

These pages will be fully implemented in **Phase 4: Frontend - Public Pages & Mobile-First Design**.

## Testing

Before launch:
- Test on multiple devices (iPhone, Android, tablet, desktop)
- Test on multiple browsers (Chrome, Firefox, Safari, Edge)
- Validate HTML and CSS
- Check accessibility with WAVE tool
- Test Core Web Vitals with PageSpeed Insights
- Verify all links work
- Test contact form submission
- Verify phone number click-to-call works on mobile
