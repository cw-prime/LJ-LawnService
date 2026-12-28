<?php
/**
 * Client Calendar Page
 *
 * Purpose: Calendar view displaying the current user's appointments in a monthly calendar format
 * Dependencies: Requires includes/auth.php, includes/security.php, includes/db.php, includes/partials/
 * Security: All queries filtered by user_id for data isolation
 *
 * @author Lawrence Jackson Lawn Service - Phase 7: Appointment Booking System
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

// Handle query parameters for month/year navigation
$month = isset($_GET['month']) ? (int)$_GET['month'] : (int)date('m');
$year = isset($_GET['year']) ? (int)$_GET['year'] : (int)date('Y');

// Validate month/year
if ($month < 1 || $month > 12) {
    $month = (int)date('m');
}
if ($year < 2020 || $year > 2030) {
    $year = (int)date('Y');
}

// Calculate navigation dates
$prev_month = $month - 1;
$prev_year = $year;
if ($prev_month < 1) {
    $prev_month = 12;
    $prev_year--;
}

$next_month = $month + 1;
$next_year = $year;
if ($next_month > 12) {
    $next_month = 1;
    $next_year++;
}

// Get first day of month and number of days
$first_day = mktime(0, 0, 0, $month, 1, $year);
$days_in_month = date('t', $first_day);
$first_day_weekday = date('w', $first_day); // 0 = Sunday, 6 = Saturday

// Calculate month start and end dates for database query
$month_start = date('Y-m-01', $first_day);
$month_end = date('Y-m-t', $first_day);

// Fetch appointments for the current month
$appointments = fetch_all(
    "SELECT a.*, s.name as service_name, p.address, p.city, p.state
     FROM appointments a
     JOIN services s ON a.service_id = s.id
     JOIN properties p ON a.property_id = p.id
     WHERE a.user_id = ? AND a.appointment_date BETWEEN ? AND ?
     ORDER BY a.appointment_date, a.appointment_time",
    [$user_id, $month_start, $month_end]
);

// Organize appointments by date for easy display
$appointments_by_date = [];
foreach ($appointments as $appointment) {
    $date = $appointment['appointment_date'];
    if (!isset($appointments_by_date[$date])) {
        $appointments_by_date[$date] = [];
    }
    $appointments_by_date[$date][] = $appointment;
}

// Get current date for highlighting
$today = date('Y-m-d');
$current_month_year = date('F Y', $first_day);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <?php include __DIR__ . '/../includes/partials/meta-tags.php'; ?>
    <?php render_meta_tags('Appointment Calendar', 'View your appointments in calendar format'); ?>
    <link rel="stylesheet" href="<?php echo BASE_URL; ?>/assets/css/main.css">
    <link rel="stylesheet" href="<?php echo BASE_URL; ?>/assets/css/client-portal.css">
    <style>
        .calendar-container {
            max-width: 1200px;
            margin: 0 auto;
            padding: var(--space-lg);
        }
        
        .calendar-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: var(--space-xl);
        }
        
        .calendar-nav {
            display: flex;
            gap: var(--space-md);
        }
        
        .calendar-nav a {
            padding: var(--space-sm) var(--space-md);
            background: var(--color-primary-green);
            color: white;
            text-decoration: none;
            border-radius: var(--border-radius-sm);
            transition: background 0.3s ease;
        }
        
        .calendar-nav a:hover {
            background: var(--color-dark-green);
        }
        
        .calendar-title {
            font-size: var(--text-h2-mobile);
            color: var(--color-dark-gray);
            text-align: center;
        }
        
        .calendar-grid {
            background: white;
            border-radius: var(--border-radius-lg);
            box-shadow: var(--shadow-medium);
            overflow: hidden;
        }
        
        .calendar-weekdays {
            display: grid;
            grid-template-columns: repeat(7, 1fr);
            background: var(--color-primary-green);
            color: white;
        }
        
        .calendar-weekday {
            padding: var(--space-md);
            text-align: center;
            font-weight: var(--font-semibold);
        }
        
        .calendar-days {
            display: grid;
            grid-template-columns: repeat(7, 1fr);
        }
        
        .calendar-day {
            min-height: 100px;
            border: 1px solid var(--color-light-gray);
            padding: var(--space-sm);
            position: relative;
            background: white;
        }
        
        .calendar-day.other-month {
            background: var(--color-light-gray);
            color: var(--color-medium-gray);
        }
        
        .calendar-day.today {
            background: rgba(46, 125, 50, 0.1);
            border-color: var(--color-primary-green);
        }
        
        .calendar-day-number {
            font-weight: var(--font-semibold);
            margin-bottom: var(--space-xs);
        }
        
        .calendar-appointments {
            font-size: var(--text-xs);
        }
        
        .calendar-appointment {
            background: var(--color-primary-green);
            color: white;
            padding: 2px 4px;
            border-radius: 2px;
            margin-bottom: 2px;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
            cursor: pointer;
            transition: background 0.3s ease;
        }
        
        .calendar-appointment:hover {
            background: var(--color-dark-green);
        }
        
        .calendar-appointment.pending {
            background: var(--color-warning);
        }
        
        .calendar-appointment.confirmed {
            background: var(--color-primary-green);
        }
        
        .calendar-appointment.completed {
            background: var(--color-success);
        }
        
        .calendar-appointment.cancelled {
            background: var(--color-error);
        }
        
        .calendar-legend {
            display: flex;
            gap: var(--space-lg);
            justify-content: center;
            margin-top: var(--space-lg);
            flex-wrap: wrap;
        }
        
        .legend-item {
            display: flex;
            align-items: center;
            gap: var(--space-xs);
            font-size: var(--text-small);
        }
        
        .legend-color {
            width: 12px;
            height: 12px;
            border-radius: 2px;
        }
        
        .no-appointments {
            text-align: center;
            padding: var(--space-xl);
            color: var(--color-medium-gray);
        }
        
        .view-toggle {
            display: flex;
            gap: var(--space-sm);
        }
        
        .view-toggle a {
            padding: var(--space-sm) var(--space-md);
            background: var(--color-light-gray);
            color: var(--color-dark-gray);
            text-decoration: none;
            border-radius: var(--border-radius-sm);
            transition: background 0.3s ease;
        }
        
        .view-toggle a.active {
            background: var(--color-primary-green);
            color: white;
        }
        
        .view-toggle a:hover:not(.active) {
            background: var(--color-medium-gray);
            color: white;
        }
        
        @media (max-width: 768px) {
            .calendar-container {
                padding: var(--space-md);
            }
            
            .calendar-header {
                flex-direction: column;
                gap: var(--space-md);
            }
            
            .calendar-day {
                min-height: 80px;
                font-size: var(--text-xs);
            }
            
            .calendar-appointment {
                font-size: 10px;
            }
        }
    </style>
    <link rel="stylesheet" href="<?php echo BASE_URL; ?>/redesign/portal.css?v=arch">
</head>
<body>
    <?php include __DIR__ . '/../includes/partials/header.php'; ?>
    <?php include __DIR__ . '/../includes/partials/flash-messages.php'; ?>

    <main class="calendar-container">
        <div class="calendar-header">
            <div class="calendar-nav">
                <a href="?month=<?php echo $prev_month; ?>&year=<?php echo $prev_year; ?>">← Previous</a>
                <a href="?month=<?php echo date('m'); ?>&year=<?php echo date('Y'); ?>">Today</a>
                <a href="?month=<?php echo $next_month; ?>&year=<?php echo $next_year; ?>">Next →</a>
            </div>
            
            <h1 class="calendar-title"><?php echo $current_month_year; ?></h1>
            
            <div class="view-toggle">
                <a href="appointments.php" class="view-list">List View</a>
                <a href="calendar.php" class="view-calendar active">Calendar View</a>
            </div>
        </div>

        <div class="calendar-grid">
            <!-- Weekday headers -->
            <div class="calendar-weekdays">
                <div class="calendar-weekday">Sun</div>
                <div class="calendar-weekday">Mon</div>
                <div class="calendar-weekday">Tue</div>
                <div class="calendar-weekday">Wed</div>
                <div class="calendar-weekday">Thu</div>
                <div class="calendar-weekday">Fri</div>
                <div class="calendar-weekday">Sat</div>
            </div>
            
            <!-- Calendar days -->
            <div class="calendar-days">
                <?php
                // Add empty cells for days before month starts
                for ($i = 0; $i < $first_day_weekday; $i++) {
                    $prev_month_day = date('t', mktime(0, 0, 0, $prev_month, 1, $prev_year)) - ($first_day_weekday - $i - 1);
                    echo '<div class="calendar-day other-month">';
                    echo '<div class="calendar-day-number">' . $prev_month_day . '</div>';
                    echo '</div>';
                }
                
                // Add days of the current month
                for ($day = 1; $day <= $days_in_month; $day++) {
                    $current_date = sprintf('%04d-%02d-%02d', $year, $month, $day);
                    $is_today = ($current_date === $today);
                    
                    echo '<div class="calendar-day' . ($is_today ? ' today' : '') . '">';
                    echo '<div class="calendar-day-number">' . $day . '</div>';
                    
                    // Display appointments for this day
                    if (isset($appointments_by_date[$current_date])) {
                        echo '<div class="calendar-appointments">';
                        foreach ($appointments_by_date[$current_date] as $appointment) {
                            $time = date('g:i A', strtotime($appointment['appointment_time']));
                            $service_name = htmlspecialchars($appointment['service_name']);
                            echo '<div class="calendar-appointment ' . $appointment['status'] . '" 
                                     title="' . $service_name . ' - ' . $time . ' - ' . htmlspecialchars($appointment['address']) . '"
                                     onclick="window.location.href=\'appointment-details.php?id=' . $appointment['id'] . '\'">';
                            echo $time . ' ' . $service_name;
                            echo '</div>';
                        }
                        echo '</div>';
                    }
                    
                    echo '</div>';
                }
                
                // Add empty cells for days after month ends
                $total_cells = $first_day_weekday + $days_in_month;
                $remaining_cells = ($total_cells % 7 === 0) ? 0 : (7 - ($total_cells % 7));
                for ($i = 1; $i <= $remaining_cells; $i++) {
                    echo '<div class="calendar-day other-month">';
                    echo '<div class="calendar-day-number">' . $i . '</div>';
                    echo '</div>';
                }
                ?>
            </div>
        </div>
        
        <!-- Calendar legend -->
        <div class="calendar-legend">
            <div class="legend-item">
                <div class="legend-color" style="background: var(--color-warning);"></div>
                <span>Pending</span>
            </div>
            <div class="legend-item">
                <div class="legend-color" style="background: var(--color-primary-green);"></div>
                <span>Confirmed</span>
            </div>
            <div class="legend-item">
                <div class="legend-color" style="background: var(--color-success);"></div>
                <span>Completed</span>
            </div>
            <div class="legend-item">
                <div class="legend-color" style="background: var(--color-error);"></div>
                <span>Cancelled</span>
            </div>
        </div>
        
        <?php if (empty($appointments)): ?>
            <div class="no-appointments">
                <h3>No appointments this month</h3>
                <p>Schedule your next lawn care service to keep your lawn looking great.</p>
                <a href="<?php echo BASE_URL; ?>/client/book-appointment.php" class="btn btn-primary">Book New Service</a>
            </div>
        <?php endif; ?>
    </main>

    <?php include __DIR__ . '/../includes/partials/footer.php'; ?>
    <script src="<?php echo BASE_URL; ?>/assets/js/main.js" defer></script>
</body>
</html>
