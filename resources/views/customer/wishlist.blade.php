<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no">
    <title>Wishlist — SHNOUP</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <style>
        * { box-sizing: border-box; margin: 0; padding: 0; }
        body {
            font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, Helvetica, Arial, sans-serif;
            background-color: #FFFFFF; color: #0F172A;
            min-height: 100vh; display: flex; flex-direction: column;
            padding-bottom: 76px;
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
        .container { max-width: 560px; width: 100%; margin: 0 auto; padding: 20px 16px; }
        h1 { font-size: 26px; font-weight: 800; color: #249EF0; margin-bottom: 6px; }
        .sub { font-size: 14px; color: #64748B; margin-bottom: 18px; }
        .search-box {
            display: flex; align-items: center; justify-content: space-between;
            background: #F1F5F9; border-radius: 14px; padding: 12px 14px; margin-bottom: 16px;
        }
        .search-box input { flex: 1; border: none; background: transparent; outline: none; font-size: 15px; }
        .tabs { display: flex; background: #E2E8F0; border-radius: 14px; padding: 4px; margin-bottom: 16px; }
        .tab-btn {
            flex: 1; padding: 11px; border: none; border-radius: 10px;
            background: transparent; font-size: 14px; font-weight: 700; color: #475569; cursor: pointer;
        }
        .tab-btn.active { background: #FFFFFF; color: #249EF0; }
        .empty-state {
            text-align: center; padding: 56px 20px; color: #64748B;
        }
        .empty-state i { font-size: 48px; color: #CBD5E1; margin-bottom: 14px; }
        .empty-state h3 { color: #0F172A; font-size: 18px; margin-bottom: 6px; }
    </style>
</head>
<body>
    <div class="header-wrap">
        <header class="header">
            <a href="{{ url('/app/feed') }}" class="back-btn"><svg width="40" height="40" viewBox="0 0 24 24" fill="#249EF0"><path d="M12 4l-8 8 8 8v-5h8v-6h-8V4z"/></svg></a>
            <img src="{{ \App\Models\Setting::get('site_logo') ?: asset('images/logo.png') }}" alt="SHNOUP" class="header-logo">
        </header>
    </div>

    <div class="container">
        <h1><i class="fa-solid fa-heart"></i> Wishlist</h1>
        <p class="sub">Your saved products &amp; services are here.</p>

        <div class="search-box">
            <input type="text" id="wishSearch" placeholder="Search...">
            <i class="fa-solid fa-magnifying-glass" style="color:#94A3B8;"></i>
        </div>

        <div class="tabs">
            <button class="tab-btn active" id="tabProducts" onclick="switchTab('products')">Saved Products</button>
            <button class="tab-btn" id="tabSellers" onclick="switchTab('sellers')">Saved Sellers</button>
        </div>

        <div style="display:flex; justify-content:space-between; gap:10px; margin-bottom:14px;">
            <a href="{{ url('/app/categories') }}" style="flex:1; padding:10px 14px; border-radius:12px; border:1px solid #CBD5E1; background:#F8FAFC; color:#0F172A; font-size:14px; font-weight:700; text-decoration:none; text-align:center;"><i class="fa-solid fa-sliders"></i> Filter Wishlist</a>
            <button type="button" onclick="products.reverse(); renderWishlist();" style="padding:10px 16px; border-radius:12px; border:1px solid #CBD5E1; background:#F8FAFC; color:#0F172A; font-size:14px; font-weight:700; cursor:pointer;">Sort By</button>
        </div>

        <div id="wishContent">
            <div class="empty-state">
                <i class="fa-regular fa-heart"></i>
                <h3>No Wishlist Yet</h3>
                <p>Your saved products will appear here.</p>
            </div>
        </div>
    </div>

    @include('customer.partials.bottom-nav', ['activeNav' => 'wishlist'])

    <script>
        let currentTab = 'products';
        let products = [];
        let sellers = [];

        async function loadWishlist() {
            const token = localStorage.getItem('shnoup_customer_token') || '';
            const headers = token ? { 'Authorization': 'Bearer ' + token } : {};
            try {
                const [wRes, sRes] = await Promise.all([
                    fetch('/wp-json/brags/v1/customer/wishlist', { headers }),
                    fetch('/wp-json/brags/v1/customer/sellers/list', { headers })
                ]);
                const wJson = await wRes.json();
                const sJson = await sRes.json();
                products = wJson.data || [];
                sellers = (sJson.data || []).filter(s => s.is_followed || s.is_saved);
                renderWishlist();
            } catch (e) {}
        }

        function switchTab(tab) {
            currentTab = tab;
            document.getElementById('tabProducts').classList.toggle('active', tab === 'products');
            document.getElementById('tabSellers').classList.toggle('active', tab === 'sellers');
            renderWishlist();
        }

        function renderWishlist() {
            const el = document.getElementById('wishContent');
            const q = (document.getElementById('wishSearch').value || '').toLowerCase();
            if (currentTab === 'sellers') {
                const list = sellers.filter(s => (s.store_name || s.business_name || '').toLowerCase().includes(q));
                if (!list.length) {
                    el.innerHTML = `<div class="empty-state"><i class="fa-solid fa-store"></i><h3>No Saved Sellers</h3><p>Saved sellers will appear here.</p></div>`;
                    return;
                }
                el.innerHTML = list.map(s => `<div style="display:flex;align-items:center;gap:12px;padding:12px 0;border-bottom:1px solid #E2E8F0;"><img src="${s.avatar_url || ''}" style="width:52px;height:52px;border-radius:50%;object-fit:cover;"><div style="flex:1;font-weight:700;">${s.store_name || s.business_name || 'Seller'}</div></div>`).join('');
            } else {
                const list = products.filter(p => (p.title || p.caption || '').toLowerCase().includes(q));
                if (!list.length) {
                    el.innerHTML = `<div class="empty-state"><i class="fa-regular fa-heart"></i><h3>No Wishlist Yet</h3><p>Your saved products will appear here.</p></div>`;
                    return;
                }
                el.innerHTML = list.map(p => `
                    <div style="display:flex;align-items:center;gap:12px;padding:14px 0;border-bottom:1px solid #E2E8F0;">
                        <img src="${p.thumbnail_url || (p.images && p.images[0]) || ''}" style="width:72px;height:72px;border-radius:12px;object-fit:cover;">
                        <div style="flex:1;min-width:0;">
                            <div style="font-weight:700;font-size:15px;white-space:nowrap;overflow:hidden;text-overflow:ellipsis;">${p.title || p.caption || 'Product'}</div>
                            <div style="font-size:13px;color:#64748B;margin-bottom:8px;">${p.brand_name || ''}</div>
                            <button onclick="moveToBasket(${p.id})" style="padding:7px 16px;border-radius:20px;border:none;background:#249EF0;color:#fff;font-size:13px;font-weight:700;cursor:pointer;">Add to Basket</button>
                        </div>
                        <button onclick="removeWishlist(${p.id})" style="background:none;border:none;font-size:20px;color:#475569;cursor:pointer;padding:6px;">&times;</button>
                    </div>
                `).join('');
            }
        }

        async function moveToBasket(id) {
            const token = localStorage.getItem('shnoup_customer_token') || '';
            if (!token) return;
            await fetch('/wp-json/brags/v1/customer/videos/swipe', {
                method: 'POST',
                headers: { 'Content-Type': 'application/json', 'Authorization': 'Bearer ' + token },
                body: JSON.stringify({ video_id: id, direction: 'right' })
            });
            await removeWishlist(id);
        }

        async function removeWishlist(id) {
            const token = localStorage.getItem('shnoup_customer_token') || '';
            if (!token) return;
            await fetch('/wp-json/brags/v1/customer/wishlist', {
                method: 'DELETE',
                headers: { 'Content-Type': 'application/json', 'Authorization': 'Bearer ' + token },
                body: JSON.stringify({ video_id: id })
            });
            loadWishlist();
        }

        document.getElementById('wishSearch').addEventListener('input', renderWishlist);
        loadWishlist();
    </script>
</body>
</html>
