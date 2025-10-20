<div style="text-align: center; margin-bottom: 24px;">
    <h2 style="color: #2D5016; font-family: Arial, Helvetica, sans-serif; font-size: 24px; margin: 0 0 8px 0;">Appointment Confirmation</h2>
    <p style="color: #666666; font-family: Arial, Helvetica, sans-serif; font-size: 16px; margin: 0;">Thank you for choosing us!</p>
</div>

<p style="font-family: Arial, Helvetica, sans-serif; font-size: 16px; line-height: 1.6; color: #333333; margin: 0 0 16px 0;">
    Hi {{client_first_name}},
</p>

<p style="font-family: Arial, Helvetica, sans-serif; font-size: 16px; line-height: 1.6; color: #333333; margin: 0 0 24px 0;">
    Thank you for booking with Lawrence Jackson Lawn Service. We've received your appointment request and will confirm within 24 hours.
</p>

<div class="card">
    <h3 style="color: #2D5016; font-family: Arial, Helvetica, sans-serif; font-size: 18px; margin: 0 0 16px 0;">Appointment Details</h3>
    <table border="0" cellpadding="0" cellspacing="0" width="100%" style="font-family: Arial, Helvetica, sans-serif; font-size: 16px;">
        <tr>
            <td style="padding: 8px 0; border-bottom: 1px solid #e9ecef; width: 140px;"><strong>Confirmation #:</strong></td>
            <td style="padding: 8px 0; border-bottom: 1px solid #e9ecef;"><span class="highlight">{{confirmation_number}}</span></td>
        </tr>
        <tr>
            <td style="padding: 8px 0; border-bottom: 1px solid #e9ecef;"><strong>Service:</strong></td>
            <td style="padding: 8px 0; border-bottom: 1px solid #e9ecef;">{{service_name}}</td>
        </tr>
        <tr>
            <td style="padding: 8px 0; border-bottom: 1px solid #e9ecef;"><strong>Date:</strong></td>
            <td style="padding: 8px 0; border-bottom: 1px solid #e9ecef;">{{appointment_date}}</td>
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
            <td style="padding: 8px 0;"><strong>Estimated Cost:</strong></td>
            <td style="padding: 8px 0;">{{estimated_cost}}</td>
        </tr>
    </table>
</div>

<div style="background-color: #fff3cd; border-left: 4px solid #ffc107; padding: 16px; margin: 24px 0; border-radius: 4px;">
    <p style="font-family: Arial, Helvetica, sans-serif; font-size: 16px; line-height: 1.6; color: #856404; margin: 0;">
        <strong>Status:</strong> Pending Confirmation<br>
        <small>We'll review your request and contact you within 24 hours to confirm your appointment.</small>
    </p>
</div>

<h3 style="color: #2D5016; font-family: Arial, Helvetica, sans-serif; font-size: 18px; margin: 24px 0 16px 0;">What Happens Next</h3>
<ol style="font-family: Arial, Helvetica, sans-serif; font-size: 16px; line-height: 1.6; color: #333333; padding-left: 20px; margin: 0 0 24px 0;">
    <li style="margin-bottom: 8px;">We'll review your request and property details</li>
    <li style="margin-bottom: 8px;">We'll call you within 24 hours to confirm the appointment</li>
    <li>We'll arrive on the scheduled date ready to transform your lawn</li>
</ol>

<h3 style="color: #2D5016; font-family: Arial, Helvetica, sans-serif; font-size: 18px; margin: 24px 0 16px 0;">Important Information</h3>
<ul style="font-family: Arial, Helvetica, sans-serif; font-size: 16px; line-height: 1.6; color: #333333; padding-left: 20px; margin: 0 0 24px 0;">
    <li style="margin-bottom: 8px;"><strong>Cancellation:</strong> Need to reschedule? Contact us at least 24 hours in advance.</li>
    <li style="margin-bottom: 8px;"><strong>Preparation:</strong> No need to be home during service. We'll text you when we arrive and when we're finished.</li>
    <li><strong>Payment:</strong> Payment is due upon completion. We accept cash, check, credit card, and Venmo.</li>
</ul>

<div style="text-align: center; margin: 32px 0;">
    <a href="tel:{{business_phone}}" class="button" style="display: inline-block; background-color: #2D5016; color: #ffffff; padding: 12px 24px; text-decoration: none; border-radius: 8px; font-weight: bold;">
        Call Us: {{business_phone}}
    </a>
</div>

<div style="text-align: center; margin: 24px 0;">
    <p style="font-family: Arial, Helvetica, sans-serif; font-size: 16px; line-height: 1.6; color: #333333; margin: 0;">
        Questions? We're here to help!<br>
        Email us at <a href="mailto:{{business_email}}" style="color: #2D5016; text-decoration: underline;">{{business_email}}</a>
    </p>
</div>