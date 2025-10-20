# Client Portal Documentation

## Overview

The Lawrence Jackson Lawn Service client portal provides authenticated clients with a secure area to manage their lawn care services. The portal includes dashboard, profile management, appointment history, property management, and account settings pages.

**Purpose:**
- Authenticated area for clients to manage their lawn care services
- View upcoming appointments and service statistics
- Manage profile and property information
- Book new services (Phase 7)
- Access account settings and preferences

**Pages:**
- Dashboard: Overview with upcoming appointments, stats, quick actions
- Profile: Edit personal information and change password
- Properties: Manage property addresses and details
- Appointments: View appointment history with filtering
- Settings: Account settings hub (basic implementation)

**Features:**
- Data access controls (clients see only their own data)
- CSRF protection on all forms
- Input validation and sanitization
- Session-based authentication
- Mobile-responsive design
- Empty states for new users
- Flash messages for user feedback

**Security:**
- All queries filter by `user_id = get_current_user_id()`
- Ownership verification on edit/delete operations
- CSRF tokens on all forms
- Prepared statements prevent SQL injection
- Output sanitization prevents XSS

**Database Tables:**
- `users`: User profile information
- `properties`: Client property addresses and details
- `appointments`: Appointment history (read-only in Phase 6)

## Authentication and Authorization

### Authentication Flow

All client portal pages require authentication:

```php
// At the top of every client portal page
define('LJ_LAWN_SERVICE', true);
require_once '../includes/headers.php';
require_once '../includes/config.php';
require_once '../includes/session.php';
require_once '../includes/security.php';
require_once '../includes/auth.php';
require_once '../includes/db.php';

// Initialize session and require login
init_session();
require_login(); // Redirects to login if not authenticated
```

### Session Management

- Sessions are initialized with `init_session()`
- Session timeout is 30 minutes of inactivity
- Session validation occurs on every page load via `require_login()`
- Logout destroys the session completely with `logout_user()`

### Data Access Control

**Core Principle:**
Clients can ONLY access their own data. All database queries MUST filter by `user_id = get_current_user_id()`.

```php
// Correct: Always filter by user_id
$appointments = fetch_all(
    "SELECT * FROM appointments WHERE user_id = ? ORDER BY appointment_date DESC",
    [get_current_user_id()]
);

// Wrong: Never trust URL parameters for user identification
$appointment_id = $_GET['id']; // DANGEROUS
$appointment = fetch_one("SELECT * FROM appointments WHERE id = ?", [$appointment_id]);
```

## Data Access Patterns

### Dashboard Queries

**Fetch Upcoming Appointments:**
```sql
SELECT a.*, s.name as service_name, s.base_price, p.address, p.city, p.state
FROM appointments a
JOIN services s ON a.service_id = s.id
JOIN properties p ON a.property_id = p.id
WHERE a.user_id = ? 
  AND a.appointment_date >= CURDATE() 
  AND a.status IN ('pending', 'confirmed')
ORDER BY a.appointment_date ASC, a.appointment_time ASC
LIMIT 5
```

**Fetch Recent Service History:**
```sql
SELECT a.*, s.name as service_name, p.address
FROM appointments a
JOIN services s ON a.service_id = s.id
JOIN properties p ON a.property_id = p.id
WHERE a.user_id = ? AND a.status = 'completed'
ORDER BY a.completed_at DESC
LIMIT 5
```

**Count Total Services:**
```sql
SELECT COUNT(*) as total 
FROM appointments 
WHERE user_id = ? AND status = 'completed'
```

**Fetch Primary Property:**
```sql
SELECT * FROM properties 
WHERE user_id = ? 
ORDER BY created_at ASC 
LIMIT 1
```

### Appointment History Queries

**Fetch All Appointments with Filtering:**
```sql
-- All appointments:
SELECT a.*, s.name as service_name, s.base_price, p.address
FROM appointments a
JOIN services s ON a.service_id = s.id
JOIN properties p ON a.property_id = p.id
WHERE a.user_id = ?
ORDER BY a.appointment_date DESC, a.appointment_time DESC

-- Upcoming only:
WHERE a.user_id = ? 
  AND a.appointment_date >= CURDATE() 
  AND a.status IN ('pending', 'confirmed')

-- Completed only:
WHERE a.user_id = ? AND a.status = 'completed'

-- Cancelled only:
WHERE a.user_id = ? AND a.status = 'cancelled'
```

**Count Appointments by Status:**
```sql
SELECT 
  COUNT(*) as total,
  SUM(CASE WHEN appointment_date >= CURDATE() AND status IN ('pending', 'confirmed') THEN 1 ELSE 0 END) as upcoming,
  SUM(CASE WHEN status = 'completed' THEN 1 ELSE 0 END) as completed,
  SUM(CASE WHEN status = 'cancelled' THEN 1 ELSE 0 END) as cancelled
FROM appointments
WHERE user_id = ?
```

### Property Management Queries

**Fetch All User Properties:**
```sql
SELECT * FROM properties 
WHERE user_id = ? 
ORDER BY created_at ASC
```

**Fetch Single Property (for editing):**
```sql
SELECT * FROM properties 
WHERE id = ? AND user_id = ?
```

**Add New Property:**
```sql
INSERT INTO properties (user_id, address, city, state, zip_code, property_size, lawn_condition, special_instructions)
VALUES (?, ?, ?, ?, ?, ?, ?, ?)
```

**Update Property:**
```sql
UPDATE properties 
SET address = ?, city = ?, state = ?, zip_code = ?, property_size = ?, lawn_condition = ?, special_instructions = ?
WHERE id = ? AND user_id = ?
```

**Delete Property:**
```sql
-- First check for appointments:
SELECT COUNT(*) as count FROM appointments WHERE property_id = ?

-- If count is 0, safe to delete:
DELETE FROM properties WHERE id = ? AND user_id = ?
```

### Profile Management Queries

**Update User Profile:**
```sql
UPDATE users 
SET first_name = ?, last_name = ?, email = ?, phone = ?, updated_at = NOW()
WHERE id = ?
```

**Update Password:**
```sql
UPDATE users 
SET password_hash = ?, updated_at = NOW()
WHERE id = ?
```

**Check Email Uniqueness (excluding current user):**
```sql
SELECT id FROM users 
WHERE email = ? AND id != ?
```

## Security Implementation

### Authentication Security

- **Session Security:** Secure session configuration with HttpOnly, Secure, and SameSite cookies
- **Session Timeout:** 30 minutes of inactivity with automatic logout
- **Session Regeneration:** Session ID regeneration on login for security
- **Session Validation:** Session validation on every page load

### CSRF Protection

All forms include CSRF tokens:

```php
// Generate token
<input type="hidden" name="csrf_token" value="<?php echo get_csrf_token(); ?>">

// Verify token
if (!verify_csrf_token($_POST['csrf_token'])) {
    die('Invalid CSRF token');
}
```

### Input Validation

All user inputs are validated using functions from `includes/security.php`:

```php
// Validation examples
if (!validate_required($_POST['first_name'])) {
    $errors[] = 'First name is required';
}

if (!validate_email($_POST['email'])) {
    $errors[] = 'Invalid email format';
}

if (!validate_phone($_POST['phone'])) {
    $errors[] = 'Invalid phone number';
}

if (!validate_length($_POST['first_name'], 2, 100)) {
    $errors[] = 'First name must be between 2 and 100 characters';
}
```

### Input Sanitization

All outputs are sanitized before display:

```php
// Sanitize before display
echo sanitize_string($user['first_name']);
echo sanitize_email($user['email']);
echo sanitize_phone($user['phone']);
```

### SQL Injection Prevention

All queries use prepared statements:

```php
// Never concatenate SQL
// WRONG: "SELECT * FROM users WHERE id = $user_id"

// Always use prepared statements
// CORRECT: fetch_one("SELECT * FROM users WHERE id = ?", [$user_id])
```

### Data Isolation

Critical security rule: All queries filter by `user_id` from session:

```php
// Correct: Always include user_id in WHERE clause
$appointments = fetch_all(
    "SELECT * FROM appointments WHERE user_id = ?",
    [get_current_user_id()]
);

// Correct: Include user_id in updates for additional security
execute_update(
    "UPDATE properties SET address = ? WHERE id = ? AND user_id = ?",
    [$address, $property_id, get_current_user_id()]
);
```

## Frontend Implementation

### CSS Architecture

- `assets/css/client-portal.css`: Client portal-specific styles
- Reuses components from `components.css`: buttons, forms, cards, badges
- Follows design system from `design/DESIGN_SYSTEM.md`
- Mobile-first responsive design

### Key CSS Classes

- `.client-dashboard`: Main dashboard container
- `.stats-grid`: Quick stats grid layout
- `.stat-card`: Individual stat card
- `.appointment-card`: Appointment display card
- `.appointment-card.featured`: Highlighted next appointment
- `.quick-actions`, `.actions-grid`, `.action-card`: Quick action buttons
- `.service-history`, `.history-table`, `.history-row`: Service history table
- `.property-card`: Property information display
- `.filter-tabs`, `.filter-tab`: Appointment filtering tabs
- `.empty-state`: Empty state messaging

### JavaScript Enhancements

- User menu dropdown functionality in `main.js`
- Form validation in `form-validation.js`
- Password strength indicator in `password-strength.js`
- Mobile menu functionality in `mobile-menu.js`

### Shared Partials

- `includes/partials/header.php`: Main site navigation with user menu
- `includes/partials/client-nav.php`: Client portal secondary navigation
- `includes/partials/footer.php`: Site footer
- `includes/partials/flash-messages.php`: Success/error messages
- `includes/partials/meta-tags.php`: SEO meta tags

## User Experience Flow

### First-Time User

1. Register account (auth/register.php)
2. Login redirects to client dashboard
3. Dashboard shows empty states (no appointments, no properties)
4. User prompted to add property information
5. User can then book first appointment (Phase 7)

### Returning User

1. Login redirects to client dashboard
2. Dashboard shows upcoming appointments and stats
3. User can view history, edit profile, manage properties
4. User can book new services or manage existing appointments

### Navigation Patterns

- Main header: Site-wide navigation with user menu
- Client nav: Portal-specific navigation (dashboard, appointments, profile, properties)
- Breadcrumbs: Optional for deep pages
- Back buttons: Return to previous page or dashboard

## Mobile-First Design

### Mobile Layout (320px-767px)

- Single column layout
- Stats grid: 2 columns
- Appointment cards: full width, stacked
- Quick actions: 2x2 grid
- Service history: card layout (not table)
- Navigation: horizontal scroll tabs
- Forms: full width inputs, stacked fields

### Tablet Layout (768px-1023px)

- Stats grid: 4 columns
- Appointment cards: 2 columns
- Quick actions: 2x2 or 1x4
- Service history: table with horizontal scroll if needed
- Forms: 2-column layout for related fields

### Desktop Layout (1024px+)

- Stats grid: 4 columns
- Appointment cards: 2-3 columns or list view
- Quick actions: 1x4 row
- Service history: full table
- Forms: 2-column layout
- Optional sidebar navigation

### Touch Targets

- All buttons minimum 44px height
- Action buttons well-spaced (8px minimum gap)
- Filter tabs easy to tap
- Appointment cards fully tappable

## Testing Checklist

### Dashboard Testing

- [ ] Displays correct user name from session
- [ ] Shows upcoming appointments filtered by user_id
- [ ] Shows service history filtered by user_id
- [ ] Stats calculated correctly (total services, account since)
- [ ] Empty states display when no data
- [ ] Quick action buttons link correctly
- [ ] Property information displays correctly
- [ ] Cannot access other users' data via URL manipulation

### Profile Testing

- [ ] Form populates with current user data
- [ ] Validation works for all fields
- [ ] Email uniqueness checked (excluding current user)
- [ ] Password change requires current password
- [ ] Password change updates hash in database
- [ ] Profile update refreshes session data
- [ ] CSRF token validated
- [ ] Success message displays after update
- [ ] Cannot update other users' profiles

### Appointments Testing

- [ ] Shows only current user's appointments
- [ ] Filter tabs work correctly (all, upcoming, completed, cancelled)
- [ ] Appointment counts accurate
- [ ] Status badges display correctly
- [ ] Empty states show when no appointments
- [ ] Cannot view other users' appointments
- [ ] Mobile responsive (cards stack properly)

### Properties Testing

- [ ] Shows only current user's properties
- [ ] Add property form validates correctly
- [ ] Edit property populates form with existing data
- [ ] Cannot edit other users' properties
- [ ] Delete requires confirmation
- [ ] Cannot delete property with appointments
- [ ] CSRF token validated on all forms

### Security Testing

- [ ] All pages require login
- [ ] Session timeout redirects to login
- [ ] All queries filter by user_id from session
- [ ] CSRF tokens prevent form replay
- [ ] Input validation prevents invalid data
- [ ] SQL injection attempts fail (prepared statements)
- [ ] XSS attempts escaped (sanitize_string)
- [ ] Cannot access other users' data

### Mobile Testing

- [ ] All pages responsive on mobile (320px-767px)
- [ ] Touch targets minimum 44px
- [ ] Forms usable on mobile
- [ ] Navigation works on mobile
- [ ] Tables stack or scroll on mobile

## File Structure

```
client/
├── dashboard.php           # Client dashboard with stats and upcoming appointments
├── profile.php             # Edit personal information and change password
├── properties.php          # Manage property addresses and details
├── appointments.php        # View appointment history with filtering
└── settings.php            # Account settings and preferences

assets/
└── css/
    └── client-portal.css   # Client portal-specific styles

includes/
└── partials/
    └── client-nav.php       # Client portal navigation

docs/
└── CLIENT_PORTAL.md        # This documentation file
```

## Future Enhancements

### Phase 7 Integration

- Book appointment functionality (book-appointment.php)
- Reschedule appointment
- Cancel appointment
- Appointment details and management

### Phase 9 Integration

- Email notifications for appointments
- SMS reminders
- Notification preferences in settings

### Future Features

- Payment method management
- Invoice viewing and payment
- Loyalty points and rewards
- Referral program
- Service packages and subscriptions
- Property photos upload
- Service notes and feedback
- Appointment rating and reviews

## Dependencies

### Required Files

- `includes/auth.php`: Authentication and authorization functions
- `includes/security.php`: CSRF protection, input validation, sanitization
- `includes/db.php`: Database connection and query functions
- `includes/session.php`: Session management
- `includes/partials/header.php`: Main site navigation
- `includes/partials/client-nav.php`: Client portal navigation
- `includes/partials/footer.php`: Site footer
- `includes/partials/flash-messages.php`: Success/error messages
- `includes/partials/meta-tags.php`: SEO meta tags
- `assets/css/client-portal.css`: Portal-specific styles
- `assets/css/main.css`: Main stylesheet (imports client-portal.css)
- `assets/js/main.js`: JavaScript functionality

### Database Tables

- `users`: User accounts and profile information
- `properties`: Client property addresses and details
- `appointments`: Appointment history and status
- `services`: Available lawn care services (read-only for clients)
- `audit_log`: Security and action audit trail

## References

- `docs/SECURITY.md`: Security guidelines and best practices
- `docs/DATABASE.md`: Database schema and query patterns
- `design/DESIGN_SYSTEM.md`: Design specifications and guidelines
- `design/code-exports/05-client-dashboard/`: Dashboard design exports