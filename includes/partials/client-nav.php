<?php
/**
 * Client Portal Navigation Partial
 *
 * Purpose: Secondary navigation for client portal pages
 * Dependencies: Requires config.php for BASE_URL constant
 * Security: Only displays for authenticated users
 *
 * @author Lawrence Jackson Lawn Service - Phase 6: Client Portal
 * @version 1.0
 */

// Prevent direct access
if (!defined('LJ_LAWN_SERVICE')) {
    header('HTTP/1.0 403 Forbidden');
    exit('Direct access to this file is not allowed.');
}

// Only show navigation if user is logged in
if (!is_logged_in()) {
    return;
}

// Determine current page
$current_page = basename($_SERVER['PHP_SELF']);
?>
<nav class="client-nav" aria-label="Client portal navigation">
    <div class="container">
        <ul class="client-nav-list">
            <li class="client-nav-item">
                <a href="<?php echo BASE_URL; ?>/client/dashboard.php"
                   class="client-nav-link <?php echo $current_page === 'dashboard.php' ? 'active' : ''; ?>"
                   aria-current="<?php echo $current_page === 'dashboard.php' ? 'page' : ''; ?>">
                    <span class="client-nav-icon">🏠</span>
                    <span class="client-nav-text">Dashboard</span>
                </a>
            </li>

            <li class="client-nav-item">
                <a href="<?php echo BASE_URL; ?>/client/appointments.php"
                   class="client-nav-link <?php echo $current_page === 'appointments.php' ? 'active' : ''; ?>"
                   aria-current="<?php echo $current_page === 'appointments.php' ? 'page' : ''; ?>">
                    <span class="client-nav-icon">📅</span>
                    <span class="client-nav-text">My Appointments</span>
                </a>
            </li>

            <li class="client-nav-item">
                <a href="<?php echo BASE_URL; ?>/client/properties.php"
                   class="client-nav-link <?php echo $current_page === 'properties.php' ? 'active' : ''; ?>"
                   aria-current="<?php echo $current_page === 'properties.php' ? 'page' : ''; ?>">
                    <span class="client-nav-icon">🏠</span>
                    <span class="client-nav-text">My Properties</span>
                </a>
            </li>

            <li class="client-nav-item">
                <a href="<?php echo BASE_URL; ?>/client/profile.php"
                   class="client-nav-link <?php echo $current_page === 'profile.php' ? 'active' : ''; ?>"
                   aria-current="<?php echo $current_page === 'profile.php' ? 'page' : ''; ?>">
                    <span class="client-nav-icon">👤</span>
                    <span class="client-nav-text">My Profile</span>
                </a>
            </li>

            <li class="client-nav-item">
                <a href="<?php echo BASE_URL; ?>/client/settings.php"
                   class="client-nav-link <?php echo $current_page === 'settings.php' ? 'active' : ''; ?>"
                   aria-current="<?php echo $current_page === 'settings.php' ? 'page' : ''; ?>">
                    <span class="client-nav-icon">⚙️</span>
                    <span class="client-nav-text">Settings</span>
                </a>
            </li>
        </ul>
    </div>
</nav>
