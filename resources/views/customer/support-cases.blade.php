<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no">
    <title>Support Case Log — SHNOUP</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <style>
        * { box-sizing: border-box; margin: 0; padding: 0; }
        body {
            font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, Helvetica, Arial, sans-serif;
            background: #FFFFFF; color: #0F172A; min-height: 100vh; display: flex; flex-direction: column;
        }
        .header-wrap { background: #1B2432; width: 100%; }
        .header { padding: 16px 20px; max-width: 560px; width: 100%; margin: 0 auto; display: flex; align-items: center; justify-content: space-between; }
        .back-btn { width: 50px; height: 50px; border-radius: 50%; background: #FFFFFF; color: #249EF0; border: 2px solid #249EF0; display: flex; align-items: center; justify-content: center; text-decoration: none; }
        .header-logo { height: 70px; }
        .container { max-width: 560px; width: 100%; margin: 0 auto; padding: 20px 16px; }
        h1 { font-size: 26px; font-weight: 800; color: #249EF0; margin-bottom: 16px; }
        .top-row { display: flex; gap: 10px; margin-bottom: 14px; }
        .search-box { flex: 1; display: flex; align-items: center; gap: 8px; background: #F1F5F9; border-radius: 14px; padding: 11px 14px; }
        .search-box input { flex: 1; border: none; background: transparent; outline: none; font-size: 14px; }
        .btn-new {
            padding: 11px 16px; border-radius: 12px; background: #F59E0B; color: #FFFFFF;
            font-size: 14px; font-weight: 700; text-decoration: none; white-space: nowrap; display: flex; align-items: center; gap: 6px;
        }
        .chips { display: flex; gap: 10px; margin-bottom: 24px; }
        .chip {
            padding: 8px 16px; border-radius: 10px; border: 1px solid #CBD5E1; background: #F8FAFC;
            font-size: 14px; font-weight: 600; color: #334155; cursor: pointer;
        }
        .chip.active { background: #249EF0; color: #FFFFFF; border-color: #249EF0; }
        .empty { text-align: center; padding: 56px 20px; }
        .empty i { font-size: 48px; color: #CBD5E1; margin-bottom: 14px; }
        .empty h3 { font-size: 20px; font-weight: 800; margin-bottom: 8px; color: #475569; }
        .empty p { font-size: 14px; color: #64748B; margin-bottom: 22px; line-height: 1.5; }
        .btn-blue {
            display: inline-block; padding: 14px 28px; border-radius: 14px; background: #249EF0; color: #FFFFFF;
            font-size: 16px; font-weight: 700; text-decoration: none;
        }
    </style>
</head>
<body>
    <div class="header-wrap"><header class="header">
        <a href="{{ url('/app/profile') }}" class="back-btn"><svg width="40" height="40" viewBox="0 0 24 24" fill="#249EF0"><path d="M12 4l-8 8 8 8v-5h8v-6h-8V4z"/></svg></a>
        <img src="{{ \App\Models\Setting::get('site_logo') ?: asset('images/logo.png') }}" alt="SHNOUP" class="header-logo">
    </header></div>

    <div class="container">
        <h1>Support Case Log</h1>
        <div class="top-row">
            <div class="search-box">
                <i class="fa-solid fa-magnifying-glass" style="color:#249EF0;"></i>
                <input type="text" id="caseSearch" placeholder="Search cases by ID...">
            </div>
            <a href="{{ url('/app/submit-case') }}" class="btn-new"><i class="fa-solid fa-plus"></i> New Case</a>
        </div>

        <div class="chips">
            <button class="chip active" onclick="filterCases('all', this)">&#10003; All</button>
            <button class="chip" onclick="filterCases('open', this)">Open</button>
            <button class="chip" onclick="filterCases('closed', this)">Closed</button>
        </div>

        <div id="casesList">
            <div class="empty">
                <i class="fa-solid fa-headset"></i>
                <h3>No Support Cases Found</h3>
                <p>You have not submitted any support cases yet. Tap "+ New Case" to reach out to our team.</p>
                <a href="{{ url('/app/submit-case') }}" class="btn-blue">Log Support Case</a>
            </div>
        </div>
    </div>

    <script>
        let allCases = [];
        let statusFilter = 'all';

        async function loadCases() {
            const token = localStorage.getItem('shnoup_customer_token') || '';
            if (!token) return;
            try {
                const res = await fetch('/wp-json/brags/v1/customer/support-cases', {
                    headers: { 'Authorization': 'Bearer ' + token }
                });
                const json = await res.json();
                allCases = json.data || [];
                renderCases();
            } catch (e) {}
        }

        function filterCases(status, btn) {
            statusFilter = status;
            document.querySelectorAll('.chip').forEach(c => c.classList.remove('active'));
            btn.classList.add('active');
            renderCases();
        }

        function renderCases() {
            const q = (document.getElementById('caseSearch').value || '').toLowerCase();
            const list = allCases.filter(c => {
                const matchStatus = statusFilter === 'all' || (c.status || '').toLowerCase() === statusFilter;
                const matchQ = !q || String(c.id).includes(q) || (c.subject || '').toLowerCase().includes(q);
                return matchStatus && matchQ;
            });
            const el = document.getElementById('casesList');
            if (!list.length) {
                el.innerHTML = `<div class="empty"><i class="fa-solid fa-headset"></i><h3>No Support Cases Found</h3><p>You have not submitted any support cases yet. Tap "+ New Case" to reach out to our team.</p><a href="{{ url('/app/submit-case') }}" class="btn-blue">Log Support Case</a></div>`;
                return;
            }
            el.innerHTML = list.map(c => `
                <div style="padding:14px;border:1px solid #E2E8F0;border-radius:14px;margin-bottom:10px;">
                    <div style="display:flex;justify-content:space-between;font-weight:700;margin-bottom:4px;">
                        <span>#${c.id} — ${c.subject || 'Support Case'}</span>
                        <span style="color:#249EF0;font-size:12px;">${c.status || 'Open'}</span>
                    </div>
                    <div style="font-size:13px;color:#64748B;">${c.category || ''}</div>
                </div>
            `).join('');
        }

        document.getElementById('caseSearch').addEventListener('input', renderCases);
        loadCases();
    </script>
</body>
</html>
