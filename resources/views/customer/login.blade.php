<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Log In — SHNOUP</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <style>
        * { box-sizing: border-box; margin: 0; padding: 0; }
        body {
            font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, Helvetica, Arial, sans-serif;
            background-color: #1B2432;
            min-height: 100vh;
            display: flex;
            flex-direction: column;
        }
        .header {
            padding: 18px 20px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            max-width: 560px;
            width: 100%;
            margin: 0 auto;
        }
        .back-btn {
            width: 42px;
            height: 42px;
            border-radius: 50%;
            background: #249EF0;
            color: #FFFFFF;
            display: flex;
            align-items: center;
            justify-content: center;
            text-decoration: none;
            font-size: 18px;
        }
        .header-logo { height: 36px; }
        .header-logo-text { color: #249EF0; font-weight: 800; font-size: 22px; }
        .card-wrap {
            flex: 1;
            display: flex;
            justify-content: center;
            padding: 12px 16px 28px;
        }
        .card {
            background: #FFFFFF;
            color: #0F172A;
            width: 100%;
            max-width: 480px;
            border-radius: 28px;
            padding: 32px 24px;
        }
        h1 {
            font-size: 28px;
            font-weight: 800;
            line-height: 1.25;
            margin-bottom: 14px;
            color: #0F172A;
        }
        .sub-text {
            text-align: center;
            font-size: 14px;
            color: #0F172A;
            font-weight: 600;
            margin-bottom: 24px;
            line-height: 1.5;
        }
        .sub-text a { color: #249EF0; text-decoration: none; font-weight: 700; }
        .field { margin-bottom: 16px; }
        .field label {
            display: block;
            font-size: 14px;
            font-weight: 700;
            color: #0F172A;
            margin-bottom: 6px;
        }
        .input-wrap {
            position: relative;
            display: flex;
            align-items: center;
        }
        .input-wrap i.left-icon {
            position: absolute;
            left: 14px;
            color: #64748B;
            font-size: 15px;
        }
        .input-wrap input {
            width: 100%;
            padding: 13px 40px 13px 40px;
            border: 1px solid #CBD5E1;
            border-radius: 12px;
            font-size: 15px;
            outline: none;
        }
        .input-wrap input:focus { border-color: #249EF0; }
        .toggle-pw {
            position: absolute;
            right: 14px;
            background: none;
            border: none;
            color: #64748B;
            cursor: pointer;
            font-size: 15px;
        }
        .forgot-row {
            text-align: right;
            margin-bottom: 16px;
        }
        .forgot-row a {
            color: #249EF0;
            font-size: 14px;
            font-weight: 600;
            text-decoration: underline;
        }
        .terms-row {
            display: flex;
            align-items: flex-start;
            gap: 10px;
            font-size: 13px;
            color: #1E293B;
            margin-bottom: 20px;
            line-height: 1.45;
        }
        .terms-row input { width: 18px; height: 18px; margin-top: 2px; flex-shrink: 0; }
        .terms-row a { color: #0F172A; font-weight: 700; text-decoration: underline; }
        .btn-orange {
            width: 100%;
            padding: 15px;
            border-radius: 14px;
            background: #F59E0B;
            color: #FFFFFF;
            font-size: 16px;
            font-weight: 700;
            border: none;
            cursor: pointer;
        }
        .btn-orange:disabled { opacity: 0.6; cursor: not-allowed; }
        .or-divider {
            display: flex;
            align-items: center;
            gap: 12px;
            margin: 18px 0;
            color: #64748B;
            font-size: 13px;
            font-weight: 700;
        }
        .or-divider::before, .or-divider::after {
            content: "";
            flex: 1;
            height: 1px;
            background: #E2E8F0;
        }
        .btn-otp {
            width: 100%;
            padding: 13px 16px;
            border-radius: 14px;
            background: #FFFFFF;
            color: #249EF0;
            border: 1.5px solid #249EF0;
            font-size: 15px;
            font-weight: 700;
            cursor: pointer;
            margin-bottom: 18px;
        }
        .footer-terms {
            text-align: center;
            font-size: 12px;
            color: #0F172A;
            line-height: 1.5;
        }
        .footer-terms a { color: #0F172A; font-weight: 700; text-decoration: underline; }
        .alert {
            padding: 12px;
            border-radius: 10px;
            font-size: 14px;
            margin-bottom: 16px;
            display: none;
        }
        .alert-error { background: #FEE2E2; color: #991B1B; }
        .alert-success { background: #DCFCE7; color: #166534; }
        @media (min-width: 768px) {
            .card { padding: 40px 36px; }
        }
    </style>
</head>
<body>
    <header class="header">
        <a href="{{ url('/app') }}" class="back-btn" aria-label="Back">
            <i class="fa-solid fa-arrow-left"></i>
        </a>
        <img src="{{ \App\Models\Setting::get('site_logo') ?: asset('images/logo.png') }}" alt="SHNOUP" class="header-logo" onerror="this.style.display='none'; document.getElementById('hdr-logo').style.display='block';">
        <span id="hdr-logo" class="header-logo-text" style="display:none;">SHNOUP</span>
    </header>

    <div class="card-wrap">
        <div class="card">
            <h1>Log in to Start Shnouping...</h1>
            <p class="sub-text">
                Don't have an Account?<br>
                <a href="{{ url('/customer/register-options') }}">Sign up For Free here.</a><br>
                Open to everyone!
            </p>

            <div id="alertBox" class="alert"></div>

            <form id="loginForm">
                <div class="field">
                    <label>Email</label>
                    <div class="input-wrap">
                        <i class="fa-regular fa-envelope left-icon"></i>
                        <input type="email" id="email" placeholder="Enter your email" required>
                    </div>
                </div>
                <div class="field">
                    <label>Password</label>
                    <div class="input-wrap">
                        <i class="fa-solid fa-lock left-icon"></i>
                        <input type="password" id="password" placeholder="Enter your password" required>
                        <button type="button" class="toggle-pw" onclick="togglePw()"><i class="fa-regular fa-eye-slash" id="pwIcon"></i></button>
                    </div>
                </div>

                <div class="forgot-row">
                    <a href="{{ route('password.request') }}">Forgotten Password?</a>
                </div>

                <label class="terms-row">
                    <input type="checkbox" id="termsCheck" required>
                    <span>
                        By using "SHNOUP" you are agreeing to the SHNOUP
                        <a href="{{ url('/terms') }}">EULA &amp; Terms of Conditions</a> and
                        <a href="{{ url('/privacy-policy') }}">Privacy Policy</a>.
                    </span>
                </label>

                <button type="submit" class="btn-orange" id="loginBtn">Log in with Email</button>

                <div class="or-divider">OR</div>

                <button type="button" class="btn-otp" id="requestOtpBtn" onclick="requestOtpLogin()">
                    Log in using OTP / Access Code
                </button>

                <button type="button" class="btn-otp" style="border-color:#E2E8F0; color:#0F172A; display:flex; align-items:center; justify-content:center; gap:10px;" onclick="startGoogleSignIn()">
                    <i class="fa-brands fa-google" style="color:#DB4437;"></i>
                    <span>Continue with Google</span>
                </button>

                <p class="footer-terms">
                    By using "SHNOUP" you are agreeing to the SHNOUP
                    <a href="{{ url('/terms') }}">EULA &amp; Terms of Conditions</a> and
                    <a href="{{ url('/privacy-policy') }}">Privacy Policy</a>.
                </p>
            </form>

            <form id="otpForm" style="display:none;">
                <div class="field">
                    <label>Enter 6-Digit Verification Code</label>
                    <div class="input-wrap">
                        <i class="fa-solid fa-key left-icon"></i>
                        <input type="text" id="otpCode" placeholder="Enter 6-digit code" maxlength="6" required>
                    </div>
                </div>
                <button type="submit" class="btn-orange" id="otpBtn">Verify &amp; Log In</button>
            </form>
        </div>
    </div>

    <script>
        function togglePw() {
            const pw = document.getElementById('password');
            const icon = document.getElementById('pwIcon');
            if (pw.type === 'password') {
                pw.type = 'text';
                icon.classList.replace('fa-eye-slash', 'fa-eye');
            } else {
                pw.type = 'password';
                icon.classList.replace('fa-eye', 'fa-eye-slash');
            }
        }

        let pendingEmail = '';

        async function requestOtpLogin() {
            const email = document.getElementById('email').value.trim();
            const alertBox = document.getElementById('alertBox');
            if (!email) {
                alertBox.className = 'alert alert-error';
                alertBox.textContent = 'Please enter your email address first.';
                alertBox.style.display = 'block';
                return;
            }
            const btn = document.getElementById('requestOtpBtn');
            btn.disabled = true;
            btn.textContent = 'Sending OTP...';
            try {
                const res = await fetch('/wp-json/brags/v1/customer/login-code/request', {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json', 'Accept': 'application/json' },
                    body: JSON.stringify({ email })
                });
                const data = await res.json();
                if (res.ok && data.status === 'success') {
                    pendingEmail = email;
                    document.getElementById('loginForm').style.display = 'none';
                    document.getElementById('otpForm').style.display = 'block';
                    alertBox.className = 'alert alert-success';
                    alertBox.textContent = data.message || 'Verification code sent to your email.';
                    alertBox.style.display = 'block';
                } else {
                    alertBox.className = 'alert alert-error';
                    alertBox.textContent = data.message || 'Could not send OTP.';
                    alertBox.style.display = 'block';
                }
            } catch (err) {
                alertBox.className = 'alert alert-error';
                alertBox.textContent = 'Network error. Please try again.';
                alertBox.style.display = 'block';
            } finally {
                btn.disabled = false;
                btn.textContent = 'Log in using OTP / Access Code';
            }
        }

        document.getElementById('loginForm').addEventListener('submit', async function(e) {
            e.preventDefault();
            const btn = document.getElementById('loginBtn');
            const alertBox = document.getElementById('alertBox');
            alertBox.style.display = 'none';
            btn.disabled = true;
            btn.textContent = 'Logging in...';

            const email = document.getElementById('email').value.trim();
            const password = document.getElementById('password').value;

            try {
                const res = await fetch('/wp-json/brags/v1/customer/login', {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json', 'Accept': 'application/json' },
                    body: JSON.stringify({ email, password })
                });
                const data = await res.json();
                if (res.ok && data.status === 'success') {
                    if (data.data && data.data.token) {
                        localStorage.setItem('shnoup_customer_token', data.data.token);
                        localStorage.setItem('shnoup_customer_user', JSON.stringify(data.data.user || {}));
                        alertBox.className = 'alert alert-success';
                        alertBox.textContent = 'Login successful! Redirecting...';
                        alertBox.style.display = 'block';
                        setTimeout(() => window.location.href = '/app/search', 800);
                    } else {
                        pendingEmail = email;
                        document.getElementById('loginForm').style.display = 'none';
                        document.getElementById('otpForm').style.display = 'block';
                        alertBox.className = 'alert alert-success';
                        alertBox.textContent = data.message || 'Verification code sent to your email.';
                        alertBox.style.display = 'block';
                    }
                } else {
                    alertBox.className = 'alert alert-error';
                    alertBox.textContent = data.message || 'Invalid email or password.';
                    alertBox.style.display = 'block';
                }
            } catch (err) {
                alertBox.className = 'alert alert-error';
                alertBox.textContent = 'Network error. Please try again.';
                alertBox.style.display = 'block';
            } finally {
                btn.disabled = false;
                btn.textContent = 'Log In';
            }
        });

        document.getElementById('otpForm').addEventListener('submit', async function(e) {
            e.preventDefault();
            const btn = document.getElementById('otpBtn');
            const alertBox = document.getElementById('alertBox');
            btn.disabled = true;
            btn.textContent = 'Verifying...';

            try {
                const res = await fetch('/wp-json/brags/v1/customer/login-code/verify', {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json', 'Accept': 'application/json' },
                    body: JSON.stringify({
                        email: pendingEmail,
                        code: document.getElementById('otpCode').value.trim()
                    })
                });
                const data = await res.json();
                if (res.ok && data.status === 'success' && data.data && data.data.token) {
                    localStorage.setItem('shnoup_customer_token', data.data.token);
                    localStorage.setItem('shnoup_customer_user', JSON.stringify(data.data.user || {}));
                    alertBox.className = 'alert alert-success';
                    alertBox.textContent = 'Verified! Redirecting...';
                    alertBox.style.display = 'block';
                    setTimeout(() => window.location.href = '/app', 800);
                } else {
                    alertBox.className = 'alert alert-error';
                    alertBox.textContent = data.message || 'Invalid verification code.';
                    alertBox.style.display = 'block';
                }
            } catch (err) {
                alertBox.className = 'alert alert-error';
                alertBox.textContent = 'Network error. Please try again.';
                alertBox.style.display = 'block';
            } finally {
                btn.disabled = false;
                btn.textContent = 'Verify & Log In';
            }
        });
    </script>
    <script src="https://accounts.google.com/gsi/client" async defer></script>
    <script>
        function startGoogleSignIn() {
            const clientId = @json(config('services.google.client_id') ?? env('GOOGLE_CLIENT_ID', ''));
            if (window.google && google.accounts && google.accounts.id && clientId) {
                google.accounts.id.initialize({
                    client_id: clientId,
                    callback: async (response) => {
                        try {
                            const res = await fetch('/wp-json/brags/v1/customer/social-login', {
                                method: 'POST',
                                headers: { 'Content-Type': 'application/json', 'Accept': 'application/json' },
                                body: JSON.stringify({ provider: 'google', id_token: response.credential })
                            });
                            const data = await res.json();
                            if (res.ok && data.status === 'success' && data.data && data.data.token) {
                                localStorage.setItem('shnoup_customer_token', data.data.token);
                                localStorage.setItem('shnoup_customer_user', JSON.stringify(data.data.user || {}));
                                window.location.href = '/app/search';
                            } else {
                                alert(data.message || 'Google sign-in failed.');
                            }
                        } catch (e) {
                            alert('Network error during Google sign-in.');
                        }
                    }
                });
                google.accounts.id.prompt();
            } else {
                alert('Google Sign-In is not configured (missing GOOGLE_CLIENT_ID).');
            }
        }
    </script>
</body>
</html>
