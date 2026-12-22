<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>We’ve received your message</title>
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

            <p>Many thanks for your message. It has been received safely.</p>

            <p>We aim to respond to all queries within 24 hours, Monday to Friday, although in some cases this may take a little longer depending on the complexity of the issue.</p>
            
            <p>You can also contact our support team directly through the Support feature within the SHNOUP app, where you can create and manage a support case.</p>
            
            <p>We’ll get back to you as soon as we can.</p>

            <p style="margin-bottom: 0;">Thanks,<br>
            SHNOUP Support</p>
        </div>

        <div class="footer">
            &copy; {{ date('Y') }} SHNOUP. All rights reserved.
        </div>
    </div>
</div>

</body>
</html>
