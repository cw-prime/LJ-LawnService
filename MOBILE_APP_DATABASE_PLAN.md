# Mobile App - Database Schema Changes

## Overview

The mobile app needs some database additions to track:
1. Photos taken during jobs
2. GPS check-in/check-out data
3. Job timing and location tracking
4. Invoice and payment records
5. SMS/Email delivery logs
6. Arrival notifications sent to clients

## Current Database Review

Your existing schema already has:
```
✅ users (with email, password, phone, role, status)
✅ properties (with address, city, state, zip - NO coordinates yet)
✅ appointments (with service, date, time, status, costs)
✅ services (with name, price, duration)
✅ audit_log (for tracking actions)
✅ settings (for configuration)
```

**Issue Found:** The `properties` table is missing `latitude` and `longitude` fields. These are critical for auto check-in via GPS proximity.

---

## Database Changes Needed

### **Change 1: Add GPS Coordinates to Properties**

**Current properties table:**
```sql
CREATE TABLE properties (
    id, user_id, address, city, state, zip_code,
    property_size, lawn_condition, special_instructions,
    created_at, updated_at, FOREIGN KEY (user_id)
)
```

**ADD these columns:**
```sql
ALTER TABLE properties ADD COLUMN latitude DECIMAL(9,6);
ALTER TABLE properties ADD COLUMN longitude DECIMAL(9,6);
```

**Why:**
- Auto check-in requires GPS coordinates
- Store property coordinates when created/edited
- Can auto-lookup via geocoding API (Nominatim)

**Data type:** DECIMAL(9,6)
- 9 total digits, 6 decimal places
- Precision to ~0.1 meter accuracy
- Example: 38.629520, -90.326450

---

### **Change 2: Extend Appointments Table**

**Add job tracking fields:**
```sql
ALTER TABLE appointments ADD COLUMN (
    check_in_time DATETIME,
    check_out_time DATETIME,
    check_in_latitude DECIMAL(9,6),
    check_in_longitude DECIMAL(9,6),
    check_out_latitude DECIMAL(9,6),
    check_out_longitude DECIMAL(9,6),
    owner_notes TEXT,
    actual_duration_minutes INT,
    payment_received_date DATE,
    stripe_payment_id VARCHAR(255),
    arrival_notification_sent DATETIME
);
```

**What these track:**

| Column | Purpose |
|--------|---------|
| `check_in_time` | When owner arrived (auto-recorded) |
| `check_out_time` | When owner left (auto-recorded) |
| `check_in_latitude/longitude` | GPS location when arrived |
| `check_out_latitude/longitude` | GPS location when left |
| `owner_notes` | Notes owner added during job |
| `actual_duration_minutes` | How long job actually took |
| `payment_received_date` | When client paid (via Stripe webhook) |
| `stripe_payment_id` | Stripe transaction ID for reconciliation |
| `arrival_notification_sent` | When/if arrival notification was sent |

**Why separate from photos:**
- Photos can be deleted, but we need permanent job record
- GPS locations prove work was done
- Time tracking for reporting
- Payment tracking for net-30 invoicing

---

### **Change 3: Create Job Photos Table** (NEW TABLE)

```sql
CREATE TABLE job_photos (
    id INTEGER PRIMARY KEY AUTO_INCREMENT,
    appointment_id INTEGER NOT NULL,
    photo_filename VARCHAR(255) NOT NULL,
    photo_url VARCHAR(500) NOT NULL,
    photo_latitude DECIMAL(9,6),
    photo_longitude DECIMAL(9,6),
    caption TEXT,
    photo_type ENUM('before', 'after', 'progress', 'documentation') DEFAULT 'documentation',
    file_size_bytes INTEGER,
    mime_type VARCHAR(50),
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (appointment_id) REFERENCES appointments(id) ON DELETE CASCADE,
    INDEX idx_appointment_id (appointment_id),
    INDEX idx_created_at (created_at)
);
```

**What gets stored:**

| Column | Purpose |
|--------|---------|
| `appointment_id` | Which job these photos are for |
| `photo_filename` | Local filename (e.g., `photo_001.jpg`) |
| `photo_url` | Full URL to access photo (e.g., `/uploads/2025/11/photo_001.jpg`) |
| `photo_latitude/longitude` | GPS coordinates when photo taken |
| `caption` | Owner's optional caption (e.g., "Before", "After trim") |
| `photo_type` | Category: before/after/progress/documentation |
| `file_size_bytes` | For storage tracking |
| `mime_type` | For proper serving (image/jpeg, etc.) |
| `created_at` | When photo was taken |

**Storage location:** `/public/uploads/photos/YYYY/MM/`
- Organized by date for easy management
- Photos linked to appointments via `appointment_id`
- Can delete photos but appointment/job record remains

---

### **Change 4: Create SMS/Email Delivery Log** (NEW TABLE)

```sql
CREATE TABLE communication_logs (
    id INTEGER PRIMARY KEY AUTO_INCREMENT,
    appointment_id INTEGER NOT NULL,
    communication_type ENUM('sms', 'email') NOT NULL,
    recipient_phone VARCHAR(20),
    recipient_email VARCHAR(255),
    message_type ENUM('arrival_notification', 'invoice', 'payment_reminder') NOT NULL,
    message_subject VARCHAR(255),
    message_body TEXT,
    payment_link VARCHAR(500),
    delivery_status ENUM('queued', 'sent', 'failed', 'bounced') DEFAULT 'queued',
    sent_at DATETIME,
    error_message TEXT,
    stripe_session_id VARCHAR(255),
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
    updated_at DATETIME DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (appointment_id) REFERENCES appointments(id) ON DELETE CASCADE,
    INDEX idx_appointment_id (appointment_id),
    INDEX idx_delivery_status (delivery_status),
    INDEX idx_sent_at (sent_at)
);
```

**What gets tracked:**

| Column | Purpose |
|--------|---------|
| `appointment_id` | Which job this message relates to |
| `communication_type` | SMS or Email |
| `message_type` | Is this arrival notification, invoice, or reminder? |
| `message_subject` | Email subject line |
| `message_body` | Full text of the message sent |
| `payment_link` | Stripe payment link if included |
| `delivery_status` | Sent? Failed? |
| `sent_at` | When it was actually sent |
| `error_message` | If failed, why? |
| `stripe_session_id` | Link to Stripe payment session |

**Why track this:**
- Prove to client you sent invoice
- Debug delivery issues
- Resend failed messages
- Track payment link clicks via Stripe

---

### **Change 5: Create Invoices Table** (NEW TABLE)

```sql
CREATE TABLE invoices (
    id INTEGER PRIMARY KEY AUTO_INCREMENT,
    appointment_id INTEGER NOT NULL UNIQUE,
    invoice_number VARCHAR(50) NOT NULL UNIQUE,
    service_date DATE NOT NULL,
    client_id INTEGER NOT NULL,
    service_id INTEGER NOT NULL,
    description TEXT,
    subtotal DECIMAL(10,2) NOT NULL,
    discount DECIMAL(10,2) DEFAULT 0,
    tax DECIMAL(10,2) DEFAULT 0,
    total_amount DECIMAL(10,2) NOT NULL,
    payment_terms ENUM('immediate', 'net-30', 'net-60') DEFAULT 'net-30',
    due_date DATE NOT NULL,
    payment_status ENUM('unpaid', 'partial', 'paid') DEFAULT 'unpaid',
    payment_method ENUM('pending', 'cash', 'stripe', 'check', 'other'),
    amount_paid DECIMAL(10,2) DEFAULT 0,
    payment_date DATE,
    stripe_payment_id VARCHAR(255),
    notes TEXT,
    created_by INTEGER NOT NULL,
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
    updated_at DATETIME DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (appointment_id) REFERENCES appointments(id) ON DELETE RESTRICT,
    FOREIGN KEY (client_id) REFERENCES users(id) ON DELETE RESTRICT,
    FOREIGN KEY (service_id) REFERENCES services(id) ON DELETE RESTRICT,
    FOREIGN KEY (created_by) REFERENCES users(id),
    INDEX idx_client_id (client_id),
    INDEX idx_payment_status (payment_status),
    INDEX idx_due_date (due_date),
    INDEX idx_created_at (created_at)
);
```

**What gets tracked:**

| Column | Purpose |
|--------|---------|
| `appointment_id` | Links to the job this invoice is for |
| `invoice_number` | Professional invoice # (e.g., INV-2025-001) |
| `client_id` | Who the invoice is billed to |
| `total_amount` | Amount owed |
| `payment_terms` | Immediate, net-30, net-60 |
| `due_date` | When payment is due |
| `payment_status` | Unpaid, partial, paid |
| `amount_paid` | How much has been paid so far |
| `payment_date` | When payment was received |
| `stripe_payment_id` | Stripe transaction ID |

**Why separate table:**
- Multiple invoices might relate to one appointment (rare)
- Need to track net-30 due dates
- Professional invoicing separate from job tracking
- Can query unpaid invoices easily

---

## Summary: New Tables vs Modified Tables

### **Modified Existing Tables:**

1. **properties**
   - ADD: `latitude` DECIMAL(9,6)
   - ADD: `longitude` DECIMAL(9,6)

2. **appointments**
   - ADD: `check_in_time`, `check_out_time`
   - ADD: `check_in_latitude/longitude`, `check_out_latitude/longitude`
   - ADD: `owner_notes`
   - ADD: `actual_duration_minutes`
   - ADD: `payment_received_date`, `stripe_payment_id`
   - ADD: `arrival_notification_sent`

### **New Tables to Create:**

1. **job_photos** - Store all photos taken during jobs
2. **communication_logs** - Track all SMS/Email sent to clients
3. **invoices** - Track invoices and payments for net-30 accounting

---

## Do We Need New Tables? Short Answer:

**Yes, but strategically.**

| Table | Do we need it? | Why? |
|-------|---|---|
| `job_photos` | ✅ YES | Photos are core feature. Need to store, organize, display |
| `communication_logs` | ✅ YES | Proof of delivery. Track what was sent when. Debugging. |
| `invoices` | ✅ YES | Professional invoicing. Net-30 tracking. Payment reconciliation. |

**Don't need:**
- Separate users table for "owner" - owner is admin user
- Separate locations table - properties already have addresses
- Separate payments table - invoices table handles payment tracking

---

## Total Changes Summary

```
Total new columns: ~20
Total new tables: 3
Total indexes to add: ~8
Backward compatible: YES (only adding, not removing/changing existing)
```

---

## Implementation Order

### **Phase 1: Essential (for MVP)**
1. Add coordinates to properties (latitude, longitude)
2. Create job_photos table
3. Add check-in/check-out timestamps to appointments
4. Create communication_logs table

### **Phase 2: Invoicing (for payment tracking)**
5. Create invoices table
6. Add payment fields to appointments

### **Phase 3: Analytics (optional later)**
7. Indexes for faster queries
8. Views for reporting

---

## Migration Strategy

Since you might have existing data, here's how to add these safely:

### **Safe Migration Script:**

```sql
-- Phase 1: Add GPS coordinates
ALTER TABLE properties ADD COLUMN IF NOT EXISTS latitude DECIMAL(9,6) NULL;
ALTER TABLE properties ADD COLUMN IF NOT EXISTS longitude DECIMAL(9,6) NULL;

-- Phase 2: Add job tracking to appointments
ALTER TABLE appointments ADD COLUMN IF NOT EXISTS check_in_time DATETIME NULL;
ALTER TABLE appointments ADD COLUMN IF NOT EXISTS check_out_time DATETIME NULL;
ALTER TABLE appointments ADD COLUMN IF NOT EXISTS check_in_latitude DECIMAL(9,6) NULL;
ALTER TABLE appointments ADD COLUMN IF NOT EXISTS check_in_longitude DECIMAL(9,6) NULL;
ALTER TABLE appointments ADD COLUMN IF NOT EXISTS check_out_latitude DECIMAL(9,6) NULL;
ALTER TABLE appointments ADD COLUMN IF NOT EXISTS check_out_longitude DECIMAL(9,6) NULL;
ALTER TABLE appointments ADD COLUMN IF NOT EXISTS owner_notes TEXT NULL;
ALTER TABLE appointments ADD COLUMN IF NOT EXISTS actual_duration_minutes INT NULL;
ALTER TABLE appointments ADD COLUMN IF NOT EXISTS payment_received_date DATE NULL;
ALTER TABLE appointments ADD COLUMN IF NOT EXISTS stripe_payment_id VARCHAR(255) NULL;
ALTER TABLE appointments ADD COLUMN IF NOT EXISTS arrival_notification_sent DATETIME NULL;

-- Phase 3: Create photos table
CREATE TABLE IF NOT EXISTS job_photos (
    id INTEGER PRIMARY KEY AUTO_INCREMENT,
    appointment_id INTEGER NOT NULL,
    photo_filename VARCHAR(255) NOT NULL,
    photo_url VARCHAR(500) NOT NULL,
    photo_latitude DECIMAL(9,6) NULL,
    photo_longitude DECIMAL(9,6) NULL,
    caption TEXT NULL,
    photo_type ENUM('before', 'after', 'progress', 'documentation') DEFAULT 'documentation',
    file_size_bytes INTEGER NULL,
    mime_type VARCHAR(50) NULL,
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (appointment_id) REFERENCES appointments(id) ON DELETE CASCADE
);
CREATE INDEX IF NOT EXISTS idx_job_photos_appointment ON job_photos(appointment_id);
CREATE INDEX IF NOT EXISTS idx_job_photos_created ON job_photos(created_at);

-- Phase 4: Create communication logs table
CREATE TABLE IF NOT EXISTS communication_logs (
    id INTEGER PRIMARY KEY AUTO_INCREMENT,
    appointment_id INTEGER NOT NULL,
    communication_type ENUM('sms', 'email') NOT NULL,
    recipient_phone VARCHAR(20) NULL,
    recipient_email VARCHAR(255) NULL,
    message_type ENUM('arrival_notification', 'invoice', 'payment_reminder') NOT NULL,
    message_subject VARCHAR(255) NULL,
    message_body TEXT NULL,
    payment_link VARCHAR(500) NULL,
    delivery_status ENUM('queued', 'sent', 'failed', 'bounced') DEFAULT 'queued',
    sent_at DATETIME NULL,
    error_message TEXT NULL,
    stripe_session_id VARCHAR(255) NULL,
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
    updated_at DATETIME DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (appointment_id) REFERENCES appointments(id) ON DELETE CASCADE
);
CREATE INDEX IF NOT EXISTS idx_communication_appointment ON communication_logs(appointment_id);
CREATE INDEX IF NOT EXISTS idx_communication_status ON communication_logs(delivery_status);
CREATE INDEX IF NOT EXISTS idx_communication_sent ON communication_logs(sent_at);

-- Phase 5: Create invoices table (optional for now)
CREATE TABLE IF NOT EXISTS invoices (
    id INTEGER PRIMARY KEY AUTO_INCREMENT,
    appointment_id INTEGER NOT NULL UNIQUE,
    invoice_number VARCHAR(50) NOT NULL UNIQUE,
    service_date DATE NOT NULL,
    client_id INTEGER NOT NULL,
    service_id INTEGER NOT NULL,
    description TEXT NULL,
    subtotal DECIMAL(10,2) NOT NULL,
    discount DECIMAL(10,2) DEFAULT 0,
    tax DECIMAL(10,2) DEFAULT 0,
    total_amount DECIMAL(10,2) NOT NULL,
    payment_terms ENUM('immediate', 'net-30', 'net-60') DEFAULT 'net-30',
    due_date DATE NOT NULL,
    payment_status ENUM('unpaid', 'partial', 'paid') DEFAULT 'unpaid',
    payment_method ENUM('pending', 'cash', 'stripe', 'check', 'other') NULL,
    amount_paid DECIMAL(10,2) DEFAULT 0,
    payment_date DATE NULL,
    stripe_payment_id VARCHAR(255) NULL,
    notes TEXT NULL,
    created_by INTEGER NOT NULL,
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
    updated_at DATETIME DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (appointment_id) REFERENCES appointments(id) ON DELETE RESTRICT,
    FOREIGN KEY (client_id) REFERENCES users(id) ON DELETE RESTRICT,
    FOREIGN KEY (service_id) REFERENCES services(id) ON DELETE RESTRICT,
    FOREIGN KEY (created_by) REFERENCES users(id)
);
CREATE INDEX IF NOT EXISTS idx_invoices_client ON invoices(client_id);
CREATE INDEX IF NOT EXISTS idx_invoices_status ON invoices(payment_status);
CREATE INDEX IF NOT EXISTS idx_invoices_due ON invoices(due_date);
```

---

## Next Steps

1. Do you want me to create these migration files?
2. Should we do it all at once or in phases?
3. Any questions about what each field does?

