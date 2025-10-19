# Admin Panel

This directory contains all administrative interface pages for Lawrence Jackson to manage his lawn service business.

## Pages

- `index.php` - Admin dashboard with today's schedule, pending requests, and quick stats
- `appointments.php` - Full appointment management (calendar view, list view, status updates)
- `clients.php` - Client list with search and filtering
- `client-detail.php` - Individual client profile with appointment history
- `services.php` - Service management (add, edit, delete, reorder services)
- `reports.php` - Business analytics and revenue reports
- `settings.php` - Business settings and configuration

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

## Implementation Phase

These pages will be implemented in **Phase 8: Admin Panel - Business Management Dashboard**.
