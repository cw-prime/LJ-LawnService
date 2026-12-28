<?php
/**
 * Admin Sidebar Navigation
 * 
 * This partial provides the sidebar navigation for all admin pages.
 * Follows the design from admin-panel-variant-1.html.
 */

// Prevent direct access
if (!defined('LJ_LAWN_SERVICE')) {
    header('HTTP/1.0 403 Forbidden');
    exit('Direct access to this file is not allowed.');
}

// Get current admin user data
$admin_user = get_current_user_data();

// Determine active page from current script
$current_page = basename($_SERVER['PHP_SELF']);
$active_map = [
    'index.php' => 'dashboard',
    'appointments.php' => 'appointments',
    'clients.php' => 'clients',
    'client-detail.php' => 'clients',
    'services.php' => 'services',
    'reports.php' => 'reports',
    'analytics.php' => 'analytics',
    'settings.php' => 'settings',
    'profile.php' => 'profile',
    'home-content.php' => 'content',
    'about-content.php' => 'content',
    'services-content.php' => 'content',
    'contact-content.php' => 'content',
    'careers-content.php' => 'content',
    'jobs.php' => 'jobs'
];

$active_section = $active_map[$current_page] ?? 'dashboard';
?>

<aside class="admin-sidebar">
    <div class="sidebar-header">
        <a href="/" class="view-homepage-link" target="_blank" aria-label="View homepage in new tab">
            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                <path d="M3 9l9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"/>
                <polyline points="9 22 9 12 15 12 15 22"/>
            </svg>
            <span>View Homepage</span>
        </a>

        <div class="logo">
            <img src="<?php echo BASE_URL; ?>/redesign/crest.svg" alt="Lawrence Jackson Lawn Service" class="admin-crest">
            <span class="logo-subtitle">Admin Panel</span>
        </div>

        <div class="user-info">
            <div class="avatar">
                <?php
                $initials = '';
                if (!empty($admin_user['first_name']) && !empty($admin_user['last_name'])) {
                    $initials = strtoupper(substr($admin_user['first_name'], 0, 1) . substr($admin_user['last_name'], 0, 1));
                } else {
                    $initials = strtoupper(substr($admin_user['email'], 0, 2));
                }
                echo $initials;
                ?>
            </div>
            <div class="user-details">
                <div class="name"><?php echo htmlspecialchars($admin_user['first_name'] . ' ' . $admin_user['last_name']); ?></div>
                <div class="role">Administrator</div>
            </div>
        </div>
    </div>

    <nav class="sidebar-nav" role="navigation" aria-label="Admin navigation">

        <a href="/admin/index.php" class="nav-item <?php echo $active_section === 'dashboard' ? 'active' : ''; ?>" aria-current="<?php echo $active_section === 'dashboard' ? 'page' : 'false'; ?>">
            <span class="nav-icon" aria-hidden="true">
                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M4 19V5m0 14h16"/>
                    <rect x="6" y="11" width="3" height="6" rx="1"/>
                    <rect x="11" y="8" width="3" height="9" rx="1"/>
                    <rect x="16" y="6" width="3" height="11" rx="1"/>
                </svg>
            </span>
            <span class="nav-label">Dashboard</span>
        </a>

        <!-- Website Content Group -->
        <div class="nav-item-expandable <?php echo ($active_section === 'content') ? 'expanded' : ''; ?>">
            <button class="nav-item nav-toggle" aria-expanded="<?php echo ($active_section === 'content') ? 'true' : 'false'; ?>">
                <span class="nav-icon" aria-hidden="true">
                    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round">
                        <rect x="4" y="4" width="16" height="16" rx="3"/>
                        <path d="M8 4v16M4 10h16"/>
                        <path d="M12 12h4M12 15h4M12 18h4"/>
                    </svg>
                </span>
                <span class="nav-label">Website Content</span>
                <svg class="nav-arrow" width="12" height="12" viewBox="0 0 12 12" fill="none" stroke="currentColor">
                    <path d="M3 4.5L6 7.5L9 4.5" stroke-width="1.5" stroke-linecap="round"/>
                </svg>
            </button>
            <div class="nav-submenu">
                <a href="/admin/home-content.php" class="nav-subitem <?php echo ($current_page === 'home-content.php') ? 'active' : ''; ?>">
                    <span class="nav-label">Home Page</span>
                </a>
                <a href="/admin/about-content.php" class="nav-subitem <?php echo ($current_page === 'about-content.php') ? 'active' : ''; ?>">
                    <span class="nav-label">About Page</span>
                </a>
                <a href="/admin/services-content.php" class="nav-subitem <?php echo ($current_page === 'services-content.php') ? 'active' : ''; ?>">
                    <span class="nav-label">Services Page</span>
                </a>
                <a href="/admin/contact-content.php" class="nav-subitem <?php echo ($current_page === 'contact-content.php') ? 'active' : ''; ?>">
                    <span class="nav-label">Contact Page</span>
                </a>
                <a href="/admin/careers-content.php" class="nav-subitem <?php echo ($current_page === 'careers-content.php') ? 'active' : ''; ?>">
                    <span class="nav-label">Careers Page</span>
                </a>
            </div>
        </div>

        <a href="/admin/clients.php" class="nav-item <?php echo $active_section === 'clients' ? 'active' : ''; ?>" aria-current="<?php echo $active_section === 'clients' ? 'page' : 'false'; ?>">
            <span class="nav-icon" aria-hidden="true">
                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M8 11c1.657 0 3-1.79 3-4S9.657 3 8 3 5 4.79 5 7s1.343 4 3 4Z"/>
                    <path d="M16 11c1.657 0 3-1.79 3-4s-1.343-4-3-4-3 1.79-3 4 1.343 4 3 4Z"/>
                    <path d="M3 20c0-2.761 2.686-5 6-5s6 2.239 6 5"/>
                    <path d="M14 15.2c.587-.133 1.205-.2 1.84-.2 3.314 0 6 2.239 6 5"/>
                </svg>
            </span>
            <span class="nav-label">Clients</span>
        </a>

        <a href="/admin/appointments.php" class="nav-item <?php echo $active_section === 'appointments' ? 'active' : ''; ?>" aria-current="<?php echo $active_section === 'appointments' ? 'page' : 'false'; ?>">
            <span class="nav-icon" aria-hidden="true">
                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round">
                    <rect x="4" y="5" width="16" height="15" rx="2"/>
                    <path d="M4 9h16M9 3v4m6-4v4"/>
                    <circle cx="9" cy="13" r="1.1" fill="currentColor"/>
                    <path d="M11 17h5"/>
                </svg>
            </span>
            <span class="nav-label">Appointments</span>
        </a>

        <a href="/admin/services.php" class="nav-item <?php echo $active_section === 'services' ? 'active' : ''; ?>" aria-current="<?php echo $active_section === 'services' ? 'page' : 'false'; ?>">
            <span class="nav-icon" aria-hidden="true">
                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M15.5 6.5 13 4m-2 2L8.5 4m7 10 2.5-2.5M11 10l2.5 2.5M7 21l4-4m2 0 4 4"/>
                    <circle cx="12" cy="12" r="2.5"/>
                </svg>
            </span>
            <span class="nav-label">Services</span>
        </a>

        <a href="/admin/reports.php" class="nav-item <?php echo $active_section === 'reports' ? 'active' : ''; ?>" aria-current="<?php echo $active_section === 'reports' ? 'page' : 'false'; ?>">
            <span class="nav-icon" aria-hidden="true">
                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M4 19V5m0 14h16"/>
                    <path d="m7 13 3.5-3 3 2 3.5-4"/>
                    <path d="M16 8h2v2"/>
                </svg>
            </span>
            <span class="nav-label">Reports</span>
        </a>

        <a href="/admin/jobs.php" class="nav-item <?php echo $active_section === 'jobs' ? 'active' : ''; ?>" aria-current="<?php echo $active_section === 'jobs' ? 'page' : 'false'; ?>">
            <span class="nav-icon" aria-hidden="true">
                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round">
                    <rect x="4" y="7" width="16" height="13" rx="2"/>
                    <path d="M8 11h8M8 14h5"/>
                    <path d="M8 7V6a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v1"/>
                </svg>
            </span>
            <span class="nav-label">Job Applicants</span>
        </a>

        <a href="/admin/analytics.php" class="nav-item <?php echo $active_section === 'analytics' ? 'active' : ''; ?>" aria-current="<?php echo $active_section === 'analytics' ? 'page' : 'false'; ?>">
            <span class="nav-icon" aria-hidden="true">
                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round">
                    <circle cx="12" cy="12" r="10"/>
                    <path d="M12 2v10l6.5 3.5"/>
                </svg>
            </span>
            <span class="nav-label">Analytics</span>
        </a>

        <a href="/admin/settings.php" class="nav-item <?php echo $active_section === 'settings' ? 'active' : ''; ?>" aria-current="<?php echo $active_section === 'settings' ? 'page' : 'false'; ?>">
            <span class="nav-icon" aria-hidden="true">
                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M12 15.5a3.5 3.5 0 1 0 0-7 3.5 3.5 0 0 0 0 7Z"/>
                    <path d="M19.4 15a1.65 1.65 0 0 0 .33 1.82l.06.06a2 2 0 1 1-2.83 2.83l-.06-.06a1.65 1.65 0 0 0-1.82-.33 1.65 1.65 0 0 0-1 1.51V21a2 2 0 0 1-4 0v-.09a1.65 1.65 0 0 0-1-1.51 1.65 1.65 0 0 0-1.82.33l-.06.06a2 2 0 1 1-2.83-2.83l.06-.06a1.65 1.65 0 0 0 .33-1.82 1.65 1.65 0 0 0-1.51-1H3a2 2 0 0 1 0-4h.09a1.65 1.65 0 0 0 1.51-1 1.65 1.65 0 0 0-.33-1.82l-.06-.06a2 2 0 1 1 2.83-2.83l.06.06a1.65 1.65 0 0 0 1.82.33H9a1.65 1.65 0 0 0 1-1.51V3a2 2 0 1 1 4 0v.09a1.65 1.65 0 0 0 1 1.51 1.65 1.65 0 0 0 1.82-.33l.06-.06a2 2 0 1 1 2.83 2.83l-.06.06a1.65 1.65 0 0 0-.33 1.82V9c0 .69.4 1.31 1.01 1.6.17.08.35.14.53.17H21a2 2 0 0 1 0 4h-.09a1.65 1.65 0 0 0-1.51 1Z"/>
                </svg>
            </span>
            <span class="nav-label">Settings</span>
        </a>

        <a href="/admin/profile.php" class="nav-item <?php echo $active_section === 'profile' ? 'active' : ''; ?>" aria-current="<?php echo $active_section === 'profile' ? 'page' : 'false'; ?>">
            <span class="nav-icon" aria-hidden="true">
                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round">
                    <circle cx="12" cy="8" r="4"/>
                    <path d="M5 20c0-3.866 3.134-7 7-7s7 3.134 7 7"/>
                </svg>
            </span>
            <span class="nav-label">My Profile</span>
        </a>
    </nav>
    
    <div class="sidebar-footer">
        <a href="/auth/logout.php" class="logout-btn">
            <span class="nav-icon" aria-hidden="true">
                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M10 5H6a2 2 0 0 0-2 2v10a2 2 0 0 0 2 2h4"/>
                    <path d="M14 15v2a2 2 0 0 1-2 2"/>
                    <path d="M17 8v8"/>
                    <path d="m21 12-4 4-4-4"/>
                </svg>
            </span>
            <span class="nav-label">Logout</span>
        </a>
    </div>
</aside>

<!-- Mobile overlay for sidebar -->
<div class="sidebar-overlay" id="sidebar-overlay" onclick="closeSidebar()" aria-hidden="true"></div>

<script>
function openSidebar() {
    var sidebar = document.querySelector('.admin-sidebar');
    var overlay = document.getElementById('sidebar-overlay');
    if (sidebar) {
        sidebar.classList.add('open');
        sidebar.style.zIndex = '1000';
    }
    if (overlay) {
        overlay.classList.add('active');
        overlay.setAttribute('aria-hidden', 'false');
    }
    document.body.style.overflow = 'hidden';
}

function closeSidebar() {
    var sidebar = document.querySelector('.admin-sidebar');
    var overlay = document.getElementById('sidebar-overlay');
    if (sidebar) {
        sidebar.classList.remove('open');
    }
    if (overlay) {
        overlay.classList.remove('active');
        overlay.setAttribute('aria-hidden', 'true');
    }
    document.body.style.overflow = '';
}

function toggleSidebar() {
    var sidebar = document.querySelector('.admin-sidebar');
    if (sidebar && sidebar.classList.contains('open')) {
        closeSidebar();
    } else {
        openSidebar();
    }
}
</script>

<style>
.view-homepage-link {
    display: flex;
    align-items: center;
    gap: 10px;
    padding: 12px 16px;
    margin-bottom: 16px;
    background: rgba(255, 255, 255, 0.08);
    border: 1px solid rgba(255, 255, 255, 0.15);
    border-radius: 8px;
    color: rgba(255, 255, 255, 0.9);
    text-decoration: none;
    font-size: 14px;
    font-weight: 500;
    transition: all 0.2s ease;
}

.view-homepage-link:hover {
    background: rgba(255, 255, 255, 0.12);
    border-color: rgba(255, 255, 255, 0.25);
    color: #fff;
    text-decoration: none;
    transform: translateX(2px);
}

.view-homepage-link svg {
    flex-shrink: 0;
}

.nav-item-expandable {
    position: relative;
}

.nav-toggle {
    width: 100%;
    background: none;
    border: none;
    text-align: left;
    cursor: pointer;
    position: relative;
}

.nav-arrow {
    position: absolute;
    right: 16px;
    top: 50%;
    transform: translateY(-50%) rotate(-90deg);
    transition: transform 0.3s ease;
}

.nav-item-expandable.expanded .nav-arrow {
    transform: translateY(-50%) rotate(0deg);
}

.nav-submenu {
    max-height: 0;
    overflow: hidden;
    transition: max-height 0.3s ease;
    background: rgba(0, 0, 0, 0.1);
}

.nav-item-expandable.expanded .nav-submenu {
    max-height: 200px;
}

.nav-subitem {
    display: flex;
    align-items: center;
    padding: 12px 16px 12px 52px;
    color: rgba(255, 255, 255, 0.8);
    text-decoration: none;
    transition: all 0.2s;
    font-size: 14px;
}

.nav-subitem:hover {
    background: rgba(255, 255, 255, 0.1);
    color: #fff;
}

.nav-subitem.active {
    background: rgba(255, 255, 255, 0.15);
    color: #fff;
    font-weight: 600;
}
</style>

<script>
document.addEventListener('DOMContentLoaded', function() {
    // Handle expandable nav items
    const toggleButtons = document.querySelectorAll('.nav-toggle');

    toggleButtons.forEach(button => {
        button.addEventListener('click', function(e) {
            e.preventDefault();
            const parent = this.closest('.nav-item-expandable');
            const isExpanded = parent.classList.contains('expanded');

            // Close all other expanded items
            document.querySelectorAll('.nav-item-expandable').forEach(item => {
                item.classList.remove('expanded');
                item.querySelector('.nav-toggle').setAttribute('aria-expanded', 'false');
            });

            // Toggle current item
            if (!isExpanded) {
                parent.classList.add('expanded');
                this.setAttribute('aria-expanded', 'true');
            }
        });
    });
});
</script>
