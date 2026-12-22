<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Sign Up — SHNOUP</title>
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
            padding: 30px 22px;
        }
        h1 {
            font-size: 24px;
            font-weight: 800;
            color: #249EF0;
            text-align: center;
            margin-bottom: 12px;
        }
        .sub-links {
            text-align: center;
            font-size: 13px;
            color: #334155;
            margin-bottom: 22px;
            line-height: 1.6;
        }
        .sub-links a {
            color: #249EF0;
            font-weight: 700;
            text-decoration: underline;
        }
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
        .terms-row {
            display: flex;
            align-items: flex-start;
            gap: 10px;
            font-size: 13px;
            color: #1E293B;
            margin: 18px 0;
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
            margin-bottom: 16px;
        }
        .btn-orange:disabled { opacity: 0.6; cursor: not-allowed; }
        .alert {
            padding: 12px;
            border-radius: 10px;
            font-size: 14px;
            margin-bottom: 16px;
            display: none;
        }
        .alert-error { background: #FEE2E2; color: #991B1B; }
        .alert-success { background: #DCFCE7; color: #166534; }
        .disclaimer {
            font-size: 12px;
            color: #64748B;
            text-align: center;
            line-height: 1.5;
        }
        @media (min-width: 768px) {
            .card { padding: 38px 34px; }
        }
    </style>
</head>
<body>
    <header class="header">
        <a href="{{ url('/customer/register-options') }}" class="back-btn" aria-label="Back">
            <i class="fa-solid fa-arrow-left"></i>
        </a>
        <img src="{{ \App\Models\Setting::get('site_logo') ?: asset('images/logo.png') }}" alt="SHNOUP" class="header-logo" onerror="this.style.display='none'; document.getElementById('hdr-logo').style.display='block';">
        <span id="hdr-logo" class="header-logo-text" style="display:none;">SHNOUP</span>
    </header>

    <div class="card-wrap">
        <div class="card">
            <h1>It's Free to SHNOUP!</h1>
            <div class="sub-links">
                Have a SHNOUP Account? <a href="{{ url('/customer/login') }}">Log in here.</a><br>
                Want to promote your business on SHNOUP?<br>
                <a href="{{ url('/register') }}">Create a SHNOUP Business account.</a>
            </div>

            <div id="alertBox" class="alert"></div>

            <form id="registerForm">
                <div class="field">
                    <label>Full Name</label>
                    <div class="input-wrap">
                        <i class="fa-regular fa-user left-icon"></i>
                        <input type="text" id="name" placeholder="Enter your full name" required>
                    </div>
                </div>
                <div class="field">
                    <label>Email</label>
                    <div class="input-wrap">
                        <i class="fa-regular fa-envelope left-icon"></i>
                        <input type="email" id="email" placeholder="Enter your email" required>
                    </div>
                </div>
                <div class="field">
                    <label>Phone Number</label>
                    <div class="input-wrap">
                        <i class="fa-solid fa-phone left-icon"></i>
                        <input type="tel" id="phone" placeholder="Enter your phone number" required>
                    </div>
                </div>
                <div class="field">
                    <label>Create Password</label>
                    <div class="input-wrap">
                        <i class="fa-solid fa-lock left-icon"></i>
                        <input type="password" id="password" placeholder="Enter password" required minlength="6">
                        <button type="button" class="toggle-pw" onclick="togglePw()"><i class="fa-regular fa-eye-slash" id="pwIcon"></i></button>
                    </div>
                </div>
                <div class="field">
                    <label>Growth Partner Code (Optional)</label>
                    <div class="input-wrap">
                        <i class="fa-solid fa-ticket left-icon"></i>
                        <input type="text" id="partnerCode" placeholder="Enter partner code">
                    </div>
                </div>

                <label class="terms-row">
                    <input type="checkbox" id="termsCheck" required>
                    <span>
                        By using "SHNOUP" you are agreeing to the SHNOUP
                        <a href="{{ url('/terms') }}">EULA &amp; Terms of Conditions</a> and
                        <a href="{{ url('/privacy-policy') }}">Privacy Policy</a>.
                    </span>
                </label>

                <button type="submit" class="btn-orange" id="submitBtn">Sign Up</button>
            </form>

            <p class="disclaimer">
                SHNOUP is a discovery platform. Content, products, services and offers are provided by independent businesses. SHNOUP does not sell or endorse them and is not responsible for third-party transactions. Please check all details before purchasing.
            </p>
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

        document.getElementById('registerForm').addEventListener('submit', async function(e) {
            e.preventDefault();
            const btn = document.getElementById('submitBtn');
            const alertBox = document.getElementById('alertBox');
            alertBox.style.display = 'none';
            btn.disabled = true;
            btn.textContent = 'Signing Up...';

            try {
                const res = await fetch('/wp-json/brags/v1/customer/register', {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json', 'Accept': 'application/json' },
                    body: JSON.stringify({
                        full_name: document.getElementById('name').value.trim(),
                        email: document.getElementById('email').value.trim(),
                        phone: document.getElementById('phone').value.trim(),
                        password: document.getElementById('password').value,
                        account_type: 'shopper',
                        referral_code: document.getElementById('partnerCode').value.trim()
                    })
                });
                const data = await res.json();
                if (res.ok && data.status === 'success') {
                    if (data.data && data.data.token) {
                        localStorage.setItem('shnoup_customer_token', data.data.token);
                        localStorage.setItem('shnoup_customer_user', JSON.stringify(data.data.user || {}));
                        alertBox.className = 'alert alert-success';
                        alertBox.textContent = 'Registration successful! Redirecting to SHNOUP...';
                        alertBox.style.display = 'block';
                        setTimeout(() => window.location.href = '/app/search', 800);
                    } else {
                        alertBox.className = 'alert alert-success';
                        alertBox.textContent = 'Registration successful! Redirecting to login...';
                        alertBox.style.display = 'block';
                        setTimeout(() => window.location.href = '/customer/login', 1200);
                    }
                } else {
                    alertBox.className = 'alert alert-error';
                    alertBox.textContent = data.message || 'Registration failed.';
                    alertBox.style.display = 'block';
                }
            } catch (err) {
                alertBox.className = 'alert alert-error';
                alertBox.textContent = 'Network error. Please try again.';
                alertBox.style.display = 'block';
            } finally {
                btn.disabled = false;
                btn.textContent = 'Sign Up';
            }
        });
    </script>
</body>
</html>
