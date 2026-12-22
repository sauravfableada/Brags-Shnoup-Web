<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no">
    <title>Seller Profile — SHNOUP</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <style>
        * { box-sizing: border-box; margin: 0; padding: 0; }
        body {
            font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, Helvetica, Arial, sans-serif;
            background: #FFFFFF; color: #0F172A; min-height: 100vh; display: flex; flex-direction: column; padding-bottom: 84px;
        }
        .header-wrap { background: #1B2432; width: 100%; }
        .header { padding: 16px 20px; max-width: 560px; width: 100%; margin: 0 auto; display: flex; align-items: center; justify-content: space-between; }
        .back-btn { width: 50px; height: 50px; border-radius: 50%; background: #FFFFFF; color: #249EF0; border: 2px solid #249EF0; display: flex; align-items: center; justify-content: center; text-decoration: none; font-size: 18px; }
        .header-logo { height: 70px; }
        .container { max-width: 560px; width: 100%; margin: 0 auto; padding: 20px 16px; }
        .top-profile { display: flex; align-items: center; justify-content: space-between; margin-bottom: 16px; }
        .side-actions { display: flex; flex-direction: column; gap: 16px; align-items: center; }
        .circle-act {
            display: flex; flex-direction: column; align-items: center; gap: 4px;
            background: none; border: none; color: #334155; font-size: 12px; font-weight: 600; cursor: pointer; text-decoration: none;
        }
        .circle-act i {
            width: 44px; height: 44px; border-radius: 50%; background: #F1F5F9;
            display: flex; align-items: center; justify-content: center; font-size: 18px; color: #475569;
        }
        .avatar {
            width: 110px; height: 110px; border-radius: 50%; object-fit: cover;
            border: 3px solid #F1F5F9; box-shadow: 0 4px 16px rgba(0,0,0,0.08);
        }
        .store-name { text-align: center; font-size: 24px; font-weight: 800; margin-bottom: 6px; }
        .bio { text-align: center; font-size: 14px; color: #64748B; margin-bottom: 14px; }
        .pills { display: flex; justify-content: center; gap: 10px; margin-bottom: 20px; }
        .pill { background: #F1F5F9; padding: 6px 14px; border-radius: 20px; font-size: 13px; font-weight: 600; color: #475569; }
        .cat-tabs { display: flex; gap: 8px; overflow-x: auto; padding-bottom: 10px; margin-bottom: 14px; }
        .cat-tab {
            padding: 7px 14px; border-radius: 10px; border: 1px solid #E2E8F0; background: #F1F5F9;
            color: #475569; font-size: 13px; font-weight: 700; white-space: nowrap; cursor: pointer;
        }
        .cat-tab.active { background: #EFF6FF; color: #249EF0; border-color: #249EF0; }
        .grid { display: grid; grid-template-columns: repeat(2, minmax(0, 1fr)); gap: 12px; }
        .prod-card { text-decoration: none; color: #0F172A; min-width: 0; overflow: hidden; }
        .prod-thumb { width: 100%; height: 180px; border-radius: 14px; object-fit: cover; background: #F1F5F9; margin-bottom: 6px; display: block; }
        .prod-title { font-size: 14px; font-weight: 700; white-space: nowrap; overflow: hidden; text-overflow: ellipsis; }
        .prod-price { font-size: 14px; font-weight: 700; color: #249EF0; }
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
        <a href="javascript:history.back()" class="back-btn"><svg width="40" height="40" viewBox="0 0 24 24" fill="#249EF0"><path d="M12 4l-8 8 8 8v-5h8v-6h-8V4z"/></svg></a>
        <img src="{{ \App\Models\Setting::get('site_logo') ?: asset('images/logo.png') }}" alt="SHNOUP" class="header-logo">
    </header></div>

    <div class="container">
        <div class="top-profile">
            <div class="side-actions">
                <button class="circle-act" onclick="toggleFollow()"><i class="fa-solid fa-user-plus"></i><span id="followTxt">Follow</span></button>
                <button class="circle-act" onclick="shareSeller()"><i class="fa-solid fa-share-nodes"></i><span>Share</span></button>
            </div>
            <img id="sellerAvatar" class="avatar" src="" alt="">
            <div class="side-actions">
                <button type="button" class="circle-act" onclick="openSellerDetails()"><i class="fa-solid fa-circle-info"></i><span>Seller</span></button>
                <a href="{{ url('/app/report-seller') }}" class="circle-act"><i class="fa-solid fa-triangle-exclamation"></i><span>Report</span></a>
            </div>
        </div>

        <h1 class="store-name" id="storeName">Loading...</h1>
        <p class="bio" id="storeBio"></p>

        <div class="pills">
            <span class="pill" id="followersPill">0 followers</span>
            <span class="pill">Standard brand</span>
        </div>

        <div class="cat-tabs" id="sellerCats"></div>
        <div class="grid" id="sellerVideos"></div>
    </div>

    <a href="{{ url('/app/support-chat') }}" class="support-fab">
        <i class="fa-regular fa-comment-dots"></i>
        <span>Contact<br>Support</span>
    </a>

    <!-- Seller Details Modal -->
    <div id="sellerDetailsModal" onclick="if(event.target===this)this.style.display='none'" style="display:none; position:fixed; inset:0; background:rgba(0,0,0,0.55); z-index:950; align-items:flex-end; justify-content:center;">
        <div style="background:#FFFFFF; color:#0F172A; width:100%; max-width:520px; border-radius:24px 24px 0 0; padding:24px 20px 32px;">
            <div style="width:40px; height:4px; background:#CBD5E1; border-radius:4px; margin:0 auto 18px;"></div>
            <h2 style="font-size:20px; font-weight:800; color:#249EF0; margin-bottom:18px;">Seller Details</h2>
            <div style="border-bottom:1px solid #E2E8F0; padding-bottom:12px; margin-bottom:12px;">
                <div style="font-size:12px; color:#64748B;">Store Name</div>
                <div id="sdStoreName" style="font-size:16px; font-weight:600; margin-top:4px;"></div>
            </div>
            <div style="border-bottom:1px solid #E2E8F0; padding-bottom:12px; margin-bottom:12px;">
                <div style="font-size:12px; color:#64748B;">Bio</div>
                <div id="sdBio" style="font-size:16px; font-weight:600; margin-top:4px;"></div>
            </div>
            <div style="border-bottom:1px solid #E2E8F0; padding-bottom:12px; margin-bottom:12px;">
                <div style="font-size:12px; color:#64748B;">Followers</div>
                <div id="sdFollowers" style="font-size:16px; font-weight:600; margin-top:4px;"></div>
            </div>
            <div style="border-bottom:1px solid #E2E8F0; padding-bottom:12px;">
                <div style="font-size:12px; color:#64748B;">Categories</div>
                <div id="sdCategories" style="font-size:16px; font-weight:600; margin-top:4px;"></div>
            </div>
        </div>
    </div>

    @include('customer.partials.bottom-nav', ['activeNav' => 'feed'])

    <script>
        const sellerId = @json(request()->route('id'));
        let sellerVids = [];
        let brandId = sellerId;
        let isFollowed = false;

        function renderSellerVids(cat = 'All') {
            const list = cat === 'All' ? sellerVids : sellerVids.filter(v => (v.category_name || '') === cat);
            document.getElementById('sellerVideos').innerHTML = list.map(v => `
                <a href="/app/feed" class="prod-card">
                    <img class="prod-thumb" src="${v.thumbnail_url || (v.images && v.images[0]) || ''}" alt="">
                    <div class="prod-title">${v.title || v.caption || 'Product'}</div>
                    <div class="prod-price">${v.price || '£0.00'}</div>
                </a>
            `).join('');
        }

        function selectSellerCat(cat, btn) {
            document.querySelectorAll('.cat-tab').forEach(b => b.classList.remove('active'));
            btn.classList.add('active');
            renderSellerVids(cat);
        }

        async function loadSeller() {
            const token = localStorage.getItem('shnoup_customer_token') || '';
            try {
                const res = await fetch('/wp-json/brags/v1/customer/sellers/' + sellerId, {
                    headers: token ? { 'Authorization': 'Bearer ' + token } : {}
                });
                const json = await res.json();
                const d = json.data || json;
                document.getElementById('storeName').textContent = d.store_name || d.business_name || d.name || 'Seller';
                document.getElementById('storeBio').textContent = d.bio || d.description || '';
                document.getElementById('sellerAvatar').src = d.avatar_url || '';
                document.getElementById('followersPill').textContent = (d.follower_count || 0) + ' followers';
                brandId = d.brand_id || 0;
                isFollowed = !!(d.is_saved || d.is_followed);
                if (!isFollowed && token) {
                    try {
                        const sRes = await fetch('/wp-json/brags/v1/customer/sellers', {
                            headers: { 'Authorization': 'Bearer ' + token }
                        });
                        const sJson = await sRes.json();
                        const savedList = sJson.data || [];
                        isFollowed = savedList.some(s => Number(s.seller_id || s.id) === Number(sellerId));
                    } catch (e) {}
                }
                document.getElementById('followTxt').textContent = isFollowed ? 'Unfollow' : 'Follow';
                sellerVids = d.videos || [];

                const cats = ['All', ...new Set(sellerVids.map(v => v.category_name).filter(Boolean))];
                document.getElementById('sellerCats').innerHTML = cats.map((c, i) => `
                    <button type="button" class="cat-tab ${i === 0 ? 'active' : ''}" onclick="selectSellerCat('${c.replace(/'/g, "\\'")}', this)">${c}</button>
                `).join('');

                renderSellerVids('All');
            } catch (e) {}
        }
        function shareSeller() {
            const name = document.getElementById('storeName').textContent;
            const bio = document.getElementById('storeBio').textContent;
            const shareUrl = 'https://www.shnoup.com/share?sellerId=' + sellerId;
            const shareText = `🌟 Check out ${name} on SHNOUP!\n${bio ? bio + '\n\n' : '\n'}🔗 Discover products & exclusive offers:`;
            if (navigator.share) {
                navigator.share({ title: name, text: shareText, url: shareUrl }).catch(() => {});
            } else {
                navigator.clipboard?.writeText(shareText + '\n' + shareUrl);
                alert('Share message copied to clipboard!');
            }
        }

        function toggleFollow() {
            const token = localStorage.getItem('shnoup_customer_token') || '';
            if (!token) return window.location.href = '/customer/login';
            fetch('/wp-json/brags/v1/customer/sellers', {
                method: isFollowed ? 'DELETE' : 'POST',
                headers: { 'Content-Type': 'application/json', 'Authorization': 'Bearer ' + token },
                body: JSON.stringify({ seller_id: String(sellerId), brand_id: String(brandId || '') })
            });
            isFollowed = !isFollowed;
            document.getElementById('followTxt').textContent = isFollowed ? 'Unfollow' : 'Follow';
            const pill = document.getElementById('followersPill');
            const cur = parseInt(pill.textContent, 10) || 0;
            const next = Math.max(0, cur + (isFollowed ? 1 : -1));
            pill.textContent = next + (next === 1 ? ' follower' : ' followers');
        }

        function openSellerDetails() {
            document.getElementById('sdStoreName').textContent = document.getElementById('storeName').textContent;
            document.getElementById('sdBio').textContent = document.getElementById('storeBio').textContent || '—';
            document.getElementById('sdFollowers').textContent = document.getElementById('followersPill').textContent;
            const cats = [...new Set(sellerVids.map(v => v.category_name).filter(Boolean))];
            document.getElementById('sdCategories').textContent = cats.length ? cats.join(', ') : '—';
            document.getElementById('sellerDetailsModal').style.display = 'flex';
        }

        loadSeller();
    </script>
</body>
</html>
