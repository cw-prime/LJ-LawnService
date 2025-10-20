<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title><?= $email_title ?></title>
    <style>
        /* Email client compatible styles - inline only */
        body, table, td, a { -webkit-text-size-adjust: 100%; -ms-text-size-adjust: 100%; }
        table, td { mso-table-lspace: 0pt; mso-table-rspace: 0pt; }
        img { -ms-interpolation-mode: bicubic; border: 0; height: auto; line-height: 100%; outline: none; text-decoration: none; }
        body { height: 100% !important; margin: 0 !important; padding: 0 !important; width: 100% !important; background-color: #f4f4f4; }
        
        /* Basic styles */
        .container { max-width: 600px; margin: 0 auto; background-color: #ffffff; }
        .header { background-color: #2D5016; padding: 24px; text-align: center; }
        .header h1 { color: #ffffff; font-family: Arial, Helvetica, sans-serif; font-size: 24px; font-weight: bold; margin: 0; }
        .content { padding: 32px; font-family: Arial, Helvetica, sans-serif; font-size: 16px; line-height: 1.6; color: #333333; }
        .footer { background-color: #1F2937; padding: 24px; font-family: Arial, Helvetica, sans-serif; font-size: 14px; line-height: 1.4; color: #ffffff; text-align: center; }
        .footer a { color: #ffffff; text-decoration: underline; }
        .button { display: inline-block; background-color: #2D5016; color: #ffffff; padding: 12px 24px; text-decoration: none; border-radius: 8px; font-weight: bold; margin: 16px 0; }
        .card { background-color: #f8f9fa; border: 1px solid #e9ecef; border-radius: 8px; padding: 20px; margin: 20px 0; }
        .highlight { color: #2D5016; font-weight: bold; }
        .text-center { text-align: center; }
        
        /* Mobile responsive */
        @media only screen and (max-width: 600px) {
            .container { width: 100% !important; }
            .content { padding: 20px !important; }
            .header { padding: 20px !important; }
            .footer { padding: 20px !important; }
        }
    </style>
</head>
<body style="margin: 0 !important; padding: 0 !important; background-color: #f4f4f4;">
    
    <!-- Preheader text for email preview -->
    <div style="display: none; font-size: 1px; color: #f4f4f4; line-height: 1px; max-height: 0px; max-width: 0px; opacity: 0; overflow: hidden;">
        <?= $preheader_text ?? '' ?>
    </div>
    
    <!-- Main container -->
    <table border="0" cellpadding="0" cellspacing="0" width="100%">
        <tr>
            <td align="center" style="background-color: #f4f4f4;">
                <table border="0" cellpadding="0" cellspacing="0" width="100%" style="max-width: 600px;" class="container">
                    
                    <!-- Header -->
                    <tr>
                        <td align="center" style="background-color: #2D5016; padding: 24px;" class="header">
                            <h1 style="color: #ffffff; font-family: Arial, Helvetica, sans-serif; font-size: 24px; font-weight: bold; margin: 0;">
                                <?= $business_name ?>
                            </h1>
                        </td>
                    </tr>
                    
                    <!-- Content -->
                    <tr>
                        <td style="padding: 32px; font-family: Arial, Helvetica, sans-serif; font-size: 16px; line-height: 1.6; color: #333333;" class="content">
                            <?= $email_content ?>
                        </td>
                    </tr>
                    
                    <!-- Footer -->
                    <tr>
                        <td align="center" style="background-color: #1F2937; padding: 24px; font-family: Arial, Helvetica, sans-serif; font-size: 14px; line-height: 1.4; color: #ffffff;" class="footer">
                            <p style="margin: 0 0 16px 0;">
                                <strong><?= $business_name ?></strong><br>
                                St. Louis, MO<br>
                                Phone: <a href="tel:<?= $business_phone ?>" style="color: #ffffff; text-decoration: underline;"><?= $business_phone ?></a><br>
                                Email: <a href="mailto:<?= $business_email ?>" style="color: #ffffff; text-decoration: underline;"><?= $business_email ?></a>
                            </p>
                            
                            <p style="margin: 16px 0;">
                                <a href="https://www.facebook.com/ljlawnservice" style="color: #ffffff; text-decoration: none; margin: 0 8px;">Facebook</a> |
                                <a href="https://www.instagram.com/ljlawnservice" style="color: #ffffff; text-decoration: none; margin: 0 8px;">Instagram</a> |
                                <a href="https://g.page/ljlawnservice" style="color: #ffffff; text-decoration: none; margin: 0 8px;">Google</a>
                            </p>
                            
                            <p style="margin: 16px 0 0 0; font-size: 12px;">
                                &copy; <?= $current_year ?> <?= $business_name ?>. All rights reserved.<br>
                                <a href="<?= BASE_URL ?>/privacy-policy" style="color: #ffffff; text-decoration: underline;">Privacy Policy</a> | 
                                <a href="<?= BASE_URL ?>/terms-of-service" style="color: #ffffff; text-decoration: underline;">Terms of Service</a>
                            </p>
                        </td>
                    </tr>
                    
                </table>
            </td>
        </tr>
    </table>
</body>
</html>