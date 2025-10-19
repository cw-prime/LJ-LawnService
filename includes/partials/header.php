<?php
/**
 * Header Partial
 * Reusable header component for all public pages
 * Includes navigation and mobile menu
 */

// Security check
if (!defined('LJ_LAWN_SERVICE')) {
    exit('Direct access to this file is not allowed.');
}

// Include config for constants
require_once __DIR__ . '/../config.php';

// Include auth for login state check
require_once __DIR__ . '/../auth.php';

// Initialize session
require_once __DIR__ . '/../session.php';
init_session();

/**
 * Determine current page for active navigation state
 */
function getCurrentPage() {
    $request_uri = $_SERVER['REQUEST_URI'];
    $script_name = basename($_SERVER['PHP_SELF']);

    // Remove query string
    $uri = parse_url($request_uri, PHP_URL_PATH);

    // Check for specific pages
    if ($uri === '/' || $uri === '/index.php' || $script_name === 'index.php') {
        return 'home';
    } elseif (strpos($uri, '/about') !== false || $script_name === 'about.php') {
        return 'about';
    } elseif (strpos($uri, '/services') !== false || $script_name === 'services.php') {
        return 'services';
    } elseif (strpos($uri, '/contact') !== false || $script_name === 'contact.php') {
        return 'contact';
    }

    return 'home';
}

/**
 * Check if navigation item is active
 */
function isNavActive($page) {
    return getCurrentPage() === $page ? 'active' : '';
}

$current_page = getCurrentPage();
?>

<header class="site-header" role="banner">
    <!-- Skip to main content link -->
    <a href="#main-content" class="skip-to-main">Skip to main content</a>

    <nav class="site-nav" aria-label="Main navigation">
        <!-- Logo -->
        <a href="<?php echo BASE_URL; ?>/" class="site-logo">
            <div class="site-logo-icon">🌱</div>
            <span><?php echo defined('SITE_NAME') ? SITE_NAME : 'Lawrence Jackson Lawn Service'; ?></span>
        </a>

        <!-- Desktop Navigation -->
        <ul class="nav-menu">
            <li class="nav-item">
                <a href="<?php echo BASE_URL; ?>/" class="nav-link <?php echo isNavActive('home'); ?>">
                    Home
                </a>
            </li>
            <li class="nav-item">
                <a href="<?php echo BASE_URL; ?>/about" class="nav-link <?php echo isNavActive('about'); ?>">
                    About
                </a>
            </li>
            <li class="nav-item">
                <a href="<?php echo BASE_URL; ?>/services" class="nav-link <?php echo isNavActive('services'); ?>">
                    Services
                </a>
            </li>
            <li class="nav-item">
                <a href="<?php echo BASE_URL; ?>/contact" class="nav-link <?php echo isNavActive('contact'); ?>">
                    Contact
                </a>
            </li>
        </ul>

        <!-- CTA Buttons -->
        <div class="nav-cta">
            <a href="<?php echo BASE_URL; ?>/contact" class="btn btn-primary">
                Get Free Quote
            </a>
            <?php if (is_logged_in()): ?>
                <!-- User is logged in -->
                <div class="user-menu">
                    <a href="#" class="user-menu-toggle">
                        Welcome, <?php echo sanitize_string($_SESSION['first_name']); ?>
                        <span class="user-menu-arrow">▼</span>
                    </a>
                    <div class="user-menu-dropdown">
                        <?php if (is_admin()): ?>
                            <a href="<?php echo BASE_URL; ?>/admin/dashboard.php" class="user-menu-link">Admin Dashboard</a>
                        <?php else: ?>
                            <a href="<?php echo BASE_URL; ?>/client/dashboard.php" class="user-menu-link">Client Dashboard</a>
                        <?php endif; ?>
                        <a href="<?php echo BASE_URL; ?>/auth/logout.php" class="user-menu-link logout">Logout</a>
                    </div>
                </div>
            <?php else: ?>
                <!-- User is not logged in -->
                <a href="<?php echo BASE_URL; ?>/auth/login.php" class="btn btn-secondary">
                    Client Login
                </a>
            <?php endif; ?>
        </div>

        <!-- Mobile Hamburger Menu -->
        <button class="hamburger-menu" aria-label="Open menu" aria-expanded="false" aria-controls="mobile-menu">
            <span class="hamburger-line"></span>
            <span class="hamburger-line"></span>
            <span class="hamburger-line"></span>
        </button>
    </nav>

    <!-- Mobile Menu Overlay -->
    <div class="mobile-menu-overlay" aria-hidden="true"></div>

    <!-- Mobile Menu -->
    <div class="mobile-menu" id="mobile-menu" role="navigation" aria-label="Mobile navigation">
        <!-- Mobile Close Button -->
        <button class="mobile-close-btn" aria-label="Close navigation menu">
            <div class="mobile-close-icon"></div>
        </button>

        <!-- Mobile Menu Header -->
        <div class="mobile-menu-header">
            <a href="<?php echo BASE_URL; ?>/" class="mobile-menu-logo">
                <?php echo defined('SITE_NAME') ? SITE_NAME : 'Lawrence Jackson Lawn Service'; ?>
            </a>
        </div>

        <!-- Mobile Navigation Links -->
        <div class="mobile-nav-links">
            <a href="<?php echo BASE_URL; ?>/" class="mobile-nav-link <?php echo isNavActive('home'); ?>">
                Home
            </a>
            <a href="<?php echo BASE_URL; ?>/about" class="mobile-nav-link <?php echo isNavActive('about'); ?>">
                About
            </a>
            <a href="<?php echo BASE_URL; ?>/services" class="mobile-nav-link <?php echo isNavActive('services'); ?>">
                Services
            </a>
            <a href="<?php echo BASE_URL; ?>/contact" class="mobile-nav-link <?php echo isNavActive('contact'); ?>">
                Contact
            </a>
        </div>

        <!-- Mobile Menu CTA -->
        <div class="mobile-menu-cta">
            <a href="tel:+1<?php echo defined('BUSINESS_PHONE') ? str_replace(['-', ' ', '(', ')'], '', BUSINESS_PHONE) : '3142583229'; ?>" class="mobile-menu-phone">
                📞 <?php echo defined('BUSINESS_PHONE') ? BUSINESS_PHONE : '314-258-3229'; ?>
            </a>
            <a href="<?php echo BASE_URL; ?>/contact" class="btn btn-primary">
                Get Free Quote
            </a>
            <?php if (is_logged_in()): ?>
                <!-- User is logged in -->
                <div class="mobile-user-info">
                    <p class="mobile-user-welcome">Welcome, <?php echo sanitize_string($_SESSION['first_name']); ?></p>
                    <?php if (is_admin()): ?>
                        <a href="<?php echo BASE_URL; ?>/admin/dashboard.php" class="btn btn-secondary">Admin Dashboard</a>
                    <?php else: ?>
                        <a href="<?php echo BASE_URL; ?>/client/dashboard.php" class="btn btn-secondary">Client Dashboard</a>
                    <?php endif; ?>
                    <a href="<?php echo BASE_URL; ?>/auth/logout.php" class="btn btn-logout">Logout</a>
                </div>
            <?php else: ?>
                <!-- User is not logged in -->
                <a href="<?php echo BASE_URL; ?>/auth/login.php" class="btn btn-secondary">
                    Client Login
                </a>
            <?php endif; ?>
        </div>
    </div>
</header>
