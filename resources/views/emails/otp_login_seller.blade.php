<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Your Seller OTP Code</title>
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
        .otp-container {
            background-color: #f8fafc;
            border: 1px solid #e2e8f0;
            border-radius: 8px;
            padding: 24px;
            margin-bottom: 24px;
            text-align: center;
        }
        .otp-title {
            color: #0c4a6e;
            font-size: 14px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            margin-bottom: 16px;
        }
        .otp-digits {
            display: inline-block;
            margin: 0 auto;
        }
        .otp-box {
            display: inline-block;
            width: 50px;
            height: 60px;
            line-height: 60px;
            background-color: #ffffff;
            border: 1px solid #cbd5e1;
            border-radius: 8px;
            font-size: 28px;
            font-weight: 800;
            color: #0f172a;
            margin: 0 4px;
            text-align: center;
            box-shadow: 0 2px 4px rgba(0,0,0,0.05);
        }
        .otp-expiry {
            font-size: 12px;
            color: #64748b;
            margin-top: 14px;
        }
        .otp-expiry strong {
            color: #0284c7;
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
            display: flex;
            align-items: flex-start;
            gap: 10px;
        }
        .important-note strong {
            color: #78350f;
        }
        .details-grid {
            border: 1px solid #e2e8f0;
            border-radius: 8px;
            overflow: hidden;
            margin-bottom: 24px;
        }
        .detail-row {
            display: flex;
            justify-content: space-between;
            padding: 12px 16px;
            background-color: #ffffff;
            border-bottom: 1px solid #e2e8f0;
            font-size: 13px;
        }
        .detail-row:last-child {
            border-bottom: none;
        }
        .detail-label {
            color: #64748b;
            font-weight: 500;
        }
        .detail-val {
            color: #1e293b;
            font-weight: 600;
        }
        .help-box {
            background-color: #f0f9ff;
            border: 1px solid #e0f2fe;
            border-radius: 8px;
            padding: 16px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            text-align: left;
        }
        .help-content {
            font-size: 13px;
            color: #0369a1;
        }
        .help-content strong {
            color: #0c4a6e;
        }
        .help-btn {
            background-color: #002454;
            color: #ffffff;
            text-decoration: none;
            padding: 8px 16px;
            border-radius: 6px;
            font-size: 13px;
            font-weight: 600;
        }
        .footer {
            background-color: #0b1329;
            color: #94a3b8;
            padding: 32px 24px;
            text-align: center;
            font-size: 12px;
        }
        .social-links {
            margin-bottom: 20px;
        }
        .social-link {
            display: inline-block;
            margin: 0 8px;
            color: #ffffff;
            text-decoration: none;
            font-size: 14px;
            opacity: 0.8;
        }
        .social-link:hover {
            opacity: 1;
        }
        .footer-text {
            line-height: 1.8;
        }
        .footer-links {
            margin-top: 10px;
        }
        .footer-link {
            color: #38bdf8;
            text-decoration: none;
            margin: 0 6px;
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
                <div class="icon-circle">📩</div>
                <h1>Your Seller OTP Code</h1>
                
                <p class="greeting">Hi {{ $username ?: 'Seller' }},</p>
                <p class="text">You requested a One-Time Password (OTP) to login to your Shnoup Seller account.<br>Use the OTP below to verify your email address.</p>
                
                <div class="otp-container">
                    <div class="otp-title">Your Seller OTP Code</div>
                    <div class="otp-digits">
                        @foreach(str_split($code) as $digit)
                            <span class="otp-box">{{ $digit }}</span>
                        @endforeach
                    </div>
                    <div class="otp-expiry">This OTP is valid for <strong>10 minutes</strong> only.</div>
                </div>

                <div class="important-note">
                    ⚠️ <span><strong>Important:</strong> Do not share this OTP with anyone. Shnoup will never ask for your OTP, password or personal information.</span>
                </div>               
            </div>
            
        </div>
    </div>
</body>
</html>
