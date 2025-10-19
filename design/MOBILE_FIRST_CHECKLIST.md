# Mobile-First Design Validation Checklist

Create a comprehensive mobile-first design validation checklist based on 2025 best practices, Core Web Vitals, and WCAG 2.2 standards. Use this checklist to validate each mockup before finalizing.

## Mobile Usability Checklist

### Touch Targets and Interaction
- [ ] All interactive elements (buttons, links, form controls) are minimum 44×44px (exceeds WCAG 2.2 AA requirement of 24×24px)
- [ ] Adequate spacing between touch targets (minimum 8px) to prevent mis-taps
- [ ] Primary CTAs (Call Now, Get Quote) are in thumb-friendly zones (bottom third of screen or sticky)
- [ ] Phone number uses click-to-call link format: `tel:+13142583229`
- [ ] Form inputs are large enough for easy tapping and typing (minimum 44px height)
- [ ] Dropdown menus have large, easy-to-tap options
- [ ] Checkbox and radio button touch areas extend beyond the visible control

### Visual Hierarchy and Readability
- [ ] Most important content (value prop, CTA, phone number) is above the fold on mobile
- [ ] Font sizes are readable on small screens (minimum 16px for body text, 14px for small text)
- [ ] Line height provides adequate spacing (1.5 for body text, 1.2-1.3 for headings)
- [ ] Sufficient contrast between text and background (4.5:1 for normal text, 3:1 for large text per WCAG AA)
- [ ] Headings create clear content hierarchy (H1 > H2 > H3)
- [ ] Important information isn't hidden in collapsed accordions or tabs on mobile
- [ ] Content width is optimized (45-75 characters per line for readability)

### Navigation and Layout
- [ ] Mobile navigation is simplified (5-7 main items maximum)
- [ ] Hamburger menu (if used) is clearly labeled and easy to tap
- [ ] Navigation items are large enough for easy tapping (minimum 44px height)
- [ ] Breadcrumbs (if used) are readable and tappable on mobile
- [ ] Sticky header (if used) doesn't consume too much screen real estate (max 64px)
- [ ] Footer is organized and readable on mobile (stacked layout, not cramped columns)
- [ ] No horizontal scrolling required
- [ ] Content stacks vertically in logical order

### Forms and Input
- [ ] Form fields are full-width or nearly full-width on mobile for easy interaction
- [ ] Labels are above inputs (not floating or inline) for clarity
- [ ] Input types are specified correctly (tel, email, number, date) to trigger appropriate mobile keyboards
- [ ] Placeholder text is supplementary, not replacing labels
- [ ] Required fields are clearly marked
- [ ] Error messages are visible and specific
- [ ] Success states are clearly communicated
- [ ] Multi-step forms show progress indicator
- [ ] Form can be completed without zooming
- [ ] Submit button is large, prominent, and clearly labeled

### Images and Media
- [ ] Images are responsive and scale appropriately
- [ ] Hero images don't push important content too far down
- [ ] Image aspect ratios are maintained (no distortion)
- [ ] Alt text is planned for all images (documented in CONTENT_GUIDE.md)
- [ ] Image file sizes are optimized (plan for WebP format, lazy loading)
- [ ] Before/after galleries are mobile-friendly (swipeable or stacked)
- [ ] No images contain critical text (text should be HTML, not embedded in images)

### Performance Considerations
- [ ] Design is simple enough to achieve fast load times (minimal heavy graphics)
- [ ] Above-the-fold content is prioritized (critical CSS approach planned)
- [ ] Number of web fonts is limited (2 font families maximum)
- [ ] Font weights are limited (3-4 weights maximum per family)
- [ ] Design doesn't require excessive JavaScript for basic functionality
- [ ] Animations are subtle and purposeful (not performance-heavy)

### Accessibility (WCAG 2.2 AA)
- [ ] Color is not the only means of conveying information (use icons, labels, patterns)
- [ ] Focus indicators are visible and high-contrast (2px outline minimum)
- [ ] Keyboard navigation order is logical
- [ ] Form labels are associated with inputs (for screen readers)
- [ ] Error identification is clear and doesn't rely solely on color
- [ ] Sufficient contrast for all text and UI elements
- [ ] No content flashes more than 3 times per second (seizure risk)
- [ ] Heading structure is semantic and hierarchical

### Content and Messaging
- [ ] Value proposition is clear and immediate
- [ ] Phone number (314-258-3229) is prominently displayed on every page
- [ ] Service area (St. Louis) is mentioned early
- [ ] Trust signals (licensed, insured, years in business) are visible
- [ ] CTAs are action-oriented and specific ("Get Free Quote" not "Learn More")
- [ ] Content is scannable (short paragraphs, bullet points, clear headings)
- [ ] No jargon or overly technical language

### Local Business Specifics
- [ ] St. Louis branding is present (neighborhood names, local landmarks)
- [ ] Service area is clearly defined
- [ ] Business hours are easy to find
- [ ] Contact information is complete (phone, email, address if applicable)
- [ ] Social proof includes local references ("St. Louis homeowners trust...")

### Responsive Behavior Notes
For each page, document:
- [ ] How multi-column layouts stack on mobile
- [ ] Which elements become hidden/collapsed on mobile
- [ ] How navigation transforms (desktop nav to mobile menu)
- [ ] Sticky element behavior on scroll
- [ ] Image gallery behavior (grid to carousel/stack)
- [ ] Table behavior on mobile (horizontal scroll, stacked, or simplified)

## Page-Specific Checks

### Homepage
- [ ] Hero section is impactful but doesn't push services too far down
- [ ] Services overview is scannable (4 services visible without scrolling too much)
- [ ] Testimonials are readable and credible
- [ ] CTA appears multiple times (hero, after services, after testimonials, footer)

### Services Page
- [ ] Each service has clear pricing or "starting at" price
- [ ] Before/after photos are prominent and mobile-optimized
- [ ] Service descriptions are concise (3-4 short paragraphs maximum)
- [ ] FAQ accordions work well on mobile (large tap targets, smooth animation)

### Contact Page
- [ ] Phone number is the most prominent element
- [ ] Contact form is simple (5-7 fields maximum)
- [ ] Map is interactive but doesn't interfere with scrolling
- [ ] Business hours are immediately visible

### Client Dashboard
- [ ] Most important info (next appointment) is at the top
- [ ] Quick actions are easily accessible
- [ ] Appointment cards are tappable to view details
- [ ] Navigation between dashboard sections is clear

### Booking Form
- [ ] Multi-step form (if used) shows clear progress
- [ ] Date/time picker is mobile-friendly (native pickers preferred)
- [ ] Photo upload works on mobile (camera access)
- [ ] Form can be completed in under 2 minutes

### Admin Panel
- [ ] Dashboard is usable on mobile (Lawrence can check appointments on phone)
- [ ] Most critical admin actions are accessible on mobile
- [ ] Data tables are responsive (stack or horizontal scroll with sticky columns)
- [ ] Calendar view works on small screens

### Cross-Page Consistency
- [ ] Header/navigation is consistent across all pages
- [ ] Footer is consistent across all pages
- [ ] Button styles are consistent
- [ ] Color usage is consistent
- [ ] Typography is consistent
- [ ] Spacing patterns are consistent
- [ ] Icon style is consistent

## Testing Plan
After mockups are implemented in Phase 4, test on:
- [ ] iPhone (Safari, Chrome) - various sizes (SE, 13, 15 Pro Max)
- [ ] Android (Chrome, Samsung Internet) - various sizes
- [ ] Tablet (iPad, Android tablet) - portrait and landscape
- [ ] Desktop (Chrome, Firefox, Safari, Edge) - various resolutions

## Core Web Vitals Targets
Design should support these performance goals:
- [ ] Largest Contentful Paint (LCP): ≤ 2.5 seconds
  - Keep hero images optimized, use WebP, lazy load below-fold images
- [ ] Interaction to Next Paint (INP): < 200 milliseconds
  - Minimize JavaScript, use CSS animations, avoid heavy interactions
- [ ] Cumulative Layout Shift (CLS): < 0.1
  - Reserve space for images (aspect-ratio CSS), avoid content that shifts, load fonts properly

## Validation Process
1. Review each mockup against this checklist
2. Mark any items that don't meet standards
3. Use Stitch refinement prompts to address issues
4. Re-export and re-validate
5. Document any intentional deviations with rationale
6. Include this checklist in handoff to development team for implementation validation

## QA Status for Current Repository State (October 19, 2025)

**COMPLETED:**
- All SELECTED variant mockups are real PNG exports (variant-1 for all 7 pages)
- Figma export exists: `design/figma-exports/LJ-LawnService-Mockups.fig`
- Design assets directory structure is complete with proper subfolders
- Variant selection rationale documented in `design/STITCH_PROMPTS_RICH_UI.md`

**REMAINING PLACEHOLDERS:**
- Variant-2 placeholder files remain as `*.png.txt` in `design/mockups/*/` directories
- These need to be replaced with real 2x PNG exports from Google Stitch

**NEXT STEPS FOR FULL QA:**
1. Replace all remaining `*.png.txt` placeholders with real PNG exports from Google Stitch
2. Run this checklist against each real mockup (both variant-1 SELECTED and variant-2 alternatives)
3. If any checklist items fail, iterate in Google Stitch and re-export until all checks pass
4. Once full QA passes, update `design/README.md` Phase 0 Status to COMPLETE

**CURRENT READINESS:**
The SELECTED variants are ready for implementation in Phase 1, as they represent real PNG exports. The variant-2 alternatives are optional for providing design options during client review.

## Sign-Off
Before proceeding to Phase 1:
- [ ] All pages pass mobile-first checklist
- [ ] Accessibility standards are met
- [ ] Performance considerations are addressed in design
- [ ] Lawrence Jackson has reviewed and approved mobile designs
- [ ] Development team has reviewed for feasibility

This checklist ensures the designs are not just visually appealing but also functional, accessible, and optimized for the mobile-first web of 2025.
