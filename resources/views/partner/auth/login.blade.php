@extends('layouts.partner')

@section('meta_title', 'Shnoup Growth Partner Login | Partner Portal')

@section('meta_tags')
    <meta name="title" content="Shnoup Growth Partner Login | Partner Portal">
    <meta name="description" content="Log in to your Shnoup Growth Partner account to access your partner portal, manage referrals and track your Growth Partner activity.">
    <meta name="robots" content="noindex, follow">
    <meta name="googlebot" content="noindex, follow">
    <link rel="canonical" href="https://business.shnoup.com/partner/login">

    <!-- Open Graph / Facebook -->
    <meta property="og:type" content="website">
    <meta property="og:site_name" content="SHNOUP Partner Portal">
    <meta property="og:url" content="https://business.shnoup.com/partner/login">
    <meta property="og:title" content="Shnoup Growth Partner Login | Partner Portal">
    <meta property="og:description" content="Log in to your Shnoup Growth Partner account to access your partner portal, manage referrals and track your Growth Partner activity.">

    <!-- Twitter -->
    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:title" content="Shnoup Growth Partner Login | Partner Portal">
    <meta name="twitter:description" content="Log in to your Shnoup Growth Partner account to access your partner portal, manage referrals and track your Growth Partner activity.">
@endsection

@section('styles')
<style>
    .login-wrapper {
        min-height: calc(100vh - 180px);
        display: flex;
        align-items: center;
        justify-content: center;
        padding: 40px 16px;
    }

    .login-card {
        background: #ffffff;
        border: 1px solid var(--color-border);
        border-radius: 16px;
        box-shadow: 0 10px 25px rgba(0, 0, 0, 0.05);
        max-width: 440px;
        width: 100%;
        padding: 36px 32px;
    }

    .login-header {
        text-align: center;
        margin-bottom: 24px;
    }

    .login-logo-link {
        display: inline-block;
        margin-bottom: 12px;
        text-decoration: none;
    }

    .login-logo-img {
        max-height: 52px;
        max-width: 200px;
        object-fit: contain;
        display: block;
        margin: 0 auto;
    }

    .login-logo-fallback {
        font-size: 1.8rem;
        font-weight: 800;
        color: var(--color-primary-blue);
        display: inline-flex;
        align-items: center;
        gap: 10px;
    }

    .login-title {
        font-size: 1.25rem;
        font-weight: 700;
        color: var(--color-primary-text);
        margin-bottom: 6px;
    }

    .login-subtitle {
        font-size: 0.85rem;
        color: var(--color-secondary-text);
    }

    .auth-tab-group {
        display: flex;
        background: #F1F5F9;
        border-radius: 10px;
        padding: 4px;
        margin-bottom: 22px;
        gap: 4px;
    }

    .auth-tab-btn {
        flex: 1;
        border: none;
        background: transparent;
        padding: 9px 12px;
        font-size: 0.88rem;
        font-weight: 600;
        font-family: var(--font-main);
        color: var(--color-secondary-text);
        border-radius: 8px;
        cursor: pointer;
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 6px;
        transition: all 0.2s;
    }

    .auth-tab-btn.active {
        background: #FFFFFF;
        color: var(--color-primary-text);
        box-shadow: 0 2px 6px rgba(0, 0, 0, 0.06);
    }

    .otp-digit-inputs {
        display: flex;
        gap: 8px;
        justify-content: center;
        margin: 18px 0;
    }

    .otp-digit-inputs input {
        width: 48px;
        height: 52px;
        text-align: center;
        font-size: 1.4rem;
        font-weight: 700;
        border: 2px solid var(--color-border);
        border-radius: 10px;
        background: #F8FAFC;
        color: var(--color-primary-text);
        transition: all 0.2s;
    }

    .otp-digit-inputs input:focus {
        border-color: var(--color-primary-blue);
        background: #FFFFFF;
        box-shadow: 0 0 0 3px rgba(43, 158, 245, 0.15);
        outline: none;
    }

    .form-group {
        margin-bottom: 18px;
    }

    .form-label {
        display: block;
        font-size: 0.85rem;
        font-weight: 600;
        color: var(--color-primary-text);
        margin-bottom: 6px;
    }

    .form-control {
        width: 100%;
        height: 44px;
        padding: 10px 14px;
        border-radius: 10px;
        border: 1px solid var(--color-border);
        background-color: #F8FAFC;
        font-family: var(--font-main);
        font-size: 0.9rem;
        color: var(--color-primary-text);
        transition: all 0.2s;
    }

    .form-control:focus {
        outline: none;
        border-color: var(--color-primary-blue);
        background-color: #ffffff;
        box-shadow: 0 0 0 3px rgba(43, 158, 245, 0.15);
    }

    .form-options {
        display: flex;
        align-items: center;
        justify-content: space-between;
        margin-bottom: 24px;
        font-size: 0.85rem;
    }

    .remember-me {
        display: flex;
        align-items: center;
        gap: 8px;
        cursor: pointer;
        color: var(--color-secondary-text);
    }

    .remember-me input[type="checkbox"] {
        cursor: pointer;
    }

    .btn-submit {
        width: 100%;
        height: 46px;
        background-color: var(--color-primary-blue);
        color: #ffffff;
        border: none;
        border-radius: 10px;
        font-family: var(--font-main);
        font-size: 0.95rem;
        font-weight: 600;
        cursor: pointer;
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 8px;
        transition: background 0.2s, transform 0.1s;
    }

    .btn-submit:hover {
        background-color: #1a8ce0;
    }

    .btn-submit:active {
        transform: scale(0.99);
    }

    .btn-submit:disabled {
        opacity: 0.7;
        cursor: not-allowed;
    }

    .alert {
        padding: 12px 14px;
        border-radius: 10px;
        font-size: 0.85rem;
        display: flex;
        align-items: flex-start;
        gap: 10px;
        margin-bottom: 18px;
    }

    .alert-danger {
        background: #FEF2F2;
        border: 1px solid #FCA5A5;
        color: #991B1B;
    }

    .alert-success {
        background: #ECFDF5;
        border: 1px solid #6EE7B7;
        color: #065F46;
    }
</style>
@endsection

@section('content')
@php
    $siteLogo = \App\Models\Setting::get('site_logo');
    $siteName = \App\Models\Setting::get('site_name', 'SHNOUP');
@endphp
<div class="login-wrapper">
    <div class="login-card">
        <div class="login-header">
            <a href="{{ url('/') }}" class="login-logo-link" title="Return to {{ $siteName }}">
                @if($siteLogo)
                    <img src="{{ $siteLogo }}" alt="{{ $siteName }}" class="login-logo-img">
                @else
                    <div class="login-logo-fallback">
                        <i class="fa-solid fa-handshake-angle"></i> {{ $siteName }}
                    </div>
                @endif
            </a>
            <h1 class="login-title">Shnoup Growth Partner Login</h1>
            <p class="login-subtitle">Sign in to track your referred businesses & commissions</p>
        </div>

        @if ($errors->any())
        <div class="alert alert-danger" style="margin-bottom: 20px;">
            <i class="fa-solid fa-circle-exclamation"></i>
            <div>
                @foreach ($errors->all() as $err)
                <div>{{ $err }}</div>
                @endforeach
            </div>
        </div>
        @endif

        <div class="auth-tab-group">
            <button type="button" class="auth-tab-btn active" id="tabOtpBtn" onclick="switchLoginMode('otp')">
                <i class="fa-solid fa-envelope-open-text"></i> Email OTP
            </button>
            <button type="button" class="auth-tab-btn" id="tabPasswordBtn" onclick="switchLoginMode('password')">
                <i class="fa-solid fa-key"></i> Password
            </button>
        </div>

        <div id="otpAlert" style="display: none;" class="alert">
            <i class="fa-solid fa-circle-info" id="otpAlertIcon"></i>
            <span id="otpAlertMsg"></span>
        </div>

        <!-- ================= MODE 1: EMAIL OTP LOGIN ================= -->
        <div id="otpSection">
            <!-- Step 1: Email Input -->
            <div id="otpStep1">
                <div class="form-group">
                    <label for="otpEmail" class="form-label">Partner Email Address</label>
                    <input type="email" id="otpEmail" class="form-control" placeholder="partner@domain.com" autofocus>
                </div>
                <button type="button" id="sendOtpBtn" class="btn-submit" onclick="requestPartnerOtp()">
                    <i class="fa-solid fa-paper-plane"></i> Send Login Code
                </button>
            </div>

            <!-- Step 2: Code Verification -->
            <div id="otpStep2" style="display: none;">
                <p style="font-size: 0.85rem; color: var(--color-secondary-text); text-align: center; margin-bottom: 12px;">
                    Enter the 6-digit verification code sent to <strong id="sentEmailLabel" style="color: var(--color-primary-text);"></strong>
                </p>

                <div class="otp-digit-inputs">
                    <input type="text" maxlength="1" class="otp-digit" inputmode="numeric" pattern="[0-9]*" autofocus>
                    <input type="text" maxlength="1" class="otp-digit" inputmode="numeric" pattern="[0-9]*">
                    <input type="text" maxlength="1" class="otp-digit" inputmode="numeric" pattern="[0-9]*">
                    <input type="text" maxlength="1" class="otp-digit" inputmode="numeric" pattern="[0-9]*">
                    <input type="text" maxlength="1" class="otp-digit" inputmode="numeric" pattern="[0-9]*">
                    <input type="text" maxlength="1" class="otp-digit" inputmode="numeric" pattern="[0-9]*">
                </div>

                <button type="button" id="verifyOtpBtn" class="btn-submit" onclick="verifyPartnerOtp()" style="margin-bottom: 10px;">
                    <i class="fa-solid fa-arrow-right-to-bracket"></i> Verify & Sign In
                </button>

                <div style="display: flex; justify-content: space-between; align-items: center; font-size: 0.82rem; margin-top: 12px;">
                    <a href="javascript:void(0)" onclick="resendPartnerOtp()" id="resendOtpLink" style="color: var(--color-primary-blue); text-decoration: none; font-weight: 500;">
                        <i class="fa-solid fa-rotate-right"></i> Resend Code
                    </a>
                    <a href="javascript:void(0)" onclick="resetOtpStep()" style="color: var(--color-secondary-text); text-decoration: none;">
                        Change Email
                    </a>
                </div>
            </div>
        </div>

        <!-- ================= MODE 2: PASSWORD LOGIN ================= -->
        <div id="passwordSection" style="display: none;">
            <form action="{{ route('partner.login.submit') }}" method="POST">
                @csrf

                <div class="form-group">
                    <label for="passwordEmail" class="form-label">Partner Email Address</label>
                    <input type="email" id="passwordEmail" name="email" class="form-control" value="{{ old('email') }}" required placeholder="partner@domain.com">
                </div>

                <div class="form-group">
                    <label for="password" class="form-label">Password</label>
                    <input type="password" id="password" name="password" class="form-control" required placeholder="Enter your password">
                </div>

                <div class="form-options">
                    <label class="remember-me">
                        <input type="checkbox" name="remember" value="1" {{ old('remember') ? 'checked' : '' }}>
                        <span>Remember me</span>
                    </label>
                </div>

                <button type="submit" class="btn-submit">
                    <i class="fa-solid fa-arrow-right-to-bracket"></i> Sign In to Dashboard
                </button>
            </form>
        </div>

        <div style="text-align: center; margin-top: 24px; padding-top: 18px; border-top: 1px solid var(--color-border); font-size: 0.85rem;">
            <a href="{{ url('/') }}" style="color: var(--color-secondary-text); display: inline-flex; align-items: center; gap: 6px; text-decoration: none;">
                <i class="fa-solid fa-arrow-left"></i> Return to {{ $siteName }}
            </a>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script>
    const csrfToken = document.querySelector('meta[name="csrf-token"]').getAttribute('content');
    let currentPartnerEmail = '';

    function switchLoginMode(mode) {
        const tabOtp = document.getElementById('tabOtpBtn');
        const tabPass = document.getElementById('tabPasswordBtn');
        const otpSec = document.getElementById('otpSection');
        const passSec = document.getElementById('passwordSection');

        hideOtpAlert();

        if (mode === 'otp') {
            tabOtp.classList.add('active');
            tabPass.classList.remove('active');
            otpSec.style.display = 'block';
            passSec.style.display = 'none';
            document.getElementById('otpEmail').focus();
        } else {
            tabPass.classList.add('active');
            tabOtp.classList.remove('active');
            otpSec.style.display = 'none';
            passSec.style.display = 'block';
            const passEmail = document.getElementById('passwordEmail');
            if (!passEmail.value && currentPartnerEmail) {
                passEmail.value = currentPartnerEmail;
            }
            passEmail.focus();
        }
    }

    function showOtpAlert(msg, type) {
        const alertBox = document.getElementById('otpAlert');
        const msgBox = document.getElementById('otpAlertMsg');
        const icon = document.getElementById('otpAlertIcon');

        alertBox.className = 'alert ' + (type === 'success' ? 'alert-success' : 'alert-danger');
        icon.className = 'fa-solid ' + (type === 'success' ? 'fa-circle-check' : 'fa-circle-exclamation');
        msgBox.textContent = msg;
        alertBox.style.display = 'flex';
    }

    function hideOtpAlert() {
        document.getElementById('otpAlert').style.display = 'none';
    }

    function requestPartnerOtp() {
        const email = document.getElementById('otpEmail').value.trim();
        if (!email) {
            showOtpAlert('Please enter your Growth Partner email address.', 'error');
            return;
        }

        const btn = document.getElementById('sendOtpBtn');
        btn.disabled = true;
        btn.innerHTML = '<i class="fa-solid fa-spinner fa-spin"></i> Sending code...';
        hideOtpAlert();

        fetch("{{ route('partner.login.otp.request') }}", {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': csrfToken,
                'Accept': 'application/json'
            },
            body: JSON.stringify({ email: email })
        })
        .then(res => res.json().then(data => ({ status: res.status, body: data })))
        .then(({ status, body }) => {
            btn.disabled = false;
            btn.innerHTML = '<i class="fa-solid fa-paper-plane"></i> Send Login Code';

            if (body.success) {
                currentPartnerEmail = email;
                document.getElementById('sentEmailLabel').textContent = email;
                document.getElementById('otpStep1').style.display = 'none';
                document.getElementById('otpStep2').style.display = 'block';
                showOtpAlert(body.message, 'success');

                const digits = document.querySelectorAll('.otp-digit');
                digits.forEach(d => d.value = '');
                digits[0].focus();
            } else {
                showOtpAlert(body.message || 'Unable to send OTP. Please check your email.', 'error');
            }
        })
        .catch(err => {
            btn.disabled = false;
            btn.innerHTML = '<i class="fa-solid fa-paper-plane"></i> Send Login Code';
            showOtpAlert('A network error occurred. Please try again.', 'error');
        });
    }

    function resendPartnerOtp() {
        const resendLink = document.getElementById('resendOtpLink');
        resendLink.innerHTML = '<i class="fa-solid fa-spinner fa-spin"></i> Resending...';

        fetch("{{ route('partner.login.otp.request') }}", {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': csrfToken,
                'Accept': 'application/json'
            },
            body: JSON.stringify({ email: currentPartnerEmail })
        })
        .then(res => res.json())
        .then(body => {
            resendLink.innerHTML = '<i class="fa-solid fa-rotate-right"></i> Resend Code';
            showOtpAlert(body.message, body.success ? 'success' : 'error');
        })
        .catch(() => {
            resendLink.innerHTML = '<i class="fa-solid fa-rotate-right"></i> Resend Code';
            showOtpAlert('Failed to resend code.', 'error');
        });
    }

    function resetOtpStep() {
        hideOtpAlert();
        document.getElementById('otpStep2').style.display = 'none';
        document.getElementById('otpStep1').style.display = 'block';
        document.getElementById('otpEmail').focus();
    }

    function getEnteredOtp() {
        const digits = document.querySelectorAll('.otp-digit');
        let code = '';
        digits.forEach(d => code += d.value.trim());
        return code;
    }

    function verifyPartnerOtp() {
        const code = getEnteredOtp();
        if (code.length !== 6) {
            showOtpAlert('Please enter the complete 6-digit verification code.', 'error');
            return;
        }

        const btn = document.getElementById('verifyOtpBtn');
        btn.disabled = true;
        btn.innerHTML = '<i class="fa-solid fa-spinner fa-spin"></i> Verifying...';
        hideOtpAlert();

        fetch("{{ route('partner.login.otp.verify') }}", {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': csrfToken,
                'Accept': 'application/json'
            },
            body: JSON.stringify({
                email: currentPartnerEmail,
                code: code,
                remember: true
            })
        })
        .then(res => res.json().then(data => ({ status: res.status, body: data })))
        .then(({ status, body }) => {
            if (body.success) {
                showOtpAlert(body.message, 'success');
                btn.innerHTML = '<i class="fa-solid fa-check"></i> Redirecting...';
                setTimeout(() => {
                    window.location.href = body.redirect;
                }, 400);
            } else {
                btn.disabled = false;
                btn.innerHTML = '<i class="fa-solid fa-arrow-right-to-bracket"></i> Verify & Sign In';
                showOtpAlert(body.message || 'Invalid code.', 'error');
            }
        })
        .catch(() => {
            btn.disabled = false;
            btn.innerHTML = '<i class="fa-solid fa-arrow-right-to-bracket"></i> Verify & Sign In';
            showOtpAlert('A network error occurred while verifying.', 'error');
        });
    }

    document.addEventListener('DOMContentLoaded', function () {
        const digits = document.querySelectorAll('.otp-digit');

        digits.forEach((input, index) => {
            input.addEventListener('input', function () {
                const val = this.value.replace(/[^0-9]/g, '');
                this.value = val ? val[0] : '';
                if (val && index < digits.length - 1) {
                    digits[index + 1].focus();
                }
                if (getEnteredOtp().length === 6) {
                    verifyPartnerOtp();
                }
            });

            input.addEventListener('keydown', function (e) {
                if (e.key === 'Backspace' && !this.value && index > 0) {
                    digits[index - 1].focus();
                }
                if (e.key === 'Enter') {
                    e.preventDefault();
                    verifyPartnerOtp();
                }
            });

            input.addEventListener('paste', function (e) {
                e.preventDefault();
                const pasteData = (e.clipboardData || window.clipboardData).getData('text').trim().replace(/[^0-9]/g, '');
                if (pasteData) {
                    for (let i = 0; i < digits.length; i++) {
                        digits[i].value = pasteData[i] || '';
                    }
                    if (pasteData.length >= digits.length) {
                        digits[digits.length - 1].focus();
                        verifyPartnerOtp();
                    } else {
                        digits[Math.min(pasteData.length, digits.length - 1)].focus();
                    }
                }
            });
        });

        const otpEmail = document.getElementById('otpEmail');
        if (otpEmail) {
            otpEmail.addEventListener('keydown', function (e) {
                if (e.key === 'Enter') {
                    e.preventDefault();
                    requestPartnerOtp();
                }
            });
        }
    });
</script>
@endsection
