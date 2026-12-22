<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no">
    <title>Followed Brands — SHNOUP</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <style>
        * { box-sizing: border-box; margin: 0; padding: 0; }
        body {
            font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, Helvetica, Arial, sans-serif;
            background: #FFFFFF; color: #0F172A; min-height: 100vh; display: flex; flex-direction: column; padding-bottom: 84px;
        }
        .header-wrap { background: #1B2432; width: 100%; }
        .header { padding: 16px 20px; max-width: 560px; width: 100%; margin: 0 auto; display: flex; align-items: center; justify-content: space-between; }
        .back-btn { width: 50px; height: 50px; border-radius: 50%; background: #FFFFFF; color: #249EF0; border: 2px solid #249EF0; display: flex; align-items: center; justify-content: center; text-decoration: none; }
        .header-logo { height: 70px; }
        .container { max-width: 560px; width: 100%; margin: 0 auto; padding: 20px 16px; }
        .top-row { display: flex; gap: 10px; margin-bottom: 18px; }
        .search-box { flex: 1; display: flex; align-items: center; gap: 8px; background: #F1F5F9; border-radius: 14px; padding: 11px 14px; }
        .search-box input { flex: 1; border: none; background: transparent; outline: none; font-size: 14px; }
        .sort-select { padding: 10px 14px; border-radius: 12px; border: 1px solid #CBD5E1; background: #FFFFFF; font-size: 14px; font-weight: 600; }
        h1 { font-size: 24px; font-weight: 800; margin-bottom: 24px; }
        .empty { text-align: center; padding: 64px 20px; color: #64748B; }
        .empty i { font-size: 48px; color: #CBD5E1; margin-bottom: 14px; }
        .empty h3 { font-size: 18px; color: #64748B; margin-bottom: 6px; }
        .support-fab {
            position: fixed; right: 18px; bottom: 84px; z-index: 800; width: 68px; height: 68px; border-radius: 50%;
            background: #FFFFFF; border: 2px solid #249EF0; box-shadow: 0 4px 16px rgba(0,0,0,0.15);
            display: flex; flex-direction: column; align-items: center; justify-content: center;
            text-decoration: none; color: #0F172A; font-size: 10px; font-weight: 700; line-height: 1.15;
        }
        .support-fab i { font-size: 22px; color: #249EF0; margin-bottom: 2px; }
    </style>
</head>
<body>
    <div class="header-wrap"><header class="header">
        <a href="{{ url('/app/profile') }}" class="back-btn"><svg width="40" height="40" viewBox="0 0 24 24" fill="#249EF0"><path d="M12 4l-8 8 8 8v-5h8v-6h-8V4z"/></svg></a>
        <img src="{{ \App\Models\Setting::get('site_logo') ?: asset('images/logo.png') }}" alt="SHNOUP" class="header-logo">
    </header></div>

    <div class="container">
        <div class="top-row">
            <div class="search-box">
                <i class="fa-solid fa-magnifying-glass" style="color:#64748B;"></i>
                <input type="text" id="brandSearch" placeholder="Search brands...">
            </div>
            <select class="sort-select" id="sortSelect">
                <option value="newest">Newest</option>
                <option value="popular">Popular</option>
            </select>
        </div>

        <h1>Followed Brands:</h1>

        <div id="brandsList">
            <div class="empty">
                <i class="fa-regular fa-bookmark"></i>
                <h3>You are not following any brands yet.</h3>
                <p>Follow brands on the home feed to see them here!</p>
            </div>
        </div>
    </div>

    <a href="{{ url('/app/support-chat') }}" class="support-fab">
        <i class="fa-regular fa-comment-dots"></i>
        <span>Contact<br>Support</span>
    </a>

    @include('customer.partials.bottom-nav', ['activeNav' => 'you'])

    <script>
        let allBrands = [];
        async function loadBrands() {
            const token = localStorage.getItem('shnoup_customer_token') || '';
            try {
                const res = await fetch('/wp-json/brags/v1/customer/brands', {
                    headers: token ? { 'Authorization': 'Bearer ' + token } : {}
                });
                const json = await res.json();
                const list = json.data || [];
                allBrands = list.some(b => b.is_followed !== undefined) ? list.filter(b => b.is_followed) : list;
                renderBrands();
            } catch (e) {}
        }

        function renderBrands() {
            const q = (document.getElementById('brandSearch').value || '').toLowerCase();
            const list = allBrands.filter(b => (b.store_name || b.name || '').toLowerCase().includes(q));
            const el = document.getElementById('brandsList');
            if (!list.length) {
                el.innerHTML = `<div class="empty"><i class="fa-regular fa-bookmark"></i><h3>You are not following any brands yet.</h3><p>Follow brands on the home feed to see them here!</p></div>`;
                return;
            }
            el.innerHTML = list.map(b => `
                <div style="display:flex;align-items:center;justify-content:space-between;padding:14px 16px;background:#F8FAFC;border-radius:14px;margin-bottom:10px;">
                    <div style="font-weight:700;font-size:16px;color:#249EF0;">${b.store_name || b.name || 'Brand'}</div>
                    <button type="button" onclick="unfollowBrand(${b.brand_id || b.id})" style="padding:8px 18px;border-radius:10px;border:none;background:#F59E0B;color:#FFFFFF;font-size:14px;font-weight:700;cursor:pointer;">Unfollow</button>
                </div>
            `).join('');
        }

        async function unfollowBrand(brandId) {
            const token = localStorage.getItem('shnoup_customer_token') || '';
            if (!token) return;
            await fetch('/wp-json/brags/v1/customer/brands/' + brandId + '/follow', {
                method: 'DELETE',
                headers: { 'Authorization': 'Bearer ' + token }
            });
            loadBrands();
        }

        document.getElementById('brandSearch').addEventListener('input', renderBrands);
        loadBrands();
    </script>
</body>
</html>
