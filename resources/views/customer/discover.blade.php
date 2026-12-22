<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no">
    <title>Discover — SHNOUP</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <style>
        * { box-sizing: border-box; margin: 0; padding: 0; }
        body {
            font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, Helvetica, Arial, sans-serif;
            background: #FFFFFF; color: #0F172A;
            min-height: 100vh; display: flex; flex-direction: column;
            padding-bottom: 80px;
        }
        .header-wrap { background: #1B2432; width: 100%; }
        .header {
            padding: 16px 20px; max-width: 600px; width: 100%; margin: 0 auto;
            display: flex; align-items: center; justify-content: space-between;
        }
        .back-btn {
            width: 50px; height: 50px; border-radius: 50%;
            background: #FFFFFF; color: #249EF0; border: 2px solid #249EF0;
            display: flex; align-items: center; justify-content: center; text-decoration: none; font-size: 18px;
        }
        .header-logo { height: 70px; }
        .container { max-width: 600px; width: 100%; margin: 0 auto; padding: 18px 16px; }
        h1 { font-size: 24px; font-weight: 800; color: #249EF0; margin-bottom: 14px; }
        .search-bar {
            display: flex; align-items: center; gap: 10px;
            background: #F1F5F9; border-radius: 14px; padding: 12px 14px; margin-bottom: 12px;
        }
        .search-bar input { flex: 1; border: none; background: transparent; outline: none; font-size: 15px; }
        .filter-row { display: flex; gap: 10px; margin-bottom: 16px; }
        .btn-filter {
            flex: 1; padding: 11px; border-radius: 12px; border: 1px solid #CBD5E1;
            background: #FFFFFF; font-size: 14px; font-weight: 700; cursor: pointer; text-decoration: none; color: #0F172A; text-align: center;
        }
        .btn-ai {
            flex: 1; padding: 11px; border-radius: 12px; border: none;
            background: #249EF0; color: #FFFFFF; font-size: 14px; font-weight: 700; cursor: pointer; text-decoration: none; text-align: center;
        }
        .tabs { display: flex; gap: 8px; margin-bottom: 16px; }
        .tab {
            padding: 8px 18px; border-radius: 20px; border: none;
            background: #F1F5F9; color: #334155; font-size: 14px; font-weight: 700; cursor: pointer;
        }
        .tab.active { background: #249EF0; color: #FFFFFF; }
        .result-card {
            display: flex; gap: 14px; padding: 16px 0; border-bottom: 1px solid #E2E8F0; align-items: center;
        }
        .thumb {
            width: 84px; height: 84px; border-radius: 14px; object-fit: cover; background: #F1F5F9; flex-shrink: 0;
        }
        .info { flex: 1; }
        .title { font-size: 16px; font-weight: 800; margin-bottom: 2px; }
        .sub { font-size: 13px; color: #64748B; margin-bottom: 10px; }
        .btn-sm {
            display: block; width: 170px; padding: 8px 16px; border-radius: 20px; border: none;
            font-size: 13px; font-weight: 700; cursor: pointer; margin-bottom: 6px; text-align: center;
        }
        .btn-dark { background: #1B2432; color: #FFFFFF; }
        .btn-orange { background: #F59E0B; color: #FFFFFF; }
        .btn-blue { background: #249EF0; color: #FFFFFF; }
    </style>
</head>
<body>
    <div class="header-wrap"><header class="header">
        <a href="{{ url('/app/feed') }}" class="back-btn"><svg width="40" height="40" viewBox="0 0 24 24" fill="#249EF0"><path d="M12 4l-8 8 8 8v-5h8v-6h-8V4z"/></svg></a>
        <img src="{{ \App\Models\Setting::get('site_logo') ?: asset('images/logo.png') }}" alt="SHNOUP" class="header-logo">
    </header></div>

    <div class="container">
        <h1><i class="fa-solid fa-magnifying-glass"></i> Search</h1>

        <div class="search-bar">
            <input type="text" id="q" placeholder="Search products, sellers, brands..." onkeydown="if(event.key==='Enter') runSearch()">
            <i class="fa-solid fa-magnifying-glass" style="color:#249EF0; cursor:pointer;" onclick="runSearch()"></i>
        </div>

        <div class="filter-row">
            <a href="javascript:void(0)" onclick="openDiscoverFilter()" class="btn-filter"><i class="fa-solid fa-sliders"></i> Filter Your Search</a>
            <a href="{{ url('/app/search') }}" class="btn-ai"><i class="fa-solid fa-wand-magic-sparkles"></i> AI Search</a>
        </div>

        <div class="tabs">
            <button class="tab active" onclick="setTab('all', this)">All</button>
            <button class="tab" onclick="setTab('products', this)">Products</button>
            <button class="tab" onclick="setTab('sellers', this)">Sellers</button>
        </div>

        <div id="results">
            <p style="color:#64748B; padding:24px 0; text-align:center;">Type a keyword above to discover products and sellers.</p>
        </div>
    </div>

    <div id="dFilterModal" style="display:none; position:fixed; inset:0; background:rgba(0,0,0,0.65); z-index:950; align-items:flex-end; justify-content:center;">
        <div style="background:#FFFFFF; color:#0F172A; width:100%; max-width:520px; max-height:90vh; border-radius:24px 24px 0 0; display:flex; flex-direction:column; overflow:hidden;">
            <div style="display:flex; align-items:center; justify-content:space-between; padding:16px 20px; border-bottom:1px solid #E2E8F0;">
                <span style="font-size:18px; font-weight:800;"><i class="fa-solid fa-sliders" style="color:#249EF0;"></i> Filter Options</span>
                <button type="button" onclick="document.getElementById('dFilterModal').style.display='none'" style="background:none; border:none; font-size:20px; color:#64748B; cursor:pointer;">&times;</button>
            </div>
            <div style="flex:1; overflow-y:auto; padding:18px 20px;">
                <div style="font-weight:800; font-size:15px; margin-bottom:8px;">AI Search</div>
                <input type="text" id="dfSearch" placeholder="Search Stratocaster, Emergency Plumber, Fender..." style="width:100%; padding:12px 14px; border:1.5px solid #A855F7; border-radius:14px; font-size:14px; margin-bottom:10px;">
                <div style="font-size:12px; color:#64748B; margin-bottom:6px;">Smart Suggestions:</div>
                <div style="display:flex; flex-wrap:wrap; gap:6px; margin-bottom:14px;">
                    <button type="button" onclick="document.getElementById('dfSearch').value='Physical Products'" style="padding:6px 12px; border-radius:16px; border:1px solid #E2E8F0; background:#F8FAFC; font-size:12px; font-weight:600; cursor:pointer;">&#10024; Physical Products</button>
                    <button type="button" onclick="document.getElementById('dfSearch').value='Home & Living'" style="padding:6px 12px; border-radius:16px; border:1px solid #E2E8F0; background:#F8FAFC; font-size:12px; font-weight:600; cursor:pointer;">&#10024; Home &amp; Living</button>
                    <button type="button" onclick="document.getElementById('dfSearch').value='Beauty & Grooming'" style="padding:6px 12px; border-radius:16px; border:1px solid #E2E8F0; background:#F8FAFC; font-size:12px; font-weight:600; cursor:pointer;">&#10024; Beauty &amp; Grooming</button>
                    <button type="button" onclick="document.getElementById('dfSearch').value='Books & Learning'" style="padding:6px 12px; border-radius:16px; border:1px solid #E2E8F0; background:#F8FAFC; font-size:12px; font-weight:600; cursor:pointer;">&#10024; Books &amp; Learning</button>
                    <button type="button" onclick="document.getElementById('dfSearch').value='Computers & Tech Gear'" style="padding:6px 12px; border-radius:16px; border:1px solid #E2E8F0; background:#F8FAFC; font-size:12px; font-weight:600; cursor:pointer;">&#10024; Computers &amp; Tech Gear</button>
                </div>
                <div style="display:flex; align-items:center; justify-content:space-between; border:1px solid #E2E8F0; border-radius:14px; padding:12px 14px; margin-bottom:14px;">
                    <div>
                        <div style="font-weight:700; font-size:14px;">SHNOUPON Deals</div>
                        <div style="font-size:12px; color:#64748B;">Show items with active SHNOUPON discounts</div>
                    </div>
                    <input type="checkbox" id="dfShnoupon" style="width:20px; height:20px;">
                </div>
                <div style="font-weight:800; font-size:15px; margin-bottom:8px;">Location Search:</div>
                <input type="text" id="dfLocation" placeholder="City, town or postcode..." style="width:100%; padding:11px 14px; border:1px solid #CBD5E1; border-radius:12px; font-size:14px; margin-bottom:12px;">
                <div style="font-weight:800; font-size:14px; margin-bottom:8px;">Distance Radius:</div>
                <div style="display:flex; flex-wrap:wrap; gap:8px; margin-bottom:14px;">
                    <button type="button" style="padding:7px 14px; border-radius:20px; border:1px solid #CBD5E1; background:#249EF0; color:#fff; font-size:13px; font-weight:600;">UK-Wide</button>
                    <button type="button" style="padding:7px 14px; border-radius:20px; border:1px solid #CBD5E1; background:#fff; color:#334155; font-size:13px; font-weight:600;">Worldwide</button>
                    <button type="button" style="padding:7px 14px; border-radius:20px; border:1px solid #CBD5E1; background:#fff; color:#334155; font-size:13px; font-weight:600;">1 mile</button>
                    <button type="button" style="padding:7px 14px; border-radius:20px; border:1px solid #CBD5E1; background:#fff; color:#334155; font-size:13px; font-weight:600;">5 miles</button>
                    <button type="button" style="padding:7px 14px; border-radius:20px; border:1px solid #CBD5E1; background:#fff; color:#334155; font-size:13px; font-weight:600;">10 miles</button>
                    <button type="button" style="padding:7px 14px; border-radius:20px; border:1px solid #CBD5E1; background:#fff; color:#334155; font-size:13px; font-weight:600;">25 miles</button>
                </div>
                <div style="font-weight:800; font-size:15px; margin-bottom:8px;">Price Range:</div>
                <div style="display:flex; gap:8px; margin-bottom:10px;">
                    <button type="button" style="padding:6px 12px; border-radius:16px; border:none; background:#249EF0; color:#fff; font-size:12px; font-weight:700;">&pound; GBP</button>
                    <button type="button" style="padding:6px 12px; border-radius:16px; border:1px solid #CBD5E1; background:#fff; font-size:12px; font-weight:700;">$ USD</button>
                    <button type="button" style="padding:6px 12px; border-radius:16px; border:1px solid #CBD5E1; background:#fff; font-size:12px; font-weight:700;">&euro; EUR</button>
                </div>
                <div style="display:flex; gap:10px;">
                    <input type="number" id="dfMinPrice" placeholder="Min (£ 0)" style="flex:1; padding:11px 14px; border:1px solid #CBD5E1; border-radius:12px; font-size:14px;">
                    <input type="number" id="dfMaxPrice" placeholder="Max (£ 1,000,000)" style="flex:1; padding:11px 14px; border:1px solid #CBD5E1; border-radius:12px; font-size:14px;">
                </div>
            </div>
            <div style="display:flex; gap:12px; padding:14px 20px; border-top:1px solid #E2E8F0;">
                <button type="button" onclick="document.getElementById('dfSearch').value=''; document.getElementById('dfLocation').value=''; document.getElementById('dfMaxPrice').value='';" style="flex:0.8; padding:13px; border-radius:26px; border:1px solid #CBD5E1; background:#fff; font-weight:700; cursor:pointer;">Clear All</button>
                <button type="button" onclick="applyDiscoverFilter()" style="flex:1.2; padding:13px; border-radius:26px; border:none; background:#F59E0B; color:#fff; font-weight:700; cursor:pointer;">Filter Search</button>
            </div>
        </div>
    </div>

    @include('customer.partials.bottom-nav', ['activeNav' => 'discover'])

    <script>
        let currentTab = 'all';
        let lastData = { videos: [], sellers: [] };

        function setTab(tab, btn) {
            currentTab = tab;
            document.querySelectorAll('.tab').forEach(t => t.classList.remove('active'));
            btn.classList.add('active');
            renderResults();
        }

        async function runSearch() {
            const q = document.getElementById('q').value.trim();
            document.getElementById('results').innerHTML = '<p style="color:#64748B; padding:24px 0; text-align:center;">Loading...</p>';
            const token = localStorage.getItem('shnoup_customer_token') || '';
            try {
                const headers = token ? { 'Authorization': 'Bearer ' + token } : {};
                const vUrl = '/wp-json/brags/v1/customer/videos/filtered' + (q ? '?search=' + encodeURIComponent(q) : '');
                const sUrl = '/wp-json/brags/v1/customer/sellers/list' + (q ? '?search=' + encodeURIComponent(q) : '');
                const [vRes, sRes] = await Promise.all([
                    fetch(vUrl, { headers }),
                    fetch(sUrl, { headers })
                ]);
                const vJson = await vRes.json();
                const sJson = await sRes.json();
                lastData.videos = (vJson.data || []).filter(v => v.seller_id && Number(v.seller_id) > 0);
                lastData.sellers = (sJson.data || []).filter(s => {
                    if (s.vendor_subscription_active !== undefined) return String(s.vendor_subscription_active).toLowerCase() === 'active';
                    if (s.subscription_status !== undefined) return String(s.subscription_status).toLowerCase() === 'active';
                    if (s.has_active_subscription !== undefined) return !!s.has_active_subscription;
                    if (s.is_subscribed !== undefined) return !!s.is_subscribed;
                    return true;
                });
                renderResults();
            } catch (e) {
                document.getElementById('results').innerHTML = '<p style="color:#991B1B;">Search failed.</p>';
            }
        }

        function renderResults() {
            const el = document.getElementById('results');
            const sellerCards = (lastData.sellers || []).map(s => `
                <div class="result-card">
                    <img class="thumb" src="${s.avatar_url || s.seller_avatar || s.store_logo || s.avatar || s.image_url || ''}" onerror="this.src='{{ \App\Models\Setting::get('site_logo') ?: asset('images/logo.png') }}'" alt="">
                    <div class="info">
                        <div class="title">${s.business_name || s.store_name || s.name}</div>
                        <div class="sub">Seller</div>
                        <button class="btn-sm btn-dark" onclick="window.location.href='/app/seller/${s.seller_id || s.id}'">View Profile</button>
                        <button class="btn-sm btn-dark" onclick="followSeller('${s.seller_id || s.id}', '${s.brand_id || ''}', this)">Follow</button>
                    </div>
                </div>
            `);
            const productCards = (lastData.videos || []).map(v => `
                <div class="result-card">
                    <img class="thumb" src="${v.thumbnail_url || (v.images && v.images[0]) || ''}" alt="">
                    <div class="info">
                        <div class="title">${v.title || v.caption || 'Product'}</div>
                        <div class="sub">${(v.seller && v.seller.business_name) || v.brand_name || ''}</div>
                        <button class="btn-sm btn-orange" onclick="swipeItem(${v.id}, 'right', this)">Add to Basket</button>
                        <button class="btn-sm btn-blue" onclick="swipeItem(${v.id}, 'left', this)">Add to Wishlist</button>
                    </div>
                </div>
            `);

            let cards = [];
            if (currentTab === 'sellers') {
                cards = sellerCards;
            } else if (currentTab === 'products') {
                cards = productCards;
            } else {
                cards = [...sellerCards, ...productCards];
                for (let i = cards.length - 1; i > 0; i--) {
                    const j = Math.floor(Math.random() * (i + 1));
                    [cards[i], cards[j]] = [cards[j], cards[i]];
                }
            }
            el.innerHTML = cards.join('') || '<p style="color:#64748B; padding:24px 0; text-align:center;">No results found.</p>';
        }

        async function swipeItem(videoId, dir, btn) {
            const token = localStorage.getItem('shnoup_customer_token') || '';
            if (!token) return window.location.href = '/customer/login';
            await fetch('/wp-json/brags/v1/customer/videos/swipe', {
                method: 'POST',
                headers: { 'Content-Type': 'application/json', 'Authorization': 'Bearer ' + token },
                body: JSON.stringify({ video_id: videoId, direction: dir })
            });
            btn.textContent = dir === 'right' ? 'Added to Basket' : 'Saved to Wishlist';
            btn.disabled = true;
        }

        async function followSeller(sellerId, brandId, btn) {
            const token = localStorage.getItem('shnoup_customer_token') || '';
            if (!token) return window.location.href = '/customer/login';
            await fetch('/wp-json/brags/v1/customer/sellers', {
                method: 'POST',
                headers: { 'Content-Type': 'application/json', 'Authorization': 'Bearer ' + token },
                body: JSON.stringify({ seller_id: String(sellerId), brand_id: String(brandId || '') })
            });
            btn.textContent = 'Following';
        }

        function openDiscoverFilter() { document.getElementById('dFilterModal').style.display = 'flex'; }
        function applyDiscoverFilter() {
            const q = document.getElementById('dfSearch').value.trim();
            if (q) document.getElementById('q').value = q;
            document.getElementById('dFilterModal').style.display = 'none';
            runSearch();
        }

        runSearch();
    </script>
</body>
</html>
