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
    
    <!-- Main Content Wrapper -->
    <main class="admin-main">
        <!-- Top Bar -->
        <div class="admin-top-bar">
            <button type="button" class="mobile-menu-toggle" onclick="toggleSidebar()" aria-label="Toggle menu">
                <span class="hamburger-line"></span>
                <span class="hamburger-line"></span>
                <span class="hamburger-line"></span>
            </button>
        </div>
        
        <!-- Page Content -->
        <div class="admin-content">
