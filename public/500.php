<?php
/**
 * 500 Error Page - Lawrence Jackson Lawn Service
 * Custom 500 error page for server errors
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
$page_title = 'Server Error | Lawrence Jackson Lawn Service';
$meta_description = 'We encountered a server error. Please try again later or contact Lawrence Jackson Lawn Service for professional lawn care services in St. Louis.';
$og_title = 'Server Error | Lawrence Jackson Lawn Service';
$og_description = 'We encountered a server error. Please try again later or contact Lawrence Jackson Lawn Service for professional lawn care services in St. Louis.';
$og_image = BASE_URL . '/assets/images/placeholder-hero.jpg';
$canonical_url = BASE_URL . '/500.php';

// Set 500 status code
header('HTTP/1.0 500 Internal Server Error');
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
        <section class="error-page">
            <div class="container">
                <div class="error-content">
                    <h1 class="error-code">500</h1>
                    <h2 class="error-title">Server Error</h2>
                    <p class="error-message">
                        We're sorry, but something went wrong on our end.
                        Our team has been notified and is working to fix the issue.
                    </p>

                    <div class="error-actions">
                        <a href="<?php echo BASE_URL; ?>/" class="btn btn-primary">
                            Return to Homepage
                        </a>
                        <a href="tel:+1<?php echo str_replace(['-', ' ', '(', ')'], '', BUSINESS_PHONE); ?>" class="btn btn-secondary">
                            Call Us: <?php echo BUSINESS_PHONE; ?>
                        </a>
                    </div>

                    <div class="error-suggestions">
                        <h3>In the meantime, you can:</h3>
                        <ul class="error-links">
                            <li><a href="<?php echo BASE_URL; ?>/services.php">Browse Our Services</a></li>
                            <li><a href="<?php echo BASE_URL; ?>/about.php">Learn About Us</a></li>
                            <li><a href="<?php echo BASE_URL; ?>/contact.php">Request a Free Quote</a></li>
                        </ul>
                    </div>
                </div>
            </div>
        </section>
    </main>

    <?php include __DIR__ . '/../includes/partials/footer.php'; ?>

    <script src="<?php echo get_asset_path('/assets/js/main', 'js'); ?>" defer></script>
</body>
</html>
