<?php
/**
 * Meta Tags Partial
 * Reusable SEO and social meta tags component
 * Includes Open Graph, Twitter Cards, and other meta tags
 */

// Security check
if (!defined('LJ_LAWN_SERVICE')) {
    exit('Direct access to this file is not allowed.');
}

// Include config for constants
require_once __DIR__ . '/../config.php';

/**
 * Render meta tags for a page
 *
 * @param string $page_title Page title
 * @param string $meta_description Meta description (150-160 characters)
 * @param string $og_title Open Graph title (optional)
 * @param string $og_description Open Graph description (optional)
 * @param string $og_image Open Graph image (optional)
 * @param string $canonical_url Canonical URL (optional)
 */
/**
 * Get asset path with minification support
 *
 * @param string $asset_path Path to the asset without extension
 * @param string $extension File extension (css or js)
 * @return string Full path to the asset (minified in production)
 */
function get_asset_path($asset_path, $extension) {
    $base_url = defined('BASE_URL') ? rtrim(BASE_URL, '/') : '';
    $normalized_path = '/' . ltrim($asset_path, '/');

    // In production, prefer minified versions (but fall back if not present).
    if (defined('ENVIRONMENT') && ENVIRONMENT === 'production') {
        $min_path = $normalized_path . '.min.' . $extension;
        $repo_root = realpath(__DIR__ . '/../..');
        if ($repo_root) {
            $candidates = [
                $repo_root . $min_path,
                $repo_root . '/public' . $min_path,
            ];
            foreach ($candidates as $candidate) {
                if (is_file($candidate)) {
                    return $base_url . $min_path;
                }
            }
        }
    }

    // In development/staging, use non-minified versions
    return $base_url . $normalized_path . '.' . $extension;
}

function render_meta_tags($page_title, $meta_description, $og_title = null, $og_description = null, $og_image = null, $canonical_url = null) {
    // Set defaults
    $site_name = defined('SITE_NAME') ? SITE_NAME : 'Lawrence Jackson Lawn Service';
    $base_url = defined('BASE_URL') ? BASE_URL : '';

    // Use page title for OG title if not provided
    if (!$og_title) {
        $og_title = $page_title;
    }

    // Use meta description for OG description if not provided
    if (!$og_description) {
        $og_description = $meta_description;
    }

    // Generate canonical URL if not provided
    if (!$canonical_url) {
        // In production, use the canonical domain from BASE_URL
        if (defined('ENVIRONMENT') && ENVIRONMENT === 'production' && $base_url && $base_url !== 'http://localhost/LJ-LawnService') {
            $uri = $_SERVER['REQUEST_URI'];
            // Remove /public/ and .php from canonical URLs
            $uri = str_replace('/public/', '/', $uri);
            $uri = preg_replace('/\.php$/', '', $uri);
            $canonical_url = $base_url . $uri;
        } else {
            // In development, use the current host
            $protocol = isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] === 'on' ? 'https' : 'http';
            $host = $_SERVER['HTTP_HOST'];
            $uri = $_SERVER['REQUEST_URI'];

            // Remove /public/ and .php from canonical URLs
            $uri = str_replace('/public/', '/', $uri);
            $uri = preg_replace('/\.php$/', '', $uri);

            $canonical_url = $protocol . '://' . $host . $uri;
        }
    }

    // Default OG image if not provided
    if (!$og_image) {
        $og_image = $base_url . '/assets/images/placeholder-hero.jpg';
    }

    ?>
    <!-- Basic Meta Tags -->
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, viewport-fit=cover">
    <meta name="description" content="<?php echo htmlspecialchars($meta_description); ?>">
    <meta name="keywords" content="lawn care, St. Louis, lawn mowing, fertilization, aeration, weed control, landscaping, lawn service, Missouri">
    <meta name="author" content="<?php echo htmlspecialchars($site_name); ?>">
    <meta name="robots" content="index, follow">
    <link rel="canonical" href="<?php echo htmlspecialchars($canonical_url); ?>">

    <!-- Open Graph Tags (Facebook, LinkedIn) -->
    <meta property="og:type" content="website">
    <meta property="og:title" content="<?php echo htmlspecialchars($og_title); ?>">
    <meta property="og:description" content="<?php echo htmlspecialchars($og_description); ?>">
    <meta property="og:image" content="<?php echo htmlspecialchars($og_image); ?>">
    <meta property="og:url" content="<?php echo htmlspecialchars($canonical_url); ?>">
    <meta property="og:site_name" content="<?php echo htmlspecialchars($site_name); ?>">
    <meta property="og:locale" content="en_US">

    <!-- Twitter Card Tags -->
    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:title" content="<?php echo htmlspecialchars($og_title); ?>">
    <meta name="twitter:description" content="<?php echo htmlspecialchars($og_description); ?>">
    <meta name="twitter:image" content="<?php echo htmlspecialchars($og_image); ?>">

    <!-- Additional Meta Tags -->
    <meta name="theme-color" content="#2D5016">
    <meta name="apple-mobile-web-app-capable" content="yes">
    <meta name="apple-mobile-web-app-status-bar-style" content="default">
    <meta name="apple-mobile-web-app-title" content="<?php echo htmlspecialchars($site_name); ?>">

    <!-- Favicon and App Icons -->
    <link rel="icon" type="image/x-icon" href="<?php echo $base_url; ?>/favicon.ico">

    <!-- Google Fonts - Inter with font-display swap -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">

    <!-- DNS Prefetch for External Resources -->
    <link rel="dns-prefetch" href="//www.google-analytics.com">
    <link rel="dns-prefetch" href="//fonts.googleapis.com">
    <link rel="dns-prefetch" href="//fonts.gstatic.com">

    <!-- Structured Data (JSON-LD) -->
    <script type="application/ld+json">
    {
        "@context": "https://schema.org",
        "@type": "LocalBusiness",
        "name": "<?php echo htmlspecialchars($site_name); ?>",
        "description": "<?php echo htmlspecialchars($meta_description); ?>",
        "url": "<?php echo htmlspecialchars($base_url); ?>",
        "telephone": "<?php echo defined('BUSINESS_PHONE') ? BUSINESS_PHONE : '314-258-3229'; ?>",
        "email": "info@ljlawn.com",
        "address": {
            "@type": "PostalAddress",
            "addressLocality": "St. Louis",
            "addressRegion": "MO",
            "addressCountry": "US"
        },
        "geo": {
            "@type": "GeoCoordinates",
            "latitude": "38.6270",
            "longitude": "-90.1994"
        },
        "openingHours": "Mo-Sa 07:00-19:00",
        "priceRange": "$$",
        "image": "<?php echo htmlspecialchars($og_image); ?>",
        "sameAs": [
            "https://www.facebook.com/ljlawnservice",
            "https://www.instagram.com/ljlawnservice"
        ],
        "serviceType": "Lawn Care Service"
    }
    </script>

    <!-- Google Analytics 4 -->
    <?php if (defined('ENVIRONMENT') && ENVIRONMENT === 'production' && defined('GOOGLE_ANALYTICS_ID') && !empty(GOOGLE_ANALYTICS_ID)): ?>
    <script async src="https://www.googletagmanager.com/gtag/js?id=<?= GOOGLE_ANALYTICS_ID ?>"></script>
    <script>
      window.dataLayer = window.dataLayer || [];
      function gtag(){dataLayer.push(arguments);}
      gtag('js', new Date());
      gtag('config', '<?= GOOGLE_ANALYTICS_ID ?>');
    </script>
    <?php endif; ?>


    <!-- Page Title -->
    <title><?php echo htmlspecialchars($page_title); ?> | <?php echo htmlspecialchars($site_name); ?></title>
    <?php
}
?>
