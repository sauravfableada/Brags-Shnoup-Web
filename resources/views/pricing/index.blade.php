@extends('layouts.app')

@section('content')
<style>
    .membership-page-wrapper {
        background-color: #0F172A;
        color: #F8FAFC;
        min-height: 100vh;
        padding: 40px 20px;
        font-family: var(--font-main, sans-serif);
    }

    .membership-container {
        max-width: 900px;
        margin: 0 auto;
    }

    .membership-header {
        text-align: center;
        margin-bottom: 40px;
    }

    .membership-title {
        font-size: 2.5rem;
        font-weight: 800;
        color: #38BDF8;
        margin-bottom: 10px;
        letter-spacing: -0.5px;
    }

    .membership-badge {
        display: inline-block;
        background: linear-gradient(135deg, #0284C7, #2563EB);
        color: #FFFFFF;
        padding: 6px 18px;
        border-radius: 20px;
        font-size: 0.95rem;
        font-weight: 700;
        margin-bottom: 15px;
        text-transform: uppercase;
        letter-spacing: 0.5px;
    }

    .membership-price-hero {
        font-size: 2.2rem;
        font-weight: 800;
        color: #FFFFFF;
        margin-bottom: 6px;
    }

    .membership-price-sub {
        font-size: 1rem;
        color: #94A3B8;
    }

    .info-card {
        background-color: #1E293B;
        border: 1px solid #334155;
        border-radius: 16px;
        padding: 28px;
        margin-bottom: 24px;
        box-shadow: 0 10px 25px rgba(0, 0, 0, 0.2);
    }

    .info-card-title {
        font-size: 1.25rem;
        font-weight: 700;
        color: #38BDF8;
        margin-bottom: 14px;
        display: flex;
        align-items: center;
        gap: 10px;
    }

    .info-card-content {
        font-size: 0.95rem;
        line-height: 1.7;
        color: #CBD5E1;
    }

    .info-list {
        list-style: none;
        padding-left: 0;
        margin-top: 10px;
        margin-bottom: 0;
    }

    .info-list li {
        position: relative;
        padding-left: 28px;
        margin-bottom: 10px;
    }

    .info-list li:last-child {
        margin-bottom: 0;
    }

    .info-list li::before {
        content: "\f00c";
        font-family: "Font Awesome 6 Free";
        font-weight: 900;
        position: absolute;
        left: 0;
        top: 2px;
        color: #38BDF8;
        font-size: 0.9rem;
    }

    .summary-card {
        background: linear-gradient(145deg, #1E293B, #0F172A);
        border: 2px solid #0284C7;
        border-radius: 20px;
        padding: 32px;
        margin-top: 35px;
    }

    .summary-table {
        width: 100%;
        margin-top: 15px;
        border-collapse: collapse;
    }

    .summary-table td {
        padding: 10px 0;
        border-bottom: 1px solid #334155;
        font-size: 1rem;
    }

    .summary-table tr:last-child td {
        border-bottom: none;
    }

    .summary-label {
        color: #94A3B8;
    }

    .summary-value {
        text-align: right;
        font-weight: 700;
        color: #F8FAFC;
    }

    .summary-total {
        font-size: 1.3rem !important;
        color: #38BDF8 !important;
        font-weight: 800 !important;
    }

    .renewal-notice {
        margin-top: 18px;
        padding: 14px 18px;
        background-color: rgba(56, 189, 248, 0.08);
        border-left: 4px solid #38BDF8;
        border-radius: 6px;
        font-size: 0.88rem;
        color: #94A3B8;
    }

    .btn-create-account {
        display: block;
        width: 100%;
        background: linear-gradient(135deg, #0284C7, #2563EB);
        color: #FFFFFF;
        text-align: center;
        padding: 18px;
        border-radius: 12px;
        font-size: 1.15rem;
        font-weight: 700;
        text-decoration: none;
        margin-top: 30px;
        transition: all 0.3s ease;
        box-shadow: 0 10px 20px rgba(2, 132, 199, 0.3);
    }

    .btn-create-account:hover {
        background: linear-gradient(135deg, #0369A1, #1D4ED8);
        color: #FFFFFF;
        box-shadow: 0 14px 28px rgba(2, 132, 199, 0.45);
        transform: translateY(-2px);
    }
</style>

<div class="membership-page-wrapper">
    <div class="membership-container">

        @auth
            @php
                $u = auth()->user();
                $hasPriorSub = \App\Models\Order::where('user_id', $u->id)->where('type', 'subscription')->where('status', 'completed')->exists() || !empty($u->vendor_subscription_plan) || $u->vendor_subscription_active === 'cancelled' || ($u->vendor_subscription_expiry && now()->gt($u->vendor_subscription_expiry));
                $active = ($u->vendor_subscription_active === 'active' || $u->vendor_subscription_active === 'yes') && ($u->vendor_subscription_expiry && now()->lt($u->vendor_subscription_expiry));
                $isExpired = $u->vendor_subscription_expiry && now()->gt($u->vendor_subscription_expiry);
                $isCancelled = ($u->vendor_subscription_active === 'cancelled');
            @endphp
        @else
            @php
                $hasPriorSub = false;
                $active = false;
                $isExpired = false;
                $isCancelled = false;
            @endphp
        @endauth

        @if(session('error'))
            <div style="background-color: rgba(239, 68, 68, 0.15); border: 1px solid #EF4444; color: #FCA5A5; padding: 14px 20px; border-radius: 10px; margin-bottom: 25px; display: flex; align-items: center; gap: 12px; font-weight: 500;">
                <i class="fa-solid fa-circle-exclamation" style="font-size: 1.2rem; color: #EF4444;"></i>
                <span>{{ session('error') }}</span>
            </div>
        @endif

        @if(session('success'))
            <div style="background-color: rgba(16, 185, 129, 0.15); border: 1px solid #10B981; color: #6EE7B7; padding: 14px 20px; border-radius: 10px; margin-bottom: 25px; display: flex; align-items: center; gap: 12px; font-weight: 500;">
                <i class="fa-solid fa-circle-check" style="font-size: 1.2rem; color: #10B981;"></i>
                <span>{{ session('success') }}</span>
            </div>
        @endif

        <!-- Header Section -->
        <div class="membership-header">
            @if($hasPriorSub)
                <span class="membership-badge" style="background: linear-gradient(135deg, #10B981, #059669);"><i class="fa-solid fa-rotate"></i> Annual Membership Renewal</span>
                <h1 class="membership-title">Renew Your SHNOUP Business Membership</h1>
                <div class="membership-price-hero">£300 + VAT <span style="font-size: 1.1rem; font-weight: 500; color: #94A3B8;">for annual renewal</span></div>
                <div class="membership-price-sub">Standard annual membership renewal fee (£360.00 total incl. VAT).</div>
            @else
                <span class="membership-badge"><i class="fa-solid fa-star"></i> Founding Business Offer</span>
                <h1 class="membership-title">Become a SHNOUP Business</h1>
                <div class="membership-price-hero">£150 + VAT <span style="font-size: 1.1rem; font-weight: 500; color: #94A3B8;">for your first year</span></div>
                <div class="membership-price-sub">Renews at the prevailing annual membership fee (currently £300 + VAT per year).</div>
            @endif
        </div>

        <!-- Open to Businesses Only -->
        <div class="info-card">
            <div class="info-card-title">
                <i class="fa-solid fa-building-user"></i> Open to Businesses Only
            </div>
            <div class="info-card-content">
                SHNOUP Business is available exclusively to legitimate businesses and organisations wishing to promote products or services through the SHNOUP platform.
            </div>
        </div>

        <!-- Before You Register / Renew -->
        <div class="info-card">
            <div class="info-card-title">
                <i class="fa-solid fa-clipboard-check"></i> {{ $hasPriorSub ? 'Before You Renew' : 'Before You Register' }}
            </div>
            <div class="info-card-content">
                @if($hasPriorSub)
                    By renewing your SHNOUP Business account:
                    <ul class="info-list">
                        <li>Your annual renewal membership fee of £300 + VAT (£360.00 total) will be charged upon checkout.</li>
                        <li>Your membership will provide full access to sell products and post video brags for 1 full year.</li>
                        <li>Membership fees are non-refundable.</li>
                        <li>SHNOUP reserves the right to suspend or terminate accounts that do not meet our eligibility requirements or breach our Terms of Use.</li>
                    </ul>
                @else
                    By creating a SHNOUP Business account:
                    <ul class="info-list">
                        <li>Your first year’s membership fee of £150 + VAT will be charged upon registration.</li>
                        <li>Your membership will automatically renew each year at the prevailing annual membership fee (currently £300 + VAT), unless cancelled at least 7 days before your renewal date.</li>
                        <li>Membership fees are non-refundable.</li>
                        <li>SHNOUP reserves the right to suspend or terminate accounts that do not meet our eligibility requirements or breach our Terms of Use.</li>
                    </ul>
                @endif
            </div>
        </div>

        <!-- Business Eligibility -->
        <div class="info-card">
            <div class="info-card-title">
                <i class="fa-solid fa-user-shield"></i> Business Eligibility
            </div>
            <div class="info-card-content">
                To register for SHNOUP Business, you must operate as one of the following:
                <ul class="info-list" style="margin-bottom: 12px;">
                    <li>Limited Company</li>
                    <li>Sole Trader</li>
                    <li>Partnership</li>
                    <li>Charity or Registered Organisation (if applicable)</li>
                </ul>
                You must also have the legal right to advertise, market or sell the products or services you publish on SHNOUP.
            </div>
        </div>

        <!-- Membership Summary -->
        <div class="summary-card">
            <div class="info-card-title" style="font-size: 1.4rem;">
                <i class="fa-solid fa-file-invoice-dollar"></i> Membership Summary
            </div>
            <div style="font-size: 1.1rem; font-weight: 700; color: #FFFFFF; margin-bottom: 4px;">SHNOUP Business</div>
            <div style="font-size: 0.9rem; color: #38BDF8; margin-bottom: 15px; font-weight: 600;">
                {{ $hasPriorSub ? 'Annual Membership Renewal' : 'Founding Business Offer' }}
            </div>

            <table class="summary-table">
                @if($hasPriorSub)
                    <tr>
                        <td class="summary-label">Annual Membership Renewal</td>
                        <td class="summary-value">£300.00</td>
                    </tr>
                    <tr>
                        <td class="summary-label">VAT (20%)</td>
                        <td class="summary-value">£60.00</td>
                    </tr>
                    <tr>
                        <td class="summary-label" style="font-size: 1.15rem; font-weight: 700; color: #FFFFFF;">Total Today</td>
                        <td class="summary-value summary-total">£360.00</td>
                    </tr>
                @else
                    <tr>
                        <td class="summary-label">First Year</td>
                        <td class="summary-value">£150.00</td>
                    </tr>
                    <tr>
                        <td class="summary-label">VAT (20%)</td>
                        <td class="summary-value">£30.00</td>
                    </tr>
                    <tr>
                        <td class="summary-label" style="font-size: 1.15rem; font-weight: 700; color: #FFFFFF;">Total Today</td>
                        <td class="summary-value summary-total">£180.00</td>
                    </tr>
                @endif
            </table>

            <div class="renewal-notice">
                <strong>Annual Renewal*:</strong> Currently £300.00 + VAT<br>
                <span style="font-size: 0.82rem; margin-top: 4px; display: block;">*Renewals are charged at the prevailing annual membership fee at the time of renewal.</span>
            </div>

            @auth
                @if($active)
                    <div style="margin-top: 20px; padding: 14px 18px; background-color: rgba(16, 185, 129, 0.12); border-left: 4px solid #10B981; border-radius: 6px; font-size: 0.95rem; color: #6EE7B7;">
                        <i class="fa-solid fa-circle-check"></i> <strong>Subscription Active:</strong> {{ $u->vendor_subscription_plan ?: 'SHNOUP Business' }}<br>
                        <span style="font-size: 0.85rem; color: #94A3B8;">Expires on {{ $u->vendor_subscription_expiry ? $u->vendor_subscription_expiry->format('d M Y') : 'N/A' }}</span>
                    </div>
                    <form action="{{ route('pricing.checkout') }}" method="POST" style="margin-top: 20px;">
                        @csrf
                        <button type="submit" class="btn-create-account" style="background: linear-gradient(135deg, #10B981, #059669); cursor: pointer; border: none; width: 100%;">
                            <i class="fa-solid fa-rotate"></i> Renew / Extend Subscription (£360.00)
                        </button>
                    </form>
                @else
                    @if($isExpired)
                        <div style="margin-top: 20px; padding: 14px 18px; background-color: rgba(239, 68, 68, 0.12); border-left: 4px solid #EF4444; border-radius: 6px; font-size: 0.95rem; color: #FCA5A5;">
                            <i class="fa-solid fa-circle-xmark"></i> <strong>Subscription Expired:</strong><br>
                            <span style="font-size: 0.85rem; color: #CBD5E1;">Your 1st-year subscription has expired. Click below to renew at the standard annual rate of £300 + VAT (£360.00 total).</span>
                        </div>
                    @elseif($isCancelled)
                        <div style="margin-top: 20px; padding: 14px 18px; background-color: rgba(239, 68, 68, 0.12); border-left: 4px solid #EF4444; border-radius: 6px; font-size: 0.95rem; color: #FCA5A5;">
                            <i class="fa-solid fa-triangle-exclamation"></i> <strong>Subscription Cancelled:</strong><br>
                            <span style="font-size: 0.85rem; color: #CBD5E1;">Your subscription was cancelled. Click below to renew at the standard annual rate of £300 + VAT (£360.00 total).</span>
                        </div>
                    @endif
                    <form action="{{ route('pricing.checkout') }}" method="POST" style="margin-top: 20px;">
                        @csrf
                        <button type="submit" class="btn-create-account" style="cursor: pointer; border: none; width: 100%;">
                            <i class="fa-solid fa-credit-card"></i> {{ $hasPriorSub ? 'Renew Subscription Now (£360.00 / year)' : 'Subscribe Now (£180.00 / year)' }}
                        </button>
                    </form>
                @endif
            @else
                <a href="{{ route('register') }}" class="btn-create-account">
                    <i class="fa-solid fa-rocket"></i> Create SHNOUP Business Account
                </a>
                <div style="text-align: center; margin-top: 15px; font-size: 0.9rem; color: #94A3B8;">
                    Already have an account? <a href="{{ route('login') }}" style="color: #38BDF8; font-weight: 600; text-decoration: none;">Log In to Subscribe</a>
                </div>
            @endauth
        </div>

    </div>
</div>
@endsection