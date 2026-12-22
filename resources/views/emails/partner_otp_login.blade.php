<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Your Growth Partner Login Code</title>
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
            max-width: 580px;
            margin: 0 auto;
            background-color: #ffffff;
            border-radius: 14px;
            overflow: hidden;
            border: 1px solid #e2e8f0;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.05);
        }
        .header {
            background: linear-gradient(135deg, #1E2836 0%, #0F172A 100%);
            padding: 28px 24px;
            text-align: center;
        }
        .header img {
            width: 140px;
            max-width: 140px;
            height: auto;
            display: block;
            margin: 0 auto;
        }
        .badge {
            display: inline-block;
            background: rgba(43, 158, 245, 0.2);
            color: #2B9EF5;
            font-size: 11px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 1px;
            padding: 4px 12px;
            border-radius: 20px;
            margin-top: 10px;
            border: 1px solid rgba(43, 158, 245, 0.4);
        }
        .content {
            padding: 36px 28px;
            text-align: center;
        }
        .greeting {
            font-size: 18px;
            font-weight: 700;
            color: #0f172a;
            margin-bottom: 8px;
        }
        .subtext {
            color: #64748b;
            font-size: 14px;
            margin-bottom: 24px;
        }
        .code-box {
            background: #F8FAFC;
            border: 2px dashed #2B9EF5;
            border-radius: 12px;
            padding: 20px 24px;
            display: inline-block;
            margin: 0 auto 24px auto;
        }
        .code-number {
            font-family: 'Courier New', Courier, monospace;
            font-size: 36px;
            font-weight: 800;
            letter-spacing: 10px;
            color: #1E2836;
            margin: 0;
        }
        .security-notice {
            background-color: #FEF3C7;
            border: 1px solid #FDE68A;
            border-radius: 8px;
            padding: 12px 16px;
            color: #92400E;
            font-size: 12px;
            text-align: left;
            margin-top: 20px;
        }
        .footer {
            background-color: #F8FAFC;
            padding: 18px 24px;
            text-align: center;
            font-size: 12px;
            color: #94a3b8;
            border-top: 1px solid #e2e8f0;
        }
    </style>
</head>
<body>
    <div class="wrapper">
        <div class="container">
            <div class="header">
                @php
                    $siteLogo = \App\Models\Setting::get('site_logo') ?: 'https://business.shnoup.com/images/logo.png';
                    $siteName = \App\Models\Setting::get('site_name', 'SHNOUP');
                @endphp
                <img src="{{ $siteLogo }}" alt="{{ $siteName }}">
                <div class="badge">Growth Partner Portal</div>
            </div>
            
            <div class="content">
                <div class="greeting">Hello {{ $username ?? 'Partner' }},</div>
                <p class="subtext">Use the 6-digit access code below to sign in to your SHNOUP Growth Partner Portal.</p>
                
                <div class="code-box">
                    <div class="code-number">{{ $code }}</div>
                </div>
                
                <p style="font-size: 13px; color: #64748b; margin: 0;">This one-time passcode is valid for <strong>10 minutes</strong>. Do not share this code with anyone.</p>
                
                <div class="security-notice">
                    <strong>Security Alert:</strong> If you did not initiate this login request on {{ $requested_on ?? 'recently' }}, please contact our security team immediately at support@shnoup.com.
                </div>
            </div>
            
            <div class="footer">
                &copy; {{ date('Y') }} {{ $siteName }} &bull; Brags & Partners Ltd. All Rights Reserved.<br>
                This is an automated security email sent to {{ $email }}.
            </div>
        </div>
    </div>
</body>
</html>
