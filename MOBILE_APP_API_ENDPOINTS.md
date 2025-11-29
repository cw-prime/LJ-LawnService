# Mobile App - API Endpoints

## Overview

These are the backend API endpoints the mobile PWA will call. All endpoints require authentication and return JSON.

**Base URL:** `https://yoursite.com/api/mobile/`

**Authentication:** Bearer token in Authorization header
```
Authorization: Bearer {jwt_token}
```

**Response Format:**
```json
{
  "success": true,
  "data": { ... },
  "message": "Optional message"
}
```

---

## 1. Authentication Endpoints

### **POST /api/mobile/auth/login**
Owner logs in with email and password.

**Request:**
```json
{
  "email": "lawrence@example.com",
  "password": "SecurePassword123!"
}
```

**Response (200 OK):**
```json
{
  "success": true,
  "data": {
    "token": "eyJhbGciOiJIUzI1NiIsInR5cCI6IkpXVCJ9...",
    "owner": {
      "id": 1,
      "first_name": "Lawrence",
      "last_name": "Jackson",
      "email": "lawrence@example.com",
      "phone": "314-258-3229"
    },
    "expires_in": 28800
  }
}
```

**Error (401 Unauthorized):**
```json
{
  "success": false,
  "message": "Invalid email or password"
}
```

---

### **POST /api/mobile/auth/logout**
Owner logs out (optional - mainly for clearing app state).

**Request:**
```
Headers: Authorization: Bearer {token}
Body: (empty)
```

**Response (200 OK):**
```json
{
  "success": true,
  "message": "Logged out successfully"
}
```

---

## 2. Jobs & Appointments Endpoints

### **GET /api/mobile/jobs/today**
Get all jobs scheduled for today.

**Request:**
```
GET /api/mobile/jobs/today
Headers: Authorization: Bearer {token}
```

**Response (200 OK):**
```json
{
  "success": true,
  "data": {
    "date": "2025-11-28",
    "jobs": [
      {
        "id": 1,
        "appointment_id": 101,
        "client_name": "John Smith",
        "client_phone": "(314) 555-0123",
        "client_email": "john@example.com",
        "service": "Lawn Mowing",
        "service_id": 1,
        "address": "1247 Maple Street",
        "city": "Clayton",
        "state": "MO",
        "zip": "63105",
        "latitude": 38.6295,
        "longitude": -90.3265,
        "appointment_time": "09:00",
        "appointment_date": "2025-11-28",
        "estimated_duration_minutes": 45,
        "estimated_cost": 85.00,
        "special_instructions": "Avoid sprinkler area near driveway",
        "status": "pending",
        "check_in_time": null,
        "check_out_time": null,
        "owner_notes": null
      },
      {
        "id": 2,
        "appointment_id": 102,
        "client_name": "Jane Smith",
        "client_phone": "(314) 555-0102",
        "client_email": "jane@example.com",
        "service": "Fertilization Treatment",
        "service_id": 2,
        "address": "5432 Forest Lane",
        "city": "Webster Groves",
        "state": "MO",
        "zip": "63119",
        "latitude": 38.5810,
        "longitude": -90.3730,
        "appointment_time": "10:00",
        "appointment_date": "2025-11-28",
        "estimated_duration_minutes": 30,
        "estimated_cost": 95.00,
        "special_instructions": null,
        "status": "pending",
        "check_in_time": null,
        "check_out_time": null,
        "owner_notes": null
      }
    ]
  }
}
```

---

### **GET /api/mobile/jobs/{appointmentId}**
Get details for a specific job.

**Request:**
```
GET /api/mobile/jobs/101
Headers: Authorization: Bearer {token}
```

**Response (200 OK):**
```json
{
  "success": true,
  "data": {
    "id": 1,
    "appointment_id": 101,
    "client_name": "John Smith",
    "client_phone": "(314) 555-0123",
    "client_email": "john@example.com",
    "service": "Lawn Mowing",
    "address": "1247 Maple Street, Clayton, MO 63105",
    "latitude": 38.6295,
    "longitude": -90.3265,
    "appointment_time": "09:00",
    "estimated_duration_minutes": 45,
    "estimated_cost": 85.00,
    "actual_cost": null,
    "special_instructions": "Avoid sprinkler area near driveway",
    "status": "pending",
    "check_in_time": null,
    "check_out_time": null,
    "owner_notes": null,
    "photos": [],
    "arrival_notification_sent": null
  }
}
```

---

## 3. Check-In / Check-Out Endpoints

### **POST /api/mobile/jobs/{appointmentId}/check-in**
Owner arrives and checks in (auto-triggered by proximity).

**Request:**
```json
{
  "latitude": 38.6295,
  "longitude": -90.3265,
  "accuracy": 8,
  "timestamp": "2025-11-28T09:04:00Z"
}
```

**Response (200 OK):**
```json
{
  "success": true,
  "data": {
    "appointment_id": 101,
    "check_in_time": "2025-11-28T09:04:00Z",
    "check_in_latitude": 38.6295,
    "check_in_longitude": -90.3265,
    "status": "in_progress",
    "message": "Successfully checked in at 1247 Maple Street"
  }
}
```

---

### **POST /api/mobile/jobs/{appointmentId}/check-out**
Owner completes job and checks out.

**Request:**
```json
{
  "latitude": 38.6295,
  "longitude": -90.3265,
  "accuracy": 8,
  "timestamp": "2025-11-28T09:47:00Z",
  "owner_notes": "Lawn had patches of weeds, cleaned up deck area too"
}
```

**Response (200 OK):**
```json
{
  "success": true,
  "data": {
    "appointment_id": 101,
    "check_in_time": "2025-11-28T09:04:00Z",
    "check_out_time": "2025-11-28T09:47:00Z",
    "actual_duration_minutes": 43,
    "status": "completed",
    "owner_notes": "Lawn had patches of weeds, cleaned up deck area too"
  }
}
```

---

## 4. Arrival Notification Endpoint

### **POST /api/mobile/jobs/{appointmentId}/send-arrival-notification**
Owner chooses to notify client of arrival.

**Request:**
```json
{
  "notification_type": "sms|email|both|none",
  "timestamp": "2025-11-28T08:55:00Z"
}
```

**Response (200 OK):**
```json
{
  "success": true,
  "data": {
    "appointment_id": 101,
    "notification_type": "sms",
    "sent_to_phone": "(314) 555-0123",
    "sent_at": "2025-11-28T08:55:00Z",
    "message": "Hi John, we're on our way! We'll be there in about 5 minutes."
  }
}
```

**Response (200 OK - Email):**
```json
{
  "success": true,
  "data": {
    "appointment_id": 101,
    "notification_type": "email",
    "sent_to_email": "john@example.com",
    "sent_at": "2025-11-28T08:55:00Z",
    "message": "Subject: We're on our way!"
  }
}
```

---

## 5. Photo Upload Endpoints

### **POST /api/mobile/jobs/{appointmentId}/upload-photo**
Upload a photo taken during the job.

**Request (multipart/form-data):**
```
POST /api/mobile/jobs/101/upload-photo
Headers:
  Authorization: Bearer {token}
  Content-Type: multipart/form-data

Body:
  - photo (file): [image data]
  - caption (text): "Before - lawn overgrown"
  - photo_type (text): "before|after|progress|documentation"
  - latitude (number): 38.6295
  - longitude (number): -90.3265
  - timestamp (text): "2025-11-28T09:15:00Z"
```

**Response (201 Created):**
```json
{
  "success": true,
  "data": {
    "photo_id": 42,
    "appointment_id": 101,
    "filename": "photo_001.jpg",
    "url": "/uploads/photos/2025/11/photo_001.jpg",
    "caption": "Before - lawn overgrown",
    "photo_type": "before",
    "latitude": 38.6295,
    "longitude": -90.3265,
    "file_size_bytes": 2048576,
    "created_at": "2025-11-28T09:15:00Z"
  }
}
```

---

### **GET /api/mobile/jobs/{appointmentId}/photos**
Get all photos for a job.

**Request:**
```
GET /api/mobile/jobs/101/photos
Headers: Authorization: Bearer {token}
```

**Response (200 OK):**
```json
{
  "success": true,
  "data": {
    "appointment_id": 101,
    "photos": [
      {
        "id": 42,
        "filename": "photo_001.jpg",
        "url": "/uploads/photos/2025/11/photo_001.jpg",
        "caption": "Before - lawn overgrown",
        "photo_type": "before",
        "created_at": "2025-11-28T09:15:00Z"
      },
      {
        "id": 43,
        "filename": "photo_002.jpg",
        "url": "/uploads/photos/2025/11/photo_002.jpg",
        "caption": "After - looking great!",
        "photo_type": "after",
        "created_at": "2025-11-28T09:45:00Z"
      }
    ]
  }
}
```

---

### **DELETE /api/mobile/photos/{photoId}**
Delete a photo.

**Request:**
```
DELETE /api/mobile/photos/42
Headers: Authorization: Bearer {token}
```

**Response (200 OK):**
```json
{
  "success": true,
  "message": "Photo deleted successfully"
}
```

---

## 6. Invoice & Payment Endpoints

### **POST /api/mobile/jobs/{appointmentId}/create-invoice**
Generate an invoice for a completed job.

**Request:**
```json
{
  "actual_cost": 85.00,
  "discount": 0,
  "notes": "Great work, client satisfied"
}
```

**Response (201 Created):**
```json
{
  "success": true,
  "data": {
    "invoice_id": 1001,
    "invoice_number": "INV-2025-001",
    "appointment_id": 101,
    "client_name": "John Smith",
    "client_email": "john@example.com",
    "client_phone": "(314) 555-0123",
    "service": "Lawn Mowing",
    "amount": 85.00,
    "payment_terms": "net-30",
    "due_date": "2025-12-28",
    "payment_status": "unpaid",
    "created_at": "2025-11-28T09:47:00Z"
  }
}
```

---

### **POST /api/mobile/invoices/{invoiceId}/send-sms**
Send invoice via SMS to client.

**Request:**
```json
{
  "phone": "(314) 555-0123",
  "custom_message": null
}
```

**Response (200 OK):**
```json
{
  "success": true,
  "data": {
    "invoice_id": 1001,
    "communication_id": 501,
    "delivery_type": "sms",
    "recipient_phone": "(314) 555-0123",
    "message_preview": "Hi John, Your lawn mowing is complete! Amount Due: $85.00 Due Date: Dec 28, 2025 Pay now: https://pay.stripe.com/pay/...",
    "payment_link": "https://pay.stripe.com/pay/cs_live_abc123xyz",
    "sent_at": "2025-11-28T09:48:00Z",
    "delivery_status": "queued"
  }
}
```

---

### **POST /api/mobile/invoices/{invoiceId}/send-email**
Send invoice via Email to client.

**Request:**
```json
{
  "email": "john@example.com",
  "custom_message": null
}
```

**Response (200 OK):**
```json
{
  "success": true,
  "data": {
    "invoice_id": 1001,
    "communication_id": 502,
    "delivery_type": "email",
    "recipient_email": "john@example.com",
    "subject": "Your Lawn Mowing Service is Complete!",
    "message_preview": "Hi John, We just finished your lawn mowing service at 1247 Maple Street. [2 photos] Amount Due: $85.00 Due Date: Dec 28, 2025 [Pay Now Button]",
    "payment_link": "https://pay.stripe.com/pay/cs_live_abc123xyz",
    "sent_at": "2025-11-28T09:48:00Z",
    "delivery_status": "queued"
  }
}
```

---

### **POST /api/mobile/invoices/{invoiceId}/send-both**
Send invoice via SMS AND Email.

**Request:**
```json
{
  "phone": "(314) 555-0123",
  "email": "john@example.com"
}
```

**Response (200 OK):**
```json
{
  "success": true,
  "data": {
    "invoice_id": 1001,
    "sms": {
      "communication_id": 501,
      "delivery_type": "sms",
      "sent_at": "2025-11-28T09:48:00Z",
      "delivery_status": "queued"
    },
    "email": {
      "communication_id": 502,
      "delivery_type": "email",
      "sent_at": "2025-11-28T09:48:00Z",
      "delivery_status": "queued"
    }
  }
}
```

---

### **POST /api/mobile/stripe/webhook**
Stripe sends payment confirmation webhook (not called by app, called by Stripe).

**Request (from Stripe):**
```json
{
  "id": "evt_1A2B3C4D5E6F7G",
  "type": "charge.succeeded",
  "data": {
    "object": {
      "id": "ch_1A2B3C4D5E6F7G",
      "amount": 8500,
      "currency": "usd",
      "status": "succeeded",
      "receipt_email": "john@example.com",
      "metadata": {
        "invoice_id": "1001"
      }
    }
  }
}
```

**Response (200 OK):**
```json
{
  "received": true
}
```

**Backend Action:**
- Verifies webhook signature (from Stripe)
- Finds invoice by ID
- Updates invoice: `payment_status = "paid"`
- Records `payment_date` and `stripe_payment_id`
- Logs communication record

---

## 7. Dashboard & Reporting Endpoints

### **GET /api/mobile/dashboard/today**
Get owner's dashboard for today.

**Request:**
```
GET /api/mobile/dashboard/today
Headers: Authorization: Bearer {token}
```

**Response (200 OK):**
```json
{
  "success": true,
  "data": {
    "date": "2025-11-28",
    "summary": {
      "total_jobs_today": 3,
      "completed_jobs": 1,
      "in_progress_jobs": 0,
      "pending_jobs": 2,
      "total_estimated_revenue": 285.00,
      "completed_revenue": 85.00,
      "pending_revenue": 200.00
    },
    "jobs": [
      {
        "appointment_id": 101,
        "client_name": "John Smith",
        "service": "Lawn Mowing",
        "status": "completed",
        "estimated_cost": 85.00,
        "actual_cost": 85.00,
        "check_in_time": "2025-11-28T09:04:00Z",
        "check_out_time": "2025-11-28T09:47:00Z"
      }
    ]
  }
}
```

---

### **GET /api/mobile/invoices/unpaid**
Get all unpaid invoices.

**Request:**
```
GET /api/mobile/invoices/unpaid
Headers: Authorization: Bearer {token}
```

**Response (200 OK):**
```json
{
  "success": true,
  "data": {
    "unpaid_count": 2,
    "total_unpaid": 200.00,
    "invoices": [
      {
        "invoice_id": 1002,
        "invoice_number": "INV-2025-002",
        "appointment_id": 102,
        "client_name": "Jane Smith",
        "client_phone": "(314) 555-0102",
        "service": "Fertilization Treatment",
        "amount": 95.00,
        "due_date": "2025-12-28",
        "days_overdue": 0,
        "payment_status": "unpaid",
        "created_at": "2025-11-28T10:30:00Z"
      },
      {
        "invoice_id": 1003,
        "invoice_number": "INV-2025-003",
        "appointment_id": 103,
        "client_name": "Robert Johnson",
        "client_phone": "(314) 555-0103",
        "service": "Weed Control",
        "amount": 105.00,
        "due_date": "2025-12-28",
        "days_overdue": 0,
        "payment_status": "unpaid",
        "created_at": "2025-11-28T11:55:00Z"
      }
    ]
  }
}
```

---

### **GET /api/mobile/invoices/paid**
Get all paid invoices (optional, for history).

**Request:**
```
GET /api/mobile/invoices/paid?limit=10&offset=0
Headers: Authorization: Bearer {token}
```

**Response (200 OK):**
```json
{
  "success": true,
  "data": {
    "paid_count": 1,
    "total_paid": 85.00,
    "invoices": [
      {
        "invoice_id": 1001,
        "invoice_number": "INV-2025-001",
        "client_name": "John Smith",
        "service": "Lawn Mowing",
        "amount": 85.00,
        "payment_status": "paid",
        "payment_date": "2025-11-28T10:15:00Z"
      }
    ]
  }
}
```

---

## 8. Settings Endpoints

### **GET /api/mobile/settings**
Get app settings (service area, business info, etc.).

**Request:**
```
GET /api/mobile/settings
Headers: Authorization: Bearer {token}
```

**Response (200 OK):**
```json
{
  "success": true,
  "data": {
    "business_name": "Lawrence Jackson Lawn Service",
    "business_phone": "314-258-3229",
    "business_email": "lawrence@example.com",
    "service_area_center_lat": 38.6270,
    "service_area_center_lng": -90.2700,
    "service_area_radius_miles": 15,
    "check_in_proximity_meters": 200,
    "auto_check_out_enabled": true,
    "auto_check_out_timeout_minutes": 300
  }
}
```

---

## Error Response Format

All endpoints return consistent error format:

**400 Bad Request:**
```json
{
  "success": false,
  "error": "VALIDATION_ERROR",
  "message": "Invalid request parameters",
  "details": {
    "latitude": ["Latitude is required"],
    "longitude": ["Longitude is required"]
  }
}
```

**401 Unauthorized:**
```json
{
  "success": false,
  "error": "UNAUTHORIZED",
  "message": "Invalid or expired token"
}
```

**403 Forbidden:**
```json
{
  "success": false,
  "error": "FORBIDDEN",
  "message": "You do not have permission to access this resource"
}
```

**404 Not Found:**
```json
{
  "success": false,
  "error": "NOT_FOUND",
  "message": "Appointment not found"
}
```

**500 Server Error:**
```json
{
  "success": false,
  "error": "SERVER_ERROR",
  "message": "An error occurred processing your request",
  "request_id": "req_abc123xyz"
}
```

---

## Summary Table

| Method | Endpoint | Purpose |
|--------|----------|---------|
| POST | `/auth/login` | Owner login |
| POST | `/auth/logout` | Owner logout |
| GET | `/jobs/today` | Get today's jobs |
| GET | `/jobs/{id}` | Get job details |
| POST | `/jobs/{id}/check-in` | Check-in at job |
| POST | `/jobs/{id}/check-out` | Complete job |
| POST | `/jobs/{id}/send-arrival-notification` | Notify client of arrival |
| POST | `/jobs/{id}/upload-photo` | Upload job photo |
| GET | `/jobs/{id}/photos` | Get job photos |
| DELETE | `/photos/{id}` | Delete photo |
| POST | `/jobs/{id}/create-invoice` | Generate invoice |
| POST | `/invoices/{id}/send-sms` | Send invoice via SMS |
| POST | `/invoices/{id}/send-email` | Send invoice via Email |
| POST | `/invoices/{id}/send-both` | Send invoice via SMS + Email |
| POST | `/stripe/webhook` | Stripe payment confirmation |
| GET | `/dashboard/today` | Today's dashboard |
| GET | `/invoices/unpaid` | Get unpaid invoices |
| GET | `/invoices/paid` | Get paid invoices |
| GET | `/settings` | App settings |

---

## Notes

1. **All endpoints require authentication** except `/auth/login`
2. **Timestamps** should be ISO 8601 format with timezone (Z for UTC)
3. **Amounts** are in dollars (will be converted to cents for Stripe)
4. **Photo URLs** are relative to domain (e.g., `/uploads/photos/2025/11/photo_001.jpg`)
5. **Error responses** always include an `error` code for client-side handling
6. **Rate limiting** should be implemented (e.g., 100 requests per minute per user)

