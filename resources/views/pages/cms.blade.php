<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>CMS Page</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        :root {
            --bg: #f5f7fb;
            --surface: #ffffff;
            --text: #17324d;
            --muted: #708096;
            --primary: #f18b2f;
            --primary-2: #ff6f4f;
            --border: #e5eaf2;
        }

        * { box-sizing: border-box; }

        body {
            margin: 0;
            font-family: 'Poppins', sans-serif;
            background: var(--bg);
            color: var(--text);
        }

        .topbar {
            height: 72px;
            background: #fff;
            border-bottom: 1px solid var(--border);
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 0 28px;
        }

        .brand {
            font-size: 1.35rem;
            font-weight: 700;
            color: #1F3449;
        }

        .back-btn {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            text-decoration: none;
            color: #1F3449;
            border: 1px solid #cfd8e3;
            background: #fff;
            padding: 10px 16px;
            border-radius: 10px;
            font-weight: 600;
        }

        .hero {
            position: relative;
            min-height: 290px;
            background: linear-gradient(90deg, #1F3449 0%, #2c4a68 55%, #4f6d8a 100%);
            border-bottom-left-radius: 36px;
            border-bottom-right-radius: 36px;
            overflow: hidden;
        }

        .hero::before, .hero::after {
            content: '';
            position: absolute;
            border-radius: 50%;
            background: rgba(255, 255, 255, 0.10);
        }

        .hero::before {
            width: 210px;
            height: 210px;
            right: -30px;
            top: -25px;
        }

        .hero::after {
            width: 130px;
            height: 130px;
            left: -35px;
            bottom: -35px;
        }

        .hero-inner {
            max-width: 960px;
            margin: 0 auto;
            padding: 44px 24px 0;
            text-align: center;
            color: #fff;
        }

        .hero-icon {
            width: 64px;
            height: 64px;
            margin: 0 auto 20px;
            border-radius: 50%;
            background: rgba(255,255,255,0.18);
            display: grid;
            place-items: center;
            font-size: 1.8rem;
        }

        .hero h1 {
            margin: 0;
            font-size: clamp(2rem, 4vw, 3.2rem);
            line-height: 1.1;
        }

        .hero p {
            margin: 10px auto 0;
            font-size: 1rem;
            max-width: 640px;
            opacity: 0.95;
        }

        .content-wrap {
            max-width: 980px;
            margin: -95px auto 0;
            padding: 0 18px 38px;
        }

        .card {
            background: var(--surface);
            border: 1px solid var(--border);
            border-radius: 22px;
            box-shadow: 0 20px 45px rgba(19, 43, 67, 0.06);
            overflow: hidden;
            position: relative;
        }

        .card-head {
            padding: 18px 26px 12px;
            font-weight: 700;
            font-size: 1.05rem;
            border-bottom: 1px solid var(--border);
            position: absolute;
            top: 18px;
            left: 26px;
            background: #fff;
            padding: 0 0 6px;
            border-bottom: 3px solid #f0a126;
            z-index: 2;
        }

        .meta-row {
            display: flex;
            justify-content: space-between;
            gap: 24px;
            padding: 22px 26px;
            border-bottom: 1px solid var(--border);
            flex-wrap: wrap;
        }

        .meta-label {
            font-size: 0.85rem;
            color: var(--muted);
            margin-bottom: 6px;
        }

        .meta-value {
            font-size: 1.02rem;
            font-weight: 700;
        }

        .badge {
            display: inline-flex;
            align-items: center;
            padding: 6px 14px;
            border-radius: 999px;
            font-size: 0.86rem;
            background: #e8f8ea;
            color: #179a42;
            font-weight: 700;
        }

        .body {
            padding: 92px 26px 26px;
        }

        .body :first-child {
            margin-top: 0;
        }

        .body h1, .body h2, .body h3 {
            color: var(--text);
        }

        .body p, .body li {
            color: #3c4e62;
            line-height: 1.8;
        }

        .loading, .error {
            text-align: center;
            padding: 42px 18px;
            color: var(--muted);
        }

        .footer {
            padding: 26px 18px 34px;
            text-align: center;
            color: var(--muted);
            font-size: 0.92rem;
        }

        @media (max-width: 768px) {
            .topbar { padding: 0 16px; }
            .content-wrap { margin-top: -58px; }
            .hero-inner { padding-top: 34px; }
            .body { padding: 76px 18px 18px; }
        }
    </style>
</head>
<body>
    <div class="topbar">
        <div class="brand">SHNOUP</div>
        <a class="back-btn" href="{{ url()->previous() ?: url('/') }}">
            <i class="fa-solid fa-arrow-left"></i> Back
        </a>
    </div>

    <section class="hero">
        <div class="hero-inner">
            <div class="hero-icon"><i class="fa-solid fa-shield-halved"></i></div>
            <h1 id="heroTitle">Privacy Policy</h1>
            <p id="heroSubtitle">How we collect, use and protect your personal information.</p>
        </div>
    </section>

    <main class="content-wrap">
        <section class="card">
            <div class="card-head" id="cardTitle">Privacy Policy</div>
            <div class="body" id="pageBody">
                <div class="loading">Loading page content...</div>
            </div>
        </section>
    </main>

    <script>
        (async function () {
            const slug = @json($slug);
            const apiUrl = `/cms-pages/${encodeURIComponent(slug)}`;
            const pageTitle = slug === 'privacy-policy' ? 'Privacy Policy' : 'Terms & Conditions';

            const heroTitle = document.getElementById('heroTitle');
            const cardTitle = document.getElementById('cardTitle');
            const heroSubtitle = document.getElementById('heroSubtitle');
            const pageBody = document.getElementById('pageBody');
            try {
                const response = await fetch(apiUrl, {
                    headers: {
                        'Accept': 'application/json'
                    }
                });

                if (!response.ok) {
                    throw new Error('Unable to load CMS page');
                }

                const payload = await response.json();
                const page = payload.data;

                heroTitle.textContent = pageTitle;
                cardTitle.textContent = pageTitle;
                heroSubtitle.textContent = page.slug === 'privacy-policy'
                    ? 'How we collect, use and protect your personal information.'
                    : 'Please read these terms carefully before using the service.';
                pageBody.innerHTML = page.content || '<p>No content available.</p>';
            } catch (error) {
                pageBody.innerHTML = '<div class="error">Unable to load CMS page content.</div>';
            }
        })();
    </script>
</body>
</html>
