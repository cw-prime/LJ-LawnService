<?php
/**
 * Careers Page - Lawrence Jackson Lawn Service
 * Job application form and career information
 */

// Define security constant
define('LJ_LAWN_SERVICE', true);

// Include security headers
require_once __DIR__ . '/../includes/headers.php';

// Include configuration
require_once __DIR__ . '/../includes/config.php';

// Include helpers
require_once __DIR__ . '/../includes/partials/meta-tags.php';
require_once __DIR__ . '/../includes/settings.php';

// Load career positions from settings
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

$career_settings = get_settings(array_keys($defaults), $defaults);

// Build positions array (only include positions with titles)
$positions = [];
for ($i = 1; $i <= 5; $i++) {
    $title = $career_settings["careers_position_{$i}_title"];
    if (!empty($title)) {
        $positions[] = [
            'title' => $title,
            'description' => $career_settings["careers_position_{$i}_description"]
        ];
    }
}

// Set page-specific variables
$page_title = 'Careers - Join Our Team | Lawrence Jackson Lawn Service';
$meta_description = 'Join the LJ Lawn Service team! We\'re hiring lawn care professionals in St. Louis. Great pay, reliable schedules, and supportive team culture. Apply now!';
$og_title = 'Careers at LJ Lawn Service';
$og_description = 'Join our growing team of lawn care professionals. Competitive pay, modern equipment, and great work culture.';
$og_image = BASE_URL . '/assets/images/hero-lawn.jpg';
$canonical_url = BASE_URL . '/careers.php';
if (defined('LJ_REDESIGN')) {
    require_once __DIR__ . '/../includes/auth.php';
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $role = $_POST['role'] ?? '';
        if (!verify_csrf_token($_POST['csrf_token'] ?? '')) {
            $application_error = 'Your form expired. Please try again.';
        } elseif (!in_array($role, array_column($positions, 'title'), true)) {
            $application_error = 'Please choose one of the current openings.';
        } elseif (trim($_POST['full_name'] ?? '') === '' || !validate_email($_POST['email'] ?? '') || !validate_phone($_POST['phone'] ?? '')) {
            $application_error = 'Check your name, email and phone number.';
        } else {
            require __DIR__ . '/apply-career.php';
            return;
        }
    }
    $csrf_token = get_csrf_token();
    require __DIR__ . '/../includes/redesign/page.php';
    return;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <?php render_meta_tags($page_title, $meta_description, $og_title, $og_description, $og_image, $canonical_url); ?>
    <link rel="stylesheet" href="<?php echo get_asset_path('/assets/css/main', 'css'); ?>">
    <link rel="stylesheet" href="<?php echo BASE_URL; ?>/assets/vendor/bootstrap/bootstrap.min.css">
    <style>
        .careers-hero {
            background: linear-gradient(135deg, #2D5016 0%, #4A7C2C 100%);
            color: white;
            padding: 6rem 0 4rem;
            margin-top: 64px;
            text-align: center;
        }

        .careers-hero h1 {
            font-size: 2.5rem;
            font-weight: 700;
            margin-bottom: 1rem;
        }

        .careers-hero p {
            font-size: 1.25rem;
            opacity: 0.95;
            max-width: 700px;
            margin: 0 auto;
        }

        .careers-section {
            padding: 4rem 0;
        }

        .careers-content {
            display: grid;
            grid-template-columns: 1fr;
            gap: 3rem;
            max-width: 1200px;
            margin: 0 auto;
        }

        @media (min-width: 992px) {
            .careers-content {
                grid-template-columns: 1fr 1fr;
            }
        }

        .careers-copy h2 {
            color: #2D5016;
            font-size: 2rem;
            margin-bottom: 1rem;
        }

        .careers-copy p {
            font-size: 1.125rem;
            line-height: 1.7;
            color: #555;
            margin-bottom: 1.5rem;
        }

        .careers-perks {
            list-style: none;
            padding: 0;
            margin: 2rem 0;
        }

        .careers-perks li {
            padding: 0.75rem 0 0.75rem 2rem;
            position: relative;
            font-size: 1.125rem;
            color: #333;
        }

        .careers-perks li:before {
            content: "✓";
            position: absolute;
            left: 0;
            color: #4A7C2C;
            font-weight: bold;
            font-size: 1.5rem;
        }

        .careers-form-card {
            background: #fff;
            border: 1px solid #e5e7eb;
            border-radius: 12px;
            padding: 2rem;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.08);
        }

        .careers-form-card h3 {
            color: #2D5016;
            font-size: 1.5rem;
            margin-bottom: 1.5rem;
        }

        .careers-form .form-group {
            margin-bottom: 1.5rem;
        }

        .careers-form label {
            display: block;
            font-weight: 600;
            margin-bottom: 0.5rem;
            color: #333;
        }

        .careers-form input,
        .careers-form select,
        .careers-form textarea {
            width: 100%;
            padding: 0.75rem;
            border: 1px solid #d1d5db;
            border-radius: 6px;
            font-size: 1rem;
            transition: border-color 0.2s;
        }

        .careers-form input:focus,
        .careers-form select:focus,
        .careers-form textarea:focus {
            outline: none;
            border-color: #4A7C2C;
            box-shadow: 0 0 0 3px rgba(74, 124, 44, 0.1);
        }

        .careers-form button {
            width: 100%;
            padding: 1rem;
            font-size: 1.125rem;
            font-weight: 600;
        }

        .alert {
            padding: 1rem;
            margin-bottom: 1.5rem;
            border-radius: 6px;
        }

        .alert-success {
            background-color: #d1fae5;
            color: #065f46;
            border: 1px solid #6ee7b7;
        }
    </style>
</head>
<body>
    <?php include __DIR__ . '/../includes/partials/header.php'; ?>

    <main id="main-content" role="main">
        <!-- Careers Hero -->
        <section class="careers-hero">
            <div class="container">
                <h1>Join Our Growing Team</h1>
                <p>We're looking for dedicated lawn care professionals to join our crew. Great pay, reliable schedules, and a supportive work environment.</p>
            </div>
        </section>

        <!-- Careers Content -->
        <section class="careers-section">
            <div class="container">
                <div class="careers-content">
                    <div class="careers-copy">
                        <h2>Why Work With Us?</h2>
                        <p>At LJ Lawn Service, we believe in taking care of our team just as well as we take care of our customers' lawns. We're growing and looking for dependable professionals who take pride in their work.</p>

                        <h3 style="color: #2D5016; margin-top: 2rem; margin-bottom: 1rem;">Benefits & Perks</h3>
                        <ul class="careers-perks">
                            <li>Competitive pay + tips</li>
                            <li>Reliable schedules (seasonal + full-time positions)</li>
                            <li>Modern equipment and training</li>
                            <li>Friendly, supportive team culture</li>
                            <li>Room for growth and advancement</li>
                            <li>Consistent routes in St. Louis area</li>
                        </ul>

                        <?php if (!empty($positions)): ?>
                            <h3 style="color: #2D5016; margin-top: 2rem; margin-bottom: 1rem;">Open Positions</h3>
                            <ul class="careers-perks">
                                <?php foreach ($positions as $position): ?>
                                    <li><strong><?php echo htmlspecialchars($position['title']); ?></strong><?php echo !empty($position['description']) ? ' - ' . htmlspecialchars($position['description']) : ''; ?></li>
                                <?php endforeach; ?>
                            </ul>
                        <?php endif; ?>
                    </div>

                    <div class="careers-form-card">
                        <h3>Apply Now</h3>
                        <?php if (!empty($_GET['applied'])): ?>
                            <div class="alert alert-success">Thanks! Your application was received. We'll be in touch soon.</div>
                        <?php endif; ?>
                        <form action="/apply-career.php" method="POST" class="careers-form">
                            <div class="form-group">
                                <label for="full_name">Full Name *</label>
                                <input type="text" id="full_name" name="full_name" required>
                            </div>
                            <div class="form-group">
                                <label for="email">Email *</label>
                                <input type="email" id="email" name="email" required>
                            </div>
                            <div class="form-group">
                                <label for="phone">Phone *</label>
                                <input type="tel" id="phone" name="phone" required placeholder="314-555-0100">
                            </div>
                            <div class="form-group">
                                <label for="role">Position Applying For *</label>
                                <select id="role" name="role" required>
                                    <option value="">Select a position</option>
                                    <option value="Lawn Technician">Lawn Technician</option>
                                    <option value="Crew Lead">Crew Lead</option>
                                    <option value="Seasonal Helper">Seasonal Helper</option>
                                </select>
                            </div>
                            <div class="form-group">
                                <label for="availability">Availability</label>
                                <select id="availability" name="availability">
                                    <option value="">Choose availability</option>
                                    <option value="Weekdays">Weekdays</option>
                                    <option value="Weekends">Weekends</option>
                                    <option value="Weekdays + Weekends">Weekdays + Weekends</option>
                                </select>
                            </div>
                            <div class="form-group">
                                <label for="experience">Experience / Notes</label>
                                <textarea id="experience" name="experience" rows="4" placeholder="Tell us about your lawn care experience and equipment familiarity"></textarea>
                            </div>
                            <button type="submit" class="btn btn-primary">Submit Application</button>
                        </form>
                    </div>
                </div>
            </div>
        </section>
    </main>

    <?php include __DIR__ . '/../includes/partials/footer.php'; ?>

    <script src="<?php echo BASE_URL; ?>/assets/vendor/bootstrap/bootstrap.bundle.min.js"></script>
    <script src="<?php echo get_asset_path('/assets/js/main', 'js'); ?>" defer></script>
</body>
</html>
