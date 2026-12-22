<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Welcome to the Growth Partner Program</title>
    <style>
        * { box-sizing: border-box; }
        body {
            font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, Helvetica, Arial, sans-serif;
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
            padding: 30px 12px;
        }
        .container {
            max-width: 620px;
            margin: 0 auto;
            background-color: #ffffff;
            border-radius: 14px;
            overflow: hidden;
            border: 1px solid #e2e8f0;
            box-shadow: 0 4px 14px rgba(0, 0, 0, 0.04);
        }
        .header {
            background-color: #002454;
            padding: 26px 24px;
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
        .header-title {
            color: #38bdf8;
            font-size: 24px;
            font-weight: 800;
            letter-spacing: 1px;
            margin: 0;
        }
        .hero {
            background: linear-gradient(180deg, #f0f9ff 0%, #ffffff 100%);
            padding: 32px 30px 20px 30px;
            text-align: center;
            border-bottom: 1px solid #f1f5f9;
        }
        .hero-badge {
            display: inline-block;
            background-color: #e0f2fe;
            color: #0284c7;
            font-size: 12px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 1px;
            padding: 6px 14px;
            border-radius: 20px;
            margin-bottom: 12px;
        }
        .hero h1 {
            font-size: 22px;
            font-weight: 800;
            color: #0f172a;
            margin: 0 0 8px 0;
        }
        .hero p {
            font-size: 14px;
            color: #64748b;
            margin: 0;
        }
        .content {
            padding: 28px 30px;
            color: #334155;
        }
        p {
            margin: 0 0 16px 0;
        }
        .card-box {
            background-color: #f8fafc;
            border: 1px solid #e2e8f0;
            border-radius: 10px;
            padding: 18px 20px;
            margin-bottom: 22px;
        }
        .card-title {
            font-size: 13px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            color: #475569;
            margin-bottom: 14px;
            display: flex;
            align-items: center;
            gap: 8px;
        }
        .detail-row {
            display: flex;
            justify-content: space-between;
            padding: 8px 0;
            border-bottom: 1px solid #edf2f7;
            font-size: 14px;
        }
        .detail-row:last-child {
            border-bottom: none;
            padding-bottom: 0;
        }
        .detail-label {
            color: #64748b;
            font-weight: 500;
        }
        .detail-value {
            color: #0f172a;
            font-weight: 700;
            text-align: right;
            word-break: break-all;
        }
        .code-box {
            background-color: #0f172a;
            color: #38bdf8;
            font-family: 'Courier New', Courier, monospace;
            font-size: 18px;
            font-weight: 800;
            letter-spacing: 2px;
            padding: 12px 18px;
            border-radius: 8px;
            text-align: center;
            margin: 10px 0;
        }
        .link-pill {
            background-color: #ffffff;
            border: 1px solid #cbd5e1;
            border-radius: 6px;
            padding: 10px 14px;
            font-family: monospace;
            font-size: 13px;
            color: #0284c7;
            word-break: break-all;
            margin-top: 6px;
            display: block;
        }
        .btn-portal {
            display: block;
            background-color: #2b9ef5;
            color: #ffffff !important;
            font-weight: 700;
            font-size: 15px;
            text-align: center;
            padding: 14px 28px;
            border-radius: 8px;
            text-decoration: none;
            margin: 24px 0 20px 0;
            box-shadow: 0 4px 12px rgba(43, 158, 245, 0.25);
        }
        .alert-agreement {
            background-color: #f0fdf4;
            border: 1px solid #bbf7d0;
            border-radius: 8px;
            padding: 14px 16px;
            margin-bottom: 20px;
            font-size: 13px;
            color: #166534;
        }
        .alert-security {
            background-color: #fffbeb;
            border: 1px solid #fef3c7;
            border-radius: 8px;
            padding: 12px 16px;
            margin-bottom: 20px;
            font-size: 13px;
            color: #92400e;
        }
        .steps-list {
            margin: 0;
            padding-left: 20px;
            color: #475569;
            font-size: 14px;
        }
        .steps-list li {
            margin-bottom: 8px;
        }
        .footer {
            background-color: #f8fafc;
            padding: 24px;
            text-align: center;
            border-top: 1px solid #e2e8f0;
            font-size: 12px;
            color: #94a3b8;
        }
        .footer a {
            color: #64748b;
            text-decoration: underline;
        }
    </style>
</head>
<body>

<div class="wrapper">
    <div class="container">
        <!-- Brand Header -->
        <div class="header">
            @php
                $siteLogo = \App\Models\Setting::get('site_logo') ?: asset('images/logo.png');
                $siteName = \App\Models\Setting::get('site_name', 'SHNOUP');
                $portalLoginUrl = route('partner.login');
                $referralUrl = url('/register?ref=' . $partner->partner_code);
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
                <h2 class="header-title">{{ $siteName }}</h2>
            @endif
        </div>

        <!-- Hero Section -->
        <div class="hero">
            <span class="hero-badge">Partner Onboarding</span>
            <h1>Welcome, {{ $user->name }}!</h1>
            <p>Your official {{ $siteName }} Growth Partner account is now active.</p>
        </div>

        <div class="content">
            <p>We are delighted to welcome you to the <strong>{{ $siteName }} Growth Partner Program</strong>. As an approved Growth Partner, you can now introduce businesses and sellers to the platform, earn recurring revenue commissions, and monitor performance in real time.</p>

            <!-- Box 1: Login Credentials -->
            <div class="card-box">
                <div class="card-title">🔐 Your Partner Portal Login Details</div>
                <div class="detail-row">
                    <span class="detail-label">Portal URL:</span>
                    <span class="detail-value"><a href="{{ $portalLoginUrl }}" style="color: #2b9ef5; text-decoration: none;">{{ $portalLoginUrl }}</a></span>
                </div>
                <div class="detail-row">
                    <span class="detail-label">Login Email:</span>
                    <span class="detail-value">{{ $user->email }}</span>
                </div>
                @if(!empty($plainPassword))
                <div class="detail-row">
                    <span class="detail-label">Temporary Password:</span>
                    <span class="detail-value"><code style="background: #e2e8f0; padding: 2px 6px; border-radius: 4px; font-size: 14px;">{{ $plainPassword }}</code></span>
                </div>
                @else
                <div class="detail-row">
                    <span class="detail-label">Password:</span>
                    <span class="detail-value" style="font-weight: normal; color: #64748b;">(Use your registered password or click "Forgot Password" on login)</span>
                </div>
                @endif
            </div>

            @if(!empty($plainPassword))
            <div class="alert-security">
                ⚠️ <strong>Security Recommendation:</strong> Please log in and change your temporary password to a secure personal password via your account settings.
            </div>
            @endif

            <!-- Box 2: Referral Code & Commission -->
            <div class="card-box">
                <div class="card-title">🎯 Your Referral Tracking & Commission</div>
                <p style="font-size: 13px; color: #64748b; margin-bottom: 8px;">Share your unique referral code or link with businesses to receive commission on their subscriptions:</p>
                
                <div style="text-align: center; margin: 12px 0;">
                    <div style="font-size: 11px; font-weight: 700; color: #64748b; text-transform: uppercase;">Your Partner Referral Code</div>
                    <div class="code-box">{{ $partner->partner_code }}</div>
                </div>

                <div style="margin-top: 12px;">
                    <div style="font-size: 12px; font-weight: 600; color: #475569; margin-bottom: 4px;">Direct Seller Referral Link:</div>
                    <a href="{{ $referralUrl }}" class="link-pill">{{ $referralUrl }}</a>
                </div>

                <div class="detail-row" style="margin-top: 14px; border-top: 1px dashed #cbd5e1; padding-top: 10px;">
                    <span class="detail-label">Commission Rate:</span>
                    <span class="detail-value" style="color: #10b981; font-size: 16px;">{{ number_format($partner->commission_percentage, 0) }}%</span>
                </div>
                <div style="font-size: 12px; color: #94a3b8; margin-top: 4px;">
                    Calculated on qualifying subscription payments excluding VAT.
                </div>
            </div>

            <!-- Agreement Notice if Uploaded -->
            @if($partner->hasAgreement())
            <div class="alert-agreement">
                📄 <strong>Signed Partner Agreement:</strong> An executed copy of your Growth Partner Agreement has been attached to this email and archived in your Partner Portal under the "Agreement" tab.
            </div>
            @endif

            <!-- CTA Button -->
            <a href="{{ $portalLoginUrl }}" class="btn-portal" target="_blank">
                Access Partner Dashboard &rarr;
            </a>

            <!-- Quick Next Steps -->
            <div style="margin-top: 24px;">
                <div style="font-size: 14px; font-weight: 700; color: #0f172a; margin-bottom: 8px;">🚀 Quick Start Guide:</div>
                <ol class="steps-list">
                    <li><strong>Log in to your Dashboard:</strong> Bookmark your portal link and log in to explore your live analytics.</li>
                    <li><strong>Share your referral link:</strong> Send your link to prospective businesses or sellers joining {{ $siteName }}.</li>
                    <li><strong>Track conversions & earnings:</strong> View introduced businesses, active subscriptions, and settled commission payouts.</li>
                </ol>
            </div>

            <p style="margin-top: 24px; font-size: 13px; color: #64748b;">
                Need help or have questions regarding your partnership? Feel free to reach out to our team at
                <a href="mailto:support@shnoup.com" style="color: #2b9ef5;">support@shnoup.com</a>.
            </p>
        </div>

        <!-- Footer -->
        <div class="footer">
            &copy; {{ date('Y') }} {{ $siteName }}. All rights reserved.<br>
            This email was sent to {{ $user->email }} regarding your Growth Partner account.
        </div>
    </div>
</div>

</body>
</html>
