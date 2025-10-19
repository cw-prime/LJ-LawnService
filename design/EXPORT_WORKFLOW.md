# Google Stitch Export Workflow

## Prerequisites
- Google account with access to stitch.withgoogle.com
- Figma account (free tier sufficient) for receiving Stitch exports
- Local folder structure created (mockups/, figma-exports/, code-exports/, assets/)
- Stock photo sources bookmarked (Unsplash, Pexels, Pixabay)

## Step 1: Prepare Prompt Library
- Review `STITCH_PROMPTS_RICH_UI.md` for pre-written prompts
- Customize prompts with specific business details (Lawrence Jackson, St. Louis, 314-258-3229)
- Prepare refinement prompts for common adjustments (accessibility, mobile optimization)

## Step 2: Generate Homepage Mockups
1. Navigate to stitch.withgoogle.com and sign in
2. Ensure you're in **Standard mode** (required for Figma export)
3. Paste the homepage initial prompt from `STITCH_PROMPTS_RICH_UI.md`
4. Wait for generation (typically 30-60 seconds)
5. Review the generated design for:
   - Mobile-first layout (check mobile preview)
   - Touch target sizes (buttons should be 44×44px minimum)
   - Color contrast (text should be readable)
   - Content hierarchy (most important elements prominent)
   - CTA visibility (phone number and quote button)
6. If satisfied, proceed to export; if not, use refinement prompts
7. Generate 2-3 variants by requesting "Generate another variant with [specific change]"

## Step 3: Export Homepage Designs

### Figma Export:
1. In Stitch, click the "Paste to Figma" button (only available in Standard mode)
2. Open Figma and create a new file named "LJ-LawnService-Mockups"
3. Paste the design (Cmd/Ctrl+V)
4. Rename the frame to "Homepage-Variant-1"
5. Repeat for each variant
6. Save Figma file and export as .fig file to `design/figma-exports/homepage.fig`
7. Also export PNG screenshots (2x resolution) to `design/mockups/01-homepage/homepage-variant-1.png`

### Code Export:
1. In Stitch, click "View Code" or "Export Code"
2. Copy the HTML code
3. Save to `design/code-exports/01-homepage/homepage-variant-1.html`
4. Copy the CSS code (if separate)
5. Save to `design/code-exports/01-homepage/homepage-variant-1.css`
6. Note any external dependencies (Google Fonts, Tailwind CDN) in a `dependencies.txt` file
7. Repeat for each variant

### Asset Extraction:
1. Identify all images used in the design
2. If Stitch used external URLs, download images to `design/assets/photos/`
3. Rename with descriptive names (e.g., `hero-lawn-care-professional.jpg`)
4. Document in `CONTENT_GUIDE.md` with source and license info
5. Extract any icons or logos to `design/assets/icons/`

## Step 4: Repeat for All Pages
Follow Steps 2-3 for each remaining page:
- About page (02-about)
- Services page (03-services)
- Contact page (04-contact)
- Client Dashboard (05-client-dashboard)
- Booking Form (06-booking-form)
- Admin Panel (07-admin-panel)

## Step 5: Select Final Variants
1. Review all variants for each page
2. Evaluate based on:
   - Mobile usability (thumb-friendly, clear hierarchy)
   - Brand consistency across pages
   - Accessibility (contrast, touch targets, readability)
   - Content capacity (enough space for real content)
   - Development feasibility (complexity of implementation)
3. Mark selected variants in folder names: `homepage-variant-2-SELECTED.png`
4. Document selection rationale in `STITCH_PROMPTS_RICH_UI.md`

## Step 6: Extract Design System
1. Open selected variants in Figma
2. Use Figma's inspect panel to extract:
   - Color values (hex codes) from all UI elements
   - Font families, sizes, weights, line heights
   - Spacing values (margins, padding) using Figma's measurement tool
   - Border radius values
   - Shadow values
3. Identify repeated patterns:
   - Button styles (primary, secondary, text)
   - Form input styles
   - Card styles
   - Navigation patterns
4. Document all findings in `DESIGN_SYSTEM.md` following the template structure
5. Create a color palette swatch and typography specimen in Figma for reference

## Step 7: Organize and Document Assets
1. Ensure all stock photos are downloaded and organized in `design/assets/photos/`
2. Create subfolders: `heroes/`, `services/`, `testimonials/`, `team/`, `gallery/`
3. Optimize images:
   - Resize to appropriate dimensions (hero: 1920×1080, cards: 800×600)
   - Compress using tools like TinyPNG or ImageOptim
   - Convert to WebP format for web use (keep originals)
4. Document each image in `CONTENT_GUIDE.md`
5. Create an `assets-inventory.csv` with columns: filename, source, license, dimensions, usage

## Step 8: Create Design System Artifacts
1. In Figma, create a "Design System" page
2. Build component library:
   - Create button components (primary, secondary, text) with variants
   - Create form input components with states (default, focus, error, disabled)
   - Create card components
   - Create navigation components
3. Create a color palette frame with all colors and their hex codes
4. Create a typography frame showing all text styles with labels
5. Create a spacing guide showing the spacing scale
6. Export this design system page as PDF to `design/design-system-reference.pdf`

## Step 9: Quality Assurance Review
Before finalizing Phase 0, verify:
- [ ] All 7 pages have mockups generated and exported
- [ ] Each page has 2-3 variants documented
- [ ] Final variants are clearly marked
- [ ] Figma exports are saved and organized
- [ ] HTML/CSS code exports are saved and organized
- [ ] All stock photos are downloaded, optimized, and documented
- [ ] `DESIGN_SYSTEM.md` is complete with all sections filled
- [ ] `STITCH_PROMPTS_RICH_UI.md` documents all prompts used
- [ ] `CONTENT_GUIDE.md` inventories all content and assets
- [ ] Mobile-first approach is evident in all designs
- [ ] Accessibility standards are met (contrast, touch targets)
- [ ] Phone number (314-258-3229) is prominent on relevant pages
- [ ] St. Louis local branding is present
- [ ] Design consistency across all pages

## Step 10: Handoff Preparation
1. Create a `design/HANDOFF_NOTES.md` file summarizing:
   - Design decisions and rationale
   - Known limitations or areas needing developer input
   - Responsive behavior notes for complex components
   - Animation/interaction intentions not fully captured in static mockups
   - Priority order for implementation (suggest: public pages first, then client portal, then admin)
2. Zip the entire `design/` folder for backup
3. Prepare a presentation or walkthrough document for stakeholder review (Lawrence Jackson)
4. Schedule design review meeting before Phase 1 begins

## Troubleshooting Common Issues

### Issue: Figma export button not available
- Solution: Ensure you're in Standard mode, not Experimental mode. Switch modes in Stitch settings.

### Issue: Generated design doesn't match prompt
- Solution: Use more specific language in prompts. Include exact dimensions, specific color names, and reference examples.

### Issue: Mobile design looks cramped
- Solution: Request "increase spacing between sections" and "use larger touch targets (minimum 44×44px)"

### Issue: Colors don't meet accessibility contrast
- Solution: Use refinement prompt: "Adjust text colors to meet WCAG AA contrast ratio of 4.5:1 against backgrounds"

### Issue: Too many design elements for simple implementation
- Solution: Request "simplify design for easier HTML/CSS implementation" or manually simplify in Figma after export

### Issue: Stock photos look generic
- Solution: Document this in handoff notes. Plan to replace with Lawrence's actual job photos during content population phase.

## Time Estimates
- Homepage generation and export: 1-2 hours
- Each additional page: 45-60 minutes
- Design system extraction: 2-3 hours
- Asset organization and documentation: 2-3 hours
- Quality review and handoff prep: 1-2 hours
- **Total Phase 0 estimate: 12-16 hours**

## Next Steps After Phase 0
Once Phase 0 is complete:
1. Present designs to Lawrence Jackson for approval
2. Gather feedback and make any necessary revisions
3. Hand off design artifacts to Phase 1 team (Project Infrastructure)
4. Design system will be referenced heavily in Phase 4 (Frontend Implementation)
5. Keep Figma file accessible for ongoing reference and minor adjustments during development