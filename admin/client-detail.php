<?php
/**
 * Admin Client Detail - Lawrence Jackson Lawn Service
 * 
 * This page displays individual client profile with complete information,
 * appointment history, properties, and management options.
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

// Get client ID from URL
$client_id = sanitize_int($_GET['id'] ?? 0);

if (empty($client_id)) {
    set_flash_message('Client ID is required.', 'error');
    header('Location: /admin/clients.php');
    exit;
}

// Handle form submissions
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if ($_POST['action'] === 'edit_client') {
        // CSRF validation
        verify_csrf_token($_POST['csrf_token']);
        
        // Input validation
        $first_name = validate_required($_POST['first_name'], 'First name is required');
        $last_name = validate_required($_POST['last_name'], 'Last name is required');
        $email = validate_email($_POST['email']);
        $phone = validate_phone($_POST['phone']);
        $status = validate_enum($_POST['status'], ['active', 'inactive', 'suspended']);
        
        if ($first_name && $last_name && $email && $phone) {
            // Check email uniqueness (excluding current client)
            $existing_user = fetch_one(
                "SELECT id FROM users WHERE email = ? AND id != ? AND role = 'client'",
                [$email, $client_id]
            );
            
            if ($existing_user) {
                set_flash_message('Email already exists.', 'error');
            } else {
                // Update client
                execute_update(
                    "UPDATE users SET first_name = ?, last_name = ?, email = ?, phone = ?, status = ?, updated_at = NOW() WHERE id = ? AND role = 'client'",
                    [$first_name, $last_name, $email, $phone, $status, $client_id]
                );
                
                // Log admin action
                log_auth_event('client_updated', [
                    'client_id' => $client_id,
                    'admin_id' => get_current_user_id()
                ]);
                
                set_flash_message('Client information updated successfully.', 'success');
                
                // Redirect to prevent form resubmission
                header('Location: ' . $_SERVER['PHP_SELF'] . '?id=' . $client_id);
                exit;
            }
        }
    } elseif ($_POST['action'] === 'add_property') {
        verify_csrf_token($_POST['csrf_token']);

        $address = trim($_POST['property_address'] ?? '');
        $city = trim($_POST['property_city'] ?? '');
        $state = trim($_POST['property_state'] ?? '');
        $zip = trim($_POST['property_zip'] ?? '');
        $size = trim($_POST['property_size'] ?? '');
        $instructions = trim($_POST['property_instructions'] ?? '');

        $errors = [];
        if ($address === '') $errors[] = 'Address is required.';
        if ($city === '') $errors[] = 'City is required.';
        if ($state === '') $errors[] = 'State is required.';
        if ($zip === '') $errors[] = 'ZIP Code is required.';

        // Normalize size: if not numeric, store as NULL to avoid truncation issues
        if ($size === '' || !is_numeric($size)) {
            $size = null;
        } else {
            $size = substr($size, 0, 20); // keep it small
        }

        if (!empty($errors)) {
            set_flash_message(implode(' ', $errors), 'error');
        } else {
            execute_insert(
                "INSERT INTO properties (user_id, address, city, state, zip_code, property_size, special_instructions, created_at, updated_at)
                 VALUES (?, ?, ?, ?, ?, ?, ?, NOW(), NOW())",
                [$client_id, $address, $city, $state, $zip, $size, $instructions]
            );

            log_auth_event('property_added', [
                'client_id' => $client_id,
                'admin_id' => get_current_user_id()
            ]);

            set_flash_message('Property added successfully.', 'success');
            header('Location: ' . $_SERVER['PHP_SELF'] . '?id=' . $client_id);
            exit;
        }
    }
}

// Fetch client data
$client = fetch_one(
    "SELECT * FROM users WHERE id = ? AND role = 'client'",
    [$client_id]
);

if (!$client) {
    set_flash_message('Client not found.', 'error');
    header('Location: /admin/clients.php');
    exit;
}

// Fetch client properties
$properties = fetch_all(
    "SELECT * FROM properties WHERE user_id = ? ORDER BY created_at ASC",
    [$client_id]
);

// Fetch client appointments
$appointments = fetch_all(
    "SELECT a.*, s.name as service_name, p.address 
     FROM appointments a 
     JOIN services s ON a.service_id = s.id 
     JOIN properties p ON a.property_id = p.id 
     WHERE a.user_id = ? 
     ORDER BY a.appointment_date DESC",
    [$client_id]
);

// Calculate client statistics
$total_appointments = count($appointments);
$total_spent = fetch_one(
    "SELECT SUM(actual_cost) as total FROM appointments WHERE user_id = ? AND status = 'completed'",
    [$client_id]
)['total'] ?? 0;

$last_service = null;
if (!empty($appointments)) {
    $last_service = $appointments[0]; // First appointment (sorted by date DESC)
}

// Helper functions
function format_currency($amount) {
    return '$' . number_format($amount ?? 0, 2);
}

function format_date($date) {
    if (empty($date)) return 'Never';
    return date('M j, Y', strtotime($date));
}

function get_status_badge_class($status) {
    switch ($status) {
        case 'pending': return 'status-pending';
        case 'confirmed': return 'status-confirmed';
        case 'in_progress': return 'status-in-progress';
        case 'completed': return 'status-completed';
        case 'cancelled': return 'status-cancelled';
        default: return 'status-unknown';
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Client Profile - <?php echo htmlspecialchars($client['first_name'] . ' ' . $client['last_name']); ?> - LJ Lawn Service</title>
    <link rel="stylesheet" href="<?php echo BASE_URL; ?>/assets/vendor/bootstrap/bootstrap.min.css">
    <link rel="stylesheet" href="<?php echo BASE_URL; ?>/assets/css/main.css">
    <link rel="stylesheet" href="<?php echo BASE_URL; ?>/assets/css/admin-panel.css">
    <link rel="stylesheet" href="<?php echo BASE_URL; ?>/redesign/portal.css?v=arch">
</head>
<body>
    <?php include __DIR__ . '/../includes/partials/admin-header.php'; ?>
    
    <div class="admin-page">
            <!-- Breadcrumb -->
            <div class="breadcrumb">
                <a href="/admin/clients.php">Clients</a> > 
                <span><?php echo htmlspecialchars($client['first_name'] . ' ' . $client['last_name']); ?></span>
            </div>
            
            <div class="page-header">
                <h1><?php echo htmlspecialchars($client['first_name'] . ' ' . $client['last_name']); ?></h1>
                <div class="header-actions">
                    <button onclick="openEditClientModal()" class="btn btn-primary">Edit Client</button>
                    <a href="tel:<?php echo htmlspecialchars($client['phone']); ?>" class="btn btn-secondary">Call</a>
                    <a href="mailto:<?php echo htmlspecialchars($client['email']); ?>" class="btn btn-secondary">Email</a>
                    <a href="/admin/appointments.php?action=add&client_id=<?php echo $client['id']; ?>" class="btn btn-success">Book Appointment</a>
                </div>
            </div>
            
            <?php include __DIR__ . '/../includes/partials/flash-messages.php'; ?>
            
            <!-- Client Profile Header -->
            <div class="client-profile-header">
                <div class="client-avatar-large">
                    <?php echo strtoupper(substr($client['first_name'], 0, 1) . substr($client['last_name'], 0, 1)); ?>
                </div>
                <div class="client-header-info">
                    <h2><?php echo htmlspecialchars($client['first_name'] . ' ' . $client['last_name']); ?></h2>
                    <span class="status-badge <?php echo get_status_badge_class($client['status']); ?>">
                        <?php echo ucfirst($client['status']); ?>
                    </span>
                    <div class="client-contact-info">
                        <p><strong>Email:</strong> <a href="mailto:<?php echo htmlspecialchars($client['email']); ?>"><?php echo htmlspecialchars($client['email']); ?></a></p>
                        <p><strong>Phone:</strong> <a href="tel:<?php echo htmlspecialchars($client['phone']); ?>"><?php echo htmlspecialchars($client['phone']); ?></a></p>
                        <p><strong>Member Since:</strong> <?php echo format_date($client['created_at']); ?></p>
                    </div>
                </div>
                <div class="client-stats-summary">
                    <div class="stat-item">
                        <span class="stat-value"><?php echo $total_appointments; ?></span>
                        <span class="stat-label">Total Appointments</span>
                    </div>
                    <div class="stat-item">
                        <span class="stat-value"><?php echo format_currency($total_spent); ?></span>
                        <span class="stat-label">Total Spent</span>
                    </div>
                    <div class="stat-item">
                        <span class="stat-value"><?php echo count($properties); ?></span>
                        <span class="stat-label">Properties</span>
                    </div>
                </div>
            </div>
            
            <!-- Tabs Navigation -->
            <div class="tabs-navigation">
                <button class="tab-btn active" data-tab="overview">Overview</button>
                <button class="tab-btn" data-tab="appointments">Appointments</button>
                <button class="tab-btn" data-tab="properties">Properties</button>
                <button class="tab-btn" data-tab="notes">Notes</button>
            </div>
            
            <!-- Tab Content -->
            <div class="tabs-content">
                <!-- Overview Tab -->
                <div id="overview-tab" class="tab-content active">
                    <div class="overview-grid">
                        <div class="overview-section">
                            <h3>Client Information</h3>
                            <div class="info-grid">
                                <div class="info-item">
                                    <label>Full Name:</label>
                                    <span><?php echo htmlspecialchars($client['first_name'] . ' ' . $client['last_name']); ?></span>
                                </div>
                                <div class="info-item">
                                    <label>Email:</label>
                                    <span><a href="mailto:<?php echo htmlspecialchars($client['email']); ?>"><?php echo htmlspecialchars($client['email']); ?></a></span>
                                </div>
                                <div class="info-item">
                                    <label>Phone:</label>
                                    <span><a href="tel:<?php echo htmlspecialchars($client['phone']); ?>"><?php echo htmlspecialchars($client['phone']); ?></a></span>
                                </div>
                                <div class="info-item">
                                    <label>Status:</label>
                                    <span class="status-badge <?php echo get_status_badge_class($client['status']); ?>">
                                        <?php echo ucfirst($client['status']); ?>
                                    </span>
                                </div>
                                <div class="info-item">
                                    <label>Member Since:</label>
                                    <span><?php echo format_date($client['created_at']); ?></span>
                                </div>
                                <div class="info-item">
                                    <label>Last Login:</label>
                                    <span><?php echo format_date($client['last_login']); ?></span>
                                </div>
                            </div>
                        </div>
                        
                        <div class="overview-section">
                            <h3>Service Summary</h3>
                            <div class="service-summary">
                                <div class="summary-item">
                                    <span class="summary-label">Total Appointments:</span>
                                    <span class="summary-value"><?php echo $total_appointments; ?></span>
                                </div>
                                <div class="summary-item">
                                    <span class="summary-label">Completed Services:</span>
                                    <span class="summary-value"><?php echo count(array_filter($appointments, function($a) { return $a['status'] === 'completed'; })); ?></span>
                                </div>
                                <div class="summary-item">
                                    <span class="summary-label">Total Revenue:</span>
                                    <span class="summary-value"><?php echo format_currency($total_spent); ?></span>
                                </div>
                                <div class="summary-item">
                                    <span class="summary-label">Average Service Cost:</span>
                                    <span class="summary-value"><?php echo format_currency($total_appointments > 0 ? $total_spent / $total_appointments : 0); ?></span>
                                </div>
                                <div class="summary-item">
                                    <span class="summary-label">Last Service:</span>
                                    <span class="summary-value"><?php echo $last_service ? format_date($last_service['appointment_date']) : 'Never'; ?></span>
                                </div>
                            </div>
                        </div>
                        
                        <div class="overview-section">
                            <h3>Recent Activity</h3>
                            <?php if (empty($appointments)): ?>
                                <p>No appointments yet.</p>
                            <?php else: ?>
                                <div class="recent-appointments">
                                    <?php 
                                    $recent_appointments = array_slice($appointments, 0, 5);
                                    foreach ($recent_appointments as $appointment): 
                                    ?>
                                        <div class="appointment-summary">
                                            <div class="appointment-date">
                                                <?php echo date('M j, Y', strtotime($appointment['appointment_date'])); ?>
                                            </div>
                                            <div class="appointment-details">
                                                <h4><?php echo htmlspecialchars($appointment['service_name']); ?></h4>
                                                <p><?php echo htmlspecialchars($appointment['address']); ?></p>
                                            </div>
                                            <div class="appointment-status">
                                                <span class="status-badge <?php echo get_status_badge_class($appointment['status']); ?>">
                                                    <?php echo ucfirst($appointment['status']); ?>
                                                </span>
                                                <?php if ($appointment['status'] === 'completed'): ?>
                                                    <span class="cost"><?php echo format_currency($appointment['actual_cost']); ?></span>
                                                <?php endif; ?>
                                            </div>
                                        </div>
                                    <?php endforeach; ?>
                                </div>
                                <a href="/admin/appointments.php?client_id=<?php echo $client['id']; ?>" class="btn btn-secondary">View All Appointments</a>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
                
                <!-- Appointments Tab -->
                <div id="appointments-tab" class="tab-content">
                    <div class="section-header">
                        <h3>Appointment History</h3>
                        <a href="/admin/appointments.php?action=add&client_id=<?php echo $client['id']; ?>" class="btn btn-primary">Book New Appointment</a>
                    </div>
                    
                    <?php if (empty($appointments)): ?>
                        <div class="empty-state">
                            <p>No appointments found for this client.</p>
                            <a href="/admin/appointments.php?action=add&client_id=<?php echo $client['id']; ?>" class="btn btn-primary">Book First Appointment</a>
                        </div>
                    <?php else: ?>
                        <div class="admin-table">
                            <div class="table-header">
                                <div>Date</div>
                                <div>Service</div>
                                <div>Address</div>
                                <div>Status</div>
                                <div>Cost</div>
                                <div>Actions</div>
                            </div>
                            
                            <?php foreach ($appointments as $appointment): ?>
                                <div class="table-row">
                                    <div>
                                        <?php echo date('M j, Y', strtotime($appointment['appointment_date'])); ?><br>
                                        <?php echo date('g:i A', strtotime($appointment['appointment_time'])); ?>
                                    </div>
                                    <div><?php echo htmlspecialchars($appointment['service_name']); ?></div>
                                    <div><?php echo htmlspecialchars($appointment['address']); ?></div>
                                    <div>
                                        <span class="status-badge <?php echo get_status_badge_class($appointment['status']); ?>">
                                            <?php echo ucfirst($appointment['status']); ?>
                                        </span>
                                    </div>
                                    <div>
                                        <?php if ($appointment['status'] === 'completed'): ?>
                                            <?php echo format_currency($appointment['actual_cost']); ?>
                                        <?php else: ?>
                                            -
                                        <?php endif; ?>
                                    </div>
                                    <div>
                                        <button onclick="openAppointmentModal(<?php echo $appointment['id']; ?>)" class="btn btn-sm btn-secondary">View</button>
                                    </div>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    <?php endif; ?>
                </div>
                
                <!-- Properties Tab -->
                <div id="properties-tab" class="tab-content">
                    <div class="section-header">
                        <h3>Client Properties</h3>
                        <button onclick="openAddPropertyModal()" class="btn btn-primary">Add Property</button>
                    </div>
                    
                    <?php if (empty($properties)): ?>
                        <div class="empty-state">
                            <p>No properties found for this client.</p>
                            <button onclick="openAddPropertyModal()" class="btn btn-primary">Add First Property</button>
                        </div>
                    <?php else: ?>
                        <div class="properties-list">
                            <?php foreach ($properties as $property): ?>
                                <div class="property-card">
                                    <div class="property-header">
                                        <h4><?php echo htmlspecialchars($property['address']); ?></h4>
                                    </div>
                                    <div class="property-details">
                                        <p><strong>City:</strong> <?php echo htmlspecialchars($property['city'] . ', ' . $property['state']); ?></p>
                                        <p><strong>ZIP Code:</strong> <?php echo htmlspecialchars($property['zip_code']); ?></p>
                                        <?php if (!empty($property['property_size'])): ?>
                                            <p><strong>Property Size:</strong> <?php echo htmlspecialchars($property['property_size']); ?></p>
                                        <?php endif; ?>
                                        <?php if (!empty($property['special_instructions'])): ?>
                                            <p><strong>Special Instructions:</strong> <?php echo htmlspecialchars($property['special_instructions']); ?></p>
                                        <?php endif; ?>
                                    </div>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    <?php endif; ?>
                </div>
                
                <!-- Notes Tab -->
                <div id="notes-tab" class="tab-content">
                    <div class="section-header">
                        <h3>Internal Notes</h3>
                        <button onclick="openAddNoteModal()" class="btn btn-primary">Add Note</button>
                    </div>
                    
                    <div class="notes-section">
                        <div class="empty-state">
                            <p>No notes yet. Add internal notes about this client for future reference.</p>
                            <button onclick="openAddNoteModal()" class="btn btn-primary">Add First Note</button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <?php include __DIR__ . '/../includes/partials/admin-footer.php'; ?>
    
    <!-- Appointment Modal -->
    <?php include __DIR__ . '/../includes/partials/appointment-modal.php'; ?>
    
    <!-- Edit Client Modal -->
    <div id="editClientModal" class="admin-modal" style="display: none;">
        <div class="modal-content">
            <div class="modal-header">
                <h3>Edit Client Information</h3>
                <button onclick="closeEditClientModal()" class="btn-close">&times;</button>
            </div>
            <form method="POST" action="">
                <input type="hidden" name="action" value="edit_client">
                <input type="hidden" name="csrf_token" value="<?php echo get_csrf_token(); ?>">
                <div class="modal-body">
                    <div class="form-group">
                        <label for="first_name">First Name</label>
                        <input type="text" name="first_name" id="first_name" value="<?php echo htmlspecialchars($client['first_name']); ?>" required>
                    </div>
                    <div class="form-group">
                        <label for="last_name">Last Name</label>
                        <input type="text" name="last_name" id="last_name" value="<?php echo htmlspecialchars($client['last_name']); ?>" required>
                    </div>
                    <div class="form-group">
                        <label for="email">Email</label>
                        <input type="email" name="email" id="email" value="<?php echo htmlspecialchars($client['email']); ?>" required>
                    </div>
                    <div class="form-group">
                        <label for="phone">Phone</label>
                        <input type="tel" name="phone" id="phone" value="<?php echo htmlspecialchars($client['phone']); ?>" required>
                    </div>
                    <div class="form-group">
                        <label for="status">Status</label>
                        <select name="status" id="status">
                            <option value="active" <?php echo $client['status'] === 'active' ? 'selected' : ''; ?>>Active</option>
                            <option value="inactive" <?php echo $client['status'] === 'inactive' ? 'selected' : ''; ?>>Inactive</option>
                            <option value="suspended" <?php echo $client['status'] === 'suspended' ? 'selected' : ''; ?>>Suspended</option>
                        </select>
                    </div>
                </div>
                <div class="modal-actions">
                    <button type="submit" class="btn btn-primary">Save Changes</button>
                    <button type="button" onclick="closeEditClientModal()" class="btn btn-secondary">Cancel</button>
                </div>
            </form>
        </div>
    </div>

    <!-- Add Property Modal (Bootstrap) -->
    <div class="modal fade admin-modal" id="addPropertyModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Add Property</h5>
                    <button type="button" class="btn-close" aria-label="Close" onclick="closeAddPropertyModal()"></button>
                </div>
                <form method="POST" action="">
                    <input type="hidden" name="action" value="add_property">
                    <input type="hidden" name="csrf_token" value="<?php echo get_csrf_token(); ?>">
                    <div class="modal-body">
                        <div class="form-group">
                            <label for="property_address">Address *</label>
                            <input type="text" class="form-control" name="property_address" id="property_address" required>
                        </div>
                        <div class="form-group">
                            <label for="property_city">City *</label>
                            <input type="text" class="form-control" name="property_city" id="property_city" required>
                        </div>
                        <div class="form-group">
                            <label for="property_state">State *</label>
                            <input type="text" class="form-control" name="property_state" id="property_state" required>
                        </div>
                        <div class="form-group">
                            <label for="property_zip">ZIP Code *</label>
                            <input type="text" class="form-control" name="property_zip" id="property_zip" required>
                        </div>
                        <div class="form-group">
                            <label for="property_size">Property Size</label>
                            <input type="text" class="form-control" name="property_size" id="property_size" placeholder="e.g., small / medium / large">
                        </div>
                        <div class="form-group">
                            <label for="property_instructions">Special Instructions</label>
                            <textarea class="form-control" name="property_instructions" id="property_instructions" rows="3" placeholder="Gate codes, pets, etc."></textarea>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" onclick="closeAddPropertyModal()">Cancel</button>
                        <button type="submit" class="btn btn-primary">Save Property</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <script src="<?php echo BASE_URL; ?>/assets/vendor/bootstrap/bootstrap.bundle.min.js"></script>
    <script src="<?php echo BASE_URL; ?>/assets/js/admin.js"></script>
</body>
</html>
