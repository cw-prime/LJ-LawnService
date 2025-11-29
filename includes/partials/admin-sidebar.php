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
    'settings.php' => 'settings',
    'home-content.php' => 'home_content',
    'jobs.php' => 'jobs'
];

$active_section = $active_map[$current_page] ?? 'dashboard';
?>

<aside class="admin-sidebar">
    <div class="sidebar-header">
        <div class="logo">
            <h3>LJ Lawn Service</h3>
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
        
        <a href="/admin/home-content.php" class="nav-item <?php echo $active_section === 'home_content' ? 'active' : ''; ?>" aria-current="<?php echo $active_section === 'home_content' ? 'page' : 'false'; ?>">
            <span class="nav-icon" aria-hidden="true">
                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round">
                    <rect x="4" y="5" width="16" height="12" rx="2"/>
                    <circle cx="9" cy="10" r="1.3"/>
                    <path d="M5.5 15.5 10 12l4 3 2.5-1.5 2.5 2"/>
                </svg>
            </span>
            <span class="nav-label">Home Content</span>
        </a>

        <a href="/admin/jobs.php" class="nav-item <?php echo $active_section === 'jobs' ? 'active' : ''; ?>" aria-current="<?php echo $active_section === 'jobs' ? 'page' : 'false'; ?>">
            <span class="nav-icon" aria-hidden="true">
                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M7 7V6a2 2 0 0 1 2-2h6a2 2 0 0 1 2 2v1"/>
                    <rect x="4" y="7" width="16" height="13" rx="2"/>
                    <path d="M9 12h6"/>
                </svg>
            </span>
            <span class="nav-label">Job Applicants</span>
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
<div class="sidebar-overlay" onclick="closeSidebar()"></div>
