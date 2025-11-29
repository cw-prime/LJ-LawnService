# Mobile App - Testing Guide

## Overview

This guide covers how to test the mobile app across all workflows, from UI to payments to GPS functionality.

---

## Part 1: Local Development Testing

### **Setup Local Environment**

```bash
# 1. Navigate to project
cd /var/www/html/LJ-LawnService

# 2. Start PHP development server
php -S localhost:8000

# 3. Access mobile app
# Desktop browser: http://localhost:8000/mobile/
# Android phone (same WiFi): http://<your-computer-ip>:8000/mobile/
```

**Find your computer's IP:**
```bash
# On Mac/Linux
ifconfig | grep "inet " | grep -v 127.0.0.1

# On Windows
ipconfig | findstr "IPv4"
```

### **Browser Dev Tools Setup**

Use Chrome DevTools to simulate Android:
1. Open DevTools (F12)
2. Click device icon (top-left)
3. Choose "Pixel 5" or "Galaxy S21"
4. Test responsive design

---

## Part 2: UI/UX Testing

### **Screen-by-Screen Checklist**

#### **Screen 1: Login**
```
✓ Enter valid email → Should accept
✓ Enter invalid email → Should show error
✓ Leave fields blank → Should show validation
✓ Enter wrong password → Should show "Invalid credentials"
✓ Enter correct credentials → Should navigate to dashboard
✓ "Remember me" → Should stay logged in on refresh
```

**Test Data:**
```
Email: lawrence@example.com
Password: Admin123!
```

#### **Screen 2: Dashboard - Today's Jobs**
```
✓ Page loads with list of jobs
✓ Shows job count (e.g., "3 Jobs Scheduled")
✓ Shows estimated revenue total
✓ Shows completed revenue
✓ Shows pending revenue
✓ Each job card shows:
  - Client name
  - Service type
  - Time
  - Amount
  - Status
✓ Tap job card → Navigate to job details
✓ Tap "Directions" button → Opens map app
✓ Pull to refresh → Updates job list
```

#### **Screen 3: Job Navigation**
```
✓ Map shows current location (blue dot)
✓ Map shows job location (yellow marker)
✓ Shows real-time distance (updates as you move)
✓ Shows estimated time to arrival
✓ Shows special instructions for job
✓ Tap "Call Client" → Phone dialer opens
✓ Tap "Send Message" → SMS composer opens
✓ Tap "Arriving Soon" → Goes to Screen 3b
```

#### **Screen 3b: Arrival Notification Preference**
```
✓ Shows client name and phone
✓ Shows client email
✓ Can select "Text Now"
✓ Can select "Email Now"
✓ Can select "Send Both"
✓ Can select "Skip Notification"
✓ Shows preview of message
✓ Tap "Confirm" → Proceeds to check-in
```

#### **Screen 4: Auto Check-In**
```
✓ Shows job address
✓ Shows "Waiting..." message
✓ When you get within 200m of address → Auto check-in triggers
✓ Shows check-in time
✓ Shows GPS coordinates
✓ Shows location accuracy
✓ Button changes to "Take Photo"
```

#### **Screen 5: In Progress**
```
✓ Shows elapsed time
✓ Can take photos (up to 10+)
✓ Photos show as thumbnails
✓ Can delete photos
✓ Can add notes in text field
✓ Can edit notes
✓ "Job Complete" button available
✓ Photos persist when navigating away
```

#### **Screen 6: Job Complete**
```
✓ Shows estimated duration
✓ Shows actual duration
✓ Shows photos attached
✓ Shows notes
✓ Can adjust amount
✓ Shows payment terms (net-30)
✓ Shows due date
✓ Can tap "Send Invoice"
```

#### **Screen 7: Send Invoice**
```
✓ Shows client name, phone, email
✓ Can choose SMS delivery
✓ Can choose Email delivery
✓ Can choose Both
✓ Shows SMS preview
✓ Shows Email preview
✓ Includes Stripe payment link in preview
✓ Tap "Send" → Sends both messages
✓ Shows confirmation
```

#### **Screen 8: Dashboard Updated**
```
✓ Completed job moves to top with ✓ checkmark
✓ Payment status shows
✓ Daily total updates
✓ Next job is highlighted
✓ Can continue to next job
```

#### **Screen 9: Daily Summary**
```
✓ Shows total jobs completed
✓ Shows total revenue
✓ Shows pending revenue
✓ Shows breakdown by service type
✓ Shows hours worked
✓ Can share report
```

#### **Screen 10: Unpaid Invoices**
```
✓ Lists all unpaid invoices
✓ Shows client name
✓ Shows amount owed
✓ Shows due date
✓ Shows days overdue (if applicable)
✓ Quick call/SMS buttons
✓ Can send payment reminders
```

---

## Part 3: Feature Testing

### **GPS & Location Testing**

**Without actual location:**
```
// Use Chrome DevTools to simulate location
1. Open DevTools → 3 dots → More tools → Sensors
2. Simulate location in different cities
3. Test proximity detection at 200m radius
4. Verify check-in triggers within threshold
```

**With actual Android phone:**
```
1. Go outside with phone
2. Navigate to a job location (within ~1 mile is fine)
3. Watch as distance updates in real-time
4. When within 200m, auto check-in should trigger
5. GPS coordinates should record
```

**Test Scenarios:**
```
Scenario 1: Arrive early
✓ Navigate to job
✓ Get within 200m
✓ Auto check-in triggers
✓ Sit and wait for appointment time
✓ Take photos while waiting

Scenario 2: Arrive exactly on time
✓ Navigate to job
✓ Arrive at appointment time
✓ Auto check-in at same time
✓ Take photos immediately

Scenario 3: Arrive late
✓ Navigate to job
✓ Auto check-in triggers
✓ Check-in time is recorded (later than scheduled)
✓ Can still complete job normally
```

### **Camera Testing**

**Photo Capture:**
```
✓ Tap "Take Photo" → Camera opens
✓ Take photo → Shows in preview
✓ Can add caption to photo
✓ Can select photo type (before/after/progress)
✓ Can retake photo
✓ Multiple photos can be taken
✓ Photos display as thumbnails
✓ Can delete individual photos
✓ Photos persist on job completion
```

**Geotagging:**
```
✓ Each photo stores GPS location
✓ Each photo stores timestamp
✓ Photos can be sorted by location
✓ Location accuracy captured
```

### **Payment & Invoice Testing**

**Generate Invoice:**
```
✓ Complete job with photos
✓ Invoice generated automatically
✓ Shows correct amount
✓ Shows due date (30 days out)
✓ Shows payment terms
✓ Can adjust amount if needed
```

**Send Invoice (SMS):**
```
✓ Tap "Send SMS"
✓ Phone number is pre-filled
✓ SMS preview shows job details
✓ SMS includes Stripe payment link
✓ Tap confirm → SMS is sent
✓ Can verify in Messages app
```

**Send Invoice (Email):**
```
✓ Tap "Send Email"
✓ Email address is pre-filled
✓ Email preview shows professional format
✓ Photos are embedded in email
✓ Email includes Stripe payment link
✓ Tap confirm → Email is sent
```

**Stripe Payment Link Testing:**

Without using real money:
```
1. Use Stripe Test Mode (for development)
2. In SMS/Email, payment link will redirect to:
   https://pay.stripe.com/pay/cs_test_... (test mode)

3. To test payment on link:
   - Use Stripe test card: 4242 4242 4242 4242
   - Expiry: Any future date (e.g., 12/25)
   - CVC: Any 3 digits (e.g., 123)
   - ZIP: Any 5 digits

4. After successful test payment:
   - Job status should update to "PAID"
   - Owner should see notification
   - Invoice shows "PAID" status
```

---

## Part 4: Offline Testing

### **Test Offline Functionality**

```
1. Open mobile app (logged in)
2. Take some photos while online
3. Go offline (DevTools → Network → Offline)
4. Try to take more photos
5. Photos should still work (cached)
6. Try to create invoice
7. Should still work (queued for sync)
8. Go back online
9. Check that queued actions sync
```

### **Service Worker Testing**

```
1. Open mobile app
2. Go to DevTools → Application → Service Workers
3. Verify service worker is registered
4. Go offline
5. Try to navigate to different screens
6. App should still work (cached)
7. Try to load new data (should fail gracefully)
```

---

## Part 5: Network & Performance Testing

### **Slow Network Testing**

```
1. DevTools → Network tab
2. Select "Slow 3G" from dropdown
3. Load mobile app
4. Navigate between screens
5. Verify app still works, just slower
6. Verify loading indicators show
7. Check that images load eventually
```

### **Load Testing**

```
Test Scenario: Many photos
1. Complete a job
2. Take 20+ photos
3. Verify all upload successfully
4. Navigate to photo gallery
5. Verify all photos load
6. Check app performance (no lag)

Test Scenario: Large invoices
1. Create multiple invoices
2. View unpaid invoices list
3. Verify list loads quickly
4. Verify pagination works
```

---

## Part 6: Cross-Browser Testing

### **Desktop Browsers**

Test in Chrome, Firefox, Safari:
```
✓ Login works
✓ Dashboard displays correctly
✓ Forms submit properly
✓ Camera input works (file picker)
✓ Geolocation works
✓ Maps render correctly
```

### **Mobile Browsers**

Test on actual Android phone:
```
✓ Install as PWA ("Add to Home Screen")
✓ App launches full-screen
✓ No browser URL bar visible
✓ Back button works
✓ Notifications display
✓ Camera access is requested
✓ GPS access is requested
✓ All features work on small screen
```

---

## Part 7: Comprehensive End-to-End Testing

### **Complete Workflow Test - Day in the Life**

```
9:00 AM - Start Day
  ✓ Owner opens app
  ✓ Login with credentials
  ✓ Dashboard shows 3 jobs for today
  ✓ Check estimated revenue ($285 total)

9:05 AM - First Job Preparation
  ✓ Tap first job
  ✓ See client details
  ✓ Tap "Directions" → Maps opens
  ✓ Drive to job location

9:30 AM - Arrival at First Job
  ✓ Getting close (5 min away)
  ✓ Choose to notify client ("Send Both")
  ✓ SMS sent: "We're arriving soon!"
  ✓ Email sent: "We're on our way!"
  ✓ Get within 200m
  ✓ Auto check-in triggers
  ✓ Check-in time recorded: 9:30 AM
  ✓ GPS location recorded

9:30 AM - 9:45 AM - Work on Job
  ✓ Open photo camera
  ✓ Take "before" photo of lawn
  ✓ Photo captures GPS location
  ✓ Add caption: "Overgrown lawn"
  ✓ Work on lawn...
  ✓ Take "after" photo
  ✓ Add caption: "Clean cut, edges trimmed"
  ✓ Add notes: "Client satisfied with work"

9:45 AM - Complete Job
  ✓ Tap "Job Complete"
  ✓ Invoice generated automatically
  ✓ Shows $85 for lawn mowing
  ✓ Due date: Dec 28 (net-30)
  ✓ 2 photos attached
  ✓ Can adjust amount if needed
  ✓ Choose delivery method
  ✓ Click "Send Both"
  ✓ SMS sent to client with payment link
  ✓ Email sent to client with photos

9:50 AM - Continue to Second Job
  ✓ Dashboard updates
  ✓ First job shows "COMPLETED" ✓
  ✓ Shows daily revenue so far: $85
  ✓ Next job highlighted
  ✓ Navigate to job 2

10:15 AM - Client Payment Received
  ✓ Owner sees notification: "Payment received!"
  ✓ Job 1 status changes to "PAID"
  ✓ Daily totals update
  ✓ Paid amount: $85

12:00 PM - End of Day
  ✓ All 3 jobs completed
  ✓ Daily summary shows:
    - Total jobs: 3
    - Total revenue: $285
    - Paid today: $85
    - Pending payment: $200 (due Dec 28)
  ✓ Owner can see unpaid invoices
  ✓ All photos saved in gallery
```

---

## Part 8: Bug Reporting Template

When you find issues, document them like this:

```
Bug Title: [Brief description]

Steps to Reproduce:
1. Step 1
2. Step 2
3. Step 3

Expected Result:
What should happen

Actual Result:
What actually happened

Screenshots/Video:
[Attach]

Device:
- Device: Android/iPhone/Desktop
- Browser: Chrome/Safari/etc
- OS: Android 13/iOS 16/etc

Severity:
- Critical (app crashes)
- High (feature broken)
- Medium (feature partially broken)
- Low (minor UI issue)
```

---

## Part 9: Accessibility Testing

### **Mobile Accessibility**

```
✓ Can navigate with keyboard only
✓ All buttons are 44px minimum (touch-friendly)
✓ All images have alt text
✓ Color contrast meets WCAG AA standard
✓ Form labels are associated with inputs
✓ Error messages are clear
✓ Focus indicator visible on all elements
```

### **Screen Reader Testing**

```
1. On Android: Enable TalkBack (Settings → Accessibility → TalkBack)
2. Navigate through app with screen reader
3. Verify:
   ✓ Button purposes are clear
   ✓ Form fields are labeled
   ✓ Images are described
   ✓ Errors are announced
```

---

## Part 10: Security Testing

### **Authentication**

```
✓ Invalid credentials show error
✓ Session expires after 15 minutes
✓ Logout clears all data
✓ Can't access app without login
✓ Token stored securely (HttpOnly cookie)
```

### **Data Protection**

```
✓ Photos are encrypted in transit (HTTPS)
✓ No credit card data stored locally
✓ API calls require valid token
✓ Can't access other owner's data
✓ Database queries use prepared statements
```

---

## Testing Tools Checklist

| Tool | Purpose | How to Use |
|------|---------|-----------|
| Chrome DevTools | Desktop testing | F12 in Chrome |
| Android Phone | Real device testing | Connect via USB or WiFi |
| Stripe Dashboard | Test payments | https://dashboard.stripe.com (test mode) |
| Network Throttling | Slow connection | DevTools → Network → Slow 3G |
| Service Workers | Offline testing | DevTools → Application |
| Lighthouse | Performance audit | DevTools → Lighthouse |
| WAVE | Accessibility audit | https://wave.webaim.org/ |

---

## Test Coverage Goals

```
Target: 80%+ of workflows tested

By Component:
✓ Authentication: 100% (critical)
✓ GPS/Location: 90% (needs real device)
✓ Photos: 95% (desktop + mobile)
✓ Payments: 85% (use Stripe test mode)
✓ Invoices: 95% (desktop testing)
✓ UI/UX: 100% (all screens)

By Test Type:
✓ Unit Tests: Core functions
✓ Integration Tests: API calls
✓ E2E Tests: Full workflows
✓ Performance Tests: Load times
✓ Security Tests: Auth & data
✓ Accessibility Tests: WCAG compliance
```

---

## Continuous Testing Strategy

```
After Each Build:
1. Run through "Day in the Life" scenario
2. Test on both Chrome and Android
3. Verify no console errors
4. Check Network tab for failed requests

Weekly:
1. Test all 9 screens thoroughly
2. Test on different devices/browsers
3. Performance check
4. Security check

Before Launch:
1. Full regression test (all features)
2. Real device testing (minimum 2 Android phones)
3. Payment test with real Stripe test account
4. Load testing (many jobs/photos)
5. Accessibility audit
```

