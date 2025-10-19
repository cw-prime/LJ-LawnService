# Client Portal

This directory contains all authenticated client pages where customers can manage their accounts and appointments.

## Pages

- `dashboard.php` - Client dashboard with upcoming appointments and quick actions
- `profile.php` - Edit personal information (name, email, phone, password)
- `properties.php` - Manage property addresses and details
- `book-appointment.php` - Book new lawn care appointments
- `appointments.php` - View appointment history and manage bookings
- `settings.php` - Account settings and preferences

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

## Implementation Phases

- **Phase 6: Client Portal - Dashboard & Profile Management** - Dashboard, profile, properties
- **Phase 7: Appointment Scheduling System** - Booking and appointment management
