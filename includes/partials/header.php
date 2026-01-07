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

// Include session functions (but don't initialize - pages should call init_session())
require_once __DIR__ . '/../session.php';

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
    } elseif (strpos($uri, '/careers') !== false || $script_name === 'careers.php') {
        return 'careers';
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

<header class="site-header" role="banner">
    <nav class="site-nav" aria-label="Main navigation">
        <!-- Logo -->
        <a href="<?php echo BASE_URL; ?>/" class="site-logo <?php echo $has_logo_image ? 'site-logo--image' : ''; ?>">
            <?php if ($has_logo_image): ?>
                <picture class="site-logo-picture">
                    <?php foreach ($logo_sources as $source): ?>
                        <source srcset="<?php echo BASE_URL . $source['rel']; ?>" type="<?php echo $source['type']; ?>">
                    <?php endforeach; ?>
                    <img
                        src="<?php echo BASE_URL . $logo_fallback_rel; ?>"
                        alt="<?php echo defined('SITE_NAME') ? SITE_NAME : 'Lawrence Jackson Lawn Service'; ?>"
                        class="site-logo-image"
                        width="220"
                        height="40"
                        decoding="async"
                        fetchpriority="high"
                    >
                </picture>
            <?php else: ?>
                <div class="site-logo-icon" aria-hidden="true">🌱</div>
                <span class="site-logo-text"><?php echo defined('SITE_NAME') ? SITE_NAME : 'Lawrence Jackson Lawn Service'; ?></span>
            <?php endif; ?>
        </a>

        <!-- Desktop Navigation -->
        <ul class="nav-menu">
            <li class="nav-item">
                <a href="<?php echo BASE_URL; ?>/" class="nav-link <?php echo isNavActive('home'); ?>">
                    Home
                </a>
            </li>
            <li class="nav-item">
                <a href="<?php echo BASE_URL; ?>/about.php" class="nav-link <?php echo isNavActive('about'); ?>">
                    About
                </a>
            </li>
            <li class="nav-item">
                <a href="<?php echo BASE_URL; ?>/services.php" class="nav-link <?php echo isNavActive('services'); ?>">
                    Services
                </a>
            </li>
            <li class="nav-item">
                <a href="<?php echo BASE_URL; ?>/contact.php" class="nav-link <?php echo isNavActive('contact'); ?>">
                    Contact
                </a>
            </li>
        </ul>

        <!-- CTA Buttons -->
        <div class="nav-cta">
            <a href="<?php echo BASE_URL; ?>/contact.php" class="btn btn-primary">
                Get Free Quote
            </a>
            <?php if (is_logged_in()): ?>
                <!-- User is logged in -->
                <div class="user-menu">
                    <button class="user-menu-toggle" aria-expanded="false" aria-haspopup="true">
                        <div class="user-avatar">
                            <?php echo strtoupper(substr($_SESSION['first_name'] ?? '', 0, 1) . substr($_SESSION['last_name'] ?? '', 0, 1)); ?>
                        </div>
                        <span class="user-name"><?php echo sanitize_string($_SESSION['first_name'] ?? ''); ?></span>
                        <span class="user-menu-arrow">▼</span>
                    </button>
                    <div class="user-menu-dropdown" aria-hidden="true">
                        <div class="user-menu-header">
                            <div class="user-avatar">
                                <?php echo strtoupper(substr($_SESSION['first_name'] ?? '', 0, 1) . substr($_SESSION['last_name'] ?? '', 0, 1)); ?>
                            </div>
                            <div class="user-info">
                                <div class="user-name"><?php echo sanitize_string(($_SESSION['first_name'] ?? '') . ' ' . ($_SESSION['last_name'] ?? '')); ?></div>
                                <div class="user-email"><?php echo sanitize_string($_SESSION['email'] ?? ''); ?></div>
                            </div>
                        </div>
                        <div class="user-menu-divider"></div>
                        <?php if (is_admin()): ?>
                            <a href="<?php echo BASE_URL; ?>/admin/index.php" class="user-menu-link">
                                <span class="menu-icon">🔧</span>
                                Admin Dashboard
                            </a>
                        <?php else: ?>
                            <a href="<?php echo BASE_URL; ?>/client/dashboard.php" class="user-menu-link">
                                <span class="menu-icon">🏠</span>
                                Dashboard
                            </a>
                            <a href="<?php echo BASE_URL; ?>/client/appointments.php" class="user-menu-link">
                                <span class="menu-icon">📅</span>
                                My Appointments
                            </a>
                            <a href="<?php echo BASE_URL; ?>/client/properties.php" class="user-menu-link">
                                <span class="menu-icon">🏠</span>
                                My Properties
                            </a>
                            <a href="<?php echo BASE_URL; ?>/client/profile.php" class="user-menu-link">
                                <span class="menu-icon">👤</span>
                                My Profile
                            </a>
                            <a href="<?php echo BASE_URL; ?>/client/settings.php" class="user-menu-link">
                                <span class="menu-icon">⚙️</span>
                                Settings
                            </a>
                        <?php endif; ?>
                        <div class="user-menu-divider"></div>
                        <a href="<?php echo BASE_URL; ?>/auth/logout.php" class="user-menu-link logout">
                            <span class="menu-icon">🚪</span>
                            Logout
                        </a>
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
            <a href="<?php echo BASE_URL; ?>/" class="mobile-menu-logo <?php echo $has_logo_image ? 'mobile-menu-logo--image' : ''; ?>">
                <?php if ($has_logo_image): ?>
                    <picture class="mobile-menu-logo-picture">
                        <?php foreach ($logo_sources as $source): ?>
                            <source srcset="<?php echo BASE_URL . $source['rel']; ?>" type="<?php echo $source['type']; ?>">
                        <?php endforeach; ?>
                        <img
                            src="<?php echo BASE_URL . $logo_fallback_rel; ?>"
                            alt="<?php echo defined('SITE_NAME') ? SITE_NAME : 'Lawrence Jackson Lawn Service'; ?>"
                            class="mobile-menu-logo-image"
                            width="200"
                            height="36"
                            decoding="async"
                        >
                    </picture>
                <?php else: ?>
                    <?php echo defined('SITE_NAME') ? SITE_NAME : 'Lawrence Jackson Lawn Service'; ?>
                <?php endif; ?>
            </a>
        </div>

        <!-- Mobile Navigation Links -->
        <div class="mobile-nav-links">
            <a href="<?php echo BASE_URL; ?>/" class="mobile-nav-link <?php echo isNavActive('home'); ?>">
                Home
            </a>
            <a href="<?php echo BASE_URL; ?>/about.php" class="mobile-nav-link <?php echo isNavActive('about'); ?>">
                About
            </a>
            <a href="<?php echo BASE_URL; ?>/services.php" class="mobile-nav-link <?php echo isNavActive('services'); ?>">
                Services
            </a>
            <a href="<?php echo BASE_URL; ?>/contact.php" class="mobile-nav-link <?php echo isNavActive('contact'); ?>">
                Contact
            </a>
        </div>

        <!-- Mobile Menu CTA -->
        <div class="mobile-menu-cta">
            <a href="tel:+1<?php echo defined('BUSINESS_PHONE') ? str_replace(['-', ' ', '(', ')'], '', BUSINESS_PHONE) : '3142583229'; ?>" class="mobile-menu-phone">
                📞 <?php echo defined('BUSINESS_PHONE') ? BUSINESS_PHONE : '314-258-3229'; ?>
            </a>
            <a href="<?php echo BASE_URL; ?>/contact.php" class="btn btn-primary">
                Get Free Quote
            </a>
            <?php if (is_logged_in()): ?>
                <!-- User is logged in -->
                <div class="mobile-user-info">
                    <p class="mobile-user-welcome">Welcome, <?php echo sanitize_string($_SESSION['first_name'] ?? ''); ?></p>
                    <?php if (is_admin()): ?>
                        <a href="<?php echo BASE_URL; ?>/admin/index.php" class="btn btn-secondary">Admin Dashboard</a>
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

    <!-- Auto-include client navigation for client pages -->
    <?php
    // Check if current page is in client directory and user is logged in
    $request_uri = $_SERVER['REQUEST_URI'] ?? '';
    $script_name = basename($_SERVER['PHP_SELF']);
    $is_client_page = (strpos($request_uri, '/client/') !== false) ||
                      (strpos($_SERVER['SCRIPT_NAME'], '/client/') !== false) ||
                      (in_array($script_name, ['dashboard.php', 'appointments.php', 'properties.php', 'profile.php', 'settings.php']) &&
                       strpos(dirname($_SERVER['PHP_SELF']), '/client') !== false);

    if ($is_client_page && is_logged_in()) {
        include __DIR__ . '/client-nav.php';
    }
    ?>
</header>

<style>
/* User Menu Dropdown Styles */
.user-menu {
    position: relative;
    margin-left: var(--space-md);
}

.user-menu-toggle {
    display: flex;
    align-items: center;
    gap: var(--space-sm);
    background: none;
    border: 1px solid var(--color-light-gray);
    border-radius: var(--border-radius-md);
    padding: var(--space-sm) var(--space-md);
    cursor: pointer;
    transition: all 0.2s ease;
    font-family: inherit;
    font-size: var(--text-small);
}

.user-menu-toggle:hover {
    border-color: var(--color-primary-green);
    box-shadow: var(--shadow-subtle);
}

.user-avatar {
    width: 32px;
    height: 32px;
    border-radius: 50%;
    background: var(--color-primary-green);
    color: white;
    display: flex;
    align-items: center;
    justify-content: center;
    font-weight: var(--font-bold);
    font-size: var(--text-small);
    flex-shrink: 0;
}

.user-name {
    font-weight: var(--font-medium);
    color: var(--color-dark-gray);
    white-space: nowrap;
}

.user-menu-arrow {
    color: var(--color-medium-gray);
    transition: transform 0.2s ease;
    font-size: 10px;
}

.user-menu-toggle[aria-expanded="true"] .user-menu-arrow {
    transform: rotate(180deg);
}

.user-menu-dropdown {
    position: absolute;
    top: calc(100% + var(--space-sm));
    right: 0;
    background: white;
    border: 1px solid var(--color-light-gray);
    border-radius: var(--border-radius-lg);
    box-shadow: var(--shadow-medium);
    min-width: 250px;
    z-index: var(--z-dropdown);
    opacity: 0;
    visibility: hidden;
    transform: translateY(-10px);
    transition: all 0.2s ease;
}

.user-menu-toggle[aria-expanded="true"] + .user-menu-dropdown {
    opacity: 1;
    visibility: visible;
    transform: translateY(0);
}

.user-menu-header {
    display: flex;
    align-items: center;
    gap: var(--space-md);
    padding: var(--space-lg);
    border-bottom: 1px solid var(--color-light-gray);
}

.user-menu-header .user-avatar {
    width: 40px;
    height: 40px;
    font-size: var(--text-body);
}

.user-info {
    flex: 1;
    min-width: 0;
}

.user-info .user-name {
    font-weight: var(--font-semibold);
    color: var(--color-dark-gray);
    margin-bottom: var(--space-xs);
    white-space: nowrap;
    overflow: hidden;
    text-overflow: ellipsis;
}

.user-email {
    font-size: var(--text-small);
    color: var(--color-medium-gray);
    white-space: nowrap;
    overflow: hidden;
    text-overflow: ellipsis;
}

.user-menu-divider {
    height: 1px;
    background: var(--color-light-gray);
    margin: var(--space-xs) 0;
}

.user-menu-link {
    display: flex;
    align-items: center;
    gap: var(--space-md);
    padding: var(--space-md) var(--space-lg);
    color: var(--color-dark-gray);
    text-decoration: none;
    transition: background-color 0.2s ease;
    font-size: var(--text-small);
}

.user-menu-link:hover {
    background: var(--color-light-gray);
    text-decoration: none;
    color: var(--color-dark-gray);
}

.user-menu-link.logout {
    color: var(--color-error);
}

.user-menu-link.logout:hover {
    background: rgba(239, 68, 68, 0.1);
}

.menu-icon {
    font-size: 16px;
    width: 20px;
    text-align: center;
}

/* Mobile Responsive */
@media (max-width: 767px) {
    .user-menu {
        margin-left: var(--space-sm);
    }

    .user-name {
        display: none;
    }

    .user-menu-dropdown {
        right: -50px;
        min-width: 220px;
    }

    .user-menu-header {
        padding: var(--space-md);
    }

    .user-menu-link {
        padding: var(--space-sm) var(--space-md);
    }
}

/* Tablet and Desktop */
@media (min-width: 768px) {
    .user-menu-dropdown {
        right: 0;
        min-width: 280px;
    }
}
</style>
