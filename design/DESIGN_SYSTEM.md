# Lawrence Jackson Lawn Service - Design System

**Version:** 1.0  
**Date:** October 2025  
**Author:** Traycer.AI (Design System Extracted from Google Stitch Mockups)  

This design system serves as the authoritative reference for all visual and interaction design decisions in the Lawrence Jackson Lawn Service website. It is a proposed initial design system; tokens will be validated and updated after mockup exports. It follows mobile-first principles, WCAG 2.2 AA accessibility standards, and Core Web Vitals performance targets.

## 1. Brand Identity

- **Business Name:** Lawrence Jackson Lawn Service
- **Tagline/Value Proposition:** "Transform Your St. Louis Lawn - Professional Care, Trusted Results"
- **Brand Personality:** Professional yet approachable, reliable and trustworthy, deeply connected to the local St. Louis community, committed to eco-friendly and sustainable lawn care practices
- **Target Audience:** St. Louis homeowners seeking reliable lawn maintenance, property managers overseeing multiple properties, environmentally conscious consumers prioritizing sustainable practices

## 2. Color Palette

### Primary Colors
- **Primary Green** (#2D5016) - RGB(45, 80, 22)
  - Usage: Primary buttons, headings, brand accents, service icons
  - Represents: Nature, growth, lawn care expertise

### Secondary Colors
- **Sage Green** (#8BA888) - RGB(139, 168, 136)
  - Usage: Secondary buttons, hover states, subtle accents
  - Provides: Complementary contrast to primary green

### Neutral Colors
- **White** (#FFFFFF) - RGB(255, 255, 255)
  - Usage: Primary backgrounds, card backgrounds
- **Light Gray** (#F9FAFB) - RGB(249, 250, 251)
  - Usage: Section backgrounds, subtle dividers
- **Medium Gray** (#6B7280) - RGB(107, 114, 128)
  - Usage: Body text, secondary information
- **Dark Gray** (#1F2937) - RGB(31, 41, 55)
  - Usage: Headings, navigation text, footer backgrounds
- **Black** (#000000) - RGB(0, 0, 0)
  - Usage: High-contrast text, icons

### Semantic Colors
- **Success (Completed)** (#10B981) - RGB(16, 185, 129)
  - Usage: Completed appointments, success messages, positive indicators
- **Warning (Pending)** (#F59E0B) - RGB(245, 158, 11)
  - Usage: Pending appointments, caution states, alerts
- **Error (Cancelled)** (#EF4444) - RGB(239, 68, 68)
  - Usage: Cancelled appointments, error messages, destructive actions
- **Info (Notifications)** (#3B82F6) - RGB(59, 130, 246)
  - Usage: Information alerts, notification badges, links

### Accessibility Notes
All text/background combinations meet WCAG 2.2 AA contrast ratios:
- Normal text (14-18px): 4.5:1 minimum contrast ratio
- Large text (18px+ or 14px+ bold): 3:1 minimum contrast ratio
- Interactive elements: 3:1 minimum for non-text elements
- Focus indicators: High contrast (black outline on light backgrounds, white on dark)

## 3. Typography

### Font Families
- **Primary (Headings):** Inter (Google Fonts)
  - Clean, modern sans-serif optimized for screens
  - Excellent readability across all devices
- **Secondary (Body):** Inter (Google Fonts)
  - Consistent with headings for brand cohesion
  - Alternative: Roboto if Inter unavailable

### Font Weights
- 300 (Light) - Used for captions, subtle text
- 400 (Regular) - Default body text weight
- 500 (Medium) - Subheadings, emphasis
- 600 (Semibold) - Buttons, important labels
- 700 (Bold) - Headings, strong emphasis

### Type Scale
- **H1 (Hero Headlines):** 48px mobile / 72px desktop, 700 weight, 1.2 line height
- **H2 (Section Headlines):** 36px mobile / 48px desktop, 700 weight, 1.2 line height
- **H3 (Subsections):** 28px mobile / 32px desktop, 600 weight, 1.3 line height
- **H4 (Card Titles):** 24px mobile / 24px desktop, 600 weight, 1.4 line height
- **Body (Paragraphs):** 16px, 400 weight, 1.6 line height
- **Small (Captions):** 14px, 400 weight, 1.5 line height
- **Caption (Fine Print):** 12px, 400 weight, 1.4 line height

### Additional Specifications
- **Line Heights:** 1.6 for body text, 1.2-1.3 for headings, 1.5 for small text
- **Letter Spacing:** Default (0) for most text, -0.02em for headings if needed for visual balance
- **Font Loading:** Use `font-display: swap` for performance

## 4. Spacing System

### Base Unit
- **8px Base Unit:** All spacing derived from multiples of 8px for consistency

### Spacing Scale
- 4px (xs): Small gaps, borders
- 8px (sm): Component padding, small margins
- 16px (md): Card padding, form spacing
- 24px (lg): Section spacing, large margins
- 32px (xl): Component separation
- 48px (2xl): Major section spacing
- 64px (3xl): Page section margins
- 96px (4xl): Hero spacing, large containers

### Margin Conventions
- **Section Spacing:** 64px between major sections, 48px between subsections
- **Component Spacing:** 24px between cards, 16px between form elements
- **Content Spacing:** 8px between related elements, 16px between distinct elements

### Padding Conventions
- **Container Padding:** 24px for cards, 16px for small components
- **Button Padding:** 12px horizontal, 16px vertical for standard buttons
- **Form Input Padding:** 16px horizontal, 12px vertical
- **Page Padding:** 16px mobile, 24px tablet, 32px desktop

### Grid System
- **12-Column Grid:** Standard responsive grid
- **Gutter Width:** 16px mobile, 24px tablet/desktop
- **Container Max-Widths:** 320px mobile, 768px tablet, 1024px desktop, 1440px large desktop
- **Grid Usage:** Primarily for service cards, testimonial grids, admin panel layouts

## 5. Responsive Breakpoints

- **Mobile:** 320px - 767px (Primary design target - mobile-first approach)
  - Container max-width: 320px (fluid within safe area)
  - Single column layout, stacked components
- **Tablet:** 768px - 1023px
  - Container max-width: 768px
  - 2-column grids where appropriate
- **Desktop:** 1024px - 1439px
  - Container max-width: 1024px
  - Full multi-column layouts
- **Large Desktop:** 1440px+
  - Container max-width: 1440px
  - Enhanced spacing and larger components

## 6. Component Library

### Buttons

#### Primary Button
- **Dimensions:** Minimum 44×44px (exceeds WCAG 2.2 AA 24×24px)
- **Padding:** 16px vertical, 24px horizontal
- **Border-Radius:** 12px
- **Colors:**
  - Default: #2D5016 background, #FFFFFF text
  - Hover: #1B3A0F background, #FFFFFF text
  - Active: #0F1F08 background, #FFFFFF text
  - Disabled: #6B7280 background, #9CA3AF text
- **Font:** 16px, 600 weight, Inter
- **Shadow:** 0 1px 3px rgba(45, 80, 22, 0.1) on hover

#### Secondary Button
- **Dimensions:** Minimum 44×44px
- **Padding:** 16px vertical, 24px horizontal
- **Border-Radius:** 12px
- **Colors:**
  - Default: #FFFFFF background, #2D5016 border/text
  - Hover: #F0F9F0 background, #2D5016 border/text
  - Active: #E8F5E9 background, #2D5016 border/text
  - Disabled: #F9FAFB background, #9CA3AF border/text
- **Font:** 16px, 600 weight, Inter
- **Shadow:** None

#### Text/Link Button
- **Dimensions:** Minimum 44×44px touch target
- **Padding:** 8px vertical, 4px horizontal
- **Border-Radius:** 4px
- **Colors:** #2D5016 text, underline on hover
- **Font:** 16px, 500 weight, Inter
- **States:** Hover adds underline, active darkens color

#### Icon Button
- **Dimensions:** 44×44px minimum
- **Padding:** 12px
- **Border-Radius:** 8px
- **Colors:** #6B7280 icon, transparent background
- **States:** Hover changes to #2D5016, subtle background

### Forms

#### Input Fields
- **Height:** 56px minimum
- **Padding:** 16px horizontal, 12px vertical
- **Border:** 1px solid #D1D5DB, 2px solid #2D5016 on focus
- **Border-Radius:** 8px
- **Background:** #FFFFFF
- **Font:** 16px, 400 weight, Inter
- **Focus State:** Blue outline (2px #3B82F6), subtle shadow
- **Error State:** Red border (#EF4444), error message below
- **Disabled State:** #F9FAFB background, #9CA3AF text

#### Labels
- **Positioning:** Above input fields
- **Font:** 14px, 500 weight, #1F2937 color
- **Required Indicator:** Red asterisk (*) after label text

#### Dropdowns/Selects
- **Styling:** Same as input fields
- **Arrow Icon:** 16px chevron-down, #6B7280 color
- **Expanded State:** White background, subtle shadow, hover highlights

#### Checkboxes and Radio Buttons
- **Size:** 20×20px minimum touch target
- **Checked State:** Green checkmark (#10B981), white background
- **Focus Indicator:** 2px blue outline
- **Label Spacing:** 8px between control and label

#### Textareas
- **Min-Height:** 120px
- **Resize:** Vertical only
- **Padding:** 16px
- **Border-Radius:** 8px

#### File Upload
- **Button Style:** Secondary button variant
- **File Preview:** Thumbnail grid, remove option
- **Drag-and-Drop:** Highlighted border on hover

#### Validation Messages
- **Color:** #EF4444 for errors, #10B981 for success
- **Icon:** 16px warning/error icon
- **Positioning:** Below input field, 8px margin

### Cards

#### Container
- **Padding:** 24px
- **Border-Radius:** 16px
- **Shadow/Elevation:** 0 1px 3px rgba(0,0,0,0.1) (subtle)
- **Background:** #FFFFFF

#### Header
- **Typography:** H4 style (24px, 600 weight)
- **Spacing:** 16px bottom margin

#### Body
- **Content Spacing:** 16px between elements
- **Typography:** Body text (16px, 400 weight)

#### Footer
- **Action Button Placement:** Right-aligned, 16px top margin
- **Typography:** Small text for metadata

#### Hover States (Interactive Cards)
- **Transform:** translateY(-2px)
- **Shadow:** 0 4px 12px rgba(0,0,0,0.15)
- **Transition:** 200ms ease-out

### Navigation

#### Desktop Navigation
- **Height:** 64px
- **Link Spacing:** 24px between items
- **Hover/Active States:** #2D5016 color, underline
- **Dropdown Behavior:** 200ms fade-in, positioned below parent

#### Mobile Navigation
- **Hamburger Icon:** 24×24px, 3 lines, #1F2937 color
- **Slide-Out/Overlay Style:** Full-screen overlay, #FFFFFF background, 80% opacity
- **Close Button:** 44×44px, X icon, top-right position
- **Link Sizing:** 48px height minimum for touch

#### Sticky Header
- **Behavior:** Fixed position on scroll
- **Shadow:** 0 2px 4px rgba(0,0,0,0.1) on scroll
- **Background:** #FFFFFF with blur effect

#### Breadcrumbs
- **Separator:** "/" character, #6B7280 color
- **Link Styling:** 14px, 400 weight, #3B82F6 color

### Modals/Dialogs

#### Overlay
- **Background Color/Opacity:** rgba(0,0,0,0.5)
- **Click to Close:** Yes

#### Container
- **Max-Width:** 480px
- **Padding:** 32px
- **Border-Radius:** 16px
- **Shadow:** 0 10px 25px rgba(0,0,0,0.2)

#### Header
- **Close Button Position:** Top-right, 44×44px
- **Title Styling:** H3 (28px, 600 weight)

#### Footer
- **Button Alignment:** Right-aligned, 16px spacing

### Tables (Admin Panel)

#### Header Styling
- **Background:** #F9FAFB
- **Typography:** 14px, 600 weight, #1F2937
- **Padding:** 16px

#### Row Hover States
- **Background:** #F0F9F0 on hover

#### Cell Padding
- **Standard:** 16px

#### Responsive Behavior
- **Mobile:** Horizontal scroll with sticky first column, or stack rows

### Badges/Tags

#### Status Indicators
- **Colors:**
  - Pending: #F59E0B background, #92400E text
  - Confirmed: #3B82F6 background, #1E40AF text
  - Completed: #10B981 background, #065F46 text
  - Cancelled: #EF4444 background, #991B1B text
- **Size:** 24px height
- **Padding:** 8px horizontal
- **Border-Radius:** 12px
- **Font:** 12px, 500 weight

## 7. Iconography

- **Icon Library:** Material Icons (Google Fonts)
  - Consistent with Google ecosystem
  - Scalable vector graphics
- **Icon Sizes:**
  - 16px: Small indicators, inline icons
  - 20px: Form icons, small buttons
  - 24px: Standard UI icons
  - 32px: Large accent icons
- **Usage Guidelines:**
  - Filled: Primary actions, important states
  - Outlined: Secondary actions, neutral states
  - Consistent stroke width: 2px
  - Color: Inherit from text color or semantic colors

## 8. Imagery Guidelines

### Photo Aspect Ratios
- **Hero Images:** 16:9 (1920×1080px recommended)
- **Service Cards:** 4:3 (800×600px)
- **Gallery/Testimonials:** 1:1 (square, 600×600px)
- **Team Photos:** 3:4 (portrait, 600×800px)

### Image Treatments
- **Border-Radius:** 8px for cards, 16px for galleries
- **Overlays:** 30% opacity dark gradient for text readability
- **Filters:** Slight brightness/contrast adjustments for consistency

### Stock Photo Sources
- Unsplash (free, attribution-optional)
- Pexels (free, no attribution required)
- Pixabay (free, public domain)

### Alt Text Patterns
- **Hero:** "Professional lawn care service in St. Louis"
- **Service:** "Lawn mowing service with professional equipment"
- **Testimonial:** "Happy customer [Name] with their beautiful lawn"
- **Team:** "Lawrence Jackson, owner of Lawrence Jackson Lawn Service"

## 9. Shadows and Elevation

### Shadow Levels
- **None:** Flat elements (buttons in default state)
- **Subtle:** 0 1px 3px rgba(0,0,0,0.1) - Cards, inputs
- **Medium:** 0 4px 6px rgba(0,0,0,0.1) - Hover states, modals
- **High:** 0 10px 25px rgba(0,0,0,0.2) - Dropdowns, tooltips

### Usage Guidelines
- **Cards:** Subtle shadow
- **Modals:** High shadow
- **Buttons:** None default, subtle on hover
- **Navigation:** Medium on sticky/fixed elements

## 10. Animation and Transitions

### Transition Duration Standards
- **Micro-interactions:** 150ms (button hover, focus changes)
- **Page Transitions:** 300ms (modal open/close, navigation)
- **Loading States:** 200ms (fade in content)

### Easing Functions
- **Most Transitions:** ease-in-out (smooth acceleration/deceleration)
- **Entrances:** ease-out (quick start, smooth finish)
- **Exits:** ease-in (smooth start, quick finish)

### Hover Effects
- **Buttons:** Color change, subtle shadow increase
- **Cards:** Lift (translateY), shadow increase
- **Links:** Underline slide, color darken

### Loading States
- **Spinner:** Circular progress indicator, #2D5016 color
- **Skeleton Screens:** Gray blocks matching content structure, fade animation

## 11. Accessibility Standards

### WCAG 2.2 Level AA Compliance Targets
- **Perceivable:** Sufficient contrast, alt text, captions
- **Operable:** Keyboard navigation, sufficient time, no seizures
- **Understandable:** Consistent navigation, error prevention
- **Robust:** Compatible with assistive technologies

### Focus Indicator Specifications
- **Style:** 2px solid outline
- **Color:** #3B82F6 (high contrast against backgrounds)
- **Offset:** 2px outside element border

### Touch Target Minimums
- **WCAG AA:** 24×24px
- **Recommended:** 44×44px for better mobile UX

### Screen Reader Considerations
- **Semantic HTML:** Proper heading hierarchy, landmarks
- **ARIA Labels:** For complex widgets, form validation
- **Live Regions:** For dynamic content updates

### Keyboard Navigation Patterns
- **Tab Order:** Logical, left-to-right, top-to-bottom
- **Enter/Space:** Activate buttons and links
- **Escape:** Close modals, cancel actions
- **Arrow Keys:** Navigate dropdowns, carousels

## 12. Mobile-First Patterns

### Sticky CTAs
- **Positioning:** Fixed bottom, 16px from screen edges
- **Behavior:** Remains visible during scroll
- **Content:** "Call Now: 314-258-3229" or "Book Service"
- **Styling:** Primary button variant, full-width on mobile

### Click-to-Call Links
- **Format:** `<a href="tel:+13142583229">314-258-3229</a>`
- **Styling:** No underline, phone icon, green color
- **Placement:** Header, footer, contact sections

### Thumb-Friendly Zones
- **Primary Actions:** Bottom 1/3 of screen
- **Navigation:** Top or bottom of screen
- **Forms:** Center screen, large inputs

### Simplified Mobile Navigation
- **Priority Items:** Services, Contact, Client Login
- **Max Items:** 5-7 total
- **Behavior:** Hamburger menu, slide-out overlay

### Form Optimization
- **Input Types:** tel, email, number for appropriate keyboards
- **Large Inputs:** 56px minimum height
- **Minimal Fields:** 3-5 fields per step in multi-step forms

## 13. Performance Considerations

### Image Optimization Targets
- **Format:** WebP primary, JPEG/PNG fallbacks
- **Max File Sizes:** 100KB for hero images, 50KB for thumbnails
- **Dimensions:** 2x pixel density support

### Lazy Loading Strategy
- **Below-Fold Images:** Native lazy loading attribute
- **Intersection Observer:** For custom implementations
- **Placeholder:** Low-quality image placeholder or blur effect

### Critical CSS Approach
- **Above-Fold Content:** Inline critical CSS
- **Defer Non-Critical:** Load remaining CSS asynchronously
- **Target:** <14KB for critical CSS

### Font Loading Strategy
- **font-display: swap:** Prevents invisible text during load
- **Preload:** Important font weights only
- **Fallback:** System font stack during load

---

**Implementation Notes:**
- This design system should be referenced throughout Phase 4 (Frontend Implementation)
- All components should be built as reusable CSS classes or design tokens
- Regular audits against this system ensure consistency
- Updates should be versioned and communicated to the development team
- Accessibility compliance should be tested with automated tools and manual review
