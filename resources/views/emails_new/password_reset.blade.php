<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Reset Your SHNOUP Password</title>
    <style>
        * { box-sizing: border-box; }
        body {
            font-family: 'Helvetica Neue', Helvetica, Arial, sans-serif;
            color: #1e293b;
            font-size: 14px;
            line-height: 1.6;
            margin: 0;
            padding: 0;
            background-color: #f1f5f9;
        }
        .wrapper {
            width: 100%;
            background-color: #f1f5f9;
            padding: 24px 12px;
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
            background-color: #002454;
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
        .content {
            padding: 32px 24px;
            text-align: center;
        }
        .icon-circle {
            display: inline-block;
            width: 70px;
            height: 70px;
            background-color: #eff6ff;
            border-radius: 50%;
            line-height: 70px;
            font-size: 32px;
            margin-bottom: 16px;
            color: #0ea5e9;
        }
        h1 {
            font-size: 22px;
            color: #0f172a;
            margin: 0 0 10px 0;
        }
        .greeting {
            font-size: 15px;
            font-weight: 600;
            color: #334155;
            margin: 0 0 12px 0;
        }
        .text {
            color: #475569;
            font-size: 14px;
            margin-bottom: 25px;
        }
        .btn-reset {
            display: inline-block;
            background-color: #2b9ef5;
            color: #ffffff !important;
            font-weight: 700;
            font-size: 15px;
            padding: 14px 32px;
            border-radius: 25px;
            text-decoration: none;
            margin-bottom: 25px;
            box-shadow: 0 4px 12px rgba(43, 158, 245, 0.3);
        }
        .link-note {
            font-size: 12px;
            color: #64748b;
            margin-bottom: 25px;
            word-break: break-all;
        }
        .important-note {
            background-color: #fffbeb;
            border: 1px solid #fef3c7;
            border-radius: 8px;
            padding: 16px;
            margin-bottom: 24px;
            text-align: left;
            font-size: 13px;
            color: #b45309;
        }
        .important-note strong {
            color: #78350f;
        }
        .footer {
            background-color: #0b1329;
            color: #94a3b8;
            padding: 24px;
            text-align: center;
            font-size: 12px;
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
                    <span style="color: #38bdf8; font-size: 24px; font-weight: 800; letter-spacing: 1px;">{{ $siteName }}</span>
                @endif
            </div>
            
            <div class="content">
                <div class="icon-circle">🔑</div>
                <h1>Reset Your Password</h1>
                
                <p class="greeting">Hi {{ $username ?: 'User' }},</p>
                <p class="text">We received a request to reset the password for your SHNOUP account ({{ $email }}).<br>Click the button below to choose a new password:</p>
                
                <a href="{{ $resetUrl }}" class="btn-reset" target="_blank">Reset Password</a>

                <div class="link-note">
                    If the button above does not work, copy and paste this URL into your web browser:<br>
                    <a href="{{ $resetUrl }}" style="color: #2b9ef5;">{{ $resetUrl }}</a>
                </div>

                <div class="important-note">
                    ⚠️ <strong>Important:</strong> This password reset link will expire in <strong>60 minutes</strong>. If you did not request a password reset, please ignore this email or contact support if you suspect unauthorized access.
                </div>               
            </div>

            <div class="footer">
                &copy; {{ date('Y') }} SHNOUP. All rights reserved.
            </div>
        </div>
    </div>
</body>
</html>
