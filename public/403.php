<?php
/**
 * 403 Error Page - Lawrence Jackson Lawn Service
 * Custom 403 error page for forbidden access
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
$page_title = 'Access Forbidden | Lawrence Jackson Lawn Service';
$meta_description = 'Access to this page is forbidden. Return to Lawrence Jackson Lawn Service homepage for professional lawn care services in St. Louis.';
$og_title = 'Access Forbidden | Lawrence Jackson Lawn Service';
$og_description = 'Access to this page is forbidden. Return to Lawrence Jackson Lawn Service homepage for professional lawn care services in St. Louis.';
$og_image = BASE_URL . '/assets/images/placeholder-hero.jpg';
$canonical_url = BASE_URL . '/403.php';

// Set 403 status code
header('HTTP/1.0 403 Forbidden');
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
                    <h1 class="error-code">403</h1>
                    <h2 class="error-title">Access Forbidden</h2>
                    <p class="error-message">
                        You don't have permission to access this page.
                        If you believe this is an error, please contact us.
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
