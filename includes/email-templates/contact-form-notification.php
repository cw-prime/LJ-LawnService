<div style="text-align: center; margin-bottom: 24px;">
    <h2 style="color: #2D5016; font-family: Arial, Helvetica, sans-serif; font-size: 24px; margin: 0 0 8px 0;">New Contact Form Submission</h2>
    <div style="background-color: #dc3545; color: white; display: inline-block; padding: 4px 12px; border-radius: 4px; font-family: Arial, Helvetica, sans-serif; font-size: 14px; font-weight: bold;">
        Respond within 24 hours
    </div>
</div>

<div class="card">
    <h3 style="color: #2D5016; font-family: Arial, Helvetica, sans-serif; font-size: 18px; margin: 0 0 16px 0;">Customer Information</h3>
    <table border="0" cellpadding="0" cellspacing="0" width="100%" style="font-family: Arial, Helvetica, sans-serif; font-size: 16px;">
        <tr>
            <td style="padding: 8px 0; border-bottom: 1px solid #e9ecef; width: 140px;"><strong>Name:</strong></td>
            <td style="padding: 8px 0; border-bottom: 1px solid #e9ecef;">{{customer_name}}</td>
        </tr>
        <tr>
            <td style="padding: 8px 0; border-bottom: 1px solid #e9ecef;"><strong>Email:</strong></td>
            <td style="padding: 8px 0; border-bottom: 1px solid #e9ecef;"><a href="mailto:{{customer_email}}" style="color: #2D5016; text-decoration: underline;">{{customer_email}}</a></td>
        </tr>
        <tr>
            <td style="padding: 8px 0; border-bottom: 1px solid #e9ecef;"><strong>Phone:</strong></td>
            <td style="padding: 8px 0; border-bottom: 1px solid #e9ecef;"><a href="tel:{{customer_phone}}" style="color: #2D5016; text-decoration: underline;">{{customer_phone}}</a></td>
        </tr>
        <tr>
            <td style="padding: 8px 0;"><strong>Submitted:</strong></td>
            <td style="padding: 8px 0;">{{submission_date}}</td>
        </tr>
    </table>
</div>

<div class="card">
    <h3 style="color: #2D5016; font-family: Arial, Helvetica, sans-serif; font-size: 18px; margin: 0 0 16px 0;">Service Request Details</h3>
    <table border="0" cellpadding="0" cellspacing="0" width="100%" style="font-family: Arial, Helvetica, sans-serif; font-size: 16px;">
        <tr>
            <td style="padding: 8px 0; border-bottom: 1px solid #e9ecef; width: 140px;"><strong>Service Type:</strong></td>
            <td style="padding: 8px 0; border-bottom: 1px solid #e9ecef;">{{service_interested}}</td>
        </tr>
        <tr>
            <td style="padding: 8px 0; border-bottom: 1px solid #e9ecef;"><strong>Property Size:</strong></td>
            <td style="padding: 8px 0; border-bottom: 1px solid #e9ecef;">{{property_size}}</td>
        </tr>
        <tr>
            <td style="padding: 8px 0; border-bottom: 1px solid #e9ecef;"><strong>Service Address:</strong></td>
            <td style="padding: 8px 0; border-bottom: 1px solid #e9ecef;">{{service_address}}</td>
        </tr>
        <tr>
            <td style="padding: 8px 0; vertical-align: top;"><strong>Message:</strong></td>
            <td style="padding: 8px 0;">
                <div style="background-color: #f8f9fa; border: 1px solid #e9ecef; border-radius: 4px; padding: 12px; font-style: italic;">
                    "{{message}}"
                </div>
            </td>
        </tr>
    </table>
</div>

<div style="text-align: center; margin: 32px 0;">
    <table border="0" cellpadding="0" cellspacing="0" width="100%">
        <tr>
            <td style="padding: 8px; text-align: center; width: 50%;">
                <a href="tel:{{customer_phone}}" style="display: inline-block; background-color: #28a745; color: #ffffff; padding: 12px 16px; text-decoration: none; border-radius: 8px; font-weight: bold; font-family: Arial, Helvetica, sans-serif; font-size: 14px;">
                    Call Customer
                </a>
            </td>
            <td style="padding: 8px; text-align: center; width: 50%;">
                <a href="mailto:{{customer_email}}" style="display: inline-block; background-color: #007bff; color: #ffffff; padding: 12px 16px; text-decoration: none; border-radius: 8px; font-weight: bold; font-family: Arial, Helvetica, sans-serif; font-size: 14px;">
                    Reply via Email
                </a>
            </td>
        </tr>
    </table>
</div>

<div style="background-color: #f8f9fa; border-left: 4px solid #6c757d; padding: 16px; margin: 24px 0; border-radius: 4px;">
    <p style="font-family: Arial, Helvetica, sans-serif; font-size: 14px; line-height: 1.6; color: #6c757d; margin: 0;">
        <strong>This is an automated notification from your website contact form.</strong><br>
        Customer IP Address: {{customer_ip}}<br>
        Do not reply to this email - use the customer's contact information above.
    </p>
</div>