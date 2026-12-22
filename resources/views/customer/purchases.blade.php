<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no">
    <title>My Purchases — SHNOUP</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <style>
        * { box-sizing: border-box; margin: 0; padding: 0; }
        body {
            font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, Helvetica, Arial, sans-serif;
            background: #FFFFFF; color: #0F172A; min-height: 100vh; display: flex; flex-direction: column; padding-bottom: 84px;
        }
        .header-wrap { background: #1B2432; width: 100%; }
        .header {
            padding: 16px 20px; max-width: 560px; width: 100%; margin: 0 auto;
            display: flex; align-items: center; justify-content: space-between;
        }
        .back-btn {
            width: 50px; height: 50px; border-radius: 50%;
            background: #FFFFFF; color: #249EF0; border: 2px solid #249EF0;
            display: flex; align-items: center; justify-content: center; text-decoration: none;
        }
        .header-logo { height: 70px; }
        .container { max-width: 560px; width: 100%; margin: 0 auto; padding: 22px 18px; }
        .title-row { display: flex; align-items: center; gap: 12px; margin-bottom: 6px; }
        .badge-icon {
            width: 34px; height: 34px; border-radius: 50%; background: #DCFCE7; color: #22C55E;
            display: flex; align-items: center; justify-content: center; font-size: 16px;
        }
        h1 { font-size: 26px; font-weight: 800; color: #249EF0; }
        .sub { font-size: 14px; color: #64748B; margin-bottom: 24px; padding-left: 46px; }
        .empty { text-align: center; padding: 48px 16px; }
        .empty-icon {
            width: 72px; height: 72px; border-radius: 50%; background: #EFF6FF; color: #249EF0;
            display: flex; align-items: center; justify-content: center; font-size: 30px; margin: 0 auto 18px;
        }
        .empty h3 { font-size: 20px; font-weight: 800; margin-bottom: 10px; }
        .empty p { font-size: 15px; color: #64748B; line-height: 1.5; margin-bottom: 24px; }
        .disclaimer { font-size: 12px; color: #64748B; font-style: italic; text-align: center; line-height: 1.5; margin-top: 24px; }
    </style>
</head>
<body>
    <div class="header-wrap"><header class="header">
        <a href="{{ url('/app/profile') }}" class="back-btn"><svg width="40" height="40" viewBox="0 0 24 24" fill="#249EF0"><path d="M12 4l-8 8 8 8v-5h8v-6h-8V4z"/></svg></a>
        <img src="{{ \App\Models\Setting::get('site_logo') ?: asset('images/logo.png') }}" alt="SHNOUP" class="header-logo">
    </header></div>

    <div class="container">
        <div class="title-row">
            <div class="badge-icon"><i class="fa-solid fa-certificate"></i></div>
            <h1>My Purchases</h1>
        </div>
        <p class="sub">History of purchased products &amp; services</p>

        <div id="purchasesList">
            <div class="empty">
                <div class="empty-icon"><i class="fa-solid fa-bag-shopping"></i></div>
                <h3>No SHNOUPs Found</h3>
                <p>Items you buy or mark with &#10003; in your Basket will appear here to keep a record of your purchases.</p>
            </div>
        </div>

        <p class="disclaimer">
            SHNOUP is a discovery platform. Content, products, services and offers are provided by independent businesses. SHNOUP does not sell or endorse them and is not responsible for third-party transactions. Please check all details before purchasing.
        </p>
    </div>

    @include('customer.partials.bottom-nav', ['activeNav' => 'you'])

    <script>
        async function loadPurchases() {
            const token = localStorage.getItem('shnoup_customer_token') || '';
            if (!token) return;
            try {
                const res = await fetch('/wp-json/brags/v1/customer/purchased-items', {
                    headers: { 'Authorization': 'Bearer ' + token }
                });
                const json = await res.json();
                const items = json.data || [];
                if (!items.length) return;
                document.getElementById('purchasesList').innerHTML = items.map(p => `
                    <div style="display:flex;align-items:center;gap:12px;padding:12px 0;border-bottom:1px solid #E2E8F0;">
                        <img src="${p.thumbnail_url || (p.images && p.images[0]) || ''}" style="width:64px;height:64px;border-radius:12px;object-fit:cover;">
                        <div style="flex:1;">
                            <div style="font-weight:700;font-size:15px;">${p.title || p.caption || 'Purchased Item'}</div>
                            <div style="font-size:13px;color:#64748B;">${p.price || ''}</div>
                        </div>
                    </div>
                `).join('');
            } catch (e) {}
        }
        loadPurchases();
    </script>
</body>
</html>
