<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no">
    <title>Your Details — SHNOUP</title>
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
        .container { max-width: 560px; width: 100%; margin: 0 auto; padding: 20px 16px; }
        .title-row { display: flex; align-items: center; justify-content: space-between; margin-bottom: 18px; }
        h1 { font-size: 26px; font-weight: 800; color: #249EF0; }
        .field { margin-bottom: 14px; }
        .field label { display: block; font-size: 14px; font-weight: 700; margin-bottom: 6px; }
        .field input {
            width: 100%; padding: 13px 14px; border-radius: 12px;
            border: 1px solid #CBD5E1; background: #F1F5F9; font-size: 15px; color: #0F172A;
        }
        .menu-list { margin-top: 22px; display: flex; flex-direction: column; gap: 10px; }
        .menu-item {
            display: flex; align-items: center; justify-content: space-between;
            padding: 15px 16px; border-radius: 12px; background: #F8FAFC;
            text-decoration: none; color: #0F172A; font-size: 15px; font-weight: 600;
            cursor: pointer; border: none; width: 100%; text-align: left;
        }
        .menu-item.danger { color: #DC2626; }
        .menu-item i { color: #249EF0; font-size: 18px; }
        .disclaimer {
            font-size: 12px; color: #64748B; font-style: italic; text-align: center;
            line-height: 1.5; margin: 22px 0 12px;
        }
        .legal-links { text-align: center; display: flex; flex-direction: column; gap: 8px; }
        .legal-links a { color: #249EF0; font-size: 14px; font-weight: 600; }
        .support-fab {
            position: fixed; right: 18px; bottom: 84px; z-index: 800;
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
        <div class="title-row">
            <h1>Your Details</h1>
            <i id="editBtn" class="fa-solid fa-pen" style="color:#249EF0; font-size:20px; cursor:pointer;" onclick="toggleEditProfile()"></i>
        </div>

        <div class="field">
            <label>Full Name</label>
            <input type="text" id="profName" readonly>
        </div>
        <div class="field">
            <label>Email address</label>
            <input type="email" id="profEmail" readonly>
        </div>
        <div class="field">
            <label>Phone number</label>
            <input type="text" id="profPhone" readonly>
        </div>
        <div class="field">
            <label>Account Type</label>
            <input type="text" id="profType" value="shopper" readonly>
        </div>

        <div class="menu-list">
            <a href="{{ url('/app/change-password') }}" class="menu-item">
                <span>Change Password</span><svg width="26" height="26" viewBox="0 0 24 24" fill="none"><circle cx="12" cy="12" r="10.5" stroke="#249EF0" stroke-width="1.8"/><path d="M12 7l5 5-5 5v-3.5H7v-3h5V7z" fill="#249EF0"/></svg>
            </a>
            <a href="{{ url('/app/purchases') }}" class="menu-item">
                <span>My Purchases</span><svg width="26" height="26" viewBox="0 0 24 24" fill="none"><circle cx="12" cy="12" r="10.5" stroke="#249EF0" stroke-width="1.8"/><path d="M12 7l5 5-5 5v-3.5H7v-3h5V7z" fill="#249EF0"/></svg>
            </a>
            <a href="{{ url('/app/report-seller') }}" class="menu-item">
                <span>Report a Seller</span><svg width="26" height="26" viewBox="0 0 24 24" fill="none"><circle cx="12" cy="12" r="10.5" stroke="#249EF0" stroke-width="1.8"/><path d="M12 7l5 5-5 5v-3.5H7v-3h5V7z" fill="#249EF0"/></svg>
            </a>
            <a href="{{ url('/app/support-cases') }}" class="menu-item">
                <span>Support Case Log</span><svg width="26" height="26" viewBox="0 0 24 24" fill="none"><circle cx="12" cy="12" r="10.5" stroke="#249EF0" stroke-width="1.8"/><path d="M12 7l5 5-5 5v-3.5H7v-3h5V7z" fill="#249EF0"/></svg>
            </a>
            <a href="{{ url('/app/submit-case') }}" class="menu-item">
                <span>Report an Issue</span><svg width="26" height="26" viewBox="0 0 24 24" fill="none"><circle cx="12" cy="12" r="10.5" stroke="#249EF0" stroke-width="1.8"/><path d="M12 7l5 5-5 5v-3.5H7v-3h5V7z" fill="#249EF0"/></svg>
            </a>
            <a href="{{ url('/app/followed-brands') }}" class="menu-item">
                <span>Saved Brands</span><svg width="26" height="26" viewBox="0 0 24 24" fill="none"><circle cx="12" cy="12" r="10.5" stroke="#249EF0" stroke-width="1.8"/><path d="M12 7l5 5-5 5v-3.5H7v-3h5V7z" fill="#249EF0"/></svg>
            </a>
            <button type="button" class="menu-item" onclick="logoutCustomer()">
                <span>Log Out</span><svg width="26" height="26" viewBox="0 0 24 24" fill="none"><circle cx="12" cy="12" r="10.5" stroke="#249EF0" stroke-width="1.8"/><path d="M12 7l5 5-5 5v-3.5H7v-3h5V7z" fill="#249EF0"/></svg>
            </button>
            <button type="button" class="menu-item danger" onclick="openDeleteModal()">
                <span>Delete Account</span><svg width="26" height="26" viewBox="0 0 24 24" fill="none"><circle cx="12" cy="12" r="10.5" stroke="#249EF0" stroke-width="1.8"/><path d="M12 7l5 5-5 5v-3.5H7v-3h5V7z" fill="#249EF0"/></svg>
            </button>
        </div>

        <p class="disclaimer">
            SHNOUP is a discovery platform. Content, products, services and offers are provided by independent businesses. SHNOUP does not sell or endorse them and is not responsible for third-party transactions. Please check all details before purchasing.
        </p>

        <div class="legal-links">
            <a href="{{ url('/terms') }}">SHNOUP Terms &amp; Conditions</a>
            <a href="{{ url('/privacy-policy') }}">Brags &amp; Partners Ltd Privacy Policy</a>
        </div>
    </div>

    <a href="{{ url('/app/support-chat') }}" class="support-fab">
        <i class="fa-regular fa-comment-dots"></i>
        <span>Contact<br>Support</span>
    </a>

    @include('customer.partials.bottom-nav', ['activeNav' => 'you'])

    <div id="deleteModal" style="display:none; position:fixed; inset:0; background:rgba(0,0,0,0.65); z-index:999; align-items:center; justify-content:center; padding:20px;">
        <div style="background:#1B2432; color:#FFFFFF; border-radius:24px; padding:28px 24px; width:100%; max-width:360px; text-align:center; position:relative;">
            <div style="width:56px; height:56px; border-radius:50%; background:#249EF0; color:#FFFFFF; display:flex; align-items:center; justify-content:center; font-size:24px; margin:0 auto 16px;">
                <i class="fa-solid fa-right-from-bracket"></i>
            </div>
            <h2 style="font-size:22px; font-weight:800; margin-bottom:10px;">Delete Account</h2>
            <p style="font-size:15px; color:#CBD5E1; margin-bottom:24px; line-height:1.45;">Are you sure you want to delete your account? This action cannot be undone.</p>
            <div style="display:flex; gap:12px;">
                <button type="button" onclick="closeDeleteModal()" style="flex:1; padding:13px; border-radius:26px; background:#334155; color:#FFFFFF; font-size:16px; font-weight:700; border:none; cursor:pointer;">Cancel</button>
                <button type="button" onclick="deleteAccount()" style="flex:1; padding:13px; border-radius:26px; background:#DC2626; color:#FFFFFF; font-size:16px; font-weight:700; border:none; cursor:pointer;">Delete</button>
            </div>
        </div>
    </div>

    <script>
        function openDeleteModal() { document.getElementById('deleteModal').style.display = 'flex'; }
        function closeDeleteModal() { document.getElementById('deleteModal').style.display = 'none'; }
        let isEditing = false;

        async function loadProfile() {
            try {
                const u = JSON.parse(localStorage.getItem('shnoup_customer_user') || '{}');
                if (u.name) document.getElementById('profName').value = u.name;
                if (u.email) document.getElementById('profEmail').value = u.email;
                if (u.phone) document.getElementById('profPhone').value = u.phone;
            } catch (e) {}

            const token = localStorage.getItem('shnoup_customer_token') || '';
            if (!token) return;
            try {
                const res = await fetch('/wp-json/brags/v1/customer/profile', {
                    headers: { 'Authorization': 'Bearer ' + token }
                });
                const json = await res.json();
                const u = json.data || {};
                const fullName = u.full_name || u.first_name || u.name || u.username || '';
                if (fullName) document.getElementById('profName').value = fullName;
                if (u.email) document.getElementById('profEmail').value = u.email;
                if (u.phone) document.getElementById('profPhone').value = u.phone;
                localStorage.setItem('shnoup_customer_user', JSON.stringify(u));
            } catch (e) {}
        }

        async function toggleEditProfile() {
            const btn = document.getElementById('editBtn');
            const fields = ['profName', 'profEmail', 'profPhone'].map(id => document.getElementById(id));
            if (!isEditing) {
                isEditing = true;
                fields.forEach(f => { f.readOnly = false; f.style.background = '#FFFFFF'; f.style.borderColor = '#249EF0'; });
                btn.classList.replace('fa-pen', 'fa-floppy-disk');
            } else {
                const token = localStorage.getItem('shnoup_customer_token') || '';
                if (token) {
                    await fetch('/wp-json/brags/v1/customer/profile', {
                        method: 'POST',
                        headers: { 'Content-Type': 'application/json', 'Authorization': 'Bearer ' + token },
                        body: JSON.stringify({
                            full_name: document.getElementById('profName').value.trim(),
                            first_name: document.getElementById('profName').value.trim(),
                            name: document.getElementById('profName').value.trim(),
                            email: document.getElementById('profEmail').value.trim(),
                            phone: document.getElementById('profPhone').value.trim()
                        })
                    }).catch(() => {});
                }
                isEditing = false;
                fields.forEach(f => { f.readOnly = true; f.style.background = '#F1F5F9'; f.style.borderColor = '#CBD5E1'; });
                btn.classList.replace('fa-floppy-disk', 'fa-pen');
            }
        }

        loadProfile();

        async function logoutCustomer() {
            const token = localStorage.getItem('shnoup_customer_token');
            if (token) {
                await fetch('/wp-json/brags/v1/customer/logout', {
                    method: 'POST',
                    headers: { 'Authorization': 'Bearer ' + token }
                }).catch(() => {});
            }
            localStorage.removeItem('shnoup_customer_token');
            localStorage.removeItem('shnoup_customer_user');
            window.location.href = '/app';
        }

        async function deleteAccount() {
            if (!confirm('Are you sure you want to permanently delete your account?')) return;
            const token = localStorage.getItem('shnoup_customer_token');
            if (token) {
                await fetch('/wp-json/brags/v1/customer/delete-account', {
                    method: 'POST',
                    headers: { 'Authorization': 'Bearer ' + token }
                }).catch(() => {});
            }
            localStorage.removeItem('shnoup_customer_token');
            localStorage.removeItem('shnoup_customer_user');
            window.location.href = '/app';
        }
    </script>
</body>
</html>
