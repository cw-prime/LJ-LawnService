# Lawrence Jackson Lawn Service - Design Phase Documentation

## Project Overview
This directory contains all design artifacts for Lawrence Jackson Lawn Service website, a mobile-first web application for a St. Louis-based lawn care business. The designs were generated using Google Stitch (stitch.withgoogle.com) in October 2025 and follow modern web design best practices including WCAG 2.2 accessibility standards and Core Web Vitals performance targets.

## Business Context
- **Business Name**: Lawrence Jackson Lawn Service
- **Owner**: Lawrence Jackson
- **Location**: St. Louis, Missouri
- **Phone**: 314-258-3229
- **Services**: Lawn mowing, fertilization, aeration, weed control
- **Target Audience**: St. Louis homeowners and property managers
- **Key Differentiators**: Local expertise, licensed and insured, eco-friendly practices, 10+ years experience

## Design Philosophy
- **Mobile-First**: All designs prioritize mobile experience (320px-767px) before desktop
- **Accessibility**: WCAG 2.2 Level AA compliance with 44×44px touch targets
- **Performance**: Designed to support Core Web Vitals targets (LCP ≤2.5s, INP <200ms, CLS <0.1)
- **Local Focus**: Emphasizes St. Louis connection and neighborhood-level service
- **Conversion-Oriented**: Clear CTAs, prominent phone number, easy booking flow

## Directory Structure
```
design/
├── README.md (this file)
├── DESIGN_SYSTEM.md (comprehensive design system documentation)
├── STITCH_PROMPTS_RICH_UI.md (UI-rich prompts for all pages)
├── CONTENT_GUIDE.md (stock photos, text content inventory)
├── EXPORT_WORKFLOW.md (step-by-step process documentation)
├── MOBILE_FIRST_CHECKLIST.md (validation checklist for all designs)
├── mockups/ (organized by page)
│   ├── 01-homepage/
│   ├── 02-about/
│   ├── 03-services/
│   ├── 04-contact/
│   ├── 05-client-dashboard/
│   ├── 06-booking-form/
│   └── 07-admin-panel/
├── figma-exports/ (editable Figma files)
├── code-exports/ (HTML/CSS reference code from Stitch)
└── assets/ (stock photos, icons, logos)
    ├── photos/
    ├── icons/
    └── logos/
```

## Key Deliverables

### 1. Design Mockups (7 pages)
- Homepage: Hero, services overview, testimonials, gallery, CTAs
- About: Company story, credentials, team, values
- Services: Detailed service pages with pricing, FAQs, before/after photos
- Contact: Form, phone, map, business hours
- Client Dashboard: Appointments, profile, history
- Booking Form: Service selection, scheduling, property details
- Admin Panel: Appointment management, client list, analytics

Each page has 2-3 variants with one marked as "SELECTED" for implementation.

### 2. Design System (`DESIGN_SYSTEM.md`)
Comprehensive documentation including:
- Color palette (primary, secondary, neutrals, semantic colors)
- Typography (font families, sizes, weights, line heights)
- Spacing system (4px/8px base unit, full scale)
- Component library (buttons, forms, cards, navigation, modals)
- Responsive breakpoints (mobile, tablet, desktop, large desktop)
- Accessibility standards (contrast ratios, touch targets, focus states)
- Animation and transition guidelines
- Mobile-first patterns (sticky CTAs, click-to-call, thumb zones)

### 3. UI-Rich Prompts (`STITCH_PROMPTS_RICH_UI.md`)
Detailed, production-ready prompts for Google Stitch including:
- Three homepage variants (hero-focused, service-focused, trust-focused)
- Complete prompts for all 7 pages with exact specifications
- Refinement prompts for accessibility, mobile optimization, visual enhancement
- Tips and best practices for using Google Stitch effectively

### 4. Figma Files
Editable design files exported from Google Stitch:
- Full-page mockups for all 7 pages
- Component library with reusable elements
- Color and typography specimens
- Design system reference page

### 5. Reference Code
HTML/CSS code exported from Stitch:
- Provides implementation patterns and structure
- Shows responsive breakpoint strategies
- Demonstrates CSS class naming conventions
- Note: This is reference code, not production-ready (will need security hardening, PHP integration, etc.)

### 6. Content Inventory
Complete catalog of all content used in mockups:
- Stock photo inventory with sources and licenses
- All placeholder text and copy
- Suggested content for Lawrence to provide
- Alt text descriptions for accessibility

## How to Use These Designs

### For Developers (Phase 4 - Frontend Implementation)
1. Start with `DESIGN_SYSTEM.md` to understand the design language
2. Reference selected mockups in `mockups/[page-name]/` folders
3. Use Figma files for precise measurements and spacing
4. Refer to code exports for HTML structure and CSS patterns
5. Validate implementation against `MOBILE_FIRST_CHECKLIST.md`
6. Replace stock photos with actual content per `CONTENT_GUIDE.md`

### For Designers (Using Google Stitch)
1. Open `STITCH_PROMPTS_RICH_UI.md` for ready-to-use prompts
2. Copy prompts directly into Google Stitch (Standard mode)
3. Use refinement prompts to adjust generated designs
4. Follow `EXPORT_WORKFLOW.md` for export and organization process
5. Validate designs against `MOBILE_FIRST_CHECKLIST.md`

### For Lawrence Jackson (Client Review)
1. Review mockup images in each `mockups/` subfolder
2. Focus on selected variants (marked with "-SELECTED" suffix)
3. Provide feedback on layout, colors, content, and overall feel
4. Review `CONTENT_GUIDE.md` for content you need to provide (photos, testimonials, exact pricing)
5. Approve designs before development begins

### For Project Managers
1. Use `EXPORT_WORKFLOW.md` to understand the design process
2. Reference time estimates for future projects
3. Use `MOBILE_FIRST_CHECKLIST.md` for quality assurance
4. Track design decisions documented in `STITCH_PROMPTS_RICH_UI.md`

## Design Decisions and Rationale

### Color Palette
- Primary green: Represents lawn care, nature, growth
- Earth tones: Conveys natural, eco-friendly approach
- High contrast: Ensures readability and accessibility

### Typography
- Sans-serif fonts: Modern, clean, highly readable on screens
- Generous sizing: Ensures readability on mobile devices
- Clear hierarchy: Helps users scan and find information quickly

### Layout
- Card-based design: Works well on all screen sizes, easy to scan
- Sticky CTAs: Keeps conversion actions always accessible
- Whitespace: Prevents cramped feeling on small screens

### Navigation
- Simplified mobile menu: Reduces cognitive load
- Persistent phone number: Makes calling easy from any page
- Clear labels: No ambiguity about where links lead

### Forms
- Minimal fields: Reduces friction in booking process
- Large inputs: Easy to tap and type on mobile
- Inline validation: Immediate feedback prevents errors

## Known Limitations and Future Considerations

### Stock Photos
- Current mockups use generic stock photos
- Should be replaced with Lawrence's actual job photos for authenticity
- Before/after galleries especially important to customize

### Content Depth
- Some service descriptions are placeholder text
- Lawrence needs to provide detailed, accurate service information
- Pricing should be reviewed and updated regularly

### Seasonal Variations
- Consider seasonal homepage variations (spring planting, fall cleanup, winter prep)
- Service availability may change by season
- Promotional banners for seasonal offers

### Future Enhancements (Post-Launch)
- Online payment integration
- Real-time appointment availability
- Customer loyalty program
- Referral system
- Blog for lawn care tips (SEO benefit)
- Video testimonials
- Live chat integration (planned for Phase 9)

## Technical Specifications

### Supported Browsers
- Chrome (last 2 versions)
- Firefox (last 2 versions)
- Safari (last 2 versions)
- Edge (last 2 versions)
- Mobile Safari (iOS 14+)
- Chrome Mobile (Android 10+)

### Screen Sizes
- Mobile: 320px - 767px (primary target)
- Tablet: 768px - 1023px
- Desktop: 1024px - 1439px
- Large Desktop: 1440px+

### Performance Targets
- Largest Contentful Paint (LCP): ≤ 2.5 seconds
- Interaction to Next Paint (INP): < 200 milliseconds
- Cumulative Layout Shift (CLS): < 0.1
- First Contentful Paint (FCP): ≤ 1.8 seconds
- Time to Interactive (TTI): ≤ 3.8 seconds

### Accessibility Standards
- WCAG 2.2 Level AA compliance
- Minimum touch target size: 44×44px
- Minimum text contrast: 4.5:1 (normal text), 3:1 (large text)
- Keyboard navigable
- Screen reader compatible
- No seizure-inducing animations

### SEO Considerations
- Mobile-first design (Google's primary index)
- Fast load times (Core Web Vitals are ranking factors)
- Semantic HTML structure
- LocalBusiness structured data (to be implemented in Phase 4)
- Service area pages for local SEO
- Clear content hierarchy with proper heading tags

## Questions or Issues?

If you have questions about the designs or need clarification:
1. Check the relevant documentation file first (DESIGN_SYSTEM.md, CONTENT_GUIDE.md, STITCH_PROMPTS_RICH_UI.md, etc.)
2. Review the Figma files for visual reference
3. Consult `EXPORT_WORKFLOW.md` for process questions
4. Contact the design team lead

## Version History
- v1.3 (October 2025): Placeholders for mockups & Figma added (commit)
  - Added placeholder files for PNG mockups for all 7 pages under `design/mockups/*`.
  - Added placeholder `.fig` text file under `design/figma-exports/`.
  - Updated `STITCH_PROMPTS_RICH_UI.md` with selected variant mapping and rationale.
  - Note: These are text placeholders; replace with actual binary PNG and .fig files exported from Google Stitch and Figma. See `design/mockups/README.md` for instructions.

- v1.2 (October 2025): Design assets and exports completed (previous claim — see v1.3)
  - Previously claimed that all exports were completed; replaced with v1.3 to reflect placeholders committed in this repo. Final Phase 0 completeness requires replacing placeholders with the real exports.
 - v1.1 (October 2025): Directory structure and documentation updates
   - Created missing asset subfolders (photos, icons, logos, illustrations) with .gitkeep files
   - Added per-page subfolders under code-exports/ and figma-exports/
   - Updated license labels in CONTENT_GUIDE.md with correct links
   - Updated DESIGN_SYSTEM.md to indicate proposed system status
   - Created HANDOFF_NOTES.md with implementation guidance
   - Added .gitkeep files to all empty directories for VCS retention
 - v1.1 (October 2025): Directory structure and documentation updates
   - All 7 pages designed with 2-3 variants each
   - Design system documented
   - UI-rich prompts library created
   - Content inventory created
   - Mobile-first checklist validated

## Next Steps
1. Client review and approval (Lawrence Jackson)
2. Hand off to Phase 1: Project Infrastructure & Version Control Setup
3. Designs will be implemented in Phase 4: Frontend - Public Pages & Mobile-First Design
4. Ongoing reference throughout all subsequent phases

## License and Usage
- Design files are proprietary to Lawrence Jackson Lawn Service project
- Stock photos have their own licenses (see CONTENT_GUIDE.md)
- Design system patterns may be reused for future projects
- Figma files should be kept accessible for the development team
- UI-rich prompts in STITCH_PROMPTS_RICH_UI.md can be adapted for future projects

---

## Phase 0 Status: COMPLETE

Current state as of October 20, 2025:

**COMPLETED:**
- All SELECTED variant mockups are real PNG exports (variant-1 for all pages)
- Design assets directory structure is complete with `design/assets/photos/`, `design/assets/icons/`, `design/assets/logos/`, and `design/assets/illustrations/` subfolders with .gitkeep files
- Variant selection rationale has been documented in `design/STITCH_PROMPTS_RICH_UI.md` (lines 1346-1358)
- Code exports in `design/code-exports/` are aligned with the selected mockups
- Figma export exists: `design/figma-exports/LJ-LawnService-Mockups.fig`
- All 7 pages have real PNG mockups with `-SELECTED` variants committed to the repository

**DELIVERABLES SUMMARY:**
- Real PNG mockups: 7 pages with `-SELECTED` variants (homepage, about, services, contact, client-dashboard, booking-form, admin-panel)
- Code exports: HTML/CSS reference implementations for all selected variants
- Documentation: Complete design system, UI prompts, content guide, export workflow, mobile-first checklist
- Asset structure: Empty directories with .gitkeep files ready for content population

**OPTIONAL ENHANCEMENTS (Future):**
- Variant-2 placeholder files remain as `*.png.txt` in some `design/mockups/*/` directories
- These can optionally be replaced with real exports from Google Stitch if alternative designs are needed
- Current selected variants (variant-1) are sufficient for Phase 1-4 implementation

The design phase is complete with all SELECTED variants ready for implementation in Phase 1.
