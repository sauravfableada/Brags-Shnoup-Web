<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no">
    <title>Your Basket — SHNOUP</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <style>
        * { box-sizing: border-box; margin: 0; padding: 0; }
        body {
            font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, Helvetica, Arial, sans-serif;
            background: #FFFFFF; color: #0F172A;
            min-height: 100vh; display: flex; flex-direction: column;
            padding-bottom: 84px;
        }
        .header-wrap { background: #1B2432; width: 100%; }
        .header {
            padding: 16px 20px; max-width: 560px; width: 100%; margin: 0 auto;
            display: flex; align-items: center; justify-content: space-between;
        }
        .back-btn {
            width: 50px; height: 50px; border-radius: 50%;
            background: #FFFFFF; color: #249EF0; border: 2px solid #249EF0;
            display: flex; align-items: center; justify-content: center; text-decoration: none; font-size: 18px;
        }
        .header-logo { height: 70px; }
        .container { max-width: 560px; width: 100%; margin: 0 auto; padding: 22px 20px; text-align: center; }
        h1 { font-size: 26px; font-weight: 800; color: #249EF0; margin-bottom: 16px; }
        .info-text { font-size: 16px; line-height: 1.5; color: #0F172A; margin-bottom: 16px; }
        .shnoupon-badge {
            display: inline-block; background: #A855F7; color: #FFFFFF;
            padding: 3px 12px; border-radius: 20px; font-size: 12px; font-weight: 800;
        }
        .empty-msg { font-size: 18px; color: #64748B; margin: 36px 0; font-weight: 500; }
        .disclaimer { font-size: 12px; color: #64748B; font-style: italic; line-height: 1.5; margin-top: 20px; }
        .support-fab {
            position: fixed; left: 18px; bottom: 84px; z-index: 800;
            width: 68px; height: 68px; border-radius: 50%;
            background: #FFFFFF; border: 2px solid #249EF0;
            box-shadow: 0 4px 16px rgba(0,0,0,0.15);
            display: flex; flex-direction: column; align-items: center; justify-content: center;
            text-decoration: none; color: #0F172A; font-size: 10px; font-weight: 700; line-height: 1.15;
        }
        .support-fab i { font-size: 22px; color: #249EF0; margin-bottom: 2px; }
    </style>
</head>
<body>
    <div class="header-wrap"><header class="header">
        <a href="{{ url('/app/feed') }}" class="back-btn"><svg width="40" height="40" viewBox="0 0 24 24" fill="#249EF0"><path d="M12 4l-8 8 8 8v-5h8v-6h-8V4z"/></svg></a>
        <img src="{{ \App\Models\Setting::get('site_logo') ?: asset('images/logo.png') }}" alt="SHNOUP" class="header-logo">
    </header></div>

    <div class="container">
        <h1><i class="fa-solid fa-cart-shopping"></i> Your Basket</h1>
        <p class="info-text">
            Products will remain in your Basket for up to 60 minutes. After this time, they will automatically be moved to your Wishlist.
        </p>
        <p class="info-text" style="font-size:14px;">
            Wherever you see <span class="shnoupon-badge">SHNOUPON</span>, tap it to copy the offer code to your clipboard and use it on the seller's website to receive the advertised discount.
        </p>

        <div id="basketList">
            <p class="empty-msg">Your basket is empty</p>
        </div>

        <p class="info-text">Click "View &amp; Buy" to complete your purchase on the seller's website.</p>
        <p class="info-text">Press &times; to remove the item from your Basket, or &#10003; if you've already purchased it.</p>

        <p class="disclaimer">
            SHNOUP is a discovery platform. Content, products, services and offers are provided by independent businesses. SHNOUP does not sell or endorse them and is not responsible for third-party transactions. Please check all details before purchasing.
        </p>
    </div>

    <a href="{{ url('/contact') }}" class="support-fab">
        <i class="fa-regular fa-comment-dots"></i>
        <span>Contact<br>Support</span>
    </a>

    @include('customer.partials.bottom-nav', ['activeNav' => 'basket'])

    <script>
        async function loadBasket() {
            const token = localStorage.getItem('shnoup_customer_token') || '';
            if (!token) return;
            try {
                const res = await fetch('/wp-json/brags/v1/customer/basket', {
                    headers: { 'Authorization': 'Bearer ' + token }
                });
                const json = await res.json();
                const items = json.data || [];
                const el = document.getElementById('basketList');
                if (!items.length) {
                    el.innerHTML = '<p class="empty-msg">Your basket is empty</p>';
                    return;
                }
                el.innerHTML = items.map(item => `
                    <div style="display:flex;align-items:center;gap:12px;padding:12px;border:1px solid #E2E8F0;border-radius:14px;margin-bottom:12px;text-align:left;">
                        <img src="${item.thumbnail_url || (item.images && item.images[0]) || ''}" style="width:64px;height:64px;border-radius:10px;object-fit:cover;">
                        <div style="flex:1;">
                            <div style="font-weight:700;font-size:15px;">${item.title || item.caption || 'Product'}</div>
                            <div style="font-size:13px;color:#64748B;margin-bottom:6px;">${item.price || ''}</div>
                            <a href="${item.destination_link || '#'}" target="_blank" style="display:inline-block;padding:6px 12px;background:#249EF0;color:#fff;border-radius:8px;font-size:12px;font-weight:700;text-decoration:none;">View &amp; Buy</a>
                        </div>
                        <button onclick="markPurchased(${item.id})" title="Purchased" style="background:#DCFCE7;color:#166534;border:none;width:32px;height:32px;border-radius:50%;cursor:pointer;font-weight:700;">&#10003;</button>
                        <button onclick="removeBasket(${item.id})" title="Remove" style="background:#FEE2E2;color:#991B1B;border:none;width:32px;height:32px;border-radius:50%;cursor:pointer;font-weight:700;">&times;</button>
                    </div>
                `).join('');
            } catch (e) {}
        }

        async function removeBasket(id) {
            const token = localStorage.getItem('shnoup_customer_token') || '';
            await fetch('/wp-json/brags/v1/customer/basket', {
                method: 'DELETE',
                headers: { 'Content-Type': 'application/json', 'Authorization': 'Bearer ' + token },
                body: JSON.stringify({ video_id: id })
            });
            loadBasket();
        }

        async function markPurchased(id) {
            const token = localStorage.getItem('shnoup_customer_token') || '';
            await fetch('/wp-json/brags/v1/customer/purchased-items', {
                method: 'POST',
                headers: { 'Content-Type': 'application/json', 'Authorization': 'Bearer ' + token },
                body: JSON.stringify({ video_id: id })
            });
            removeBasket(id);
        }

        loadBasket();
    </script>
</body>
</html>
