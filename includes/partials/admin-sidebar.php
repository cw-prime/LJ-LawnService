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
    'settings.php' => 'settings'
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
            <span class="nav-icon">📊</span>
            <span class="nav-label">Dashboard</span>
        </a>
        
        <a href="/admin/appointments.php" class="nav-item <?php echo $active_section === 'appointments' ? 'active' : ''; ?>" aria-current="<?php echo $active_section === 'appointments' ? 'page' : 'false'; ?>">
            <span class="nav-icon">📅</span>
            <span class="nav-label">Appointments</span>
        </a>
        
        <a href="/admin/clients.php" class="nav-item <?php echo $active_section === 'clients' ? 'active' : ''; ?>" aria-current="<?php echo $active_section === 'clients' ? 'page' : 'false'; ?>">
            <span class="nav-icon">👥</span>
            <span class="nav-label">Clients</span>
        </a>
        
        <a href="/admin/services.php" class="nav-item <?php echo $active_section === 'services' ? 'active' : ''; ?>" aria-current="<?php echo $active_section === 'services' ? 'page' : 'false'; ?>">
            <span class="nav-icon">🔧</span>
            <span class="nav-label">Services</span>
        </a>
        
        <a href="/admin/reports.php" class="nav-item <?php echo $active_section === 'reports' ? 'active' : ''; ?>" aria-current="<?php echo $active_section === 'reports' ? 'page' : 'false'; ?>">
            <span class="nav-icon">📈</span>
            <span class="nav-label">Reports</span>
        </a>
        
        <a href="/admin/settings.php" class="nav-item <?php echo $active_section === 'settings' ? 'active' : ''; ?>" aria-current="<?php echo $active_section === 'settings' ? 'page' : 'false'; ?>">
            <span class="nav-icon">⚙️</span>
            <span class="nav-label">Settings</span>
        </a>
    </nav>
    
    <div class="sidebar-footer">
        <a href="/auth/logout.php" class="logout-btn">
            <span class="nav-icon">🚪</span>
            <span class="nav-label">Logout</span>
        </a>
    </div>
</aside>

<!-- Mobile overlay for sidebar -->
<div class="sidebar-overlay" onclick="closeSidebar()"></div>