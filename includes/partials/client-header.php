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

function client_nav_active(array $item_scripts, string $current) {
    return in_array($current, $item_scripts, true) ? 'is-active' : '';
}
?>

<header class="client-header">
    <div class="client-header__inner">
        <a class="client-brand" href="<?php echo BASE_URL; ?>/client/dashboard.php">
            <?php if ($has_logo_image): ?>
                <picture class="client-brand__logo">
                    <?php foreach ($logo_sources as $source): ?>
                        <source srcset="<?php echo BASE_URL . $source['rel']; ?>" type="<?php echo $source['type']; ?>">
                    <?php endforeach; ?>
                    <img
                        src="<?php echo BASE_URL . $logo_fallback_rel; ?>"
                        alt="<?php echo SITE_NAME; ?>"
                        class="client-brand__logo-image"
                        decoding="async"
                    >
                </picture>
                <span class="client-brand__text"><?php echo SITE_NAME; ?></span>
            <?php else: ?>
                <span class="client-brand__logo" aria-hidden="true">🌱</span>
                <span class="client-brand__text"><?php echo SITE_NAME; ?></span>
            <?php endif; ?>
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
            <a class="client-calendar" href="<?= BASE_URL ?>/client/calendar.php" aria-label="Appointment calendar">
                <svg width="23" height="23" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" aria-hidden="true">
                    <rect x="3" y="5" width="18" height="16" rx="2"/>
                    <path d="M7 3v4m10-4v4M3 10h18m-13 5h2"/>
                </svg>
            </a>
            <div class="client-avatar" aria-label="Client initials">
                <?= htmlspecialchars($initials ?: 'CL', ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') ?>
            </div>
        </div>
    </div>
</header>
