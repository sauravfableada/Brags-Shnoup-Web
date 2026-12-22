<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    @php
        $siteName = \App\Models\Setting::get('site_name', 'SHNOUP');
        $siteLogo = \App\Models\Setting::get('site_logo') ?: asset('images/logo.png');
        $siteFavicon = \App\Models\Setting::get('site_favicon');
        $appUrl = config('app.url');
        $canonicalDomain = ($appUrl && str_contains($appUrl, 'shnoup.com')) ? rtrim($appUrl, '/') : 'https://business.shnoup.com';
        $canonicalUrl = $canonicalDomain . '/reset-password';
    @endphp
    <title>Start Promoting on {{ $siteName }} | {{ $siteName }} Business</title>
    <meta name="title" content="Start Promoting on {{ $siteName }} | {{ $siteName }} Business">
    <meta name="description" content="Join {{ $siteName }} Business and start promoting your products, services and business through video. Reach new customers and get discovered on {{ $siteName }}.">
    <meta name="robots" content="noindex, nofollow, noarchive, nosnippet">
    <meta name="googlebot" content="noindex, nofollow, noarchive, nosnippet">
    <link rel="canonical" href="{{ $canonicalUrl }}">

    <!-- Open Graph / Facebook -->
    <meta property="og:type" content="website">
    <meta property="og:site_name" content="{{ $siteName }} Business">
    <meta property="og:url" content="{{ $canonicalUrl }}">
    <meta property="og:title" content="Start Promoting on {{ $siteName }} | {{ $siteName }} Business">
    <meta property="og:description" content="Join {{ $siteName }} Business and start promoting your products, services and business through video. Reach new customers and get discovered on {{ $siteName }}.">
    <meta property="og:image" content="{{ $siteLogo }}">

    <!-- Twitter -->
    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:site" content="@SHNOUP">
    <meta name="twitter:title" content="Start Promoting on {{ $siteName }} | {{ $siteName }} Business">
    <meta name="twitter:description" content="Join {{ $siteName }} Business and start promoting your products, services and business through video. Reach new customers and get discovered on {{ $siteName }}.">
    <meta name="twitter:image" content="{{ $siteLogo }}">

    <meta name="csrf-token" content="{{ csrf_token() }}">
    @if($siteFavicon)
        <link rel="icon" type="image/x-icon" href="{{ $siteFavicon }}">
    @else
        <link rel="icon" type="image/png" href="{{ asset('images/logo.png') }}">
    @endif
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="{{ public_asset('css/style.css') }}?v={{ time() }}">
    <link rel="stylesheet" href="{{ public_asset('css/auth.css') }}?v={{ time() }}">
    
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script src="{{ public_asset('js/auth.js') }}?v={{ time() }}"></script>
    <style>
        body.auth-page {
            background-color: var(--color-bg-dark); /* #1E2836 */
            display: flex;
            align-items: center;
            justify-content: center;
            min-height: 100vh;
            margin: 0;
            font-family: var(--font-main);
        }
        
        .login-card {
            background-color: var(--color-card-bg); /* #FFFFFF */
            border-radius: var(--border-radius); /* 20px */
            padding: 25px 40px;
            width: 100%;
            max-width: 420px;
            box-shadow: 0 20px 40px rgba(0,0,0,0.2);
            color: var(--color-primary-text-light); /* #1E2836 */
        }
        
        .login-logo {
            text-align: center;
            margin-bottom: 15px;
        }
        
        .login-logo h1 {
            color: var(--color-primary-blue);
            font-size: 2.2rem;
            font-weight: 700;
            letter-spacing: -1px;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
        }
        
        .login-header {
            text-align: center;
            margin-bottom: 20px;
        }
        
        .login-header p {
            color: var(--color-secondary-text);
            font-size: 0.95rem;
        }
        
        .form-group {
            margin-bottom: 15px;
        }
        
        .login-card .form-input {
            background-color: var(--color-workspace-bg);
            border: 1px solid var(--color-drawer-divider);
            color: var(--color-primary-text-light);
            margin-bottom: 0px;
        }
        .login-card .form-input:focus {
            border-color: var(--color-primary-blue);
            box-shadow: 0 0 0 3px rgba(43, 158, 245, 0.1);
        }
        
        .btn-block {
            width: 100%;
            padding: 12px;
            font-size: 0.95rem;
            margin-bottom: 10px;
        }

        @media (max-width: 480px) {
            .login-card {
                padding: 24px 16px;
                margin: 15px;
                border-radius: 12px;
            }
        }
    </style>
</head>
<body class="auth-page">
    
    <div class="login-card">
        <div class="login-logo">
            @if(\App\Models\Setting::get('site_logo'))
                <img src="{{ \App\Models\Setting::get('site_logo') }}" alt="Logo" style="max-height: 50px; max-width: 100%; object-fit: contain; display: block; margin: 0 auto;">
            @else
                <h1><i class="fa-solid fa-hand-pointer"></i> SHNOUP</h1>
            @endif
        </div>
        
        <div class="login-header">
            <h2>Set New Password</h2>
            <p>Please enter your email and your new password below.</p>
        </div>
        
        <div id="authAlert" class="alert"></div>
        
        <form id="resetPasswordForm" novalidate>
            <input type="hidden" id="token" value="{{ $token }}">

            <div class="form-group">
                <label class="form-label" for="email">Email Address</label>
                <input type="email" id="email" class="form-input" value="{{ $email }}" placeholder="admin@shnoup.com" required>
                <div class="invalid-feedback" id="email-error"></div>
            </div>

            <div class="form-group">
                <label class="form-label" for="password">New Password</label>
                <input type="password" id="password" class="form-input" placeholder="••••••••" required>
                <div class="invalid-feedback" id="password-error"></div>
            </div>

            <div class="form-group">
                <label class="form-label" for="password_confirmation">Confirm Password</label>
                <input type="password" id="password_confirmation" class="form-input" placeholder="••••••••" required>
                <div class="invalid-feedback" id="password_confirmation-error"></div>
            </div>
            
            <button type="submit" id="resetPasswordBtn" class="btn btn-primary btn-block">Reset Password</button>

            <div style="text-align: center; margin-top: 20px; font-size: 0.9rem; color: var(--color-secondary-text);">
                Remembered your password? <a href="{{ route('login') }}" style="color: var(--color-primary-blue); text-decoration: none; font-weight: 500;">Back to Login</a>
            </div>
        </form>
    </div>

</body>
</html>
