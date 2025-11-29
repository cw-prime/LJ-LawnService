<?php
/**
 * Homepage - Lawrence Jackson Lawn Service
 * Hero-focused design with service overview and social proof
 * Based on design/code-exports/01-homepage/homepage-variant-1.html
 */

// Define security constant
define('LJ_LAWN_SERVICE', true);

// Include security headers
require_once __DIR__ . '/../includes/headers.php';

// Include configuration
require_once __DIR__ . '/../includes/config.php';

// Include helpers
require_once __DIR__ . '/../includes/partials/meta-tags.php';
require_once __DIR__ . '/../includes/settings.php';

// Set page-specific variables
$page_title = 'Transform Your St. Louis Lawn | Lawrence Jackson Lawn Service';
$meta_description = 'Professional lawn care services in St. Louis. Trusted by homeowners for over 10 years. Lawn mowing, fertilization, aeration, and weed control. Get your free quote today!';
$og_title = 'Transform Your St. Louis Lawn | Lawrence Jackson Lawn Service';
$og_description = 'Professional lawn care services in St. Louis. Trusted by homeowners for over 10 years. Lawn mowing, fertilization, aeration, and weed control. Get your free quote today!';
$og_image = BASE_URL . '/assets/images/placeholder-hero.jpg';
$canonical_url = BASE_URL . '/';

// Load editable homepage settings with defaults
$homepage_settings = get_settings([
    'hero_media_type',
    'hero_image_url',
    'hero_video_url',
    'gallery_1_image',
    'gallery_1_caption',
    'gallery_2_image',
    'gallery_2_caption',
    'gallery_3_image',
    'gallery_3_caption',
    'gallery_4_image',
    'gallery_4_caption',
], [
    'hero_media_type' => 'image',
    'hero_image_url' => BASE_URL . '/assets/images/hero-lawn.jpg',
    'hero_video_url' => '',
    'gallery_1_image' => BASE_URL . '/assets/images/before-after-lawn-1.jpg',
    'gallery_1_caption' => 'Full yard refresh',
    'gallery_2_image' => BASE_URL . '/assets/images/before-after-aeration-1.jpg',
    'gallery_2_caption' => 'Backyard transformation',
    'gallery_3_image' => BASE_URL . '/assets/images/before-after-fertilization-1.jpg',
    'gallery_3_caption' => 'Thicker, greener turf',
    'gallery_4_image' => BASE_URL . '/assets/images/before-after-weed-control-1.jpg',
    'gallery_4_caption' => 'Weed-free lawn',
]);

// Handle form submission if POST
$form_message = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // For now, just show success message
    $form_message = 'Thank you! We\'ll contact you within 24 hours.';
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <?php render_meta_tags($page_title, $meta_description, $og_title, $og_description, $og_image, $canonical_url); ?>
    <link rel="stylesheet" href="<?php echo get_asset_path('/assets/css/main', 'css'); ?>">
    <link rel="stylesheet" href="/assets/vendor/bootstrap/bootstrap.min.css">

    <!-- Leaflet CSS for interactive map -->
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />
</head>
<body>
    <?php include __DIR__ . '/../includes/partials/header.php'; ?>

    <main id="main-content" role="main">
        <!-- Hero Section -->
        <section class="hero" style="<?php if (($homepage_settings['hero_media_type'] ?? 'image') !== 'video') { echo 'background-image: url(' . '\'' . htmlspecialchars($homepage_settings['hero_image_url']) . '\'' . ');'; } ?>">
            <?php if (($homepage_settings['hero_media_type'] ?? 'image') === 'video' && !empty($homepage_settings['hero_video_url'])): ?>
                <video class="hero-video" src="<?php echo htmlspecialchars($homepage_settings['hero_video_url']); ?>"
                    poster="<?php echo htmlspecialchars($homepage_settings['hero_image_url']); ?>" autoplay muted loop playsinline></video>
            <?php endif; ?>
            <div class="hero-content">
                <h1>Transform Your St. Louis Lawn</h1>
                <p class="hero-subtitle">
                    Professional lawn care services trusted by homeowners across St. Louis for over 10 years
                </p>

                <div class="hero-cta-buttons">
                    <a href="<?php echo BASE_URL; ?>/contact.php" class="btn btn-primary btn-large">
                        Get Free Quote
                    </a>
                    <a href="tel:+1<?php echo str_replace(['-', ' ', '(', ')'], '', BUSINESS_PHONE); ?>" class="btn btn-secondary btn-large">
                        Call Now: <?php echo BUSINESS_PHONE; ?>
                    </a>
                </div>

                <div class="trust-badges">
                    <div class="trust-badge">
                        <span class="trust-badge-icon">✓</span>
                        Licensed & Insured
                    </div>
                    <div class="trust-badge">
                        <span class="trust-badge-icon">✓</span>
                        10+ Years Experience
                    </div>
                    <div class="trust-badge">
                        <span class="trust-badge-icon">✓</span>
                        Eco-Friendly Methods
                    </div>
                </div>
            </div>

            <div class="scroll-indicator">
                <div class="scroll-indicator-icon"></div>
            </div>
        </section>

        <!-- Services Overview Section -->
        <section class="services-section">
            <div class="container">
                <h2 class="section-title">Our Services</h2>

                <div class="service-grid">
                    <!-- Lawn Mowing -->
                    <div class="service-card">
                        <div class="service-icon" aria-hidden="true">
                            <svg viewBox="0 0 24 24" role="img">
                                <path fill="currentColor" d="M5 15a3 3 0 0 1 3-3h4.59l-1.3-3.25a1 1 0 0 1 .93-1.37h1.78l1.2 3h1.8a1 1 0 1 1 0 2h-.97l1.15 3H20v2h-1a3 3 0 0 1-6 0H9a3 3 0 0 1-6 0 3 3 0 0 1 2-2.83V15zm2.17 1a3 3 0 0 1 5.66 0H7.17zM6 18a1 1 0 1 0-1-1 1 1 0 0 0 1 1zm10 0a1 1 0 1 0-1-1 1 1 0 0 0 1 1z"/>
                            </svg>
                        </div>
                        <h3>Lawn Mowing</h3>
                        <p>Professional mowing with precision equipment for a perfectly manicured lawn every time.</p>
                        <div class="service-price">Starting at $35</div>
                        <a href="<?php echo BASE_URL; ?>/services.php#mowing" class="service-link">Learn More →</a>
                    </div>

                    <!-- Fertilization -->
                    <div class="service-card">
                        <div class="service-icon" aria-hidden="true">
                            <svg viewBox="0 0 24 24" role="img">
                                <path fill="currentColor" d="M18 3H6a1 1 0 0 0-1 1v16l7-3 7 3V4a1 1 0 0 0-1-1zm-8.5 8.5a.75.75 0 1 1 .75-.75.75.75 0 0 1-.75.75zm3 2a.75.75 0 1 1 .75-.75.75.75 0 0 1-.75.75zm1-5a.75.75 0 1 1 .75-.75.75.75 0 0 1-.75.75zm-2.5-1a.75.75 0 1 1 .75-.75.75.75 0 0 1-.75.75z"/>
                            </svg>
                        </div>
                        <h3>Fertilization</h3>
                        <p>Custom fertilization programs to promote healthy growth and vibrant green color.</p>
                        <div class="service-price">Starting at $50</div>
                        <a href="<?php echo BASE_URL; ?>/services.php#fertilization" class="service-link">Learn More →</a>
                    </div>

                    <!-- Aeration -->
                    <div class="service-card">
                        <div class="service-icon" aria-hidden="true">
                            <svg viewBox="0 0 24 24" role="img">
                                <path fill="currentColor" d="M4 8c0-2.21 2.02-4 4.5-4H18a1 1 0 0 1 0 2H8.5C7.12 6 6 6.9 6 8s1.12 2 2.5 2H17a3 3 0 0 1 0 6h-1.5a1 1 0 0 1 0-2H17c.83 0 1.5-.45 1.5-1s-.67-1-1.5-1H8.5C6.02 12 4 10.21 4 8zm2 8a1 1 0 0 1 1-1h3.5a1 1 0 0 1 0 2H7a1 1 0 0 1-1-1z"/>
                            </svg>
                        </div>
                        <h3>Aeration</h3>
                        <p>Core aeration to reduce soil compaction and improve water and nutrient absorption.</p>
                        <div class="service-price">Starting at $75</div>
                        <a href="<?php echo BASE_URL; ?>/services.php#aeration" class="service-link">Learn More →</a>
                    </div>

                    <!-- Weed Control -->
                    <div class="service-card">
                        <div class="service-icon" aria-hidden="true">
                            <svg viewBox="0 0 24 24" role="img">
                                <path fill="currentColor" d="M11 21v-4.17l-1.88 1.88-1.41-1.41L11 13v-2.17l-1.88 1.88-1.41-1.41L11 8V4h2v4l3.29-3.29 1.41 1.41L13 10.83V13l3.29-3.29 1.41 1.41L13 15.83V21z"/>
                            </svg>
                        </div>
                        <h3>Weed Control</h3>
                        <p>Targeted weed control treatments to eliminate unwanted plants without harming your grass.</p>
                        <div class="service-price">Starting at $40</div>
                        <a href="<?php echo BASE_URL; ?>/services.php#weed-control" class="service-link">Learn More →</a>
                    </div>
                </div>
            </div>
        </section>

        <!-- Social Proof Section -->
        <section class="social-proof">
            <div class="container">
                <h2 class="section-title">Trusted by St. Louis Homeowners</h2>

                <div class="stats-row">
                    <div class="stat-item">
                        <div class="stat-number">500+</div>
                        <div class="stat-label">Happy Clients</div>
                    </div>
                    <div class="stat-item">
                        <div class="stat-number">10,000+</div>
                        <div class="stat-label">Lawns Serviced</div>
                    </div>
                    <div class="stat-item">
                        <div class="stat-number">4.9★</div>
                        <div class="stat-label">Average Rating</div>
                    </div>
                </div>

                <div class="testimonial-carousel">
                    <!-- Testimonial 1 -->
                    <div class="testimonial-card">
                        <div class="testimonial-header">
                            <picture>
                                <img src="https://images.unsplash.com/photo-1524504388940-b1c1722653e1?auto=format&fit=crop&w=240&q=80" alt="Sarah M., satisfied customer from Webster Groves" class="testimonial-avatar" width="120" height="120" loading="lazy" decoding="async">
                            </picture>
                            <div class="testimonial-info">
                                <div class="testimonial-name">Sarah M.</div>
                                <div class="testimonial-location">Webster Groves</div>
                            </div>
                        </div>
                        <div class="testimonial-rating">★★★★★</div>
                        <p class="testimonial-quote">
                            "Lawrence and his team transformed our lawn! It's never looked better. Professional, reliable, and reasonably priced."
                        </p>
                    </div>

                    <!-- Testimonial 2 -->
                    <div class="testimonial-card">
                        <div class="testimonial-header">
                            <picture>
                                <img src="https://images.unsplash.com/photo-1500648767791-00dcc994a43e?auto=format&fit=crop&w=240&q=80" alt="John D., satisfied customer from Clayton" class="testimonial-avatar" width="120" height="120" loading="lazy" decoding="async">
                            </picture>
                            <div class="testimonial-info">
                                <div class="testimonial-name">John D.</div>
                                <div class="testimonial-location">Clayton</div>
                            </div>
                        </div>
                        <div class="testimonial-rating">★★★★★</div>
                        <p class="testimonial-quote">
                            "I've tried several lawn services in St. Louis, and Lawrence Jackson is by far the best. They show up on time and do excellent work."
                        </p>
                    </div>

                    <!-- Testimonial 3 -->
                    <div class="testimonial-card">
                        <div class="testimonial-header">
                            <picture>
                                <img src="https://images.unsplash.com/photo-1508214751196-bcfd4ca60f91?auto=format&fit=crop&w=240&q=80" alt="Emily R., satisfied customer from Kirkwood" class="testimonial-avatar" width="120" height="120" loading="lazy" decoding="async">
                            </picture>
                            <div class="testimonial-info">
                                <div class="testimonial-name">Emily R.</div>
                                <div class="testimonial-location">Kirkwood</div>
                            </div>
                        </div>
                        <div class="testimonial-rating">★★★★★</div>
                        <p class="testimonial-quote">
                            "The fertilization program made such a difference! Our neighbors keep asking what we're using. Highly recommend!"
                        </p>
                    </div>
                </div>
            </div>
        </section>

        <!-- Gallery Section -->
        <section class="gallery-section">
            <div class="container">
                <h2 class="section-title">See the Transformation</h2>

                <div class="before-after-slider">
                    <!-- Before/After 1 -->
                    <div class="before-after-item">
                        <picture>
                            <img src="<?php echo htmlspecialchars($homepage_settings['gallery_1_image']); ?>" alt="Lawn transformation before and after service" class="before-after-image" width="800" height="400" loading="lazy" decoding="async">
                        </picture>
                        <div class="before-after-labels">
                            <span class="before-after-label before-label">Before</span>
                            <span class="before-after-label after-label">After</span>
                        </div>
                        <p class="neighborhood-caption"><?php echo htmlspecialchars($homepage_settings['gallery_1_caption']); ?></p>
                    </div>

                    <!-- Before/After 2 -->
                    <div class="before-after-item">
                        <picture>
                            <img src="<?php echo htmlspecialchars($homepage_settings['gallery_2_image']); ?>" alt="Backyard lawn transformation" class="before-after-image" width="800" height="400" loading="lazy" decoding="async">
                        </picture>
                        <div class="before-after-labels">
                            <span class="before-after-label before-label">Before</span>
                            <span class="before-after-label after-label">After</span>
                        </div>
                        <p class="neighborhood-caption"><?php echo htmlspecialchars($homepage_settings['gallery_2_caption']); ?></p>
                    </div>
                </div>
            </div>
        </section>

        <!-- Service Area Map Section -->
        <section class="service-area-section">
            <div class="container">
                <h2 class="section-title">Serving All of St. Louis</h2>

                <div class="map-container">
                    <div id="service-area-map" style="height: 400px; border-radius: 1rem; overflow: hidden;"></div>
                </div>

                <div class="neighborhood-list">
                    <div class="neighborhood-item">
                        <span class="checkmark">✓</span>
                        <span>Clayton</span>
                    </div>
                    <div class="neighborhood-item">
                        <span class="checkmark">✓</span>
                        <span>Webster Groves</span>
                    </div>
                    <div class="neighborhood-item">
                        <span class="checkmark">✓</span>
                        <span>Kirkwood</span>
                    </div>
                    <div class="neighborhood-item">
                        <span class="checkmark">✓</span>
                        <span>University City</span>
                    </div>
                    <div class="neighborhood-item">
                        <span class="checkmark">✓</span>
                        <span>Brentwood</span>
                    </div>
                    <div class="neighborhood-item">
                        <span class="checkmark">✓</span>
                        <span>Maplewood</span>
                    </div>
                    <div class="neighborhood-item">
                        <span class="checkmark">✓</span>
                        <span>Richmond Heights</span>
                    </div>
                    <div class="neighborhood-item">
                        <span class="checkmark">✓</span>
                        <span>Ladue</span>
                    </div>
                    <div class="neighborhood-item">
                        <span class="checkmark">✓</span>
                        <span>Creve Coeur</span>
                    </div>
                    <div class="neighborhood-item">
                        <span class="checkmark">✓</span>
                        <span>Town and Country</span>
                    </div>
                    <div class="neighborhood-item">
                        <span class="checkmark">✓</span>
                        <span>Ballwin</span>
                    </div>
                    <div class="neighborhood-item">
                        <span class="checkmark">✓</span>
                        <span>Chesterfield</span>
                    </div>
                </div>

                <p class="text-center mt-lg">Don't see your area? Call us - we may still be able to help!</p>
            </div>
        </section>

        <!-- Final CTA Section -->
        <section class="final-cta">
            <div class="container">
                <h2>Ready for a Beautiful Lawn?</h2>
                <p class="final-cta-subtitle">Get your free quote today - no obligation</p>

                <a href="<?php echo BASE_URL; ?>/contact.php" class="btn btn-primary btn-large final-cta-button">
                    Schedule Free Consultation
                </a>

                <p class="final-cta-phone">Or call us: <a href="tel:+1<?php echo str_replace(['-', ' ', '(', ')'], '', BUSINESS_PHONE); ?>"><?php echo BUSINESS_PHONE; ?></a></p>
            </div>
        </section>
    </main>
    <section class="careers-section" id="careers">
        <div class="container">
            <div class="careers-content">
                <div class="careers-copy">
                    <h2>Join Our Crew</h2>
                    <p>We’re growing and looking for dependable lawn pros. Great pay, consistent routes, and supportive team culture.</p>
                    <ul class="careers-perks">
                        <li>Competitive pay + tips</li>
                        <li>Reliable schedules (seasonal + full-time)</li>
                        <li>Modern equipment and training</li>
                    </ul>
                </div>
                <div class="careers-form-card">
                    <h3>Apply Now</h3>
                    <?php if (!empty($_GET['applied'])): ?>
                        <div class="alert alert-success">Thanks! Your application was received.</div>
                    <?php endif; ?>
                    <form action="/apply-career.php" method="POST" class="careers-form">
                        <div class="form-group">
                            <label for="full_name">Full Name *</label>
                            <input type="text" id="full_name" name="full_name" required>
                        </div>
                        <div class="form-group">
                            <label for="email">Email *</label>
                            <input type="email" id="email" name="email" required>
                        </div>
                        <div class="form-group">
                            <label for="phone">Phone *</label>
                            <input type="tel" id="phone" name="phone" required placeholder="314-555-0100">
                        </div>
                        <div class="form-group">
                            <label for="role">Role *</label>
                            <select id="role" name="role" required>
                                <option value="">Select a role</option>
                                <option value="Lawn Technician">Lawn Technician</option>
                                <option value="Crew Lead">Crew Lead</option>
                                <option value="Seasonal Helper">Seasonal Helper</option>
                            </select>
                        </div>
                        <div class="form-group">
                            <label for="availability">Availability</label>
                            <select id="availability" name="availability">
                                <option value="">Choose availability</option>
                                <option value="Weekdays">Weekdays</option>
                                <option value="Weekends">Weekends</option>
                                <option value="Weekdays + Weekends">Weekdays + Weekends</option>
                            </select>
                        </div>
                        <div class="form-group">
                            <label for="experience">Experience / Notes</label>
                            <textarea id="experience" name="experience" rows="3" placeholder="Tell us about your experience and equipment familiarity"></textarea>
                        </div>
                        <div class="form-group">
                            <label for="resume_url">Resume URL (optional)</label>
                            <input type="url" id="resume_url" name="resume_url" placeholder="Link to resume or portfolio">
                        </div>
                        <button type="submit" class="btn btn-primary">Submit Application</button>
                    </form>
                </div>
            </div>
        </div>
    </section>

    <?php include __DIR__ . '/../includes/partials/footer.php'; ?>

    <script src="<?php echo get_asset_path('/assets/js/main', 'js'); ?>" defer></script>

    <!-- Leaflet JS for interactive map -->
    <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
    <script>
        // Initialize St. Louis service area map
        document.addEventListener('DOMContentLoaded', function() {
            // St. Louis coordinates
            const stLouisCenter = [38.6270, -90.1994];

            // Initialize map
            const map = L.map('service-area-map').setView(stLouisCenter, 11);

            // Add OpenStreetMap tiles
            L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
                attribution: '© OpenStreetMap contributors',
                maxZoom: 19
            }).addTo(map);

            // Add center marker for LJ Lawn Service
            L.marker(stLouisCenter).addTo(map)
                .bindPopup('<b>Lawrence Jackson Lawn Service</b><br>Serving St. Louis Metro')
                .openPopup();

            // Service area circle (approximately 15 mile radius)
            L.circle(stLouisCenter, {
                color: '#2D5016',
                fillColor: '#E8F5E9',
                fillOpacity: 0.3,
                radius: 24000 // meters (about 15 miles)
            }).addTo(map);

            // Add markers for key neighborhoods
            const neighborhoods = [
                {name: 'Clayton', coords: [38.6423, -90.3235]},
                {name: 'Webster Groves', coords: [38.5917, -90.3568]},
                {name: 'Kirkwood', coords: [38.5831, -90.4068]},
                {name: 'University City', coords: [38.6561, -90.3343]},
                {name: 'Creve Coeur', coords: [38.6609, -90.4226]},
                {name: 'Chesterfield', coords: [38.6631, -90.5771]}
            ];

            neighborhoods.forEach(neighborhood => {
                L.circleMarker(neighborhood.coords, {
                    radius: 6,
                    fillColor: '#2D5016',
                    color: '#fff',
                    weight: 2,
                    opacity: 1,
                    fillOpacity: 0.8
                }).addTo(map).bindPopup(neighborhood.name);
            });
        });
    </script>
</body>
</html>
