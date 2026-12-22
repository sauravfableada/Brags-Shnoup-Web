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
        $canonicalUrl = $canonicalDomain . '/login-otp';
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
    <link rel="stylesheet" href="{{ public_asset('css/style.css') }}">
    <link rel="stylesheet" href="{{ public_asset('css/auth.css') }}">
    
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <style>
        body.auth-page {
            background-color: var(--color-bg-dark);
            display: flex;
            align-items: center;
            justify-content: center;
            min-height: 100vh;
            margin: 0;
            font-family: var(--font-main);
        }
        
        .login-card {
            background-color: var(--color-card-bg);
            border-radius: var(--border-radius);
            padding: 40px;
            width: 100%;
            max-width: 420px;
            box-shadow: 0 20px 40px rgba(0,0,0,0.2);
            color: var(--color-primary-text-light);
        }
        
        .login-logo {
            text-align: center;
            margin-bottom: 30px;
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
            margin-bottom: 30px;
        }
        
        .login-header p {
            color: var(--color-secondary-text);
            font-size: 0.95rem;
        }
        
        .form-group {
            margin-bottom: 20px;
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
            padding: 14px;
            font-size: 1rem;
            margin-bottom: 12px;
        }

        .btn-loading {
            opacity: 0.7;
            pointer-events: none;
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
            <h2>Login with OTP</h2>
            <p id="instructionText">Enter your email address to receive a one-time login code.</p>
        </div>
        
        <div id="authAlert" class="alert d-none" style="margin-bottom: 20px;"></div>
        
        <form id="otpForm" novalidate>
            <!-- Step 1: Email -->
            <div id="step-1">
                <div class="form-group">
                    <label class="form-label" for="email">Email Address</label>
                    <input type="email" id="email" class="form-input" placeholder="seller@shnoup.com" required>
                </div>
                <button type="button" id="sendOtpBtn" class="btn btn-primary btn-block">Send OTP</button>
            </div>

            <!-- Step 2: OTP Code -->
            <div id="step-2" style="display: none;">
                <div class="form-group">
                    <label class="form-label" for="otp_code">6-Digit Code</label>
                    <input type="text" id="otp_code" class="form-input" placeholder="123456" maxlength="6" required>
                </div>
                <button type="submit" id="verifyOtpBtn" class="btn btn-primary btn-block">Verify & Log In</button>
                <div style="text-align: center; margin-top: 15px;">
                    <a href="#" id="resendBtn" style="color: var(--color-primary-blue); font-size: 0.9rem; text-decoration: none;">Resend Code</a>
                </div>
            </div>
            
            <div style="text-align: center; margin-top: 25px; font-size: 0.9rem; color: var(--color-secondary-text);">
                <a href="{{ route('login') }}" style="color: var(--color-primary-blue); text-decoration: none; font-weight: 500;"><i class="fa-solid fa-arrow-left"></i> Back to Password Login</a>
            </div>
        </form>
    </div>

    <script>
        $(document).ready(function() {
            const csrfToken = $('meta[name="csrf-token"]').attr('content');
            
            function showAlert(message, type) {
                $('#authAlert')
                    .removeClass('d-none alert-success alert-error alert-danger')
                    .addClass(type === 'success' ? 'alert-success' : 'alert-error')
                    .text(message)
                    .show();
            }

            $('#sendOtpBtn, #resendBtn').on('click', function(e) {
                e.preventDefault();
                const email = $('#email').val().trim();
                
                if (!email) {
                    showAlert('Please enter your email address.', 'error');
                    return;
                }

                const btn = $('#sendOtpBtn');
                btn.addClass('btn-loading').text('Sending...');
                
                $.ajax({
                    url: '/login-otp/request',
                    type: 'POST',
                    data: { email: email, _token: csrfToken },
                    success: function(res) {
                        btn.removeClass('btn-loading').text('Send OTP');
                        if (res.success) {
                            showAlert(res.message, 'success');
                            $('#step-1').hide();
                            $('#step-2').show();
                            $('#instructionText').text('Enter the 6-digit code sent to ' + email);
                        }
                    },
                    error: function(xhr) {
                        btn.removeClass('btn-loading').text('Send OTP');
                        const err = xhr.responseJSON;
                        showAlert((err && err.message) ? err.message : 'Failed to send OTP.', 'error');
                    }
                });
            });

            $('#otpForm').on('submit', function(e) {
                e.preventDefault();
                const email = $('#email').val().trim();
                const code = $('#otp_code').val().trim();
                
                if (!code || code.length !== 6) {
                    showAlert('Please enter the 6-digit code.', 'error');
                    return;
                }

                const btn = $('#verifyOtpBtn');
                btn.addClass('btn-loading').text('Verifying...');

                $.ajax({
                    url: '/login-otp/verify',
                    type: 'POST',
                    data: { email: email, code: code, _token: csrfToken },
                    success: function(res) {
                        if (res.success) {
                            showAlert(res.message, 'success');
                            setTimeout(function() {
                                window.location.href = res.redirect;
                            }, 500);
                        }
                    },
                    error: function(xhr) {
                        btn.removeClass('btn-loading').text('Verify & Log In');
                        const err = xhr.responseJSON;
                        showAlert((err && err.message) ? err.message : 'Invalid code.', 'error');
                    }
                });
            });
        });
    </script>
</body>
</html>
