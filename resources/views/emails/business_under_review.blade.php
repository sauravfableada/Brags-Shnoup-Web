<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Your SHNOUP Business Application is Under Review</title>
    <style>
        body {
            font-family: 'Helvetica Neue', Helvetica, Arial, sans-serif;
            color: #1e293b;
            font-size: 15px;
            line-height: 1.6;
            margin: 0;
            padding: 0;
            background-color: #f1f5f9;
        }
        .wrapper {
            width: 100%;
            background-color: #f1f5f9;
            padding: 30px 15px;
        }
        .container {
            max-width: 600px;
            margin: 0 auto;
            background-color: #ffffff;
            border-radius: 12px;
            overflow: hidden;
            border: 1px solid #e2e8f0;
        }
        .header {
            background-color: #0f172a;
            padding: 24px;
            text-align: center;
        }
        .header table {
            margin: 0 auto;
        }
        .header img {
            width: 140px;
            max-width: 140px;
            height: auto;
            display: block;
            margin: 0 auto;
        }
        .header-text {
            color: #38bdf8;
            font-size: 24px;
            font-weight: 800;
            letter-spacing: 1px;
        }
        .content {
            padding: 36px 30px;
            color: #334155;
        }
        p {
            margin: 0 0 16px 0;
        }
        a {
            color: #0284c7;
            text-decoration: none;
            font-weight: 600;
        }
        .footer {
            background-color: #f8fafc;
            padding: 20px;
            text-align: center;
            border-top: 1px solid #e2e8f0;
            font-size: 12px;
            color: #94a3b8;
        }
    </style>
</head>
<body>

<div class="wrapper">
    <div class="container">
        <div class="header">
            @php
                $siteLogo = \App\Models\Setting::get('site_logo') ?: asset('images/logo.png');
                $siteName = \App\Models\Setting::get('site_name', 'SHNOUP');
            @endphp
            @if($siteLogo)
                <table role="presentation" border="0" cellpadding="0" cellspacing="0" align="center" style="margin: 0 auto; border-collapse: collapse;">
                    <tr>
                        <td align="center" style="padding: 0; text-align: center;">
                            <img src="{{ $siteLogo }}" alt="{{ $siteName }}" width="140" style="display: block; margin: 0 auto; width: 140px; max-width: 140px; height: auto; border: 0; outline: none; text-decoration: none; -ms-interpolation-mode: bicubic;">
                        </td>
                    </tr>
                </table>
            @else
                <span class="header-text">{{ $siteName }}</span>
            @endif
        </div>

        <div class="content">
            <p>Hello,</p>

            <p>Thank you for applying to join SHNOUP Business.</p>

            <p>Your application is now under review.</p>

            <p>We aim to review all applications within 48 working hours.</p>

            <p>If approved, you’ll receive full access to SHNOUP Business.</p>

            <p>If your application is unsuccessful, your membership fee will be refunded in full.</p>

            <p>If you have any questions, please contact:<br>
            <a href="mailto:support@shnoup.com">support@shnoup.com</a></p>

            <p style="margin-bottom: 0;">We’ll update you as soon as your application has been reviewed.</p>
        </div>

        <div class="footer">
            &copy; {{ date('Y') }} SHNOUP. All rights reserved.
        </div>
    </div>
</div>

</body>
</html>
