<?php
/**
 * Admin Header
 * 
 * This partial provides the admin layout wrapper with sidebar navigation
 * for all admin pages.
 */

// Prevent direct access
if (!defined('LJ_LAWN_SERVICE')) {
    header('HTTP/1.0 403 Forbidden');
    exit('Direct access to this file is not allowed.');
}
?>

<div class="admin-layout">
    <!-- Include Sidebar -->
    <?php include __DIR__ . '/admin-sidebar.php'; ?>
    
    <!-- Mobile Hamburger Menu -->
    <button class="mobile-menu-toggle" onclick="toggleSidebar()" aria-label="Toggle menu">
        <span class="hamburger-line"></span>
        <span class="hamburger-line"></span>
        <span class="hamburger-line"></span>
    </button>
    
    <!-- Top Bar (Optional) -->
    <div class="admin-top-bar">
            <div class="top-bar-left">
                <button class="mobile-menu-toggle mobile-only" onclick="toggleSidebar()" aria-label="Toggle menu">
                    <span class="hamburger-line"></span>
                    <span class="hamburger-line"></span>
                    <span class="hamburger-line"></span>
                </button>
            </div>
            
            <div class="top-bar-right">
                <!-- Quick Actions -->
                <div class="quick-actions">
                    <a href="/admin/appointments.php?action=add" class="btn btn-sm btn-primary">Add Appointment</a>
                </div>
                
                <!-- Notifications (Future Feature) -->
                <div class="notifications">
                    <button class="notification-btn" aria-label="Notifications">
                        <span class="notification-icon">🔔</span>
                        <span class="notification-badge">0</span>
                    </button>
                </div>
                
                <!-- Admin User Menu -->
                <div class="admin-user-menu">
                    <button class="user-menu-btn" onclick="toggleUserMenu()" aria-label="User menu">
                        <span class="user-avatar">
                            <?php 
                            $admin_user = get_current_user_data();
                            $initials = '';
                            if (!empty($admin_user['first_name']) && !empty($admin_user['last_name'])) {
                                $initials = strtoupper(substr($admin_user['first_name'], 0, 1) . substr($admin_user['last_name'], 0, 1));
                            } else {
                                $initials = strtoupper(substr($admin_user['email'], 0, 2));
                            }
                            echo $initials;
                            ?>
                        </span>
                        <span class="user-name"><?php echo htmlspecialchars($admin_user['first_name']); ?></span>
                        <span class="dropdown-arrow">▼</span>
                    </button>
                    
                    <div class="user-dropdown" id="userDropdown">
                        <div class="dropdown-header">
                            <div class="user-info">
                                <div class="user-name"><?php echo htmlspecialchars($admin_user['first_name'] . ' ' . $admin_user['last_name']); ?></div>
                                <div class="user-email"><?php echo htmlspecialchars($admin_user['email']); ?></div>
                                <div class="user-role">Administrator</div>
                            </div>
                        </div>
                        
                        <div class="dropdown-divider"></div>
                        
                        <div class="dropdown-items">
                            <a href="/admin/settings.php#users" class="dropdown-item">
                                <span class="item-icon">⚙️</span>
                                <span class="item-label">Settings</span>
                            </a>
                            <a href="/auth/logout.php" class="dropdown-item">
                                <span class="item-icon">🚪</span>
                                <span class="item-label">Logout</span>
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        
        <!-- Page Content -->
        <main class="admin-main">
            <div class="admin-content">