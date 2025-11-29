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

if (!function_exists('render_client_icon')) {
    function render_client_icon(string $name): string {
        $icons = [
            'dashboard' => '<svg viewBox="0 0 24 24" aria-hidden="true"><path fill="currentColor" d="M4 13h6V4H4v9zm0 7h6v-5H4v5zm10 0h6v-9h-6v9zm0-16v5h6V4h-6z"/></svg>',
            'appointments' => '<svg viewBox="0 0 24 24" aria-hidden="true"><path fill="currentColor" d="M7 3a1 1 0 0 0-1 1v1H5a2 2 0 0 0-2 2v11a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2V7a2 2 0 0 0-2-2h-1V4a1 1 0 1 0-2 0v1H8V4a1 1 0 0 0-1-1zm-2 6h14v9H5V9zm3 2v2h2v-2H8zm4 0v2h2v-2h-2z"/></svg>',
            'properties' => '<svg viewBox="0 0 24 24" aria-hidden="true"><path fill="currentColor" d="M12 3 3 10h2v9h6v-5h2v5h6v-9h2L12 3z"/></svg>',
            'profile' => '<svg viewBox="0 0 24 24" aria-hidden="true"><path fill="currentColor" d="M12 12a5 5 0 1 0-5-5 5 5 0 0 0 5 5zm0 2c-4.33 0-8 1.92-8 4.29V21h16v-2.71C20 15.92 16.33 14 12 14z"/></svg>',
            'settings' => '<svg viewBox="0 0 24 24" aria-hidden="true"><path fill="currentColor" d="M19.14 12.94a7.9 7.9 0 0 0 .06-.94 7.9 7.9 0 0 0-.06-.94l2.03-1.58a.5.5 0 0 0 .12-.64l-1.92-3.32a.5.5 0 0 0-.6-.22l-2.39.96a7.06 7.06 0 0 0-1.63-.94l-.36-2.54A.5.5 0 0 0 14.25 2h-4.5a.5.5 0 0 0-.5.42l-.36 2.54a7.06 7.06 0 0 0-1.63.94l-2.39-.96a.5.5 0 0 0-.6.22L2.35 8.2a.5.5 0 0 0 .12.64l2.03 1.58a7.9 7.9 0 0 0-.06.94 7.9 7.9 0 0 0 .06.94l-2.03 1.58a.5.5 0 0 0-.12.64l1.92 3.32a.5.5 0 0 0 .6.22l2.39-.96a7.06 7.06 0 0 0 1.63.94l.36 2.54a.5.5 0 0 0 .5.42h4.5a.5.5 0 0 0 .5-.42l.36-2.54a7.06 7.06 0 0 0 1.63-.94l2.39.96a.5.5 0 0 0 .6-.22l1.92-3.32a.5.5 0 0 0-.12-.64zm-7.14 2.56a3.5 3.5 0 1 1 3.5-3.5 3.5 3.5 0 0 1-3.5 3.5z"/></svg>',
        ];

        return $icons[$name] ?? $icons['dashboard'];
    }
}
?>
<nav class="client-nav" aria-label="Client portal navigation">
    <div class="container">
        <ul class="client-nav-list">
            <li class="client-nav-item">
                <a href="<?php echo BASE_URL; ?>/client/dashboard.php"
                   class="client-nav-link <?php echo $current_page === 'dashboard.php' ? 'active' : ''; ?>"
                   aria-current="<?php echo $current_page === 'dashboard.php' ? 'page' : ''; ?>">
                    <span class="client-nav-icon"><?php echo render_client_icon('dashboard'); ?></span>
                    <span class="client-nav-text">Dashboard</span>
                </a>
            </li>

            <li class="client-nav-item">
                <a href="<?php echo BASE_URL; ?>/client/appointments.php"
                   class="client-nav-link <?php echo $current_page === 'appointments.php' ? 'active' : ''; ?>"
                   aria-current="<?php echo $current_page === 'appointments.php' ? 'page' : ''; ?>">
                    <span class="client-nav-icon"><?php echo render_client_icon('appointments'); ?></span>
                    <span class="client-nav-text">My Appointments</span>
                </a>
            </li>

            <li class="client-nav-item">
                <a href="<?php echo BASE_URL; ?>/client/properties.php"
                   class="client-nav-link <?php echo $current_page === 'properties.php' ? 'active' : ''; ?>"
                   aria-current="<?php echo $current_page === 'properties.php' ? 'page' : ''; ?>">
                    <span class="client-nav-icon"><?php echo render_client_icon('properties'); ?></span>
                    <span class="client-nav-text">My Properties</span>
                </a>
            </li>

            <li class="client-nav-item">
                <a href="<?php echo BASE_URL; ?>/client/profile.php"
                   class="client-nav-link <?php echo $current_page === 'profile.php' ? 'active' : ''; ?>"
                   aria-current="<?php echo $current_page === 'profile.php' ? 'page' : ''; ?>">
                    <span class="client-nav-icon"><?php echo render_client_icon('profile'); ?></span>
                    <span class="client-nav-text">My Profile</span>
                </a>
            </li>

            <li class="client-nav-item">
                <a href="<?php echo BASE_URL; ?>/client/settings.php"
                   class="client-nav-link <?php echo $current_page === 'settings.php' ? 'active' : ''; ?>"
                   aria-current="<?php echo $current_page === 'settings.php' ? 'page' : ''; ?>">
                    <span class="client-nav-icon"><?php echo render_client_icon('settings'); ?></span>
                    <span class="client-nav-text">Settings</span>
                </a>
            </li>
        </ul>
    </div>
</nav>
