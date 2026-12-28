<?php
/**
 * Client Properties Page
 *
 * Purpose: Property management page allowing clients to add, edit, and manage their property information with CSRF protection
 * Dependencies: Requires includes/auth.php, includes/security.php, includes/db.php, includes/partials/
 * Security: All operations filtered by user_id, CSRF protected, input validated and sanitized
 *
 * @author Lawrence Jackson Lawn Service - Phase 6: Client Portal
 * @version 1.0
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

// Initialize session and require login
init_session();
require_login();

// Get current user ID
$user_id = get_current_user_id();

// Handle page mode detection
$action = sanitize_string($_GET['action'] ?? 'list');
$property_id = isset($_GET['id']) ? sanitize_int($_GET['id']) : null;

// Initialize variables
$errors = [];
$property = null;

// Handle different page modes
switch ($action) {
    case 'edit':
        if ($property_id) {
            $property = fetch_one(
                "SELECT * FROM properties WHERE id = ? AND user_id = ?",
                [$property_id, $user_id]
            );
            if (!$property) {
                set_flash_message('Property not found or you do not have permission to edit it.', 'error');
                header('Location: ' . BASE_URL . '/client/properties.php');
                exit;
            }
        }
        break;

    case 'delete':
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            // Read property ID from POST instead of GET
            $property_id = isset($_POST['id']) ? sanitize_int($_POST['id']) : ($property_id ?? null);

            if (!$property_id) {
                set_flash_message('Property ID is required for deletion.', 'error');
                header('Location: ' . BASE_URL . '/client/properties.php');
                exit;
            }

            // Verify CSRF token
            if (!verify_csrf_token($_POST['csrf_token'] ?? '')) {
                $errors[] = 'Security token expired. Please refresh the page and try again.';
            } else {
                // First verify ownership before any other operations
                $ownership_check = fetch_one(
                    "SELECT id FROM properties WHERE id = ? AND user_id = ?",
                    [$property_id, $user_id]
                );

                if (!$ownership_check) {
                    set_flash_message('Property not found or you do not have permission to delete it.', 'error');
                    header('Location: ' . BASE_URL . '/client/properties.php');
                    exit;
                }

                // Check if property has appointments
                $appointment_count = fetch_one(
                    "SELECT COUNT(*) as count FROM appointments WHERE property_id = ?",
                    [$property_id]
                )['count'];

                if ($appointment_count > 0) {
                    set_flash_message('Cannot delete property with existing appointments.', 'error');
                } else {
                    // Delete property
                    execute_update(
                        "DELETE FROM properties WHERE id = ? AND user_id = ?",
                        [$property_id, $user_id]
                    );
                    set_flash_message('Property deleted successfully!', 'success');
                }
                header('Location: ' . BASE_URL . '/client/properties.php');
                exit;
            }
        }
        break;

    case 'add':
        // Default empty property for add form
        $property = [
            'address' => '',
            'city' => 'St. Louis',
            'state' => 'MO',
            'zip_code' => '',
            'property_size' => '',
            'lawn_condition' => '',
            'special_instructions' => ''
        ];
        break;

    case 'list':
    default:
        // List all properties for current user
        $properties = fetch_all(
            "SELECT * FROM properties WHERE user_id = ? ORDER BY created_at ASC",
            [$user_id]
        );
        break;
}

// Handle form submission for add/edit
if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($action === 'add' || $action === 'edit')) {
    // Verify CSRF token
    if (!verify_csrf_token($_POST['csrf_token'] ?? '')) {
        $errors[] = 'Security token expired. Please refresh the page and try again.';
    } else {
        // Validate and sanitize inputs
        $address = sanitize_string($_POST['address'] ?? '');
        $city = sanitize_string($_POST['city'] ?? 'St. Louis');
        $state = sanitize_string($_POST['state'] ?? 'MO');
        $zip_code = sanitize_string($_POST['zip_code'] ?? '');
        $property_size = sanitize_string($_POST['property_size'] ?? '');
        $lawn_condition = sanitize_string($_POST['lawn_condition'] ?? '');
        $special_instructions = sanitize_string($_POST['special_instructions'] ?? '');

        // Validation
        if (!validate_required($address)) {
            $errors[] = 'Address is required.';
        }
        if (!validate_length($address, 5, 255)) {
            $errors[] = 'Address must be between 5 and 255 characters.';
        }

        if (!validate_required($city)) {
            $errors[] = 'City is required.';
        }
        if (!validate_length($city, 2, 100)) {
            $errors[] = 'City must be between 2 and 100 characters.';
        }

        if (!validate_required($state)) {
            $errors[] = 'State is required.';
        }
        if (!validate_length($state, 2, 2)) {
            $errors[] = 'State must be exactly 2 characters.';
        }

        if (!validate_required($zip_code)) {
            $errors[] = 'ZIP code is required.';
        }
        if (!preg_match('/^\d{5}(-\d{4})?$/', $zip_code)) {
            $errors[] = 'ZIP code must be in format 12345 or 12345-6789.';
        }

        if (!empty($property_size) && !validate_enum($property_size, ['small', 'medium', 'large'])) {
            $errors[] = 'Invalid property size selected.';
        }

        if (!empty($lawn_condition) && !validate_enum($lawn_condition, ['excellent', 'good', 'fair', 'poor'])) {
            $errors[] = 'Invalid lawn condition selected.';
        }

        // Process form if no errors
        if (empty($errors)) {
            try {
                if ($action === 'add') {
                    // Add new property
                    execute_insert(
                        "INSERT INTO properties (user_id, address, city, state, zip_code, property_size, lawn_condition, special_instructions)
                         VALUES (?, ?, ?, ?, ?, ?, ?, ?)",
                        [$user_id, $address, $city, $state, $zip_code, $property_size, $lawn_condition, $special_instructions]
                    );
                    set_flash_message('Property added successfully!', 'success');
                } else {
                    // Update existing property
                    execute_update(
                        "UPDATE properties SET address = ?, city = ?, state = ?, zip_code = ?, property_size = ?, lawn_condition = ?, special_instructions = ?
                         WHERE id = ? AND user_id = ?",
                        [$address, $city, $state, $zip_code, $property_size, $lawn_condition, $special_instructions, $property_id, $user_id]
                    );
                    set_flash_message('Property updated successfully!', 'success');
                }

                header('Location: ' . BASE_URL . '/client/properties.php');
                exit;

            } catch (Exception $e) {
                error_log('Property save failed: ' . $e->getMessage());
                $errors[] = 'An error occurred while saving the property. Please try again.';
            }
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <?php include __DIR__ . '/../includes/partials/meta-tags.php'; ?>
    <?php render_meta_tags('My Properties', 'Manage your property information'); ?>
    <link rel="stylesheet" href="<?php echo BASE_URL; ?>/assets/css/main.css">
    <link rel="stylesheet" href="<?php echo BASE_URL; ?>/assets/css/client-portal.css">
    <link rel="stylesheet" href="<?php echo BASE_URL; ?>/redesign/portal.css?v=arch">
</head>
<body>
    <?php include __DIR__ . '/../includes/partials/header.php'; ?>
    <?php include __DIR__ . '/../includes/partials/flash-messages.php'; ?>

    <main class="properties-page">
        <div class="container">
            <?php if ($action === 'list'): ?>
                <!-- List View -->
                <div class="page-header">
                    <h1>My Properties</h1>
                    <a href="<?php echo BASE_URL; ?>/client/properties.php?action=add" class="btn btn-primary">Add New Property</a>
                </div>

                <?php if (!empty($properties)): ?>
                    <div class="properties-grid">
                        <?php foreach ($properties as $prop): ?>
                            <div class="property-card">
                                <div class="property-details">
                                    <h3>
                                        <?php echo sanitize_string($prop['address']); ?>
                                    </h3>
                                    <p>
                                        <?php echo sanitize_string($prop['city']); ?>,
                                        <?php echo sanitize_string($prop['state']); ?>
                                        <?php echo sanitize_string($prop['zip_code']); ?>
                                    </p>

                                    <?php if ($prop['property_size']): ?>
                                        <p><strong>Size:</strong>
                                            <?php
                                            $size_labels = [
                                                'small' => 'Small (under 5,000 sq ft)',
                                                'medium' => 'Medium (5,000-10,000 sq ft)',
                                                'large' => 'Large (over 10,000 sq ft)'
                                            ];
                                            echo $size_labels[$prop['property_size']] ?? 'Not specified';
                                            ?>
                                        </p>
                                    <?php endif; ?>

                                    <?php if ($prop['lawn_condition']): ?>
                                        <p><strong>Condition:</strong>
                                            <?php
                                            $condition_labels = [
                                                'excellent' => 'Excellent',
                                                'good' => 'Good',
                                                'fair' => 'Fair',
                                                'poor' => 'Poor'
                                            ];
                                            echo $condition_labels[$prop['lawn_condition']] ?? 'Not specified';
                                            ?>
                                        </p>
                                    <?php endif; ?>

                                    <?php if ($prop['special_instructions']): ?>
                                        <p><strong>Special Instructions:</strong>
                                            <?php echo sanitize_string(substr($prop['special_instructions'], 0, 100)); ?>
                                            <?php if (strlen($prop['special_instructions']) > 100): ?>...<?php endif; ?>
                                        </p>
                                    <?php endif; ?>
                                </div>

                                <div class="property-actions">
                                    <a href="<?php echo BASE_URL; ?>/client/properties.php?action=edit&id=<?php echo $prop['id']; ?>"
                                       class="btn btn-outline">Edit</a>
                                    <button class="btn btn-danger"
                                            onclick="confirmDelete(<?php echo $prop['id']; ?>, '<?php echo sanitize_string($prop['address']); ?>')">
                                        Delete
                                    </button>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                <?php else: ?>
                    <div class="empty-state">
                        <div class="empty-icon">🏠</div>
                        <h3>No properties added yet</h3>
                        <p>Add your first property to get started with booking lawn care services.</p>
                        <a href="<?php echo BASE_URL; ?>/client/properties.php?action=add" class="btn btn-primary">Add Property</a>
                    </div>
                <?php endif; ?>

            <?php elseif ($action === 'add' || $action === 'edit'): ?>
                <!-- Add/Edit Form -->
                <div class="page-header">
                    <h1><?php echo $action === 'add' ? 'Add New Property' : 'Edit Property'; ?></h1>
                    <a href="<?php echo BASE_URL; ?>/client/properties.php" class="btn btn-outline">Back to Properties</a>
                </div>

                <?php if (!empty($errors)): ?>
                    <div class="alert alert-error">
                        <h3>Please fix the following errors:</h3>
                        <ul>
                            <?php foreach ($errors as $error): ?>
                                <li><?php echo sanitize_string($error); ?></li>
                            <?php endforeach; ?>
                        </ul>
                    </div>
                <?php endif; ?>

                <form method="post" action="<?php echo htmlspecialchars($_SERVER['REQUEST_URI']); ?>"
                      class="property-form">
                    <input type="hidden" name="csrf_token" value="<?php echo get_csrf_token(); ?>">

                    <div class="form-section">
                        <h2>Property Information</h2>

                        <div class="form-group">
                            <label for="address">Street Address *</label>
                            <input type="text" id="address" name="address"
                                   value="<?php echo sanitize_string($property['address'] ?? ''); ?>"
                                   required maxlength="255"
                                   placeholder="123 Main Street">
                        </div>

                        <div class="form-row">
                            <div class="form-group">
                                <label for="city">City *</label>
                                <input type="text" id="city" name="city"
                                       value="<?php echo sanitize_string($property['city'] ?? 'St. Louis'); ?>"
                                       required maxlength="100">
                            </div>

                            <div class="form-group">
                                <label for="state">State *</label>
                                <input type="text" id="state" name="state"
                                       value="<?php echo sanitize_string($property['state'] ?? 'MO'); ?>"
                                       required maxlength="2" pattern="[A-Z]{2}"
                                       placeholder="MO">
                            </div>

                            <div class="form-group">
                                <label for="zip_code">ZIP Code *</label>
                                <input type="text" id="zip_code" name="zip_code"
                                       value="<?php echo sanitize_string($property['zip_code'] ?? ''); ?>"
                                       required pattern="\d{5}(-\d{4})?"
                                       placeholder="63101">
                            </div>
                        </div>

                        <div class="form-group">
                            <label>Property Size</label>
                            <div class="radio-group">
                                <label class="radio-label">
                                    <input type="radio" name="property_size" value="small"
                                           <?php echo ($property['property_size'] ?? '') === 'small' ? 'checked' : ''; ?>>
                                    <span>Small (under 5,000 sq ft)</span>
                                </label>
                                <label class="radio-label">
                                    <input type="radio" name="property_size" value="medium"
                                           <?php echo ($property['property_size'] ?? '') === 'medium' ? 'checked' : ''; ?>>
                                    <span>Medium (5,000-10,000 sq ft)</span>
                                </label>
                                <label class="radio-label">
                                    <input type="radio" name="property_size" value="large"
                                           <?php echo ($property['property_size'] ?? '') === 'large' ? 'checked' : ''; ?>>
                                    <span>Large (over 10,000 sq ft)</span>
                                </label>
                            </div>
                        </div>

                        <div class="form-group">
                            <label for="lawn_condition">Lawn Condition</label>
                            <select id="lawn_condition" name="lawn_condition">
                                <option value="">Select condition</option>
                                <option value="excellent"
                                        <?php echo ($property['lawn_condition'] ?? '') === 'excellent' ? 'selected' : ''; ?>>
                                    Excellent
                                </option>
                                <option value="good"
                                        <?php echo ($property['lawn_condition'] ?? '') === 'good' ? 'selected' : ''; ?>>
                                    Good
                                </option>
                                <option value="fair"
                                        <?php echo ($property['lawn_condition'] ?? '') === 'fair' ? 'selected' : ''; ?>>
                                    Fair
                                </option>
                                <option value="poor"
                                        <?php echo ($property['lawn_condition'] ?? '') === 'poor' ? 'selected' : ''; ?>>
                                    Poor
                                </option>
                            </select>
                        </div>

                        <div class="form-group">
                            <label for="special_instructions">Special Instructions</label>
                            <textarea id="special_instructions" name="special_instructions"
                                      rows="4" maxlength="1000"
                                      placeholder="Gate code, pet information, access instructions, etc."><?php echo sanitize_string($property['special_instructions'] ?? ''); ?></textarea>
                            <small>Optional: Any special instructions for accessing or servicing your property</small>
                        </div>
                    </div>

                    <div class="form-actions">
                        <button type="submit" class="btn btn-primary">
                            <?php echo $action === 'add' ? 'Add Property' : 'Update Property'; ?>
                        </button>
                        <a href="<?php echo BASE_URL; ?>/client/properties.php" class="btn btn-outline">Cancel</a>
                    </div>
                </form>

            <?php endif; ?>
        </div>
    </main>

    <!-- Delete Confirmation Modal -->
    <div id="deleteModal" class="modal" style="display: none;">
        <div class="modal-content">
            <div class="modal-header">
                <h3>Confirm Delete</h3>
                <button class="modal-close" onclick="closeDeleteModal()">&times;</button>
            </div>
            <div class="modal-body">
                <p>Are you sure you want to delete this property?</p>
                <p><strong id="deletePropertyAddress"></strong></p>
                <p class="warning">This action cannot be undone.</p>
            </div>
            <div class="modal-footer">
                <form id="deleteForm" method="post" action="<?php echo htmlspecialchars($_SERVER['REQUEST_URI']); ?>">
                    <input type="hidden" name="csrf_token" value="<?php echo get_csrf_token(); ?>">
                    <input type="hidden" name="id" id="deletePropertyId">
                    <button type="submit" class="btn btn-danger">Delete Property</button>
                    <button type="button" class="btn btn-outline" onclick="closeDeleteModal()">Cancel</button>
                </form>
            </div>
        </div>
    </div>

    <?php include __DIR__ . '/../includes/partials/footer.php'; ?>
    <script src="<?php echo BASE_URL; ?>/assets/js/main.js" defer></script>
    <script>
        function confirmDelete(propertyId, propertyAddress) {
            document.getElementById('deletePropertyId').value = propertyId;
            document.getElementById('deletePropertyAddress').textContent = propertyAddress;
            document.getElementById('deleteModal').style.display = 'block';
        }

        function closeDeleteModal() {
            document.getElementById('deleteModal').style.display = 'none';
        }

        // Close modal when clicking outside
        window.onclick = function(event) {
            const modal = document.getElementById('deleteModal');
            if (event.target === modal) {
                closeDeleteModal();
            }
        }
    </script>
</body>
</html>
