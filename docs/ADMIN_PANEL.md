# Admin Panel Documentation

## Overview

The Lawrence Jackson Lawn Service admin panel provides comprehensive business management capabilities for Lawrence Jackson. This secure, role-based interface allows administrators to manage all aspects of the business, including appointments, clients, services, reports, and settings.

**Key Features:**
- Dashboard with today's schedule, statistics, and pending actions
- Full appointment management with calendar and list views
- Client management with search, filtering, and detailed profiles
- Service CRUD operations with reordering capabilities
- Business analytics and revenue reports
- Admin user management and business settings
- Role-based access control with enhanced security
- Mobile-responsive design for on-the-go management

## Architecture

### Authentication and Security

The admin panel implements comprehensive security measures:

**Role-Based Access Control:**
- All admin pages require `require_admin()` function from `includes/auth.php`
- Admin role verification prevents access by non-admin users
- Access denied events logged to audit_log table
- 15-minute session timeout (shorter than client's 30 minutes)

**Security Infrastructure:**
- CSRF protection on all forms using `get_csrf_token()` and `verify_csrf_token()`
- Input validation with functions from `includes/security.php`
- Prepared statements for all database queries
- SQL injection prevention through parameterized queries
- XSS prevention via output escaping
- Session security with secure cookies and SameSite=Strict

**Audit Logging:**
All admin actions are logged to the `audit_log` table:
```php
log_auth_event('appointment_status_updated', [
    'appointment_id' => $appointment_id,
    'old_status' => $old_status,
    'new_status' => $new_status,
    'admin_id' => get_current_user_id()
]);
```

### Data Access Patterns

**Key Difference from Client Portal:**
Admin queries access ALL data without user_id filtering. Admins can view and manage all appointments, clients, and properties.

**Admin Query Examples:**
```sql
-- Fetch ALL appointments (no user_id filter)
SELECT a.*, u.first_name, u.last_name, s.name as service_name
FROM appointments a
JOIN users u ON a.user_id = u.id
JOIN services s ON a.service_id = s.id
ORDER BY a.appointment_date DESC;

-- Fetch ALL clients with statistics
SELECT u.*, COUNT(a.id) as total_appointments, SUM(a.actual_cost) as total_spent
FROM users u
LEFT JOIN appointments a ON u.id = a.user_id
WHERE u.role = 'client'
GROUP BY u.id;
```

## Pages and Features

### 1. Dashboard (`admin/index.php`)

**Purpose:** Main admin dashboard displaying today's schedule, statistics, and pending actions.

**Key Features:**
- Today's appointments with timeline view
- Quick statistics: appointments, pending requests, clients, revenue
- Recent activity feed from audit_log
- Pending actions requiring attention
- Quick action buttons for common tasks

**Statistics Queries:**
```php
// Today's appointments
$today_stats = fetch_one(
    "SELECT COUNT(*) as total, 
            SUM(CASE WHEN status = 'completed' THEN 1 ELSE 0 END) as completed,
            SUM(CASE WHEN status IN ('pending', 'confirmed') THEN 1 ELSE 0 END) as upcoming
     FROM appointments WHERE appointment_date = CURDATE()",
    []
);

// Monthly revenue
$monthly_revenue = fetch_one(
    "SELECT SUM(actual_cost) as revenue
     FROM appointments
     WHERE status = 'completed'
     AND MONTH(completed_at) = MONTH(CURDATE())
     AND YEAR(completed_at) = YEAR(CURDATE())",
    []
);
```

### 2. Appointments Management (`admin/appointments.php`)

**Purpose:** Comprehensive appointment management with calendar, list, and map views.

**Key Features:**
- Calendar view: Month grid with color-coded appointments
- List view: Sortable table with filtering and search
- Map view: Geographic visualization (placeholder for Phase 8)
- Status updates: Change appointment status with validation
- Bulk operations: Mark complete, send reminders, cancel
- Appointment details modal with complete information

**Status Update Process:**
1. CSRF token validation
2. Input validation (appointment_id, new_status)
3. Fetch current appointment status
4. Validate status transition (prevents invalid changes)
5. Update appointment in database
6. Log admin action to audit_log
7. Set success message and redirect

**Valid Status Transitions:**
- pending → confirmed, cancelled
- confirmed → in_progress, cancelled
- in_progress → completed, cancelled
- completed → (no changes allowed)
- cancelled → (no changes allowed)

### 3. Client Management (`admin/clients.php`)

**Purpose:** Client list with search, filtering, and access to individual client profiles.

**Key Features:**
- Client list with statistics (appointments, spending, last service)
- Search by name, email, or phone
- Filter by status (active, inactive, suspended)
- Sort by name, date added, total spent, last service
- Quick actions: Call, Email, Book Appointment
- Mobile-responsive card layout

**Client Statistics Query:**
```php
$clients = fetch_all(
    "SELECT u.*, 
            COUNT(DISTINCT a.id) as total_appointments,
            SUM(CASE WHEN a.status = 'completed' THEN a.actual_cost ELSE 0 END) as total_spent,
            MAX(a.appointment_date) as last_service_date
     FROM users u
     LEFT JOIN appointments a ON u.id = a.user_id
     WHERE u.role = 'client'
     GROUP BY u.id
     ORDER BY u.created_at DESC",
    []
);
```

### 4. Client Detail (`admin/client-detail.php`)

**Purpose:** Individual client profile with complete information, appointment history, and management options.

**Key Features:**
- Complete client information and contact details
- Service summary with statistics
- Full appointment history with status and cost
- Property list with addresses and special instructions
- Edit client information with validation
- Internal notes (placeholder for Phase 8)
- Tabbed interface for organized information

**Client Data Fetching:**
```php
// Client details
$client = fetch_one(
    "SELECT * FROM users WHERE id = ? AND role = 'client'",
    [$client_id]
);

// Client appointments
$appointments = fetch_all(
    "SELECT a.*, s.name as service_name, p.address
     FROM appointments a
     JOIN services s ON a.service_id = s.id
     JOIN properties p ON a.property_id = p.id
     WHERE a.user_id = ?
     ORDER BY a.appointment_date DESC",
    [$client_id]
);
```

### 5. Services Management (`admin/services.php`)

**Purpose:** Service CRUD operations with reordering and validation.

**Key Features:**
- Create, read, update, delete services
- Drag-and-drop reordering for display order
- Validation: Cannot delete services with appointments
- Cannot deactivate services with pending/confirmed appointments
- Active/inactive toggle for service availability
- All operations logged to audit_log

**Service Reordering:**
1. Drag and drop interface using HTML5 drag API
2. Visual feedback during drag
3. AJAX submission of new order
4. Update display_order for all affected services
5. Log reordering action to audit_log

**Service Deletion Validation:**
```php
// Check for appointments before deletion
$appointment_count = fetch_one(
    "SELECT COUNT(*) as count FROM appointments WHERE service_id = ?",
    [$service_id]
)['count'] ?? 0;

if ($appointment_count > 0) {
    set_flash_message('Cannot delete service with existing appointments. Deactivate instead.', 'error');
} else {
    // Safe to delete
    execute_update("DELETE FROM services WHERE id = ?", [$service_id]);
}
```

### 6. Reports & Analytics (`admin/reports.php`)

**Purpose:** Business analytics and reporting with revenue, appointment statistics, and client metrics.

**Key Features:**
- Date range selector (today, 7 days, 30 days, month, year, custom)
- Revenue overview with total, average, and appointment count
- Revenue trend chart (simple HTML/CSS implementation)
- Revenue by service type
- Appointment status distribution
- Client metrics: new clients, returning clients, top clients
- Export functionality (placeholder for Phase 8)

**Revenue Queries:**
```php
// Total revenue for date range
$total_revenue = fetch_one(
    "SELECT SUM(actual_cost) as revenue, COUNT(*) as appointment_count
     FROM appointments
     WHERE status = 'completed' AND completed_at BETWEEN ? AND ?",
    [$start_date . ' 00:00:00', $end_date . ' 23:59:59']
);

// Revenue by service
$revenue_by_service = fetch_all(
    "SELECT s.name, SUM(a.actual_cost) as revenue, COUNT(a.id) as count
     FROM appointments a
     JOIN services s ON a.service_id = s.id
     WHERE a.status = 'completed' AND a.completed_at BETWEEN ? AND ?
     GROUP BY s.id
     ORDER BY revenue DESC",
    [$start_date . ' 00:00:00', $end_date . ' 23:59:59']
);
```

### 7. Settings (`admin/settings.php`)

**Purpose:** Business settings and admin user management.

**Key Features:**
- Business information display (read-only from config.php)
- Service area configuration (placeholder for Phase 8)
- Availability settings (read-only for Phase 8)
- Notification preferences (placeholder for Phase 9)
- Admin user management with add/edit/deactivate functionality
- Tabbed interface for organized settings

**Admin User Management:**
- Create new admin users with validation
- Edit admin user status (active/inactive)
- Prevent deactivation of last active admin
- Password strength requirements (minimum 8 characters)
- Email uniqueness validation
- All actions logged to audit_log

**Admin User Creation:**
```php
// Create admin user
$password_hash = password_hash($password, PASSWORD_DEFAULT);
$new_admin_id = execute_insert(
    "INSERT INTO users (email, password_hash, first_name, last_name, phone, role, status, email_verified)
     VALUES (?, ?, ?, ?, ?, 'admin', 'active', TRUE)",
    [$email, $password_hash, $first_name, $last_name, $phone]
);

// Log action
log_auth_event('admin_user_created', [
    'new_admin_id' => $new_admin_id,
    'created_by' => get_current_user_id()
]);
```

## Shared Components

### Admin Sidebar (`includes/partials/admin-sidebar.php`)

Reusable sidebar navigation with:
- Logo and business name
- Current admin user info with avatar
- Navigation menu with active page highlighting
- Logout button
- Mobile-responsive behavior

### Admin Header (`includes/partials/admin-header.php`)

Admin layout wrapper with:
- Sidebar inclusion
- Mobile hamburger menu
- Top bar with quick actions and user menu
- Main content wrapper
- Mobile overlay for sidebar

### Admin Panel CSS (`assets/css/admin-panel.css`)

Comprehensive styles for:
- Sidebar layout with mobile responsiveness
- Dashboard components (stats cards, timeline, activity feed)
- Data tables with mobile card layout
- Modals and forms
- Status badges and indicators
- Calendar and appointment views
- Mobile-first responsive design

### Admin JavaScript (`assets/js/admin.js`)

JavaScript functionality for:
- Sidebar toggle (mobile)
- Modal management
- Tab navigation
- Service reordering (drag and drop)
- Form validation
- AJAX status updates
- Flash message display
- User menu dropdown

## API Endpoints

### Update Appointment Status (`admin/api/update-appointment-status.php`)

AJAX endpoint for updating appointment status without page reload.

**Request Method:** POST

**Parameters:**
- `appointment_id`: ID of appointment to update
- `new_status`: New status value
- `actual_cost`: Actual cost (for completed appointments)
- `admin_notes`: Internal notes
- `csrf_token`: CSRF protection token

**Response:**
```json
{
    "success": true,
    "message": "Status updated successfully",
    "new_status": "completed",
    "old_status": "confirmed"
}
```

**Security:**
- Requires admin role
- CSRF token validation
- Input validation and sanitization
- Status transition validation
- Audit logging

## Security Implementation

### Role-Based Access Control

Every admin page calls `require_admin()` at the top:
```php
// At top of every admin page
require_admin();
```

This function verifies:
1. User is logged in
2. User has role = 'admin'
3. Session is valid (not timed out)

If verification fails:
- Non-logged-in users redirected to login
- Non-admin users redirected with 403 Forbidden
- Access denied events logged to audit_log

### CSRF Protection

All forms include CSRF tokens:
```php
<input type="hidden" name="csrf_token" value="<?php echo get_csrf_token(); ?>">
```

All form submissions verify tokens:
```php
verify_csrf_token($_POST['csrf_token']);
```

### Input Validation

All inputs are validated using functions from `includes/security.php`:
```php
$name = validate_required($_POST['name'], 'Name is required');
$email = validate_email($_POST['email']);
$phone = validate_phone($_POST['phone']);
$price = sanitize_float($_POST['price']);
$status = validate_enum($_POST['status'], ['pending', 'confirmed', 'completed']);
```

### SQL Injection Prevention

All database queries use prepared statements:
```php
$appointments = fetch_all(
    "SELECT * FROM appointments WHERE user_id = ?",
    [$user_id]
);
```

Never concatenate user input into SQL queries.

### Audit Logging

All admin actions are logged for accountability:
```php
log_auth_event('action_name', [
    'entity_id' => $id,
    'old_values' => $old_data,
    'new_values' => $new_data,
    'admin_id' => get_current_user_id()
]);
```

## Mobile Responsiveness

The admin panel is fully mobile-responsive with:

### Sidebar Behavior
- Desktop: Fixed sidebar with 250px width
- Mobile: Off-screen sidebar that slides in when active
- Hamburger menu button to toggle sidebar
- Overlay to close sidebar when tapped outside

### Layout Adaptations
- Stats grid: 2x2 on mobile, 1x4 on desktop
- Tables: Switch to card layout on mobile
- Forms: Stack vertically with full-width inputs
- Modals: Full-screen on mobile
- Tabs: Switch to dropdown on mobile

### Touch Targets
- All interactive elements have minimum 44px touch targets
- Adequate spacing between touch targets
- Large tap areas for mobile usability

## Testing Checklist

### Dashboard Testing
- [ ] Displays correct statistics (today's appointments, pending requests, total clients, revenue)
- [ ] Today's schedule shows all appointments for current date
- [ ] Recent activity feed displays latest events
- [ ] Pending actions show correct counts
- [ ] Quick action buttons link correctly
- [ ] Only accessible by admin users

### Appointments Testing
- [ ] Calendar view displays all appointments
- [ ] List view shows all appointments with filtering
- [ ] Status filter works correctly
- [ ] Service filter works correctly
- [ ] Search finds appointments by client name or address
- [ ] Status update validates transitions
- [ ] Status update logs to audit_log
- [ ] CSRF token validated on updates
- [ ] Cannot update to invalid status
- [ ] Completed appointments set completed_at timestamp

### Clients Testing
- [ ] Shows all clients with statistics
- [ ] Search finds clients by name, email, or phone
- [ ] Status filter works (active, inactive, suspended)
- [ ] Client detail page shows complete information
- [ ] Can edit any client's information
- [ ] Verify all clients visible (not just own data)

### Services Testing
- [ ] Shows all services (active and inactive)
- [ ] Add service form validates correctly
- [ ] Edit service updates database
- [ ] Try to delete service with appointments (should fail)
- [ ] Cannot deactivate service with pending appointments
- [ ] Reorder updates display_order
- [ ] Verify all operations logged

### Reports Testing
- [ ] Date range selector works correctly
- [ ] Revenue calculations are accurate
- [ ] Charts display data correctly
- [ ] Client metrics show correct information
- [ ] Export buttons show placeholder messages

### Settings Testing
- [ ] Business information displays correctly
- [ ] Can add new admin user
- [ ] Can edit admin user status
- [ ] Cannot delete last admin user
- [ ] Password validation works correctly
- [ ] Email uniqueness validation works

### Security Testing
- [ ] All pages require admin role
- [ ] Client users cannot access admin panel
- [ ] All forms use CSRF tokens
- [ ] All queries use prepared statements
- [ ] Input validation prevents invalid data
- [ ] SQL injection attempts fail
- [ ] XSS attempts escaped
- [ ] All admin actions logged
- [ ] Session timeout after 15 minutes

### Mobile Testing
- [ ] Sidebar collapses on mobile
- [ ] Hamburger menu toggles sidebar
- [ ] Tables switch to card layout
- [ ] Touch targets minimum 44px
- [ ] Forms usable on mobile
- [ ] Modals full-screen on mobile

## Future Enhancements

### Phase 9: Communication Features
- Email notifications for appointments
- SMS reminders for clients
- Internal messaging system
- Automated follow-up emails

### Phase 10: Advanced Features
- Interactive map with route optimization
- Advanced reporting with PDF export
- Client portal integration
- Inventory management

### Phase 11: Performance & Scalability
- Caching for frequently accessed data
- Database query optimization
- Performance monitoring
- Load balancing considerations

## Troubleshooting

### Common Issues

**Admin Panel Not Loading:**
- Check if `LJ_LAWN_SERVICE` constant is defined
- Verify all required files are included
- Check for PHP errors in error logs
- Ensure database connection is working

**Sidebar Not Working on Mobile:**
- Verify admin.js is loaded
- Check for JavaScript errors in console
- Ensure admin-panel.css is loaded
- Test on different mobile browsers

**Status Updates Not Working:**
- Check CSRF token is present in form
- Verify AJAX endpoint is accessible
- Check browser console for JavaScript errors
- Verify admin role is maintained in session

**Charts Not Displaying:**
- Check if data is being fetched correctly
- Verify CSS is loaded for chart styling
- Check for JavaScript errors
- Test with different date ranges

### Debug Mode

For development, enable debug mode in `includes/config.php`:
```php
define('ENVIRONMENT', 'development');
```

This will:
- Display PHP errors
- Enable detailed error logging
- Show debug information

## Conclusion

The admin panel provides comprehensive business management capabilities for Lawrence Jackson Lawn Service. With role-based access control, comprehensive security measures, and mobile-responsive design, it enables efficient management of all aspects of the business.

The implementation follows established patterns from the client portal while providing admin-level access to all data. All admin actions are logged for accountability, and the interface is designed for both desktop and mobile use.

For questions or issues, refer to the security documentation in `docs/SECURITY.md` and the database schema in `sql/schema.sql`.