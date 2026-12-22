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
        $canonicalUrl = $canonicalDomain . '/login';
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
        
        /* The inputs from style.css */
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
        
        .login-actions {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 20px;
            font-size: 0.85rem;
            font-weight: 500;
        }
        
        .login-actions .forgot {
            color: var(--color-primary-blue);
            transition: color 0.2s;
        }
        
        .login-actions .forgot:hover {
            color: #1a8ce0;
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
            <h2>Welcome Back</h2>
            <p>Enter your credentials to access the admin panel.</p>
        </div>
        
        <div id="authAlert" class="alert"></div>
        
        <form id="loginForm" novalidate>
            <!-- Step 1: Email & Password Credentials -->
            <div id="loginCredentialsSection">
                <div class="form-group">
                    <label class="form-label" for="email">Email Address</label>
                    <input type="email" id="email" class="form-input" placeholder="admin@shnoup.com" required>
                    <div class="invalid-feedback" id="email-error"></div>
                </div>
                
                <div class="form-group">
                    <label class="form-label" for="password">Password</label>
                    <input type="password" id="password" class="form-input" placeholder="••••••••" required>
                    <div class="invalid-feedback" id="password-error"></div>
                </div>
                
                <div class="login-actions">
                    <label style="display: flex; align-items: center; gap: 8px; cursor: pointer; color: var(--color-secondary-text);">
                        <input type="checkbox" id="remember" style="width: 16px; height: 16px; accent-color: var(--color-primary-blue);">
                        Remember Me
                    </label>
                    <a href="{{ route('password.request') }}" class="forgot">Forgot Password?</a>
                </div>
                
                <button type="submit" id="loginBtn" class="btn btn-primary btn-block">Log In</button>
                
                <a href="{{ route('login.otp') }}" class="btn btn-outline-primary btn-block" style="background-color: transparent; border: 1px solid var(--color-primary-blue); color: var(--color-primary-blue); text-decoration: none; display: block; text-align: center;">Login with OTP</a>
                
                <div style="text-align: center; margin-top: 20px; font-size: 0.9rem; color: var(--color-secondary-text);">
                    Don't have an account? <a href="{{ route('register') }}" style="color: var(--color-primary-blue); text-decoration: none; font-weight: 500;">Sign Up</a>
                </div>
            </div>

            <!-- Step 2: 2-Step OTP Verification (Shown for Business Users after Password Check) -->
            <div id="loginOtpSection" style="display: none;">
                <div style="text-align: center; margin-bottom: 20px;">
                    <div style="display: inline-flex; align-items: center; justify-content: center; width: 56px; height: 56px; border-radius: 50%; background: rgba(59, 130, 246, 0.12); color: var(--color-primary-blue); font-size: 1.5rem; margin-bottom: 12px;">
                        <i class="fa-solid fa-envelope-circle-check"></i>
                    </div>
                    <h3 style="font-size: 1.25rem; font-weight: 700; margin-bottom: 6px; color: var(--color-primary-text-light);">Email Verification Code</h3>
                    <p style="font-size: 0.88rem; color: var(--color-secondary-text); margin-bottom: 0;">
                        We sent a 6-digit access code to<br>
                        <strong id="displayOtpEmail" style="color: var(--color-primary-blue);">seller@shnoup.com</strong>
                    </p>
                </div>

                <div class="form-group" style="margin-bottom: 20px;">
                    <label class="form-label" for="login_otp" style="text-align: center; display: block;">6-Digit OTP Code</label>
                    <input type="text" id="login_otp" class="form-input" placeholder="123456" maxlength="6" inputmode="numeric" autocomplete="one-time-code" style="letter-spacing: 6px; font-size: 1.3rem; font-weight: 700; text-align: center;" required>
                    <div class="invalid-feedback" id="login_otp-error" style="text-align: center;"></div>
                </div>

                <button type="button" id="verifyOtpBtn" class="btn btn-primary btn-block">Verify & Log In</button>

                <div style="display: flex; justify-content: space-between; align-items: center; margin-top: 18px; font-size: 0.85rem;">
                    <a href="#" id="backToPasswordBtn" style="color: var(--color-secondary-text); text-decoration: none; font-weight: 500;">
                        <i class="fa-solid fa-arrow-left"></i> Change Email
                    </a>
                    <a href="#" id="resendOtpBtn" style="color: var(--color-primary-blue); text-decoration: none; font-weight: 600;">
                        <i class="fa-solid fa-rotate-right"></i> Resend Code
                    </a>
                </div>
            </div>
        </form>
    </div>

</body>
    
<script src="https://accounts.google.com/gsi/client" async defer></script>
<script type="text/javascript" src="https://appleid.cdn-apple.com/appleauth/static/jsapi/appleid/1/en_US/appleid.auth.js"></script>

<script>
    function decodeJwtResponse(token) {
        var base64Url = token.split('.')[1];
        var base64 = base64Url.replace(/-/g, '+').replace(/_/g, '/');
        var jsonPayload = decodeURIComponent(window.atob(base64).split('').map(function(c) {
            return '%' + ('00' + c.charCodeAt(0).toString(16)).slice(-2);
        }).join(''));

        return JSON.parse(jsonPayload);
    }

    // Google Login Callback
    function handleCredentialResponse(response) {
        const responsePayload = decodeJwtResponse(response.credential);
        
        submitSocialLogin('google', responsePayload.sub, responsePayload.email, responsePayload.name);
    }

    // Apple Login Configuration
    AppleID.auth.init({
        clientId : '{{ env("APPLE_CLIENT_ID", "YOUR_APPLE_CLIENT_ID") }}',
        scope : 'name email',
        redirectURI : '{{ env("APPLE_REDIRECT_URI", url("/")) }}',
        state : 'origin:web',
        usePopup : true
    });

    // Apple Login Success Callback
    document.addEventListener('AppleIDSignInOnSuccess', (event) => {
        const data = event.detail;
        if (data.authorization && data.authorization.id_token) {
            const responsePayload = decodeJwtResponse(data.authorization.id_token);
            let fullName = '';
            
            // Apple only sends the user object on the very first login
            if (data.user && data.user.name) {
                fullName = (data.user.name.firstName + ' ' + data.user.name.lastName).trim();
            }

            submitSocialLogin('apple', responsePayload.sub, responsePayload.email, fullName);
        }
    });

    // Apple Login Failure Callback
    document.addEventListener('AppleIDSignInOnFailure', (event) => {
        $('#authAlert').removeClass('alert-success d-none').addClass('alert-error').text('Apple login failed or was cancelled.').show();
    });

    // Shared AJAX call for social logins
    function submitSocialLogin(provider, socialId, email, fullName) {
        $.ajax({
            url: '/social-login',
            type: 'POST',
            data: {
                social_provider: provider,
                social_id: socialId,
                email: email,
                full_name: fullName,
                _token: $('meta[name="csrf-token"]').attr('content')
            },
            success: function(res) {
                if (res.success) {
                    $('#authAlert').removeClass('alert-error d-none').addClass('alert-success').text(res.message).show();
                    setTimeout(function () {
                        window.location.href = res.redirect;
                    }, 500);
                }
            },
            error: function(xhr) {
                const err = xhr.responseJSON;
                $('#authAlert').removeClass('alert-success d-none').addClass('alert-error').text((err && err.message) ? err.message : 'Social login failed.').show();
            }
        });
    }
</script>
</html>
