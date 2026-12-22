<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no">
    <title>Search — SHNOUP</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <style>
        * { box-sizing: border-box; margin: 0; padding: 0; }
        body {
            font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, Helvetica, Arial, sans-serif;
            background-color: #1B2432;
            min-height: 100vh;
            display: flex;
            flex-direction: column;
            padding-bottom: 76px;
        }
        .header {
            padding: 16px 20px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            max-width: 560px;
            width: 100%;
            margin: 0 auto;
        }
        .back-btn {
            width: 50px; height: 50px; border-radius: 50%;
            background: #FFFFFF; color: #249EF0; border: 2px solid #249EF0;
            display: flex; align-items: center; justify-content: center;
            text-decoration: none; font-size: 18px;
        }
        .header-logo { height: 70px; }
        .card-wrap { flex: 1; display: flex; justify-content: center; padding: 8px 16px 20px; }
        .card {
            background: #FFFFFF; color: #0F172A;
            width: 100%; max-width: 520px;
            border-radius: 26px; padding: 26px 20px;
        }
        h1 { font-size: 24px; font-weight: 800; line-height: 1.25; margin-bottom: 8px; }
        .subtitle { font-size: 14px; color: #64748B; margin-bottom: 20px; }
        .section-label { font-size: 15px; font-weight: 700; margin-bottom: 10px; display: flex; align-items: center; gap: 8px; }
        .search-box {
            display: flex; align-items: center; gap: 10px;
            background: #F1F5F9; border-radius: 14px; padding: 12px 14px; margin-bottom: 8px;
        }
        .search-box input {
            flex: 1; border: none; background: transparent; font-size: 15px; outline: none;
        }
        .hint { font-size: 12px; color: #64748B; margin-bottom: 18px; }
        .loc-card {
            border: 1px solid #E2E8F0; border-radius: 16px; padding: 16px; margin-bottom: 18px;
        }
        .use-loc-btn {
            display: inline-flex; align-items: center; gap: 6px;
            padding: 7px 14px; border-radius: 20px;
            border: 1px solid #249EF0; background: #EFF6FF; color: #249EF0;
            font-size: 13px; font-weight: 600; cursor: pointer; margin-bottom: 12px;
        }
        .loc-input {
            display: flex; align-items: center; gap: 10px;
            border: 1px solid #CBD5E1; border-radius: 12px; padding: 11px 14px; margin-bottom: 14px;
        }
        .loc-input input { flex: 1; border: none; outline: none; font-size: 14px; }
        .radius-header { display: flex; justify-content: space-between; align-items: center; margin-bottom: 10px; }
        .radius-badge {
            background: #EFF6FF; color: #249EF0; padding: 4px 10px; border-radius: 12px;
            font-size: 12px; font-weight: 700;
        }
        .chips {
            display: flex; flex-wrap: nowrap; overflow-x: auto; gap: 8px; padding-bottom: 4px;
        }
        .chip {
            padding: 8px 14px; border-radius: 20px; border: 1px solid #CBD5E1;
            background: #FFFFFF; color: #334155; font-size: 13px; font-weight: 600;
            white-space: nowrap; cursor: pointer;
        }
        .chip.active { background: #249EF0; color: #FFFFFF; border-color: #249EF0; }
        .start-btn {
            width: 100%; padding: 15px; border-radius: 14px;
            background: #249EF0; color: #FFFFFF; font-size: 16px; font-weight: 700;
            border: none; cursor: pointer; display: flex; align-items: center; justify-content: center; gap: 8px;
        }
    </style>
</head>
<body>
    <header class="header">
        <a href="{{ url('/app/feed') }}" class="back-btn"><svg width="40" height="40" viewBox="0 0 24 24" fill="#249EF0"><path d="M12 4l-8 8 8 8v-5h8v-6h-8V4z"/></svg></a>
        <img src="{{ \App\Models\Setting::get('site_logo') ?: asset('images/logo.png') }}" alt="SHNOUP" class="header-logo">
    </header>

    <div class="card-wrap">
        <div class="card">
            <h1>What are you looking for today?</h1>
            <p class="subtitle">Search products, services or businesses using AI.</p>

            <div class="section-label"><i class="fa-solid fa-magnifying-glass"></i> Search Anything</div>
            <div class="search-box">
                <input type="text" id="searchQuery" placeholder="Electric guitar, running shoes under £20, plumber...">
                <i class="fa-solid fa-microphone" style="color:#334155; cursor:pointer;" onclick="startVoice()"></i>
            </div>
            <p class="hint">Type or tap <i class="fa-solid fa-microphone"></i> to tell SHNOUP what you're looking for</p>

            <div class="loc-card">
                <div class="section-label"><i class="fa-solid fa-location-dot" style="color:#249EF0;"></i> Location (Optional)</div>
                <button type="button" class="use-loc-btn" onclick="useGps()">
                    <i class="fa-solid fa-crosshairs"></i> Use My Location
                </button>
                <div class="loc-input">
                    <i class="fa-solid fa-magnifying-glass" style="color:#64748B;"></i>
                    <input type="text" id="locationText" placeholder="City, town or postcode...">
                </div>
                <div class="radius-header">
                    <span style="font-size:14px; font-weight:700;"><i class="fa-solid fa-circle-dot" style="color:#249EF0;"></i> Radius</span>
                    <span class="radius-badge" id="radiusBadge">UK-Wide</span>
                </div>
                <div class="chips" id="radiusChips">
                    <button type="button" class="chip active" data-val="UK-wide">UK-Wide</button>
                    <button type="button" class="chip" data-val="Worldwide">Worldwide</button>
                    <button type="button" class="chip" data-val="1">1 mile</button>
                    <button type="button" class="chip" data-val="5">5 miles</button>
                    <button type="button" class="chip" data-val="10">10 miles</button>
                    <button type="button" class="chip" data-val="25">25 miles</button>
                    <button type="button" class="chip" data-val="50">50 miles</button>
                    <button type="button" class="chip" data-val="100">100 miles</button>
                </div>
            </div>

            <button type="button" class="start-btn" onclick="startShnouping()">
                <i class="fa-solid fa-circle-play"></i> Start Shnouping
            </button>

            <div id="liveSearchResults" style="margin-top:16px;"></div>

            <div style="display:flex;align-items:center;gap:12px;margin:20px 0;color:#475569;font-size:13px;font-weight:700;">
                <span style="flex:1;height:1px;background:#E2E8F0;"></span>
                <span>OR</span>
                <span style="flex:1;height:1px;background:#E2E8F0;"></span>
            </div>

            <a href="{{ url('/app/categories') }}" style="display:flex;align-items:center;justify-content:center;gap:8px;width:100%;padding:14px;border-radius:14px;background:#56B4F5;color:#FFFFFF;font-size:16px;font-weight:700;text-decoration:none;margin-bottom:12px;">
                <i class="fa-solid fa-folder"></i> Browse Categories
            </a>

            <a href="{{ url('/app/feed') }}" style="display:flex;align-items:center;justify-content:center;gap:8px;width:100%;padding:14px;border-radius:14px;background:#56B4F5;color:#FFFFFF;font-size:16px;font-weight:700;text-decoration:none;margin-bottom:18px;">
                <i class="fa-solid fa-wand-magic-sparkles"></i> Just Browse
            </a>

            <div style="background:#1B2432;color:#FFFFFF;border-radius:16px;padding:16px;text-align:center;">
                <div style="font-size:13px;font-weight:800;letter-spacing:0.5px;color:#38BDF8;margin-bottom:6px;">
                    <i class="fa-solid fa-hand-pointer"></i> HOW SWIPING WORKS
                </div>
                <div style="font-size:14px;color:#E2E8F0;margin-bottom:6px;">Swipe down to view the next video</div>
                <div style="font-size:13px;color:#CBD5E1;font-weight:600;">
                    &#128073; Left: Wishlist &#10084;&#65039; &nbsp;|&nbsp; Right: Basket &#128722; &#128072;
                </div>
            </div>
        </div>
    </div>

    @include('customer.partials.bottom-nav', ['activeNav' => 'feed'])

    <script>
        let selectedRadius = 'UK-wide';
        let userLat = '';
        let userLng = '';

        document.querySelectorAll('#radiusChips .chip').forEach(btn => {
            btn.addEventListener('click', () => {
                document.querySelectorAll('#radiusChips .chip').forEach(c => c.classList.remove('active'));
                btn.classList.add('active');
                selectedRadius = btn.dataset.val;
                document.getElementById('radiusBadge').textContent = btn.textContent;
            });
        });

        function useGps() {
            if (!navigator.geolocation) return alert('Geolocation not supported.');
            const inp = document.getElementById('locationText');
            inp.value = 'Detecting location...';
            navigator.geolocation.getCurrentPosition(async pos => {
                userLat = pos.coords.latitude;
                userLng = pos.coords.longitude;
                try {
                    const res = await fetch(`https://nominatim.openstreetmap.org/reverse?format=json&lat=${userLat}&lon=${userLng}`);
                    const data = await res.json();
                    const addr = data.address || {};
                    const place = [addr.city || addr.town || addr.village || addr.county, addr.state, addr.country].filter(Boolean).join(', ');
                    inp.value = place || data.display_name || 'Current Location';
                } catch (e) {
                    inp.value = 'Current Location';
                }
            }, () => {
                inp.value = '';
                alert('Unable to access your location.');
            });
        }

        function startVoice() {
            const SpeechRecognition = window.SpeechRecognition || window.webkitSpeechRecognition;
            if (!SpeechRecognition) return alert('Voice search not supported in this browser.');
            const rec = new SpeechRecognition();
            rec.onresult = e => { document.getElementById('searchQuery').value = e.results[0][0].transcript; };
            rec.start();
        }

        let liveTimer = null;
        document.getElementById('searchQuery').addEventListener('input', function() {
            clearTimeout(liveTimer);
            const q = this.value.trim();
            const box = document.getElementById('liveSearchResults');
            if (q.length < 2) { box.innerHTML = ''; return; }
            liveTimer = setTimeout(async () => {
                const token = localStorage.getItem('shnoup_customer_token') || '';
                try {
                    const res = await fetch('/wp-json/brags/v1/customer/videos/suggested?search=' + encodeURIComponent(q), {
                        headers: token ? { 'Authorization': 'Bearer ' + token } : {}
                    });
                    const json = await res.json();
                    const items = (json.data || []).slice(0, 5);
                    box.innerHTML = items.map(item => {
                        if (item.is_web_card || item.media_type === 'web') {
                            return `
                                <div style="display:flex;align-items:center;gap:12px;padding:12px;border:1px solid #E2E8F0;border-radius:16px;margin-bottom:10px;">
                                    <div style="width:56px;height:56px;border-radius:12px;background:#0284C7;color:#fff;display:flex;align-items:center;justify-content:center;font-size:22px;flex-shrink:0;"><i class="fa-solid fa-globe"></i></div>
                                    <div style="flex:1;min-width:0;">
                                        <div style="font-weight:700;font-size:15px;white-space:nowrap;overflow:hidden;text-overflow:ellipsis;">${item.title || 'Web Result'} <span style="background:#E0F2FE;color:#0284C7;font-size:10px;padding:2px 6px;border-radius:6px;">WEB</span></div>
                                        <div style="font-size:13px;color:#249EF0;">${item.website_domain || ''}</div>
                                    </div>
                                    <a href="${item.destination_link || '#'}" target="_blank" style="padding:7px 12px;border:1px solid #CBD5E1;border-radius:20px;font-size:12px;font-weight:700;color:#0F172A;text-decoration:none;white-space:nowrap;">Website <i class="fa-solid fa-arrow-up-right-from-square"></i></a>
                                </div>
                            `;
                        }
                        return `
                            <a href="/app/feed?search=${encodeURIComponent(q)}" style="display:flex;align-items:center;gap:12px;padding:12px;border:1px solid #E2E8F0;border-radius:16px;margin-bottom:10px;text-decoration:none;color:#0F172A;">
                                <img src="${item.thumbnail_url || (item.images && item.images[0]) || ''}" style="width:56px;height:56px;border-radius:12px;object-fit:cover;flex-shrink:0;">
                                <div style="flex:1;min-width:0;">
                                    <div style="font-weight:700;font-size:15px;white-space:nowrap;overflow:hidden;text-overflow:ellipsis;">${item.title || item.caption || 'Video'}</div>
                                    <div style="font-size:12px;color:#64748B;">${item.brand_name || ''}</div>
                                </div>
                                <i class="fa-solid fa-chevron-right" style="color:#94A3B8;"></i>
                            </a>
                        `;
                    }).join('');
                } catch (e) {}
            }, 350);
        });

        function startShnouping() {
            const params = new URLSearchParams();
            const q = document.getElementById('searchQuery').value.trim();
            const loc = document.getElementById('locationText').value.trim();
            if (q) params.set('search', q);
            if (loc && loc !== 'Current Location') params.set('location', loc);
            if (userLat && userLng) {
                params.set('latitude', userLat);
                params.set('longitude', userLng);
            }
            params.set('radius', selectedRadius);
            window.location.href = '/app/feed?' + params.toString();
        }
    </script>
</body>
</html>
