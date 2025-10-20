# API Documentation

## Overview

- **Purpose**: Document internal AJAX endpoints for frontend JavaScript
- **Architecture**: RESTful-style endpoints (not a full REST API)
- **Authentication**: Session-based (user must be logged in for protected endpoints)
- **Response Format**: JSON
- **Error Handling**: Consistent error response structure

## General Patterns

### Request Format
- **Method**: POST for state-changing operations, GET for read-only
- **Content-Type**: `application/x-www-form-urlencoded` or `application/json`
- **CSRF Token**: Required for all POST requests
- **Authentication**: Session cookie (automatically sent by browser)

### Response Format
All responses return JSON with consistent structure:

**Success Response:**
```json
{
  "success": true,
  "data": { /* response data */ },
  "message": "Operation completed successfully"
}
```

**Error Response:**
```json
{
  "success": false,
  "error": "Error message",
  "code": "ERROR_CODE"
}
```

### HTTP Status Codes
- 200: Success
- 400: Bad request (validation error)
- 401: Unauthorized (not logged in)
- 403: Forbidden (insufficient permissions)
- 404: Not found
- 429: Too many requests (rate limit)
- 500: Server error

## Endpoints

### Authentication Endpoints

**POST /auth/login-ajax.php**
- **Purpose**: Authenticate user via AJAX
- **Authentication**: None (public endpoint)
- **Request**:
  ```json
  {
    "email": "user@example.com",
    "password": "password123",
    "csrf_token": "token_value"
  }
  ```
- **Response (success)**:
  ```json
  {
    "success": true,
    "data": {
      "user_id": 123,
      "first_name": "John",
      "role": "client",
      "redirect": "/client/dashboard.php"
    }
  }
  ```
- **Rate limit**: 5 attempts per IP per 15 minutes

**POST /auth/check-session.php**
- **Purpose**: Check if user session is valid and retrieve session status
- **Authentication**: Required (any authenticated user)
- **Request**:
  ```json
  {
    "csrf_token": "token_value"
  }
  ```
- **Response (success)**:
  ```json
  {
    "success": true,
    "data": {
      "logged_in": true,
      "user_id": 123,
      "role": "client",
      "time_remaining": 3480,
      "session_expires_at": "2025-11-15T15:30:00Z"
    }
  }
  ```
- **Response (not logged in)**:
  ```json
  {
    "success": false,
    "error": "Not authenticated",
    "code": "UNAUTHORIZED",
    "data": {
      "logged_in": false
    }
  }
  ```
- **Status codes**: 200 (session valid), 401 (not authenticated)
- **Notes**:
  - Returns time remaining in seconds before session expires
  - Session cookies use `SameSite=Strict` and `Secure` flags
  - Sessions timeout after 1 hour of inactivity
  - Can be polled periodically to implement session timeout warnings on frontend

### Appointment Endpoints

**POST /client/api/book-appointment.php**
- **Purpose**: Create new appointment booking
- **Authentication**: Required (client or admin)
- **Request**:
  ```json
  {
    "service_id": 1,
    "property_id": 5,
    "appointment_date": "2025-11-15",
    "appointment_time": "10:00:00",
    "notes": "Please call before arriving",
    "csrf_token": "token_value"
  }
  ```
- **Response (success)**:
  ```json
  {
    "success": true,
    "data": {
      "appointment_id": 42,
      "status": "pending",
      "confirmation_message": "Your appointment request has been received."
    }
  }
  ```

**GET /client/api/get-appointments.php**
- **Purpose**: Retrieve user's appointments
- **Authentication**: Required (client)
- **Request parameters**: `status`, `limit`, `offset`
- **Response**:
  ```json
  {
    "success": true,
    "data": {
      "appointments": [
        {
          "id": 42,
          "service_name": "Lawn Mowing",
          "appointment_date": "2025-11-15",
          "appointment_time": "10:00:00",
          "status": "confirmed",
          "property_address": "123 Main St, St. Louis, MO",
          "estimated_cost": "45.00"
        }
      ],
      "total_count": 15
    }
  }
  ```

**POST /client/api/cancel-appointment.php**
- **Purpose**: Cancel an appointment
- **Authentication**: Required (client or admin)
- **Request**:
  ```json
  {
    "appointment_id": 42,
    "csrf_token": "token_value"
  }
  ```
- **Response**:
  ```json
  {
    "success": true,
    "message": "Appointment cancelled successfully"
  }
  ```

**GET /client/api/check-availability.php**
- **Purpose**: Check if a specific date and time slot is available for booking
- **Authentication**: Required (client or admin)
- **Request parameters**:
  - `date` (required): Appointment date in YYYY-MM-DD format
  - `time` (required): Appointment time in HH:MM:SS format (24-hour)
  - `service_id` (optional): Service ID to check duration conflicts
- **Response (available)**:
  ```json
  {
    "success": true,
    "data": {
      "available": true,
      "date": "2025-11-15",
      "time": "10:00:00",
      "message": "This time slot is available"
    }
  }
  ```
- **Response (not available)**:
  ```json
  {
    "success": true,
    "data": {
      "available": false,
      "date": "2025-11-15",
      "time": "10:00:00",
      "message": "This time slot is already booked",
      "next_available_slots": [
        "11:00:00",
        "14:00:00",
        "15:30:00"
      ]
    }
  }
  ```
- **Validation**:
  - Date must be in the future (not past dates)
  - Time must be within working hours (8:00 AM - 6:00 PM)
  - Date format must be valid (YYYY-MM-DD)
  - Time format must be valid (HH:MM:SS)
- **Status codes**: 200 (success), 400 (invalid date/time), 401 (not authenticated)
- **Rate limiting**: 30 requests per user per minute
- **Notes**:
  - Checks against existing appointments and crew availability
  - Optionally suggests next 3 available time slots if requested slot is taken
  - Time slots are typically scheduled in 30-minute increments
  - Considers service duration to prevent overlapping bookings

### Admin Endpoints

**GET /admin/api/get-appointments.php**
- **Purpose**: Retrieve all appointments (admin view)
- **Authentication**: Required (admin only)
- **Request parameters**: `date`, `status`, `user_id`
- **Response**:
  ```json
  {
    "success": true,
    "data": {
      "appointments": [
        {
          "id": 42,
          "client_name": "John Doe",
          "client_phone": "314-258-3229",
          "service_name": "Lawn Mowing",
          "appointment_date": "2025-11-15",
          "appointment_time": "10:00:00",
          "status": "confirmed",
          "property_address": "123 Main St",
          "notes": "Gate code: 1234"
        }
      ]
    }
  }
  ```

**POST /admin/api/update-appointment-status.php**
- **Purpose**: Change appointment status
- **Authentication**: Required (admin only)
- **Request**:
  ```json
  {
    "appointment_id": 42,
    "status": "completed",
    "actual_cost": "50.00",
    "admin_notes": "Extra trimming required",
    "csrf_token": "token_value"
  }
  ```
- **Response**:
  ```json
  {
    "success": true,
    "message": "Appointment status updated"
  }
  ```

### Contact Form Endpoint

**POST /public/api/contact-form.php**
- **Purpose**: Submit contact form
- **Authentication**: None (public endpoint)
- **Request**:
  ```json
  {
    "name": "Jane Smith",
    "email": "jane@example.com",
    "phone": "314-555-0200",
    "message": "I'd like a quote for lawn mowing",
    "csrf_token": "token_value"
  }
  ```
- **Response**:
  ```json
  {
    "success": true,
    "message": "Thank you! We'll contact you within 24 hours."
  }
  ```
- **Rate limit**: 5 submissions per IP per hour

### Registration Endpoint

**POST /auth/register-ajax.php**
- **Purpose**: Register new client account via AJAX
- **Authentication**: None (public endpoint)
- **Request**:
  ```json
  {
    "first_name": "John",
    "last_name": "Doe",
    "email": "john@example.com",
    "phone": "314-555-0200",
    "password": "securePassword123",
    "password_confirm": "securePassword123",
    "csrf_token": "token_value"
  }
  ```
- **Response (success)**:
  ```json
  {
    "success": true,
    "data": {
      "user_id": 123,
      "message": "Registration successful! Please check your email to verify your account."
    }
  }
  ```
- **Rate limit**: 3 registrations per IP per hour

### Password Reset Endpoint

**POST /auth/reset-password-ajax.php**
- **Purpose**: Request password reset via email
- **Authentication**: None (public endpoint)
- **Request**:
  ```json
  {
    "email": "john@example.com",
    "csrf_token": "token_value"
  }
  ```
- **Response (success)**:
  ```json
  {
    "success": true,
    "message": "Password reset link sent to your email"
  }
  ```
- **Rate limit**: 3 requests per email per hour

### Profile Management Endpoints

**GET /client/api/get-profile.php**
- **Purpose**: Retrieve client profile information
- **Authentication**: Required (client)
- **Response**:
  ```json
  {
    "success": true,
    "data": {
      "user_id": 123,
      "first_name": "John",
      "last_name": "Doe",
      "email": "john@example.com",
      "phone": "314-555-0200",
      "properties": [
        {
          "id": 5,
          "address": "123 Main St, St. Louis, MO",
          "property_type": "residential",
          "lot_size": "0.25 acres"
        }
      ]
    }
  }
  ```

**POST /client/api/update-profile.php**
- **Purpose**: Update client profile information
- **Authentication**: Required (client)
- **Request**:
  ```json
  {
    "first_name": "John",
    "last_name": "Doe",
    "phone": "314-555-0200",
    "csrf_token": "token_value"
  }
  ```
- **Response**:
  ```json
  {
    "success": true,
    "message": "Profile updated successfully"
  }
  ```

### Property Management Endpoints

**POST /client/api/add-property.php**
- **Purpose**: Add new property to client account
- **Authentication**: Required (client)
- **Request**:
  ```json
  {
    "address": "456 Oak Ave, St. Louis, MO",
    "property_type": "residential",
    "lot_size": "0.5 acres",
    "special_instructions": "Side gate is locked",
    "csrf_token": "token_value"
  }
  ```
- **Response**:
  ```json
  {
    "success": true,
    "data": {
      "property_id": 8,
      "message": "Property added successfully"
    }
  }
  ```

**POST /client/api/update-property.php**
- **Purpose**: Update existing property information
- **Authentication**: Required (client)
- **Request**:
  ```json
  {
    "property_id": 5,
    "address": "123 Main St, St. Louis, MO",
    "property_type": "residential",
    "lot_size": "0.3 acres",
    "special_instructions": "Please use back gate",
    "csrf_token": "token_value"
  }
  ```
- **Response**:
  ```json
  {
    "success": true,
    "message": "Property updated successfully"
  }
  ```

### Service Management Endpoints

**GET /public/api/get-services.php**
- **Purpose**: Retrieve available lawn care services
- **Authentication**: None (public endpoint)
- **Response**:
  ```json
  {
    "success": true,
    "data": {
      "services": [
        {
          "id": 1,
          "name": "Lawn Mowing",
          "description": "Regular lawn mowing service",
          "base_price": "45.00",
          "duration_minutes": 60
        },
        {
          "id": 2,
          "name": "Lawn Treatment",
          "description": "Fertilizer and weed control",
          "base_price": "85.00",
          "duration_minutes": 90
        }
      ]
    }
  }
  ```

**GET /public/api/get-service-pricing.php**
- **Purpose**: Calculate service pricing based on property size
- **Authentication**: None (public endpoint)
- **Request parameters**: `service_id`, `lot_size`
- **Response**:
  ```json
  {
    "success": true,
    "data": {
      "service_id": 1,
      "service_name": "Lawn Mowing",
      "base_price": "45.00",
      "calculated_price": "67.50",
      "price_factors": {
        "lot_size": "0.5 acres",
        "size_multiplier": "1.5"
      }
    }
  }
  ```

### Admin Client Management Endpoints

**GET /admin/api/get-clients.php**
- **Purpose**: Retrieve all clients (admin view)
- **Authentication**: Required (admin only)
- **Request parameters**: `search`, `status`, `limit`, `offset`
- **Response**:
  ```json
  {
    "success": true,
    "data": {
      "clients": [
        {
          "id": 123,
          "first_name": "John",
          "last_name": "Doe",
          "email": "john@example.com",
          "phone": "314-555-0200",
          "status": "active",
          "registration_date": "2025-01-15",
          "total_appointments": 8,
          "properties_count": 2
        }
      ],
      "total_count": 45
    }
  }
  ```

**GET /admin/api/get-client-details.php**
- **Purpose**: Retrieve detailed client information
- **Authentication**: Required (admin only)
- **Request parameters**: `client_id`
- **Response**:
  ```json
  {
    "success": true,
    "data": {
      "client": {
        "id": 123,
        "first_name": "John",
        "last_name": "Doe",
        "email": "john@example.com",
        "phone": "314-555-0200",
        "status": "active",
        "registration_date": "2025-01-15"
      },
      "properties": [
        {
          "id": 5,
          "address": "123 Main St, St. Louis, MO",
          "property_type": "residential",
          "lot_size": "0.25 acres"
        }
      ],
      "recent_appointments": [
        {
          "id": 42,
          "service_name": "Lawn Mowing",
          "appointment_date": "2025-11-15",
          "status": "completed",
          "actual_cost": "45.00"
        }
      ]
    }
  }
  ```

**POST /admin/api/update-client-status.php**
- **Purpose**: Change client account status
- **Authentication**: Required (admin only)
- **Request**:
  ```json
  {
    "client_id": 123,
    "status": "suspended",
    "reason": "Payment overdue",
    "csrf_token": "token_value"
  }
  ```
- **Response**:
  ```json
  {
    "success": true,
    "message": "Client status updated successfully"
  }
  ```

### Admin Analytics Endpoints

**GET /admin/api/get-dashboard-stats.php**
- **Purpose**: Retrieve dashboard statistics
- **Authentication**: Required (admin only)
- **Request parameters**: `period` (week, month, quarter, year)
- **Response**:
  ```json
  {
    "success": true,
    "data": {
      "period": "month",
      "stats": {
        "total_appointments": 156,
        "completed_appointments": 142,
        "pending_appointments": 8,
        "cancelled_appointments": 6,
        "total_revenue": "7,850.00",
        "new_clients": 12,
        "active_clients": 89
      },
      "chart_data": {
        "appointments_by_day": [
          {"date": "2025-11-01", "count": 12},
          {"date": "2025-11-02", "count": 15}
        ],
        "revenue_by_service": [
          {"service": "Lawn Mowing", "revenue": "4,500.00"},
          {"service": "Lawn Treatment", "revenue": "3,350.00"}
        ]
      }
    }
  }
  ```

**GET /admin/api/get-revenue-report.php**
- **Purpose**: Generate detailed revenue report
- **Authentication**: Required (admin only)
- **Request parameters**: `start_date`, `end_date`, `group_by` (day, week, month)
- **Response**:
  ```json
  {
    "success": true,
    "data": {
      "period": {
        "start_date": "2025-11-01",
        "end_date": "2025-11-30"
      },
      "summary": {
        "total_revenue": "7,850.00",
        "total_appointments": 156,
        "average_revenue_per_appointment": "50.32"
      },
      "breakdown": [
        {
          "date": "2025-11-01",
          "revenue": "450.00",
          "appointments": 9,
          "services": [
            {"name": "Lawn Mowing", "count": 6, "revenue": "270.00"},
            {"name": "Lawn Treatment", "count": 3, "revenue": "180.00"}
          ]
        }
      ]
    }
  }
  ```

## Security Considerations

### CSRF Protection
- All POST endpoints require CSRF token
- Token must be included in request body or custom header
- Validate token on server before processing request

### Rate Limiting
- Implement rate limiting on all endpoints
- Track by IP address and/or user ID
- Return 429 status code when limit exceeded

### Input Validation
- Validate all inputs on server-side
- Use prepared statements for database queries
- Sanitize outputs before returning in JSON

### Authorization
- Check user authentication on protected endpoints
- Verify user has permission to access requested resource
- Clients can only access their own data
- Admin endpoints require admin role

## Implementation Guidelines

### File Organization
- Public endpoints: `/public/api/`
- Client endpoints: `/client/api/`
- Admin endpoints: `/admin/api/`
- Shared utilities: `/includes/api-helpers.php`

### Response Headers
```php
header('Content-Type: application/json');
header('X-Content-Type-Options: nosniff');
```

### Example Endpoint Structure
```php
// 1. Include dependencies
require_once '../../includes/config.php';
require_once '../../includes/security.php';
require_once '../../includes/db.php';

// 2. Set JSON header
header('Content-Type: application/json');

// 3. Check authentication
if (!is_logged_in()) {
    http_response_code(401);
    echo json_encode(['success' => false, 'error' => 'Unauthorized']);
    exit;
}

// 4. Verify CSRF token
if (!verify_csrf_token($_POST['csrf_token'])) {
    http_response_code(403);
    echo json_encode(['success' => false, 'error' => 'Invalid CSRF token']);
    exit;
}

// 5. Validate input
// ... validation logic ...

// 6. Process request
// ... business logic ...

// 7. Return response
echo json_encode(['success' => true, 'data' => $result]);
```

## Error Handling

### Common Error Codes
- `INVALID_CSRF`: CSRF token missing or invalid
- `UNAUTHORIZED`: User not logged in
- `FORBIDDEN`: User lacks required permissions
- `VALIDATION_ERROR`: Input validation failed
- `NOT_FOUND`: Requested resource doesn't exist
- `RATE_LIMIT`: Too many requests
- `SERVER_ERROR`: Unexpected server error

### Error Response Example
```json
{
  "success": false,
  "error": "Validation failed",
  "code": "VALIDATION_ERROR",
  "details": {
    "email": "Invalid email format",
    "phone": "Phone number is required"
  }
}
