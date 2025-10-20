<?php
/**
 * Services Page - Lawrence Jackson Lawn Service
 * Detailed service layout with navigation
 * Based on design/code-exports/03-services/services-variant-1.html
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
$page_title = 'Professional Lawn Care Services | Lawrence Jackson Lawn Service';
$meta_description = 'Comprehensive lawn care services in St. Louis: lawn mowing, fertilization, aeration, and weed control. Expert care for beautiful, healthy lawns.';
$og_title = 'Professional Lawn Care Services | Lawrence Jackson Lawn Service';
$og_description = 'Comprehensive lawn care services in St. Louis: lawn mowing, fertilization, aeration, and weed control. Expert care for beautiful, healthy lawns.';
$og_image = BASE_URL . '/assets/images/placeholder-hero.jpg';
$canonical_url = BASE_URL . '/public/services';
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
        <section class="services-hero">
            <div class="services-hero-content">
                <h1>Professional Lawn Care Services</h1>
                <p class="services-hero-subtitle">
                    Comprehensive solutions for every lawn in St. Louis
                </p>

                <!-- Service Navigation Pills -->
                <div class="service-pills">
                    <a href="#mowing" class="service-pill">Mowing</a>
                    <a href="#fertilization" class="service-pill">Fertilization</a>
                    <a href="#aeration" class="service-pill">Aeration</a>
                    <a href="#weed-control" class="service-pill">Weed Control</a>
                </div>
            </div>
        </section>

        <!-- Lawn Mowing Service -->
        <section id="mowing" class="service-detail">
            <div class="container">
                <div class="service-header">
                    <div class="service-icon-large">🌱</div>
                    <div class="service-info">
                        <h2>Lawn Mowing</h2>
                        <p class="service-tagline">Professional mowing for a perfectly manicured lawn</p>
                        <div class="service-price-large">Starting at $35</div>
                        <a href="<?php echo BASE_URL; ?>/public/contact" class="service-cta-link">Get Exact Quote →</a>
                    </div>
                </div>

                <div class="service-content">
                    <div class="service-description">
                        <!-- What's Included -->
                        <div class="whats-included">
                            <h3>What's Included</h3>
                            <ul class="included-list">
                                <li class="included-item">
                                    <span class="checkmark-icon">✓</span>
                                    <span>Precision mowing with professional equipment</span>
                                </li>
                                <li class="included-item">
                                    <span class="checkmark-icon">✓</span>
                                    <span>Edging along sidewalks and driveways</span>
                                </li>
                                <li class="included-item">
                                    <span class="checkmark-icon">✓</span>
                                    <span>Trimming around obstacles and landscape beds</span>
                                </li>
                                <li class="included-item">
                                    <span class="checkmark-icon">✓</span>
                                    <span>Blowing clippings from hard surfaces</span>
                                </li>
                                <li class="included-item">
                                    <span class="checkmark-icon">✓</span>
                                    <span>Grass height adjusted for optimal health</span>
                                </li>
                            </ul>
                        </div>

                        <!-- Benefits -->
                        <div class="benefits">
                            <h3>Benefits</h3>
                            <ul class="benefits-list">
                                <li class="benefit-item">
                                    <span class="benefit-icon">✓</span>
                                    <span>Promotes healthier, denser grass growth</span>
                                </li>
                                <li class="benefit-item">
                                    <span class="benefit-icon">✓</span>
                                    <span>Enhances curb appeal and property value</span>
                                </li>
                                <li class="benefit-item">
                                    <span class="benefit-icon">✓</span>
                                    <span>Prevents weed growth and pest infestations</span>
                                </li>
                            </ul>
                        </div>

                        <!-- Best Time -->
                        <div class="best-time">
                            <h3>Best Time</h3>
                            <p>Regular mowing throughout the growing season (March-November), with more frequent mowing during peak growth periods (spring and early summer).</p>
                        </div>

                        <!-- Frequency -->
                        <div class="frequency">
                            <h3>Recommended Frequency</h3>
                            <p>Weekly during peak growing season, bi-weekly during slower growth periods.</p>
                        </div>
                    </div>

                    <div class="service-media">
                        <!-- Before/After Image -->
                        <div class="before-after-container">
                            <picture>
                                <source srcset="<?php echo BASE_URL; ?>/assets/images/before-after-mowing-1.webp" type="image/webp">
                                <img src="<?php echo BASE_URL; ?>/assets/images/before-after-mowing-1.jpg" alt="Lawn transformation before and after professional mowing service showing precision cutting and clean edges" class="before-after-image" width="800" height="400" loading="lazy" decoding="async">
                            </picture>
                            <div class="before-after-label">After Mowing Service</div>
                        </div>

                        <!-- Process Accordion -->
                        <div class="process-accordion">
                            <div class="process-step">
                                <div class="process-header">
                                    <div class="process-title">
                                        <span class="process-number">1</span>
                                        Assessment
                                    </div>
                                    <div class="process-toggle-icon">▼</div>
                                </div>
                                <div class="process-content">
                                    <p>We evaluate your lawn's condition and determine the optimal mowing height and pattern.</p>
                                </div>
                            </div>

                            <div class="process-step">
                                <div class="process-header">
                                    <div class="process-title">
                                        <span class="process-number">2</span>
                                        Mowing
                                    </div>
                                    <div class="process-toggle-icon">▼</div>
                                </div>
                                <div class="process-content">
                                    <p>We mow your lawn using professional equipment, alternating mowing patterns each visit to promote healthy growth.</p>
                                </div>
                            </div>

                            <div class="process-step">
                                <div class="process-header">
                                    <div class="process-title">
                                        <span class="process-number">3</span>
                                        Detail Work
                                    </div>
                                    <div class="process-toggle-icon">▼</div>
                                </div>
                                <div class="process-content">
                                    <p>We edge along hard surfaces, trim around obstacles, and blow away all clippings for a clean finish.</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- FAQ -->
                <div class="faq-section">
                    <h3>Frequently Asked Questions About Lawn Mowing</h3>
                    <div class="faq-list">
                        <div class="faq-item">
                            <div class="faq-question">
                                <span class="faq-text">How often should I mow my lawn?</span>
                                <span class="faq-toggle-icon">▼</span>
                            </div>
                            <div class="faq-answer">
                                <p>During peak growing season (spring and early summer), weekly mowing is ideal. During slower growth periods, bi-weekly mowing is usually sufficient.</p>
                            </div>
                        </div>

                        <div class="faq-item">
                            <div class="faq-question">
                                <span class="faq-text">What's the optimal mowing height?</span>
                                <span class="faq-toggle-icon">▼</span>
                            </div>
                            <div class="faq-answer">
                                <p>For most St. Louis lawns, we recommend keeping grass at 2.5-3 inches tall. This height promotes healthy root development and helps prevent weeds.</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- Fertilization Service -->
        <section id="fertilization" class="service-detail">
            <div class="container">
                <div class="service-header">
                    <div class="service-icon-large">🌿</div>
                    <div class="service-info">
                        <h2>Fertilization</h2>
                        <p class="service-tagline">Custom fertilization programs for vibrant, healthy lawns</p>
                        <div class="service-price-large">Starting at $50</div>
                        <a href="<?php echo BASE_URL; ?>/public/contact" class="service-cta-link">Get Exact Quote →</a>
                    </div>
                </div>

                <div class="service-content">
                    <div class="service-description">
                        <!-- What's Included -->
                        <div class="whats-included">
                            <h3>What's Included</h3>
                            <ul class="included-list">
                                <li class="included-item">
                                    <span class="checkmark-icon">✓</span>
                                    <span>Soil analysis and customized fertilization plan</span>
                                </li>
                                <li class="included-item">
                                    <span class="checkmark-icon">✓</span>
                                    <span>Premium slow-release fertilizers</span>
                                </li>
                                <li class="included-item">
                                    <span class="checkmark-icon">✓</span>
                                    <span>Seasonal applications (4-6 times per year)</span>
                                </li>
                                <li class="included-item">
                                    <span class="checkmark-icon">✓</span>
                                    <span>Weed control applications as needed</span>
                                </li>
                                <li class="included-item">
                                    <span class="checkmark-icon">✓</span>
                                    <span>Organic and conventional options available</span>
                                </li>
                            </ul>
                        </div>

                        <!-- Benefits -->
                        <div class="benefits">
                            <h3>Benefits</h3>
                            <ul class="benefits-list">
                                <li class="benefit-item">
                                    <span class="benefit-icon">✓</span>
                                    <span>Promotes deep root growth and drought resistance</span>
                                </li>
                                <li class="benefit-item">
                                    <span class="benefit-icon">✓</span>
                                    <span>Enhances green color and overall lawn health</span>
                                </li>
                                <li class="benefit-item">
                                    <span class="benefit-icon">✓</span>
                                    <span>Reduces weed growth and disease susceptibility</span>
                                </li>
                            </ul>
                        </div>

                        <!-- Best Time -->
                        <div class="best-time">
                            <h3>Best Time</h3>
                            <p>Early spring (March-April) for initial application, with follow-up applications every 6-8 weeks through the growing season.</p>
                        </div>

                        <!-- Frequency -->
                        <div class="frequency">
                            <h3>Recommended Frequency</h3>
                            <p>4-6 applications per year, timed to your lawn's specific needs and growing conditions.</p>
                        </div>
                    </div>

                    <div class="service-media">
                        <!-- Before/After Image -->
                        <div class="before-after-container">
                            <picture>
                                <source srcset="<?php echo BASE_URL; ?>/assets/images/before-after-fertilization-1.webp" type="image/webp">
                                <img src="<?php echo BASE_URL; ?>/assets/images/before-after-fertilization-1.jpg" alt="Lawn transformation before and after fertilization program showing improved color and health" class="before-after-image" width="800" height="400" loading="lazy" decoding="async">
                            </picture>
                            <div class="before-after-label">After Fertilization Program</div>
                        </div>

                        <!-- Process Accordion -->
                        <div class="process-accordion">
                            <div class="process-step">
                                <div class="process-header">
                                    <div class="process-title">
                                        <span class="process-number">1</span>
                                        Soil Analysis
                                    </div>
                                    <div class="process-toggle-icon">▼</div>
                                </div>
                                <div class="process-content">
                                    <p>We test your soil's pH and nutrient levels to create a customized fertilization plan.</p>
                                </div>
                            </div>

                            <div class="process-step">
                                <div class="process-header">
                                    <div class="process-title">
                                        <span class="process-number">2</span>
                                        Application
                                    </div>
                                    <div class="process-toggle-icon">▼</div>
                                </div>
                                <div class="process-content">
                                    <p>We apply the appropriate fertilizer using professional equipment for even coverage.</p>
                                </div>
                            </div>

                            <div class="process-step">
                                <div class="process-header">
                                    <div class="process-title">
                                        <span class="process-number">3</span>
                                        Monitoring
                                    </div>
                                    <div class="process-toggle-icon">▼</div>
                                </div>
                                <div class="process-content">
                                    <p>We monitor your lawn's response and adjust the program as needed throughout the season.</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- FAQ -->
                <div class="faq-section">
                    <h3>Frequently Asked Questions About Fertilization</h3>
                    <div class="faq-list">
                        <div class="faq-item">
                            <div class="faq-question">
                                <span class="faq-text">Is organic fertilization better than conventional?</span>
                                <span class="faq-toggle-icon">▼</span>
                            </div>
                            <div class="faq-answer">
                                <p>Both have benefits. Organic fertilizers improve soil health over time but work more slowly. Conventional fertilizers provide faster results. We can help you choose the best option for your lawn.</p>
                            </div>
                        </div>

                        <div class="faq-item">
                            <div class="faq-question">
                                <span class="faq-text">How soon will I see results after fertilization?</span>
                                <span class="faq-toggle-icon">▼</span>
                            </div>
                            <div class="faq-answer">
                                <p>With conventional fertilizers, you'll typically see greening within 7-10 days. Organic fertilizers may take 2-3 weeks to show visible results.</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- Aeration Service -->
        <section id="aeration" class="service-detail">
            <div class="container">
                <div class="service-header">
                    <div class="service-icon-large">💨</div>
                    <div class="service-info">
                        <h2>Aeration</h2>
                        <p class="service-tagline">Core aeration to relieve soil compaction and improve lawn health</p>
                        <div class="service-price-large">Starting at $75</div>
                        <a href="<?php echo BASE_URL; ?>/public/contact" class="service-cta-link">Get Exact Quote →</a>
                    </div>
                </div>

                <div class="service-content">
                    <div class="service-description">
                        <!-- What's Included -->
                        <div class="whats-included">
                            <h3>What's Included</h3>
                            <ul class="included-list">
                                <li class="included-item">
                                    <span class="checkmark-icon">✓</span>
                                    <span>Core aeration with professional equipment</span>
                                </li>
                                <li class="included-item">
                                    <span class="checkmark-icon">✓</span>
                                    <span>Removal of soil plugs for optimal results</span>
                                </li>
                                <li class="included-item">
                                    <span class="checkmark-icon">✓</span>
                                    <span>Double-pass aeration for heavily compacted areas</span>
                                </li>
                                <li class="included-item">
                                    <span class="checkmark-icon">✓</span>
                                    <span>Pre- and post-aeration lawn assessment</span>
                                </li>
                                <li class="included-item">
                                    <span class="checkmark-icon">✓</span>
                                    <span>Recommendations for post-aeration care</span>
                                </li>
                            </ul>
                        </div>

                        <!-- Benefits -->
                        <div class="benefits">
                            <h3>Benefits</h3>
                            <ul class="benefits-list">
                                <li class="benefit-item">
                                    <span class="benefit-icon">✓</span>
                                    <span>Relieves soil compaction and improves water absorption</span>
                                </li>
                                <li class="benefit-item">
                                    <span class="benefit-icon">✓</span>
                                    <span>Enhances root growth and nutrient uptake</span>
                                </li>
                                <li class="benefit-item">
                                    <span class="benefit-icon">✓</span>
                                    <span>Reduces thatch buildup and improves soil health</span>
                                </li>
                            </ul>
                        </div>

                        <!-- Best Time -->
                        <div class="best-time">
                            <h3>Best Time</h3>
                            <p>Early fall (September-October) or early spring (March-April) when grass is actively growing and can recover quickly.</p>
                        </div>

                        <!-- Frequency -->
                        <div class="frequency">
                            <h3>Recommended Frequency</h3>
                            <p>Annually for most lawns. Twice per year for heavily compacted lawns or those with heavy clay soil.</p>
                        </div>
                    </div>

                    <div class="service-media">
                        <!-- Before/After Image -->
                        <div class="before-after-container">
                            <picture>
                                <source srcset="<?php echo BASE_URL; ?>/assets/images/before-after-aeration-1.webp" type="image/webp">
                                <img src="<?php echo BASE_URL; ?>/assets/images/before-after-aeration-1.jpg" alt="Lawn transformation before and after core aeration service showing improved soil health and grass density" class="before-after-image" width="800" height="400" loading="lazy" decoding="async">
                            </picture>
                            <div class="before-after-label">After Core Aeration</div>
                        </div>

                        <!-- Process Accordion -->
                        <div class="process-accordion">
                            <div class="process-step">
                                <div class="process-header">
                                    <div class="process-title">
                                        <span class="process-number">1</span>
                                        Preparation
                                    </div>
                                    <div class="process-toggle-icon">▼</div>
                                </div>
                                <div class="process-content">
                                    <p>We water your lawn 1-2 days before aeration (if needed) and mark any irrigation systems or underground utilities.</p>
                                </div>
                            </div>

                            <div class="process-step">
                                <div class="process-header">
                                    <div class="process-title">
                                        <span class="process-number">2</span>
                                        Aeration
                                    </div>
                                    <div class="process-toggle-icon">▼</div>
                                </div>
                                <div class="process-content">
                                    <p>We use professional core aerators to remove small plugs of soil, creating channels for air, water, and nutrients.</p>
                                </div>
                            </div>

                            <div class="process-step">
                                <div class="process-header">
                                    <div class="process-title">
                                        <span class="process-number">3</span>
                                        Cleanup
                                    </div>
                                    <div class="process-toggle-icon">▼</div>
                                </div>
                                <div class="process-content">
                                    <p>Soil plugs are left on the lawn to decompose and return nutrients to the soil. We clean any hard surfaces.</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- FAQ -->
                <div class="faq-section">
                    <h3>Frequently Asked Questions About Aeration</h3>
                    <div class="faq-list">
                        <div class="faq-item">
                            <div class="faq-question">
                                <span class="faq-text">How long does it take for the soil plugs to disappear?</span>
                                <span class="faq-toggle-icon">▼</span>
                            </div>
                            <div class="faq-answer">
                                <p>Soil plugs typically break down and disappear within 2-3 weeks, returning valuable nutrients to your lawn.</p>
                            </div>
                        </div>

                        <div class="faq-item">
                            <div class="faq-question">
                                <span class="faq-text">Should I fertilize after aeration?</span>
                                <span class="faq-toggle-icon">▼</span>
                            </div>
                            <div class="faq-answer">
                                <p>Yes! Aeration creates perfect channels for fertilizer and water to reach the root zone. We recommend fertilizing within 1-2 weeks of aeration.</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- Weed Control Service -->
        <section id="weed-control" class="service-detail">
            <div class="container">
                <div class="service-header">
                    <div class="service-icon-large">🚫</div>
                    <div class="service-info">
                        <h2>Weed Control</h2>
                        <p class="service-tagline">Targeted weed control treatments for a pristine lawn</p>
                        <div class="service-price-large">Starting at $40</div>
                        <a href="<?php echo BASE_URL; ?>/public/contact" class="service-cta-link">Get Exact Quote →</a>
                    </div>
                </div>

                <div class="service-content">
                    <div class="service-description">
                        <!-- What's Included -->
                        <div class="whats-included">
                            <h3>What's Included</h3>
                            <ul class="included-list">
                                <li class="included-item">
                                    <span class="checkmark-icon">✓</span>
                                    <span>Identification of weed species and infestation level</span>
                                </li>
                                <li class="included-item">
                                    <span class="checkmark-icon">✓</span>
                                    <span>Selective herbicide applications (safe for grass)</span>
                                </li>
                                <li class="included-item">
                                    <span class="checkmark-icon">✓</span>
                                    <span>Pre-emergent and post-emergent treatments</span>
                                </li>
                                <li class="included-item">
                                    <span class="checkmark-icon">✓</span>
                                    <span>Spot treatments for problem areas</span>
                                </li>
                                <li class="included-item">
                                    <span class="checkmark-icon">✓</span>
                                    <span>Follow-up monitoring and re-treatment as needed</span>
                                </li>
                            </ul>
                        </div>

                        <!-- Benefits -->
                        <div class="benefits">
                            <h3>Benefits</h3>
                            <ul class="benefits-list">
                                <li class="benefit-item">
                                    <span class="benefit-icon">✓</span>
                                    <span>Eliminates competition for water and nutrients</span>
                                </li>
                                <li class="benefit-item">
                                    <span class="benefit-icon">✓</span>
                                    <span>Enhances overall lawn appearance and health</span>
                                </li>
                                <li class="benefit-item">
                                    <span class="benefit-icon">✓</span>
                                    <span>Prevents weed spread and seed production</span>
                                </li>
                            </ul>
                        </div>

                        <!-- Best Time -->
                        <div class="best-time">
                            <h3>Best Time</h3>
                            <p>Early spring (March-April) for pre-emergent treatments, and throughout the growing season for post-emergent control as needed.</p>
                        </div>

                        <!-- Frequency -->
                        <div class="frequency">
                            <h3>Recommended Frequency</h3>
                            <p>Pre-emergent treatment once in early spring, with post-emergent treatments every 4-6 weeks as needed during the growing season.</p>
                        </div>
                    </div>

                    <div class="service-media">
                        <!-- Before/After Image -->
                        <div class="before-after-container">
                            <picture>
                                <source srcset="<?php echo BASE_URL; ?>/assets/images/before-after-weed-control-1.webp" type="image/webp">
                                <img src="<?php echo BASE_URL; ?>/assets/images/before-after-weed-control-1.jpg" alt="Lawn transformation before and after weed control treatment showing elimination of weeds and healthy grass" class="before-after-image" width="800" height="400" loading="lazy" decoding="async">
                            </picture>
                            <div class="before-after-label">After Weed Control Treatment</div>
                        </div>

                        <!-- Process Accordion -->
                        <div class="process-accordion">
                            <div class="process-step">
                                <div class="process-header">
                                    <div class="process-title">
                                        <span class="process-number">1</span>
                                        Assessment
                                    </div>
                                    <div class="process-toggle-icon">▼</div>
                                </div>
                                <div class="process-content">
                                    <p>We identify weed species and determine the most effective treatment approach for your specific situation.</p>
                                </div>
                            </div>

                            <div class="process-step">
                                <div class="process-header">
                                    <div class="process-title">
                                        <span class="process-number">2</span>
                                        Treatment
                                    </div>
                                    <div class="process-toggle-icon">▼</div>
                                </div>
                                <div class="process-content">
                                    <p>We apply selective herbicides using professional equipment for precise, effective coverage.</p>
                                </div>
                            </div>

                            <div class="process-step">
                                <div class="process-header">
                                    <div class="process-title">
                                        <span class="process-number">3</span>
                                        Follow-up
                                    </div>
                                    <div class="process-toggle-icon">▼</div>
                                </div>
                                <div class="process-content">
                                    <p>We monitor results and provide additional treatments as needed to maintain a weed-free lawn.</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- FAQ -->
                <div class="faq-section">
                    <h3>Frequently Asked Questions About Weed Control</h3>
                    <div class="faq-list">
                        <div class="faq-item">
                            <div class="faq-question">
                                <span class="faq-text">Are the herbicides you use safe for pets and children?</span>
                                <span class="faq-toggle-icon">▼</span>
                            </div>
                            <div class="faq-answer">
                                <p>Yes! We use EPA-approved herbicides and follow all safety guidelines. We recommend keeping pets and children off treated areas for 24 hours after application.</p>
                            </div>
                        </div>

                        <div class="faq-item">
                            <div class="faq-question">
                                <span class="faq-text">How long does it take to see results?</span>
                                <span class="faq-toggle-icon">▼</span>
                            </div>
                            <div class="faq-answer">
                                <p>Most weeds begin to show signs of stress within 7-10 days, with complete control achieved within 2-3 weeks depending on the weed species and weather conditions.</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- Service Packages Section -->
        <section class="service-packages">
            <div class="container">
                <h2 class="section-title">Save with Our Service Packages</h2>

                <div class="package-cards">
                    <!-- Basic Package -->
                    <div class="package-card">
                        <h3 class="package-name">Basic Package</h3>
                        <div class="package-original-price">$160/month</div>
                        <div class="package-price">$120/month</div>
                        <div class="package-period">Billed monthly</div>

                        <ul class="package-features">
                            <li class="package-feature">
                                <span class="checkmark-icon">✓</span>
                                <span>Weekly lawn mowing</span>
                            </li>
                            <li class="package-feature">
                                <span class="checkmark-icon">✓</span>
                                <span>Edging and trimming</span>
                            </li>
                            <li class="package-feature">
                                <span class="checkmark-icon">✓</span>
                                <span>Clipping cleanup</span>
                            </li>
                        </ul>

                        <div class="package-cta">
                            <a href="<?php echo BASE_URL; ?>/public/contact" class="btn btn-primary">Choose Package</a>
                        </div>
                    </div>

                    <!-- Complete Package -->
                    <div class="package-card popular">
                        <div class="popular-badge">Most Popular</div>
                        <h3 class="package-name">Complete Package</h3>
                        <div class="package-original-price">$240/month</div>
                        <div class="package-price">$180/month</div>
                        <div class="package-period">Billed monthly</div>

                        <ul class="package-features">
                            <li class="package-feature">
                                <span class="checkmark-icon">✓</span>
                                <span>Everything in Basic Package</span>
                            </li>
                            <li class="package-feature">
                                <span class="checkmark-icon">✓</span>
                                <span>Fertilization (4 times per year)</span>
                            </li>
                            <li class="package-feature">
                                <span class="checkmark-icon">✓</span>
                                <span>Weed control treatments</span>
                            </li>
                        </ul>

                        <div class="savings-badge">Save $60/month!</div>

                        <div class="package-cta">
                            <a href="<?php echo BASE_URL; ?>/public/contact" class="btn btn-primary">Choose Package</a>
                        </div>
                    </div>

                    <!-- Premium Package -->
                    <div class="package-card">
                        <h3 class="package-name">Premium Package</h3>
                        <div class="package-original-price">$320/month</div>
                        <div class="package-price">$250/month</div>
                        <div class="package-period">Billed monthly</div>

                        <ul class="package-features">
                            <li class="package-feature">
                                <span class="checkmark-icon">✓</span>
                                <span>Everything in Complete Package</span>
                            </li>
                            <li class="package-feature">
                                <span class="checkmark-icon">✓</span>
                                <span>Annual core aeration</span>
                            </li>
                            <li class="package-feature">
                                <span class="checkmark-icon">✓</span>
                                <span>Priority scheduling</span>
                            </li>
                            <li class="package-feature">
                                <span class="checkmark-icon">✓</span>
                                <span>Seasonal lawn treatments</span>
                            </li>
                        </ul>

                        <div class="savings-badge">Save $70/month!</div>

                        <div class="package-cta">
                            <a href="<?php echo BASE_URL; ?>/public/contact" class="btn btn-primary">Choose Package</a>
                        </div>
                    </div>
                </div>

                <p class="text-center mt-lg">
                    <a href="<?php echo BASE_URL; ?>/public/contact">Customize Your Package →</a>
                </p>
            </div>
        </section>

        <!-- Seasonal Guide Section -->
        <section class="seasonal-guide">
            <div class="container">
                <h2 class="section-title">Year-Round Lawn Care Guide</h2>

                <div class="season-cards">
                    <!-- Spring -->
                    <div class="season-card">
                        <div class="season-icon">🌸</div>
                        <h3 class="season-name">Spring</h3>
                        <p class="season-services">
                            Start mowing, apply pre-emergent weed control, fertilize, and aerate if needed.
                        </p>
                    </div>

                    <!-- Summer -->
                    <div class="season-card">
                        <div class="season-icon">☀️</div>
                        <h3 class="season-name">Summer</h3>
                        <p class="season-services">
                            Regular mowing, spot weed control, and proper watering to maintain lawn health.
                        </p>
                    </div>

                    <!-- Fall -->
                    <div class="season-card">
                        <div class="season-icon">🍂</div>
                        <h3 class="season-name">Fall</h3>
                        <p class="season-services">
                            Continue mowing, apply fall fertilizer, aerate, and overseed if needed.
                        </p>
                    </div>

                    <!-- Winter -->
                    <div class="season-card">
                        <div class="season-icon">❄️</div>
                        <h3 class="season-name">Winter</h3>
                        <p class="season-services">
                            Lawn dormancy, minimal maintenance, planning for spring services.
                        </p>
                    </div>
                </div>
            </div>
        </section>

        <!-- Bottom CTA Section -->
        <section class="services-bottom-cta">
            <div class="container">
                <h2>Ready to Get Started?</h2>
                <p class="services-bottom-cta-subtitle">Choose your service and schedule your first appointment today</p>

                <a href="<?php echo BASE_URL; ?>/public/contact" class="btn btn-primary btn-large services-bottom-cta-button">
                    Get Free Quote
                </a>

                <p class="services-bottom-cta-phone">Or call us: <a href="tel:+1<?php echo str_replace(['-', ' ', '(', ')'], '', BUSINESS_PHONE); ?>"><?php echo BUSINESS_PHONE; ?></a></p>
            </div>
        </section>
    </main>

    <?php include __DIR__ . '/../includes/partials/footer.php'; ?>

    <script src="<?php echo get_asset_path('/assets/js/main', 'js'); ?>" defer></script>
</body>
</html>
