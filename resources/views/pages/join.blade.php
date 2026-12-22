<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    @php
        $siteLogo = \App\Models\Setting::get('site_logo');
        $siteFavicon = \App\Models\Setting::get('site_favicon');
        $siteName = \App\Models\Setting::get('site_name', 'SHNOUP');
    @endphp
    @if($siteFavicon)
    <link rel="icon" type="image/png" href="{{ $siteFavicon }}">
    @endif
    <title>Join {{ $siteName }} | Video Discovery & Shopping</title>
    <meta name="description" content="Discover products and services through short videos on {{ $siteName }}.">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        :root {
            --color-bg-dark: #0F172A;
            --color-primary-blue: #2B9EF5;
            --color-accent-orange: #FF9C00;
            --color-card-bg: #1E293B;
            --color-text-main: #FFFFFF;
            --color-text-muted: #94A3B8;
            --font-main: 'Poppins', sans-serif;
        }

        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }

        body {
            font-family: var(--font-main);
            background-color: var(--color-bg-dark);
            color: var(--color-text-main);
            min-height: 100vh;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            padding: 24px 16px;
            background-image: radial-gradient(circle at 50% 20%, rgba(43, 158, 245, 0.15) 0%, transparent 60%);
        }

        .join-card {
            background-color: var(--color-card-bg);
            border: 1px solid rgba(255, 255, 255, 0.1);
            border-radius: 20px;
            padding: 40px 32px;
            max-width: 520px;
            width: 100%;
            text-align: center;
            box-shadow: 0 20px 50px rgba(0, 0, 0, 0.35);
        }

        .join-logo {
            font-size: 2rem;
            font-weight: 800;
            color: var(--color-primary-blue);
            margin-bottom: 12px;
            display: inline-flex;
            align-items: center;
            gap: 10px;
        }

        .join-title {
            font-size: 1.6rem;
            font-weight: 700;
            margin-bottom: 10px;
            line-height: 1.3;
        }

        .join-subtitle {
            font-size: 0.95rem;
            color: var(--color-text-muted);
            margin-bottom: 24px;
            line-height: 1.5;
        }

        .referral-badge {
            background: rgba(43, 158, 245, 0.12);
            border: 1px dashed rgba(43, 158, 245, 0.4);
            border-radius: 12px;
            padding: 14px 18px;
            margin-bottom: 28px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
            flex-wrap: wrap;
        }

        .ref-info {
            text-align: left;
        }

        .ref-info span {
            font-size: 0.75rem;
            color: var(--color-text-muted);
            display: block;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        .ref-info strong {
            font-family: monospace;
            font-size: 1.1rem;
            color: #38BDF8;
        }

        .btn-copy-code {
            background: var(--color-primary-blue);
            color: #ffffff;
            border: none;
            border-radius: 8px;
            padding: 8px 14px;
            font-size: 0.85rem;
            font-weight: 600;
            cursor: pointer;
            display: inline-flex;
            align-items: center;
            gap: 6px;
            transition: all 0.2s;
            font-family: var(--font-main);
        }

        .btn-copy-code:hover {
            background: #1a8ce0;
        }

        .cta-buttons {
            display: flex;
            flex-direction: column;
            gap: 12px;
        }

        .btn-cta {
            width: 100%;
            height: 50px;
            border-radius: 12px;
            font-size: 0.95rem;
            font-weight: 600;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
            text-decoration: none;
            transition: all 0.2s;
            font-family: var(--font-main);
        }

        .btn-business {
            background: var(--color-primary-blue);
            color: #ffffff;
        }

        .btn-business:hover {
            background: #1a8ce0;
            transform: translateY(-1px);
        }

        .btn-app {
            background: rgba(255, 255, 255, 0.08);
            color: #ffffff;
            border: 1px solid rgba(255, 255, 255, 0.15);
        }

        .btn-app:hover {
            background: rgba(255, 255, 255, 0.15);
            transform: translateY(-1px);
        }

        .join-footer {
            margin-top: 24px;
            font-size: 0.8rem;
            color: var(--color-text-muted);
        }
    </style>
</head>
<body>

    <div class="join-card">
        <a href="{{ url('/') }}" style="display: inline-block; margin-bottom: 16px; text-decoration: none;" title="{{ $siteName }}">
            @if($siteLogo)
                <img src="{{ $siteLogo }}" alt="{{ $siteName }}" style="max-height: 52px; max-width: 200px; object-fit: contain; display: block; margin: 0 auto;">
            @else
                <div class="join-logo">
                    <i class="fa-solid fa-handshake-angle"></i> {{ $siteName }}
                </div>
            @endif
        </a>

        <h1 class="join-title">Welcome to {{ $siteName }}</h1>
        <p class="join-subtitle">
            Promote your products through short videos or explore thousands of verified brands.
        </p>

        @if($partner)
        <div class="referral-badge">
            <div class="ref-info">
                <span>Special Invitation From</span>
                <strong>{{ $partner->user ? $partner->user->name : 'Growth Partner' }}</strong>
            </div>
            <button type="button" class="btn-copy-code" onclick="copyPartnerCode('{{ $partner->partner_code }}')">
                <i class="fa-regular fa-copy" id="copyIcon"></i> <span id="copyText">Code: {{ $partner->partner_code }}</span>
            </button>
        </div>
        @endif

        <div class="cta-buttons">
            <a href="{{ route('register') . ($partner ? '?ref=' . $partner->partner_code : '') }}" class="btn-cta btn-business">
                <i class="fa-solid fa-briefcase"></i> Register as a Business / Seller
            </a>

            @if(App\Models\Setting::get('app_store_url'))
            <a href="{{ App\Models\Setting::get('app_store_url') }}" target="_blank" class="btn-cta btn-app">
                <i class="fa-brands fa-apple"></i> Download on App Store
            </a>
            @endif

            @if(App\Models\Setting::get('play_store_url'))
            <a href="{{ App\Models\Setting::get('play_store_url') }}" target="_blank" class="btn-cta btn-app">
                <i class="fa-brands fa-google-play"></i> Get it on Google Play
            </a>
            @endif
        </div>

        <div class="join-footer">
            &copy; {{ date('Y') }} SHNOUP &bull; Brags & Partners Ltd.
        </div>
    </div>

    <script>
        function copyPartnerCode(code) {
            navigator.clipboard.writeText(code).then(function() {
                const icon = document.getElementById('copyIcon');
                const text = document.getElementById('copyText');
                icon.className = 'fa-solid fa-check';
                text.textContent = 'Copied!';
                setTimeout(function() {
                    icon.className = 'fa-regular fa-copy';
                    text.textContent = 'Code: ' + code;
                }, 2000);
            }).catch(function() {
                alert('Partner code: ' + code);
            });
        }
    </script>
</body>
</html>
