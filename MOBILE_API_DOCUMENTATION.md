# Mobile App API Documentation

## Base URL
```
http://localhost:8000/api/mobile
```

## Authentication

All endpoints (except login, refresh, and Stripe webhook) require JWT authentication.

**Authorization Header:**
```
Authorization: Bearer <jwt_token>
```

---

## Endpoints Overview

| Category | Endpoint | Method | Auth Required |
|----------|----------|--------|---------------|
| **Authentication** |
| Login | `/auth/login` | POST | No |
| Refresh Token | `/auth/refresh` | POST | Yes |
| **Jobs/Appointments** |
| Get Today's Jobs | `/jobs/today` | GET | Yes |
| Get Job Details | `/jobs/{id}` | GET | Yes |
| Check In | `/jobs/{id}/check-in` | POST | Yes |
| Complete Job | `/jobs/{id}/complete` | POST | Yes |
| **Notifications** |
| Send Arrival Notification | `/jobs/{id}/notify-arrival` | POST | Yes |
| **Photos** |
| List Photos | `/jobs/{id}/photos` | GET | Yes |
| Upload Photo | `/jobs/{id}/photos` | POST | Yes |
| Delete Photo | `/photos/{id}` | DELETE | Yes |
| **Invoicing** |
| Get Invoice | `/jobs/{id}/invoice` | GET | Yes |
| Create Invoice | `/jobs/{id}/invoice` | POST | Yes |
| Send SMS | `/invoices/{id}/send-sms` | POST | Yes |
| Send Email | `/invoices/{id}/send-email` | POST | Yes |
| Get Unpaid Invoices | `/invoices/unpaid` | GET | Yes |
| **Dashboard** |
| Daily Summary | `/dashboard/summary` | GET | Yes |
| Revenue Breakdown | `/dashboard/revenue` | GET | Yes |
| Weekly Overview | `/dashboard/weekly` | GET | Yes |
| **Settings** |
| Get Profile | `/settings/profile` | GET | Yes |
| **Stripe** |
| Webhook | `/stripe/webhook` | POST | No (Signature) |

---

## API Endpoints

### Authentication

#### POST `/auth/login`

Login to get JWT token.

**Request:**
```json
{
  "email": "lawrence@example.com",
  "password": "Admin123!"
}
```

**Response (200):**
```json
{
  "success": true,
  "token": "eyJhbGciOiJIUzI1NiIsInR5cCI6IkpXVCJ9...",
  "user": {
    "id": 1,
    "email": "lawrence@example.com",
    "name": "Lawrence Jackson",
    "role": "admin"
  }
}
```

**Error (401):**
```json
{
  "success": false,
  "error": "Invalid credentials"
}
```

---

#### POST `/auth/refresh`

Refresh JWT token before expiration.

**Headers:**
```
Authorization: Bearer <old_token>
```

**Response (200):**
```json
{
  "success": true,
  "token": "eyJhbGciOiJIUzI1NiIsInR5cCI6IkpXVCJ9..."
}
```

---

### Jobs/Appointments

#### GET `/jobs/today`

Get all jobs scheduled for today (or specified date).

**Query Parameters:**
- `date` (optional): Date in YYYY-MM-DD format (defaults to today)

**Response (200):**
```json
{
  "success": true,
  "date": "2025-11-29",
  "jobs": [
    {
      "id": 1,
      "client_name": "John Doe",
      "client_phone": "314-555-1234",
      "client_email": "john@example.com",
      "service_name": "Lawn Mowing",
      "service_price": 85.00,
      "scheduled_time": "09:00:00",
      "scheduled_date": "2025-11-29",
      "status": "scheduled",
      "property_address": "123 Main St",
      "property_city": "St. Louis",
      "property_latitude": 38.6270,
      "property_longitude": -90.1994,
      "special_instructions": "Gate code is 1234",
      "check_in_time": null,
      "check_out_time": null,
      "invoice_status": null
    }
  ],
  "summary": {
    "total_jobs": 3,
    "completed_jobs": 1,
    "estimated_revenue": 285.00,
    "completed_revenue": 85.00,
    "pending_revenue": 200.00
  }
}
```

---

#### GET `/jobs/{id}`

Get detailed information for a specific job.

**Response (200):**
```json
{
  "success": true,
  "job": {
    "id": 1,
    "client": {
      "name": "John Doe",
      "phone": "314-555-1234",
      "email": "john@example.com"
    },
    "service": {
      "name": "Lawn Mowing",
      "description": "Standard lawn mowing service",
      "price": 85.00,
      "duration_minutes": 45
    },
    "property": {
      "address": "123 Main St",
      "city": "St. Louis",
      "state": "MO",
      "zip": "63101",
      "latitude": 38.6270,
      "longitude": -90.1994,
      "lot_size": "5000 sq ft"
    },
    "appointment": {
      "scheduled_date": "2025-11-29",
      "scheduled_time": "09:00:00",
      "status": "scheduled",
      "special_instructions": "Gate code is 1234",
      "check_in_time": null,
      "check_out_time": null,
      "owner_notes": null,
      "actual_duration_minutes": null
    },
    "invoice": null,
    "photos": []
  }
}
```

---

#### POST `/jobs/{id}/check-in`

Check in to a job when arriving at the property.

**Request:**
```json
{
  "latitude": 38.6270,
  "longitude": -90.1994,
  "accuracy": 10.5
}
```

**Response (200):**
```json
{
  "success": true,
  "check_in_time": "2025-11-29 09:30:00",
  "within_proximity": true,
  "distance_meters": 45.2,
  "accuracy_meters": 10.5
}
```

---

#### POST `/jobs/{id}/complete`

Mark job as complete and automatically create invoice.

**Request:**
```json
{
  "latitude": 38.6270,
  "longitude": -90.1994,
  "notes": "Job completed successfully. Lawn looks great!",
  "actual_amount": 85.00
}
```

**Response (200):**
```json
{
  "success": true,
  "check_out_time": "2025-11-29 10:15:00",
  "actual_duration_minutes": 45,
  "invoice_created": true,
  "invoice_id": 123,
  "invoice_number": "INV-20251129-0001",
  "total_amount": 85.00,
  "due_date": "2025-12-29"
}
```

---

### Notifications

#### POST `/jobs/{id}/notify-arrival`

Send arrival notification to client via SMS and/or email.

**Request:**
```json
{
  "method": "both",
  "eta_minutes": 5
}
```

Valid methods: `"sms"`, `"email"`, `"both"`

**Response (200):**
```json
{
  "success": true,
  "sms_sent": true,
  "email_sent": true,
  "message": "Arrival notification sent successfully"
}
```

---

### Photos

#### GET `/jobs/{id}/photos`

Get all photos for a specific job.

**Response (200):**
```json
{
  "success": true,
  "count": 2,
  "photos": [
    {
      "id": 1,
      "photo_url": "http://localhost:8000/uploads/jobs/photo.jpg",
      "photo_filename": "lawn_before.jpg",
      "caption": "Before mowing",
      "photo_type": "before",
      "photo_latitude": 38.6270,
      "photo_longitude": -90.1994,
      "file_size_bytes": 245678,
      "mime_type": "image/jpeg",
      "created_at": "2025-11-29 09:35:00"
    }
  ]
}
```

---

#### POST `/jobs/{id}/photos`

Upload a photo for a job.

**Content-Type:** `multipart/form-data`

**Form Fields:**
- `photo` (file, required): Image file (JPEG, PNG, HEIC)
- `caption` (string, optional): Photo description
- `photo_type` (string, optional): `before`, `after`, `progress`, `documentation`
- `latitude` (float, optional): GPS latitude
- `longitude` (float, optional): GPS longitude

**Response (201):**
```json
{
  "success": true,
  "photo": {
    "id": 1,
    "photo_url": "http://localhost:8000/uploads/jobs/photo.jpg",
    "photo_filename": "lawn_before.jpg",
    "caption": "Before mowing",
    "photo_type": "before",
    "photo_latitude": 38.6270,
    "photo_longitude": -90.1994,
    "file_size_bytes": 245678
  }
}
```

---

#### DELETE `/photos/{id}`

Delete a photo.

**Response (200):**
```json
{
  "success": true,
  "message": "Photo deleted successfully"
}
```

---

### Invoicing

#### GET `/jobs/{id}/invoice`

Get invoice for a specific job.

**Response (200):**
```json
{
  "success": true,
  "invoice": {
    "id": 1,
    "invoice_number": "INV-20251129-0001",
    "service_date": "2025-11-29",
    "description": null,
    "subtotal": 85.00,
    "discount": 0.00,
    "tax": 0.00,
    "total_amount": 85.00,
    "payment_terms": "net-30",
    "due_date": "2025-12-29",
    "payment_status": "unpaid",
    "client": {
      "name": "John Doe",
      "email": "john@example.com",
      "phone": "314-555-1234"
    },
    "photos_count": 2
  }
}
```

---

#### POST `/invoices/{id}/send-sms`

Send invoice to client via SMS with Stripe payment link.

**Request:**
```json
{
  "phone": "+13145551234"
}
```

Phone is optional - uses client's phone if not provided.

**Response (200):**
```json
{
  "success": true,
  "message": "SMS sent successfully",
  "communication_log_id": 123,
  "payment_link": "https://pay.stripe.com/...",
  "recipient": "+13145551234"
}
```

---

#### POST `/invoices/{id}/send-email`

Send invoice to client via email with Stripe payment link.

**Request:**
```json
{
  "email": "client@example.com",
  "include_photos": true
}
```

Email is optional - uses client's email if not provided.

**Response (200):**
```json
{
  "success": true,
  "message": "Email sent successfully",
  "communication_log_id": 124,
  "payment_link": "https://pay.stripe.com/...",
  "recipient": "client@example.com",
  "photos_included": 2
}
```

---

#### GET `/invoices/unpaid`

Get all unpaid and partially paid invoices.

**Response (200):**
```json
{
  "success": true,
  "invoices": [
    {
      "id": 1,
      "invoice_number": "INV-20251129-0001",
      "client_name": "John Doe",
      "client_phone": "314-555-1234",
      "client_email": "john@example.com",
      "service_name": "Lawn Mowing",
      "service_date": "2025-11-29",
      "total_amount": 85.00,
      "amount_paid": 0.00,
      "balance_due": 85.00,
      "due_date": "2025-12-29",
      "days_overdue": 0,
      "is_overdue": false,
      "payment_status": "unpaid"
    }
  ],
  "summary": {
    "total_unpaid": 285.00,
    "count": 3,
    "overdue_count": 1,
    "overdue_amount": 95.00
  }
}
```

---

### Dashboard

#### GET `/dashboard/summary`

Get daily summary statistics.

**Query Parameters:**
- `date` (optional): Date in YYYY-MM-DD format (defaults to today)

**Response (200):**
```json
{
  "success": true,
  "date": "2025-11-29",
  "summary": {
    "jobs_total": 5,
    "jobs_completed": 3,
    "jobs_in_progress": 1,
    "jobs_pending": 1,
    "revenue_total": 425.00,
    "revenue_collected": 85.00,
    "revenue_pending": 340.00,
    "hours_worked": 2.5,
    "photos_taken": 12
  }
}
```

---

#### GET `/dashboard/revenue`

Get revenue breakdown for a date range.

**Query Parameters:**
- `start_date` (optional): Start date in YYYY-MM-DD (defaults to current month start)
- `end_date` (optional): End date in YYYY-MM-DD (defaults to current month end)

**Response (200):**
```json
{
  "success": true,
  "period": {
    "start_date": "2025-11-01",
    "end_date": "2025-11-30"
  },
  "revenue": {
    "total_invoiced": 2850.00,
    "total_collected": 1500.00,
    "total_pending": 1350.00,
    "by_service": [
      {
        "service_name": "Lawn Mowing",
        "count": 15,
        "total": 1275.00
      }
    ],
    "by_payment_status": {
      "paid": 1500.00,
      "unpaid": 1200.00,
      "partial": 150.00
    }
  }
}
```

---

#### GET `/dashboard/weekly`

Get weekly overview with daily breakdowns.

**Query Parameters:**
- `week_start` (optional): Week start date (defaults to current week's Monday)

**Response (200):**
```json
{
  "success": true,
  "week_start": "2025-11-25",
  "week_end": "2025-12-01",
  "days": [
    {
      "date": "2025-11-25",
      "day_name": "Monday",
      "jobs_count": 3,
      "jobs_completed": 2,
      "revenue": 170.00,
      "revenue_collected": 85.00,
      "hours_worked": 1.5
    }
  ],
  "weekly_totals": {
    "jobs_total": 15,
    "jobs_completed": 12,
    "revenue_total": 1275.00,
    "revenue_collected": 850.00,
    "hours_worked": 12.5
  }
}
```

---

### Settings

#### GET `/settings/profile`

Get owner profile and business settings.

**Response (200):**
```json
{
  "success": true,
  "profile": {
    "id": 1,
    "name": "Lawrence Jackson",
    "email": "lawrence@example.com",
    "role": "admin",
    "business_name": "Lawrence Jackson Lawn Service",
    "business_phone": "314-258-3229",
    "business_address": "123 Main St, St. Louis, MO 63101"
  }
}
```

---

### Stripe Webhook

#### POST `/stripe/webhook`

Handles Stripe webhook events for payment confirmations.

**Note:** This endpoint is called by Stripe, not by the mobile app.

**Supported Events:**
- `checkout.session.completed`
- `payment_intent.succeeded`
- `payment_intent.payment_failed`

---

## Error Responses

All endpoints return consistent error responses:

**400 Bad Request:**
```json
{
  "success": false,
  "error": "Invalid input or missing required fields"
}
```

**401 Unauthorized:**
```json
{
  "success": false,
  "error": "Invalid or expired token"
}
```

**404 Not Found:**
```json
{
  "success": false,
  "error": "Resource not found"
}
```

**500 Internal Server Error:**
```json
{
  "success": false,
  "error": "Internal server error"
}
```

---

## Testing

Run the automated test suite:

```bash
php test_mobile_api.php
```

This will test all 20 endpoints and display results.

---

## Configuration

API keys and secrets are configured in `includes/config.php`:

```php
// JWT Secret
define('JWT_SECRET', 'your-secret-key-change-in-production');

// Stripe Configuration
define('STRIPE_SECRET_KEY', 'sk_test_...');
define('STRIPE_PUBLISHABLE_KEY', 'pk_test_...');
define('STRIPE_WEBHOOK_SECRET', 'whsec_...');

// Twilio Configuration (for SMS)
define('TWILIO_ACCOUNT_SID', 'ACxxxxxxx...');
define('TWILIO_AUTH_TOKEN', 'your-auth-token');
define('TWILIO_PHONE_NUMBER', '+1234567890');

// SMTP Configuration (for Email)
define('SMTP_HOST', 'smtp.gmail.com');
define('SMTP_PORT', 587);
define('SMTP_USER', 'your-email@gmail.com');
define('SMTP_PASS', 'your-password');
```

---

## Rate Limiting

Currently no rate limiting is implemented. Consider adding rate limiting for production use.

---

## CORS

CORS headers are set to allow all origins (`*`) for development. Restrict this in production:

```php
header('Access-Control-Allow-Origin: https://your-domain.com');
```
