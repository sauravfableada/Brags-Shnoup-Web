@extends('layouts.app')

@section('content')
<link rel="stylesheet" href="{{ public_asset('css/modern-reports.css') }}">
<style>
    /* Subscription specific premium styles */
    .card-plan {
        background: #ffffff;
        border: 1px solid rgba(226, 232, 240, 1);
        border-radius: 10px;
        padding: 16px 20px;
        box-shadow: 0 4px 15px rgba(0, 0, 0, 0.05), 0 1px 3px rgba(0, 0, 0, 0.02);
        margin-bottom: 25px;
        position: relative;
        overflow: hidden;
    }

    .card-plan::before {
        content: '';
        position: absolute;
        top: -40px;
        right: -40px;
        width: 150px;
        height: 150px;
        border-radius: 50%;
        background: radial-gradient(circle, #3b82f6 0%, transparent 70%);
        opacity: 0.05;
        z-index: 0;
        pointer-events: none;
    }

    .plan-grid {
        display: flex;
        gap: 16px;
        margin-bottom: 0;
        position: relative;
        z-index: 1;
    }

    .plan-left {
        flex: 1;
        display: flex;
        gap: 16px;
    }

    .plan-icon-box {
        width: 48px;
        height: 48px;
        border-radius: 12px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 1.3rem;
        flex-shrink: 0;
        color: #fff;
        background: linear-gradient(135deg, #60a5fa 0%, #2563eb 100%);
        box-shadow: 0 4px 10px rgba(59, 130, 246, 0.4);
    }

    .plan-info {
        flex: 1;
    }

    .plan-label {
        color: #3b82f6;
        font-weight: 700;
        font-size: 0.75rem;
        margin-bottom: 4px;
        text-transform: uppercase;
        letter-spacing: 0.5px;
    }

    .plan-name {
        font-size: 1.3rem;
        font-weight: 800;
        color: #0f172a;
        margin-bottom: 2px;
        letter-spacing: -0.5px;
    }

    .plan-desc {
        font-size: 0.85rem;
        color: #64748b;
        line-height: 1.4;
    }

    .plan-divider {
        width: 1px;
        background-color: #e2e8f0;
    }

    .plan-right {
        flex: 1;
        display: flex;
        flex-direction: column;
        justify-content: center;
    }

    .price-row {
        display: flex;
        justify-content: space-between;
        margin-bottom: 8px;
        font-size: 0.85rem;
        color: #475569;
    }

    .price-val {
        font-weight: 700;
        color: #0f172a;
    }

    .price-hr {
        border: none;
        border-top: 1px dashed #cbd5e1;
        margin: 8px 0 12px 0;
    }

    .total-row {
        display: flex;
        justify-content: space-between;
        font-size: 1rem;
        font-weight: 800;
        color: #0f172a;
    }

    .btn-active-plan {
        display: inline-block;
        background: linear-gradient(135deg, #3b82f6 0%, #2563eb 100%);
        color: white;
        text-align: center;
        padding: 6px 14px;
        border-radius: 6px;
        font-weight: 600;
        font-size: 0.8rem;
        border: none;
        cursor: pointer;
        transition: all 0.3s;
        box-shadow: 0 4px 10px rgba(59, 130, 246, 0.3);
        position: relative;
        z-index: 1;
    }

    .btn-active-plan:hover {
        transform: translateY(-2px);
        box-shadow: 0 6px 15px rgba(59, 130, 246, 0.4);
    }

    .btn-active-plan:disabled {
        background: #e2e8f0;
        color: #94a3b8;
        box-shadow: none;
        cursor: not-allowed;
        transform: none;
    }

    .section-title {
        font-size: 1.15rem;
        font-weight: 800;
        color: #0f172a;
        margin-bottom: 16px;
        letter-spacing: -0.2px;
    }

    /* Stripe Card */
    .stripe-card {
        background: #ffffff;
        border: 1px solid rgba(226, 232, 240, 1);
        border-left: 4px solid #6366f1;
        border-radius: 10px;
        padding: 16px 20px;
        display: flex;
        align-items: center;
        justify-content: space-between;
        margin-bottom: 35px;
        box-shadow: 0 2px 10px rgba(0, 0, 0, 0.02);
    }

    .stripe-left {
        display: flex;
        align-items: center;
        gap: 16px;
    }

    .stripe-logo {
        color: #6366f1;
        font-size: 1.8rem;
        font-weight: 800;
        letter-spacing: -1px;
    }

    .stripe-text {
        color: #64748b;
        font-size: 0.95rem;
    }

    .btn-stripe {
        background: rgba(99, 102, 241, 0.1);
        color: #6366f1;
        padding: 8px 16px;
        border-radius: 50px;
        font-weight: 600;
        font-size: 0.85rem;
        text-decoration: none;
        transition: all 0.2s;
        display: inline-flex;
        align-items: center;
        gap: 6px;
    }

    .btn-stripe:hover {
        background: rgba(99, 102, 241, 0.2);
    }

    /* Top Cards Row */
    .top-cards-row {
        display: grid;
        grid-template-columns: 2fr 1fr;
        gap: 16px;
        margin-bottom: 25px;
        align-items: stretch;
    }

    .top-cards-row .card-plan,
    .top-cards-row .stripe-card {
        margin-bottom: 0;
        height: 100%;
        box-sizing: border-box;
    }

    .stripe-card-vertical {
        flex-direction: column;
        justify-content: center;
        text-align: center;
        gap: 16px;
        padding: 16px 20px;
    }

    .stripe-card-vertical .stripe-left {
        flex-direction: column;
        gap: 8px;
    }

    @media (max-width: 992px) {
        .top-cards-row {
            grid-template-columns: 1fr;
        }
    }

    /* Details Cards Grid */
    .details-grid {
        display: grid;
        grid-template-columns: repeat(2, 1fr);
        gap: 16px;
        margin-bottom: 35px;
    }

    /* Details Cards */
    .details-card {
        background: #ffffff;
        border: 1px solid rgba(226, 232, 240, 1);
        box-shadow: 0 2px 8px rgba(0, 0, 0, 0.02);
        border-radius: 12px;
        padding: 16px 20px;
        display: flex;
        align-items: center;
        gap: 16px;
        text-decoration: none !important;
        color: inherit;
        transition: all 0.3s cubic-bezier(0.175, 0.885, 0.32, 1.275);
    }

    .details-card:hover {
        transform: translateY(-3px);
        box-shadow: 0 6px 15px rgba(0, 0, 0, 0.05);
        border-color: #cbd5e1;
        text-decoration: none !important;
        color: inherit;
    }

    .details-card.danger {
        /* Removed left border for uniformity */
    }

    .details-card.danger:hover {
        border-color: #fca5a5;
    }

    .icon-box {
        width: 44px;
        height: 44px;
        border-radius: 10px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 1.2rem;
        flex-shrink: 0;
    }

    .icon-blue {
        background: rgba(59, 130, 246, 0.1);
        color: #3b82f6;
    }

    .icon-orange {
        background: rgba(245, 158, 11, 0.1);
        color: #f59e0b;
    }

    .icon-red {
        background: rgba(239, 68, 68, 0.1);
        color: #ef4444;
    }

    .card-content {
        flex: 1;
    }

    .card-title {
        font-weight: 700;
        color: #0f172a;
        font-size: 0.95rem;
        margin-bottom: 2px;
    }

    .card-title.danger-text {
        color: #ef4444;
    }

    .card-subtitle {
        font-size: 0.85rem;
        color: #64748b;
    }

    .card-action {
        color: #94a3b8;
        font-size: 1.1rem;
        transition: transform 0.2s;
    }

    .details-card:hover .card-action {
        transform: translateX(3px);
        color: #64748b;
    }

    /* Toggle Switch styling */
    .switch {
        position: relative;
        display: inline-block;
        width: 40px;
        height: 22px;
    }

    .switch input {
        opacity: 0;
        width: 0;
        height: 0;
    }

    .slider {
        position: absolute;
        cursor: pointer;
        top: 0;
        left: 0;
        right: 0;
        bottom: 0;
        background-color: #e2e8f0;
        transition: .4s;
        border-radius: 34px;
    }

    .slider:before {
        position: absolute;
        content: "";
        height: 18px;
        width: 18px;
        left: 2px;
        bottom: 2px;
        background-color: white;
        transition: .4s;
        border-radius: 50%;
        box-shadow: 0 1px 3px rgba(0, 0, 0, 0.1);
    }

    input:checked+.slider {
        background: linear-gradient(135deg, #fbbf24 0%, #d97706 100%);
    }

    input:checked+.slider:before {
        transform: translateX(18px);
    }

    /* Compliance Card */
    .compliance-card {
        background: #f8fafc;
        border: 1px solid #e2e8f0;
        border-left: 4px solid #3b82f6;
        border-radius: 12px;
        padding: 20px;
        margin-top: 25px;
        box-shadow: 0 2px 10px rgba(0, 0, 0, 0.02);
    }

    .comp-header {
        display: flex;
        align-items: center;
        gap: 12px;
        margin-bottom: 8px;
    }

    .comp-icon {
        width: 32px;
        height: 32px;
        background: rgba(59, 130, 246, 0.1);
        color: #3b82f6;
        border-radius: 8px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 1rem;
    }

    .comp-title {
        font-weight: 800;
        color: #0f172a;
        font-size: 1rem;
    }

    .comp-subtitle {
        font-size: 0.85rem;
        color: #475569;
        line-height: 1.5;
        margin-bottom: 16px;
    }

    .comp-box {
        background: #ffffff;
        border: 1px solid rgba(34, 197, 94, 0.3);
        border-left: 3px solid #22c55e;
        border-radius: 10px;
        padding: 12px 16px;
        display: flex;
        gap: 12px;
        box-shadow: 0 2px 8px rgba(0, 0, 0, 0.01);
    }

    .comp-box-icon {
        color: #10b981;
        font-size: 1.1rem;
        margin-top: 2px;
    }

    .comp-box-content {
        flex: 1;
    }

    .comp-box-title {
        color: #16a34a;
        font-weight: 700;
        font-size: 0.9rem;
        margin-bottom: 4px;
    }

    .comp-box-text {
        color: #475569;
        font-size: 0.8rem;
        line-height: 1.5;
    }

    @media (max-width: 768px) {
        .details-grid {
            grid-template-columns: 1fr;
            gap: 12px;
            margin-bottom: 24px;
        }
    }

    @media (max-width: 640px) {
        .plan-grid {
            flex-direction: column;
            gap: 20px;
        }

        .plan-divider {
            width: 100%;
            height: 1px;
        }

        .stripe-card {
            flex-direction: column;
            align-items: flex-start;
            gap: 16px;
        }
    }
</style>

<div class="reports-container">
    <div class="reports-header mb-4">
        <div>
            <h1 class="reports-title">Manage Subscription</h1>
            <p class="reports-subtitle">View and manage your subscription details and payment settings.</p>
        </div>
    </div>

    <div class="top-cards-row">
        <!-- Plan Summary Card -->
        <div class="card-plan">
            <div class="plan-grid">
                <div class="plan-left">
                    <div class="plan-icon-box">
                        <i class="fa-solid fa-file-invoice"></i>
                    </div>
                    <div class="plan-info">
                        <div class="plan-label">Current Plan Summary</div>
                        <div class="plan-name" id="dyn-plan-title">Loading...</div>
                        <div class="plan-desc">Your subscription details are being loaded.</div>
                        <div style="margin-top: 12px;">
                            <button class="btn-active-plan" disabled id="btn-active-plan-status">View Current Active Plan</button>
                        </div>
                    </div>
                </div>

                <div class="plan-divider"></div>

                <div class="plan-right">
                    <div class="price-row">
                        <span>Subtotal</span>
                        <span class="price-val" id="dyn-subtotal">...</span>
                    </div>
                    <div class="price-row">
                        <span>VAT</span>
                        <span class="price-val" id="dyn-vat">...</span>
                    </div>
                    <hr class="price-hr">
                    <div class="total-row">
                        <span>Total</span>
                        <span id="dyn-total">...</span>
                    </div>
                </div>
            </div>
        </div>

        <!-- Simulate Payment Channel -->
        <div class="stripe-card stripe-card-vertical">
            <div class="stripe-left">
                <div class="stripe-logo">stripe</div>
                <div class="stripe-text">Secure payments powered by Stripe.</div>
            </div>
            <a href="#" class="btn-stripe">Simulate Stripe Billing <i class="fa-solid fa-chevron-right" style="font-size: 0.7rem;"></i></a>
        </div>
    </div>

    <!-- Payment Details -->
    <div class="section-title">Payment Details</div>

    <div class="details-grid">
        <a href="{{ route('seller.billing.index') }}" class="details-card">
            <div class="icon-box icon-blue">
                <i class="fa-solid fa-clock-rotate-left"></i>
            </div>
            <div class="card-content">
                <div class="card-title">View Payment History</div>
                <div class="card-subtitle">Access your past payment history.</div>
            </div>
            <div class="card-action">
                <i class="fa-solid fa-chevron-right"></i>
            </div>
        </a>

        <a href="{{ route('seller.billing.index') }}" class="details-card">
            <div class="icon-box icon-blue">
                <i class="fa-solid fa-file-invoice"></i>
            </div>
            <div class="card-content">
                <div class="card-title">View Invoices</div>
                <div class="card-subtitle">Access past annual VAT receipts.</div>
            </div>
            <div class="card-action">
                <i class="fa-solid fa-chevron-right"></i>
            </div>
        </a>
    </div>

    <!-- Compliance Card -->
    <div class="compliance-card">
        <div class="comp-header">
            <div class="comp-icon"><i class="fa-solid fa-shield-halved"></i></div>
            <div class="comp-title">Store Compliance Guide</div>
        </div>
        <div class="comp-subtitle">
            Ensure that your payment implementation strictly follows Apple and Google Play store policies regarding digital goods and physical commerce to avoid potential app rejection.
        </div>
        <div class="comp-box">
            <div class="comp-box-icon"><i class="fa-solid fa-circle-check"></i></div>
            <div class="comp-box-content">
                <div class="comp-box-title">Recommended Approach</div>
                <div class="comp-box-text">
                    We recommend maintaining a clear separation between your physical goods billing and digital service payments to ensure a smooth review process.
                </div>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script src="https://cdn.jsdelivr.net/npm/axios/dist/axios.min.js"></script>
<script>
    document.addEventListener('DOMContentLoaded', function() {
        const token = localStorage.getItem('token') || '';

        // Fetch subscription and packs in parallel
        Promise.all([
                fetch('/seller/subscription/data', {
                    headers: {
                        'Accept': 'application/json',
                        'X-Requested-With': 'XMLHttpRequest'
                    },
                    credentials: 'same-origin'
                }).then(r => r.json()),
                fetch('/seller/subscription/packs', {
                    headers: {
                        'Accept': 'application/json',
                        'X-Requested-With': 'XMLHttpRequest'
                    },
                    credentials: 'same-origin'
                }).then(r => r.json())
            ])
            .then(([subRes, packsRes]) => {
                if (subRes.status === 'success' && subRes.data) {
                    const sub = subRes.data;

                    let isExpired = false;
                    if (sub.expires_at) {
                        const expiryDate = new Date(sub.expires_at.replace(/-/g, '/')); // Safari compat
                        if (expiryDate < new Date()) {
                            isExpired = true;
                        }
                    }

                    document.getElementById('dyn-plan-title').textContent = sub.package_name ? (sub.package_name + (isExpired ? ' (Expired)' : '')) : 'No Active Plan';

                    let priceExcl = (sub.price_excl !== undefined && sub.price_excl !== null) ? parseFloat(sub.price_excl) : 150.00;
                    let taxAmount = (sub.tax_amount !== undefined && sub.tax_amount !== null) ? parseFloat(sub.tax_amount) : 30.00;
                    let priceIncl = (sub.price_incl !== undefined && sub.price_incl !== null) ? parseFloat(sub.price_incl) : 180.00;

                    document.getElementById('dyn-subtotal').textContent = '£' + priceExcl.toFixed(2);
                    document.getElementById('dyn-vat').textContent = '£' + taxAmount.toFixed(2);
                    document.getElementById('dyn-total').textContent = '£' + priceIncl.toFixed(2);

                    const btnActive = document.getElementById('btn-active-plan-status');

                    if (sub.active && !isExpired && sub.status !== 'Cancelled') {
                        btnActive.textContent = 'View Current Active Plan';
                        btnActive.disabled = false;
                    } else {
                        btnActive.textContent = isExpired ? 'Plan Expired - Renew Now (£360)' : (sub.status === 'Cancelled' ? 'Plan Cancelled - Renew Now (£360)' : 'No Active Plan - Subscribe Now');
                        btnActive.disabled = false;
                        btnActive.style.background = 'linear-gradient(135deg, #10b981 0%, #059669 100%)';
                        btnActive.onclick = function() {
                            window.location.href = '/pricing';
                        };
                    }
                }
            })
            .catch(err => {
                console.error('Failed to load subscription data', err);
                document.getElementById('dyn-plan-title').textContent = 'Error loading plan';
            });
    });
</script>
@endsection