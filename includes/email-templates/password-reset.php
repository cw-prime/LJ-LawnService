<div style="text-align: center; margin-bottom: 24px;">
    <h2 style="color: #2D5016; font-family: Arial, Helvetica, sans-serif; font-size: 24px; margin: 0 0 8px 0;">Password Reset Request</h2>
    <p style="color: #666666; font-family: Arial, Helvetica, sans-serif; font-size: 16px; margin: 0;">Secure link to reset your password</p>
</div>

<p style="font-family: Arial, Helvetica, sans-serif; font-size: 16px; line-height: 1.6; color: #333333; margin: 0 0 16px 0;">
    Hi {{user_first_name}},
</p>

<p style="font-family: Arial, Helvetica, sans-serif; font-size: 16px; line-height: 1.6; color: #333333; margin: 0 0 24px 0;">
    We received a request to reset your password for your Lawrence Jackson Lawn Service account ({{user_email}}).
</p>

<div style="text-align: center; margin: 32px 0;">
    <a href="{{reset_url}}" class="button" style="display: inline-block; background-color: #2D5016; color: #ffffff; padding: 16px 32px; text-decoration: none; border-radius: 8px; font-weight: bold; font-size: 18px;">
        Reset Your Password
    </a>
</div>

<div style="background-color: #fff3cd; border-left: 4px solid #ffc107; padding: 16px; margin: 32px 0; border-radius: 4px;">
    <h4 style="color: #856404; font-family: Arial, Helvetica, sans-serif; font-size: 16px; margin: 0 0 8px 0;">⚠️ Important Security Information</h4>
    <ul style="font-family: Arial, Helvetica, sans-serif; font-size: 14px; line-height: 1.6; color: #856404; padding-left: 20px; margin: 0;">
        <li style="margin-bottom: 8px;">This link will expire in <strong>{{expiration_time}}</strong></li>
        <li style="margin-bottom: 8px;">If you didn't request this password reset, please ignore this email</li>
        <li style="margin-bottom: 8px;">For security, this link can only be used once</li>
        <li>If you have concerns, contact us immediately</li>
    </ul>
</div>

<div class="card">
    <h3 style="color: #2D5016; font-family: Arial, Helvetica, sans-serif; font-size: 18px; margin: 0 0 16px 0;">Link Not Working?</h3>
    <p style="font-family: Arial, Helvetica, sans-serif; font-size: 16px; line-height: 1.6; color: #333333; margin: 0 0 16px 0;">
        If the button above doesn't work, copy and paste this link into your browser:
    </p>
    <div style="background-color: #f8f9fa; border: 1px solid #e9ecef; border-radius: 4px; padding: 12px; word-break: break-all; font-family: monospace; font-size: 14px;">
        {{reset_url}}
    </div>
</div>

<div class="card">
    <h3 style="color: #2D5016; font-family: Arial, Helvetica, sans-serif; font-size: 18px; margin: 0 0 16px 0;">Security Tips</h3>
    <ul style="font-family: Arial, Helvetica, sans-serif; font-size: 16px; line-height: 1.6; color: #333333; padding-left: 20px; margin: 0;">
        <li style="margin-bottom: 8px;"><strong>Never share your password</strong> with anyone</li>
        <li style="margin-bottom: 8px;"><strong>Use a strong password</strong> with letters, numbers, and symbols</li>
        <li style="margin-bottom: 8px;"><strong>Don't reuse passwords</strong> across different websites</li>
        <li><strong>We will never ask</strong> for your password via email or phone</li>
    </ul>
</div>

<div style="text-align: center; margin: 24px 0;">
    <p style="font-family: Arial, Helvetica, sans-serif; font-size: 16px; line-height: 1.6; color: #333333; margin: 0;">
        Need help? Contact us at <a href="tel:{{business_phone}}" style="color: #2D5016; text-decoration: underline; font-weight: bold;">{{business_phone}}</a>
    </p>
</div>

<div style="background-color: #f8f9fa; border-left: 4px solid #6c757d; padding: 16px; margin: 24px 0; border-radius: 4px;">
    <p style="font-family: Arial, Helvetica, sans-serif; font-size: 14px; line-height: 1.6; color: #6c757d; margin: 0;">
        <strong>You're receiving this email because a password reset was requested for your account.</strong><br>
        If you didn't make this request, your account is still secure and no action is needed.
    </p>
</div>