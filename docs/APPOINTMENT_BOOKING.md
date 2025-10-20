# Appointment Booking System Documentation

## Overview

The appointment booking system allows authenticated clients to book lawn care appointments through a multi-step wizard. It includes real-time availability checking, property management, and appointment management features.

### Purpose

- Allow clients to book lawn care appointments online
- Check availability to prevent double-booking
- Collect service, property, and scheduling information
- Create appointments with 'pending' status for admin confirmation
- Provide appointment management (view, reschedule, cancel)

### Pages

- `client/book-appointment.php`: Multi-step booking wizard (4 steps)
- `client/appointment-details.php`: View individual appointment details
- `client/reschedule-appointment.php`: Change appointment date/time
- `client/cancel-appointment.php`: Cancel appointments with confirmation
- `client/api/check-availability.php`: AJAX endpoint for availability checking

### Authentication

All pages require login with `require_login()`. Only authenticated clients can book appointments. Guest booking is not supported in Phase 7.

## Booking Flow

### Step 1: Service Selection

**Data Source:**
- Query `services` table for active services
- Display service name, description, base_price
- Order by display_order for consistent presentation

**User Action:**
- Click service card to select
- Single selection (radio button behavior)
- "Continue" button enabled when service selected

**Validation:**
- Ensure service_id is provided
- Verify service exists and is active in database
- Sanitize service_id with `sanitize_int()`

### Step 2: Property Details

**Data Source:**
- Query `properties` table for user's existing properties
- Display as selectable cards or dropdown

**User Action:**
- Select existing property OR
- Choose "Add new property" and fill out property form

**New Property Fields:**
- Address, city, state, ZIP code (required)
- Property size: Small/Medium/Large (optional)
- Lawn condition: Excellent/Good/Fair/Poor (optional)
- Special instructions: textarea (optional)
- Photo upload: up to 3 images (optional)

**Validation:**
- If existing property: Verify property_id belongs to user
- If new property: Validate all required fields (address, city, state, ZIP)
- ZIP code regex: `/^\d{5}(-\d{4})?$/`
- Property size enum: ['small', 'medium', 'large']
- Lawn condition enum: ['excellent', 'good', 'fair', 'poor']

**Property Creation:**
- If new property, insert into `properties` table
- Use `execute_insert()` to get new property_id
- Associate with current user_id
- Use this property_id for appointment creation

### Step 3: Schedule

**Date Selection:**
- Date input with min="tomorrow" (cannot book same day)
- Or calendar widget showing available dates
- Validate date is in future
- Format: Y-m-d for database storage

**Time Selection:**
- Three time slots: Morning (8am-12pm), Afternoon (12pm-4pm), Evening (4pm-7pm)
- Display as selectable cards
- Show availability indicator (optional AJAX check)
- Store specific time (e.g., 10:00:00) or time range

**Frequency (Future Feature):**
- One-time, Weekly, Bi-weekly, Monthly
- For Phase 7, default to "One-time"
- Recurring appointments can be implemented later

**Validation:**
- Validate date format with `validate_date($date, 'Y-m-d')`
- Validate date is not in past: `strtotime($date) >= strtotime('today')`
- Validate time format with `validate_time($time, 'H:i:s')`
- Validate frequency enum if implementing recurring

**Availability Checking:**
- Query: `SELECT COUNT(*) as conflict_count FROM appointments WHERE appointment_date = ? AND appointment_time = ? AND status IN ('pending', 'confirmed', 'in_progress')`
- Parameters: `[$appointment_date, $appointment_time]`
- If conflict_count > 0, slot is unavailable
- Display error: "This time slot is fully booked. Please select another time."
- Prevents double-booking at database level

### Step 4: Confirmation

**Display Summary:**
- Service: Name and estimated cost
- Property: Full address
- Date & Time: Formatted for readability
- Contact: User's name, phone, email (from session)
- Estimated cost: Calculated based on service and property size

**Cost Calculation:**
- Base price from services table
- Multiplier based on property size:
  - Small: × 1.0
  - Medium: × 1.2
  - Large: × 1.5
- Display as range: "$35-$45" or exact amount
- Disclaimer: "Final price confirmed after property assessment"

**Terms Acceptance:**
- Checkbox: "I agree to terms and conditions" (required)
- Link to terms page
- Cancellation policy reminder

**Validation:**
- Ensure terms checkbox checked
- Re-validate all previous steps server-side
- Final availability check before insertion

**Appointment Creation:**
- Insert into `appointments` table:
- Columns: user_id, property_id, service_id, appointment_date, appointment_time, status, estimated_cost, notes
- Values: `[get_current_user_id(), $property_id, $service_id, $appointment_date, $appointment_time, 'pending', $estimated_cost, $notes]`
- Status: 'pending' (requires admin confirmation)
- Use `execute_insert()` to get appointment_id

**Success Response:**
- Set flash message: "Appointment request submitted! We'll confirm within 24 hours."
- Redirect to dashboard or show success modal
- Display confirmation number: "LJ-2025-" + str_pad($appointment_id, 5, '0', STR_PAD_LEFT)
- Show next steps from content guide

## Availability Checking

### Server-Side Availability Check

**Query Pattern:**
```sql
SELECT COUNT(*) as conflict_count 
FROM appointments 
WHERE appointment_date = ? 
  AND appointment_time = ? 
  AND status IN ('pending', 'confirmed', 'in_progress')
  AND id != ?; -- Exclude current appointment for reschedule
```

**Parameters:**
- `[$appointment_date, $appointment_time]` for new bookings
- `[$appointment_date, $appointment_time, $appointment_id]` for rescheduling

**Logic:**
- If conflict_count = 0: Slot is available
- If conflict_count > 0: Slot is unavailable (already booked)
- Only checks non-cancelled appointments
- Excludes current appointment when rescheduling

**Security:**
- Uses prepared statements to prevent SQL injection
- No user input concatenated into query
- Date and time validated before querying

### AJAX Availability Check (Optional)

**Endpoint:**
- `/client/api/check-availability.php`
- Accepts GET parameters: date, time
- Returns JSON: `{"success": true, "available": true/false, "message": "..."}`

**Client-Side Integration:**
- Call endpoint when user selects date/time
- Display availability status in real-time
- Update time slot cards with availability indicators
- Prevent form submission if slot unavailable

**Benefits:**
- Immediate feedback to user
- Prevents wasted form submissions
- Better user experience

**Implementation:**
- Create `assets/js/availability-checker.js`
- Attach to date/time change events
- Debounce requests (500ms delay)
- Show loading indicator during check
- Update UI based on response

## Appointment State Management

### Appointment Statuses

**Status Flow:**
1. **pending**: Initial status when client books (awaiting admin confirmation)
2. **confirmed**: Admin has confirmed appointment (ready for service)
3. **in_progress**: Service is currently being performed (optional status)
4. **completed**: Service finished successfully
5. **cancelled**: Appointment cancelled by client or admin

**Valid Transitions:**
- pending → confirmed (admin confirms)
- pending → cancelled (client or admin cancels)
- confirmed → in_progress (admin marks as started)
- confirmed → completed (admin marks as done)
- confirmed → cancelled (client or admin cancels)
- in_progress → completed (admin marks as done)
- in_progress → cancelled (rare, emergency cancellation)

**Invalid Transitions:**
- completed → any other status (cannot undo completion)
- cancelled → any other status (cannot un-cancel, must create new booking)

**Status Validation:**
- Check current status before allowing state change
- Prevent invalid transitions
- Log all status changes to audit_log

### Client Actions by Status

**pending:**
- Can reschedule
- Can cancel
- Cannot mark complete (admin only)

**confirmed:**
- Can reschedule (with notice)
- Can cancel (with notice)
- Cannot mark complete (admin only)

**in_progress:**
- Cannot reschedule (service in progress)
- Can cancel (emergency only)
- Cannot mark complete (admin only)

**completed:**
- Cannot reschedule or cancel
- Can view details and invoice
- Can book again (new appointment)
- Can leave review (future feature)

**cancelled:**
- Cannot reschedule or cancel again
- Can book again (new appointment)
- Can view cancellation reason

## Database Queries

### Booking Queries

**Fetch Active Services:**
```sql
SELECT id, name, description, base_price, duration_minutes
FROM services 
WHERE active = TRUE 
ORDER BY display_order ASC;
```

**Fetch User Properties:**
```sql
SELECT id, address, city, state, zip_code, property_size
FROM properties 
WHERE user_id = ? 
ORDER BY created_at ASC;
```

**Check Availability:**
```sql
SELECT COUNT(*) as conflict_count 
FROM appointments 
WHERE appointment_date = ? 
  AND appointment_time = ? 
  AND status IN ('pending', 'confirmed', 'in_progress');
```

**Create Appointment:**
```sql
INSERT INTO appointments 
(user_id, property_id, service_id, appointment_date, appointment_time, status, estimated_cost, notes)
VALUES (?, ?, ?, ?, ?, 'pending', ?, ?);
```

**Update Appointment (Reschedule):**
```sql
UPDATE appointments 
SET appointment_date = ?, appointment_time = ?, updated_at = NOW()
WHERE id = ? AND user_id = ?;
```

**Cancel Appointment:**
```sql
UPDATE appointments 
SET status = 'cancelled', admin_notes = CONCAT(COALESCE(admin_notes, ''), '\nCancelled by client: ', ?), updated_at = NOW()
WHERE id = ? AND user_id = ?;
```

### Data Access Control

**Critical Security Rule:**
All appointment queries MUST include `user_id = get_current_user_id()` in WHERE clause to ensure clients can only access their own appointments.

**Examples:**
- Fetch appointment: `WHERE id = ? AND user_id = ?`
- Update appointment: `WHERE id = ? AND user_id = ?`
- Cancel appointment: `WHERE id = ? AND user_id = ?`

This prevents URL manipulation attacks where users try to access/modify other users' appointments.

## Security Implementation

### CSRF Protection
- All forms include CSRF token with `get_csrf_token()`
- All form submissions verify token with `verify_csrf_token()`
- Booking form, cancel form, reschedule form all protected

### Input Validation
- Service ID: `validate_required()`, `sanitize_int()`, verify exists in database
- Property ID: `sanitize_int()`, verify ownership
- Date: `validate_required()`, `validate_date()`, validate is future date
- Time: `validate_required()`, `validate_time()`, validate format
- Address: `validate_required()`, `validate_length()`
- ZIP code: regex pattern validation
- Enums: `validate_enum()` for property_size, lawn_condition, status

### SQL Injection Prevention
- All queries use prepared statements via `fetch_one()`, `fetch_all()`, `execute_insert()`, `execute_update()`
- Never concatenate user input into SQL
- Availability checking uses parameterized queries
- Property creation uses prepared statements

### Authorization
- Only logged-in users can book (enforced by `require_login()`)
- Property ownership verified before using in appointment
- Appointment ownership verified before reschedule/cancel
- Cannot modify other users' appointments

### Data Validation
- Service must exist and be active
- Property must belong to user
- Date must be in future
- Time slot must be available (no conflicts)
- All inputs sanitized before storage

## Testing Checklist

### Booking Form Testing
- [ ] Step navigation works (next, back buttons)
- [ ] Service selection updates summary
- [ ] Property selection works (existing and new)
- [ ] New property creation validates correctly
- [ ] Date picker enforces future dates only
- [ ] Time slot selection works
- [ ] Availability checking prevents double-booking
- [ ] Summary displays correct information
- [ ] Terms checkbox required for submission
- [ ] CSRF token validated
- [ ] Appointment created with 'pending' status
- [ ] Success message displays
- [ ] Redirect to dashboard works

### Availability Testing
- [ ] Availability check query works correctly
- [ ] Prevents booking same date/time as existing appointment
- [ ] Allows booking if no conflicts
- [ ] Excludes cancelled appointments from conflict check
- [ ] Reschedule excludes current appointment from conflict check
- [ ] AJAX availability check works (if implemented)

### Reschedule Testing
- [ ] Can only reschedule pending/confirmed appointments
- [ ] Cannot reschedule completed/cancelled appointments
- [ ] Ownership verified before allowing reschedule
- [ ] New date/time validated
- [ ] Availability checked for new slot
- [ ] Appointment updated successfully
- [ ] Logged to audit_log

### Cancel Testing
- [ ] Can only cancel pending/confirmed appointments
- [ ] Cannot cancel completed/cancelled appointments
- [ ] Ownership verified before allowing cancellation
- [ ] Confirmation required (checkbox)
- [ ] Cancellation reason stored in admin_notes
- [ ] Status updated to 'cancelled'
- [ ] Logged to audit_log

### Security Testing
- [ ] All forms use CSRF tokens
- [ ] All queries use prepared statements
- [ ] Ownership verified on all operations
- [ ] Cannot book for other users
- [ ] Cannot reschedule other users' appointments
- [ ] Cannot cancel other users' appointments
- [ ] Input validation prevents invalid data
- [ ] SQL injection attempts fail

### Mobile Testing
- [ ] Multi-step form works on mobile
- [ ] Service cards selectable on touch devices
- [ ] Date picker works on mobile browsers
- [ ] Time slots easy to tap (44px minimum)
- [ ] Summary visible on all steps
- [ ] Form submits successfully on mobile

## Future Enhancements

### Recurring Appointments
- Weekly, bi-weekly, monthly scheduling
- Create multiple appointment records
- Manage recurring series (edit all, edit one)
- Skip dates (holidays, vacations)

### Advanced Availability
- Multiple technicians with separate schedules
- Service duration blocking (2-hour service blocks 2 time slots)
- Business hours validation (7am-7pm only)
- Holiday/blackout date management
- Buffer time between appointments

### Calendar Integration
- Generate .ics files for calendar apps
- Google Calendar integration
- Outlook calendar integration
- Automatic reminders via calendar

### Payment Integration
- Collect payment at booking (future phase)
- Store payment method for recurring
- Deposit or full payment options
- Refund handling for cancellations

### Notifications
- Email confirmation on booking (Phase 9)
- SMS reminder before appointment (Phase 9)
- Email on reschedule/cancellation (Phase 9)
- Push notifications (future)

## File Structure

```
client/
├── book-appointment.php          # Multi-step booking wizard
├── appointment-details.php       # View appointment details
├── reschedule-appointment.php    # Reschedule appointment
├── cancel-appointment.php        # Cancel appointment
└── api/
    └── check-availability.php    # AJAX availability endpoint

assets/
├── css/
│   └── booking-form.css          # Booking form styles
└── js/
    └── booking-wizard.js         # Booking wizard functionality

docs/
└── APPOINTMENT_BOOKING.md       # This documentation
```

## Implementation Notes

### Progress Enhancement
The booking wizard uses a progress indicator to show users which step they're on and how many steps remain. This improves user experience by setting clear expectations.

### Real-time Validation
The form includes client-side validation with immediate feedback, but all validation is repeated server-side for security.

### Error Handling
All error states are handled gracefully with clear error messages. The form preserves user input when validation errors occur.

### Accessibility
The booking form follows accessibility best practices:
- Semantic HTML with proper heading hierarchy
- Form labels associated with inputs
- Required fields marked with asterisk and aria-required
- Keyboard navigation between steps (tab, enter, arrow keys)
- Screen reader announcements for step changes
- Focus management (focus first field when step changes)

### Mobile Responsiveness
The booking form is fully responsive with a mobile-first approach:
- Single column layouts on mobile
- Touch-friendly interface elements (44px minimum)
- Stacked buttons on mobile
- Optimized form fields for mobile input
