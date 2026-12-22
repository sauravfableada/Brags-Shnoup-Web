@extends('layouts.partner')

@section('title', 'Partner Dashboard')

@section('styles')
<style>
    /* Welcome & Referral Bar */
    .dashboard-hero {
        background: linear-gradient(135deg, #1E2836 0%, #0F172A 100%);
        border-radius: var(--border-radius);
        padding: 24px 28px;
        color: #ffffff;
        margin-bottom: 24px;
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 24px;
        flex-wrap: wrap;
        box-shadow: 0 4px 20px rgba(15, 23, 42, 0.08);
    }

    .hero-info {
        flex: 1;
        min-width: 280px;
    }

    .hero-info h1 {
        font-size: 1.55rem;
        font-weight: 700;
        margin-bottom: 6px;
        display: flex;
        align-items: center;
        gap: 12px;
        flex-wrap: wrap;
    }

    .hero-badge-code {
        font-family: monospace;
        font-size: 0.95rem;
        background: rgba(43, 158, 245, 0.2);
        color: #38BDF8;
        border: 1px dashed rgba(56, 189, 248, 0.4);
        padding: 4px 10px;
        border-radius: 8px;
        font-weight: 700;
    }

    .hero-info p {
        color: #94A3B8;
        font-size: 0.9rem;
        line-height: 1.5;
    }

    /* Quick Links Chips Bar */
    .quick-links-container {
        margin-top: 14px;
    }

    .quick-links-label {
        font-size: 0.72rem;
        color: #94A3B8;
        font-weight: 600;
        text-transform: uppercase;
        letter-spacing: 0.5px;
        margin-bottom: 6px;
        display: flex;
        align-items: center;
        gap: 6px;
    }

    .quick-links-scroll {
        display: flex;
        align-items: center;
        gap: 8px;
        overflow-x: auto;
        white-space: nowrap;
        -webkit-overflow-scrolling: touch;
        scrollbar-width: none;
        padding-bottom: 4px;
    }

    .quick-links-scroll::-webkit-scrollbar {
        display: none;
    }

    .quick-link-chip {
        background: rgba(255, 255, 255, 0.08);
        border: 1px solid rgba(255, 255, 255, 0.15);
        color: #E2E8F0;
        padding: 6px 12px;
        border-radius: 20px;
        font-size: 0.8rem;
        font-weight: 500;
        display: inline-flex;
        align-items: center;
        gap: 6px;
        text-decoration: none;
        flex-shrink: 0;
        transition: all 0.2s;
    }

    .quick-link-chip:hover {
        background: rgba(56, 189, 248, 0.2);
        border-color: rgba(56, 189, 248, 0.5);
        color: #38BDF8;
    }

    .quick-link-chip.chip-highlight {
        background: rgba(16, 185, 129, 0.15);
        border-color: rgba(16, 185, 129, 0.35);
        color: #34D399;
    }

    /* Referral Box */
    .referral-box {
        background: rgba(255, 255, 255, 0.08);
        border: 1px solid rgba(255, 255, 255, 0.15);
        border-radius: 10px;
        padding: 12px 14px;
        max-width: 480px;
        width: 100%;
        display: flex;
        flex-direction: column;
        gap: 6px;
    }

    .referral-box-label {
        font-size: 0.72rem;
        text-transform: uppercase;
        letter-spacing: 0.5px;
        color: #94A3B8;
        font-weight: 600;
        display: flex;
        align-items: center;
        gap: 6px;
    }

    .referral-input-row {
        display: flex;
        align-items: center;
        gap: 8px;
        width: 100%;
    }

    .referral-input {
        background: rgba(0, 0, 0, 0.25);
        border: 1px solid rgba(255, 255, 255, 0.15);
        border-radius: 8px;
        padding: 8px 12px;
        color: #ffffff;
        font-family: monospace;
        font-size: 0.85rem;
        flex: 1;
        outline: none;
        text-overflow: ellipsis;
        white-space: nowrap;
        overflow: hidden;
        min-width: 0;
    }

    .btn-copy-ref {
        background: var(--color-primary-blue);
        color: #ffffff;
        border: none;
        border-radius: 6px;
        padding: 8px 14px;
        font-size: 0.85rem;
        font-weight: 600;
        cursor: pointer;
        display: inline-flex;
        align-items: center;
        gap: 6px;
        transition: all 0.2s;
        white-space: nowrap;
        font-family: var(--font-main);
        flex-shrink: 0;
    }

    .btn-copy-ref:hover {
        background: #1a8ce0;
    }

    .btn-ref-open {
        background: rgba(255, 255, 255, 0.12);
        color: #ffffff;
        border: 1px solid rgba(255, 255, 255, 0.25);
        border-radius: 6px;
        padding: 8px 12px;
        font-size: 0.85rem;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        text-decoration: none;
        transition: all 0.2s;
        flex-shrink: 0;
    }

    .btn-ref-open:hover {
        background: rgba(255, 255, 255, 0.25);
    }

    /* KPI Cards Grid */
    .kpi-section-title {
        font-size: 1.1rem;
        font-weight: 700;
        color: var(--color-primary-text);
        margin-bottom: 16px;
        display: flex;
        align-items: center;
        gap: 8px;
    }

    .kpi-grid {
        display: grid;
        grid-template-columns: repeat(5, 1fr);
        gap: 16px;
        margin-bottom: 28px;
    }

    .kpi-card {
        background: var(--color-card-bg);
        border: 1px solid var(--color-border);
        border-radius: 12px;
        padding: 18px;
        position: relative;
        overflow: hidden;
        box-shadow: 0 2px 6px rgba(0, 0, 0, 0.02);
        transition: transform 0.2s, box-shadow 0.2s;
    }

    .kpi-card:hover {
        transform: translateY(-2px);
        box-shadow: 0 6px 16px rgba(0, 0, 0, 0.05);
    }

    .kpi-card::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        width: 4px;
        height: 100%;
        background: var(--color-primary-blue);
    }

    .kpi-card.emerald::before { background: #10B981; }
    .kpi-card.amber::before { background: #F59E0B; }
    .kpi-card.purple::before { background: #8B5CF6; }
    .kpi-card.rose::before { background: #F43F5E; }
    .kpi-card.teal::before { background: #06B6D4; }

    .kpi-label {
        font-size: 0.75rem;
        font-weight: 600;
        text-transform: uppercase;
        letter-spacing: 0.5px;
        color: var(--color-secondary-text);
        margin-bottom: 6px;
        display: flex;
        align-items: center;
        justify-content: space-between;
    }

    .kpi-value {
        font-size: 1.55rem;
        font-weight: 700;
        color: var(--color-primary-text);
        line-height: 1.2;
    }

    .kpi-subtext {
        font-size: 0.75rem;
        color: var(--color-secondary-text);
        margin-top: 6px;
    }

    /* Tabs Component */
    .tabs-container {
        border: 1px solid var(--color-border);
        border-radius: var(--border-radius);
        overflow: hidden;
        box-shadow: 0 2px 8px rgba(0,0,0,0.02);
        background: var(--color-card-bg);
    }

    .tabs-header {
        display: flex;
        border-bottom: 1px solid var(--color-border);
        padding: 0 12px;
        background: var(--color-card-bg);
        gap: 6px;
        overflow-x: auto;
        white-space: nowrap;
        -webkit-overflow-scrolling: touch;
        scrollbar-width: none;
    }

    .tabs-header::-webkit-scrollbar {
        display: none;
    }

    .tab-btn {
        background: transparent;
        border: none;
        padding: 16px 18px;
        font-family: var(--font-main);
        font-weight: 600;
        font-size: 0.92rem;
        color: var(--color-secondary-text);
        border-bottom: 3px solid transparent;
        cursor: pointer;
        display: inline-flex;
        align-items: center;
        gap: 8px;
        transition: all 0.2s;
        flex-shrink: 0;
        white-space: nowrap;
    }

    .tab-btn:hover {
        color: var(--color-primary-blue);
    }

    .tab-btn.active {
        color: var(--color-primary-blue);
        border-bottom-color: var(--color-primary-blue);
    }

    .tab-badge {
        background: #F1F5F9;
        color: var(--color-primary-text);
        padding: 2px 8px;
        border-radius: 12px;
        font-size: 0.75rem;
        font-weight: 700;
    }

    .tab-btn.active .tab-badge {
        background: rgba(43, 158, 245, 0.15);
        color: var(--color-primary-blue);
    }

    .tab-content {
        display: none;
        padding: 24px;
        background: var(--color-card-bg);
    }

    .tab-content.active {
        display: block;
    }

    /* Tables */
    .table-responsive {
        width: 100%;
        overflow-x: auto;
        -webkit-overflow-scrolling: touch;
    }

    .table-scroll-hint {
        display: none;
    }

    .partner-table {
        width: 100%;
        border-collapse: collapse;
        font-size: 0.9rem;
    }

    .partner-table th {
        background-color: #F8FAFC;
        color: var(--color-secondary-text);
        text-transform: uppercase;
        font-size: 0.75rem;
        letter-spacing: 0.5px;
        font-weight: 600;
        padding: 12px 16px;
        text-align: left;
        border-bottom: 1px solid var(--color-border);
        white-space: nowrap;
    }

    .partner-table td {
        padding: 14px 16px;
        border-bottom: 1px solid #F1F5F9;
        vertical-align: middle;
        color: var(--color-primary-text);
    }

    .partner-table tbody tr:hover {
        background-color: #F8FAFC;
    }

    /* Badges */
    .status-badge {
        padding: 4px 10px;
        border-radius: 6px;
        font-size: 0.75rem;
        font-weight: 600;
        display: inline-flex;
        align-items: center;
        gap: 6px;
        white-space: nowrap;
    }

    .status-active {
        background: rgba(16, 185, 129, 0.12);
        color: #10B981;
    }

    .status-cancelled {
        background: rgba(245, 158, 11, 0.12);
        color: #F59E0B;
    }

    .status-inactive {
        background: rgba(100, 116, 139, 0.12);
        color: #64748B;
    }

    .status-paid {
        background: rgba(16, 185, 129, 0.12);
        color: #10B981;
    }

    .status-pending {
        background: rgba(245, 158, 11, 0.12);
        color: #F59E0B;
    }

    /* Filter Toolbar */
    .filter-bar {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 12px;
        margin-bottom: 18px;
        flex-wrap: wrap;
    }

    .filter-inner {
        display: flex;
        gap: 10px;
        flex-wrap: wrap;
        width: 100%;
        align-items: center;
    }

    .search-input {
        height: 38px;
        padding: 8px 14px;
        border-radius: 8px;
        border: 1px solid var(--color-border);
        font-family: var(--font-main);
        font-size: 0.85rem;
        min-width: 240px;
    }

    .filter-select {
        height: 38px;
        padding: 6px 12px;
        border-radius: 8px;
        border: 1px solid var(--color-border);
        font-family: var(--font-main);
        font-size: 0.85rem;
        background-color: #ffffff;
    }

    .empty-state {
        text-align: center;
        padding: 48px 24px;
        color: var(--color-secondary-text);
    }

    .empty-state i {
        font-size: 2.5rem;
        margin-bottom: 12px;
        opacity: 0.4;
    }

    /* Pagination */
    .pagination-wrapper {
        margin-top: 20px;
        display: flex;
        justify-content: flex-end;
    }

    /* ──────────────── Mobile Responsive System ──────────────── */
    @media (max-width: 1200px) {
        .kpi-grid {
            grid-template-columns: repeat(3, 1fr);
            gap: 14px;
        }
    }

    @media (max-width: 768px) {
        .dashboard-hero {
            padding: 16px 14px;
            gap: 16px;
            margin-bottom: 18px;
            border-radius: 10px;
        }

        .hero-info h1 {
            font-size: 1.22rem;
            gap: 8px;
        }

        .hero-badge-code {
            font-size: 0.8rem;
            padding: 2px 8px;
        }

        .hero-info p {
            font-size: 0.82rem;
            line-height: 1.45;
        }

        .quick-links-scroll {
            gap: 6px;
        }

        .quick-link-chip {
            padding: 5px 10px;
            font-size: 0.75rem;
        }

        .referral-box {
            max-width: 100%;
            padding: 10px 12px;
            gap: 6px;
        }

        .kpi-section-title {
            font-size: 0.96rem;
            margin-bottom: 10px;
        }

        .kpi-grid {
            grid-template-columns: repeat(2, 1fr) !important;
            gap: 10px !important;
            margin-bottom: 18px !important;
        }

        .kpi-card {
            padding: 12px 10px !important;
            border-radius: 10px !important;
        }

        .kpi-label {
            font-size: 0.67rem !important;
            margin-bottom: 4px !important;
        }

        .kpi-label i {
            font-size: 0.75rem !important;
        }

        .kpi-value {
            font-size: 1.25rem !important;
        }

        .kpi-subtext {
            font-size: 0.68rem !important;
            margin-top: 3px !important;
            line-height: 1.2 !important;
        }

        .tab-btn {
            padding: 12px 12px;
            font-size: 0.82rem;
            gap: 6px;
        }

        .tab-badge {
            font-size: 0.68rem;
            padding: 1px 6px;
        }

        .tab-content {
            padding: 14px 10px !important;
        }

        .filter-inner {
            flex-direction: column;
            gap: 8px;
        }

        .search-input {
            width: 100% !important;
            min-width: 0 !important;
        }

        .filter-select {
            width: 100% !important;
        }

        .filter-action-btns {
            display: flex;
            gap: 8px;
            width: 100%;
        }

        .filter-action-btns .btn-copy-ref,
        .filter-action-btns a {
            flex: 1;
            justify-content: center;
            text-align: center;
        }

        .table-scroll-hint {
            display: flex;
            align-items: center;
            gap: 6px;
            font-size: 0.72rem;
            color: var(--color-secondary-text);
            margin-bottom: 8px;
            justify-content: flex-end;
        }

        .partner-table th, .partner-table td {
            padding: 10px 10px;
            font-size: 0.8rem;
        }

        .agreement-card-header {
            flex-direction: column !important;
            gap: 16px !important;
        }

        .agreement-action-btns {
            width: 100% !important;
            flex-direction: column !important;
            gap: 8px !important;
        }

        .agreement-action-btns .btn-copy-ref {
            width: 100% !important;
            justify-content: center !important;
            padding: 12px !important;
        }

        .agreement-iframe {
            height: 460px !important;
        }
    }

    @media (max-width: 480px) {
        .referral-input-row {
            flex-direction: column;
            align-items: stretch;
            gap: 8px;
        }

        .referral-btn-actions {
            display: flex;
            gap: 8px;
            width: 100%;
        }

        .referral-btn-actions .btn-copy-ref {
            flex: 1;
            justify-content: center;
        }

        .kpi-grid {
            grid-template-columns: repeat(2, 1fr) !important;
            gap: 8px !important;
        }

        .kpi-card {
            padding: 10px 8px !important;
        }

        .kpi-label {
            font-size: 0.64rem !important;
        }

        .kpi-value {
            font-size: 1.15rem !important;
        }
    }
</style>
@endsection

@section('content')

<!-- Welcome & Referral Bar -->
<div class="dashboard-hero">
    <div class="hero-info">
        <h1>
            <span>Welcome, {{ $user->name ?: 'Partner' }}</span>
            <span class="hero-badge-code">
                <i class="fa-solid fa-tag"></i> {{ $partner->partner_code }}
            </span>
        </h1>
        <p>
            Your current commission rate is <strong>{{ number_format($currentCommissionRate, 0) }}%</strong> (excluding VAT). Use your unique referral link to introduce businesses to SHNOUP and track your performance below.
        </p>
        <div class="quick-links-container">
            <span class="quick-links-label"><i class="fa-solid fa-compass"></i> Portal Quick Links:</span>
            <div class="quick-links-scroll">
                <a href="{{ $refLink }}" target="_blank" class="quick-link-chip" title="Test Business Signup Page">
                    <i class="fa-solid fa-briefcase"></i> Business Signups <i class="fa-solid fa-arrow-up-right-from-square" style="font-size: 0.65rem;"></i>
                </a>
                <a href="{{ url('/join?ref=' . $partner->partner_code) }}" target="_blank" class="quick-link-chip" title="Test Consumer Campaign Landing Page">
                    <i class="fa-solid fa-mobile-screen-button"></i> Consumer App Page <i class="fa-solid fa-arrow-up-right-from-square" style="font-size: 0.65rem;"></i>
                </a>
                <a href="javascript:void(0)" onclick="const btn = document.getElementById('tab-btn-agreement'); if(btn){ switchPartnerTab('agreement', btn); document.getElementById('tab-agreement').scrollIntoView({behavior:'smooth'}); }" class="quick-link-chip {{ $partner->hasAgreement() ? 'chip-highlight' : '' }}" title="View Your Signed Agreement">
                    <i class="fa-solid fa-file-contract"></i> Our Agreement
                    @if($partner->hasAgreement())
                    <span style="background: rgba(16,185,129,0.25); color: #34D399; font-size: 0.68rem; padding: 1px 6px; border-radius: 4px; font-weight: 700;">Available</span>
                    @endif
                </a>
                <a href="{{ url('/') }}" target="_blank" class="quick-link-chip" title="Visit Main Website">
                    <i class="fa-solid fa-globe"></i> Platform Website <i class="fa-solid fa-arrow-up-right-from-square" style="font-size: 0.65rem;"></i>
                </a>
            </div>
        </div>
    </div>

    <div class="referral-box">
        <span class="referral-box-label"><i class="fa-solid fa-link"></i> Your Unique Business Referral Link:</span>
        <div class="referral-input-row">
            <input type="text" id="partnerRefInput" class="referral-input" value="{{ $refLink }}" readonly title="Your unique business referral link">
            <div class="referral-btn-actions">
                <button type="button" class="btn-copy-ref" onclick="copyReferralLink()" title="Copy link to clipboard">
                    <i class="fa-regular fa-copy" id="copyIcon"></i> <span id="copyText">Copy Link</span>
                </button>
                <a href="{{ $refLink }}" target="_blank" class="btn-ref-open" title="Open referral page in new tab">
                    <i class="fa-solid fa-arrow-up-right-from-square"></i>
                </a>
            </div>
        </div>
    </div>
</div>

<!-- KPI Cards Section -->
<div class="kpi-section-title">
    <i class="fa-solid fa-chart-pie" style="color: var(--color-primary-blue);"></i> Performance Overview & Statistics
</div>

<div class="kpi-grid">
    <!-- 1. Businesses Introduced -->
    <div class="kpi-card">
        <div class="kpi-label">
            <span>Businesses Introduced</span>
            <i class="fa-solid fa-store" style="color: var(--color-primary-blue);"></i>
        </div>
        <div class="kpi-value">{{ $businessesIntroduced }}</div>
        <div class="kpi-subtext">Total referred businesses</div>
    </div>

    <!-- 2. Active Paid Businesses -->
    <div class="kpi-card emerald">
        <div class="kpi-label">
            <span>Active Paid</span>
            <i class="fa-solid fa-circle-check" style="color: #10B981;"></i>
        </div>
        <div class="kpi-value" style="color: #10B981;">{{ $activePaidBusinesses }}</div>
        <div class="kpi-subtext">Currently subscribed ({{ $conversionRate }}% conv.)</div>
    </div>

    <!-- 3. New Paid Signups -->
    <div class="kpi-card teal">
        <div class="kpi-label">
            <span>New Paid Signups</span>
            <i class="fa-solid fa-user-plus" style="color: #06B6D4;"></i>
        </div>
        <div class="kpi-value">{{ $newPaidSignups }}</div>
        <div class="kpi-subtext">Subscribed this month</div>
    </div>

    <!-- 4. Cancelled Businesses -->
    <div class="kpi-card amber">
        <div class="kpi-label">
            <span>Cancelled</span>
            <i class="fa-solid fa-circle-xmark" style="color: #F59E0B;"></i>
        </div>
        <div class="kpi-value" style="color: #F59E0B;">{{ $cancelledBusinesses }}</div>
        <div class="kpi-subtext">Cancelled subscriptions</div>
    </div>

    <!-- 5. Consumer Registrations -->
    <div class="kpi-card teal">
        <div class="kpi-label">
            <span>Consumer Registrations</span>
            <i class="fa-solid fa-mobile-screen-button" style="color: #06B6D4;"></i>
        </div>
        <div class="kpi-value">{{ $consumerRegistrations }}</div>
        <div class="kpi-subtext">Non-commissionable app growth</div>
    </div>

    <!-- 6. Total Subscription Revenue Generated -->
    <div class="kpi-card purple">
        <div class="kpi-label">
            <span>Subscription Revenue</span>
            <i class="fa-solid fa-sterling-sign" style="color: #8B5CF6;"></i>
        </div>
        <div class="kpi-value">£{{ number_format($totalSubscriptionRev, 2) }}</div>
        <div class="kpi-subtext">Qualifying revenue (ex-VAT)</div>
    </div>

    <!-- 7. Current Commission % -->
    <div class="kpi-card">
        <div class="kpi-label">
            <span>Current Commission</span>
            <i class="fa-solid fa-percent" style="color: var(--color-primary-blue);"></i>
        </div>
        <div class="kpi-value" style="color: var(--color-primary-blue);">{{ number_format($currentCommissionRate, 0) }}%</div>
        <div class="kpi-subtext">Excluding VAT</div>
    </div>

    <!-- 8. Total Commission Earned -->
    <div class="kpi-card emerald">
        <div class="kpi-label">
            <span>Commission Earned</span>
            <i class="fa-solid fa-sack-dollar" style="color: #10B981;"></i>
        </div>
        <div class="kpi-value">£{{ number_format($totalCommissionEarned, 2) }}</div>
        <div class="kpi-subtext">Historical total earnings</div>
    </div>

    <!-- 9. Commission Paid -->
    <div class="kpi-card emerald">
        <div class="kpi-label">
            <span>Commission Paid</span>
            <i class="fa-solid fa-money-bill-wave" style="color: #10B981;"></i>
        </div>
        <div class="kpi-value" style="color: #10B981;">£{{ number_format($commissionPaid, 2) }}</div>
        <div class="kpi-subtext">Settled payouts ({{ $settledPayoutsCount }} settled)</div>
    </div>

    <!-- 10. Commission Outstanding -->
    <div class="kpi-card amber">
        <div class="kpi-label">
            <span>Outstanding Balance</span>
            <i class="fa-solid fa-clock-rotate-left" style="color: #F59E0B;"></i>
        </div>
        <div class="kpi-value" style="color: #F59E0B;">£{{ number_format($commissionOutstanding, 2) }}</div>
        <div class="kpi-subtext">Earned − Paid (pending settlement)</div>
    </div>
</div>

<!-- Tabs Component -->
<div style="border: 1px solid var(--color-border); border-radius: var(--border-radius); overflow: hidden; box-shadow: 0 2px 8px rgba(0,0,0,0.02);">
    <div class="tabs-header">
        <button type="button" class="tab-btn active" onclick="switchPartnerTab('businesses', this)">
            <i class="fa-solid fa-shop"></i> Introduced Businesses
            <span class="tab-badge">{{ $businesses->total() }}</span>
        </button>
        <button type="button" class="tab-btn" onclick="switchPartnerTab('commissions', this)">
            <i class="fa-solid fa-receipt"></i> Commission Breakdown
            <span class="tab-badge">{{ $commissions->total() }}</span>
        </button>
        <button type="button" class="tab-btn" onclick="switchPartnerTab('payouts', this)">
            <i class="fa-solid fa-money-bill-transfer"></i> Payout History
            <span class="tab-badge">{{ $payouts->count() }}</span>
        </button>
        <button type="button" class="tab-btn" id="tab-btn-agreement" onclick="switchPartnerTab('agreement', this)">
            <i class="fa-solid fa-file-contract"></i> Our Agreement
            @if($partner->hasAgreement())
                <span class="tab-badge" style="background: rgba(16, 185, 129, 0.15); color: #10B981;"><i class="fa-solid fa-check"></i> Available</span>
            @else
                <span class="tab-badge" style="background: rgba(245, 158, 11, 0.15); color: #F59E0B;">Pending</span>
            @endif
        </button>
    </div>

    <!-- TAB 1: INTRODUCED BUSINESSES -->
    <div id="tab-businesses" class="tab-content active">
        <form method="GET" action="{{ route('partner.dashboard') }}" class="filter-bar">
            <div class="filter-inner">
                <input type="text" name="biz_search" class="search-input" value="{{ request('biz_search') }}" placeholder="Search business name or email...">
                <select name="biz_status" class="filter-select" onchange="this.form.submit()">
                    <option value="">All Subscription Statuses</option>
                    <option value="active" {{ request('biz_status') === 'active' ? 'selected' : '' }}>Active Paid</option>
                    <option value="cancelled" {{ request('biz_status') === 'cancelled' ? 'selected' : '' }}>Cancelled</option>
                    <option value="inactive" {{ request('biz_status') === 'inactive' ? 'selected' : '' }}>Inactive / Pending</option>
                </select>
                <div class="filter-action-btns">
                    <button type="submit" class="btn-copy-ref" style="padding: 0 16px;">
                        <i class="fa-solid fa-magnifying-glass"></i> Filter
                    </button>
                    @if(request('biz_search') || request('biz_status'))
                    <a href="{{ route('partner.dashboard') }}" class="btn-copy-ref" style="background: #E2E8F0; color: #1E2836; padding: 0 14px; text-decoration: none;">
                        Reset
                    </a>
                    @endif
                </div>
            </div>
        </form>

        <div class="table-scroll-hint"><i class="fa-solid fa-arrows-left-right"></i> Scroll horizontally for full details</div>
        <div class="table-responsive">
            <table class="partner-table">
                <thead>
                    <tr>
                        <th>Business Name / Store</th>
                        <th>Signup Date</th>
                        <th>Subscription Plan</th>
                        <th>Subscription Status</th>
                        <th style="text-align: right; padding-right: 20px;">Revenue Generated</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($businesses as $biz)
                    @php
                        $subActive = in_array($biz->vendor_subscription_active, ['active', 'yes']);
                        $rev = $revenueByBiz[$biz->id] ?? 0.0;
                    @endphp
                    <tr>
                        <td>
                            <strong style="font-size: 0.95rem; color: var(--color-primary-text);">
                                {{ $biz->dokan_store_name ?: $biz->name }}
                            </strong>
                            @if($biz->dokan_custom_account_type)
                            <div style="font-size: 0.75rem; color: var(--color-secondary-text); text-transform: capitalize;">
                                {{ $biz->dokan_custom_account_type }}
                            </div>
                            @endif
                            <div style="font-size: 0.8rem; color: var(--color-secondary-text); margin-top: 2px;">
                                {{ $biz->email }}
                            </div>
                        </td>
                        <td>
                            {{ $biz->created_at ? $biz->created_at->format('M d, Y') : '-' }}
                        </td>
                        <td>
                            <span style="font-weight: 500;">{{ $biz->vendor_subscription_plan ?: 'None' }}</span>
                        </td>
                        <td>
                            @if($subActive)
                            <span class="status-badge status-active">
                                <i class="fa-solid fa-circle-check"></i> Active
                            </span>
                            @elseif($biz->vendor_subscription_active === 'cancelled')
                            <span class="status-badge status-cancelled">
                                <i class="fa-solid fa-circle-xmark"></i> Cancelled
                            </span>
                            @else
                            <span class="status-badge status-inactive">
                                <i class="fa-solid fa-clock"></i> Inactive / Pending
                            </span>
                            @endif
                        </td>
                        <td style="text-align: right; padding-right: 20px;">
                            <strong style="color: var(--color-primary-blue); font-size: 0.95rem;">
                                £{{ number_format($rev, 2) }}
                            </strong>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="5">
                            <div class="empty-state">
                                <i class="fa-solid fa-store-slash"></i>
                                <p>No businesses found under this filter. Share your referral link to onboard new vendors!</p>
                            </div>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($businesses->hasPages())
        <div class="pagination-wrapper">
            {{ $businesses->links() }}
        </div>
        @endif
    </div>

    <!-- TAB 2: COMMISSION BREAKDOWN -->
    <div id="tab-commissions" class="tab-content">
        <form method="GET" action="{{ route('partner.dashboard') }}" class="filter-bar">
            <div class="filter-inner">
                <select name="comm_status" class="filter-select" onchange="this.form.submit()">
                    <option value="">All Payout Statuses</option>
                    <option value="paid" {{ request('comm_status') === 'paid' ? 'selected' : '' }}>Paid</option>
                    <option value="pending" {{ request('comm_status') === 'pending' ? 'selected' : '' }}>Pending</option>
                </select>
                @if(request('comm_status'))
                <div class="filter-action-btns">
                    <a href="{{ route('partner.dashboard') }}" class="btn-copy-ref" style="background: #E2E8F0; color: #1E2836; padding: 0 14px; text-decoration: none;">
                        Reset
                    </a>
                </div>
                @endif
            </div>
        </form>

        <div class="table-scroll-hint"><i class="fa-solid fa-arrows-left-right"></i> Scroll horizontally for full details</div>
        <div class="table-responsive">
            <table class="partner-table">
                <thead>
                    <tr>
                        <th>Order Date</th>
                        <th>Order #</th>
                        <th>Business</th>
                        <th>Subscription Plan</th>
                        <th>Base Price (ex-VAT)</th>
                        <th>Commission %</th>
                        <th>Earned Amount</th>
                        <th style="text-align: right; padding-right: 20px;">Status</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($commissions as $comm)
                    <tr>
                        <td>{{ $comm->created_at->format('M d, Y H:i') }}</td>
                        <td>
                            <strong>#{{ $comm->order_id }}</strong>
                        </td>
                        <td>
                            <strong style="color: var(--color-primary-text);">
                                {{ $comm->business ? ($comm->business->dokan_store_name ?: $comm->business->name) : 'Business #' . $comm->business_user_id }}
                            </strong>
                        </td>
                        <td>
                            {{ $comm->business ? ($comm->business->vendor_subscription_plan ?: 'Annual Plan') : 'Annual Plan' }}
                        </td>
                        <td>
                            £{{ number_format($comm->subscription_amount_ex_vat, 2) }}
                        </td>
                        <td>
                            <span class="status-badge" style="background: rgba(43, 158, 245, 0.1); color: var(--color-primary-blue); font-weight: 700;">
                                {{ number_format($comm->commission_percentage, 0) }}%
                            </span>
                        </td>
                        <td>
                            <strong style="color: #10B981; font-size: 1rem;">
                                £{{ number_format($comm->commission_amount, 2) }}
                            </strong>
                        </td>
                        <td style="text-align: right; padding-right: 20px;">
                            @if($comm->status === 'paid')
                            <span class="status-badge status-paid">
                                <i class="fa-solid fa-check"></i> Paid
                            </span>
                            @if($comm->paid_at)
                            <div style="font-size: 0.75rem; color: #10B981; margin-top: 3px;">
                                {{ $comm->paid_at->format('M d, Y') }}
                            </div>
                            @endif
                            @else
                            <span class="status-badge status-pending">
                                <i class="fa-solid fa-hourglass-half"></i> Pending
                            </span>
                            @endif
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="8">
                            <div class="empty-state">
                                <i class="fa-solid fa-file-invoice-dollar"></i>
                                <p>No commission transactions logged yet. Commission is logged whenever an attributed business pays their qualifying subscription.</p>
                            </div>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($commissions->hasPages())
        <div class="pagination-wrapper">
            {{ $commissions->links() }}
        </div>
        @endif
    </div>

    <!-- TAB 3: PAYOUT SETTLEMENTS -->
    <div id="tab-payouts" class="tab-content">
        <div style="background: rgba(16, 185, 129, 0.08); border: 1px dashed rgba(16, 185, 129, 0.3); border-radius: 8px; padding: 14px 18px; margin-bottom: 20px; font-size: 0.88rem; color: #065F46;">
            <i class="fa-solid fa-circle-info" style="margin-right: 6px; color: #10B981;"></i>
            <strong>Monthly Invoicing & Payment Terms:</strong> Growth Partners invoice Brags & Partners Ltd at the end of each calendar month. Standard 30-day payment terms apply upon invoice receipt.
        </div>

        <div class="table-scroll-hint"><i class="fa-solid fa-arrows-left-right"></i> Scroll horizontally for full details</div>
        <div class="table-responsive">
            <table class="partner-table">
                <thead>
                    <tr>
                        <th>Payment Date</th>
                        <th>Settled Amount</th>
                        <th>Invoice Reference</th>
                        <th>Notes</th>
                        <th style="text-align: right; padding-right: 20px;">Status</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($payouts as $payout)
                    <tr>
                        <td><strong>{{ $payout->paid_at ? $payout->paid_at->format('M d, Y') : '-' }}</strong></td>
                        <td><strong style="color: #10B981; font-size: 1rem;">£{{ number_format($payout->amount, 2) }}</strong></td>
                        <td><span style="font-family: monospace; font-weight: 600;">{{ $payout->invoice_reference ?: 'N/A' }}</span></td>
                        <td>{{ $payout->notes ?: '-' }}</td>
                        <td style="text-align: right; padding-right: 20px;">
                            <span class="status-badge status-paid"><i class="fa-solid fa-check"></i> Paid</span>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="5">
                            <div class="empty-state">
                                <i class="fa-solid fa-receipt"></i>
                                <p>No settled payouts recorded yet. Payouts will appear here once Brags & Partners Ltd settles your monthly invoices.</p>
                            </div>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <!-- TAB 4: OUR AGREEMENT -->
    <div id="tab-agreement" class="tab-content">
        @if($partner->hasAgreement())
        <div style="background: linear-gradient(135deg, #F8FAFC 0%, #F1F5F9 100%); border: 1px solid var(--color-border); border-radius: 12px; padding: 20px; margin-bottom: 20px;">
            <div class="agreement-card-header" style="display: flex; justify-content: space-between; align-items: flex-start; gap: 20px; flex-wrap: wrap;">
                <div style="display: flex; gap: 14px; align-items: flex-start;">
                    <div style="width: 48px; height: 48px; background: rgba(239, 68, 68, 0.12); color: #EF4444; border-radius: 10px; display: flex; align-items: center; justify-content: center; font-size: 1.6rem; flex-shrink: 0;">
                        <i class="fa-solid fa-file-pdf"></i>
                    </div>
                    <div>
                        <div style="display: flex; align-items: center; gap: 8px; flex-wrap: wrap;">
                            <h2 style="font-size: 1.2rem; font-weight: 700; color: var(--color-primary-text); margin: 0;">Growth Partner Agreement</h2>
                            <span style="background: rgba(16, 185, 129, 0.15); color: #10B981; font-size: 0.72rem; font-weight: 700; padding: 2px 8px; border-radius: 20px; border: 1px solid rgba(16, 185, 129, 0.3); display: inline-flex; align-items: center; gap: 4px;">
                                <i class="fa-solid fa-circle-check"></i> Executed & Signed
                            </span>
                        </div>
                        <p style="color: var(--color-secondary-text); font-size: 0.82rem; margin-top: 4px; word-break: break-all;">
                            <strong>File:</strong> {{ $partner->agreement_original_name }} &bull; 
                            <strong>Size:</strong> {{ $partner->formatted_agreement_size }} &bull; 
                            <strong>Uploaded:</strong> {{ $partner->agreement_uploaded_at ? $partner->agreement_uploaded_at->format('M d, Y') : '-' }}
                        </p>
                        <div style="display: flex; gap: 8px; align-items: center; margin-top: 8px; flex-wrap: wrap; font-size: 0.78rem; color: #475569;">
                            <span style="background: #ffffff; border: 1px solid var(--color-border); padding: 3px 8px; border-radius: 6px;">
                                <strong>Code:</strong> <span style="font-family: monospace;">{{ $partner->partner_code }}</span>
                            </span>
                            <span style="background: #ffffff; border: 1px solid var(--color-border); padding: 3px 8px; border-radius: 6px;">
                                <strong>Rate:</strong> {{ number_format($currentCommissionRate, 0) }}% (ex-VAT)
                            </span>
                            <span style="background: #ffffff; border: 1px solid var(--color-border); padding: 3px 8px; border-radius: 6px;">
                                <strong>Partner:</strong> {{ $user->name }}
                            </span>
                        </div>
                    </div>
                </div>

                <div class="agreement-action-btns" style="display: flex; gap: 10px; align-items: center; flex-wrap: wrap;">
                    <a href="{{ route('partner.agreement.view') }}" target="_blank" class="btn-copy-ref" style="background: var(--color-primary-blue); padding: 10px 16px; font-size: 0.88rem;" title="Open PDF in new tab">
                        <i class="fa-solid fa-arrow-up-right-from-square"></i> Open in New Tab
                    </a>
                    <a href="{{ route('partner.agreement.download') }}" class="btn-copy-ref" style="background: #10B981; padding: 10px 16px; font-size: 0.88rem;" title="Download agreement to your device">
                        <i class="fa-solid fa-download"></i> Download Agreement (PDF)
                    </a>
                </div>
            </div>
        </div>

        <!-- Embedded Interactive PDF Viewer -->
        <div style="border: 1px solid var(--color-border); border-radius: 12px; overflow: hidden; background: #525659; margin-bottom: 20px; box-shadow: 0 4px 12px rgba(0,0,0,0.05);">
            <div style="background: #323639; padding: 10px 16px; color: #ffffff; display: flex; justify-content: space-between; align-items: center; font-size: 0.85rem; flex-wrap: wrap; gap: 8px;">
                <div style="display: flex; align-items: center; gap: 8px; min-width: 0;">
                    <i class="fa-solid fa-file-pdf" style="color: #F87171; flex-shrink: 0;"></i>
                    <span style="font-weight: 600; white-space: nowrap; overflow: hidden; text-overflow: ellipsis; max-width: 220px;">{{ $partner->agreement_original_name }}</span>
                </div>
                <div style="display: flex; gap: 12px; align-items: center;">
                    <a href="{{ route('partner.agreement.view') }}" target="_blank" style="color: #93C5FD; text-decoration: none; display: inline-flex; align-items: center; gap: 4px; font-size: 0.82rem;">
                        <i class="fa-solid fa-expand"></i> Fullscreen
                    </a>
                    <a href="{{ route('partner.agreement.download') }}" style="color: #6EE7B7; text-decoration: none; display: inline-flex; align-items: center; gap: 4px; font-size: 0.82rem;">
                        <i class="fa-solid fa-download"></i> Save
                    </a>
                </div>
            </div>
            <iframe src="{{ route('partner.agreement.view') }}#toolbar=1" class="agreement-iframe" style="width: 100%; height: 750px; border: none; display: block;" loading="lazy"></iframe>
        </div>

        <div style="margin-bottom: 16px; font-size: 0.8rem; color: #64748B; display: flex; align-items: center; gap: 8px;">
            <i class="fa-solid fa-mobile-screen"></i> <span><strong>Mobile Tip:</strong> If the preview doesn't fit on your screen, tap <strong>Open in New Tab</strong> or <strong>Download Agreement</strong> for full-screen viewing.</span>
        </div>

        <div class="alert alert-info" style="background: rgba(43, 158, 245, 0.08); border: 1px solid rgba(43, 158, 245, 0.25); color: #1E2836; font-size: 0.88rem; padding: 14px 18px; border-radius: 10px;">
            <i class="fa-solid fa-shield-halved" style="color: var(--color-primary-blue); font-size: 1.1rem;"></i>
            <div>
                <strong>Confidential Commercial Document:</strong> This signed agreement sets forth the binding commercial terms, qualifying subscription definitions, commission payout cycles, and code attribution rights between you and Brags & Partners Ltd. If you require any updates, legal amendments, or revised banking details, please contact your partnership manager at <a href="mailto:{{ \App\Models\Setting::get('site_email', 'support@shnoup.com') }}" style="color: var(--color-primary-blue); font-weight: 600;">{{ \App\Models\Setting::get('site_email', 'support@shnoup.com') }}</a>.
            </div>
        </div>

        @else
        <!-- Empty State: Agreement Pending Upload -->
        <div style="text-align: center; padding: 56px 24px; max-width: 620px; margin: 0 auto;">
            <div style="width: 80px; height: 80px; margin: 0 auto 20px; background: rgba(43, 158, 245, 0.08); border: 1px dashed rgba(43, 158, 245, 0.3); border-radius: 50%; display: flex; align-items: center; justify-content: center; color: var(--color-primary-blue); font-size: 2.2rem;">
                <i class="fa-solid fa-file-signature"></i>
            </div>
            <h2 style="font-size: 1.4rem; font-weight: 700; color: var(--color-primary-text); margin-bottom: 8px;">Agreement Pending Upload</h2>
            <p style="color: var(--color-secondary-text); font-size: 0.95rem; line-height: 1.6; margin-bottom: 24px;">
                Your signed Growth Partner Agreement is currently being prepared and finalized by the SHNOUP administration team. As soon as it is uploaded against your account, it will be permanently available here for you to view, review, and download at any time.
            </p>
            <div style="background: #F8FAFC; border: 1px solid var(--color-border); border-radius: 10px; padding: 16px 20px; font-size: 0.86rem; color: #475569; text-align: left; display: flex; align-items: flex-start; gap: 12px;">
                <i class="fa-solid fa-circle-info" style="color: var(--color-primary-blue); margin-top: 3px;"></i>
                <div>
                    <strong>Need your agreement urgently?</strong><br>
                    Please reach out to administration at <a href="mailto:{{ \App\Models\Setting::get('site_email', 'support@shnoup.com') }}" style="color: var(--color-primary-blue); font-weight: 600;">{{ \App\Models\Setting::get('site_email', 'support@shnoup.com') }}</a> or through your assigned relationship manager.
                </div>
            </div>
        </div>
        @endif
    </div>
</div>

@endsection

@section('scripts')
<script>
    function copyReferralLink() {
        const input = document.getElementById('partnerRefInput');
        input.select();
        input.setSelectionRange(0, 99999);
        navigator.clipboard.writeText(input.value).then(function () {
            const icon = document.getElementById('copyIcon');
            const text = document.getElementById('copyText');
            icon.className = 'fa-solid fa-check';
            text.textContent = 'Copied!';
            Swal.fire({
                title: 'Copied!',
                text: 'Referral link copied to clipboard.',
                icon: 'success',
                timer: 2000,
                showConfirmButton: false
            });
            setTimeout(function () {
                icon.className = 'fa-regular fa-copy';
                text.textContent = 'Copy Link';
            }, 2500);
        }).catch(function () {
            copyToClipboard(input.value, 'Referral Link Copied!');
        });
    }

    function switchPartnerTab(tabId, btn) {
        document.querySelectorAll('.tab-content').forEach(function (el) {
            el.classList.remove('active');
        });
        document.querySelectorAll('.tab-btn').forEach(function (el) {
            el.classList.remove('active');
        });

        const target = document.getElementById('tab-' + tabId);
        if (target) {
            target.classList.add('active');
        }
        if (btn) {
            btn.classList.add('active');
        }
    }

    // Auto-switch to tab if query parameter or hash is active
    (function () {
        const urlParams = new URLSearchParams(window.location.search);
        if (window.location.hash === '#agreement' || urlParams.get('tab') === 'agreement' || urlParams.has('agreement')) {
            const agreementBtn = document.getElementById('tab-btn-agreement');
            if (agreementBtn) {
                switchPartnerTab('agreement', agreementBtn);
                return;
            }
        }
        if (urlParams.has('comm_status') || urlParams.has('commissions_page')) {
            const commBtn = document.querySelectorAll('.tab-btn')[1];
            if (commBtn) {
                switchPartnerTab('commissions', commBtn);
            }
        }
    })();
</script>
@endsection
