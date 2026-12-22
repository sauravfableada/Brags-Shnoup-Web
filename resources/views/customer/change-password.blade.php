<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no">
    <title>Change Password — SHNOUP</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <style>
        * { box-sizing: border-box; margin: 0; padding: 0; }
        body {
            font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, Helvetica, Arial, sans-serif;
            background-color: #1B2432;
            min-height: 100vh; display: flex; flex-direction: column;
        }
        .header {
            padding: 18px 20px; display: flex; align-items: center; justify-content: space-between;
            max-width: 560px; width: 100%; margin: 0 auto;
        }
        .back-btn {
            width: 50px; height: 50px; border-radius: 50%;
            background: #FFFFFF; color: #249EF0; border: 2px solid #249EF0;
            display: flex; align-items: center; justify-content: center; text-decoration: none;
        }
        .header-logo { height: 70px; }
        .card-wrap { flex: 1; display: flex; justify-content: center; padding: 12px 16px 28px; }
        .card {
            background: #FFFFFF; color: #0F172A;
            width: 100%; max-width: 480px; border-radius: 28px; padding: 32px 24px;
        }
        h1 { font-size: 28px; font-weight: 800; line-height: 1.2; margin-bottom: 10px; }
        .sub { font-size: 14px; color: #64748B; margin-bottom: 24px; line-height: 1.5; }
        .field { margin-bottom: 16px; }
        .field label { display: block; font-size: 14px; font-weight: 700; margin-bottom: 6px; }
        .input-wrap { position: relative; display: flex; align-items: center; }
        .input-wrap i.left-icon { position: absolute; left: 14px; color: #64748B; font-size: 15px; }
        .input-wrap input {
            width: 100%; padding: 13px 40px; border: 1px solid #CBD5E1; border-radius: 12px; font-size: 15px; outline: none;
        }
        .toggle-pw {
            position: absolute; right: 14px; background: none; border: none; color: #64748B; cursor: pointer; font-size: 15px;
        }
        .btn-blue {
            width: 100%; padding: 15px; border-radius: 14px; background: #249EF0; color: #FFFFFF;
            font-size: 16px; font-weight: 700; border: none; cursor: pointer; margin-top: 8px;
        }
        .alert { padding: 12px; border-radius: 10px; font-size: 14px; margin-bottom: 16px; display: none; }
        .alert-error { background: #FEE2E2; color: #991B1B; }
        .alert-success { background: #DCFCE7; color: #166534; }
    </style>
</head>
<body>
    <header class="header">
        <a href="{{ url('/app/profile') }}" class="back-btn"><svg width="40" height="40" viewBox="0 0 24 24" fill="#249EF0"><path d="M12 4l-8 8 8 8v-5h8v-6h-8V4z"/></svg></a>
        <img src="{{ \App\Models\Setting::get('site_logo') ?: asset('images/logo.png') }}" alt="SHNOUP" class="header-logo">
    </header>

    <div class="card-wrap">
        <div class="card">
            <h1>Change Password...</h1>
            <p class="sub">Enter your current and new password below to update your account security.</p>

            <div id="alertBox" class="alert"></div>

            <form id="cpForm">
                <div class="field">
                    <label>Current Password</label>
                    <div class="input-wrap">
                        <i class="fa-solid fa-lock left-icon"></i>
                        <input type="password" id="currentPw" placeholder="Enter your current password" required>
                        <button type="button" class="toggle-pw" onclick="toggle('currentPw', this)"><i class="fa-regular fa-eye-slash"></i></button>
                    </div>
                </div>
                <div class="field">
                    <label>New Password</label>
                    <div class="input-wrap">
                        <i class="fa-solid fa-lock left-icon"></i>
                        <input type="password" id="newPw" placeholder="Enter your new password" required minlength="6">
                        <button type="button" class="toggle-pw" onclick="toggle('newPw', this)"><i class="fa-regular fa-eye-slash"></i></button>
                    </div>
                </div>
                <div class="field">
                    <label>Confirm Password</label>
                    <div class="input-wrap">
                        <i class="fa-solid fa-lock left-icon"></i>
                        <input type="password" id="confirmPw" placeholder="Re-enter your new password" required minlength="6">
                        <button type="button" class="toggle-pw" onclick="toggle('confirmPw', this)"><i class="fa-regular fa-eye-slash"></i></button>
                    </div>
                </div>
                <button type="submit" class="btn-blue" id="cpBtn">Update Password</button>
            </form>
        </div>
    </div>

    <script>
        function toggle(id, btn) {
            const inp = document.getElementById(id);
            const icon = btn.querySelector('i');
            if (inp.type === 'password') {
                inp.type = 'text';
                icon.classList.replace('fa-eye-slash', 'fa-eye');
            } else {
                inp.type = 'password';
                icon.classList.replace('fa-eye', 'fa-eye-slash');
            }
        }

        document.getElementById('cpForm').addEventListener('submit', async function(e) {
            e.preventDefault();
            const alertBox = document.getElementById('alertBox');
            const newPw = document.getElementById('newPw').value;
            if (newPw !== document.getElementById('confirmPw').value) {
                alertBox.className = 'alert alert-error';
                alertBox.textContent = 'New passwords do not match.';
                alertBox.style.display = 'block';
                return;
            }
            const token = localStorage.getItem('shnoup_customer_token') || '';
            try {
                const res = await fetch('/wp-json/brags/v1/customer/change-password', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'Accept': 'application/json',
                        ...(token ? { 'Authorization': 'Bearer ' + token } : {})
                    },
                    body: JSON.stringify({
                        current_password: document.getElementById('currentPw').value,
                        new_password: newPw
                    })
                });
                const data = await res.json();
                if (res.ok && data.status === 'success') {
                    alertBox.className = 'alert alert-success';
                    alertBox.textContent = 'Password updated successfully!';
                    alertBox.style.display = 'block';
                } else {
                    alertBox.className = 'alert alert-error';
                    alertBox.textContent = data.message || 'Failed to update password.';
                    alertBox.style.display = 'block';
                }
            } catch (err) {
                alertBox.className = 'alert alert-error';
                alertBox.textContent = 'Network error. Please try again.';
                alertBox.style.display = 'block';
            }
        });
    </script>
</body>
</html>
