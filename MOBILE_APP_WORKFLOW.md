# Mobile Field App Workflow - Owner Journey

## Overview
This document outlines the complete user workflow for the Lawrence Jackson Lawn Service mobile app. The owner uses this app throughout the day to manage jobs, take photos, and send invoices to clients.

---

## Part 1: Morning - Starting the Day

### Screen 1: App Launch & Login
```
┌─────────────────────────────┐
│    LJ Lawn Service Mobile   │
│                             │
│    [Email field]            │
│    Enter: lawrence@...      │
│                             │
│    [Password field]         │
│    Enter: ••••••••          │
│                             │
│    [Login Button]           │
│                             │
│    Remember me: ☑️          │
└─────────────────────────────┘

Notes:
- HTTPS enforced
- "Remember me" stores session (but not password)
- Auto-logout after 15 minutes of inactivity
```

---

### Screen 2: Today's Jobs Dashboard
```
┌─────────────────────────────┐
│  Today - Thursday, Nov 28   │
│  Lawrence Jackson            │
├─────────────────────────────┤
│                             │
│  📍 3 Jobs Scheduled        │
│                             │
│  💰 Estimated: $285        │
│  ✅ Completed: 0           │
│                             │
├─────────────────────────────┤
│ [MAP VIEW] [LIST VIEW]      │
├─────────────────────────────┤
│                             │
│ JOB 1 (Next)                │
│ ┌─────────────────────────┐ │
│ │ 📍 1247 Maple Street    │ │
│ │ Clayton, MO 63105       │ │
│ │                         │ │
│ │ Service: Lawn Mowing    │ │
│ │ Time: 9:00 AM           │ │
│ │ Est. Duration: 45 min   │ │
│ │ Amount: $85             │ │
│ │ Status: Not Started     │ │
│ │                         │ │
│ │ [✓ Check-In] [Directions]│ │
│ └─────────────────────────┘ │
│                             │
│ JOB 2                       │
│ ┌─────────────────────────┐ │
│ │ 📍 5432 Forest Lane     │ │
│ │ Webster Groves, MO      │ │
│ │                         │ │
│ │ Service: Fertilization  │ │
│ │ Time: 10:00 AM          │ │
│ │ Est. Duration: 30 min   │ │
│ │ Amount: $95             │ │
│ │ Status: Scheduled       │ │
│ │                         │ │
│ │ [→ View] [Directions]   │ │
│ └─────────────────────────┘ │
│                             │
│ JOB 3                       │
│ ┌─────────────────────────┐ │
│ │ 📍 900 Grant Avenue     │ │
│ │ St. Louis, MO 63104     │ │
│ │                         │ │
│ │ Service: Weed Control   │ │
│ │ Time: 11:30 AM          │ │
│ │ Est. Duration: 45 min   │ │
│ │ Amount: $105            │ │
│ │ Status: Scheduled       │ │
│ │                         │ │
│ │ [→ View] [Directions]   │ │
│ └─────────────────────────┘ │
│                             │
└─────────────────────────────┘

Interactions:
- Tap "Directions" → Opens Google Maps/Waze with address
- Tap "Check-In" → Moves to Screen 3
- Tap job card → Shows full details (client phone, special notes)
- Swipe to refresh → Gets latest from server
- [MAP VIEW] shows all 3 jobs as pins on map
```

---

## Part 2: Traveling to First Job

### Screen 3: Job Navigation
```
┌─────────────────────────────┐
│  1247 Maple Street, Clayton │
│  9:00 AM Appointment        │
├─────────────────────────────┤
│                             │
│  📍 Current Location        │
│  [Large Map View]           │
│  ↑ North                    │
│  🔴 Your location           │
│  🟡 Job location (5 mi)     │
│  ≈ 12 minutes away          │
│                             │
├─────────────────────────────┤
│  Service: Lawn Mowing       │
│  Client: John Smith         │
│  Phone: (314) 555-0123      │
│                             │
│  [📞 Call Client]           │
│  [💬 Send Message]          │
│                             │
├─────────────────────────────┤
│  Special Instructions:      │
│  "Avoid sprinkler area      │
│   near driveway"            │
│                             │
│  Payment Terms: Net-30      │
│  Est. Amount: $85           │
│                             │
│  [← Back] [✓ Arriving Soon] │
│                             │
└─────────────────────────────┘

Interactions:
- Map centers on owner (blue dot)
- Job location shown (yellow marker)
- Real-time distance/time calculation
- Tap "Call Client" → Initiates phone call
- Tap "Send Message" → SMS client
- Tap "Arriving Soon" → Move to Screen 3b
```

### Screen 3b: Arrival Notification Preference
```
┌─────────────────────────────┐
│  You're Getting Close       │
│  ~5 minutes away            │
├─────────────────────────────┤
│                             │
│  Should we notify the       │
│  client that you're         │
│  arriving?                  │
│                             │
│  Client: John Smith         │
│  Phone: (314) 555-0123      │
│  Email: john@email.com      │
│                             │
├─────────────────────────────┤
│  [✓ Yes, Text Now]          │
│                             │
│  [✓ Yes, Email Now]         │
│                             │
│  [✓ Send Both]              │
│                             │
│  [ ] Skip Notification      │
│                             │
├─────────────────────────────┤
│  Note: You'll auto check-in │
│  when you arrive within     │
│  200 meters of the address. │
│                             │
│  [← Back] [✓ Confirm]       │
│                             │
└─────────────────────────────┘

Interactions:
- Owner selects notification preference
- Can choose SMS, Email, Both, or None
- Shows what message client will receive
- Confirms auto check-in will happen on arrival
- Tap "Confirm" → Move to Screen 4
```

---

## Part 3: Arriving at Job - Check-In

### Screen 4: Auto Check-In (Proximity Detection)
```
┌─────────────────────────────┐
│  Arriving at Job...         │
├─────────────────────────────┤
│                             │
│  📍 1247 Maple Street       │
│  Clayton, MO 63105          │
│                             │
│  Distance: 150 meters away  │
│                             │
│  🔵 Auto Check-In Enabled   │
│                             │
│  When you arrive within     │
│  200 meters of the job      │
│  location, you'll           │
│  automatically check in.    │
│                             │
│  ⏰ Waiting...              │
│                             │
│  [← Cancel/Reschedule]      │
│                             │
└─────────────────────────────┘

Behind the scenes:
- App continuously monitors GPS proximity
- When owner arrives within ~200 meters of job address
- Automatic check-in triggers (no tap needed)
- Records check-in timestamp
- Captures GPS coordinates
- Updates status to "In Progress"
- Sends notification: "Checked in at 1247 Maple Street"

Why proximity detection?
- Owner's hands will be full/wearing gloves during work
- No need to manually check in when arriving
- Before/after: Before arrival, auto-checks in
- Reduces friction - one less tap needed
```

### Screen 4b: Auto Check-In Confirmation
```
┌─────────────────────────────┐
│  ✓ Checked In!              │
├─────────────────────────────┤
│                             │
│  1247 Maple Street          │
│  Check-In Time: 9:04 AM     │
│                             │
│  GPS: 38.6295°, -90.3265°  │
│  Accuracy: 8 meters         │
│                             │
│  Expected End: 9:49 AM      │
│  (45 min estimated)         │
│                             │
│  [📷 Take Photo]            │
│  [← Back]                   │
│                             │
└─────────────────────────────┘

Notification sent to owner:
"You've been checked in at
1247 Maple Street, Clayton.
Start when ready!"
```

---

## Part 4: During Job - Photo Capture

### Screen 5: Job In Progress
```
┌─────────────────────────────┐
│  In Progress                │
│  1247 Maple Street          │
├─────────────────────────────┤
│                             │
│  ⏱️ Elapsed: 18 minutes     │
│  Expected finish: 9:49 AM   │
│                             │
│  [📷 Take Photo]            │
│  [📷 Take Another Photo]    │
│  [📝 Add Notes]             │
│                             │
│  Photos Taken: 2            │
│  ┌─────────────────────────┐│
│  │ [Thumbnail 1]  [Thumb 2]││
│  │ "Before"       "After"  ││
│  └─────────────────────────┘│
│                             │
│  Notes:                     │
│  "Lawn had patches of      │
│   weeds, cleaned up        │
│   client's deck area too"   │
│                             │
│  [← Back] [✓ Job Complete]  │
│                             │
└─────────────────────────────┘

Interactions:
- Tap "Take Photo" → Opens camera
- Photos automatically geotag with GPS
- Can add captions to photos
- Can delete photos if mistakes
- Photos preview as thumbnails
- Notes field for job details/issues
```

### Screen 5b: Camera Capture
```
┌─────────────────────────────┐
│  [Full Camera View]         │
│                             │
│  📷 Live Camera Feed        │
│                             │
│  [Shutter Button 📷]        │
│  [✓ Use Photo]  [✗ Retake]  │
│                             │
│  Geotag: Automatic ✓        │
│  Timestamp: 9:22 AM ✓       │
│                             │
│  [← Back to Job]            │
│                             │
└─────────────────────────────┘

Notes:
- Native camera access
- Auto-saves with location/timestamp
- Quick retake if bad photo
- Shows geotag confirmation
```

---

## Part 5: Completing Job & Creating Invoice

### Screen 6: Job Complete - Generate Invoice
```
┌─────────────────────────────┐
│  ✓ Job Complete             │
│  1247 Maple Street          │
├─────────────────────────────┤
│                             │
│  Check-Out: 9:47 AM         │
│  Duration: 43 minutes       │
│  (vs. 45 min estimated)     │
│                             │
│  ✓ Photos Attached: 2       │
│  ✓ Notes Added              │
│                             │
├─────────────────────────────┤
│  INVOICE SUMMARY            │
│                             │
│  Client: John Smith         │
│  Service: Lawn Mowing       │
│  Amount: $85.00             │
│                             │
│  Payment Terms: Net-30      │
│  Due Date: Dec 28, 2025     │
│                             │
│  [Adjust Amount: $85.00]    │
│  [Add Notes/Discount]       │
│                             │
├─────────────────────────────┤
│  [← Back] [Send Invoice]    │
│                             │
└─────────────────────────────┘

Interactions:
- Shows automatic calculation
- Can adjust amount if issues discovered
- Can apply discount if needed
- Photos already attached
- Tap "Send Invoice" → Move to Screen 7
```

---

### Screen 7: Send Invoice via SMS or Email
```
┌─────────────────────────────┐
│  Send Invoice to Client     │
├─────────────────────────────┤
│                             │
│  Client: John Smith         │
│                             │
│  📱 Phone: (314) 555-0123   │
│  📧 Email: john@email.com   │
│                             │
├─────────────────────────────┤
│  Delivery Method:           │
│                             │
│  [📱 Send via SMS]          │
│  [📧 Send via Email]        │
│  [✓ Send Both]              │
│                             │
├─────────────────────────────┤
│  SMS PREVIEW:               │
│                             │
│  "Hi John,                  │
│                             │
│  Your lawn mowing is        │
│  complete!                  │
│                             │
│  Amount Due: $85.00         │
│  Due Date: Dec 28, 2025     │
│                             │
│  Pay now:                   │
│  [Stripe Payment Link]      │
│                             │
│  Thanks!                    │
│  Lawrence Jackson"          │
│                             │
├─────────────────────────────┤
│  EMAIL PREVIEW:             │
│                             │
│  Subject: "Your Lawn        │
│  Mowing is Complete!"       │
│                             │
│  Body:                      │
│  Hi John,                   │
│                             │
│  We just finished your      │
│  lawn mowing service at     │
│  1247 Maple Street.         │
│                             │
│  [2 photos embedded]        │
│  [Before/After gallery]     │
│                             │
│  Invoice Details:           │
│  Service: Lawn Mowing       │
│  Amount: $85.00             │
│  Due Date: Dec 28, 2025     │
│                             │
│  [Pay Now Button]           │
│  (Links to Stripe)          │
│                             │
│  Thanks for your business!  │
│  Lawrence Jackson           │
│                             │
├─────────────────────────────┤
│  [← Edit] [✓ Send Selected] │
│                             │
└─────────────────────────────┘

Behind the scenes:
- System generates Stripe Payment Link
- For SMS: Shortens URL for text message
- For Email: Full-resolution photos, HTML formatted
- Sets net-30 due date
- Stores SMS/Email record for tracking
- Can send via SMS only, Email only, or both

Why both options?
- SMS: Quick, immediate notification
- Email: Professional, shows photos nicely, archival record
- Owner chooses based on client preference
```

---

## Part 6: Payment Processing (Client View)

### Screen 7b: What Client Receives
```
SMS received by client:
━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━
Hi John,

Your lawn mowing is complete!

[Photo 1 thumbnail]
[Photo 2 thumbnail]

Amount Due: $85.00
Due Date: Dec 28, 2025

Pay now: https://pay.stripe.com/...
━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━

Client taps link → Redirected to Stripe
              ↓
    Stripe Payment Form
    ┌─────────────────────┐
    │ Pay $85.00 for      │
    │ Lawn Mowing         │
    │                     │
    │ [Card Number Field] │
    │ [Exp] [CVC]         │
    │                     │
    │ [Pay $85.00]        │
    └─────────────────────┘
              ↓
    Payment processed by Stripe
    (NOT your code - secure)
              ↓
    Webhook received by your server
    ↓
    Job status updated to "PAID"
    ↓
    Owner's app notifies:
    "Payment received for John Smith - $85.00"
```

---

## Part 7: Next Job & Dashboard Updates

### Screen 8: Back to Dashboard (Job Completed)
```
┌─────────────────────────────┐
│  Today - Thursday, Nov 28   │
│  Lawrence Jackson            │
├─────────────────────────────┤
│                             │
│  📍 2 Jobs Remaining        │
│  ✅ 1 Completed (+$85)      │
│                             │
│  💰 Today so far: $85       │
│  🟡 Pending: 2 jobs         │
│                             │
│  ⚠️  PAYMENT RECEIVED!      │
│     John Smith paid $85     │
│     at 9:48 AM              │
│                             │
├─────────────────────────────┤
│                             │
│ ✅ JOB 1 (COMPLETED)        │
│ ┌─────────────────────────┐ │
│ │ ✓ 1247 Maple Street    │ │
│ │ Lawn Mowing - $85      │ │
│ │ 9:04 AM - 9:47 AM      │ │
│ │ Status: PAID ✓         │ │
│ │                         │ │
│ │ [View Photos] [Details]│ │
│ └─────────────────────────┘ │
│                             │
│ JOB 2 (Next)                │
│ ┌─────────────────────────┐ │
│ │ 📍 5432 Forest Lane     │ │
│ │ Webster Groves, MO      │ │
│ │                         │ │
│ │ Service: Fertilization  │ │
│ │ Time: 10:00 AM          │ │
│ │ Est. Duration: 30 min   │ │
│ │ Amount: $95             │ │
│ │ Status: Not Started     │ │
│ │                         │ │
│ │ [✓ Check-In] [Directions]│ │
│ └─────────────────────────┘ │
│                             │
│ JOB 3                       │
│ ┌─────────────────────────┐ │
│ │ 📍 900 Grant Avenue     │ │
│ │ Amount: $105            │ │
│ │ Status: Scheduled       │ │
│ │                         │ │
│ │ [→ View] [Directions]   │ │
│ └─────────────────────────┘ │
│                             │
└─────────────────────────────┘

Updates:
- Completed job moves to top with checkmark
- Shows payment received notification
- Daily total updates ($85 + pending $200)
- Ready to check-in to next job
```

---

## Part 8: End of Day Summary

### Screen 9: Daily Report
```
┌─────────────────────────────┐
│  Today's Summary            │
│  Thursday, Nov 28, 2025     │
├─────────────────────────────┤
│                             │
│  JOBS COMPLETED             │
│  ✓ 3 of 3 jobs completed    │
│                             │
│  EARNINGS                   │
│  Completed: $285            │
│  Paid Today: $85 (1 job)    │
│  Pending Payment: $200      │
│  (Due dates: Dec 28, 2025)  │
│                             │
│  TIME                       │
│  Total Hours: 2h 14m        │
│  Actual vs Estimated: +3m   │
│                             │
├─────────────────────────────┤
│  JOB BREAKDOWN              │
│                             │
│  ✓ Lawn Mowing              │
│    Time: 43 min             │
│    Amount: $85              │
│    Status: PAID             │
│                             │
│  ✓ Fertilization            │
│    Time: 28 min             │
│    Amount: $95              │
│    Status: PENDING          │
│    Due: Dec 28              │
│                             │
│  ✓ Weed Control             │
│    Time: 45 min             │
│    Amount: $105             │
│    Status: PENDING          │
│    Due: Dec 28              │
│                             │
├─────────────────────────────┤
│  UNPAID INVOICES            │
│  2 pending ($200 total)     │
│  Oldest due: Dec 28, 2025   │
│                             │
│  [→ Send Reminders]         │
│                             │
├─────────────────────────────┤
│  [Share Report] [Print]     │
│  [← Back to Home]           │
│                             │
└─────────────────────────────┘
```

---

## Part 9: Later - Checking Payment Status

### Screen 10: Payment Tracking
```
┌─────────────────────────────┐
│  Unpaid Invoices            │
├─────────────────────────────┤
│                             │
│  2 Pending ($200 total)     │
│                             │
│  ┌─────────────────────────┐│
│  │ Jane Smith              ││
│  │ Fertilization - $95     ││
│  │ Job: 5432 Forest Lane   ││
│  │ Due: Dec 28, 2025       ││
│  │ Invoice Sent: 10:32 AM  ││
│  │ Status: No payment yet  ││
│  │                         ││
│  │ [📞 Call] [💬 SMS]      ││
│  │ [Send Reminder] [→]     ││
│  └─────────────────────────┘│
│                             │
│  ┌─────────────────────────┐│
│  │ Robert Johnson          ││
│  │ Weed Control - $105     ││
│  │ Job: 900 Grant Avenue   ││
│  │ Due: Dec 28, 2025       ││
│  │ Invoice Sent: 11:54 AM  ││
│  │ Status: No payment yet  ││
│  │                         ││
│  │ [📞 Call] [💬 SMS]      ││
│  │ [Send Reminder] [→]     ││
│  └─────────────────────────┘│
│                             │
│  [← Back]                   │
│                             │
└─────────────────────────────┘

Features:
- Shows pending invoices
- Quick contact buttons
- Send payment reminders
- Track invoice age
```

---

## Part 10: Payment Received Webhook

### Behind the Scenes: Payment Confirmation
```
Timeline:
─────────────────────────────────

11:54 AM - Invoice sent to Robert Johnson via SMS
          ↓
12:15 PM - Robert clicks payment link
          ↓
12:16 PM - Stripe processes $105 payment
          ↓
12:16 PM - Webhook sent to your server
          ↓
12:16 PM - Your server updates job status to PAID
          ↓
12:16 PM - Owner's app refreshes
          ↓
12:17 PM - Owner sees notification:
          "Payment received from Robert Johnson - $105.00"

Owner's Dashboard updates:
Before: Completed: $85 | Pending: $200
After:  Completed: $190 | Pending: $95
```

---

## Part 11: Photo Gallery & History

### Screen 11: View Completed Job Photos
```
┌─────────────────────────────┐
│  Job Photos                 │
│  1247 Maple Street (John S.)│
├─────────────────────────────┤
│                             │
│  Date: Nov 28, 2025         │
│  Service: Lawn Mowing       │
│  Amount: $85 (PAID)         │
│                             │
│  [Large Photo View]         │
│  ┌─────────────────────────┐│
│  │                         ││
│  │  [Full-size photo]      ││
│  │  "After - lawn looks    ││
│  │   great, edge trimmed"  ││
│  │                         ││
│  └─────────────────────────┘│
│                             │
│  < [Photo 2/2] >            │
│                             │
│  Caption: "After - lawn     │
│  looks great, edge trimmed" │
│                             │
│  Metadata:                  │
│  📍 38.6295, -90.3265       │
│  ⏰ 9:22 AM                 │
│  📷 Camera data             │
│                             │
│  [← Back to Job]            │
│                             │
└─────────────────────────────┘
```

---

## Summary of Key Screens

| Screen | Name | Purpose |
|--------|------|---------|
| 1 | Login | Owner authentication |
| 2 | Today's Dashboard | Overview of jobs for the day |
| 3 | Navigation | Route to job with real-time distance |
| 3b | Arrival Notification | Owner chooses if client gets arrival notification |
| 4 | Auto Check-In | Auto-detect arrival via GPS proximity (~200m) |
| 4b | Check-In Confirmation | Confirm arrival and ready to start |
| 5 | In Progress | Take photos, add notes, track time |
| 5b | Camera | Native photo capture with geotag |
| 6 | Job Complete | Generate invoice from job details |
| 7 | Send Invoice | Send via SMS and/or Email with Stripe link |
| 8 | Back to Dashboard | Show updated job status, next job |
| 9 | Daily Summary | End-of-day earnings and metrics |
| 10 | Unpaid Invoices | Track and follow up on pending payments |
| 11 | Photo Gallery | View completed job photos with metadata |

---

## Data Flow Summary

```
┌──────────────┐
│  Owner Login │
└──────┬───────┘
       │
       ▼
┌──────────────────────┐
│  Load Today's Jobs   │ (from existing appointment system)
│  (from database)     │
└──────┬───────────────┘
       │
       ▼
    JOB LOOP (repeat for each job)
       │
       ├─► Navigate to job
       │
       ├─► ~5 min before arrival:
       │   Owner chooses notification preference
       │   (SMS / Email / Both / None)
       │       │
       │       └─► If enabled: Send arrival message to client
       │
       ├─► Auto check-in on arrival (GPS + timestamp)
       │   (within ~200 meters)
       │
       ├─► Take photos (auto-geotag)
       │
       ├─► Add notes
       │
       ├─► Auto check-out (GPS + timestamp)
       │
       ├─► Create invoice (auto-calc from service)
       │
       ├─► Generate Stripe Payment Link
       │
       ├─► Send invoice SMS/Email to client
       │       │
       │       └─► Webhook: Stripe payment received?
       │           └─► Update job status to PAID
       │
       └─► Show next job

       ▼
   End of day → Daily summary
```

---

## Key Features by Screen

**Authentication & Security:**
- Login required for each session
- 15-minute auto-logout
- HTTPS enforced
- Session stored securely

**Real-Time Data:**
- GPS tracking (check-in/check-out)
- Live job status updates
- Payment confirmation via webhook
- Timestamp recording

**User Input:**
- Photo capture (native camera)
- Text notes field
- Amount adjustment field
- SMS preview and send

**Notifications:**
- Payment received alerts
- Job completion confirmation
- Daily summary

**Offline Capability:**
- Can load today's jobs once
- Can take photos offline (uploaded when internet returns)
- Maps can cache service area

---

## Potential Edge Cases Handled

1. **No internet during photo upload** → Queue for sync when online
2. **Photo taken outside service area** → Still allowed (owner can work anywhere)
3. **Client doesn't pay after SMS** → See unpaid invoices screen
4. **Want to adjust invoice amount** → Can edit before sending SMS
5. **Take multiple photos** → Show thumbnails, can delete wrong ones
6. **Client cancels appointment** → Job removed from daily list
7. **Technician arrives early/late** → Check-in still works, timestamps recorded
8. **Phone dies mid-job** → Photos saved locally, job status marked when check-out possible

---

## Next Steps for Implementation

After you review this workflow, we should clarify:

1. ✅ Does this workflow match how the owner actually works?
2. ✅ Are there steps missing or that don't make sense?
3. ✅ Does the photo + SMS + payment flow feel right?
4. ⚠️ Any adjustments needed before we start building?

