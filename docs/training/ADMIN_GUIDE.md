# Lawrence Jackson Lawn Service - Admin Guide

## Complete Guide to Managing Your Business Website

**Version:** 1.0  
**Date:** October 2025  
**For:** Lawrence Jackson  
**Contact:** Developer support information

---

## Table of Contents

1. [Getting Started](#section-1-getting-started)
2. [Admin Dashboard Overview](#section-2-admin-dashboard-overview)
3. [Managing Appointments](#section-3-managing-appointments)
4. [Managing Clients](#section-4-managing-clients)
5. [Managing Services](#section-5-managing-services)
6. [Viewing Reports](#section-6-viewing-reports)
7. [Business Settings](#section-7-business-settings)
8. [Common Tasks Quick Reference](#section-8-common-tasks-quick-reference)
9. [Troubleshooting](#section-9-troubleshooting)
10. [Support and Maintenance](#section-10-support-and-maintenance)

---

## Section 1: Getting Started

### Logging Into the Admin Panel:

**Step 1:** Open your web browser (Chrome, Safari, Firefox, or Edge)  
**Step 2:** Navigate to: https://yourdomain.com/admin  
**Step 3:** Enter your admin email address  
**Step 4:** Enter your admin password  
**Step 5:** Click "Login" button  
**Step 6:** You'll be redirected to the Admin Dashboard  

[Screenshot placeholder: Login page]

**Security Note:** Your session will timeout after 15 minutes of inactivity for security. You'll need to log in again.

**Tip:** Bookmark the admin URL for quick access

### Admin Panel Layout:

- **Sidebar Navigation:** Located on the left side (desktop) or hamburger menu (mobile)
- **Main Content Area:** Displays the current page content
- **Top Bar:** Shows your name and quick actions

**Navigation Menu Items:**
- **Dashboard:** Overview of today's schedule and statistics
- **Appointments:** Manage all appointments (calendar and list views)
- **Clients:** View and manage all clients
- **Services:** Add, edit, or remove services you offer
- **Reports:** View business analytics and revenue reports
- **Settings:** Configure business settings and admin users

[Screenshot placeholder: Admin panel layout with sidebar]

---

## Section 2: Admin Dashboard Overview

### What You'll See:

**Quick Statistics Cards:**
- **Today's Appointments:** Total scheduled for today, completed count, upcoming count
- **Pending Requests:** New bookings awaiting your confirmation
- **Total Clients:** Number of active clients in your system
- **Monthly Revenue:** Total revenue from completed services this month

**Today's Schedule:** Timeline view of all appointments scheduled for today

**Recent Activity:** Latest actions (new bookings, cancellations, registrations)

**Pending Actions:** Items requiring your attention (booking confirmations, unpaid invoices)

[Screenshot placeholder: Dashboard with stats and schedule]

### Understanding the Statistics:

- **Today's Appointments:** Shows how many jobs you have today. Click to see full schedule.
- **Pending Requests:** New bookings from clients that need your confirmation. Click to review and confirm.
- **Total Clients:** Your customer base. Growing number indicates business growth.
- **Monthly Revenue:** Money earned this month from completed services. Compare to previous months in Reports.

### Quick Actions:

- Click "Add Appointment" to manually schedule a service for a client
- Click any appointment in Today's Schedule to view details or update status
- Click "View All" on Pending Requests to review and confirm new bookings

---

## Section 3: Managing Appointments

### Viewing Appointments:

#### Calendar View:
- Shows all appointments in a monthly calendar grid
- Color-coded by status:
  - Yellow: Pending (awaiting your confirmation)
  - Blue: Confirmed (scheduled and confirmed)
  - Purple: In Progress (service currently being performed)
  - Green: Completed (service finished)
  - Red: Cancelled (appointment cancelled)
- Click any appointment to view details
- Use Previous/Next buttons to navigate months

[Screenshot placeholder: Calendar view with color-coded appointments]

#### List View:
- Shows all appointments in a table format
- Columns: Date/Time, Client Name, Service, Address, Status, Actions
- Click column headers to sort (e.g., sort by date, client name, status)
- Use filters to narrow down appointments:
  - Status filter: Show only pending, confirmed, completed, or cancelled
  - Service filter: Show only specific service types
  - Date range: Show appointments within specific dates
  - Search: Find appointments by client name or address

[Screenshot placeholder: List view with filters]

### Confirming New Bookings:

When a client books an appointment online, it appears as "Pending" status. Here's how to confirm:

1. Navigate to Appointments page (click "Appointments" in sidebar)
2. Filter by Status: "Pending" to see all new booking requests
3. Click "View" button on the appointment you want to confirm
4. Review appointment details:
   - Client name and contact information (phone, email)
   - Service requested (e.g., Lawn Mowing, Fertilization)
   - Property address and size
   - Requested date and time
   - Client's special instructions or notes
   - Estimated cost based on service and property size
5. Verify the date/time works for your schedule
6. If confirming:
   - Change Status dropdown to "Confirmed"
   - Add any internal notes in "Admin Notes" field (not visible to client)
   - Click "Save Changes" button
   - Client will receive email confirmation automatically
7. If need to reschedule:
   - Call client at the phone number shown
   - Discuss alternative date/time
   - Update appointment date/time in the system
   - Change status to "Confirmed"
8. If declining:
   - Change status to "Cancelled"
   - Add reason in Admin Notes (e.g., "Outside service area")
   - Call client to explain and offer alternatives

[Screenshot placeholder: Appointment detail modal with status dropdown]

### Updating Appointment Status:

#### Status Workflow:
- Pending → Confirmed: After you verify and confirm the booking
- Confirmed → In Progress: When you arrive and start the service (optional)
- In Progress → Completed: When service is finished
- Any Status → Cancelled: If appointment is cancelled

#### Marking Appointment as Completed:
1. Open appointment details (click appointment in calendar or list)
2. Change Status dropdown to "Completed"
3. Enter Actual Cost (may differ from estimated cost)
4. Add any service notes in Admin Notes (e.g., "Applied extra fertilizer to bare spots")
5. Click "Save Changes"
6. Appointment marked complete, client may receive completion notification
7. Revenue automatically added to monthly total

**Important:** Only mark as completed after service is finished and payment received

#### Cancelling Appointments:
1. Open appointment details
2. Change Status to "Cancelled"
3. Add cancellation reason in Admin Notes (e.g., "Client requested cancellation", "Weather delay")
4. Click "Save Changes"
5. Client will receive cancellation notification
6. Appointment removed from active schedule but kept in history

### Adding Manual Appointments:

If a client calls to book instead of using the website:

1. Click "Add New Appointment" button on Appointments page
2. Select Client: Choose from dropdown or create new client
3. Select Service: Choose service type from dropdown
4. Select Property: Choose client's property address
5. Select Date: Use date picker to choose service date
6. Select Time: Choose time slot (Morning, Afternoon, Evening)
7. Enter Estimated Cost: Based on service and property size
8. Add Notes: Any special instructions from client
9. Set Status: "Confirmed" (since you're booking directly)
10. Click "Create Appointment"
11. Appointment added to schedule

[Screenshot placeholder: Add appointment form]

---

## Section 4: Managing Clients

### Viewing All Clients:
- Navigate to Clients page (click "Clients" in sidebar)
- See list of all clients with:
  - Name, email, phone number
  - Total appointments (lifetime)
  - Total spent (lifetime revenue from this client)
  - Last service date
  - Status (Active, Inactive, Suspended)
- Use search box to find specific client by name, email, or phone
- Filter by status to see only active clients
- Sort by name, date added, total spent, or last service

[Screenshot placeholder: Client list with search and filters]

### Viewing Client Details:
1. Click "View Profile" button on any client
2. See complete client information:
   - Contact details (name, email, phone)
   - All properties (addresses they've added)
   - Complete appointment history
   - Total statistics (appointments, spending)
3. Use tabs to navigate:
   - Overview: Summary and contact info
   - Appointments: All appointments for this client
   - Properties: All property addresses
   - Notes: Your internal notes about this client

[Screenshot placeholder: Client detail page with tabs]

### Editing Client Information:
1. On client detail page, click "Edit Client" button
2. Update any information:
   - Name, email, phone number
   - Status (Active, Inactive, Suspended)
3. Click "Save Changes"
4. Changes saved and client updated

**Use Case:** Update phone number if client provides new contact info  
**Use Case:** Mark client as "Inactive" if they move away or stop using service

### Booking Appointment for Client:
1. On client detail page, click "Book Appointment" button
2. Follow same process as adding manual appointment (Section 3)
3. Client information pre-filled automatically
4. Select service, property, date, time
5. Create appointment

**Use Case:** Client calls to book, you create appointment on their behalf

---

## Section 5: Managing Services

### Viewing All Services:
- Navigate to Services page (click "Services" in sidebar)
- See table of all services you offer:
  - Service name (e.g., Lawn Mowing, Fertilization)
  - Description
  - Base price (starting price)
  - Duration (estimated time in minutes)
  - Active/Inactive status
  - Display order (order shown on website)
- Services can be reordered by dragging rows (desktop)

[Screenshot placeholder: Services list table]

### Adding New Service:
1. Click "Add New Service" button
2. Fill out service form:
   - Service Name: Descriptive name (e.g., "Spring Aeration")
   - Description: What's included in this service (shown on website)
   - Base Price: Starting price in dollars (e.g., 75.00)
   - Duration: Estimated time in minutes (e.g., 60)
   - Active: Check to make service available for booking
   - Display Order: Number determining order on website (1 = first, 2 = second, etc.)
3. Click "Save Service"
4. Service added and appears on website services page

**Use Case:** Adding seasonal service like "Fall Leaf Cleanup"

[Screenshot placeholder: Add service form]

### Editing Existing Service:
1. Click "Edit" button next to service in list
2. Update any information:
   - Change price (e.g., increase for inflation)
   - Update description (add more details)
   - Change duration estimate
   - Activate or deactivate service
3. Click "Update Service"
4. Changes saved and reflected on website immediately

**Use Case:** Updating prices at start of season  
**Use Case:** Deactivating winter services during summer

### Deactivating vs. Deleting Services:

#### Deactivate:
- Service hidden from website but kept in system
- Use when service is seasonal or temporarily unavailable
- Click toggle switch to deactivate
- Service no longer appears in booking form
- Existing appointments with this service are preserved

#### Delete:
- Permanently removes service from system
- Only possible if no appointments exist
- Click "Delete" button
- Confirm deletion
- If service has appointments, you'll see error: "Cannot delete service with existing appointments"
- Recommendation: Deactivate instead of deleting

### Reordering Services:
- Services appear on website in the order specified by Display Order number
- To change order:
  - Desktop: Drag and drop rows to reorder
  - Mobile: Edit each service and change Display Order number
- Lower numbers appear first (1 = first, 2 = second, etc.)
- Click "Save Order" after reordering

**Use Case:** Put most popular service first to increase bookings

---

## Section 6: Viewing Reports

### Accessing Reports:
- Navigate to Reports page (click "Reports" in sidebar)
- Select date range: Today, Last 7 Days, Last 30 Days, This Month, This Year, or Custom
- Click "Apply" to update reports

[Screenshot placeholder: Reports page with date range selector]

### Revenue Reports:
- **Total Revenue:** Sum of all completed services in date range
- **Revenue by Service:** See which services generate most income
  - Helps identify most profitable services
  - Consider promoting high-revenue services
- **Revenue Trend:** Line chart showing revenue over time
  - Identify seasonal patterns
  - Track business growth
- **Average Per Appointment:** Total revenue divided by appointment count
  - Track pricing effectiveness

### Appointment Statistics:
- **Appointments by Status:** How many pending, confirmed, completed, cancelled
  - High cancellation rate may indicate scheduling issues
- **Appointments by Service:** Which services are most popular
  - Consider adding capacity for popular services
- **Completion Rate:** Percentage of appointments completed vs. total
  - Target: 90%+ completion rate
  - Low rate may indicate scheduling or service issues

### Client Metrics:
- **New Clients:** How many new clients in date range
  - Track marketing effectiveness
- **Client Retention:** Percentage of clients with multiple appointments
  - High retention indicates customer satisfaction
- **Top Clients:** Clients who spend the most
  - Consider loyalty rewards or special offers

### Using Reports for Business Decisions:
- **Seasonal Planning:** Review revenue trends to identify busy/slow seasons
- **Service Optimization:** Focus on high-revenue, high-demand services
- **Pricing Strategy:** Adjust prices based on demand and completion rates
- **Marketing Focus:** Target services with low booking rates for promotion
- **Capacity Planning:** Hire help during peak seasons identified in reports

### Exporting Reports (Future Feature):
- Click "Export to PDF" to save report for records
- Click "Export to CSV" to open in Excel for further analysis
- Note: Export features to be added in future update

---

## Section 7: Business Settings

### Accessing Settings:
- Navigate to Settings page (click "Settings" in sidebar)
- Use tabs to navigate different settings categories

### Business Information Tab:
- View current business information:
  - Business name: Lawrence Jackson Lawn Service
  - Phone: 314-258-3229
  - Email: Your business email
  - Address: Your business address
- **Note:** To update business information, contact your developer (requires config file changes)
- Display business hours: Monday-Saturday 7am-7pm, Sunday Closed

### Admin Users Tab:
- View all admin users who can access the admin panel
- See last login date for each admin

#### Adding New Admin User:
1. Click "Add New Admin" button
2. Enter email, name, phone, and temporary password
3. Click "Create Admin"
4. New admin can log in with provided credentials
5. They should change password on first login

**Use Case:** Adding employee or assistant to help manage bookings  
**Security:** Only create admin accounts for trusted individuals

#### Deactivating Admin:
- Click "Deactivate" to prevent admin from logging in (doesn't delete account)

### Notification Settings Tab (Future Feature):
- Configure email notification preferences
- Choose which events trigger email alerts
- Currently shows "Coming Soon" - will be added in future update

---

## Section 8: Common Tasks Quick Reference

### Daily Tasks:

#### Morning Routine (5-10 minutes):
1. Log into admin panel
2. Check Dashboard for today's schedule
3. Review Pending Requests (new bookings)
4. Confirm or reschedule pending appointments
5. Note any special instructions from clients
6. Plan your route for the day

#### After Each Service (2-3 minutes):
1. Open appointment in admin panel (from Today's Schedule)
2. Change status to "Completed"
3. Enter actual cost (if different from estimate)
4. Add any service notes (e.g., "Applied extra weed control to back yard")
5. Click "Save Changes"
6. Move to next appointment

#### End of Day (5 minutes):
1. Verify all completed services marked as "Completed"
2. Review tomorrow's schedule
3. Check for any new pending requests
4. Respond to any client messages or contact form submissions

### Weekly Tasks:

#### Review Upcoming Week (10 minutes):
1. Navigate to Appointments → Calendar View
2. Review next 7 days of appointments
3. Confirm all appointments are confirmed (not pending)
4. Check for scheduling conflicts or gaps
5. Contact clients if any rescheduling needed

#### Review New Clients (5 minutes):
1. Navigate to Clients page
2. Filter by "New This Month"
3. Review new client information
4. Ensure all have complete contact details
5. Follow up with new clients after first service

### Monthly Tasks:

#### Review Monthly Performance (15-20 minutes):
1. Navigate to Reports page
2. Select date range: "This Month"
3. Review revenue reports:
   - Total revenue vs. last month
   - Revenue by service type
   - Top clients
4. Review appointment statistics:
   - Total appointments vs. last month
   - Completion rate
   - Cancellation rate
5. Review client metrics:
   - New clients this month
   - Client retention rate
6. Identify trends and plan for next month

#### Update Service Pricing (As Needed):
1. Navigate to Services page
2. Click "Edit" on service to update
3. Update Base Price
4. Click "Update Service"
5. New price applies to all future bookings

**Tip:** Update prices at start of season or annually

### Seasonal Tasks:

#### Spring Preparation:
- Activate spring services (Aeration, Fertilization)
- Update service descriptions for spring focus
- Review pricing for seasonal demand

#### Summer Preparation:
- Ensure mowing services prominent
- Activate pest control services
- Adjust scheduling for increased demand

#### Fall Preparation:
- Activate fall services (Leaf Cleanup, Overseeding)
- Deactivate summer-only services
- Prepare for end-of-season promotions

#### Winter Preparation:
- Deactivate most services (or all if not working in winter)
- Review year-end reports
- Plan for next year

---

## Section 9: Troubleshooting

### Common Issues and Solutions:

#### Issue: Can't Log Into Admin Panel
- **Solution 1:** Verify you're using correct email and password
- **Solution 2:** Try password reset: Click "Forgot Password" on login page
- **Solution 3:** Check if your account is active (contact developer if deactivated)
- **Solution 4:** Clear browser cache and cookies, try again
- **Solution 5:** Try different browser (Chrome, Firefox, Safari)

#### Issue: Session Timeout - Logged Out Automatically
- **Cause:** Admin sessions timeout after 15 minutes of inactivity for security
- **Solution:** Log in again
- **Prevention:** Keep admin panel tab active, refresh page periodically if working on other tasks
- **Tip:** Complete tasks within 15 minutes or save progress frequently

#### Issue: Can't Update Appointment Status
- **Solution 1:** Verify you're logged in as admin (not client)
- **Solution 2:** Check appointment status - cannot change from "Completed" to other statuses
- **Solution 3:** Refresh page and try again
- **Solution 4:** Check error message for specific issue
- **Solution 5:** Contact developer if issue persists

#### Issue: Can't Delete Service
- **Cause:** Services with existing appointments cannot be deleted (data integrity)
- **Solution:** Deactivate service instead of deleting
  - Click toggle to deactivate
  - Service hidden from website but appointments preserved
- **Alternative:** If you must delete, first cancel or complete all appointments with this service

#### Issue: Email Notifications Not Sending
- **Solution 1:** Check email settings in config (contact developer)
- **Solution 2:** Verify client email address is correct
- **Solution 3:** Check spam folder (emails may be filtered)
- **Solution 4:** Contact developer to check email logs
- **Workaround:** Call or text client directly to confirm appointments

#### Issue: Client Can't Book Appointment
- **Solution 1:** Verify service is active (not deactivated)
- **Solution 2:** Check if time slot is available (not double-booked)
- **Solution 3:** Ask client to try different browser or device
- **Solution 4:** Have client call you to book manually
- **Solution 5:** Contact developer if booking form has technical issue

#### Issue: Reports Showing Incorrect Data
- **Solution 1:** Verify date range selected correctly
- **Solution 2:** Check if appointments marked with correct status (completed vs. pending)
- **Solution 3:** Ensure actual cost entered for completed appointments
- **Solution 4:** Refresh page to reload data
- **Solution 5:** Contact developer if data appears incorrect

#### Issue: Website is Down or Not Loading
- **Solution 1:** Check your internet connection
- **Solution 2:** Try accessing from different device or network
- **Solution 3:** Check UptimeRobot email for downtime alerts
- **Solution 4:** Contact hosting provider (cPanel support)
- **Solution 5:** Contact developer for emergency support
- **Workaround:** Take bookings by phone until website restored

---

## Section 10: Support and Maintenance

### Getting Help:

#### Video Tutorial:
- **Admin Panel Walkthrough:** [Watch Video Tutorial](https://youtu.be/placeholder-video-id) (8:42 minutes)
  - Covers logging in, dashboard overview, managing appointments, clients, services, and reports
  - Includes closed captions and full transcript
  - Perfect for visual learners and quick refreshers

#### Developer Support:
- Email: [Developer email]
- Phone: [Developer phone]
- Hours: [Support hours]
- Response time: Within 24 hours for non-urgent, within 2 hours for urgent

#### Hosting Support:
- Provider: [Hosting provider name]
- Support: [Hosting support contact]
- cPanel access: [cPanel URL]
- Use for: Server issues, email problems, SSL certificate issues

#### Emergency Contacts:
- Website down: Contact hosting provider first, then developer
- Security issue: Contact developer immediately
- Email not working: Contact hosting provider
- Can't access admin panel: Contact developer

### Regular Maintenance:

#### What You Should Do:
- Daily: Check dashboard, confirm appointments, mark completed services
- Weekly: Review upcoming schedule, respond to contact form submissions
- Monthly: Review reports, update pricing if needed, check for software updates
- Quarterly: Review business performance, plan seasonal changes

#### What Developer Handles:
- Monthly: Security updates, backup verification, performance monitoring
- Quarterly: Security audit, database optimization, feature enhancements
- Annually: Comprehensive review, technology updates, major improvements

### Backup and Recovery:
- Automatic backups run daily (database) and weekly (full site)
- Backups stored securely outside website directory
- In case of data loss, contact developer to restore from backup
- Backup retention: 7 days (daily), 4 weeks (weekly), 6 months (monthly)

### Software Updates:
- Developer monitors for security updates
- Updates applied during maintenance windows
- You'll be notified of any major changes
- No action required from you for updates

### Performance Monitoring:
- UptimeRobot monitors website 24/7
- You'll receive email/SMS if website goes down
- Developer monitors performance metrics
- Contact developer if website seems slow

### Security Best Practices:
- Use strong, unique password for admin account (12+ characters)
- Don't share admin password with anyone
- Log out when finished using admin panel
- Don't access admin panel on public WiFi (use mobile data or secure network)
- Change password every 6 months
- Review audit log periodically for suspicious activity (contact developer)

### Tips for Success:
- Check admin panel daily, even if just for 5 minutes
- Respond to pending requests within 24 hours
- Keep client contact information up to date
- Mark services as completed promptly for accurate revenue tracking
- Review monthly reports to understand business trends
- Update service descriptions seasonally to stay relevant
- Encourage clients to book online (easier for you to manage)
- Use admin notes to track important client preferences

---

## Appendix A: Keyboard Shortcuts
- Tab: Navigate between fields in forms
- Enter: Submit forms or activate buttons
- Escape: Close modals or dropdowns
- Ctrl/Cmd + F: Search on page

## Appendix B: Status Definitions
- **Pending:** New booking awaiting your confirmation
- **Confirmed:** Appointment confirmed and scheduled
- **In Progress:** Service currently being performed (optional status)
- **Completed:** Service finished, payment received
- **Cancelled:** Appointment cancelled by you or client

## Appendix C: Glossary
- **Admin Panel:** The management area where you control your website
- **Client Portal:** Area where clients manage their accounts and bookings
- **CSRF Token:** Security feature (you don't need to worry about this)
- **Session Timeout:** Automatic logout after 15 minutes of inactivity
- **Audit Log:** Record of all actions taken in admin panel (for security)

---

This guide should be converted to PDF format with screenshots added for each placeholder, professional formatting with the business branding (green color scheme), and clear section breaks for easy navigation.
