<div style="text-align: center; margin-bottom: 24px;">
    <h2 style="color: #2D5016; font-family: Arial, Helvetica, sans-serif; font-size: 24px; margin: 0 0 8px 0;">Appointment Reminder</h2>
    <p style="color: #666666; font-family: Arial, Helvetica, sans-serif; font-size: 16px; margin: 0;">Your lawn care service is scheduled for tomorrow</p>
</div>

<p style="font-family: Arial, Helvetica, sans-serif; font-size: 16px; line-height: 1.6; color: #333333; margin: 0 0 16px 0;">
    Hi {{client_first_name}},
</p>

<p style="font-family: Arial, Helvetica, sans-serif; font-size: 16px; line-height: 1.6; color: #333333; margin: 0 0 24px 0;">
    This is a friendly reminder that your lawn care service is scheduled for tomorrow.
</p>

<div class="card">
    <h3 style="color: #2D5016; font-family: Arial, Helvetica, sans-serif; font-size: 18px; margin: 0 0 16px 0;">Appointment Details</h3>
    <table border="0" cellpadding="0" cellspacing="0" width="100%" style="font-family: Arial, Helvetica, sans-serif; font-size: 16px;">
        <tr>
            <td style="padding: 8px 0; border-bottom: 1px solid #e9ecef; width: 140px;"><strong>Service:</strong></td>
            <td style="padding: 8px 0; border-bottom: 1px solid #e9ecef;">{{service_name}}</td>
        </tr>
        <tr>
            <td style="padding: 8px 0; border-bottom: 1px solid #e9ecef;"><strong>Date:</strong></td>
            <td style="padding: 8px 0; border-bottom: 1px solid #e9ecef;"><span class="highlight">{{appointment_date}}</span></td>
        </tr>
        <tr>
            <td style="padding: 8px 0; border-bottom: 1px solid #e9ecef;"><strong>Time:</strong></td>
            <td style="padding: 8px 0; border-bottom: 1px solid #e9ecef;">{{appointment_time}}</td>
        </tr>
        <tr>
            <td style="padding: 8px 0; border-bottom: 1px solid #e9ecef;"><strong>Location:</strong></td>
            <td style="padding: 8px 0; border-bottom: 1px solid #e9ecef;">{{property_address}}</td>
        </tr>
        <tr>
            <td style="padding: 8px 0;"><strong>Technician:</strong></td>
            <td style="padding: 8px 0;">{{technician_name}}</td>
        </tr>
    </table>
</div>

<div class="card">
    <h3 style="color: #2D5016; font-family: Arial, Helvetica, sans-serif; font-size: 18px; margin: 0 0 16px 0;">What to Expect</h3>
    <ul style="font-family: Arial, Helvetica, sans-serif; font-size: 16px; line-height: 1.6; color: #333333; padding-left: 20px; margin: 0;">
        <li style="margin-bottom: 8px;">We'll text you when we're on our way (approximately 30 minutes before arrival)</li>
        <li style="margin-bottom: 8px;">No need to be home during service</li>
        <li style="margin-bottom: 8px;">We'll text you again when service is complete</li>
        <li>Payment is due upon completion</li>
    </ul>
</div>

<div class="card">
    <h3 style="color: #2D5016; font-family: Arial, Helvetica, sans-serif; font-size: 18px; margin: 0 0 16px 0;">Need to Reschedule?</h3>
    <p style="font-family: Arial, Helvetica, sans-serif; font-size: 16px; line-height: 1.6; color: #333333; margin: 0 0 16px 0;">
        If you need to reschedule, please call us at <a href="tel:{{business_phone}}" style="color: #2D5016; text-decoration: underline; font-weight: bold;">{{business_phone}}</a> as soon as possible.
    </p>
    <div style="background-color: #fff3cd; border-left: 4px solid #ffc107; padding: 12px; margin: 16px 0; border-radius: 4px;">
        <p style="font-family: Arial, Helvetica, sans-serif; font-size: 14px; line-height: 1.6; color: #856404; margin: 0;">
            <strong>Note:</strong> We require 24-hour notice for rescheduling to avoid any cancellation fees.
        </p>
    </div>
</div>

<div class="card">
    <h3 style="color: #2D5016; font-family: Arial, Helvetica, sans-serif; font-size: 18px; margin: 0 0 16px 0;">Preparation Tips</h3>
    <ul style="font-family: Arial, Helvetica, sans-serif; font-size: 16px; line-height: 1.6; color: #333333; padding-left: 20px; margin: 0;">
        <li style="margin-bottom: 8px;">Please ensure gates are unlocked and pets are secured</li>
        <li style="margin-bottom: 8px;">Remove any obstacles from the lawn (toys, hoses, etc.)</li>
        <li>If you have specific instructions, reply to this email</li>
    </ul>
</div>

<div style="text-align: center; margin: 32px 0;">
    <a href="tel:{{business_phone}}" class="button" style="display: inline-block; background-color: #2D5016; color: #ffffff; padding: 12px 24px; text-decoration: none; border-radius: 8px; font-weight: bold;">
        Call Us: {{business_phone}}
    </a>
</div>

<div style="text-align: center; margin: 24px 0;">
    <p style="font-family: Arial, Helvetica, sans-serif; font-size: 16px; line-height: 1.6; color: #333333; margin: 0;">
        Questions? Call us at <a href="tel:{{business_phone}}" style="color: #2D5016; text-decoration: underline;">{{business_phone}}</a><br>
        We're available Monday-Saturday, 7am-7pm
    </p>
</div>

<div style="text-align: center; margin: 24px 0;">
    <p style="font-family: Arial, Helvetica, sans-serif; font-size: 18px; line-height: 1.6; color: #2D5016; margin: 0; font-style: italic;">
        Looking forward to serving you!
    </p>
</div>