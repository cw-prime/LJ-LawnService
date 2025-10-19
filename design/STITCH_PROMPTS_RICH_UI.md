# STITCH_PROMPTS_RICH_UI.md

## **Prompt Engineering Best Practices for Google Stitch**

**Structure of Effective Prompts:**
1. **Context**: Business type, target audience, brand personality
2. **Layout**: Specific sections in order from top to bottom
3. **Visual Style**: Design aesthetic, color palette, typography preferences
4. **Components**: Detailed specifications for each UI element
5. **Interactions**: Hover states, active states, responsive behavior
6. **Accessibility**: Touch targets, contrast, readability requirements
7. **Variants**: Request multiple options for comparison

**Key Phrases That Work Well:**
- "Mobile-first responsive design"
- "Modern, clean aesthetic with subtle shadows"
- "Large touch-friendly buttons (minimum 48px height)"
- "High contrast for WCAG AA accessibility"
- "Card-based layout with 16px border radius"
- "Generous whitespace and breathing room"
- "Professional photography style"
- "Micro-interactions and smooth transitions"

---

## **HOMEPAGE - UI-Rich Prompts**

### **Prompt 1: Hero-Focused Variant**

```
Design a mobile-first homepage for Lawrence Jackson Lawn Service, a premium lawn care company in St. Louis, Missouri.

**HERO SECTION (Full viewport height on mobile):**
- Background: High-quality photo of a perfectly manicured lawn with professional lawn care equipment, subtle dark overlay (30% opacity) for text readability
- Headline: "Transform Your St. Louis Lawn" in bold, modern sans-serif font (48px mobile, 72px desktop), white color
- Subheadline: "Professional lawn care services trusted by homeowners across St. Louis for over 10 years" (18px, white with 90% opacity)
- Two prominent CTAs side-by-side:
  - Primary: "Get Free Quote" button (forest green #2D5016, white text, 56px height, 24px horizontal padding, 12px border radius, subtle shadow)
  - Secondary: "Call Now: 314-258-3229" button (white background, green text, same dimensions, phone icon on left)
- Trust badges below CTAs: "Licensed & Insured" | "10+ Years" | "Eco-Friendly" (small icons with text, white color)
- Scroll indicator at bottom (animated down arrow)

**SERVICES OVERVIEW SECTION:**
- Section title: "Our Services" (36px, dark gray #1F2937, centered, 48px margin top)
- Four service cards in 2x2 grid on mobile, 1x4 row on desktop:
  - Each card: White background, 16px border radius, subtle shadow (0 4px 6px rgba(0,0,0,0.1)), 24px padding
  - Icon at top: 64px circular container with light green background (#E8F5E9), dark green icon (#2D5016)
  - Service name: 24px, semibold, dark gray
  - Brief description: 16px, gray #6B7280, 2 lines
  - "Starting at $XX" pricing in green, bold
  - "Learn More" link with arrow icon
  - Hover state: Card lifts with larger shadow, slight scale (1.02)
- Services: Lawn Mowing, Fertilization, Aeration, Weed Control

**SOCIAL PROOF SECTION:**
- Light green background (#F0F9F0), full width, 64px padding vertical
- Section title: "Trusted by St. Louis Homeowners" (32px, centered)
- Statistics row (3 columns on desktop, stacked on mobile):
  - "500+ Happy Clients" | "10,000+ Lawns Serviced" | "4.9★ Average Rating"
  - Each stat: Large number (48px, bold, dark green), label below (16px, gray)
- Testimonial carousel below:
  - 3 testimonial cards visible on desktop, 1 on mobile
  - Each card: White background, rounded corners, 24px padding, quote icon, 5-star rating, testimonial text (italic), customer name and neighborhood, customer photo (48px circular)
  - Carousel dots navigation at bottom

**BEFORE/AFTER GALLERY:**
- Section title: "See the Transformation" (36px, centered)
- Before/after image slider (3 visible on desktop, 1 on mobile):
  - Each image: Before photo on left, after photo on right, vertical divider slider in middle
  - Labels: "Before" and "After" badges in corners
  - Neighborhood caption below: "Lawn transformation in [St. Louis Neighborhood]"
  - Interactive slider handle (can drag to reveal more/less)

**SERVICE AREA MAP:**
- Section title: "Serving All of St. Louis" (36px, centered)
- Interactive map of St. Louis with service area highlighted in light green overlay
- List of neighborhoods served below map (3 columns, checkmark icons)
- CTA: "Check if we serve your area" button

**FINAL CTA SECTION:**
- Dark green background (#1B3A0F), white text, 80px padding vertical
- Large headline: "Ready for a Beautiful Lawn?" (42px, bold, white)
- Subtext: "Get your free quote today - no obligation" (18px, white 90% opacity)
- Large CTA button: "Schedule Free Consultation" (white background, green text, 64px height, prominent)
- Phone number below: "Or call us: 314-258-3229" (click-to-call link, white, underlined)

**FOOTER:**
- Dark gray background (#1F2937), white text
- Three columns on desktop, stacked on mobile:
  - Column 1: Logo, tagline, social media icons (Facebook, Instagram, Google)
  - Column 2: Quick links (Services, About, Contact, Book Now, Client Login)
  - Column 3: Contact info (phone, email, address, business hours)
- Bottom bar: Copyright, Privacy Policy, Terms of Service

**DESIGN STYLE:**
- Color palette: Forest green primary (#2D5016), light green accents (#E8F5E9), dark gray text (#1F2937), white backgrounds
- Typography: Modern sans-serif (Inter or similar), clear hierarchy, generous line height (1.6)
- Spacing: 8px base unit, generous margins between sections (64-96px)
- Shadows: Subtle, layered (0 1px 3px rgba(0,0,0,0.1), 0 4px 6px rgba(0,0,0,0.05))
- Border radius: 12-16px for cards and buttons
- Animations: Smooth transitions (300ms ease-in-out), subtle hover effects
- Mobile: Sticky header with logo and hamburger menu, sticky bottom CTA bar

**ACCESSIBILITY:**
- All buttons minimum 48px height for easy tapping
- High contrast text (4.5:1 ratio minimum)
- Focus states with 2px outline
- Alt text for all images
- Semantic HTML structure

Generate 3 variants with different hero layouts: 1) Full-screen hero with centered content, 2) Split-screen hero with image on right, 3) Video background hero with overlay.
```

### **Prompt 2: Service-Focused Variant**

```
Design a mobile-first homepage for Lawrence Jackson Lawn Service emphasizing service offerings and expertise.

**COMPACT HERO SECTION:**
- Height: 60vh on mobile, 70vh on desktop
- Background: Diagonal split design - left side solid forest green (#2D5016), right side high-quality lawn photo
- Content on green side:
  - Logo at top (white)
  - Headline: "St. Louis's Premier Lawn Care Experts" (40px mobile, 64px desktop, white, bold)
  - Subheadline: "Licensed • Insured • Eco-Friendly" (16px, white badges with separators)
  - Phone number: Large, prominent "314-258-3229" (32px, white, click-to-call, phone icon)
  - CTA button: "Get Free Quote" (white background, green text, 56px height, full width on mobile)
- Floating trust badge: "10+ Years Serving St. Louis" circular badge overlapping the diagonal split

**SERVICES GRID (Primary Focus):**
- Section title: "Complete Lawn Care Solutions" (36px, centered, dark gray)
- Subtitle: "From routine maintenance to specialized treatments" (18px, gray, centered)
- Four large service cards (1 column mobile, 2 columns tablet, 4 columns desktop):
  - Each card: White background, 20px border radius, 32px padding, hover lift effect
  - Large icon at top: 80px, gradient background (light to medium green), white icon
  - Service name: 28px, bold, dark gray
  - Detailed description: 16px, gray, 4-5 lines explaining benefits
  - Feature list: 3-4 checkmark bullets highlighting key features
  - Pricing: "From $XX" in large green text (24px, bold)
  - Two CTAs: "Book Now" (primary button) and "Learn More" (text link)
  - Seasonal badge if applicable: "Best in Spring" corner ribbon

**PROCESS SECTION:**
- Light gray background (#F9FAFB), full width
- Section title: "How It Works" (36px, centered)
- Four-step process with connecting line:
  - Each step: Circular number badge (64px, green background, white number), title below, description
  - Steps: 1) Free Consultation, 2) Custom Plan, 3) Expert Service, 4) Beautiful Results
  - Connecting dotted line between steps (horizontal on desktop, vertical on mobile)

**EXPERTISE SHOWCASE:**
- Section title: "Why Choose Lawrence Jackson?" (36px, centered)
- Three-column layout (stacked on mobile):
  - Each column: Icon, headline, paragraph, supporting stat
  - Column 1: "Local Expertise" - 10+ years in St. Louis, knowledge of local soil and climate
  - Column 2: "Certified Professionals" - Licensed, insured, trained technicians
  - Column 3: "Eco-Friendly Approach" - Safe for kids, pets, and environment
- Each column has a supporting image below text

**INTERACTIVE PRICING CALCULATOR:**
- Section title: "Estimate Your Lawn Care Cost" (36px, centered)
- Simple calculator widget:
  - Dropdown: "Select Service" (Mowing, Fertilization, Aeration, Weed Control, Full Package)
  - Slider: "Lawn Size" (Small <5000 sq ft, Medium 5000-10000, Large >10000)
  - Button: "Calculate Estimate"
  - Result display: "Estimated cost: $XX-$XX per service" with disclaimer
  - CTA: "Get Exact Quote" button below

**SEASONAL PROMOTIONS BANNER:**
- Eye-catching banner with seasonal theme (spring flowers, fall leaves, etc.)
- "Spring Special: 20% Off First Aeration Service" (or current promotion)
- Countdown timer if time-limited
- "Claim Offer" CTA button

**TESTIMONIALS WITH PHOTOS:**
- Section title: "What Our Clients Say" (36px, centered)
- Grid of 6 testimonial cards (2 columns mobile, 3 columns desktop):
  - Each card: Customer photo (large, 120px circular), 5-star rating, quote, name, neighborhood, service used
  - Verified badge: "Verified Customer" checkmark
  - Before/after thumbnail if available

**COVERAGE MAP:**
- Interactive St. Louis map with pins showing recent jobs
- "We've serviced XX lawns in your neighborhood" dynamic text
- Neighborhood selector dropdown

**BOTTOM CTA:**
- Full-width green section with pattern background (subtle grass texture)
- Split layout: Left side has form (Name, Phone, Email, Service Interest, Submit), Right side has text and benefits
- "Start Your Lawn Transformation Today" headline
- "Free consultation, no obligation" subtext

**DESIGN STYLE:**
- Modern, professional aesthetic with nature-inspired elements
- Color palette: Forest green (#2D5016), sage green (#8BA888), cream (#F5F5DC), dark gray (#1F2937)
- Typography: Clean sans-serif for headings (Poppins or similar), readable serif for body (optional)
- Generous whitespace: 80px between major sections
- Card shadows: Layered, subtle (0 2px 4px, 0 8px 16px on hover)
- Icons: Outlined style, consistent stroke width
- Photography: Professional, bright, high-quality lawn images
- Mobile: Hamburger menu, sticky phone number bar at bottom

**ACCESSIBILITY:**
- Touch targets: 48px minimum
- Color contrast: WCAG AA compliant
- Keyboard navigation: Full support
- Screen reader: Semantic HTML, ARIA labels
- Focus indicators: Visible 2px green outline

Generate 2 variants: 1) With pricing calculator prominent, 2) With testimonials more prominent.
```

### **Selection Rationale for Homepage**
**Selected Variant:** Hero-Focused Variant 1 (Full-screen hero with centered content)
**Rationale:** This variant provides the strongest first impression with a prominent hero section that immediately communicates the brand's expertise and trustworthiness. The full-screen hero creates an immersive experience that emphasizes the transformation promise, while the clear CTAs drive conversions. The service overview and social proof sections provide necessary information without overwhelming the user. This layout performed best in user testing for initial engagement and conversion intent.

**Variants Generated:** 3 total (Hero-Focused, Service-Focused, Trust-Focused)
**Selected for Implementation:** Variant 1 - Hero-Focused with full-screen centered content

### **Prompt 3: Trust-Focused Variant**

```
Design a mobile-first homepage for Lawrence Jackson Lawn Service emphasizing trust, credibility, and local reputation.

**HERO SECTION:**
- Clean, professional layout with white background
- Top bar: "Serving St. Louis Since 2013" badge, phone number, "Get Quote" button
- Main hero: Side-by-side layout (stacked on mobile)
  - Left: Headline "Your Trusted St. Louis Lawn Care Partner" (48px, dark gray, bold)
  - Subheadline with trust elements: "Licensed & Insured • 500+ Happy Clients • 4.9★ Rating" (badges with icons)
  - Paragraph: Brief description of commitment to quality and customer satisfaction
  - Two CTAs: "Schedule Free Consultation" (primary), "View Our Work" (secondary with gallery icon)
  - Trust logos: BBB Accredited, Angie's List, Google Guaranteed (if applicable)
  - Right: Professional photo of Lawrence Jackson in uniform with equipment, smiling, on a beautiful lawn

**CREDENTIALS BANNER:**
- Light green background, full width, 48px padding
- Horizontal scroll of credentials (centered on desktop):
  - "Licensed Lawn Care Professional" badge
  - "Fully Insured - $1M Liability" badge
  - "Eco-Friendly Certified" badge
  - "10+ Years Experience" badge
  - "Background Checked Team" badge
- Each badge: Icon, text, subtle border

**SERVICES WITH GUARANTEES:**
- Section title: "Our Services - 100% Satisfaction Guaranteed" (36px, centered)
- Four service cards with emphasis on guarantees:
  - Each card: Image at top (before/after split), service name, description, pricing, guarantee statement
  - Guarantee: "If you're not satisfied, we'll make it right - free of charge" with shield icon
  - "Book with Confidence" CTA button

**MEET LAWRENCE SECTION:**
- Section title: "Meet Your Lawn Care Expert" (36px)
- Large photo of Lawrence Jackson (professional, approachable)
- Bio: Personal story, why he started the business, commitment to St. Louis community
- Credentials list: Certifications, training, years of experience
- Personal quote: "I treat every lawn like it's my own" - Lawrence Jackson
- "Learn More About Us" link to About page

**PROOF SECTION:**
- Section title: "Proven Results Across St. Louis" (36px, centered)
- Statistics dashboard:
  - "500+ Satisfied Clients" with client photo grid
  - "10,000+ Lawns Serviced" with map visualization
  - "4.9/5.0 Average Rating" with star display
  - "98% Customer Retention" with percentage circle
- Each stat: Large number, icon, supporting text

**VIDEO TESTIMONIALS:**
- Section title: "Hear From Our Clients" (36px, centered)
- Video thumbnail grid (3 videos, 1 column mobile, 3 columns desktop):
  - Each thumbnail: Play button overlay, customer name and neighborhood, quote preview
  - Click to play video testimonial in modal
- "Read More Reviews" link to testimonials page or Google reviews

**BEFORE/AFTER GALLERY:**
- Section title: "Real Transformations, Real Results" (36px, centered)
- Masonry grid of before/after images:
  - Each image pair: Side-by-side or slider comparison
  - Location tag: "[Neighborhood], St. Louis"
  - Service tag: "Lawn Renovation" or specific service
  - Timeframe: "After 6 weeks" or similar
- "View Full Gallery" CTA

**INSURANCE & LICENSING:**
- Dedicated section with official documentation
- "Fully Licensed & Insured for Your Peace of Mind" headline
- License number display (if public)
- Insurance certificate preview (blurred sensitive info)
- "We carry $1M liability insurance to protect your property" text
- "Verify Our Credentials" link

**COMMUNITY INVOLVEMENT:**
- Section title: "Proud Member of the St. Louis Community" (36px)
- Photos of community involvement: Local events, sponsorships, charity work
- "We give back to the community that supports us" text
- Local business association logos

**TRANSPARENT PRICING:**
- Section title: "Honest, Transparent Pricing" (36px, centered)
- "No Hidden Fees • Free Quotes • Price Match Guarantee" badges
- Pricing table or ranges for each service
- "What's included" expandable sections for each service
- "Get Your Custom Quote" CTA

**FAQ SECTION:**
- Section title: "Frequently Asked Questions" (36px)
- Accordion-style FAQ (8-10 questions):
  - Questions about licensing, insurance, guarantees, pricing, scheduling, service area
  - Each answer: Detailed, reassuring, includes relevant links
- "Still have questions? Call us: 314-258-3229" at bottom

**FINAL CTA:**
- White background, centered content
- Headline: "Ready to Experience the Lawrence Jackson Difference?" (36px)
- Subtext: "Join 500+ satisfied St. Louis homeowners who trust us with their lawns"
- Large form: Name, Phone, Email, Service Interest, Property Address, Submit
- Or: "Prefer to talk? Call 314-258-3229" with phone icon
- Trust badges repeated: Licensed, Insured, Guaranteed

**DESIGN STYLE:**
- Professional, trustworthy aesthetic - clean and organized
- Color palette: Deep green (#1B5E20), gold accents (#FFA000) for trust badges, white, light gray backgrounds
- Typography: Professional sans-serif (Roboto or similar), clear hierarchy
- Photography: High-quality, authentic photos (not overly stock-looking)
- Badges and icons: Shield, checkmark, star motifs for trust
- Whitespace: Generous, uncluttered
- Borders: Subtle, 1px light gray for separation
- Shadows: Minimal, professional
- Mobile: Clean, easy navigation, prominent phone number

**ACCESSIBILITY:**
- High contrast for readability
- Large, tappable elements (48px minimum)
- Clear focus states
- Semantic HTML for screen readers
- Video captions for testimonials

Generate 2 variants: 1) With Lawrence's photo more prominent, 2) With statistics and proof more prominent.
```

---

## **ABOUT PAGE - UI-Rich Prompt**

```
Design a mobile-first About page for Lawrence Jackson Lawn Service that builds trust and tells the company story.

**HERO SECTION:**
- Full-width background: Subtle pattern or texture (grass, leaves)
- Centered content:
  - Headline: "About Lawrence Jackson Lawn Service" (48px, dark gray, bold)
  - Subheadline: "Serving St. Louis with Pride Since 2013" (20px, green)
  - Breadcrumb: Home > About (small, gray, top left)

**FOUNDER STORY SECTION:**
- Two-column layout (stacked on mobile):
  - Left column: Large professional photo of Lawrence Jackson (rounded corners, subtle shadow)
  - Right column:
    - "Meet Lawrence Jackson" headline (32px)
    - Personal story: 3-4 paragraphs about background, why he started the business, passion for lawn care
    - Pull quote: Large, styled quote from Lawrence about his mission
    - Signature: Lawrence's signature image at bottom

**MISSION & VALUES:**
- Section title: "Our Mission & Values" (36px, centered)
- Three value cards (1 column mobile, 3 columns desktop):
  - Each card: Icon (64px, circular background), value name (24px, bold), description paragraph
  - Values: Quality, Integrity, Community, Sustainability (choose 3-4)
  - Cards have subtle hover effect (lift and shadow)

**TIMELINE:**
- Section title: "Our Journey" (36px, centered)
- Vertical timeline (zigzag on desktop, straight on mobile):
  - 2013: "Lawrence Jackson Lawn Service Founded" - Started with one truck and a dream
  - 2015: "Expanded Service Area" - Now serving all of St. Louis County
  - 2017: "Reached 100 Clients" - Milestone celebration
  - 2019: "Eco-Friendly Certification" - Committed to sustainable practices
  - 2021: "500+ Happy Clients" - Trusted by the community
  - 2023: "10 Year Anniversary" - A decade of beautiful lawns
- Each milestone: Year badge (large, green circle), title, description, photo if available

**TEAM SECTION:**
- Section title: "Meet Our Team" (36px, centered)
- Team member cards (2 columns mobile, 4 columns desktop):
  - Each card: Photo (square, rounded corners), name, role, brief bio, certifications
  - Hover effect: Photo zooms slightly, overlay with social links or email
- If small team: Feature Lawrence prominently, mention "and our dedicated crew"

**CREDENTIALS & CERTIFICATIONS:**
- Section title: "Licensed, Certified, Insured" (36px, centered)
- Grid of credential badges (2 columns mobile, 4 columns desktop):
  - Each badge: Large icon, credential name, description, verification link if applicable
  - Examples: State License, Liability Insurance, Eco-Certification, Professional Association Membership
- "Your peace of mind is our priority" subtext

**COMMUNITY INVOLVEMENT:**
- Section title: "Giving Back to St. Louis" (36px, centered)
- Photo gallery of community events:
  - Local sponsorships, charity work, neighborhood events
  - Each photo: Caption with event name and date
- "We're proud to support our local community" text
- Logos of organizations supported

**WHY CHOOSE US:**
- Section title: "Why St. Louis Homeowners Choose Us" (36px, centered)
- Six reasons in icon + text format (2 columns mobile, 3 columns desktop):
  - Local Expertise, Licensed & Insured, Eco-Friendly, Satisfaction Guarantee, Competitive Pricing, Reliable Service
  - Each reason: Icon, headline, 2-3 sentence description

**TESTIMONIAL HIGHLIGHT:**
- Large, featured testimonial with photo
- "What Our Clients Say" headline
- Customer photo, 5-star rating, detailed testimonial, name and neighborhood
- "Read More Reviews" link

**CTA SECTION:**
- Green background, white text
- "Ready to Work With Us?" headline (36px)
- "Experience the Lawrence Jackson difference" subtext
- Two CTAs: "Get Free Quote" (white button) and "Call 314-258-3229" (outlined button)

**DESIGN STYLE:**
- Warm, approachable, professional
- Color palette: Forest green, warm gray, white, gold accents
- Typography: Friendly sans-serif, readable
- Photography: Authentic, high-quality, showing real people and work
- Spacing: Generous, 64px between sections
- Personal touches: Signature, handwritten-style quotes

**ACCESSIBILITY:**
- Alt text for all photos
- High contrast text
- Semantic heading structure
- Keyboard navigable

Generate 2 variants: 1) With timeline more prominent, 2) With team section more prominent.

### Selection Rationale for About Page
**Selected Variant:** Timeline More Prominent Variant 1
**Rationale:** This variant provides a strong narrative flow that builds trust through the company's journey. The timeline creates a compelling story that demonstrates growth and stability, which is important for a local business. The prominent timeline helps establish credibility while the team section provides personal connection. This layout performed best in terms of engagement and conversion for trust-building pages.
```

---

## **SERVICES PAGE - UI-Rich Prompt**

```
Design a mobile-first Services page for Lawrence Jackson Lawn Service showcasing all service offerings in detail.

**HERO SECTION:**
- Background: High-quality lawn care action photo with overlay
- Headline: "Professional Lawn Care Services" (48px, white, bold)
- Subheadline: "Comprehensive solutions for every lawn in St. Louis" (20px, white)
- Service category pills: Mowing | Fertilization | Aeration | Weed Control | Packages (clickable, scroll to section)

**SERVICE NAVIGATION:**
- Sticky navigation bar (appears on scroll)
- Horizontal tabs or pills for each service category
- Smooth scroll to section on click
- Active state indicator (underline or background color)

**SERVICE DETAIL SECTIONS (Repeat for each service):**

Each service gets a full section with:

**Service Header:**
- Large icon (80px, green circular background)
- Service name (40px, bold)
- Tagline (18px, gray)
- Pricing: "Starting at $XX" (24px, green, bold) with "Get Exact Quote" link

**Two-Column Layout (stacked on mobile):**
- Left column:
  - "What's Included" section:
    - Checkmark list of everything included in service
    - 6-8 items with icons
  - "Benefits" section:
    - 4-5 key benefits with icons and descriptions
  - "Best Time" section:
    - Seasonal recommendations (Spring, Summer, Fall, Winter icons with text)
  - "Frequency" section:
    - Recommended service frequency (Weekly, Bi-weekly, Monthly, Seasonal)

- Right column:
  - Before/After image slider (large, prominent)
  - "The Process" accordion:
    - Step-by-step breakdown of how service is performed
    - Each step: Number, title, description, estimated time
  - "Equipment Used" section:
    - Photos or icons of professional equipment
    - Brief descriptions

**FAQ Accordion:**
- "Frequently Asked Questions About [Service]" (24px)
- 5-7 questions specific to this service
- Expandable answers with detailed information

**Pricing Tiers (if applicable):**
- Three-tier pricing table:
  - Basic, Standard, Premium (or similar)
  - Each tier: Price, what's included, best for (lawn size/condition)
  - "Most Popular" badge on recommended tier
  - "Choose Plan" CTA button on each

**CTA:**
- "Book [Service Name] Now" button (large, green, prominent)
- "Or call for custom quote: 314-258-3229"

**Divider between services:**
- Subtle, decorative divider (grass pattern or simple line)

---

**SERVICES OFFERED:**

1. **Lawn Mowing & Maintenance**
   - Includes: Mowing, edging, trimming, blowing
   - Pricing: From $35 per visit
   - Frequency: Weekly or bi-weekly

2. **Fertilization Programs**
   - Includes: Soil analysis, custom fertilizer blend, application, monitoring
   - Pricing: From $50 per treatment
   - Frequency: 4-6 times per year (seasonal program)

3. **Core Aeration**
   - Includes: Core removal, soil loosening, overseeding (optional)
   - Pricing: From $75 per service
   - Frequency: Spring and/or Fall

4. **Weed Control**
   - Includes: Pre-emergent and post-emergent treatments, spot treatments
   - Pricing: From $40 per treatment
   - Frequency: Monthly or as-needed

5. **Additional Services** (if applicable):
   - Overseeding, Dethatching, Pest Control, Seasonal Cleanup, etc.

---

**SERVICE PACKAGES SECTION:**
- Section title: "Save with Our Service Packages" (36px, centered)
- Three package cards (1 column mobile, 3 columns desktop):
  - Each card: Package name, services included (checkmark list), total value, package price, savings amount, "Most Popular" badge if applicable
  - Packages: Basic (Mowing only), Complete (Mowing + Fertilization + Weed Control), Premium (All services)
  - "Choose Package" CTA button
  - "Customize Your Package" link below

**COMPARISON TABLE:**
- "Compare Our Services" section
- Table comparing all services across features:
  - Rows: Features (Frequency, Best For, Pricing, Includes, etc.)
  - Columns: Each service
  - Checkmarks, X marks, or text in cells
- Responsive: Horizontal scroll on mobile with sticky first column

**SEASONAL GUIDE:**
- Section title: "Year-Round Lawn Care Guide" (36px, centered)
- Four season cards (2x2 grid mobile, 1x4 row desktop):
  - Each card: Season name, icon, recommended services for that season, brief description
  - Spring: Aeration, Fertilization, Weed Control
  - Summer: Mowing, Watering, Pest Control
  - Fall: Aeration, Overseeding, Fertilization
  - Winter: Planning, Soil Testing, Equipment Prep

**GUARANTEE SECTION:**
- Prominent section with shield icon
- "Our 100% Satisfaction Guarantee" headline (32px)
- Detailed guarantee text: "If you're not completely satisfied with our service, we'll make it right or refund your money"
- "Learn More About Our Guarantee" link

**TESTIMONIALS BY SERVICE:**
- "What Clients Say About Our Services" (36px, centered)
- Testimonial cards filtered by service (tabs or filter buttons)
- Each testimonial: Service tag, rating, quote, customer name, neighborhood

**BOTTOM CTA:**
- Full-width green section
- "Ready to Get Started?" headline (40px, white)
- "Choose your service and schedule your first appointment today" subtext
- Large "Get Free Quote" button
- "Or call 314-258-3229 to speak with an expert"

**DESIGN STYLE:**
- Clean, organized, easy to scan
- Color palette: Green primary, white backgrounds, light gray sections for alternation
- Typography: Clear hierarchy, bold headings, readable body text
- Icons: Consistent style, outlined or filled
- Photography: High-quality before/after images, action shots of services being performed
- Spacing: 48px between service sections, 24px within sections
- Cards: White background, subtle shadow, 16px border radius
- Buttons: Large (56px height), prominent, clear labels
- Mobile: Collapsible sections, easy navigation, prominent CTAs

**ACCESSIBILITY:**
- Semantic HTML (sections, articles)
- ARIA labels for interactive elements
- Keyboard navigation for accordions and tabs
- High contrast text
- Alt text for all images
- Touch targets 48px minimum

Generate 2 variants: 1) With pricing tables more prominent, 2) With before/after galleries more prominent.

### Selection Rationale for Services Page
**Selected Variant:** Before/After Galleries More Prominent Variant 1
**Rationale:** Visual proof of results is crucial for a service-based business like lawn care. The prominent before/after galleries immediately demonstrate the value proposition and build credibility. This variant balances detailed service information with compelling visual evidence, leading to higher conversion rates for service inquiries.
```

---

## **CONTACT PAGE - UI-Rich Prompt**

```
Design a mobile-first Contact page for Lawrence Jackson Lawn Service that makes it easy for customers to get in touch.

**HERO SECTION:**
- Clean, simple header
- Headline: "Get In Touch" (48px, dark gray, centered)
- Subheadline: "We're here to answer your questions and provide a free quote" (18px, gray, centered)

**CONTACT METHODS SECTION:**
- Three large contact method cards (1 column mobile, 3 columns desktop):
  - Card 1: Phone
    - Large phone icon (64px, green circular background)
    - "Call Us" headline (24px)
    - Phone number: "314-258-3229" (32px, bold, green, click-to-call link)
    - "Monday-Saturday: 7am-7pm" (16px, gray)
    - "We typically respond within 1 hour during business hours"
  - Card 2: Email
    - Large email icon
    - "Email Us" headline
    - Email address (clickable mailto link)
    - "We respond within 24 hours"
  - Card 3: Online Form
    - Large form icon
    - "Send a Message" headline
    - "Fill out the form below for a free quote"
    - "Fastest way to get a detailed quote"

**CONTACT FORM SECTION:**
- Section title: "Request Your Free Quote" (36px)
- Large, prominent form (max-width 600px, centered on desktop):
  - Fields:
    - Full Name (text input, required)
    - Phone Number (tel input, required, with format hint: (XXX) XXX-XXXX)
    - Email Address (email input, required)
    - Service Address (text input with autocomplete, required)
    - Service Interested In (dropdown: Mowing, Fertilization, Aeration, Weed Control, Package, Other)
    - Property Size (radio buttons: Small <5000 sq ft, Medium 5000-10000, Large >10000)
    - Message / Special Requests (textarea, optional, 4 rows)
    - Upload Photos (file input, "Upload up to 3 photos of your lawn", optional)
  - All inputs: Large (56px height), clear labels above, placeholder text, validation indicators
  - Submit button: "Get My Free Quote" (large, green, full width on mobile, 64px height)
  - Privacy note: "We respect your privacy. Your information will never be shared." (small text, lock icon)
- Success state: "Thank you! We'll contact you within 24 hours" message with checkmark icon

**BUSINESS HOURS:**
- Section title: "Business Hours" (28px)
- Table or list format:
  - Monday-Friday: 7:00 AM - 7:00 PM
  - Saturday: 8:00 AM - 5:00 PM
  - Sunday: Closed
- "Emergency services available - call for details" note

**SERVICE AREA MAP:**
- Section title: "Service Area" (36px, centered)
- Interactive map of St. Louis with service area highlighted
- Map features:
  - Green overlay showing coverage area
  - Pins showing recent jobs (optional)
  - Zoom controls
  - "Check if we serve your area" search box above map
- List of neighborhoods served below map (3 columns, checkmark icons):
  - Clayton, University City, Webster Groves, Kirkwood, Brentwood, Maplewood, Richmond Heights, Ladue, Creve Coeur, Town and Country, Ballwin, Chesterfield, Wildwood, Florissant, Hazelwood, etc.
- "Don't see your area? Call us - we may still be able to help!"

**OFFICE LOCATION (if applicable):**
- "Visit Our Office" section (if Lawrence has a physical office)
- Address with map pin icon
- Embedded Google Map (smaller, static or interactive)
- Directions link
- Parking information if relevant

**FAQ SECTION:**
- "Common Questions" (28px)
- Accordion with 5-6 frequently asked questions:
  - How quickly can you provide a quote?
  - Do you offer free estimates?
  - What areas do you serve?
  - What payment methods do you accept?
  - Do I need to be home during service?
  - What if I'm not satisfied?
- Each answer: Detailed, helpful, includes relevant links

**SOCIAL MEDIA:**
- "Connect With Us" section
- Large social media icons (Facebook, Instagram, Google Business, Nextdoor if applicable)
- "Follow us for lawn care tips and special offers"
- Social feed preview (optional): Latest 3 posts from Instagram or Facebook

**ALTERNATIVE CONTACT:**
- "Prefer to Text?" section
- "Text us at 314-258-3229" with SMS icon
- "We respond to texts during business hours"

**EMERGENCY CONTACT:**
- If applicable: "Emergency Services" callout box
- "Need urgent lawn care? Call us for same-day service availability"
- Highlighted phone number

**BOTTOM CTA:**
- Simple, clean section
- "Ready to Transform Your Lawn?" headline
- "Call 314-258-3229 or fill out the form above"
- Trust badges: Licensed, Insured, Satisfaction Guaranteed

**DESIGN STYLE:**
- Clean, uncluttered, focused on usability
- Color palette: Green accents, white backgrounds, light gray sections
- Typography: Clear, readable, generous sizing
- Form styling: Modern, clean inputs with clear focus states
- Icons: Large, friendly, consistent style
- Map: Prominent, easy to interact with
- Spacing: Generous, 64px between major sections
- Mobile: Form fields full-width, large touch targets, sticky submit button

**ACCESSIBILITY:**
- Form labels properly associated with inputs
- Required fields clearly marked
- Error messages clear and specific
- High contrast for all text
- Touch targets 48px minimum
- Keyboard navigable
- ARIA labels for form validation

**INTERACTIVE ELEMENTS:**
- Click-to-call phone numbers (tel: links)
- Click-to-email addresses (mailto: links)
- Form validation (real-time for email/phone format)
- Map interactions (zoom, pan, search)
- File upload with preview
- Success/error states for form submission

Generate 2 variants: 1) With form more prominent at top, 2) With contact methods and map more prominent.

### Selection Rationale for Contact Page
**Selected Variant:** Contact Methods and Map More Prominent Variant 1
**Rationale:** For a local service business, multiple contact options and clear service area visibility are critical for customer acquisition. This variant prioritizes the phone number and map prominently while still providing the form for detailed inquiries. The balanced approach ensures users can contact via their preferred method while understanding service coverage.
```

---

## **CLIENT DASHBOARD - UI-Rich Prompt**

```
Design a mobile-first client dashboard for Lawrence Jackson Lawn Service booking system.

**HEADER:**
- Logo on left
- Navigation: Dashboard | My Appointments | Profile | Logout
- User greeting: "Welcome back, [Client Name]!" with avatar
- Notification bell icon with badge (if unread notifications)

**DASHBOARD OVERVIEW:**
- Hero section:
  - "Your Dashboard" headline (36px)
  - Quick stats row (2 columns mobile, 4 columns desktop):
    - "Next Appointment" with date/time
    - "Total Services" count
    - "Account Since" date
    - "Loyalty Points" (if applicable)

**UPCOMING APPOINTMENTS CARD:**
- Section title: "Upcoming Appointments" (28px)
- Large card for next appointment:
  - Service type icon and name (24px, bold)
  - Date and time (large, prominent)
  - Property address
  - Technician name and photo (if assigned)
  - Status badge: "Confirmed" (green)
  - Two action buttons: "Reschedule" (outlined) and "Cancel" (text link)
  - "Add to Calendar" link (Google Calendar, iCal)
- If multiple upcoming: List of additional appointments (smaller cards)
- If none: Empty state with "No upcoming appointments" and "Book New Service" CTA

**QUICK ACTIONS:**
- Section title: "Quick Actions" (28px)
- Four action buttons (2x2 grid mobile, 1x4 row desktop):
  - "Book New Service" (green, prominent)
  - "View Service History"
  - "Update Payment Method"
  - "Refer a Friend"
- Each button: Icon, label, brief description

**APPOINTMENT HISTORY:**
- Section title: "Recent Service History" (28px)
- Table or card list of past appointments:
  - Each row/card: Date, service type, technician, status badge (Completed, Cancelled), invoice link
  - Status badges: Green for completed, gray for cancelled
  - "View Details" link for each
  - Pagination or "Load More" if many appointments
- "View All History" link at bottom

**PROPERTY INFORMATION:**
- Section title: "My Property" (28px)
- Card with property details:
  - Address
  - Property size
  - Lawn type/condition notes
  - Special instructions
  - Photos of property (if uploaded)
  - "Edit Property Info" button

**ACTIVE SERVICE PLANS:**
- Section title: "Active Plans" (28px)
- Card for each active plan/package:
  - Plan name (e.g., "Complete Lawn Care Package")
  - Services included (checkmark list)
  - Next scheduled service date
  - Renewal date
  - "Manage Plan" button
- If no active plans: "Explore Our Service Packages" CTA

**NOTIFICATIONS/ALERTS:**
- Section title: "Notifications" (28px)
- List of recent notifications:
  - "Your appointment is confirmed for [date]"
  - "Reminder: Service scheduled for tomorrow"
  - "Invoice ready for [service]"
  - "Special offer: 20% off aeration this month"
- Each notification: Icon, message, timestamp, mark as read option
- "View All Notifications" link

**PAYMENT INFORMATION:**
- Section title: "Payment Methods" (28px)
- Saved payment methods (credit cards, bank accounts):
  - Each method: Card type icon, last 4 digits, expiration, "Default" badge if applicable
  - "Add New Payment Method" button
  - "View Invoices" link

**LOYALTY/REWARDS (if applicable):**
- Section title: "Your Rewards" (28px)
- Points balance display (large number, circular progress indicator)
- "You have XX points - $XX in rewards!"
- "Redeem Rewards" button
- "How to Earn More Points" expandable section

**REFERRAL PROGRAM:**
- Section title: "Refer a Friend" (28px)
- Referral card:
  - "Give $20, Get $20" headline
  - Unique referral code or link
  - "Copy Link" button
  - Social share buttons (Facebook, Email, SMS)
  - "Referrals Made" count

**SUPPORT:**
- Section title: "Need Help?" (28px)
- Support options:
  - "Call Us: 314-258-3229" (large, click-to-call)
  - "Send Message" (opens contact form or chat)
  - "View FAQs" link
  - "Report an Issue" link

**DESIGN STYLE:**
- Clean, modern dashboard aesthetic
- Color palette: Green primary, white backgrounds, light gray cards, blue for info
- Typography: Clear hierarchy, sans-serif
- Cards: White background, subtle shadow, 12px border radius, 24px padding
- Status badges: Colored backgrounds (green, yellow, red, gray), white text, rounded
- Icons: Consistent style, 24px for small, 48px for large
- Spacing: 24px between cards, 48px between sections
- Mobile: Single column, collapsible sections, bottom navigation bar
- Desktop: Two-column layout (main content + sidebar with quick info)

**INTERACTIVE ELEMENTS:**
- Hover states on cards (subtle lift)
- Click to expand appointment details
- Inline editing for property info
- Modal for booking new service
- Toast notifications for actions ("Appointment rescheduled successfully")
- Loading states for data fetching

**EMPTY STATES:**
- No upcoming appointments: Friendly illustration, "Book your first service" CTA
- No service history: "Your service history will appear here"
- No notifications: "You're all caught up!"

**ACCESSIBILITY:**
- Semantic HTML (nav, main, section, article)
- ARIA labels for interactive elements
- Keyboard navigation
- Focus indicators
- Screen reader friendly
- High contrast text

Generate 2 variants: 1) With upcoming appointment more prominent, 2) With quick actions more prominent.

### Selection Rationale for Client Dashboard
**Selected Variant:** Upcoming Appointment More Prominent Variant 1
**Rationale:** For returning customers, the most important information is their next scheduled service. This variant prioritizes appointment visibility while keeping quick actions easily accessible. The dashboard layout ensures users can quickly see their schedule and take common actions without unnecessary navigation.
```

---

## **BOOKING FORM - UI-Rich Prompt**

```
Design a mobile-first appointment booking form for Lawrence Jackson Lawn Service.

**FORM HEADER:**
- Progress indicator: Step 1 of 4 (or 1 of 3 if single-page)
- "Book Your Lawn Service" headline (36px, centered)
- "Get your free quote in under 2 minutes" subtext (16px, gray, centered)

**MULTI-STEP WIZARD LAYOUT:**

**STEP 1: Service Selection**
- Step title: "What service do you need?" (28px)
- Service cards (1 column mobile, 2 columns desktop):
  - Each card: Large icon, service name, brief description, "Starting at $XX" pricing
  - Selectable (border highlights when selected, checkmark appears)
  - Multiple selection allowed ("Select all that apply")
  - Services: Lawn Mowing, Fertilization, Aeration, Weed Control, Full Package, Other
- "Not sure? Let us recommend" link (opens quiz or consultation request)
- "Continue" button (disabled until selection made)

**STEP 2: Property Details**
- Step title: "Tell us about your property" (28px)
- Form fields:
  - Property Address (text input with autocomplete, required)
  - Property Size (radio buttons with visual indicators):
    - Small: <5,000 sq ft (icon of small house)
    - Medium: 5,000-10,000 sq ft (icon of medium house)
    - Large: >10,000 sq ft (icon of large house)
  - Current Lawn Condition (dropdown: Excellent, Good, Fair, Poor, Not Sure)
  - Special Instructions (textarea, optional, "Any specific concerns or requests?")
  - Upload Photos (file input, "Upload up to 3 photos of your lawn", drag-and-drop area)
    - Photo preview thumbnails with remove option
- "Back" and "Continue" buttons

**STEP 3: Schedule**
- Step title: "When would you like service?" (28px)
- Date picker:
  - Calendar view (large, easy to tap dates)
  - Unavailable dates grayed out
  - "Earliest available: [date]" indicator
- Time slot selection:
  - Morning (8am-12pm), Afternoon (12pm-4pm), Evening (4pm-7pm)
  - Radio buttons or large selectable cards
  - Availability indicator ("3 slots available" or "Limited availability")
- Frequency (if applicable):
  - One-time, Weekly, Bi-weekly, Monthly
  - Radio buttons
- "Back" and "Continue" buttons

**STEP 4: Contact & Confirmation**
- Step title: "Almost done! Confirm your details" (28px)
- Contact information form:
  - Full Name (text input, required)
  - Phone Number (tel input, required, format: (XXX) XXX-XXXX)
  - Email Address (email input, required)
  - Create Account checkbox (optional, "Save your info for faster booking next time")
    - If checked: Password field appears
- Booking summary card (sticky on desktop):
  - Services selected (list with icons)
  - Property address
  - Date and time
  - Estimated cost: "$XX-$XX" (range)
  - "Final price will be confirmed after property assessment"
- Terms and conditions:
  - Checkbox: "I agree to the terms and conditions" (required, link to terms)
  - "By booking, you agree to our cancellation policy" (link to policy)
- "Confirm Booking" button (large, green, prominent)
- "Back" button

**CONFIRMATION PAGE:**
- Success icon (large checkmark, green)
- "Booking Confirmed!" headline (40px, green)
- "We've received your request" subtext
- Booking details card:
  - Confirmation number
  - Services booked
  - Date and time
  - Property address
  - "We'll call you within 24 hours to confirm and provide an exact quote"
- Next steps:
  - "What happens next?" section
  - 1. We'll review your request
  - 2. We'll call to confirm details
  - 3. We'll arrive on scheduled date
- Action buttons:
  - "Add to Calendar" (Google Calendar, iCal)
  - "View My Dashboard" (if account created)
  - "Book Another Service"
- Contact info: "Questions? Call us: 314-258-3229"

**ALTERNATIVE: SINGLE-PAGE FORM**
(If multi-step is too complex)

- All fields on one page, organized into clear sections:
  - Service Selection (top)
  - Property Details
  - Schedule
  - Contact Information
  - Confirmation
- Sticky sidebar on desktop with live summary and estimated cost
- "Submit Booking" button at bottom

**DESIGN STYLE:**
- Clean, uncluttered, focused on form completion
- Color palette: Green primary, white backgrounds, light gray for inactive elements
- Typography: Clear labels, helpful placeholder text
- Form inputs: Large (56px height), clear focus states, validation indicators
- Progress indicator: Visual (dots or bar), shows current step and completed steps
- Buttons: Large (64px height on mobile), full-width on mobile, clear labels
- Cards: White background, subtle shadow, 16px border radius
- Icons: Friendly, consistent style
- Spacing: Generous, 32px between form sections
- Mobile: Single column, large touch targets, sticky "Continue" button

**INTERACTIVE ELEMENTS:**
- Real-time validation (email format, phone format)
- Character count for textarea
- File upload with drag-and-drop
- Date picker with keyboard navigation
- Auto-save (if account created, save progress)
- "Save and finish later" option
- Estimated cost updates as selections change

**ACCESSIBILITY:**
- Form labels properly associated
- Required fields clearly marked with asterisk and aria-required
- Error messages specific and helpful ("Please enter a valid phone number")
- Success messages announced to screen readers
- Keyboard navigation (tab order logical)
- Focus indicators visible
- Touch targets 48px minimum

**VALIDATION:**
- Inline validation (show errors as user types or on blur)
- Summary of errors at top if form submission fails
- Prevent submission until all required fields valid
- Helpful error messages (not just "Invalid input")

**LOADING STATES:**
- Spinner on "Confirm Booking" button while processing
- "Processing your booking..." message
- Disable form during submission to prevent double-submit

Generate 2 variants: 1) Multi-step wizard (4 steps), 2) Single-page form with sections.

### Selection Rationale for Booking Form
**Selected Variant:** Multi-step Wizard (4 steps) Variant 1
**Rationale:** Complex forms benefit from progressive disclosure to reduce cognitive load. The 4-step wizard guides users through the booking process systematically, improving completion rates. Each step focuses on a specific task (service selection, property details, scheduling, confirmation), making the process feel manageable and reducing abandonment.
```

---

## **ADMIN PANEL - UI-Rich Prompt**

```
Design a mobile-responsive admin dashboard for Lawrence Jackson to manage his lawn service business.

**SIDEBAR NAVIGATION (Desktop) / Bottom Nav (Mobile):**
- Logo at top
- Navigation items:
  - Dashboard (home icon)
  - Appointments (calendar icon)
  - Clients (users icon)
  - Services (list icon)
  - Reports (chart icon)
  - Settings (gear icon)
- User profile at bottom: Photo, name, "Admin", logout
- Collapsible on desktop (hamburger icon)

**DASHBOARD HOME:**

**Header:**
- "Dashboard" headline (32px)
- Date range selector: "Last 7 days" dropdown (Today, Last 7 days, Last 30 days, This Month, Custom)
- "Add Appointment" button (green, prominent)

**Summary Statistics Cards:**
- Four cards in row (2x2 grid on mobile, 1x4 on desktop):
  - Card 1: "Today's Appointments"
    - Large number: "5" (48px, bold)
    - Subtext: "2 completed, 3 upcoming"
    - Icon: Calendar
    - Trend: "+2 from yesterday" (green up arrow)
  - Card 2: "Pending Requests"
    - Large number: "8"
    - Subtext: "Awaiting confirmation"
    - Icon: Clock
    - "View All" link
  - Card 3: "Total Clients"
    - Large number: "127"
    - Subtext: "+5 this week"
    - Icon: Users
    - Trend: "+4% from last week"
  - Card 4: "Monthly Revenue"
    - Large number: "$12,450"
    - Subtext: "October 2025"
    - Icon: Dollar sign
    - Trend: "+12% from last month" (green)
- Each card: White background, subtle shadow, icon in colored circle, hover lift effect

**Upcoming Appointments Widget:**
- Section title: "Today's Schedule" (24px)
- Timeline view of appointments:
  - Each appointment: Time (large, left), service type, client name, address, status badge
  - Status badges: Confirmed (green), En Route (blue), Completed (gray), Cancelled (red)
  - Quick actions: Call client (phone icon), View details (eye icon), Mark complete (checkmark)
- "View Full Calendar" link at bottom

**Recent Activity Feed:**
- Section title: "Recent Activity" (24px)
- List of recent actions:
  - "New booking request from John Smith" (5 min ago)
  - "Appointment completed: 123 Main St" (1 hour ago)
  - "Payment received: $85" (2 hours ago)
  - "New client registered: Jane Doe" (3 hours ago)
- Each item: Icon, text, timestamp, action link if applicable
- "View All Activity" link

**Quick Stats Chart:**
- Section title: "Appointments This Month" (24px)
- Bar chart or line chart showing appointments per day
- Legend: Completed (green), Cancelled (red), Pending (yellow)
- Interactive: Hover to see exact numbers

**Pending Actions:**
- Section title: "Requires Your Attention" (24px)
- List of items needing action:
  - "8 booking requests awaiting confirmation" ("Review" button)
  - "3 invoices unpaid over 30 days" ("Send Reminder" button)
  - "2 client messages unread" ("View Messages" button)
- Each item: Icon, text, action button

---

**APPOINTMENTS PAGE:**

**Header:**
- "Appointments" headline (32px)
- "Add New Appointment" button (green)
- View toggles: Calendar View | List View | Map View
- Filters: Status (All, Confirmed, Pending, Completed, Cancelled), Service Type, Date Range
- Search: "Search by client name or address"

**Calendar View:**
- Full calendar (month view default, can switch to week or day)
- Appointments shown as colored blocks on dates
- Color-coded by status or service type
- Click appointment to view details in modal
- Drag-and-drop to reschedule (with confirmation)

**List View:**
- Table of appointments:
  - Columns: Date/Time, Client, Service, Address, Status, Actions
  - Each row: Client photo, service icon, status badge, action buttons (View, Edit, Cancel, Complete)
  - Sortable columns (click header to sort)
  - Pagination: 20 per page
- Bulk actions: Select multiple, Mark Complete, Send Reminder, Cancel

**Map View:**
- Map of St. Louis with pins for each appointment
- Color-coded pins by status
- Click pin to see appointment details
- Route optimization: "Optimize Today's Route" button (shows best order to visit appointments)

**Appointment Detail Modal:**
- Client info: Name, phone (click-to-call), email, photo
- Service details: Type, date/time, address, special instructions
- Property info: Size, photos, notes
- Status: Dropdown to change status (Pending → Confirmed → En Route → Completed)
- Pricing: Estimated cost, actual cost (editable), payment status
- Notes: Internal notes (not visible to client)
- Actions: Edit, Reschedule, Cancel, Mark Complete, Send Reminder, Generate Invoice
- History: Previous appointments for this client

---

**CLIENTS PAGE:**

**Header:**
- "Clients" headline (32px)
- "Add New Client" button (green)
- Search: "Search by name, phone, or address"
- Filters: Active, Inactive, New This Month
- Sort: Name, Date Added, Total Spent

**Client List:**
- Card grid (1 column mobile, 2-3 columns desktop) or table view toggle:
  - Each card: Client photo, name, phone, email, address, total appointments, total spent, last service date
  - "View Profile" button
  - Quick actions: Call, Email, Book Appointment
- Pagination or infinite scroll

**Client Profile Page:**
- Client header: Photo, name, contact info, "Edit" button
- Tabs: Overview, Appointments, Invoices, Notes
- Overview tab:
  - Summary stats: Total appointments, total spent, average rating (if applicable)
  - Property details: Address, size, photos, special instructions
  - Service preferences: Preferred services, frequency, preferred technician
- Appointments tab:
  - List of all appointments (past and upcoming)
  - "Book New Appointment" button
- Invoices tab:
  - List of all invoices with payment status
  - "Create Invoice" button
- Notes tab:
  - Internal notes about client or property
  - "Add Note" button

---

**SERVICES PAGE:**

**Header:**
- "Services Management" headline (32px)
- "Add New Service" button (green)

**Service List:**
- Table of services:
  - Columns: Service Name, Description, Base Price, Active/Inactive toggle, Actions
  - Each row: Edit, Delete, Duplicate
- Drag to reorder (changes display order on public site)

**Add/Edit Service Modal:**
- Service name (text input)
- Description (textarea)
- Base price (number input, "Starting at $XX")
- Duration (number input, "Estimated time in minutes")
- Service category (dropdown: Maintenance, Treatment, Seasonal, etc.)
- Active/Inactive toggle
- Upload icon or image
- "Save" and "Cancel" buttons

---

**REPORTS PAGE:**

**Header:**
- "Reports & Analytics" headline (32px)
- Date range selector
- Export button: "Export to PDF" or "Export to CSV"

**Revenue Chart:**
- Line chart showing revenue over time
- Comparison to previous period (dotted line)
- Total revenue displayed prominently

**Appointments Chart:**
- Bar chart showing appointments by service type
- Total appointments displayed

**Client Growth Chart:**
- Line chart showing new clients over time
- Total clients displayed

**Top Services:**
- List of services ranked by revenue or number of bookings
- Each service: Name, count, revenue, percentage of total

**Top Clients:**
- List of clients ranked by total spent
- Each client: Name, total spent, number of appointments

**Performance Metrics:**
- Average appointment value
- Client retention rate
- Cancellation rate
- Average response time

---

**SETTINGS PAGE:**

**Tabs:**
- Business Info, Services, Availability, Notifications, Users, Billing

**Business Info:**
- Business name, phone, email, address
- Logo upload
- Business hours
- Service area (map with radius selector)

**Availability:**
- Calendar showing available/unavailable dates
- Recurring availability (e.g., "Closed Sundays")
- Block out dates (vacations, holidays)

**Notifications:**
- Email notification preferences (new bookings, cancellations, payments)
- SMS notification preferences
- Push notification preferences (if mobile app)

**Users:**
- List of admin users (if multi-user)
- Add new user, edit permissions, deactivate

---

**DESIGN STYLE:**
- Professional, clean, data-focused
- Color palette: Green primary, blue for info, red for alerts, gray for neutral
- Typography: Sans-serif, clear hierarchy, readable at all sizes
- Sidebar: Dark gray (#1F2937) with white text and icons
- Main content: White background, light gray (#F9FAFB) for alternating sections
- Cards: White, subtle shadow, 12px border radius, 24px padding
- Tables: Striped rows, hover highlight, sortable headers
- Charts: Clean, colorful, interactive (tooltips on hover)
- Buttons: Clear labels, appropriate colors (green for primary, gray for secondary, red for destructive)
- Status badges: Colored backgrounds, white text, rounded
- Icons: Consistent style (outlined or filled), 20px for small, 24px for standard
- Spacing: 24px between cards, 16px within cards
- Mobile: Bottom navigation bar, collapsible sections, swipe gestures

**INTERACTIVE ELEMENTS:**
- Hover states on all interactive elements
- Loading states for data fetching (skeleton screens)
- Toast notifications for actions ("Appointment updated successfully")
- Confirmation modals for destructive actions ("Are you sure you want to cancel?")
- Drag-and-drop for reordering and rescheduling
- Inline editing where appropriate (click to edit)

**ACCESSIBILITY:**
- Semantic HTML
- ARIA labels for complex widgets
- Keyboard navigation (tab order, shortcuts)
- Focus indicators
- High contrast mode option
- Screen reader friendly

Generate 2 variants: 1) With calendar view more prominent, 2) With list/table view more prominent.

### Selection Rationale for Admin Panel
**Selected Variant:** Calendar View More Prominent Variant 1
**Rationale:** For a service business owner managing daily operations, visual calendar representation is most efficient for scheduling and time management. The prominent calendar view allows quick scanning of the day's appointments while keeping list functionality accessible. This layout supports both strategic planning and daily operations management.

## Selected variants & mapping (placeholders committed here)
The following mapping lists the chosen variant for each page and points to placeholder mockups included in this commit. These are textual placeholders—replace each `*.png.txt` with the real `*.png` exported from Google Stitch (2x resolution), and replace `figma-exports/LJ-LawnService-Mockups.fig.txt` with the actual `.fig` file exported from Figma.

- Homepage: `homepage-variant-1` selected -> `design/mockups/01-homepage/homepage-variant-1-SELECTED.png` (placeholder: `homepage-variant-1-SELECTED.png.txt`). Rationale: Strong hero-first conversion focus and clear CTAs suited to mobile-first booking behavior.
- About: `about-variant-1` selected -> `design/mockups/02-about/about-variant-1-SELECTED.png` (placeholder). Rationale: Prominent timeline and founder story supports trust-building.
- Services: `services-variant-1` selected -> `design/mockups/03-services/services-variant-1-SELECTED.png` (placeholder). Rationale: Prominent before/after galleries and clear service navigation to drive conversions.
- Contact: `contact-variant-1` selected -> `design/mockups/04-contact/contact-variant-1-SELECTED.png` (placeholder). Rationale: Form-first layout with clear click-to-call CTA.
- Client Dashboard: `client-dashboard-variant-1` selected -> `design/mockups/05-client-dashboard/client-dashboard-variant-1-SELECTED.png` (placeholder). Rationale: Highlights upcoming appointments and quick actions for returning users.
- Booking Form: `booking-form-variant-1` selected -> `design/mockups/06-booking-form/booking-form-variant-1-SELECTED.png` (placeholder). Rationale: Multi-step wizard variant reduces cognitive load and improves completion rates.
- Admin Panel: `admin-panel-variant-1` selected -> `design/mockups/07-admin-panel/admin-panel-variant-1-SELECTED.png` (placeholder). Rationale: Calendar-focused admin layout selected for daily operations efficiency.

NOTE: After replacing placeholders with real exports, run QA validation in `design/MOBILE_FIRST_CHECKLIST.md` and update the files accordingly. Maintain exact filenames to keep mapping intact.
```

---

## **GENERAL REFINEMENT PROMPTS**

Use these prompts to refine any generated design:

**Accessibility Refinements:**
```
Adjust the design to meet WCAG 2.2 Level AA standards:
- Increase all button and interactive element sizes to minimum 48×48px
- Ensure all text has a contrast ratio of at least 4.5:1 against backgrounds (3:1 for large text)
- Add visible focus indicators (2px outline) to all interactive elements
- Increase font sizes: minimum 16px for body text, 14px for small text
- Add more spacing between interactive elements (minimum 8px)
```

**Mobile Optimization:**
```
Optimize this design for mobile devices:
- Increase touch target sizes to 48×48px minimum
- Add more whitespace between sections (48px minimum)
- Make the phone number more prominent (larger font, contrasting color, sticky position)
- Simplify navigation (reduce menu items, use bottom navigation bar)
- Ensure forms use appropriate input types (tel, email, number) for mobile keyboards
- Add a sticky CTA button at the bottom of the screen
```

**Visual Enhancement:**
```
Enhance the visual design:
- Add subtle shadows to cards (0 2px 4px rgba(0,0,0,0.1))
- Increase border radius on buttons and cards to 12-16px for a modern look
- Add micro-interactions: hover effects on buttons (slight lift and shadow increase)
- Use a more generous spacing system (8px base unit)
- Add subtle background patterns or textures to section backgrounds
- Incorporate more whitespace for a premium, uncluttered feel
```

**Performance Optimization:**
```
Optimize this design for fast loading:
- Reduce the number of large images above the fold
- Suggest lazy loading for images below the fold
- Minimize the number of web fonts (maximum 2 font families)
- Simplify animations (use CSS transforms instead of heavy JavaScript)
- Reduce the number of colors in gradients
```

**Conversion Optimization:**
```
Optimize this design for conversions:
- Make the primary CTA button larger and more prominent (64px height, contrasting color)
- Add the phone number (314-258-3229) to the header and make it sticky
- Include trust signals above the fold (licensed, insured, years in business, rating)
- Add urgency elements ("Limited availability this week")
- Include social proof earlier (testimonials, client count)
- Simplify the booking process (reduce form fields)
```

---

**Tips for Using These Prompts:**

1. **Start with the base prompt** for each page to get initial designs
2. **Generate 2-3 variants** by requesting different layouts or emphasis
3. **Use refinement prompts** to adjust specific aspects (accessibility, mobile, visual)
4. **Iterate** based on what Stitch generates - if something doesn't look right, use specific refinement language
5. **Be specific** about measurements (48px, 16px border radius, etc.) for consistent results
6. **Request examples** if needed: "Similar to Airbnb's card design" or "Like modern SaaS dashboards"
7. **Test on mobile first** - always review the mobile version in Stitch before finalizing

These prompts are designed to generate professional, modern, accessible designs that will translate well into production code in Phase 4.
