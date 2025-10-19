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
