<?php
/**
 * Footer Partial
 * Reusable footer component for all public pages
 * Includes contact info, quick links, and social media
 */

// Security check
if (!defined('LJ_LAWN_SERVICE')) {
    exit('Direct access to this file is not allowed.');
}

// Include config for constants
require_once __DIR__ . '/../config.php';

// Include auth for user session check (for live chat visitor info)
require_once __DIR__ . '/../auth.php';

// Include analytics tracking
require_once __DIR__ . '/../analytics.php';

// Track this page view
$_page_path = $_SERVER['REQUEST_URI'] ?? '/';
$_page_title = $page_title ?? '';
track_page_view($_page_path, $_page_title);

// Get current year
$current_year = date('Y');

$logo_candidates = [
    ['rel' => '/assets/images/lj-lawn-service-logo.webp', 'type' => 'image/webp'],
    ['rel' => '/assets/images/lj-lawn-service-logo.png', 'type' => 'image/png'],
];
$logo_sources = [];
$logo_fallback_rel = null;
foreach ($logo_candidates as $candidate) {
    $candidate_file = __DIR__ . '/../../public' . $candidate['rel'];
    if (is_file($candidate_file)) {
        $logo_sources[] = $candidate;
        if ($candidate['type'] === 'image/png') {
            $logo_fallback_rel = $candidate['rel'];
        } elseif ($logo_fallback_rel === null) {
            $logo_fallback_rel = $candidate['rel'];
        }
    }
}
$has_logo_image = !empty($logo_sources) && is_string($logo_fallback_rel) && $logo_fallback_rel !== '';
?>

<footer class="site-footer" role="contentinfo">
    <div class="footer-content">
        <!-- About Section -->
        <div class="footer-section footer-about">
            <a href="<?php echo BASE_URL; ?>/" class="footer-logo <?php echo $has_logo_image ? 'footer-logo--image' : ''; ?>">
                <?php if ($has_logo_image): ?>
                    <picture class="footer-logo-picture">
                        <?php foreach ($logo_sources as $source): ?>
                            <source srcset="<?php echo BASE_URL . $source['rel']; ?>" type="<?php echo $source['type']; ?>">
                        <?php endforeach; ?>
                        <img
                            src="<?php echo BASE_URL . $logo_fallback_rel; ?>"
                            alt="<?php echo defined('SITE_NAME') ? SITE_NAME : 'Lawrence Jackson Lawn Service'; ?>"
                            class="footer-logo-image"
                            width="240"
                            height="48"
                            loading="lazy"
                            decoding="async"
                        >
                    </picture>
                <?php else: ?>
                    <?php echo defined('SITE_NAME') ? SITE_NAME : 'Lawrence Jackson Lawn Service'; ?>
                <?php endif; ?>
            </a>
            <p class="footer-tagline">
                Your trusted St. Louis lawn care experts
            </p>

            <!-- Social Media -->
            <div class="footer-social">
                <a href="#" class="social-link" aria-label="Facebook" target="_blank" rel="noopener">
                    <svg width="20" height="20" viewBox="0 0 24 24" fill="currentColor">
                        <path d="M24 12.073c0-6.627-5.373-12-12-12s-12 5.373-12 12c0 5.99 4.388 10.954 10.125 11.854v-8.385H7.078v-3.47h3.047V9.43c0-3.007 1.792-4.669 4.533-4.669 1.312 0 2.686.235 2.686.235v2.953H15.83c-1.491 0-1.956.925-1.956 1.874v2.25h3.328l-.532 3.47h-2.796v8.385C19.612 23.027 24 18.062 24 12.073z"/>
                    </svg>
                </a>
                <a href="#" class="social-link" aria-label="Instagram" target="_blank" rel="noopener">
                    <svg width="20" height="20" viewBox="0 0 24 24" fill="currentColor">
                        <path d="M12 2.163c3.204 0 3.584.012 4.85.07 3.252.148 4.771 1.691 4.919 4.919.058 1.265.069 1.645.069 4.849 0 3.205-.012 3.584-.069 4.849-.149 3.225-1.664 4.771-4.919 4.919-1.266.058-1.644.07-4.85.07-3.204 0-3.584-.012-4.849-.07-3.26-.149-4.771-1.699-4.919-4.92-.058-1.265-.07-1.644-.07-4.849 0-3.204.013-3.583.07-4.849.149-3.227 1.664-4.771 4.919-4.919 1.266-.057 1.645-.069 4.849-.069zm0-2.163c-3.259 0-3.667.014-4.947.072-4.358.2-6.78 2.618-6.98 6.98-.059 1.281-.073 1.689-.073 4.948 0 3.259.014 3.668.072 4.948.2 4.358 2.618 6.78 6.98 6.98 1.281.058 1.689.072 4.948.072 3.259 0 3.668-.014 4.948-.072 4.354-.2 6.782-2.618 6.979-6.98.059-1.28.073-1.689.073-4.948 0-3.259-.014-3.667-.072-4.947-.196-4.354-2.617-6.78-6.979-6.98-1.281-.059-1.69-.073-4.949-.073zM5.838 12a6.162 6.162 0 1112.324 0 6.162 6.162 0 01-12.324 0zM12 16a4 4 0 110-8 4 4 0 010 8zm4.965-10.405a1.44 1.44 0 112.881.001 1.44 1.44 0 01-2.881-.001z"/>
                    </svg>
                </a>
                <a href="#" class="social-link" aria-label="Google Business" target="_blank" rel="noopener">
                    <svg width="20" height="20" viewBox="0 0 24 24" fill="currentColor">
                        <path d="M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2zm0 18c-4.41 0-8-3.59-8-8s3.59-8 8-8 8 3.59 8 8-3.59 8-8 8zm-1-13h2v6h-2zm0 8h2v2h-2z"/>
                    </svg>
                </a>
            </div>
        </div>

        <!-- Quick Links Section -->
        <div class="footer-section footer-links">
            <h3 class="footer-heading">Quick Links</h3>
            <nav aria-label="Footer navigation">
                <ul class="footer-nav">
                    <li>
                        <a href="<?php echo BASE_URL; ?>/" class="footer-link">
                            Home
                        </a>
                    </li>
                    <li>
                        <a href="<?php echo BASE_URL; ?>/about" class="footer-link">
                            About
                        </a>
                    </li>
                    <li>
                        <a href="<?php echo BASE_URL; ?>/services" class="footer-link">
                            Services
                        </a>
                    </li>
                    <li>
                        <a href="<?php echo BASE_URL; ?>/careers.php" class="footer-link">
                            Careers
                        </a>
                    </li>
                    <li>
                        <a href="<?php echo BASE_URL; ?>/contact" class="footer-link">
                            Contact
                        </a>
                    </li>
                    <li>
                        <a href="<?php echo BASE_URL; ?>/contact#form" class="footer-link">
                            Book Now
                        </a>
                    </li>
                    <li>
                        <a href="<?php echo BASE_URL; ?>/auth/login.php" class="footer-link">
                            Client Login
                        </a>
                    </li>
                </ul>
            </nav>
        </div>

        <!-- Contact Info Section -->
        <div class="footer-section footer-contact">
            <h3 class="footer-heading">Contact Info</h3>
            <div class="footer-contact-info">
                <!-- Phone -->
                <div class="footer-contact-item">
                    <div class="footer-contact-icon">📞</div>
                    <div class="footer-contact-text">
                        <a href="tel:+1<?php echo defined('BUSINESS_PHONE') ? str_replace(['-', ' ', '(', ')'], '', BUSINESS_PHONE) : '3142583229'; ?>" class="footer-phone">
                            <?php echo defined('BUSINESS_PHONE') ? BUSINESS_PHONE : '314-258-3229'; ?>
                        </a>
                    </div>
                </div>

                <!-- Email -->
                <div class="footer-contact-item">
                    <div class="footer-contact-icon">✉️</div>
                    <div class="footer-contact-text">
                        <?php $footer_email = htmlspecialchars(defined('BUSINESS_EMAIL') ? BUSINESS_EMAIL : 'service@ljlawnservice-stl.com', ENT_QUOTES, 'UTF-8'); ?>
                        <a href="mailto:<?= $footer_email ?>" class="footer-email">
                            <?= $footer_email ?>
                        </a>
                    </div>
                </div>

                <!-- Address -->
                <div class="footer-contact-item">
                    <div class="footer-contact-icon" aria-hidden="true">
                        <svg viewBox="0 0 24 24" width="18" height="18" role="img" focusable="false">
                            <path fill="currentColor" d="M12 2a7 7 0 0 1 7 7c0 5-7 13-7 13S5 14 5 9a7 7 0 0 1 7-7Zm0 2a5 5 0 0 0-5 5c0 2.9 3.1 7.7 5 10.1 1.9-2.4 5-7.2 5-10.1a5 5 0 0 0-5-5Zm0 3a2 2 0 1 1 0 4 2 2 0 0 1 0-4Z"/>
                        </svg>
                    </div>
                    <div class="footer-contact-text">
                        <div class="footer-address">
                            <?php echo defined('BUSINESS_ADDRESS') ? BUSINESS_ADDRESS : 'Serving St. Louis, MO and surrounding areas'; ?>
                        </div>
                    </div>
                </div>

                <!-- Hours -->
                <div class="footer-contact-item">
                    <div class="footer-contact-icon">🕐</div>
                    <div class="footer-contact-text">
                        <div class="footer-hours">
                            Monday-Saturday: 7am-7pm<br>
                            Sunday: Closed
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Footer Bottom Bar -->
    <div class="footer-bottom">
        <div class="container">
            <div class="footer-copyright">
                © <?php echo $current_year; ?> <?php echo defined('BUSINESS_NAME') ? BUSINESS_NAME : 'Lawrence Jackson Lawn Service'; ?>. All rights reserved.
            </div>

            <div class="footer-bottom-links">
                <a href="<?php echo BASE_URL; ?>/privacy" class="footer-bottom-link">
                    Privacy Policy
                </a>
                <span class="footer-separator">|</span>
                <a href="<?php echo BASE_URL; ?>/terms" class="footer-bottom-link">
                    Terms of Service
                </a>
                <span class="footer-separator">|</span>
                <a href="<?php echo BASE_URL; ?>/sitemap" class="footer-bottom-link">
                    Sitemap
                </a>
            </div>
        </div>
    </div>
</footer>

<?php
// Load integration settings from database (with fallback to config constants)
require_once __DIR__ . '/../settings.php';
$_footer_tawk_id = get_setting('tawk_to_widget_id', defined('TAWK_TO_WIDGET_ID') ? TAWK_TO_WIDGET_ID : '');
$_footer_ga_id = get_setting('google_analytics_id', defined('GOOGLE_ANALYTICS_ID') ? GOOGLE_ANALYTICS_ID : '');
?>

<!-- Tawk.to Live Chat Widget -->
<?php if (!empty($_footer_tawk_id)): ?>
<script type="text/javascript">
    var Tawk_API = Tawk_API || {};
    var Tawk_LoadStart = new Date();

    <?php if (function_exists('is_logged_in') && is_logged_in()): ?>
    // Set visitor information if user is logged in
    <?php
    $user = get_current_user_data();
    if ($user):
    ?>
    Tawk_API.visitor = {
        name: '<?php echo addslashes($user['first_name'] . ' ' . $user['last_name']); ?>',
        email: '<?php echo addslashes($user['email']); ?>'
    };
    <?php endif; ?>
    <?php endif; ?>

    (function() {
        var s1 = document.createElement("script"), s0 = document.getElementsByTagName("script")[0];
        s1.async = true;
        s1.src = 'https://embed.tawk.to/<?php echo htmlspecialchars($_footer_tawk_id); ?>/default';
        s1.charset = 'UTF-8';
        s1.setAttribute('crossorigin', '*');
        s0.parentNode.insertBefore(s1, s0);
    })();
</script>
<?php endif; ?>

<!-- Google Analytics 4 -->
<?php if (!empty($_footer_ga_id)): ?>
<script async src="https://www.googletagmanager.com/gtag/js?id=<?php echo htmlspecialchars($_footer_ga_id); ?>"></script>
<script>
    window.dataLayer = window.dataLayer || [];
    function gtag(){dataLayer.push(arguments);}
    gtag('js', new Date());
    gtag('config', '<?php echo htmlspecialchars($_footer_ga_id); ?>');
</script>
<?php endif; ?>
