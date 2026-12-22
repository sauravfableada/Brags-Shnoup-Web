<!DOCTYPE html>
<html>
<head>
    <title>Subscription Renewal Reminder</title>
</head>
<body style="font-family: Arial, sans-serif; background-color: #f4f7f6; margin: 0; padding: 20px;">
    <div style="max-width: 600px; background: #ffffff; border-radius: 8px; margin: 0 auto; overflow: hidden; box-shadow: 0 4px 10px rgba(0,0,0,0.05);">
        <div style="background-color: #002454; padding: 24px; text-align: center;">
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
        <div style="background: #0284c7; padding: 14px 20px; text-align: center;">
            <h1 style="color: #ffffff; margin: 0; font-size: 20px; font-weight: 700;">Subscription Renewal Notice</h1>
        </div>
        <div style="padding: 30px;">
            <p>Hi {{ $user->name }},</p>
            <p>This is a quick reminder that your <strong>SHNOUP Business Annual Plan</strong> is set to automatically renew in exactly 7 days.</p>
            
            <div style="background: #f8fafc; border: 1px solid #e2e8f0; border-radius: 8px; padding: 20px; margin: 25px 0;">
                <h3 style="margin-top: 0; margin-bottom: 15px; color: #1e293b;">Renewal Details</h3>
                <p style="margin: 0 0 10px 0;"><strong>Plan:</strong> SHNOUP Business Annual Plan</p>
                <p style="margin: 0 0 10px 0;"><strong>Renewal Date:</strong> {{ $user->vendor_subscription_expiry->format('F j, Y') }}</p>
                <p style="margin: 0;"><strong>Amount:</strong> £{{ number_format($amount, 2) }}</p>
            </div>

            <p style="color: #475569; font-size: 14px; line-height: 1.6;">
                <strong>Auto-Renewal Notice:</strong> Your subscription will automatically renew on the date shown above using the payment method on file, ensuring uninterrupted access to your SHNOUP Business dashboard and analytics.
            </p>
            
            <p style="color: #475569; font-size: 14px; line-height: 1.6;">
                If you wish to cancel your subscription or update your payment details, please log in to your account and navigate to <strong>Settings &gt; Subscription</strong> before the renewal date.
            </p>

            <div style="text-align: center; margin: 30px 0;">
                <a href="{{ url('/seller/settings') }}" style="background: #3b82f6; color: #ffffff; text-decoration: none; padding: 12px 24px; border-radius: 6px; font-weight: bold; display: inline-block;">Manage Subscription</a>
            </div>

            <hr style="border: 0; border-top: 1px solid #e2e8f0; margin: 30px 0;" />
            <p style="font-size: 12px; color: #94a3b8; text-align: center; margin: 0;">
                Thank you for being a part of SHNOUP Business!<br>
                If you have any questions, please contact our support team.
            </p>
        </div>
    </div>
</body>
</html>
