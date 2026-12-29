<?php
/**
 * Services Page - Lawrence Jackson Lawn Service
 * Dynamic block rendering with fallback service cards
 */

// Define security constant
define('LJ_LAWN_SERVICE', true);

// Include security headers
require_once __DIR__ . '/../includes/headers.php';

// Include configuration
require_once __DIR__ . '/../includes/config.php';

// Include meta tags helper
require_once __DIR__ . '/../includes/partials/meta-tags.php';

// Content helpers
require_once __DIR__ . '/../includes/content.php';
require_once __DIR__ . '/../includes/partials/content-renderer.php';

// Set page-specific variables
$page_title = 'Professional Lawn Care Services | Lawrence Jackson Lawn Service';
$meta_description = 'Comprehensive lawn care services in St. Louis: lawn mowing, fertilization, aeration, and weed control. Expert care for beautiful, healthy lawns.';
$og_title = 'Professional Lawn Care Services | Lawrence Jackson Lawn Service';
$og_description = 'Comprehensive lawn care services in St. Louis: lawn mowing, fertilization, aeration, and weed control. Expert care for beautiful, healthy lawns.';
$og_image = BASE_URL . '/assets/images/placeholder-hero.jpg';
$canonical_url = BASE_URL . '/services.php';

$services_sections = get_page_sections('services', 'published');
$has_custom_content = !empty($services_sections);

$fallback_services = [
    [
        'name' => 'Lawn Mowing',
        'tagline' => 'Professional mowing for a manicured lawn',
        'price' => 'Starting at $35',
        'items' => [
            'Precision mowing, edging, and trimming',
            'Grass height adjusted for optimal health',
            'Clean-up of clippings from hard surfaces'
        ]
    ],
    [
        'name' => 'Fertilization',
        'tagline' => 'Custom programs for vibrant, healthy lawns',
        'price' => 'Starting at $50',
        'items' => [
            'Soil analysis and seasonal treatments',
            'Premium slow-release fertilizers',
            'Weed control as needed'
        ]
    ],
    [
        'name' => 'Aeration',
        'tagline' => 'Relieve compaction and boost root growth',
        'price' => 'Starting at $75',
        'items' => [
            'Core aeration with professional equipment',
            'Improves water and nutrient absorption',
            'Best paired with overseeding'
        ]
    ],
    [
        'name' => 'Weed Control',
        'tagline' => 'Pre- and post-emergent treatments',
        'price' => 'Starting at $40',
        'items' => [
            'Targeted weed identification and treatment',
            'Family- and pet-safe once dry',
            'Seasonal programs available'
        ]
    ],
];
if (defined('LJ_REDESIGN')) {
    require __DIR__ . '/../includes/redesign/page.php';
    return;
}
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
        <?php if ($has_custom_content): ?>
            <?php render_page_sections($services_sections, 'services'); ?>
        <?php else: ?>
            <section class="services-hero">
                <div class="services-hero-content">
                    <h1>Professional Lawn Care Services</h1>
                    <p class="services-hero-subtitle">
                        Comprehensive solutions for every lawn in St. Louis
                    </p>
                    <div class="service-pills">
                        <a href="#services" class="service-pill">Our Services</a>
                        <a href="#faq" class="service-pill">FAQs</a>
                        <a href="#cta" class="service-pill">Get a Quote</a>
                    </div>
                </div>
            </section>

            <section id="services" class="services-grid-section">
                <div class="container">
                    <h2 class="section-title">What We Offer</h2>
                    <div class="reasons-grid">
                        <?php foreach ($fallback_services as $card): ?>
                            <div class="reason-item">
                                <div class="reason-content">
                                    <h3><?php echo htmlspecialchars($card['name']); ?></h3>
                                    <p class="reason-description"><?php echo htmlspecialchars($card['tagline']); ?></p>
                                    <p class="service-price-large"><?php echo htmlspecialchars($card['price']); ?></p>
                                    <ul class="included-list">
                                        <?php foreach ($card['items'] as $item): ?>
                                            <li class="included-item"><span class="checkmark-icon">✓</span><span><?php echo htmlspecialchars($item); ?></span></li>
                                        <?php endforeach; ?>
                                    </ul>
                                    <a href="<?php echo BASE_URL; ?>/contact.php" class="service-cta-link">Get Exact Quote →</a>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                </div>
            </section>

            <section id="faq" class="faq-section">
                <div class="container">
                    <h2 class="section-title">Frequently Asked Questions</h2>
                    <div class="faq-list">
                        <div class="faq-item">
                            <div class="faq-question">
                                <span class="faq-text">Do you offer seasonal packages?</span>
                                <span class="faq-toggle-icon">▼</span>
                            </div>
                            <div class="faq-answer">
                                <p>Yes. We bundle mowing, fertilization, weed control, and aeration for a discounted rate.</p>
                            </div>
                        </div>
                        <div class="faq-item">
                            <div class="faq-question">
                                <span class="faq-text">Are your treatments safe for pets and kids?</span>
                                <span class="faq-toggle-icon">▼</span>
                            </div>
                            <div class="faq-answer">
                                <p>We use family-safe products and advise keeping pets and children off the lawn until applications are dry.</p>
                            </div>
                        </div>
                    </div>
                </div>
            </section>

            <section id="cta" class="services-bottom-cta">
                <div class="container">
                    <h2>Ready to Get Started?</h2>
                    <p class="services-bottom-cta-subtitle">Choose your service and schedule your first appointment today</p>

                    <a href="<?php echo BASE_URL; ?>/contact.php" class="btn btn-primary btn-large services-bottom-cta-button">
                        Get Free Quote
                    </a>

                    <p class="services-bottom-cta-phone">Or call us: <a href="tel:+1<?php echo str_replace(['-', ' ', '(', ')'], '', BUSINESS_PHONE); ?>"><?php echo BUSINESS_PHONE; ?></a></p>
                </div>
            </section>
        <?php endif; ?>
    </main>

    <?php include __DIR__ . '/../includes/partials/footer.php'; ?>

    <script src="<?php echo get_asset_path('/assets/js/main', 'js'); ?>?v=<?php echo time(); ?>" defer></script>
</body>
</html>
