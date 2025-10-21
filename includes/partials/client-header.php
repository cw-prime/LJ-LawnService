<?php
/**
 * Client Portal Header
 *
 * Simplified navigation for authenticated client pages.
 */

if (!defined('LJ_LAWN_SERVICE')) {
    exit('Direct access not permitted.');
}

require_once __DIR__ . '/../config.php';
require_once __DIR__ . '/../auth.php';
require_once __DIR__ . '/../session.php';

init_session();

$nav_items = [
    'dashboard' => [
        'label' => 'Dashboard',
        'href' => BASE_URL . '/client/dashboard.php',
        'scripts' => ['dashboard.php'],
    ],
    'appointments' => [
        'label' => 'My Appointments',
        'href' => BASE_URL . '/client/appointments.php',
        'scripts' => ['appointments.php', 'appointment-details.php', 'book-appointment.php', 'reschedule-appointment.php', 'cancel-appointment.php'],
    ],
    'profile' => [
        'label' => 'Profile',
        'href' => BASE_URL . '/client/profile.php',
        'scripts' => ['profile.php', 'settings.php', 'properties.php'],
    ],
    'logout' => [
        'label' => 'Logout',
        'href' => BASE_URL . '/auth/logout.php',
        'scripts' => [],
    ],
];

$current_script = basename($_SERVER['SCRIPT_NAME'] ?? '');
$current_user = is_logged_in() ? get_current_user_data() : null;
$initials = $current_user
    ? strtoupper(substr($current_user['first_name'] ?? '', 0, 1) . substr($current_user['last_name'] ?? '', 0, 1))
    : 'CL';

function client_nav_active(array $item_scripts, string $current) {
    return in_array($current, $item_scripts, true) ? 'is-active' : '';
}
?>

<header class="client-header">
    <div class="client-header__inner">
        <a class="client-brand" href="<?php echo BASE_URL; ?>/client/dashboard.php">
            <span class="client-brand__logo">🌱</span>
            <span class="client-brand__text"><?php echo SITE_NAME; ?></span>
        </a>

        <nav class="client-nav" aria-label="Client navigation">
            <?php foreach ($nav_items as $item): ?>
                <a
                    href="<?php echo $item['href']; ?>"
                    class="client-nav__link <?php echo client_nav_active($item['scripts'], $current_script); ?> <?php echo $item['label'] === 'Logout' ? 'client-nav__link--logout' : ''; ?>"
                >
                    <?php echo $item['label']; ?>
                </a>
            <?php endforeach; ?>
        </nav>

        <div class="client-header__meta">
            <button class="client-header__notify" type="button" aria-label="Notifications">
                🔔
            </button>
            <div class="client-avatar" aria-label="Client initials">
                <?php echo $initials ?: 'CL'; ?>
            </div>
        </div>
    </div>
</header>
