# Lawrence Jackson Lawn Service - Frequently Asked Questions (FAQ)

**Version:** 1.0  
**Last Updated:** October 2025

---

## Table of Contents

1. [General Questions](#section-1-general-questions)
2. [Admin Panel Access and Login](#section-2-admin-panel-access-and-login)
3. [Managing Appointments](#section-3-managing-appointments)
4. [Managing Clients](#section-4-managing-clients)
5. [Managing Services](#section-5-managing-services)
6. [Email Notifications](#section-6-email-notifications)
7. [Reports and Analytics](#section-7-reports-and-analytics)
8. [Technical Issues](#section-8-technical-issues)
9. [Security and Privacy](#section-9-security-and-privacy)
10. [Billing and Payments (Future Feature)](#section-10-billing-and-payments-future-feature)

---

## Section 1: General Questions

**Q: What is the admin panel?**
A: The admin panel is your business management dashboard where you can view appointments, manage clients, update services, and track revenue. It's accessible only to you (and any admin users you create) at https://yourdomain.com/admin.

**Q: What is the client portal?**
A: The client portal is where your customers can log in to book appointments, view their service history, and manage their account information. It's separate from the admin panel and accessible at https://yourdomain.com/client.

**Q: How do I access the website?**
A: Your website has three main areas:
- Public website: https://yourdomain.com (anyone can view)
- Client portal: https://yourdomain.com/client (clients log in here)
- Admin panel: https://yourdomain.com/admin (you log in here)

**Q: What browsers are supported?**
A: The website works on all modern browsers: Chrome, Firefox, Safari, and Edge. It's also fully mobile-responsive and works on iPhones, Android phones, and tablets.

**Q: Can I access the admin panel on my phone?**
A: Yes! The admin panel is mobile-responsive. You can check appointments, confirm bookings, and update statuses from your phone. The sidebar menu collapses to a hamburger menu on mobile devices.

---

## Section 2: Admin Panel Access and Login

**Q: How do I log into the admin panel?**
A: Navigate to https://yourdomain.com/admin, enter your admin email and password, and click Login. You'll be redirected to the admin dashboard.

**Q: I forgot my admin password. How do I reset it?**
A: Click "Forgot Password" on the login page, enter your admin email, and you'll receive a password reset link via email. The link expires after 1 hour. Follow the link to set a new password.

**Q: Why do I keep getting logged out?**
A: Admin sessions timeout after 15 minutes of inactivity for security. This is shorter than client sessions (30 minutes) because admin access has more privileges. Keep the admin panel tab active or refresh periodically if working on other tasks.

**Q: Can I stay logged in longer?**
A: The 15-minute timeout is a security feature and cannot be extended. However, logging back in is quick - just enter your credentials again.

**Q: Can I have multiple admin users?**
A: Yes! Navigate to Settings → Admin Users tab and click "Add New Admin" to create additional admin accounts. This is useful if you have employees or assistants helping manage bookings.

**Q: How do I change my admin password?**
A: Currently, use the "Forgot Password" flow to reset your password. A profile management feature for admins will be added in a future update. Alternatively, contact your developer to update your password.

---

## Section 3: Managing Appointments

**Q: How do I see today's appointments?**
A: The admin dashboard shows Today's Schedule automatically when you log in. You can also navigate to Appointments → Calendar View and today's date will be highlighted.

**Q: What does "Pending" status mean?**
A: Pending means a client has submitted a booking request online, but you haven't confirmed it yet. You should review and confirm (or reschedule) pending appointments within 24 hours.

**Q: How do I confirm a pending appointment?**
A: Navigate to Appointments, filter by Status: Pending, click View on the appointment, change Status dropdown to "Confirmed", and click Save Changes. The client will receive an automatic email confirmation.

**Q: What if the requested time doesn't work for me?**
A: Call the client at the phone number shown in the appointment details, discuss an alternative time, then update the appointment date/time in the system and change status to Confirmed.

**Q: How do I mark a service as completed?**
A: Open the appointment details, change Status to "Completed", enter the Actual Cost (if different from estimate), add any service notes, and click Save Changes. This adds the revenue to your monthly total.

**Q: Can I cancel an appointment?**
A: Yes. Open the appointment details, change Status to "Cancelled", add a cancellation reason in Admin Notes (e.g., "Weather delay", "Client requested"), and click Save Changes. The client will be notified.

**Q: How do I add an appointment manually (phone booking)?**
A: Click "Add New Appointment" on the Appointments page, select the client (or create new client), choose service, property, date, and time, set status to "Confirmed", and click Create Appointment.

**Q: Can I see all appointments for a specific client?**
A: Yes. Navigate to Clients, find the client, click View Profile, and go to the Appointments tab. You'll see their complete appointment history.

**Q: What if I accidentally mark an appointment as completed?**
A: Contact your developer to revert the status. Completed appointments cannot be changed back to other statuses through the admin panel (data integrity protection).

**Q: How do I prevent double-booking?**
A: The system automatically checks availability when you create appointments. If a time slot is already booked, you'll see an error message. Always check the calendar before manually adding appointments.

---

## Section 4: Managing Clients

**Q: How do I find a specific client?**
A: Navigate to Clients page and use the search box. You can search by name, email, or phone number. The search is instant and filters the client list as you type.

**Q: How do I view a client's complete history?**
A: Click "View Profile" on any client in the Clients list. You'll see their contact information, all properties, complete appointment history, and total spending.

**Q: Can I edit client information?**
A: Yes. On the client detail page, click "Edit Client", update the information (name, email, phone, status), and click Save Changes. Use this if a client provides updated contact information.

**Q: What does client status mean (Active, Inactive, Suspended)?**
A:
- Active: Regular client, can book appointments
- Inactive: Former client (moved away, stopped service), cannot book
- Suspended: Temporarily blocked (e.g., payment issues), cannot book
Change status in the Edit Client form.

**Q: How do I add a new client manually?**
A: Clients typically register themselves on the website. If you need to add a client manually (e.g., phone customer), you can create an appointment and select "New Client" to add their information during the booking process.

**Q: Can I see which clients spend the most?**
A: Yes. Navigate to Reports page and scroll to "Top Clients" section. This shows clients ranked by total spending, helping you identify your best customers.

---

## Section 5: Managing Services

**Q: How do I add a new service?**
A: Navigate to Services page, click "Add New Service", fill out the form (name, description, base price, duration), check "Active" to make it bookable, and click Save Service. The service immediately appears on your website.

**Q: How do I change service pricing?**
A: Navigate to Services, click "Edit" on the service, update the Base Price field, and click Update Service. The new price applies to all future bookings immediately.

**Q: What's the difference between deactivating and deleting a service?**
A:
- Deactivate: Service hidden from website but kept in system. Use for seasonal services or temporarily unavailable services. Existing appointments preserved.
- Delete: Permanently removes service. Only possible if no appointments exist with this service. Not recommended.
Recommendation: Always deactivate instead of deleting.

**Q: How do I reorder services on the website?**
A: On the Services page, drag and drop rows to reorder (desktop), or edit each service and change the Display Order number. Lower numbers appear first (1 = first, 2 = second, etc.).

**Q: Can I offer seasonal services?**
A: Yes. Add seasonal services (e.g., "Fall Leaf Cleanup", "Spring Aeration") and activate them during the appropriate season. Deactivate when season ends. This keeps your service offerings relevant year-round.

---

## Section 6: Email Notifications

**Q: Do clients receive email confirmations?**
A: Yes. When you confirm an appointment (change status from Pending to Confirmed), the client automatically receives an email confirmation with appointment details.

**Q: What emails are sent automatically?**
A:
- Appointment confirmation: When you confirm a booking
- Contact form auto-reply: When someone submits the contact form
- Password reset: When client requests password reset
- Future: Appointment reminders 24 hours before service (to be implemented)

**Q: What if a client doesn't receive the confirmation email?**
A: Ask them to check their spam folder. If still not found, verify their email address is correct in the client details. You can also call or text them to confirm. Contact your developer if email sending issues persist.

**Q: Can I send custom emails to clients?**
A: Currently, automatic emails are sent for specific events (confirmations, etc.). For custom emails, use your regular email client and send to the client's email address shown in their profile. A custom email feature may be added in future updates.

**Q: How do I know if an email was sent?**
A: All email sending is logged in the system. Contact your developer to check email logs if you need to verify whether an email was sent successfully.

---

## Section 7: Reports and Analytics

**Q: How do I see my monthly revenue?**
A: The admin dashboard shows Monthly Revenue in the statistics cards. For detailed breakdown, navigate to Reports page, select date range "This Month", and view the revenue reports.

**Q: How do I see which services are most profitable?**
A: Navigate to Reports page and view the "Revenue by Service" section. This shows total revenue and appointment count for each service type, helping you identify your most profitable services.

**Q: Can I compare this month to last month?**
A: Yes. On the Reports page, select "This Month" to see current month data. Then select "Last Month" to compare. The system shows percentage change for key metrics. You can also select custom date ranges for specific comparisons.

**Q: How do I export reports?**
A: Report export functionality (PDF, CSV) will be added in a future update. Currently, you can take screenshots of reports for your records or contact your developer to export data from the database.

**Q: What is completion rate?**
A: Completion rate is the percentage of appointments that were completed vs. total appointments (including cancelled). A high completion rate (90%+) indicates good scheduling and customer satisfaction. Low completion rate may indicate scheduling issues or customer dissatisfaction.

---

## Section 8: Technical Issues

**Q: The website is loading slowly. What should I do?**
A: First, check your internet connection. If other websites load fine, contact your developer. They can check server performance and optimize if needed. The website is monitored 24/7, so your developer may already be aware of issues.

**Q: I see an error message. What does it mean?**
A: Common error messages:
- "Invalid CSRF token": Your session expired. Refresh the page and try again.
- "This time slot is unavailable": Someone else booked this time. Choose a different time.
- "Cannot delete service with appointments": Deactivate the service instead of deleting.
For other errors, take a screenshot and contact your developer.

**Q: The website is down. What should I do?**
A: Check if you received an email or SMS alert from UptimeRobot (uptime monitoring service). Try accessing from a different device or network to rule out local issues. If website is truly down, contact your hosting provider first (cPanel support), then your developer. Take phone bookings until website is restored.

**Q: I can't upload photos. What's wrong?**
A: Verify the photo is in a supported format (JPEG, PNG, WebP) and under 5MB in size. Try a different photo. If issue persists, contact your developer. Workaround: Email photos to your developer to upload manually.

**Q: Changes I make aren't showing on the website. Why?**
A: Your browser may be showing a cached (old) version. Try:
1. Hard refresh: Ctrl+F5 (Windows) or Cmd+Shift+R (Mac)
2. Clear browser cache: Settings → Privacy → Clear browsing data
3. Try in incognito/private browsing mode
4. Try a different browser
If changes still don't appear, contact your developer.

---

## Section 9: Security and Privacy

**Q: Is my admin panel secure?**
A: Yes. The admin panel uses industry-standard security measures:
- HTTPS encryption (SSL certificate)
- Password hashing (bcrypt)
- Session timeout (15 minutes)
- CSRF protection on all forms
- Rate limiting on login attempts (5 max)
- Audit logging of all admin actions
- Regular security updates

**Q: How do I keep my account secure?**
A:
- Use a strong, unique password (12+ characters, mix of letters, numbers, symbols)
- Don't share your password with anyone
- Log out when finished using admin panel
- Don't access admin panel on public WiFi (use mobile data or secure network)
- Change password every 6 months
- Don't write password down or store in unsecured location

**Q: Can I see who accessed the admin panel?**
A: Yes. All admin actions are logged to an audit log. Contact your developer to review the audit log if you suspect unauthorized access.

**Q: What client information is stored?**
A: The system stores:
- Contact information: Name, email, phone
- Property addresses and details
- Appointment history and service notes
- Payment information (future feature)
All data is stored securely and only accessible to you and the client who owns it.

**Q: Is client data backed up?**
A: Yes. Automatic backups run daily (database) and weekly (full site). Backups are stored securely and retained for 7 days (daily), 4 weeks (weekly), and 6 months (monthly). In case of data loss, your developer can restore from backup.

**Q: How do I comply with privacy regulations?**
A: The website includes basic privacy protections. For full GDPR/CCPA compliance, you should:
- Add a privacy policy page (contact developer)
- Obtain client consent for data collection
- Provide data export/deletion options (contact developer)
- Consult with a legal professional for specific requirements

---

## Section 10: Billing and Payments (Future Feature)

**Q: Can clients pay online?**
A: Online payment functionality will be added in a future update. Currently, clients pay upon service completion via cash, check, credit card (in person), or Venmo.

**Q: How do I track payments?**
A: When marking an appointment as Completed, enter the Actual Cost. This tracks revenue in your monthly reports. For detailed payment tracking, consider using separate accounting software (QuickBooks, FreshBooks) or contact your developer about adding payment features.

**Q: Can I send invoices to clients?**
A: Invoice generation will be added in a future update. Currently, you can provide paper invoices or use separate invoicing software. Contact your developer if you need this feature prioritized.

---

## Additional Questions:

**Q: How do I update my business hours?**
A: Business hours are currently displayed on the website but not editable through the admin panel. Contact your developer to update business hours (requires config file changes).

**Q: How do I add a new admin user (employee)?**
A: Navigate to Settings → Admin Users tab, click "Add New Admin", enter their email, name, phone, and temporary password, and click Create Admin. They can log in and should change their password immediately.

**Q: Can I customize the website design or colors?**
A: The website design follows your brand colors (green color scheme). For design changes, contact your developer. Minor changes (text updates, photo replacements) can be done easily. Major redesigns require more work.

**Q: How do I add photos to the website?**
A: Contact your developer to replace stock photos with your actual job photos. Provide high-quality photos (before/after shots, team photos, equipment photos) and your developer will optimize and upload them.

**Q: Can I add a blog or news section?**
A: A blog feature can be added in a future update. This is great for SEO and sharing lawn care tips. Contact your developer if you're interested in adding a blog.

**Q: How do I handle customer complaints or issues?**
A: Use the Admin Notes field in appointment details to document any issues. For serious complaints, consider adding a note in the client's profile Notes tab. This helps track customer satisfaction and service quality.

**Q: What if I need a feature that doesn't exist?**
A: Contact your developer with your feature request. Common requests include: online payments, invoice generation, recurring appointments, SMS notifications, and customer reviews. Your developer can provide a timeline and cost estimate.

**Q: How often should I check the admin panel?**
A: Recommended schedule:
- Daily: Check dashboard for new bookings and today's schedule (5-10 minutes)
- After each service: Mark appointment as completed (2-3 minutes)
- Weekly: Review upcoming schedule (10 minutes)
- Monthly: Review reports and performance (15-20 minutes)

**Q: What if I'm going on vacation?**
A: Options:
1. Create an admin account for a trusted employee to manage bookings
2. Deactivate all services temporarily (clients can't book)
3. Add a notice on the website (contact developer)
4. Set up auto-reply email explaining you're away (contact developer)
5. Check admin panel remotely from your phone if possible

---

## Troubleshooting Quick Reference:

### Problem: Can't log in
- Check email and password are correct
- Try password reset
- Clear browser cache
- Try different browser
- Contact developer if issue persists

### Problem: Session timeout
- Normal behavior after 15 minutes
- Log in again
- Keep admin panel tab active

### Problem: Can't update appointment
- Verify you're logged in as admin
- Check appointment status (can't change from Completed)
- Refresh page and try again
- Contact developer if issue persists

### Problem: Email not sending
- Verify client email address is correct
- Ask client to check spam folder
- Contact developer to check email logs
- Call client directly as workaround

### Problem: Website down
- Check internet connection
- Try from different device/network
- Check for UptimeRobot alert email
- Contact hosting provider
- Contact developer
- Take phone bookings until restored

---

## Support Contact Information:

### Developer Support:
- Name: [Developer name]
- Email: [Developer email]
- Phone: [Developer phone]
- Hours: [Support hours]
- Response time: 24 hours (non-urgent), 2 hours (urgent)

### Hosting Support:
- Provider: [Hosting provider]
- Support: [Hosting support contact]
- cPanel: [cPanel URL]
- Use for: Server issues, email problems, SSL certificate

### Emergency Contacts:
- Website down: Hosting provider, then developer
- Security issue: Developer immediately
- Email not working: Hosting provider

This FAQ should be formatted as a PDF with clear sections, numbered questions, and easy-to-scan answers. Include a search function in the PDF (built-in to PDF format) for quick reference.
