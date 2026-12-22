<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no">
    <title>Report a Seller — SHNOUP</title>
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
        .container { max-width: 560px; width: 100%; margin: 0 auto; padding: 22px 18px; }
        h1 { font-size: 26px; font-weight: 800; color: #249EF0; margin-bottom: 20px; }
        .field { margin-bottom: 18px; }
        .field label { display: block; font-size: 14px; font-weight: 600; color: #475569; margin-bottom: 8px; }
        .field select, .field input, .field textarea {
            width: 100%; padding: 14px; border-radius: 12px; border: 1.5px solid #E2E8F0; background: #F1F5F9; font-size: 15px; outline: none; font-family: inherit;
        }
        .field select { background: #FFFFFF; border-color: #249EF0; }
        .field textarea { min-height: 120px; resize: vertical; }
        .btn-blue {
            padding: 14px 32px; border-radius: 26px; background: #249EF0; color: #FFFFFF;
            font-size: 16px; font-weight: 700; border: none; cursor: pointer;
        }
        .alert { padding: 12px; border-radius: 10px; font-size: 14px; margin-bottom: 16px; display: none; }
        .alert-error { background: #FEE2E2; color: #991B1B; }
        .alert-success { background: #DCFCE7; color: #166534; }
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
        <h1>Report a Seller</h1>
        <div id="alertBox" class="alert"></div>
        <form id="reportForm">
            <div class="field">
                <label>Seller Name</label>
                <select id="sellerId" required>
                    <option value="">Select a seller</option>
                </select>
            </div>
            <div class="field">
                <label>Reason for reporting</label>
                <input type="text" id="reason" placeholder="Reason for report" required>
            </div>
            <div class="field">
                <label>Comments</label>
                <textarea id="details" placeholder="Add additional comments"></textarea>
            </div>
            <button type="submit" class="btn-blue" id="submitBtn">Submit Report</button>
        </form>
    </div>

    <a href="{{ url('/app/support-chat') }}" class="support-fab">
        <i class="fa-regular fa-comment-dots"></i>
        <span>Contact<br>Support</span>
    </a>

    @include('customer.partials.bottom-nav', ['activeNav' => 'you'])

    <script>
        const authToken = localStorage.getItem('shnoup_customer_token') || '';
        fetch('/wp-json/brags/v1/customer/sellers/list', {
            headers: authToken ? { 'Authorization': 'Bearer ' + authToken } : {}
        })
            .then(r => r.json())
            .then(j => {
                const sel = document.getElementById('sellerId');
                (j.data || []).forEach(s => {
                    const opt = document.createElement('option');
                    opt.value = s.brand_id || s.seller_id || s.id;
                    opt.textContent = s.store_name || s.business_name || s.brand_name || 'Seller';
                    sel.appendChild(opt);
                });
            }).catch(() => {});

        document.getElementById('reportForm').addEventListener('submit', async function(e) {
            e.preventDefault();
            const id = document.getElementById('sellerId').value;
            const alertBox = document.getElementById('alertBox');
            const token = localStorage.getItem('shnoup_customer_token') || '';
            try {
                const res = await fetch('/wp-json/brags/v1/customer/brands/' + id + '/report', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        ...(token ? { 'Authorization': 'Bearer ' + token } : {})
                    },
                    body: JSON.stringify({
                        reason: document.getElementById('reason').value.trim(),
                        details: document.getElementById('details').value.trim()
                    })
                });
                const data = await res.json();
                if (res.ok && data.status === 'success') {
                    alertBox.className = 'alert alert-success';
                    alertBox.textContent = 'Report submitted successfully.';
                    alertBox.style.display = 'block';
                    this.reset();
                } else {
                    alertBox.className = 'alert alert-error';
                    alertBox.textContent = data.message || 'Failed to submit report.';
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
