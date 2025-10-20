<?php
/**
 * About Page - Lawrence Jackson Lawn Service
 * Founder story layout with company information
 * Based on design/code-exports/02-about/about-variant-1.html
 */

// Define security constant
define('LJ_LAWN_SERVICE', true);

// Include security headers
require_once __DIR__ . '/../includes/headers.php';

// Include configuration
require_once __DIR__ . '/../includes/config.php';

// Include meta tags helper
require_once __DIR__ . '/../includes/partials/meta-tags.php';

// Set page-specific variables
$page_title = 'About Lawrence Jackson Lawn Service | St. Louis Lawn Care Experts';
$meta_description = 'Learn about Lawrence Jackson Lawn Service, your trusted St. Louis lawn care experts since 2013. Discover our mission, values, and commitment to quality lawn care.';
$og_title = 'About Lawrence Jackson Lawn Service | St. Louis Lawn Care Experts';
$og_description = 'Learn about Lawrence Jackson Lawn Service, your trusted St. Louis lawn care experts since 2013. Discover our mission, values, and commitment to quality lawn care.';
$og_image = BASE_URL . '/assets/images/placeholder-hero.jpg';
$canonical_url = BASE_URL . '/public/about';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <?php render_meta_tags($page_title, $meta_description, $og_title, $og_description, $og_image, $canonical_url); ?>
    <link rel="stylesheet" href="<?php echo get_asset_path('/assets/css/main', 'css'); ?>">
</head>
<body>
    <?php include __DIR__ . '/../includes/partials/header.php'; ?>

    <main id="main-content" role="main">
        <!-- Page Hero -->
        <section class="page-hero">
            <div class="container">
                <div class="page-hero-content">
                    <!-- Breadcrumb -->
                    <nav class="breadcrumb" aria-label="Breadcrumb">
                        <a href="<?php echo BASE_URL; ?>/public/" class="breadcrumb-link">Home</a>
                        <span class="breadcrumb-separator">›</span>
                        <span class="breadcrumb-current">About</span>
                    </nav>

                    <h1>About Lawrence Jackson Lawn Service</h1>
                    <p class="page-hero-subtitle">Serving St. Louis with Pride Since 2013</p>
                </div>
            </div>
        </section>

        <!-- Founder Story Section -->
        <section class="founder-story">
            <div class="container">
                <div class="founder-content">
                    <div class="founder-photo-container">
                        <picture>
                            <source srcset="<?php echo BASE_URL; ?>/assets/images/lawrence-jackson-headshot.webp" type="image/webp">
                            <img src="<?php echo BASE_URL; ?>/assets/images/lawrence-jackson-headshot.jpg" alt="Lawrence Jackson, founder and owner of Lawrence Jackson Lawn Service with 10+ years experience" class="founder-photo" width="400" height="400" loading="lazy" decoding="async">
                        </picture>
                    </div>

                    <div class="founder-info">
                        <h2>Meet Lawrence Jackson</h2>

                        <div class="founder-bio">
                            <p>
                                With over 10 years of experience in lawn care, Lawrence Jackson founded Lawrence Jackson Lawn Service with a simple mission: to provide St. Louis homeowners with exceptional lawn care services they can trust.
                            </p>
                            <p>
                                What started as a small operation with just a mower and a truck has grown into one of the most respected lawn care companies in the St. Louis area, serving hundreds of satisfied customers across multiple neighborhoods.
                            </p>
                            <p>
                                Lawrence's approach to lawn care is rooted in his deep understanding of Missouri's climate, soil conditions, and the unique challenges that St. Louis lawns face throughout the seasons.
                            </p>
                        </div>

                        <blockquote class="founder-quote">
                            "Every lawn has potential. My job is to unlock that potential and create outdoor spaces that families can enjoy and be proud of."
                        </blockquote>

                        <picture>
                            <source srcset="<?php echo BASE_URL; ?>/assets/images/lawrence-signature.webp" type="image/webp">
                            <img src="<?php echo BASE_URL; ?>/assets/images/lawrence-signature.jpg" alt="Lawrence Jackson signature" class="founder-signature" width="200" height="100" loading="lazy" decoding="async">
                        </picture>
                    </div>
                </div>
            </div>
        </section>

        <!-- Mission & Values Section -->
        <section class="mission-values">
            <div class="container">
                <h2 class="section-title">Our Mission & Values</h2>

                <p class="mission-statement">
                    To transform St. Louis lawns into beautiful, healthy outdoor spaces through expert care, sustainable practices, and exceptional customer service.
                </p>

                <div class="values-grid">
                    <!-- Quality Value -->
                    <div class="value-card">
                        <div class="value-icon">⭐</div>
                        <h3>Quality</h3>
                        <p class="value-description">
                            We never compromise on quality. Every service is performed with attention to detail and a commitment to excellence.
                        </p>
                    </div>

                    <!-- Integrity Value -->
                    <div class="value-card">
                        <div class="value-icon">🤝</div>
                        <h3>Integrity</h3>
                        <p class="value-description">
                            We believe in honest pricing, reliable service, and transparent communication with our customers.
                        </p>
                    </div>

                    <!-- Community Value -->
                    <div class="value-card">
                        <div class="value-icon">🏘️</div>
                        <h3>Community</h3>
                        <p class="value-description">
                            As a local St. Louis business, we're committed to giving back to the community that has supported us.
                        </p>
                    </div>

                    <!-- Sustainability Value -->
                    <div class="value-card">
                        <div class="value-icon">🌱</div>
                        <h3>Sustainability</h3>
                        <p class="value-description">
                            We use eco-friendly products and sustainable practices that protect the environment while creating beautiful lawns.
                        </p>
                    </div>
                </div>
            </div>
        </section>

        <!-- Timeline Section -->
        <section class="timeline">
            <div class="container">
                <h2 class="section-title">Our Journey</h2>

                <div class="timeline-container">
                    <div class="timeline-line"></div>

                    <!-- 2013 -->
                    <div class="timeline-event">
                        <div class="timeline-year">2013</div>
                        <div class="timeline-content">
                            <h3 class="timeline-title">Founded</h3>
                            <p class="timeline-description">
                                Lawrence Jackson Lawn Service was founded with a single mower and a vision to provide quality lawn care to St. Louis homeowners.
                            </p>
                        </div>
                    </div>

                    <!-- 2015 -->
                    <div class="timeline-event">
                        <div class="timeline-year">2015</div>
                        <div class="timeline-content">
                            <h3 class="timeline-title">Expanded Service Area</h3>
                            <p class="timeline-description">
                                Grew from serving just a few neighborhoods to covering most of St. Louis County and surrounding areas.
                            </p>
                        </div>
                    </div>

                    <!-- 2017 -->
                    <div class="timeline-event">
                        <div class="timeline-year">2017</div>
                        <div class="timeline-content">
                            <h3 class="timeline-title">Reached 100 Clients</h3>
                            <p class="timeline-description">
                                Celebrated serving our 100th client and expanded our team to meet growing demand.
                            </p>
                        </div>
                    </div>

                    <!-- 2019 -->
                    <div class="timeline-event">
                        <div class="timeline-year">2019</div>
                        <div class="timeline-content">
                            <h3 class="timeline-title">Eco-Friendly Certification</h3>
                            <p class="timeline-description">
                                Became certified in eco-friendly lawn care practices and introduced organic treatment options.
                            </p>
                        </div>
                    </div>

                    <!-- 2021 -->
                    <div class="timeline-event">
                        <div class="timeline-year">2021</div>
                        <div class="timeline-content">
                            <h3 class="timeline-title">500+ Happy Clients</h3>
                            <p class="timeline-description">
                                Reached the milestone of serving over 500 satisfied clients throughout the St. Louis area.
                            </p>
                        </div>
                    </div>

                    <!-- 2023 -->
                    <div class="timeline-event">
                        <div class="timeline-year">2023</div>
                        <div class="timeline-content">
                            <h3 class="timeline-title">10 Year Anniversary</h3>
                            <p class="timeline-description">
                                Celebrated a decade of providing exceptional lawn care services to the St. Louis community.
                            </p>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- Team Section -->
        <section class="team-section">
            <div class="container">
                <h2 class="section-title">Meet Our Team</h2>

                <div class="team-grid">
                    <!-- Lawrence Jackson -->
                    <div class="team-member">
                        <picture>
                            <source srcset="<?php echo BASE_URL; ?>/assets/images/lawrence-jackson-headshot.webp" type="image/webp">
                            <img src="<?php echo BASE_URL; ?>/assets/images/lawrence-jackson-headshot.jpg" alt="Lawrence Jackson, Founder & Owner of Lawrence Jackson Lawn Service" class="team-photo" width="400" height="400" loading="lazy" decoding="async">
                        </picture>
                        <h3 class="team-name">Lawrence Jackson</h3>
                        <p class="team-role">Founder & Owner</p>
                        <p class="team-bio">
                            With over 10 years of experience, Lawrence leads the team with expertise in all aspects of lawn care.
                        </p>
                    </div>

                    <!-- Team Member 2 -->
                    <div class="team-member">
                        <picture>
                            <source srcset="<?php echo BASE_URL; ?>/assets/images/team-member-1.webp" type="image/webp">
                            <img src="<?php echo BASE_URL; ?>/assets/images/team-member-1.jpg" alt="Michael Rodriguez, Lead Technician with 8 years of lawn care experience" class="team-photo" width="400" height="400" loading="lazy" decoding="async">
                        </picture>
                        <h3 class="team-name">Michael Rodriguez</h3>
                        <p class="team-role">Lead Technician</p>
                        <p class="team-bio">
                            Michael brings 8 years of lawn care experience and specializes in fertilization and weed control.
                        </p>
                    </div>

                    <!-- Team Member 3 -->
                    <div class="team-member">
                        <picture>
                            <source srcset="<?php echo BASE_URL; ?>/assets/images/team-member-2.webp" type="image/webp">
                            <img src="<?php echo BASE_URL; ?>/assets/images/team-member-2.jpg" alt="Sarah Chen, Customer Service Manager ensuring exceptional client experience" class="team-photo" width="400" height="400" loading="lazy" decoding="async">
                        </picture>
                        <h3 class="team-name">Sarah Chen</h3>
                        <p class="team-role">Customer Service Manager</p>
                        <p class="team-bio">
                            Sarah ensures every client has an exceptional experience from first contact to service completion.
                        </p>
                    </div>
                </div>
            </div>
        </section>

        <!-- Credentials Section -->
        <section class="credentials">
            <div class="container">
                <h2 class="section-title">Licensed, Certified, Insured</h2>

                <div class="credentials-grid">
                    <!-- License -->
                    <div class="credential-badge">
                        <div class="credential-icon">📋</div>
                        <h3 class="credential-name">Missouri Lawn Care License</h3>
                        <p class="credential-description">
                            Fully licensed to provide lawn care services throughout Missouri
                        </p>
                    </div>

                    <!-- Insurance -->
                    <div class="credential-badge">
                        <div class="credential-icon">🛡️</div>
                        <h3 class="credential-name">$1M Liability Insurance</h3>
                        <p class="credential-description">
                            Fully insured for your peace of mind and protection
                        </p>
                    </div>

                    <!-- Certification -->
                    <div class="credential-badge">
                        <div class="credential-icon">🌿</div>
                        <h3 class="credential-name">Eco-Friendly Certification</h3>
                        <p class="credential-description">
                            Certified in sustainable and environmentally friendly lawn care practices
                        </p>
                    </div>

                    <!-- Chamber -->
                    <div class="credential-badge">
                        <div class="credential-icon">🏢</div>
                        <h3 class="credential-name">Chamber of Commerce Member</h3>
                        <p class="credential-description">
                            Proud member of the St. Louis Regional Chamber of Commerce
                        </p>
                    </div>
                </div>
            </div>
        </section>

        <!-- Why Choose Us Section -->
        <section class="why-choose">
            <div class="container">
                <h2 class="section-title">Why St. Louis Homeowners Choose Us</h2>

                <div class="reasons-grid">
                    <!-- Local Expertise -->
                    <div class="reason-item">
                        <div class="reason-icon">📍</div>
                        <div class="reason-content">
                            <h3>Local Expertise</h3>
                            <p class="reason-description">
                                We understand St. Louis's unique climate, soil conditions, and seasonal challenges.
                            </p>
                        </div>
                    </div>

                    <!-- Licensed & Insured -->
                    <div class="reason-item">
                        <div class="reason-icon">✓</div>
                        <div class="reason-content">
                            <h3>Licensed & Insured</h3>
                            <p class="reason-description">
                                Fully licensed and insured for your protection and peace of mind.
                            </p>
                        </div>
                    </div>

                    <!-- Eco-Friendly -->
                    <div class="reason-item">
                        <div class="reason-icon">🌱</div>
                        <div class="reason-content">
                            <h3>Eco-Friendly</h3>
                            <p class="reason-description">
                                We use sustainable practices and environmentally friendly products.
                            </p>
                        </div>
                    </div>

                    <!-- Satisfaction Guarantee -->
                    <div class="reason-item">
                        <div class="reason-icon">💯</div>
                        <div class="reason-content">
                            <h3>Satisfaction Guarantee</h3>
                            <p class="reason-description">
                                We stand behind our work with a 100% satisfaction guarantee.
                            </p>
                        </div>
                    </div>

                    <!-- Competitive Pricing -->
                    <div class="reason-item">
                        <div class="reason-icon">💰</div>
                        <div class="reason-content">
                            <h3>Competitive Pricing</h3>
                            <p class="reason-description">
                                Fair, transparent pricing with no hidden fees or surprises.
                            </p>
                        </div>
                    </div>

                    <!-- Reliable Service -->
                    <div class="reason-item">
                        <div class="reason-icon">⏰</div>
                        <div class="reason-content">
                            <h3>Reliable Service</h3>
                            <p class="reason-description">
                                We show up on time, every time, and complete work as promised.
                            </p>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- Testimonial Highlight -->
        <section class="testimonial-highlight">
            <div class="container">
                <div class="featured-testimonial">
                    <div class="testimonial-customer">
                        <picture>
                            <source srcset="<?php echo BASE_URL; ?>/assets/images/testimonial-customer-4.webp" type="image/webp">
                            <img src="<?php echo BASE_URL; ?>/assets/images/testimonial-customer-4.jpg" alt="Robert Thompson, satisfied customer from Ladue with 3 years of service" class="testimonial-customer-photo" width="120" height="120" loading="lazy" decoding="async">
                        </picture>
                        <div class="testimonial-customer-info">
                            <div class="testimonial-customer-name">Robert Thompson</div>
                            <div class="testimonial-customer-location">Ladue</div>
                        </div>
                    </div>

                    <div class="testimonial-rating">★★★★★</div>

                    <p class="testimonial-quote">
                        "I've been using Lawrence Jackson Lawn Service for 3 years now, and they've consistently exceeded my expectations. My lawn has never looked better, and their team is always professional and courteous. I wouldn't trust anyone else with my lawn care needs!"
                    </p>

                    <a href="<?php echo BASE_URL; ?>/public/contact" class="testimonial-read-more">
                        Read More Reviews →
                    </a>
                </div>
            </div>
        </section>

        <!-- CTA Section -->
        <section class="about-cta">
            <div class="container">
                <h2>Ready to Work With Us?</h2>
                <p class="about-cta-subtitle">Experience the Lawrence Jackson difference</p>

                <div class="about-cta-buttons">
                    <a href="<?php echo BASE_URL; ?>/public/contact" class="btn btn-primary btn-large">
                        Get Free Quote
                    </a>
                    <a href="tel:+1<?php echo str_replace(['-', ' ', '(', ')'], '', BUSINESS_PHONE); ?>" class="btn btn-secondary btn-large">
                        Call <?php echo BUSINESS_PHONE; ?>
                    </a>
                </div>
            </div>
        </section>
    </main>

    <?php include __DIR__ . '/../includes/partials/footer.php'; ?>

    <script src="<?php echo get_asset_path('/assets/js/main', 'js'); ?>" defer></script>
</body>
</html>
