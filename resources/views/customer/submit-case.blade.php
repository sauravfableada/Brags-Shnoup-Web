<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no">
    <title>Submit Support Case — SHNOUP</title>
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
        .container { max-width: 560px; width: 100%; margin: 0 auto; padding: 22px 18px; }
        h1 { font-size: 26px; font-weight: 800; color: #249EF0; margin-bottom: 8px; }
        .sub { font-size: 14px; color: #64748B; margin-bottom: 22px; line-height: 1.5; }
        .field { margin-bottom: 18px; }
        .field label { display: block; font-size: 14px; font-weight: 700; margin-bottom: 8px; }
        .field select, .field input, .field textarea {
            width: 100%; padding: 14px; border-radius: 12px; border: 1px solid #E2E8F0; background: #F1F5F9; font-size: 15px; outline: none; font-family: inherit;
        }
        .field select { background: #FFFFFF; }
        .field textarea { min-height: 140px; resize: vertical; }
        .btn-orange {
            width: 100%; padding: 15px; border-radius: 14px; background: #F59E0B; color: #FFFFFF;
            font-size: 16px; font-weight: 700; border: none; cursor: pointer;
        }
        .alert { padding: 12px; border-radius: 10px; font-size: 14px; margin-bottom: 16px; display: none; }
        .alert-error { background: #FEE2E2; color: #991B1B; }
        .alert-success { background: #DCFCE7; color: #166534; }
    </style>
</head>
<body>
    <div class="header-wrap"><header class="header">
        <a href="{{ url('/app/support-cases') }}" class="back-btn"><svg width="40" height="40" viewBox="0 0 24 24" fill="#249EF0"><path d="M12 4l-8 8 8 8v-5h8v-6h-8V4z"/></svg></a>
        <img src="{{ \App\Models\Setting::get('site_logo') ?: asset('images/logo.png') }}" alt="SHNOUP" class="header-logo">
    </header></div>

    <div class="container">
        <h1>Submit Support Case</h1>
        <p class="sub">Describe your issue or query below and our team will respond to your case.</p>

        <div id="alertBox" class="alert"></div>

        <form id="caseForm">
            <div class="field">
                <label>Category *</label>
                <select id="category" required>
                    <option value="Other">Other</option>
                    <option value="General Enquiry">General Enquiry</option>
                    <option value="Orders & Billing">Orders &amp; Billing</option>
                    <option value="App Technical Issue">App Technical Issue</option>
                    <option value="Account & Safety">Account &amp; Safety</option>
                </select>
            </div>
            <div class="field">
                <label>Subject *</label>
                <input type="text" id="subject" placeholder="Brief summary of the issue..." required>
            </div>
            <div class="field">
                <label>Message *</label>
                <textarea id="message" placeholder="Please provide full details about your support case..." required></textarea>
            </div>
            <button type="submit" class="btn-orange">Submit Case</button>
        </form>
    </div>

    <script>
        document.getElementById('caseForm').addEventListener('submit', async function(e) {
            e.preventDefault();
            const alertBox = document.getElementById('alertBox');
            const token = localStorage.getItem('shnoup_customer_token') || '';
            try {
                const res = await fetch('/wp-json/brags/v1/support/cases', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        ...(token ? { 'Authorization': 'Bearer ' + token } : {})
                    },
                    body: JSON.stringify({
                        category: document.getElementById('category').value,
                        subject: document.getElementById('subject').value.trim(),
                        message: document.getElementById('message').value.trim()
                    })
                });
                const data = await res.json();
                if (res.ok && data.status === 'success') {
                    alertBox.className = 'alert alert-success';
                    alertBox.textContent = 'Support case submitted!';
                    alertBox.style.display = 'block';
                    setTimeout(() => window.location.href = '/app/support-cases', 1000);
                } else {
                    alertBox.className = 'alert alert-error';
                    alertBox.textContent = data.message || 'Failed to submit case.';
                    alertBox.style.display = 'block';
                }
            } catch (err) {
                alertBox.className = 'alert alert-error';
                alertBox.textContent = 'Network error.';
                alertBox.style.display = 'block';
            }
        });
    </script>
</body>
</html>
