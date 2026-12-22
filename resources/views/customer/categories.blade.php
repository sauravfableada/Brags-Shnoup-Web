<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no">
    <title>Select Category — SHNOUP</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <style>
        * { box-sizing: border-box; margin: 0; padding: 0; }
        body {
            font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, Helvetica, Arial, sans-serif;
            background-color: #1B2432;
            min-height: 100vh;
            display: flex;
            flex-direction: column;
        }
        .top-tabs {
            display: flex; justify-content: center; gap: 28px;
            padding: 20px 16px 14px; color: #94A3B8; font-size: 16px; font-weight: 700;
        }
        .top-tabs a { color: #94A3B8; text-decoration: none; padding-bottom: 6px; }
        .top-tabs a.active { color: #FFFFFF; border-bottom: 2px solid #FFFFFF; }
        .card-wrap { flex: 1; display: flex; justify-content: center; padding: 6px 16px 24px; }
        .card {
            background: #FFFFFF; color: #0F172A;
            width: 100%; max-width: 500px; border-radius: 26px; padding: 26px 20px;
            display: flex; flex-direction: column;
        }
        h1 { font-size: 22px; font-weight: 800; margin-bottom: 6px; }
        .sub { font-size: 14px; color: #249EF0; font-weight: 600; margin-bottom: 16px; }
        .search-box {
            display: flex; align-items: center; gap: 10px;
            border: 1px solid #E2E8F0; border-radius: 14px; padding: 11px 14px; margin-bottom: 16px;
        }
        .search-box input { flex: 1; border: none; outline: none; font-size: 14px; }
        .select-all {
            display: flex; justify-content: space-between; align-items: center;
            padding: 12px 0; border-bottom: 1px solid #E2E8F0; font-weight: 700; font-size: 15px;
        }
        .cat-list { flex: 1; overflow-y: auto; max-height: 440px; margin-bottom: 16px; padding: 0 6px; }
        .cat-row {
            display: flex; align-items: center; justify-content: space-between;
            padding: 14px 0; border-bottom: 1px solid #F1F5F9; font-weight: 700; font-size: 15px;
        }
        .cat-left { display: flex; align-items: center; gap: 12px; }
        .cat-left input { width: 20px; height: 20px; }
        .save-btn {
            width: 100%; padding: 15px; border-radius: 50px;
            background: #F59E0B; color: #FFFFFF; font-size: 16px; font-weight: 700;
            border: none; cursor: pointer;
        }
    </style>
</head>
<body>
    <div class="top-tabs">
        <a href="{{ url('/app/feed') }}">Your Shnoup</a>
        <a href="{{ url('/app/categories') }}" class="active">Select Category</a>
    </div>

    <div class="card-wrap">
        <div class="card">
            <h1>Your Top Categories...</h1>
            <p class="sub">Select Parent and/or Child Categories.</p>

            <div class="search-box">
                <i class="fa-solid fa-magnifying-glass" style="color:#249EF0;"></i>
                <input type="text" id="catSearch" placeholder="Search parent or child categories..." oninput="filterCats()">
            </div>

            <div class="select-all">
                <span>Select All Categories</span>
                <input type="checkbox" id="selectAll" onchange="toggleAll(this.checked)">
            </div>

            <div class="cat-list" id="catList">
                <p style="padding:20px 0; color:#64748B;">Loading categories...</p>
            </div>

            <button type="button" class="save-btn" onclick="saveCategories()">Save Changes</button>
        </div>
    </div>

    <script>
        let allCats = [];

        async function loadCategories() {
            const token = localStorage.getItem('shnoup_customer_token') || '';
            let userId = '';
            try {
                const u = JSON.parse(localStorage.getItem('shnoup_customer_user') || '{}');
                if (u.id) userId = u.id;
            } catch (e) {}
            try {
                const url = '/wp-json/brags/v1/customer/categories?format=flat' + (userId ? '&user_id=' + userId : '');
                const res = await fetch(url, {
                    headers: token ? { 'Authorization': 'Bearer ' + token } : {}
                });
                const json = await res.json();
                allCats = json.data || [];
                renderCats(allCats);
            } catch (e) {
                document.getElementById('catList').innerHTML = '<p style="color:#991B1B;">Failed to load categories.</p>';
            }
        }

        function getParentId(c) {
            return Number(c.parent ?? c.parent_id ?? 0);
        }

        function renderCats(list, searchQ = '') {
            const el = document.getElementById('catList');
            const parents = list.filter(c => getParentId(c) === 0);
            const q = searchQ.toLowerCase();

            const visibleParents = parents.filter(p => {
                if (!q) return true;
                const children = list.filter(c => getParentId(c) === Number(p.id));
                return p.name.toLowerCase().includes(q) || children.some(c => c.name.toLowerCase().includes(q));
            });

            if (!visibleParents.length) {
                el.innerHTML = '<p style="padding:16px 0; color:#64748B;">No categories found.</p>';
                return;
            }

            el.innerHTML = visibleParents.map(p => {
                const children = list.filter(c => getParentId(c) === Number(p.id) && (!q || c.name.toLowerCase().includes(q) || p.name.toLowerCase().includes(q)));
                const showChildren = q ? 'block' : 'none';
                const childHtml = children.map(ch => `
                    <div class="cat-row" style="padding-left:28px; font-weight:500; font-size:14px;">
                        <label class="cat-left">
                            <input type="checkbox" class="cat-cb child-of-${p.id}" value="${ch.id}" ${ch.interested ? 'checked' : ''}>
                            <span>${ch.name}</span>
                        </label>
                    </div>
                `).join('');

                return `
                    <div>
                        <div class="cat-row">
                            <label class="cat-left">
                                <input type="checkbox" class="cat-cb" value="${p.id}" ${p.interested ? 'checked' : ''} onchange="toggleChildren(${p.id}, this.checked)">
                                <span>${p.name}</span>
                            </label>
                            ${children.length ? `<i class="fa-solid fa-chevron-${q ? 'up' : 'down'}" style="color:#64748B; cursor:pointer; padding:6px;" onclick="toggleSub(${p.id}, this)"></i>` : ''}
                        </div>
                        <div id="sub-${p.id}" style="display:${showChildren};">${childHtml}</div>
                    </div>
                `;
            }).join('');
        }

        function toggleSub(parentId, icon) {
            const box = document.getElementById('sub-' + parentId);
            const open = box.style.display === 'none';
            box.style.display = open ? 'block' : 'none';
            icon.classList.toggle('fa-chevron-down', !open);
            icon.classList.toggle('fa-chevron-up', open);
        }

        function toggleChildren(parentId, checked) {
            document.querySelectorAll('.child-of-' + parentId).forEach(cb => cb.checked = checked);
        }

        function filterCats() {
            const q = document.getElementById('catSearch').value;
            renderCats(allCats, q);
        }

        function toggleAll(checked) {
            document.querySelectorAll('.cat-cb').forEach(cb => cb.checked = checked);
        }

        async function saveCategories() {
            const selected = Array.from(document.querySelectorAll('.cat-cb:checked')).map(cb => Number(cb.value));
            const token = localStorage.getItem('shnoup_customer_token') || '';
            if (token) {
                await fetch('/wp-json/brags/v1/customer/interests', {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json', 'Authorization': 'Bearer ' + token },
                    body: JSON.stringify({ interests: selected })
                }).catch(() => {});
            }
            window.location.href = '/app/feed';
        }

        loadCategories();
    </script>
</body>
</html>
