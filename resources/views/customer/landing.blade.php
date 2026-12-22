<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no">
    <title>SHNOUP — Discover it. Swipe it. SHNOUP it.</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <style>
        * { box-sizing: border-box; margin: 0; padding: 0; }
        body {
            font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, Helvetica, Arial, sans-serif;
            background-color: #1B2432;
            color: #FFFFFF;
            min-height: 100vh;
            display: flex;
            flex-direction: column;
            overflow-x: hidden;
        }
        .top-bar {
            padding: 20px 24px;
            display: flex;
            align-items: center;
        }
        .menu-btn {
            background: none;
            border: none;
            color: #FFFFFF;
            font-size: 28px;
            cursor: pointer;
            padding: 6px;
            line-height: 1;
        }
        .main-content {
            flex: 1;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            padding: 24px;
            width: 100%;
            max-width: 440px;
            margin: 0 auto;
            text-align: center;
        }
        .logo-wrap {
            margin-bottom: 18px;
        }
        .logo-wrap img {
            max-width: 240px;
            width: 100%;
            height: auto;
        }
        .logo-fallback {
            font-size: 46px;
            font-weight: 800;
            letter-spacing: 1px;
            color: #249EF0;
        }
        .tagline {
            font-size: 18px;
            font-weight: 500;
            color: #E2E8F0;
            margin-bottom: 36px;
        }
        .btn {
            display: block;
            width: 100%;
            padding: 16px 24px;
            border-radius: 50px;
            font-size: 17px;
            font-weight: 700;
            text-decoration: none;
            text-align: center;
            cursor: pointer;
            border: none;
            transition: transform 0.15s ease, opacity 0.15s ease;
        }
        .btn:active { transform: scale(0.98); }
        .btn-blue {
            background-color: #249EF0;
            color: #0F172A;
            margin-bottom: 16px;
            box-shadow: 0 6px 20px rgba(36, 158, 240, 0.35);
        }
        .btn-orange {
            background-color: #F59E0B;
            color: #0F172A;
            box-shadow: 0 6px 20px rgba(245, 158, 11, 0.35);
        }

        /* Slide-out Drawer */
        .drawer-overlay {
            position: fixed;
            inset: 0;
            background: rgba(0, 0, 0, 0.55);
            z-index: 998;
            display: none;
        }
        .drawer-overlay.open { display: block; }
        .drawer {
            position: fixed;
            top: 0;
            left: -320px;
            width: 82%;
            max-width: 310px;
            height: 100%;
            background: #FFFFFF;
            color: #1E293B;
            z-index: 999;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            padding: 24px;
            border-top-right-radius: 20px;
            border-bottom-right-radius: 20px;
            transition: left 0.25s ease;
            overflow-y: auto;
        }
        .drawer.open { left: 0; }
        .drawer-close {
            background: none;
            border: none;
            font-size: 26px;
            color: #1B2432;
            cursor: pointer;
            margin-bottom: 24px;
            align-self: flex-start;
        }
        .drawer-nav {
            display: flex;
            flex-direction: column;
            gap: 20px;
        }
        .drawer-nav a {
            text-decoration: none;
            color: #1E293B;
            font-size: 18px;
            font-weight: 500;
        }
        .drawer-nav a.bold { font-weight: 700; }
        .drawer-footer {
            font-size: 13px;
            color: #64748B;
            padding-top: 24px;
        }

        /* Tablet / iPad / Desktop */
        @media (min-width: 768px) {
            .main-content { max-width: 480px; }
            .tagline { font-size: 20px; }
        }
    </style>
</head>
<body>
    <div class="top-bar">
        <button class="menu-btn" onclick="toggleDrawer(true)" aria-label="Open menu">
            <i class="fa-solid fa-bars"></i>
        </button>
    </div>

    <main class="main-content">
        <div class="logo-wrap">
            <img src="{{ \App\Models\Setting::get('site_logo') ?: asset('images/logo.png') }}" alt="SHNOUP" onerror="this.style.display='none'; document.getElementById('logo-text').style.display='block';">
            <div id="logo-text" class="logo-fallback" style="display:none;">SHNOUP</div>
        </div>
        <p class="tagline">Discover it. Swipe it. SHNOUP it.</p>

        <a href="{{ url('/customer/login') }}" class="btn btn-blue">Log In Here</a>
        <a href="{{ url('/customer/register-options') }}" class="btn btn-orange">Sign up for Free</a>
    </main>

    <div class="drawer-overlay" id="drawerOverlay" onclick="toggleDrawer(false)"></div>
    <aside class="drawer" id="drawer">
        <div>
            <button class="drawer-close" onclick="toggleDrawer(false)" aria-label="Close menu">
                <i class="fa-solid fa-bars"></i>
            </button>
            <nav class="drawer-nav">
                <a href="{{ url('/customer/login') }}">Login</a>
                <a href="{{ url('/customer/register-options') }}">Sign up for Free</a>
                <a href="{{ route('login') }}">Seller Login</a>
                <a href="{{ url('/register') }}">Promote on SHNOUP</a>
                <a href="{{ url('/terms') }}">Terms &amp; Conditions</a>
                <a href="{{ url('/privacy-policy') }}">Privacy Policy</a>
                <a href="{{ url('/contact') }}" class="bold">Contact SHNOUP</a>
            </nav>
        </div>
        <div class="drawer-footer">
            &copy; 2026 SHNOUP. All rights reserved.
        </div>
    </aside>

    <script>
        function toggleDrawer(open) {
            document.getElementById('drawer').classList.toggle('open', open);
            document.getElementById('drawerOverlay').classList.toggle('open', open);
        }
    </script>
</body>
</html>
