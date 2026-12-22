<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no">
    <title>Your SHNOUP — Feed</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <style>
        * { box-sizing: border-box; margin: 0; padding: 0; }
        body {
            font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, Helvetica, Arial, sans-serif;
            background: #000000; color: #FFFFFF;
            min-height: 100vh; display: flex; flex-direction: column;
            padding-bottom: 72px;
        }
        .top-bar {
            position: fixed; top: 0; left: 0; right: 0; z-index: 50;
            display: flex; align-items: center; justify-content: center; gap: 20px;
            padding: 14px 16px;
            background: linear-gradient(to bottom, rgba(0,0,0,0.75), transparent);
        }
        .top-bar a { color: #CBD5E1; text-decoration: none; font-size: 15px; font-weight: 700; }
        .top-bar a.active { color: #FFFFFF; border-bottom: 2px solid #FFFFFF; padding-bottom: 4px; }
        .feed-container {
            flex: 1; display: flex; align-items: center; justify-content: center;
            padding: 64px 12px 16px;
        }
        .video-card {
            position: relative; width: 100%; max-width: 440px; height: calc(100vh - 150px);
            background: #1B2432; border-radius: 20px; overflow: hidden;
            display: flex; flex-direction: column; justify-content: flex-end;
        }
        .video-card video, .video-card img.media {
            position: absolute; inset: 0; width: 100%; height: 100%; object-fit: cover;
            pointer-events: none;
        }
        .card-overlay {
            position: relative; z-index: 10;
            padding: 20px 16px;
            background: linear-gradient(to top, rgba(0,0,0,0.85), transparent);
            display: flex; align-items: flex-end; justify-content: space-between;
        }
        .verified-badge { color: #F59E0B; font-size: 13px; font-weight: 700; margin-bottom: 4px; display: flex; align-items: center; gap: 5px; }
        .brand-row { display: flex; align-items: center; gap: 10px; margin-bottom: 6px; }
        .seller-name { font-size: 18px; font-weight: 800; }
        .follow-btn {
            padding: 4px 12px; border-radius: 8px; border: 1px solid #FFFFFF;
            background: rgba(0,0,0,0.35); color: #FFFFFF; font-size: 12px; font-weight: 700; cursor: pointer;
        }
        .caption { font-size: 14px; color: #E2E8F0; }
        .right-actions {
            display: flex; flex-direction: column; align-items: center; gap: 16px;
        }
        .r-btn {
            background: none; border: none; color: #FFFFFF; cursor: pointer;
            display: flex; flex-direction: column; align-items: center; gap: 3px; font-size: 12px; font-weight: 600;
        }
        .r-btn i { font-size: 24px; filter: drop-shadow(0 2px 4px rgba(0,0,0,0.5)); }
        .tutorial-modal {
            position: fixed; inset: 0; background: rgba(0,0,0,0.75); z-index: 200;
            display: flex; align-items: center; justify-content: center; padding: 20px;
        }
        .tutorial-box {
            background: #1B2432; border-radius: 24px; padding: 24px;
            width: 100%; max-width: 380px; text-align: center;
        }
        .tutorial-box h2 { font-size: 20px; margin-bottom: 10px; }
        .tut-item {
            background: rgba(255,255,255,0.06); border-radius: 14px;
            padding: 12px; margin-bottom: 10px; text-align: left; font-size: 14px;
        }
        .skip-btn {
            margin-top: 10px; padding: 10px 20px; border-radius: 20px;
            background: #249EF0; color: #FFFFFF; border: none; font-weight: 700; cursor: pointer;
        }
    </style>
</head>
<body>
    <div class="top-bar">
        <a href="{{ url('/app/feed') }}" class="active">Your SHNOUP</a>
        <a href="{{ url('/app/search') }}">AI Search</a>
        <a href="javascript:void(0)" onclick="openFilterModal()"><i class="fa-solid fa-sliders"></i> Filter</a>
    </div>

    <div class="feed-container">
        <div class="video-card" id="feedCard" onclick="togglePlayPause(event)">
            <button type="button" id="muteBtn" onclick="toggleMute(event)" style="position:absolute; top:calc(50% - 62px); left:50%; transform:translateX(-50%); z-index:20; width:40px; height:40px; border-radius:50%; background:rgba(0,0,0,0.45); border:none; color:#FFFFFF; font-size:16px; cursor:pointer;">
                <i class="fa-solid fa-volume-xmark" id="muteIcon"></i>
            </button>
            <div id="playBadge" style="display:none; position:absolute; top:50%; left:50%; transform:translate(-50%,-50%); z-index:20; width:64px; height:64px; border-radius:50%; background:rgba(0,0,0,0.5); color:#FFFFFF; font-size:26px; align-items:center; justify-content:center; pointer-events:none;">
                <i class="fa-solid fa-play"></i>
            </div>
            <div id="swipeBadge" style="display:none; position:absolute; top:24px; z-index:25; padding:8px 18px; border-radius:24px; color:#FFFFFF; font-size:15px; font-weight:800; letter-spacing:0.5px; pointer-events:none; box-shadow:0 4px 14px rgba(0,0,0,0.3);"></div>
            <div class="card-overlay">
                <div style="flex:1; padding-right:12px;">
                    <div class="verified-badge"><i class="fa-solid fa-certificate"></i> Verified Brand</div>
                    <div class="brand-row">
                        <span class="seller-name" id="cardSeller" style="cursor:pointer;" onclick="openSellerProfile()">Loading SHNOUP...</span>
                        <button class="follow-btn" id="followBtn" onclick="followCurrent()">+ Follow</button>
                    </div>
                    <div class="caption" id="cardCaption">Discovering products &amp; sellers for you</div>
                </div>
                <div class="right-actions">
                    <button class="r-btn" onclick="likeCurrent()"><i class="fa-regular fa-heart" id="likeIcon"></i><span id="likeCount">0</span></button>
                    <button class="r-btn" onclick="openCommentsModal()"><i class="fa-regular fa-comment-dots"></i><span id="commentCount">0</span></button>
                    <button class="r-btn" onclick="shareCurrent()"><i class="fa-solid fa-share-nodes"></i><span>Share</span></button>
                    <button class="r-btn" onclick="window.location.href='/app/report-seller'"><i class="fa-solid fa-triangle-exclamation"></i><span>Report</span></button>
                </div>
            </div>
        </div>
    </div>

    <div class="tutorial-modal" id="tutModal">
        <div class="tutorial-box">
            <h2>Welcome to SHNOUP!</h2>
            <p style="color:#94A3B8; font-size:13px; margin-bottom:14px;">Here's how to browse &amp; shop:</p>
            <div class="tut-item"><strong style="color:#EC4899;">Swipe Left / Wishlist:</strong> Save to your Wishlist</div>
            <div class="tut-item"><strong style="color:#249EF0;">Swipe Right / Basket:</strong> Add to your Basket</div>
            <div class="tut-item"><strong>Next / Scroll Down:</strong> Browse to next video</div>
            <button class="skip-btn" onclick="document.getElementById('tutModal').style.display='none'">Start Browsing</button>
        </div>
    </div>

    <!-- Filter Options Modal -->
    <div id="filterModal" style="display:none; position:fixed; inset:0; background:rgba(0,0,0,0.65); z-index:950; align-items:flex-end; justify-content:center;">
        <div style="background:#FFFFFF; color:#0F172A; width:100%; max-width:520px; max-height:90vh; border-radius:24px 24px 0 0; display:flex; flex-direction:column; overflow:hidden;">
            <div style="display:flex; align-items:center; justify-content:space-between; padding:16px 20px; border-bottom:1px solid #E2E8F0;">
                <span style="font-size:18px; font-weight:800;"><i class="fa-solid fa-sliders" style="color:#249EF0;"></i> Filter Options</span>
                <div style="display:flex; align-items:center; gap:14px;">
                    <button type="button" onclick="clearAllFilters()" style="background:none; border:none; color:#249EF0; font-weight:700; cursor:pointer;">Clear All</button>
                    <button type="button" onclick="closeFilterModal()" style="background:none; border:none; font-size:20px; color:#64748B; cursor:pointer;">&times;</button>
                </div>
            </div>

            <div style="flex:1; overflow-y:auto; padding:18px 20px;">
                <div style="font-weight:800; font-size:15px; margin-bottom:10px;"><i class="fa-solid fa-wand-magic-sparkles" style="color:#7C3AED;"></i> AI Search</div>
                <input type="text" id="fSearch" placeholder="Search Stratocaster, Emergency Plumber, Fender..." style="width:100%; padding:12px 14px; border:1.5px solid #A855F7; border-radius:14px; font-size:14px; outline:none; margin-bottom:10px;">
                <div style="font-size:12px; color:#64748B; margin-bottom:6px;">Smart Suggestions:</div>
                <div style="display:flex; flex-wrap:wrap; gap:6px; margin-bottom:14px;">
                    <button type="button" onclick="document.getElementById('fSearch').value='Physical Products'" style="padding:6px 12px; border-radius:16px; border:1px solid #E2E8F0; background:#F8FAFC; font-size:12px; font-weight:600; cursor:pointer;">&#10024; Physical Products</button>
                    <button type="button" onclick="document.getElementById('fSearch').value='Home & Living'" style="padding:6px 12px; border-radius:16px; border:1px solid #E2E8F0; background:#F8FAFC; font-size:12px; font-weight:600; cursor:pointer;">&#10024; Home &amp; Living</button>
                    <button type="button" onclick="document.getElementById('fSearch').value='Beauty & Grooming'" style="padding:6px 12px; border-radius:16px; border:1px solid #E2E8F0; background:#F8FAFC; font-size:12px; font-weight:600; cursor:pointer;">&#10024; Beauty &amp; Grooming</button>
                    <button type="button" onclick="document.getElementById('fSearch').value='Books & Learning'" style="padding:6px 12px; border-radius:16px; border:1px solid #E2E8F0; background:#F8FAFC; font-size:12px; font-weight:600; cursor:pointer;">&#10024; Books &amp; Learning</button>
                    <button type="button" onclick="document.getElementById('fSearch').value='Computers & Tech Gear'" style="padding:6px 12px; border-radius:16px; border:1px solid #E2E8F0; background:#F8FAFC; font-size:12px; font-weight:600; cursor:pointer;">&#10024; Computers &amp; Tech Gear</button>
                </div>

                <div style="display:flex; align-items:center; justify-content:space-between; border:1px solid #E2E8F0; border-radius:14px; padding:12px 14px; margin-bottom:16px;">
                    <div>
                        <div style="font-weight:700; font-size:14px;">SHNOUPON Deals</div>
                        <div style="font-size:12px; color:#64748B;">Show items with active SHNOUPON discounts</div>
                    </div>
                    <input type="checkbox" id="fShnoupon" style="width:20px; height:20px;">
                </div>

                <div style="font-weight:800; font-size:15px; margin-bottom:8px;">Location Search:</div>
                <input type="text" id="fLocation" placeholder="City, town or postcode..." style="width:100%; padding:11px 14px; border:1px solid #CBD5E1; border-radius:12px; font-size:14px; margin-bottom:12px;">

                <div style="font-weight:800; font-size:14px; margin-bottom:8px;">Distance Radius:</div>
                <div style="display:flex; flex-wrap:wrap; gap:8px; margin-bottom:16px;" id="fRadiusChips">
                    <button type="button" class="f-chip active" data-val="UK-wide" style="padding:7px 14px; border-radius:20px; border:1px solid #CBD5E1; background:#249EF0; color:#fff; font-size:13px; font-weight:600; cursor:pointer;">UK-Wide</button>
                    <button type="button" class="f-chip" data-val="Worldwide" style="padding:7px 14px; border-radius:20px; border:1px solid #CBD5E1; background:#fff; color:#334155; font-size:13px; font-weight:600; cursor:pointer;">Worldwide</button>
                    <button type="button" class="f-chip" data-val="1" style="padding:7px 14px; border-radius:20px; border:1px solid #CBD5E1; background:#fff; color:#334155; font-size:13px; font-weight:600; cursor:pointer;">1 mile</button>
                    <button type="button" class="f-chip" data-val="5" style="padding:7px 14px; border-radius:20px; border:1px solid #CBD5E1; background:#fff; color:#334155; font-size:13px; font-weight:600; cursor:pointer;">5 miles</button>
                    <button type="button" class="f-chip" data-val="10" style="padding:7px 14px; border-radius:20px; border:1px solid #CBD5E1; background:#fff; color:#334155; font-size:13px; font-weight:600; cursor:pointer;">10 miles</button>
                    <button type="button" class="f-chip" data-val="25" style="padding:7px 14px; border-radius:20px; border:1px solid #CBD5E1; background:#fff; color:#334155; font-size:13px; font-weight:600; cursor:pointer;">25 miles</button>
                    <button type="button" class="f-chip" data-val="50" style="padding:7px 14px; border-radius:20px; border:1px solid #CBD5E1; background:#fff; color:#334155; font-size:13px; font-weight:600; cursor:pointer;">50 miles</button>
                    <button type="button" class="f-chip" data-val="100" style="padding:7px 14px; border-radius:20px; border:1px solid #CBD5E1; background:#fff; color:#334155; font-size:13px; font-weight:600; cursor:pointer;">100 miles</button>
                </div>

                <div style="font-weight:800; font-size:15px; margin-bottom:8px;">Price Range:</div>
                <div style="display:flex; gap:8px; margin-bottom:10px;">
                    <button type="button" style="padding:6px 12px; border-radius:16px; border:none; background:#249EF0; color:#fff; font-size:12px; font-weight:700;">&pound; GBP</button>
                    <button type="button" style="padding:6px 12px; border-radius:16px; border:1px solid #CBD5E1; background:#fff; font-size:12px; font-weight:700;">$ USD</button>
                    <button type="button" style="padding:6px 12px; border-radius:16px; border:1px solid #CBD5E1; background:#fff; font-size:12px; font-weight:700;">&euro; EUR</button>
                </div>
                <div style="display:flex; gap:10px;">
                    <input type="number" id="fMinPrice" placeholder="Min (£ 0)" style="flex:1; padding:11px 14px; border:1px solid #CBD5E1; border-radius:12px; font-size:14px;">
                    <input type="number" id="fMaxPrice" placeholder="Max (£ 1,000,000)" style="flex:1; padding:11px 14px; border:1px solid #CBD5E1; border-radius:12px; font-size:14px;">
                </div>
            </div>

            <div style="display:flex; gap:12px; padding:14px 20px; border-top:1px solid #E2E8F0; background:#FFFFFF;">
                <button type="button" onclick="clearAllFilters()" style="flex:0.8; padding:13px; border-radius:26px; border:1px solid #CBD5E1; background:#FFFFFF; font-weight:700; cursor:pointer;">Clear All</button>
                <button type="button" onclick="applyFilters()" style="flex:1.2; padding:13px; border-radius:26px; border:none; background:#F59E0B; color:#FFFFFF; font-weight:700; font-size:15px; cursor:pointer;">Filter Search</button>
            </div>
        </div>
    </div>

    <!-- Comments Modal -->
    <div id="commentsModal" style="display:none; position:fixed; inset:0; background:rgba(0,0,0,0.65); z-index:960; align-items:flex-end; justify-content:center;">
        <div style="background:#1B2432; color:#FFFFFF; width:100%; max-width:520px; height:65vh; border-radius:24px 24px 0 0; display:flex; flex-direction:column; overflow:hidden;">
            <div style="display:flex; align-items:center; justify-content:space-between; padding:16px 20px; border-bottom:1px solid rgba(255,255,255,0.08);">
                <span id="commentsTitle" style="font-size:18px; font-weight:800;">Comments (0)</span>
                <button type="button" onclick="closeCommentsModal()" style="width:34px; height:34px; border-radius:50%; background:rgba(255,255,255,0.12); border:none; color:#FFFFFF; font-size:18px; cursor:pointer;">&times;</button>
            </div>
            <div id="commentsList" style="flex:1; overflow-y:auto; padding:20px;">
                <div style="text-align:center; padding:48px 16px; color:#94A3B8;">
                    <i class="fa-regular fa-comment" style="font-size:38px; margin-bottom:10px;"></i>
                    <div style="font-size:16px; font-weight:700; color:#E2E8F0; margin-bottom:4px;">No comments yet</div>
                    <div style="font-size:13px;">Be the first to comment!</div>
                </div>
            </div>
            <form onsubmit="submitComment(event)" style="display:flex; align-items:center; gap:10px; padding:12px 16px; border-top:1px solid rgba(255,255,255,0.08);">
                <input type="text" id="commentInput" placeholder="Add a comment..." required style="flex:1; padding:12px 16px; border-radius:24px; border:1px solid rgba(255,255,255,0.2); background:rgba(255,255,255,0.06); color:#FFFFFF; font-size:14px; outline:none;">
                <button type="submit" style="width:42px; height:42px; border-radius:50%; background:#249EF0; border:none; color:#FFFFFF; font-size:16px; cursor:pointer;"><i class="fa-solid fa-paper-plane"></i></button>
            </form>
        </div>
    </div>

    @include('customer.partials.bottom-nav', ['activeNav' => 'feed'])

    <script>
        let items = [];
        let idx = 0;
        let fRadius = 'UK-wide';

        function openFilterModal() { document.getElementById('filterModal').style.display = 'flex'; }
        function closeFilterModal() { document.getElementById('filterModal').style.display = 'none'; }

        document.querySelectorAll('#fRadiusChips .f-chip').forEach(btn => {
            btn.addEventListener('click', () => {
                document.querySelectorAll('#fRadiusChips .f-chip').forEach(c => { c.style.background = '#fff'; c.style.color = '#334155'; });
                btn.style.background = '#249EF0'; btn.style.color = '#fff';
                fRadius = btn.dataset.val;
            });
        });

        function clearAllFilters() {
            document.getElementById('fSearch').value = '';
            document.getElementById('fLocation').value = '';
            document.getElementById('fMinPrice').value = '';
            document.getElementById('fMaxPrice').value = '';
            document.getElementById('fShnoupon').checked = false;
            fRadius = 'UK-wide';
        }

        function applyFilters() {
            const params = new URLSearchParams();
            const q = document.getElementById('fSearch').value.trim();
            const loc = document.getElementById('fLocation').value.trim();
            if (q) params.set('search', q);
            if (loc) params.set('location', loc);
            params.set('radius', fRadius);
            closeFilterModal();
            window.history.replaceState({}, '', '/app/feed?' + params.toString());
            idx = 0;
            loadFeed();
        }

        async function loadFeed() {
            const params = new URLSearchParams(window.location.search);
            const token = localStorage.getItem('shnoup_customer_token') || '';
            try {
                const res = await fetch('/wp-json/brags/v1/customer/videos/suggested?' + params.toString(), {
                    headers: token ? { 'Authorization': 'Bearer ' + token } : {}
                });
                const json = await res.json();
                items = json.data || [];
                renderCurrent();
            } catch (e) {
                document.getElementById('cardCaption').textContent = 'Unable to load feed.';
            }
        }

        function renderCurrent() {
            const card = document.getElementById('feedCard');
            card.querySelectorAll('video, img.media').forEach(el => el.remove());
            if (!items.length) {
                document.getElementById('cardSeller').textContent = 'No Videos Found';
                document.getElementById('cardCaption').textContent = 'Try adjusting your search or location filters.';
                return;
            }
            const item = items[idx % items.length];
            document.getElementById('cardSeller').textContent = item.brand_name || item.title || 'SHNOUP';
            document.getElementById('cardCaption').textContent = item.caption || item.description || '';
            document.getElementById('likeCount').textContent = item.likes_count || 0;
            const likeIcon = document.getElementById('likeIcon');
            likeIcon.className = item.is_liked ? 'fa-solid fa-heart' : 'fa-regular fa-heart';
            likeIcon.style.color = item.is_liked ? '#EF4444' : '#FFFFFF';
            document.getElementById('commentCount').textContent = item.comments_count || 0;
            document.getElementById('followBtn').textContent = item.is_followed ? 'Following' : '+ Follow';

            if (item.video_url) {
                const v = document.createElement('video');
                v.src = item.video_url; v.autoplay = true; v.loop = true; v.muted = true; v.playsInline = true;
                card.prepend(v);
            } else if (item.thumbnail_url || (item.images && item.images[0])) {
                const img = document.createElement('img');
                img.className = 'media';
                img.src = item.thumbnail_url || item.images[0];
                card.prepend(img);
            }
        }

        function swipe(dir) {
            const item = items[idx % items.length];
            const token = localStorage.getItem('shnoup_customer_token');
            if (item && token) {
                fetch('/wp-json/brags/v1/customer/videos/swipe', {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json', 'Authorization': 'Bearer ' + token },
                    body: JSON.stringify({ video_id: item.id, direction: dir })
                });
            }

            const card = document.getElementById('feedCard');
            const badge = document.getElementById('swipeBadge');
            badge.style.display = 'block';
            if (dir === 'right') {
                badge.style.left = '20px';
                badge.style.right = 'auto';
                badge.style.background = '#249EF0';
                badge.innerHTML = '<i class="fa-solid fa-bag-shopping"></i> BASKET';
            } else {
                badge.style.right = '20px';
                badge.style.left = 'auto';
                badge.style.background = '#EC4899';
                badge.innerHTML = '<i class="fa-solid fa-heart"></i> WISHLIST';
            }

            card.style.transition = 'transform 0.28s ease, opacity 0.28s ease';
            card.style.transform = dir === 'right' ? 'translateX(140px) rotate(8deg)' : 'translateX(-140px) rotate(-8deg)';
            card.style.opacity = '0';

            setTimeout(() => {
                badge.style.display = 'none';
                card.style.transition = 'none';
                card.style.transform = 'none';
                card.style.opacity = '1';
                nextItem();
            }, 280);
        }

        function nextItem() {
            idx++;
            renderCurrent();
        }

        function openSellerProfile() {
            const item = items[idx % items.length];
            if (item && (item.seller_id || item.brand_id)) {
                window.location.href = '/app/seller/' + (item.seller_id || item.brand_id);
            }
        }

        function togglePlayPause(e) {
            if (e.target.closest('button') || e.target.closest('#cardSeller')) return;
            const v = document.querySelector('#feedCard video');
            if (!v) return;
            const badge = document.getElementById('playBadge');
            if (v.paused) {
                v.play();
                badge.style.display = 'none';
            } else {
                v.pause();
                badge.style.display = 'flex';
            }
        }

        function toggleMute(e) {
            e.stopPropagation();
            const v = document.querySelector('#feedCard video');
            const icon = document.getElementById('muteIcon');
            if (!v) return;
            v.muted = !v.muted;
            icon.className = v.muted ? 'fa-solid fa-volume-xmark' : 'fa-solid fa-volume-high';
        }

        function prevItem() {
            if (idx > 0) idx--;
            renderCurrent();
        }

        function likeCurrent() {
            const item = items[idx % items.length];
            if (!item) return;
            const token = localStorage.getItem('shnoup_customer_token');
            const isLiked = !!item.is_liked;
            if (token) {
                fetch('/wp-json/brags/v1/customer/videos/' + item.id + '/like', {
                    method: isLiked ? 'DELETE' : 'POST',
                    headers: { 'Authorization': 'Bearer ' + token }
                });
            }
            item.is_liked = !isLiked;
            item.likes_count = Math.max(0, (Number(item.likes_count) || 0) + (item.is_liked ? 1 : -1));
            document.getElementById('likeCount').textContent = item.likes_count;
            const icon = document.getElementById('likeIcon');
            icon.className = item.is_liked ? 'fa-solid fa-heart' : 'fa-regular fa-heart';
            icon.style.color = item.is_liked ? '#EF4444' : '#FFFFFF';
        }

        function followCurrent() {
            const item = items[idx % items.length];
            if (!item || !item.brand_id) return;
            const token = localStorage.getItem('shnoup_customer_token');
            const isFollowed = !!item.is_followed;
            if (token) {
                fetch('/wp-json/brags/v1/customer/brands/' + item.brand_id + '/follow', {
                    method: isFollowed ? 'DELETE' : 'POST',
                    headers: { 'Authorization': 'Bearer ' + token }
                });
            }
            item.is_followed = !isFollowed;
            document.getElementById('followBtn').textContent = item.is_followed ? 'Following' : '+ Follow';
        }

        function shareCurrent() {
            const item = items[idx % items.length];
            if (item && navigator.share) {
                navigator.share({ title: item.title || 'SHNOUP', url: item.share_url || window.location.href });
            } else if (item && item.share_url) {
                navigator.clipboard?.writeText(item.share_url);
                alert('Share link copied!');
            }
        }

        async function openCommentsModal() {
            document.getElementById('commentsModal').style.display = 'flex';
            const item = items[idx % items.length];
            if (!item) return;
            try {
                const res = await fetch('/wp-json/brags/v1/customer/videos/' + item.id + '/comments');
                const json = await res.json();
                const list = json.data || [];
                document.getElementById('commentsTitle').textContent = `Comments (${list.length})`;
                const el = document.getElementById('commentsList');
                if (!list.length) {
                    el.innerHTML = `<div style="text-align:center; padding:48px 16px; color:#94A3B8;"><i class="fa-regular fa-comment" style="font-size:38px; margin-bottom:10px;"></i><div style="font-size:16px; font-weight:700; color:#E2E8F0; margin-bottom:4px;">No comments yet</div><div style="font-size:13px;">Be the first to comment!</div></div>`;
                } else {
                    el.innerHTML = list.map(c => `<div style="margin-bottom:14px;"><div style="font-weight:700; font-size:13px; color:#38BDF8;">${c.user_name || 'User'}</div><div style="font-size:14px; color:#E2E8F0;">${c.comment || c.content || ''}</div></div>`).join('');
                }
            } catch (e) {}
        }

        function closeCommentsModal() { document.getElementById('commentsModal').style.display = 'none'; }

        async function submitComment(e) {
            e.preventDefault();
            const item = items[idx % items.length];
            const token = localStorage.getItem('shnoup_customer_token') || '';
            const text = document.getElementById('commentInput').value.trim();
            if (!item || !text || !token) return;
            await fetch('/wp-json/brags/v1/customer/videos/' + item.id + '/comments', {
                method: 'POST',
                headers: { 'Content-Type': 'application/json', 'Authorization': 'Bearer ' + token },
                body: JSON.stringify({ comment: text })
            });
            document.getElementById('commentInput').value = '';
            openCommentsModal();
        }

        // Touch, Mouse Drag & Keyboard Swipe Support
        let startX = 0, startY = 0, isDragging = false;
        const feedCard = document.getElementById('feedCard');

        feedCard.addEventListener('touchstart', e => {
            startX = e.touches[0].clientX;
            startY = e.touches[0].clientY;
            feedCard.style.transition = 'none';
        }, { passive: true });

        feedCard.addEventListener('touchmove', e => {
            const dx = e.touches[0].clientX - startX;
            const dy = e.touches[0].clientY - startY;
            if (Math.abs(dx) > Math.abs(dy) && Math.abs(dx) > 10) {
                updateDragPreview(dx);
            }
        }, { passive: true });

        feedCard.addEventListener('touchend', e => {
            const dx = e.changedTouches[0].clientX - startX;
            const dy = e.changedTouches[0].clientY - startY;
            resetDragPreview();
            handleGesture(dx, dy);
        });

        feedCard.addEventListener('mousedown', e => {
            if (e.target.closest('button') || e.target.closest('#cardSeller')) return;
            isDragging = true;
            startX = e.clientX;
            startY = e.clientY;
            feedCard.style.transition = 'none';
        });

        window.addEventListener('mousemove', e => {
            if (!isDragging) return;
            const dx = e.clientX - startX;
            const dy = e.clientY - startY;
            if (Math.abs(dx) > Math.abs(dy) && Math.abs(dx) > 10) {
                updateDragPreview(dx);
            }
        });

        window.addEventListener('mouseup', e => {
            if (!isDragging) return;
            isDragging = false;
            resetDragPreview();
            handleGesture(e.clientX - startX, e.clientY - startY);
        });

        function updateDragPreview(dx) {
            const rot = dx * 0.04;
            feedCard.style.transform = `translateX(${dx}px) rotate(${rot}deg)`;
            const badge = document.getElementById('swipeBadge');
            badge.style.display = 'block';
            if (dx > 0) {
                feedCard.style.border = '2px solid #249EF0';
                badge.style.left = '20px'; badge.style.right = 'auto'; badge.style.background = '#249EF0';
                badge.innerHTML = '<i class="fa-solid fa-bag-shopping"></i> BASKET';
            } else {
                feedCard.style.border = '2px solid #EC4899';
                badge.style.right = '20px'; badge.style.left = 'auto'; badge.style.background = '#EC4899';
                badge.innerHTML = '<i class="fa-solid fa-heart"></i> WISHLIST';
            }
        }

        function resetDragPreview() {
            feedCard.style.border = 'none';
            feedCard.style.transform = 'none';
            document.getElementById('swipeBadge').style.display = 'none';
        }

        function handleGesture(dx, dy) {
            if (Math.abs(dx) > Math.abs(dy) && Math.abs(dx) > 50) {
                swipe(dx > 0 ? 'right' : 'left');
            } else if (Math.abs(dy) > Math.abs(dx) && Math.abs(dy) > 50) {
                if (dy < 0) nextItem();
                else prevItem();
            }
        }

        window.addEventListener('keydown', e => {
            if (e.key === 'ArrowLeft') swipe('left');
            else if (e.key === 'ArrowRight') swipe('right');
            else if (e.key === 'ArrowUp' || e.key === 'ArrowDown') nextItem();
        });

        let wheelLock = false;
        feedCard.addEventListener('wheel', e => {
            e.preventDefault();
            if (wheelLock) return;
            wheelLock = true;
            if (e.deltaY > 0) nextItem();
            else if (e.deltaY < 0) prevItem();
            setTimeout(() => { wheelLock = false; }, 400);
        }, { passive: false });

        loadFeed();
    </script>
</body>
</html>
