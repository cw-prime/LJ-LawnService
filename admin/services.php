<?php
/**
 * Admin Services Management - Lawrence Jackson Lawn Service
 * 
 * This page provides CRUD operations for lawn care services with reordering.
 * 
 * Only accessible by admin users.
 */

// Define security constant
define('LJ_LAWN_SERVICE', true);

// Include required files
require_once __DIR__ . '/../includes/headers.php';
require_once __DIR__ . '/../includes/config.php';
require_once __DIR__ . '/../includes/session.php';
require_once __DIR__ . '/../includes/security.php';
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/db.php';

// Initialize secure session
init_session();

// Require admin role
require_admin();

// Get current admin user data
$admin_user = get_current_user_data();

// Handle form submissions
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if ($_POST['action'] === 'add') {
        // CSRF validation
        verify_csrf_token($_POST['csrf_token']);
        
        // Input validation
        $raw_name = trim($_POST['name'] ?? '');
        $name = false;

        if (!validate_required($raw_name)) {
            set_flash_message('Service name is required.', 'error');
        } elseif (!validate_length($raw_name, 2, 100)) {
            set_flash_message('Service name must be between 2 and 100 characters.', 'error');
        } else {
            $name = sanitize_string($raw_name);
        }
        
        $description = sanitize_string($_POST['description'] ?? '');
        $base_price = sanitize_float($_POST['base_price']);
        if ($base_price <= 0) {
            set_flash_message('Base price must be a positive number.', 'error');
            $base_price = false;
        }
        
        $duration_minutes = sanitize_int($_POST['duration_minutes'] ?? 0);
        $active = isset($_POST['active']) ? 1 : 0;
        $display_order = sanitize_int($_POST['display_order'] ?? 0);
        
        if ($name && $base_price !== false) {
            // Insert service
            $service_id = execute_insert(
                "INSERT INTO services (name, description, base_price, duration_minutes, active, display_order) VALUES (?, ?, ?, ?, ?, ?)",
                [$name, $description, $base_price, $duration_minutes, $active, $display_order]
            );
            
            // Log action
            log_auth_event('service_created', [
                'service_id' => $service_id,
                'service_name' => $name,
                'admin_id' => get_current_user_id()
            ]);
            
            set_flash_message('Service added successfully.', 'success');
            header('Location: ' . $_SERVER['PHP_SELF']);
            exit;
        }
    }
    
    if ($_POST['action'] === 'edit') {
        // CSRF validation
        verify_csrf_token($_POST['csrf_token']);
        
        // Input validation
        $service_id = sanitize_int($_POST['service_id']);
        $raw_name = trim($_POST['name'] ?? '');
        $name = false;

        if (!validate_required($raw_name)) {
            set_flash_message('Service name is required.', 'error');
        } elseif (!validate_length($raw_name, 2, 100)) {
            set_flash_message('Service name must be between 2 and 100 characters.', 'error');
        } else {
            $name = sanitize_string($raw_name);
        }
        
        $description = sanitize_string($_POST['description'] ?? '');
        $base_price = sanitize_float($_POST['base_price']);
        if ($base_price <= 0) {
            set_flash_message('Base price must be a positive number.', 'error');
            $base_price = false;
        }
        
        $duration_minutes = sanitize_int($_POST['duration_minutes'] ?? 0);
        $active = isset($_POST['active']) ? 1 : 0;
        $display_order = sanitize_int($_POST['display_order'] ?? 0);
        
        if ($name && $base_price !== false) {
            // Check for pending/confirmed appointments if deactivating
            if (!$active) {
                $pending_count = fetch_one(
                    "SELECT COUNT(*) as count FROM appointments WHERE service_id = ? AND status IN ('pending', 'confirmed')",
                    [$service_id]
                )['count'] ?? 0;
                
                if ($pending_count > 0) {
                    set_flash_message('Cannot deactivate service with pending or confirmed appointments.', 'error');
                } else {
                    // Update service
                    execute_update(
                        "UPDATE services SET name = ?, description = ?, base_price = ?, duration_minutes = ?, active = ?, display_order = ? WHERE id = ?",
                        [$name, $description, $base_price, $duration_minutes, $active, $display_order, $service_id]
                    );
                    
                    // Log action
                    log_auth_event('service_updated', [
                        'service_id' => $service_id,
                        'admin_id' => get_current_user_id()
                    ]);
                    
                    set_flash_message('Service updated successfully.', 'success');
                    header('Location: ' . $_SERVER['PHP_SELF']);
                    exit;
                }
            } else {
                // Update service
                execute_update(
                    "UPDATE services SET name = ?, description = ?, base_price = ?, duration_minutes = ?, active = ?, display_order = ? WHERE id = ?",
                    [$name, $description, $base_price, $duration_minutes, $active, $display_order, $service_id]
                );
                
                // Log action
                log_auth_event('service_updated', [
                    'service_id' => $service_id,
                    'admin_id' => get_current_user_id()
                ]);
                
                set_flash_message('Service updated successfully.', 'success');
                header('Location: ' . $_SERVER['PHP_SELF']);
                exit;
            }
        }
    }
    
    if ($_POST['action'] === 'delete') {
        // CSRF validation
        verify_csrf_token($_POST['csrf_token']);
        
        $service_id = sanitize_int($_POST['service_id']);
        
        // Check for appointments
        $appointment_count = fetch_one(
            "SELECT COUNT(*) as count FROM appointments WHERE service_id = ?",
            [$service_id]
        )['count'] ?? 0;
        
        if ($appointment_count > 0) {
            set_flash_message('Cannot delete service with existing appointments. Deactivate instead.', 'error');
        } else {
            // Delete service
            execute_update("DELETE FROM services WHERE id = ?", [$service_id]);
            
            // Log action
            log_auth_event('service_deleted', [
                'service_id' => $service_id,
                'admin_id' => get_current_user_id()
            ]);
            
            set_flash_message('Service deleted successfully.', 'success');
        }
        
        header('Location: ' . $_SERVER['PHP_SELF']);
        exit;
    }
    
    if ($_POST['action'] === 'reorder') {
        // CSRF validation
        verify_csrf_token($_POST['csrf_token']);
        
        $service_order = $_POST['service_order'] ?? [];
        
        // Handle JSON string from JavaScript
        if (is_string($service_order)) {
            $decoded_order = json_decode($service_order, true);
            if (json_last_error() === JSON_ERROR_NONE && is_array($decoded_order)) {
                $service_order = $decoded_order;
            }
        }
        
        if (is_array($service_order)) {
            foreach ($service_order as $index => $service_id) {
                $service_id = sanitize_int($service_id);
                $display_order = sanitize_int($index) + 1;
                
                execute_update(
                    "UPDATE services SET display_order = ? WHERE id = ?",
                    [$display_order, $service_id]
                );
            }
            
            // Log action
            log_auth_event('services_reordered', [
                'admin_id' => get_current_user_id()
            ]);
            
            // Return JSON response for AJAX
            header('Content-Type: application/json');
            echo json_encode(['success' => true]);
            exit;
        }
    }
}

// Pagination parameters
$page = sanitize_int($_GET['page'] ?? 1);
$per_page = 10;
$page = max(1, $page);
$offset = ($page - 1) * $per_page;

// Get total count for pagination
$total_services = (int)(fetch_one("SELECT COUNT(*) as count FROM services", [])['count'] ?? 0);
$total_pages = (int)max(1, ceil($total_services / $per_page));

// Bounds check
if ($page > $total_pages) {
    $page = $total_pages;
    $offset = ($page - 1) * $per_page;
}

// Fetch services with pagination
$services = fetch_all(
    "SELECT * FROM services ORDER BY display_order ASC, name ASC LIMIT ? OFFSET ?",
    [$per_page, $offset]
);

// Get maximum display order for new services
$max_display_order = 0;
if (!empty($services)) {
    $max_display_order = max(array_column($services, 'display_order'));
}

// Helper functions
function format_currency($amount) {
    return '$' . number_format($amount ?? 0, 2);
}

function get_status_badge_class($active) {
    return $active ? 'status-active' : 'status-inactive';
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Services Management - LJ Lawn Service</title>
    <link rel="stylesheet" href="<?php echo BASE_URL; ?>/assets/vendor/bootstrap/bootstrap.min.css">
    <link rel="stylesheet" href="<?php echo BASE_URL; ?>/assets/css/main.css">
    <link rel="stylesheet" href="<?php echo BASE_URL; ?>/assets/css/admin-panel.css">
    <link rel="stylesheet" href="<?php echo BASE_URL; ?>/redesign/portal.css?v=arch">
</head>
<body>
    <?php include __DIR__ . '/../includes/partials/admin-header.php'; ?>
    
    <div class="admin-page">
            <div class="page-header">
                <h1>Services Management</h1>
                <div class="header-actions">
                    <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#addServiceModal">Add New Service</button>
                </div>
            </div>
            
            <?php include __DIR__ . '/../includes/partials/flash-messages.php'; ?>
            
            <!-- Services Table -->
            <div class="services-table-container">
                <?php if (empty($services)): ?>
                    <div class="empty-state">
                        <p>No services found.</p>
                        <button onclick="openAddServiceModal()" class="btn btn-primary">Add First Service</button>
                    </div>
                <?php else: ?>
                    <div id="services-list" class="services-grid">
                        <?php foreach ($services as $service): ?>
                            <article class="service-card" data-service-id="<?php echo $service['id']; ?>">
                                <header class="service-card-header">
                                    <button type="button" class="drag-handle" aria-label="Drag to reorder">
                                        <span class="drag-icon">☰</span>
                                    </button>
                                    <div class="service-status">
                                        <span class="status-badge <?php echo get_status_badge_class($service['active']); ?>">
                                            <?php echo $service['active'] ? 'Active' : 'Inactive'; ?>
                                        </span>
                                        <span class="service-order">Service Order: <?php echo (int) $service['display_order']; ?></span>
                                    </div>
                                    <div class="service-actions">
                                        <button onclick="openEditServiceModal(<?php echo htmlspecialchars(json_encode($service)); ?>)" class="btn btn-sm btn-secondary">Edit</button>
                                        <button onclick="openDeleteServiceModal(<?php echo $service['id']; ?>, '<?php echo htmlspecialchars($service['name']); ?>')" class="btn btn-sm btn-danger">Delete</button>
                                    </div>
                                </header>

                                <div class="service-card-body">
                                    <div class="service-info">
                                        <h3><?php echo htmlspecialchars($service['name']); ?></h3>
                                        <p>
                                            <?php
                                                if (!empty($service['description'])) {
                                                    $description = strip_tags($service['description']);
                                                    if (strlen($description) > 140) {
                                                        $description = substr($description, 0, 140) . '…';
                                                    }
                                                    echo htmlspecialchars($description);
                                                } else {
                                                    echo 'No description provided.';
                                                }
                                            ?>
                                        </p>
                                    </div>

                                    <dl class="service-metadata">
                                        <div>
                                            <dt>Base Price</dt>
                                            <dd><?php echo format_currency($service['base_price']); ?></dd>
                                        </div>
                                        <div>
                                            <dt>Duration</dt>
                                            <dd>
                                                <?php if (!empty($service['duration_minutes'])): ?>
                                                    <?php echo $service['duration_minutes']; ?> min
                                                <?php else: ?>
                                                    Not set
                                                <?php endif; ?>
                                            </dd>
                                        </div>
                                        <div>
                                            <dt>Display Order</dt>
                                            <dd><?php echo (int) $service['display_order']; ?></dd>
                                        </div>
                                    </dl>
                                </div>
                            </article>
                        <?php endforeach; ?>
                    </div>

                    <div class="reorder-info">
                        <p><strong>Tip:</strong> Drag and drop services to reorder them. The order affects how services appear on the public site and booking form.</p>
                    </div>

                    <!-- Pagination -->
                    <?php if ($total_services > $per_page): ?>
                        <nav aria-label="Services pagination" class="pagination-wrapper" style="margin-top: 2rem;">
                            <ul class="pagination">
                                <li class="page-item <?php echo $page <= 1 ? 'disabled' : ''; ?>">
                                    <a class="page-link" href="<?php echo $page > 1 ? '?page=' . ($page - 1) : '#'; ?>" aria-label="Previous">
                                        <span aria-hidden="true">&laquo;</span>
                                    </a>
                                </li>

                                <?php
                                // Show page numbers with ellipsis for large page counts
                                if ($total_pages <= 7) {
                                    // Show all pages
                                    for ($i = 1; $i <= $total_pages; $i++) {
                                        $active = $i === $page ? 'active' : '';
                                        echo '<li class="page-item ' . $active . '"><a class="page-link" href="?page=' . $i . '">' . $i . '</a></li>';
                                    }
                                } else {
                                    // Show first page
                                    echo '<li class="page-item"><a class="page-link" href="?page=1">1</a></li>';
                                    if ($page > 3) {
                                        echo '<li class="page-item disabled"><span class="page-link">…</span></li>';
                                    }

                                    // Show pages around current page
                                    for ($i = max(2, $page - 1); $i <= min($total_pages - 1, $page + 1); $i++) {
                                        $active = $i === $page ? 'active' : '';
                                        echo '<li class="page-item ' . $active . '"><a class="page-link" href="?page=' . $i . '">' . $i . '</a></li>';
                                    }

                                    // Show last page
                                    if ($page < $total_pages - 2) {
                                        echo '<li class="page-item disabled"><span class="page-link">…</span></li>';
                                    }
                                    echo '<li class="page-item"><a class="page-link" href="?page=' . $total_pages . '">' . $total_pages . '</a></li>';
                                }
                                ?>

                                <li class="page-item <?php echo $page >= $total_pages ? 'disabled' : ''; ?>">
                                    <a class="page-link" href="<?php echo $page < $total_pages ? '?page=' . ($page + 1) : '#'; ?>" aria-label="Next">
                                        <span aria-hidden="true">&raquo;</span>
                                    </a>
                                </li>
                            </ul>
                            <div class="pagination-info">
                                Showing <?php echo min($offset + 1, $total_services); ?>-<?php echo min($offset + $per_page, $total_services); ?> of <?php echo $total_services; ?> services
                            </div>
                        </nav>
                    <?php endif; ?>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <?php include __DIR__ . '/../includes/partials/admin-footer.php'; ?>
    
    <!-- Add Service Modal (Bootstrap) -->
    <div class="modal fade admin-modal" id="addServiceModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Add New Service</h5>
                    <button type="button" class="btn-close" aria-label="Close" data-bs-dismiss="modal"></button>
                </div>
                <form method="POST" action="">
                    <input type="hidden" name="action" value="add">
                    <input type="hidden" name="csrf_token" value="<?php echo get_csrf_token(); ?>">
                    <div class="modal-body">
                        <div class="modal-form-grid">
                            <div class="form-group span-2">
                                <label for="name">Service Name *</label>
                                <input type="text" class="form-control" name="name" id="name" required minlength="2" maxlength="100">
                            </div>
                            <div class="form-group span-2">
                                <label for="description">Description</label>
                                <textarea class="form-control" name="description" id="description" rows="3"></textarea>
                            </div>
                            <div class="form-group">
                                <label for="base_price">Base Price *</label>
                                <input type="number" class="form-control" name="base_price" id="base_price" step="0.01" min="0" required>
                            </div>
                            <div class="form-group">
                                <label for="duration_minutes">Duration (minutes)</label>
                                <input type="number" class="form-control" name="duration_minutes" id="duration_minutes" min="0">
                            </div>
                            <div class="form-group">
                                <label for="display_order">Service Order</label>
                                <input type="number" class="form-control" name="display_order" id="display_order" min="1" value="<?php echo $max_display_order + 1; ?>">
                            </div>
                            <div class="form-group check-group span-2">
                                <input type="checkbox" name="active" id="add_active" checked>
                                <label for="add_active">Active (shown on public site)</label>
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                        <button type="submit" class="btn btn-primary">Save Service</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
    
    <!-- Edit Service Modal (Bootstrap) -->
    <div class="modal fade admin-modal" id="editServiceModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Edit Service</h5>
                    <button type="button" class="btn-close" aria-label="Close" onclick="closeEditServiceModal()"></button>
                </div>
                <form method="POST" action="">
                    <input type="hidden" name="action" value="edit">
                    <input type="hidden" name="service_id" id="edit_service_id">
                    <input type="hidden" name="csrf_token" value="<?php echo get_csrf_token(); ?>">
                    <div class="modal-body">
                        <div class="modal-form-grid">
                            <div class="form-group span-2">
                                <label for="edit_name">Service Name *</label>
                                <input type="text" class="form-control" name="name" id="edit_name" required minlength="2" maxlength="100">
                            </div>
                            <div class="form-group span-2">
                                <label for="edit_description">Description</label>
                                <textarea class="form-control" name="description" id="edit_description" rows="3"></textarea>
                            </div>
                            <div class="form-group">
                                <label for="edit_base_price">Base Price *</label>
                                <input type="number" class="form-control" name="base_price" id="edit_base_price" step="0.01" min="0" required>
                            </div>
                            <div class="form-group">
                                <label for="edit_duration_minutes">Duration (minutes)</label>
                                <input type="number" class="form-control" name="duration_minutes" id="edit_duration_minutes" min="0">
                            </div>
                            <div class="form-group">
                                <label for="edit_display_order">Service Order</label>
                                <input type="number" class="form-control" name="display_order" id="edit_display_order" min="1">
                            </div>
                            <div class="form-group check-group span-2">
                                <input type="checkbox" name="active" id="edit_active">
                                <label for="edit_active">Active (shown on public site)</label>
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" onclick="closeEditServiceModal()">Cancel</button>
                        <button type="submit" class="btn btn-primary">Update Service</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
    
    <!-- Delete Service Modal (Bootstrap) -->
    <div class="modal fade admin-modal" id="deleteServiceModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Delete Service</h5>
                    <button type="button" class="btn-close" aria-label="Close" onclick="closeDeleteServiceModal()"></button>
                </div>
                <form method="POST" action="">
                    <input type="hidden" name="action" value="delete">
                    <input type="hidden" name="service_id" id="delete_service_id">
                    <input type="hidden" name="csrf_token" value="<?php echo get_csrf_token(); ?>">
                    <div class="modal-body">
                        <p>Are you sure you want to delete this service?</p>
                        <p><strong id="delete_service_name"><?php echo htmlspecialchars($_GET['service_name'] ?? ''); ?></strong></p>
                        <div class="warning">
                            <p><strong>Warning:</strong> This action cannot be undone.</p>
                            <p>If this service has existing appointments, you cannot delete it. Consider deactivating it instead.</p>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="submit" class="btn btn-danger">Yes, Delete</button>
                        <button type="button" class="btn btn-secondary" onclick="closeDeleteServiceModal()">Cancel</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
    
    <script src="<?php echo BASE_URL; ?>/assets/vendor/bootstrap/bootstrap.bundle.min.js"></script>
    <script src="<?php echo BASE_URL; ?>/assets/js/admin.js"></script>
</body>
</html>
