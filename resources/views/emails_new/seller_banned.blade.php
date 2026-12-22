<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Account Banned Notice</title>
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
            background-color: #7f1d1d;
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
            color: #ffffff;
            font-size: 20px;
            font-weight: 700;
            letter-spacing: 1px;
        }
        .content {
            padding: 32px 24px;
            text-align: left;
        }
        .icon-circle {
            display: block;
            width: 60px;
            height: 60px;
            background-color: #fee2e2;
            color: #dc2626;
            border-radius: 50%;
            line-height: 60px;
            font-size: 28px;
            margin: 0 auto 16px auto;
            text-align: center;
        }
        .title {
            font-size: 20px;
            font-weight: 700;
            color: #991b1b;
            text-align: center;
            margin-bottom: 8px;
        }
        .subtitle {
            font-size: 14px;
            color: #64748b;
            text-align: center;
            margin-bottom: 24px;
        }
        .reason-box {
            background-color: #fef2f2;
            border: 1px solid #fca5a5;
            border-radius: 8px;
            padding: 16px 20px;
            margin: 20px 0;
        }
        .reason-title {
            font-weight: 700;
            color: #7f1d1d;
            font-size: 12px;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            margin-bottom: 6px;
        }
        .reason-text {
            color: #991b1b;
            font-size: 14px;
            margin: 0;
            white-space: pre-line;
        }
        .footer {
            background-color: #f8fafc;
            padding: 20px 24px;
            border-top: 1px solid #e2e8f0;
            font-size: 12px;
            color: #64748b;
            text-align: center;
        }
    </style>
</head>
<body>
    <div class="wrapper">
        <div class="container">
            <div class="header">
                @php
                    $displayLogo = !empty($logoUrl) ? $logoUrl : (\App\Models\Setting::get('site_logo') ?: asset('images/logo.png'));
                    $displayName = !empty($companyName) ? $companyName : \App\Models\Setting::get('site_name', 'SHNOUP');
                @endphp
                @if(!empty($displayLogo))
                    <table role="presentation" border="0" cellpadding="0" cellspacing="0" align="center" style="margin: 0 auto; border-collapse: collapse;">
                        <tr>
                            <td align="center" style="padding: 0; text-align: center;">
                                <img src="{{ $displayLogo }}" alt="{{ $displayName }}" width="140" style="display: block; margin: 0 auto; width: 140px; max-width: 140px; height: auto; border: 0; outline: none; text-decoration: none; -ms-interpolation-mode: bicubic;">
                            </td>
                        </tr>
                    </table>
                @else
                    <span class="header-text">{{ $displayName }}</span>
                @endif
            </div>

            <div class="content">
                <div class="icon-circle">🚫</div>
                <div class="title">Seller Account Permanently Banned</div>
                <div class="subtitle">Account termination notice for {{ $companyName }} seller profile</div>

                <p>Hello <strong>{{ $customerName }}</strong>,</p>

                <p>Following a comprehensive administrative review, your seller account on <strong>{{ $companyName }}</strong> has been <strong>permanently banned</strong> due to policy non-compliance.</p>

                <div class="reason-box">
                    <div class="reason-title">Official Reason for Ban</div>
                    <p class="reason-text">{{ !empty($reason) ? $reason : 'Repeated policy violations or severe breach of seller code of conduct.' }}</p>
                </div>

                <p>Consequences of account termination:</p>
                <ul>
                    <li>Your account access and active seller sessions have been revoked.</li>
                    <li>All your video listings and campaigns have been permanently unpublished.</li>
                    <li>Store profile and dokan seller services have been deactivated.</li>
                </ul>

                <p>If you believe there is a material error regarding this decision, you may send a final inquiry to <a href="mailto:{{ $companyEmail }}" style="color: #991b1b; font-weight: 700;">{{ $companyEmail }}</a>.</p>
            </div>

            <div class="footer">
                &copy; {{ date('Y') }} {{ $companyName }}. All rights reserved.<br>
                {{ $companyAddress }}
            </div>
        </div>
    </div>
</body>
</html>
