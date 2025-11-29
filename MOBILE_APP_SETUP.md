# Mobile App Setup Guide

## Overview

This guide covers how to set up, configure, and run the LJ Lawn Service mobile field app.

---

## Prerequisites

- PHP 7.4+ with MySQL
- MySQL database
- Web server (Apache/Nginx) or PHP built-in server
- Modern web browser (Chrome, Safari, Firefox)
- Android device for real testing (optional)

---

## Part 1: Database Setup

### 1. Run the Database Migration

The mobile app requires additional database tables. Run the migration:

```bash
cd /var/www/html/LJ-LawnService
php run_migration.php sql/migrations/20251128_mobile_app_schema_mysql.sql
```

**Expected Output:**
```
Running migration: sql/migrations/20251128_mobile_app_schema_mysql.sql
==================================================
✓ Statement 1 executed successfully
✓ Statement 2 executed successfully
...
==================================================
Migration complete!
Success: 45 statements
Errors: 0 statements

Verifying tables...
✓ Table 'job_photos' exists
✓ Table 'communication_logs' exists
✓ Table 'invoices' exists
✓ Column 'properties.latitude' exists

Done!
```

### 2. Verify Database Tables

The migration creates 3 new tables:

**job_photos** - Photo storage for jobs
```sql
SELECT * FROM job_photos LIMIT 5;
```

**communication_logs** - SMS/Email tracking
```sql
SELECT * FROM communication_logs LIMIT 5;
```

**invoices** - Professional invoicing
```sql
SELECT * FROM invoices LIMIT 5;
```

And extends existing tables:

**properties** - Adds `latitude`, `longitude`
```sql
DESCRIBE properties;
```

**appointments** - Adds 11 tracking columns
```sql
DESCRIBE appointments;
```

---

## Part 2: Configuration

### 1. API Configuration

The API keys are configured in `includes/config.php`. Update these values:

```php
// JWT Secret (REQUIRED)
define('JWT_SECRET', 'your-secure-random-string-change-in-production');

// Stripe Configuration (REQUIRED for payments)
define('STRIPE_SECRET_KEY', 'sk_test_...');  // Test: sk_test_... | Live: sk_live_...
define('STRIPE_PUBLISHABLE_KEY', 'pk_test_...');
define('STRIPE_WEBHOOK_SECRET', 'whsec_...');

// Twilio Configuration (REQUIRED for SMS)
define('TWILIO_ACCOUNT_SID', 'ACxxxxxxx...');
define('TWILIO_AUTH_TOKEN', 'your-auth-token');
define('TWILIO_PHONE_NUMBER', '+1234567890');

// SMTP Configuration (REQUIRED for Email)
define('SMTP_HOST', 'smtp.gmail.com');
define('SMTP_PORT', 587);
define('SMTP_USER', 'your-email@gmail.com');
define('SMTP_PASS', 'your-app-password');
```

### 2. Stripe Setup

1. Go to https://dashboard.stripe.com
2. Create account or sign in
3. Get API keys from Developers → API keys
4. Set up webhook:
   - Endpoint URL: `https://your-domain.com/api/mobile/stripe/webhook`
   - Events to listen for:
     - `checkout.session.completed`
     - `payment_intent.succeeded`
     - `payment_intent.payment_failed`
5. Copy webhook signing secret

### 3. Twilio Setup

1. Go to https://www.twilio.com
2. Create account or sign in
3. Get Account SID and Auth Token from Console
4. Buy a phone number for SMS
5. Add to config.php

### 4. SMTP Setup (Gmail Example)

1. Go to Google Account settings
2. Enable 2-Factor Authentication
3. Generate App Password:
   - Security → 2-Step Verification → App passwords
   - Select "Mail" and your device
   - Copy 16-character password
4. Use in config.php

---

## Part 3: Testing Without API Keys

For initial testing without Stripe/Twilio:

**The app will work with graceful fallbacks:**
- ✅ Login/Authentication
- ✅ Job management
- ✅ GPS/Maps
- ✅ Photo upload
- ✅ Dashboard/Reports
- ⚠️ SMS/Email (simulated in logs)
- ⚠️ Stripe payments (test links generated)

**Check logs to see simulated outputs:**
```bash
tail -f /var/log/php_errors.log
```

---

## Part 4: Running the App

### Option 1: PHP Built-in Server (Development)

```bash
cd /var/www/html/LJ-LawnService
php -S localhost:8000
```

Then open:
- Desktop: http://localhost:8000/mobile/
- Mobile (same WiFi): http://YOUR_IP:8000/mobile/

**Find your IP:**
```bash
# Mac/Linux
ifconfig | grep "inet " | grep -v 127.0.0.1

# Windows
ipconfig | findstr "IPv4"
```

### Option 2: Apache/Nginx (Production)

Configure virtual host to serve from `/var/www/html/LJ-LawnService/public`

**Apache example:**
```apache
<VirtualHost *:80>
    ServerName lawn.example.com
    DocumentRoot /var/www/html/LJ-LawnService/public

    <Directory /var/www/html/LJ-LawnService/public>
        AllowOverride All
        Require all granted
    </Directory>
</VirtualHost>
```

---

## Part 5: First Login

### Default Admin Account

Use the existing admin account from your database:

```sql
SELECT email, name, role FROM users WHERE role = 'admin' LIMIT 1;
```

**Example:**
- Email: `lawrence@example.com`
- Password: `Admin123!` (or whatever you set)

**If no admin exists, create one:**
```sql
INSERT INTO users (name, email, phone, password, role, created_at)
VALUES (
    'Lawrence Jackson',
    'lawrence@example.com',
    '314-258-3229',
    '$2y$10$...',  -- bcrypt hash of 'Admin123!'
    'admin',
    NOW()
);
```

**Generate bcrypt password:**
```php
<?php
echo password_hash('Admin123!', PASSWORD_BCRYPT);
?>
```

---

## Part 6: Testing the Mobile App

### 1. Access the App

Open http://localhost:8000/mobile/ in your browser

### 2. Login

- Enter admin email and password
- Check "Remember me" (optional)
- Click "Sign In"

### 3. Dashboard

You should see:
- Today's jobs count
- Revenue statistics
- List of scheduled jobs

### 4. View a Job

- Tap on any job card
- See full job details
- Client info, service, property, appointment

### 5. Navigate to Job

- Tap "Navigate to Job"
- Allow location access when prompted
- See Leaflet map with your location and job location
- Distance updates in real-time

### 6. Send Arrival Notification

- Tap "Arriving Soon"
- Choose notification method (SMS/Email/Both/Skip)
- Tap "Confirm & Continue"
- (If APIs configured, notification sends)

### 7. Auto Check-In

- Get within 200 meters of job location
- Auto check-in triggers automatically
- See confirmation toast
- Job timer starts

### 8. Take Photos

- Tap "Take Photo"
- Allow camera access
- Capture photo
- Add caption and select type
- Tap "Save Photo"
- Photo appears in grid

### 9. Complete Job

- Add notes in text area
- Tap "Job Complete"
- Confirm completion
- Invoice auto-generated

### 10. Send Invoice

- Review invoice details
- Choose delivery method (SMS/Email/Both)
- Tap "Send Now"
- (If APIs configured, invoice sends with Stripe link)

### 11. View Unpaid Invoices

- Tap "Invoices" in bottom nav
- See all unpaid invoices
- See overdue amounts
- Quick call/text buttons

### 12. Daily Summary

- Tap "Summary" in bottom nav
- See today's statistics
- Change date to view other days

### 13. Settings

- Tap "Settings" in bottom nav
- View profile information
- Business details
- Sign out

---

## Part 7: Installing as PWA

### On Android:

1. Open app in Chrome
2. Tap menu (⋮) → "Add to Home screen"
3. Name it "LJ Field" or similar
4. Tap "Add"
5. App appears on home screen
6. Opens in standalone mode (no browser UI)

### On iOS:

1. Open app in Safari
2. Tap Share button
3. Tap "Add to Home Screen"
4. Name it "LJ Field"
5. Tap "Add"

### Features when installed as PWA:

✅ Standalone app window (no browser chrome)
✅ App icon on home screen
✅ Splash screen on launch
✅ Works offline with cached data
✅ Background sync for photos
✅ Push notifications (if implemented)

---

## Part 8: Testing API Endpoints

Run the automated test script:

```bash
cd /var/www/html/LJ-LawnService
php test_mobile_api.php
```

**Expected Output:**
```
╔════════════════════════════════════════════════════╗
║  Mobile API Test Suite                            ║
║  Testing 19 endpoints                             ║
╚════════════════════════════════════════════════════╝

═══ Authentication Tests ═══

✓ PASS  Login with invalid credentials should return 401
✓ PASS  Login with valid credentials - Token received
✓ PASS  Refresh token - New token received

═══ Jobs/Appointments Tests ═══

✓ PASS  Get today's jobs
✓ PASS  Get job details
✓ PASS  Check in to job - Checked in successfully
...

╔════════════════════════════════════════════════════╗
║  Test Results Summary                              ║
╠════════════════════════════════════════════════════╣
║  Passed:  15                                       ║
║  Failed:  0                                        ║
║  Skipped: 5                                        ║
╚════════════════════════════════════════════════════╝

All executed tests passed!
```

---

## Part 9: Adding Sample Data

### Add GPS Coordinates to Properties

```sql
-- Add coordinates to existing properties
UPDATE properties
SET latitude = 38.6270, longitude = -90.1994
WHERE id = 1;

UPDATE properties
SET latitude = 38.5810, longitude = -90.3730
WHERE id = 2;

UPDATE properties
SET latitude = 38.7170, longitude = -90.4040
WHERE id = 3;
```

### Create Test Jobs for Today

```sql
-- Get today's date
SET @today = CURDATE();

-- Create appointment for today
INSERT INTO appointments (
    user_id,
    property_id,
    service_id,
    scheduled_date,
    scheduled_time,
    status,
    special_instructions,
    created_at
)
VALUES
(
    (SELECT id FROM users WHERE role = 'client' LIMIT 1),
    (SELECT id FROM properties LIMIT 1),
    (SELECT id FROM services LIMIT 1),
    @today,
    '09:00:00',
    'scheduled',
    'Gate code is 1234',
    NOW()
);
```

---

## Part 10: Troubleshooting

### Issue: "Authorization header missing"

**Solution:** Make sure you're logged in and JWT token is stored:
```javascript
// Check in browser console
console.log(localStorage.getItem('auth_token'));
```

### Issue: "Failed to load jobs"

**Solution:** Check API connection:
1. Open browser DevTools (F12)
2. Go to Network tab
3. Refresh page
4. Look for failed requests
5. Check response for error details

### Issue: GPS not working

**Solution:**
1. Allow location access when prompted
2. Must use HTTPS or localhost (HTTP only works on localhost)
3. Check browser console for errors
4. Try in different browser

### Issue: Photos not uploading

**Solution:**
1. Check `uploads/jobs/` directory exists and is writable:
```bash
mkdir -p uploads/jobs
chmod 755 uploads/jobs
```

2. Check PHP upload limits:
```php
// php.ini
upload_max_filesize = 10M
post_max_size = 10M
```

### Issue: Service Worker not registering

**Solution:**
1. Must be served over HTTPS or localhost
2. Check browser console for errors
3. Clear cache and reload
4. Check DevTools → Application → Service Workers

### Issue: Map not loading

**Solution:**
1. Check internet connection (Leaflet loads from CDN)
2. Check browser console for errors
3. Make sure property has valid latitude/longitude

---

## Part 11: Production Deployment

### Pre-Launch Checklist

- [ ] Change `JWT_SECRET` to secure random string
- [ ] Use live Stripe keys (sk_live_...)
- [ ] Test Stripe webhook with real payments
- [ ] Test Twilio SMS delivery
- [ ] Test SMTP email delivery
- [ ] Set up SSL certificate (HTTPS required for PWA)
- [ ] Test on real Android device
- [ ] Test offline functionality
- [ ] Set up error logging
- [ ] Set up backup system
- [ ] Create 192x192 and 512x512 app icons
- [ ] Test "Add to Home Screen"
- [ ] Review security settings

### Security Recommendations

1. **Always use HTTPS in production**
2. **Keep JWT_SECRET secret and unique**
3. **Rotate API keys regularly**
4. **Enable rate limiting on API**
5. **Set up CORS restrictions:**
```php
// In api/mobile/index.php
header('Access-Control-Allow-Origin: https://your-domain.com');
```
6. **Monitor API logs for suspicious activity**
7. **Implement IP whitelisting for admin**
8. **Use environment variables for secrets**

---

## Part 12: Monitoring & Maintenance

### Check API Logs

```bash
# View recent API errors
tail -f /var/log/php_errors.log | grep "Mobile API"
```

### Check Communication Logs

```sql
-- View recent SMS/Email deliveries
SELECT
    communication_type,
    message_type,
    delivery_status,
    sent_at,
    error_message
FROM communication_logs
ORDER BY created_at DESC
LIMIT 20;
```

### Check Invoice Status

```sql
-- View unpaid invoices
SELECT
    invoice_number,
    total_amount,
    payment_status,
    due_date,
    DATEDIFF(CURDATE(), due_date) as days_overdue
FROM invoices
WHERE payment_status IN ('unpaid', 'partial')
ORDER BY due_date ASC;
```

### Monitor Photo Storage

```bash
# Check photos directory size
du -sh uploads/jobs/

# Count photos
ls -1 uploads/jobs/ | wc -l
```

---

## Support

For issues or questions:
1. Check [MOBILE_APP_DOCUMENTATION.md](MOBILE_APP_DOCUMENTATION.md:1-1136)
2. Review [MOBILE_APP_TESTING_GUIDE.md](MOBILE_APP_TESTING_GUIDE.md:1-624)
3. Check browser console for errors
4. Review API logs

---

## Quick Reference

**App URL:** http://localhost:8000/mobile/
**API Base:** http://localhost:8000/api/mobile
**Documentation:** MOBILE_API_DOCUMENTATION.md
**Test Script:** php test_mobile_api.php
**Migration:** php run_migration.php sql/migrations/20251128_mobile_app_schema_mysql.sql
