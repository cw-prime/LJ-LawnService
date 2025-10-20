# Client Portal

This directory contains all authenticated client pages where customers can manage their accounts and appointments.

## Pages

- `dashboard.php` - Client dashboard with upcoming appointments and quick actions
- `profile.php` - Edit personal information (name, email, phone, password)
- `properties.php` - Manage property addresses and details
- `book-appointment.php` - Book new lawn care appointments (multi-step wizard)
- `appointments.php` - View appointment history and manage bookings
- `appointment-details.php` - View detailed appointment information
- `reschedule-appointment.php` - Change appointment date and time
- `cancel-appointment.php` - Cancel appointments with confirmation
- `settings.php` - Account settings and preferences
- `api/check-availability.php` - AJAX endpoint for availability checking

## Authentication

All pages in this directory require:
- User must be logged in (session check)
- User must have 'client' or 'admin' role
- Redirect to login page if not authenticated

## Data Access Control

- Clients can only view and modify their own data
- All database queries must filter by `user_id = $_SESSION['user_id']`
- Admins can view all client data (for support purposes)
- Never expose other clients' data through URL manipulation or API calls

## Security

- All forms must include CSRF tokens
- All database queries must use prepared statements
- Input validation and sanitization required
- Session timeout: 30 minutes of inactivity

## Design Reference

See `design/mockups/05-client-dashboard/` for UI mockups and design specifications.

## Implementation Status

✅ **Phase 7 Complete: Appointment Scheduling System**

**Implemented Pages:**
- `book-appointment.php`: Multi-step booking wizard with service selection, property details, scheduling, and confirmation
- `appointment-details.php`: View detailed appointment information with management options
- `reschedule-appointment.php`: Change appointment date and time with availability checking
- `cancel-appointment.php`: Cancel appointments with confirmation dialog and reason collection
- `api/check-availability.php`: AJAX endpoint for real-time availability checking

**Booking Wizard Features:**
- Step 1: Service selection with pricing information
- Step 2: Property selection or new property creation
- Step 3: Date and time selection with availability checking
- Step 4: Confirmation with summary and terms acceptance
- Real-time availability checking to prevent double-booking
- Responsive design for mobile devices
- Accessibility features (keyboard navigation, screen reader support)

**Shared Components:**
- `assets/css/booking-form.css`: Booking wizard and appointment management styles
- `assets/js/booking-wizard.js`: Multi-step form functionality and validation
- Integration with main JavaScript initialization

✅ **Phase 6 Complete: Client Portal - Dashboard & Profile Management**

**Implemented Pages:**
- `dashboard.php`: Client dashboard with upcoming appointments, quick stats, recent history, property info, and quick actions
- `profile.php`: Edit personal information (name, email, phone) and change password with CSRF protection
- `properties.php`: Add, edit, and delete property information with validation
- `appointments.php`: View appointment history with status filtering (all, upcoming, completed, cancelled)
- `settings.php`: Account settings hub (basic implementation, links to other pages)

**Shared Components:**
- `includes/partials/client-nav.php`: Client portal navigation
- `assets/css/client-portal.css`: Portal-specific styles
- User menu dropdown in header for authenticated users

## Testing the Client Portal

**Prerequisites:**
1. Database schema imported (sql/schema.sql)
2. Seed data imported (sql/seed-data.sql) for test accounts
3. Test client account: john.doe@example.com / Client123!

**Test Flow:**
1. Login with test account
2. Verify redirect to client dashboard
3. Check dashboard displays user name and stats
4. Navigate to profile, update information
5. Navigate to properties, add a property
6. Navigate to appointments, view history
7. Test all forms with invalid data (validation)
8. Test CSRF protection (remove token, submit form)
9. Logout and verify cannot access dashboard

**Security Testing:**
- Try accessing another user's data via URL manipulation
- Try submitting forms without CSRF token
- Try SQL injection in form fields
- Try XSS in text inputs
- Verify session timeout after 30 minutes

**Mobile Testing:**
- Test on mobile devices (iPhone, Android)
- Verify responsive layouts
- Test touch targets (44px minimum)
- Test mobile navigation

## Known Limitations (Phase 7)

- Payment method management placeholder (future)
- Loyalty points placeholder (future)
- Notification preferences placeholder (Phase 9)
- No file upload for property photos (future)
- No invoice viewing (future)
- No recurring appointments (future enhancement)
- No calendar integration (future enhancement)

These features will be implemented in subsequent phases.

## Implementation Phases

- ✅ **Phase 6: Client Portal - Dashboard & Profile Management** - Dashboard, profile, properties, appointments, settings
- ✅ **Phase 7: Appointment Scheduling System** - Booking, rescheduling, cancellation, and availability checking
