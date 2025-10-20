# Admin Panel

This directory contains all administrative interface pages for Lawrence Jackson to manage his lawn service business.

## Pages

- `index.php` - Admin dashboard with today's schedule, pending requests, quick stats, and recent activity
- `appointments.php` - Full appointment management (calendar view, list view, status updates)
- `clients.php` - Client list with search, filtering, and statistics
- `client-detail.php` - Individual client profile with complete appointment history and properties
- `services.php` - Service CRUD operations with reordering and validation
- `reports.php` - Business analytics with revenue reports and client metrics
- `settings.php` - Business settings and admin user management
- `api/update-appointment-status.php` - AJAX endpoint for status updates

## Authentication

All pages in this directory require:
- User must be logged in (session check)
- User must have 'admin' role (authorization check)
- Redirect to login page if not authenticated
- Show 403 Forbidden if authenticated but not admin

## Security

- All forms must include CSRF tokens
- All database queries must use prepared statements
- All actions must be logged to `audit_log` table
- Input validation and sanitization required for all user input

## Design Reference

See `design/mockups/07-admin-panel/` for UI mockups and design specifications.

## Shared Components

- `includes/partials/admin-sidebar.php` - Reusable sidebar navigation
- `includes/partials/admin-header.php` - Admin layout wrapper with sidebar
- `assets/css/admin-panel.css` - Admin-specific styles
- `assets/js/admin.js` - Admin panel JavaScript functionality

## Implementation Status

✅ **Completed:**
- `index.php` - Admin dashboard with stats and today's schedule
- `appointments.php` - Full appointment management with calendar, list, and map views
- `clients.php` - Client list with search and filtering
- `client-detail.php` - Individual client profile with history
- `services.php` - Service CRUD operations and reordering
- `reports.php` - Business analytics and revenue reports
- `settings.php` - Business settings and admin user management
- `api/update-appointment-status.php` - AJAX endpoint for status updates

## Testing

To test the admin panel:

1. **Login as Admin:**
   - Use admin account from seed data: lawrence@example.com / Admin123!
   - Verify redirect to admin dashboard
   - Check sidebar navigation works

2. **Dashboard:**
   - Verify statistics display correctly
   - Check today's schedule shows appointments
   - Test quick action buttons

3. **Appointments:**
   - Test calendar, list, and map views
   - Test status filters and search
   - Update appointment status
   - Verify CSRF protection
   - Check audit logging

4. **Clients:**
   - Search for clients
   - View client details
   - Edit client information
   - Verify all clients visible (not just own data)

5. **Services:**
   - Add new service
   - Edit existing service
   - Try to delete service with appointments (should fail)
   - Reorder services
   - Verify all operations logged

6. **Security:**
   - Try accessing admin panel with client account (should redirect with 403)
   - Try accessing without login (should redirect to login)
   - Verify session timeout after 15 minutes
   - Check all forms have CSRF tokens

7. **Mobile:**
   - Test sidebar toggle on mobile
   - Verify responsive layout
   - Check touch targets are adequate

⏳ **Phase 9 Next: Communication Features - Live Chat & Email Notifications**
