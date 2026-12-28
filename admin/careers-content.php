<?php
/**
 * Admin - Careers Content Manager
 *
 * Allows admins to manage open positions and careers page content
 */

define('LJ_LAWN_SERVICE', true);

require_once __DIR__ . '/../includes/headers.php';
require_once __DIR__ . '/../includes/config.php';
require_once __DIR__ . '/../includes/session.php';
require_once __DIR__ . '/../includes/security.php';
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/db.php';
require_once __DIR__ . '/../includes/settings.php';

init_session();
require_admin();

$message = '';
$error = '';

// Default values
$defaults = [
    'careers_position_1_title' => 'Lawn Technician',
    'careers_position_1_description' => 'Full-time and seasonal',
    'careers_position_2_title' => 'Crew Lead',
    'careers_position_2_description' => 'Leadership experience preferred',
    'careers_position_3_title' => 'Seasonal Helper',
    'careers_position_3_description' => 'Spring through fall',
    'careers_position_4_title' => '',
    'careers_position_4_description' => '',
    'careers_position_5_title' => '',
    'careers_position_5_description' => '',
];

$settings = get_settings(array_keys($defaults), $defaults);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!verify_csrf_token($_POST['csrf_token'] ?? '')) {
        $error = 'Invalid CSRF token. Please refresh and try again.';
    } else {
        $settings_to_save = [];

        // Save all position settings
        for ($i = 1; $i <= 5; $i++) {
            $title_key = "careers_position_{$i}_title";
            $desc_key = "careers_position_{$i}_description";

            $title = sanitize_string($_POST[$title_key] ?? '');
            $description = sanitize_string($_POST[$desc_key] ?? '');

            $settings_to_save[$title_key] = $title;
            $settings_to_save[$desc_key] = $description;
        }

        if (save_settings($settings_to_save)) {
            $message = 'Careers content updated successfully!';
            $settings = get_settings(array_keys($defaults), $defaults);
        } else {
            $error = 'Failed to update careers content. Please try again.';
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Careers Content - Admin | <?php echo SITE_NAME; ?></title>
    <link rel="stylesheet" href="<?php echo BASE_URL; ?>/assets/vendor/bootstrap/bootstrap.min.css">
    <link rel="stylesheet" href="<?php echo BASE_URL; ?>/assets/css/main.css">
    <link rel="stylesheet" href="<?php echo BASE_URL; ?>/assets/css/admin-panel.css">
    <style>
        .position-card {
            position: relative;
            margin-bottom: 1.5rem;
        }
        .remove-position-btn {
            position: absolute;
            top: 1rem;
            right: 1rem;
            background: #dc3545;
            color: white;
            border: none;
            border-radius: 50%;
            width: 32px;
            height: 32px;
            display: flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            transition: background 0.2s;
            font-size: 20px;
            line-height: 1;
            padding: 0;
        }
        .remove-position-btn:hover {
            background: #c82333;
        }
        .add-position-btn {
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
            margin-top: 1rem;
            padding: 0.75rem 1.5rem;
            background: #4A7C2C;
            color: white;
            border: none;
            border-radius: 6px;
            cursor: pointer;
            font-weight: 600;
            transition: background 0.2s;
        }
        .add-position-btn:hover {
            background: #3d6623;
        }
        .add-position-btn svg {
            width: 20px;
            height: 20px;
        }
        .position-number {
            display: inline-block;
            background: #4A7C2C;
            color: white;
            padding: 0.25rem 0.75rem;
            border-radius: 4px;
            font-size: 0.875rem;
            font-weight: 600;
        }
    </style>
    <link rel="stylesheet" href="<?php echo BASE_URL; ?>/redesign/portal.css?v=arch">
</head>
<body>
<?php include __DIR__ . '/../includes/partials/admin-header.php'; ?>

<div class="admin-page">
    <div class="page-header">
        <h1>Careers Content</h1>
        <p class="page-subtitle">Manage open positions displayed on the careers page</p>
    </div>

    <?php if ($message): ?>
        <div class="alert alert-success" role="alert">
            <?php echo htmlspecialchars($message); ?>
        </div>
    <?php endif; ?>

    <?php if ($error): ?>
        <div class="alert alert-danger" role="alert">
            <?php echo htmlspecialchars($error); ?>
        </div>
    <?php endif; ?>

    <form method="POST" class="admin-form">
        <input type="hidden" name="csrf_token" value="<?php echo generate_csrf_token(); ?>">

        <section class="admin-section">
            <div class="section-header">
                <div>
                    <h2>Open Positions</h2>
                    <p class="section-subtitle">Add up to 5 open positions. Click the + button to add more positions.</p>
                </div>
            </div>

            <div id="positions-container">
                <?php for ($i = 1; $i <= 5; $i++): ?>
                    <?php
                    $title = $settings["careers_position_{$i}_title"] ?? '';
                    $description = $settings["careers_position_{$i}_description"] ?? '';
                    $isEmpty = empty($title);
                    ?>
                    <div class="admin-card position-card" data-position="<?php echo $i; ?>" style="<?php echo $isEmpty ? 'display: none;' : ''; ?>">
                        <button type="button" class="remove-position-btn" onclick="removePosition(<?php echo $i; ?>)" aria-label="Remove position">×</button>
                        <h3><span class="position-number">Position <?php echo $i; ?></span></h3>
                        <div class="form-grid">
                            <div class="form-group">
                                <label for="careers_position_<?php echo $i; ?>_title">Position Title</label>
                                <input type="text"
                                       class="form-control"
                                       name="careers_position_<?php echo $i; ?>_title"
                                       id="careers_position_<?php echo $i; ?>_title"
                                       value="<?php echo htmlspecialchars($title); ?>"
                                       placeholder="e.g., Lawn Technician">
                            </div>

                            <div class="form-group">
                                <label for="careers_position_<?php echo $i; ?>_description">Description</label>
                                <input type="text"
                                       class="form-control"
                                       name="careers_position_<?php echo $i; ?>_description"
                                       id="careers_position_<?php echo $i; ?>_description"
                                       value="<?php echo htmlspecialchars($description); ?>"
                                       placeholder="e.g., Full-time and seasonal">
                            </div>
                        </div>
                    </div>
                <?php endfor; ?>
            </div>

            <button type="button" class="add-position-btn" onclick="addPosition()" id="add-position-btn">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <line x1="12" y1="5" x2="12" y2="19"></line>
                    <line x1="5" y1="12" x2="19" y2="12"></line>
                </svg>
                Add Position
            </button>
        </section>

        <div class="admin-actions">
            <button type="submit" class="btn btn-primary">Save Changes</button>
            <a href="/careers.php" class="btn btn-secondary" target="_blank">Preview Careers Page</a>
        </div>
    </form>
</div>

<script src="<?php echo BASE_URL; ?>/assets/vendor/bootstrap/bootstrap.bundle.min.js"></script>
<script src="<?php echo BASE_URL; ?>/assets/js/admin.js"></script>
<script>
function addPosition() {
    const container = document.getElementById('positions-container');
    const cards = container.querySelectorAll('.position-card');
    const addBtn = document.getElementById('add-position-btn');

    // Find first hidden card
    for (let i = 0; i < cards.length; i++) {
        const card = cards[i];
        if (card.style.display === 'none') {
            card.style.display = 'block';

            // Focus on the title input
            const titleInput = card.querySelector('input[type="text"]');
            if (titleInput) {
                titleInput.focus();
            }

            // Hide add button if all 5 positions are visible
            const visibleCount = Array.from(cards).filter(c => c.style.display !== 'none').length;
            if (visibleCount >= 5) {
                addBtn.style.display = 'none';
            }

            return;
        }
    }
}

function removePosition(positionNumber) {
    const card = document.querySelector(`.position-card[data-position="${positionNumber}"]`);
    const addBtn = document.getElementById('add-position-btn');

    if (card) {
        // Clear the inputs
        const titleInput = card.querySelector(`#careers_position_${positionNumber}_title`);
        const descInput = card.querySelector(`#careers_position_${positionNumber}_description`);

        if (titleInput) titleInput.value = '';
        if (descInput) descInput.value = '';

        // Hide the card
        card.style.display = 'none';

        // Show add button since we now have a free slot
        addBtn.style.display = 'inline-flex';
    }
}

// On page load, check if we should hide the add button
document.addEventListener('DOMContentLoaded', function() {
    const container = document.getElementById('positions-container');
    const cards = container.querySelectorAll('.position-card');
    const addBtn = document.getElementById('add-position-btn');

    const visibleCount = Array.from(cards).filter(c => c.style.display !== 'none').length;
    if (visibleCount >= 5) {
        addBtn.style.display = 'none';
    }
});
</script>
</body>
</html>
