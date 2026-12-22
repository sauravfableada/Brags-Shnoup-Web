<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no">
    <title>Sign up to SHNOUP</title>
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
        .header-logo {
            height: 36px;
        }
        .header-logo-text {
            color: #249EF0;
            font-weight: 800;
            font-size: 22px;
        }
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
            display: flex;
            flex-direction: column;
        }
        h1 {
            font-size: 28px;
            font-weight: 800;
            line-height: 1.25;
            margin-bottom: 24px;
            color: #0F172A;
        }
        .btn-orange {
            display: block;
            width: 100%;
            padding: 15px;
            border-radius: 14px;
            background: #F59E0B;
            color: #FFFFFF;
            font-size: 16px;
            font-weight: 700;
            text-align: center;
            text-decoration: none;
            margin-bottom: 14px;
            box-shadow: 0 4px 14px rgba(245, 158, 11, 0.35);
        }
        .btn-google {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
            width: 100%;
            padding: 14px;
            border-radius: 14px;
            background: #FFFFFF;
            border: 1px solid #E2E8F0;
            color: #0F172A;
            font-size: 16px;
            font-weight: 700;
            text-decoration: none;
            margin-bottom: 24px;
        }
        .business-prompt {
            text-align: center;
            font-size: 14px;
            color: #334155;
            margin-bottom: 22px;
            line-height: 1.5;
        }
        .business-prompt a {
            color: #249EF0;
            font-weight: 600;
            text-decoration: none;
        }
        .terms-row {
            display: flex;
            align-items: flex-start;
            gap: 12px;
            font-size: 13px;
            color: #1E293B;
            margin-bottom: 20px;
            line-height: 1.45;
        }
        .terms-row input {
            width: 20px;
            height: 20px;
            margin-top: 2px;
            flex-shrink: 0;
        }
        .terms-row a {
            color: #0F172A;
            font-weight: 700;
            text-decoration: underline;
        }
        .disclaimer {
            font-size: 12px;
            color: #64748B;
            text-align: center;
            line-height: 1.5;
        }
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
            <h1>Sign up to SHNOUP. It's Free!</h1>

            <a href="{{ url('/customer/register') }}" class="btn-orange">Sign Up with Email</a>

            <button type="button" class="btn-google" onclick="startGoogleSignIn()" style="cursor:pointer;">
                <i class="fa-brands fa-google" style="color:#DB4437;"></i>
                <span>Sign up with Google</span>
            </button>

            <p class="business-prompt">
                Want to promote your business on SHNOUP?<br>
                <a href="{{ url('/register') }}">Create a SHNOUP Business account.</a>
            </p>

            <label class="terms-row">
                <input type="checkbox" id="agreeTerms" checked>
                <span>
                    By using "SHNOUP" you are agreeing to the SHNOUP
                    <a href="{{ url('/terms') }}">EULA &amp; Terms of Conditions</a> and
                    <a href="{{ url('/privacy-policy') }}">Privacy Policy</a>.
                </span>
            </label>

            <p class="disclaimer">
                SHNOUP is a discovery platform. Content, products, services and offers are provided by independent businesses. SHNOUP does not sell or endorse them and is not responsible for third-party transactions.
            </p>
        </div>
    </div>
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
                alert('Google Sign-In is not configured (missing GOOGLE_CLIENT_ID). Please use Sign Up with Email.');
            }
        }
    </script>
</body>
</html>
