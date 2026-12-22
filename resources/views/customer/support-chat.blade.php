<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no">
    <title>Support Chat — SHNOUP</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <style>
        * { box-sizing: border-box; margin: 0; padding: 0; }
        body {
            font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, Helvetica, Arial, sans-serif;
            background: #FFFFFF; color: #0F172A; min-height: 100vh; display: flex; flex-direction: column; padding-bottom: 84px;
        }
        .header-wrap { background: #1B2432; width: 100%; }
        .header {
            padding: 16px 20px; max-width: 560px; width: 100%; margin: 0 auto;
            display: flex; align-items: center; justify-content: space-between;
        }
        .back-btn {
            width: 50px; height: 50px; border-radius: 50%;
            background: #FFFFFF; color: #249EF0; border: 2px solid #249EF0;
            display: flex; align-items: center; justify-content: center; text-decoration: none;
        }
        .header-logo { height: 70px; }
        .container { max-width: 560px; width: 100%; margin: 0 auto; padding: 36px 20px; flex: 1; display: flex; flex-direction: column; justify-content: center; }
        .empty { text-align: center; }
        .empty-icon {
            width: 84px; height: 84px; border-radius: 50%; background: #EFF6FF; color: #249EF0;
            display: flex; align-items: center; justify-content: center; font-size: 34px; margin: 0 auto 20px;
        }
        .empty h3 { font-size: 22px; font-weight: 800; margin-bottom: 10px; }
        .empty p { font-size: 15px; color: #64748B; line-height: 1.5; margin-bottom: 24px; }
        .btn-blue {
            display: inline-block; padding: 14px 32px; border-radius: 26px; background: #249EF0; color: #FFFFFF;
            font-size: 16px; font-weight: 700; text-decoration: none;
        }
    </style>
</head>
<body>
    <div class="header-wrap"><header class="header">
        <a href="javascript:history.back()" class="back-btn"><svg width="40" height="40" viewBox="0 0 24 24" fill="#249EF0"><path d="M12 4l-8 8 8 8v-5h8v-6h-8V4z"/></svg></a>
        <img src="{{ \App\Models\Setting::get('site_logo') ?: asset('images/logo.png') }}" alt="SHNOUP" class="header-logo">
    </header></div>

    <div class="container">
        <div id="chatList">
            <div class="empty">
                <div class="empty-icon"><i class="fa-regular fa-comment"></i></div>
                <h3>No Conversations Yet</h3>
                <p>Need help? Start a support conversation and our team will get back to you as soon as possible.</p>
                <button type="button" onclick="openNewChatModal()" class="btn-blue" style="border:none; cursor:pointer;">+ Start New Chat</button>
            </div>
        </div>
    </div>

    <div id="newChatModal" style="display:none; position:fixed; inset:0; background:rgba(0,0,0,0.55); z-index:950; align-items:center; justify-content:center; padding:20px;">
        <div style="background:#FFFFFF; color:#0F172A; border-radius:22px; padding:26px 22px; width:100%; max-width:360px;">
            <h2 style="font-size:20px; font-weight:800; margin-bottom:8px;">New Support Request</h2>
            <p style="font-size:14px; color:#64748B; margin-bottom:16px; line-height:1.45;">Enter a subject/topic for your conversation.</p>
            <input type="text" id="chatSubject" placeholder="Subject (e.g. Payment Issue)" style="width:100%; padding:13px 14px; border:1.5px solid #94A3B8; border-radius:12px; font-size:15px; outline:none; margin-bottom:20px;">
            <div style="display:flex; justify-content:flex-end; gap:14px; align-items:center;">
                <button type="button" onclick="closeNewChatModal()" style="background:none; border:none; color:#64748B; font-size:15px; font-weight:600; cursor:pointer;">Cancel</button>
                <button type="button" onclick="createChat()" style="padding:11px 22px; border-radius:12px; border:none; background:#249EF0; color:#FFFFFF; font-size:15px; font-weight:700; cursor:pointer;">Create</button>
            </div>
        </div>
    </div>

    @include('customer.partials.bottom-nav', ['activeNav' => 'you'])

    <script>
        async function loadChats() {
            const token = localStorage.getItem('shnoup_customer_token') || '';
            if (!token) return;
            try {
                const res = await fetch('/wp-json/brags/v1/customer/support-chat/conversations', {
                    headers: { 'Authorization': 'Bearer ' + token }
                });
                const json = await res.json();
                const list = json.data || [];
                if (!list.length) return;
                document.getElementById('chatList').innerHTML = list.map(c => `
                    <div style="padding:14px;border:1px solid #E2E8F0;border-radius:14px;margin-bottom:10px;">
                        <div style="font-weight:700;">${c.subject || 'Support Chat #' + c.id}</div>
                        <div style="font-size:13px;color:#64748B;">${c.last_message || ''}</div>
                    </div>
                `).join('') + `<div style="text-align:center;margin-top:16px;"><button type="button" onclick="openNewChatModal()" class="btn-blue" style="border:none; cursor:pointer;">+ Start New Chat</button></div>`;
            } catch (e) {}
        }

        function openNewChatModal() { document.getElementById('newChatModal').style.display = 'flex'; }
        function closeNewChatModal() { document.getElementById('newChatModal').style.display = 'none'; }

        async function createChat() {
            const subject = document.getElementById('chatSubject').value.trim();
            if (!subject) return;
            const token = localStorage.getItem('shnoup_customer_token') || '';
            if (!token) return window.location.href = '/customer/login';
            await fetch('/wp-json/brags/v1/customer/support-chat/conversations', {
                method: 'POST',
                headers: { 'Content-Type': 'application/json', 'Authorization': 'Bearer ' + token },
                body: JSON.stringify({ subject })
            });
            document.getElementById('chatSubject').value = '';
            closeNewChatModal();
            loadChats();
        }

        loadChats();
    </script>
</body>
</html>
