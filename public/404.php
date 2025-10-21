<?php
/**
 * 404 Error Page - Lawrence Jackson Lawn Service
 * Custom 404 error page with site navigation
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
$page_title = 'Page Not Found | Lawrence Jackson Lawn Service';
$meta_description = 'The page you are looking for cannot be found. Return to Lawrence Jackson Lawn Service homepage for professional lawn care services in St. Louis.';
$og_title = 'Page Not Found | Lawrence Jackson Lawn Service';
$og_description = 'The page you are looking for cannot be found. Return to Lawrence Jackson Lawn Service homepage for professional lawn care services in St. Louis.';
$og_image = BASE_URL . '/assets/images/placeholder-hero.jpg';
$canonical_url = BASE_URL . '/404.php';

// Set 404 status code
header('HTTP/1.0 404 Not Found');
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
                    <h1 class="error-code">404</h1>
                    <h2 class="error-title">Page Not Found</h2>
                    <p class="error-message">
                        The page you are looking for doesn't exist or has been moved.
                        Please check the URL or return to our homepage.
                    </p>

                    <div class="error-actions">
                        <a href="<?php echo BASE_URL; ?>/" class="btn btn-primary">
                            Return to Homepage
                        </a>
                        <a href="<?php echo BASE_URL; ?>/contact.php" class="btn btn-secondary">
                            Contact Us
                        </a>
                    </div>

                    <div class="error-suggestions">
                        <h3>Looking for something specific?</h3>
                        <ul class="error-links">
                            <li><a href="<?php echo BASE_URL; ?>/services.php">Our Services</a></li>
                            <li><a href="<?php echo BASE_URL; ?>/about.php">About Us</a></li>
                            <li><a href="<?php echo BASE_URL; ?>/contact.php">Get a Free Quote</a></li>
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
