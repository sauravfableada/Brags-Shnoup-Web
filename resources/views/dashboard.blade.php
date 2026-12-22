@extends('layouts.app')

@section('content')

<style>
    /* Hide Scrollbars / Sliders */
    ::-webkit-scrollbar {
        display: none !important;
        width: 0 !important;
        height: 0 !important;
    }

    html,
    body {
        -ms-overflow-style: none !important;
        scrollbar-width: none !important;
    }

    .m-grid-4 {
        display: grid;
        grid-template-columns: repeat(4, minmax(0, 1fr));
        gap: 12px;
        margin-bottom: 12px;
    }

    .premium-stat-card {
        background: #ffffff;
        border-radius: 12px;
        padding: 12px 14px 0 14px;
        position: relative;
        overflow: hidden;
        box-shadow: 0 2px 12px rgba(0, 0, 0, 0.04);
        border: 1px solid rgba(226, 232, 240, 0.8);
        display: flex;
        flex-direction: column;
        transition: transform 0.25s ease, box-shadow 0.25s ease;
    }

    .premium-stat-card:hover {
        transform: translateY(-3px);
        box-shadow: 0 8px 20px rgba(0, 0, 0, 0.07);
    }

    .premium-stat-card::before {
        content: '';
        position: absolute;
        top: -16px;
        right: -16px;
        width: 70px;
        height: 70px;
        border-radius: 50%;
        background: radial-gradient(circle, var(--orb-color) 0%, transparent 70%);
        opacity: 0.1;
        z-index: 0;
        pointer-events: none;
    }

    .premium-stat-content {
        position: relative;
        z-index: 1;
    }

    .premium-stat-top {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 4px;
    }

    .premium-stat-icon {
        width: 30px;
        height: 30px;
        border-radius: 8px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 0.9rem;
        color: #fff;
        box-shadow: 0 3px 8px var(--shadow-color);
        background: linear-gradient(135deg, var(--color-start), var(--color-end));
        flex-shrink: 0;
    }

    .premium-stat-title {
        font-size: 0.68rem;
        font-weight: 700;
        color: #64748b;
        text-transform: uppercase;
        letter-spacing: 0.4px;
    }

    .premium-stat-value {
        font-size: 1.25rem;
        font-weight: 800;
        color: #0f172a;
        letter-spacing: -0.5px;
        line-height: 1.2;
        margin-bottom: 4px;
    }

    .premium-stat-middle {
        display: flex;
        align-items: center;
        gap: 6px;
        margin-bottom: 6px;
    }

    .premium-stat-trend {
        display: inline-flex;
        align-items: center;
        gap: 3px;
        padding: 2px 5px;
        border-radius: 10px;
        font-size: 0.65rem;
        font-weight: 700;
    }

    .trend-up {
        background: rgba(34, 197, 94, 0.12);
        color: #16a34a;
    }

    .premium-stat-subtitle {
        font-size: 0.65rem;
        color: #94a3b8;
        font-weight: 500;
    }

    .premium-stat-bottom {
        margin-top: auto;
        margin-left: -14px;
        margin-right: -14px;
        position: relative;
        z-index: 0;
    }

    @media (max-width: 1200px) {
        .premium-stat-value {
            font-size: 1.1rem;
        }
    }

    @media (max-width: 992px) {
        .m-grid-4 {
            grid-template-columns: repeat(2, minmax(0, 1fr));
        }
    }

    @media (max-width: 576px) {
        .m-grid-4 {
            grid-template-columns: 1fr;
        }
    }
</style>

<div class="m-grid-4">
    @if ($isAdmin)
    <!-- Card 1: Active Sellers -->
    <a href="{{ route('sellers.index') }}" class="premium-stat-card" style="text-decoration: none; color: inherit; background: #f8fafc; border-color: #cbd5e1; --orb-color: #3b82f6; --shadow-color: rgba(59, 130, 246, 0.4); --color-start: #60a5fa; --color-end: #2563eb;">
        <div class="premium-stat-content">
            <div class="premium-stat-top">
                <div class="premium-stat-title">Active Sellers</div>
                <div class="premium-stat-icon">
                    <i class="fa-solid fa-store"></i>
                </div>
            </div>
            <div class="premium-stat-value">{{ number_format($activeSellers) }}</div>
            <div class="premium-stat-middle">
                <div class="premium-stat-trend trend-up">
                    <i class="fa-solid fa-arrow-trend-up"></i> +11.8%
                </div>
                <div class="premium-stat-subtitle">engaged sellers</div>
            </div>
        </div>
        <div class="premium-stat-bottom" id="dash-spark1"></div>
    </a>

    <!-- Card 2: Total Users -->
    <a href="{{ route('admin.customers.index') }}" class="premium-stat-card" style="text-decoration: none; color: inherit; background: #f8fdfa; border-color: #bbf7d0; --orb-color: #22c55e; --shadow-color: rgba(34, 197, 94, 0.4); --color-start: #4ade80; --color-end: #16a34a;">
        <div class="premium-stat-content">
            <div class="premium-stat-top">
                <div class="premium-stat-title">Total Users</div>
                <div class="premium-stat-icon">
                    <i class="fa-solid fa-users"></i>
                </div>
            </div>
            <div class="premium-stat-value">{{ number_format($totalUsers) }}</div>
            <div class="premium-stat-middle">
                <div class="premium-stat-trend trend-up">
                    <i class="fa-solid fa-arrow-trend-up"></i> +4.1%
                </div>
                <div class="premium-stat-subtitle">vs last week</div>
            </div>
        </div>
        <div class="premium-stat-bottom" id="dash-spark2"></div>
    </a>

    <!-- Card 3: Subscription Revenue -->
    <a href="{{ route('admin.payments.index') }}" class="premium-stat-card" style="text-decoration: none; color: inherit; background: #fffcf8; border-color: #fde68a; --orb-color: #f59e0b; --shadow-color: rgba(245, 158, 11, 0.4); --color-start: #fbbf24; --color-end: #d97706;">
        <div class="premium-stat-content">
            <div class="premium-stat-top">
                <div class="premium-stat-title">Subscription Revenue</div>
                <div class="premium-stat-icon">
                    <i class="fa-solid fa-wallet"></i>
                </div>
            </div>
            <div class="premium-stat-value">£{{ number_format($subscriptionRevenue ?? 0, 2) }}</div>
            <div class="premium-stat-middle">
                <div class="premium-stat-trend trend-up">
                    <i class="fa-solid fa-check"></i> Subscriptions
                </div>
                <div class="premium-stat-subtitle">total revenue</div>
            </div>
        </div>
        <div class="premium-stat-bottom" id="dash-spark3"></div>
    </a>

    <!-- Card 4: Subscription Packages -->
    <a href="{{ route('admin.subscription-packages.index') }}" class="premium-stat-card" style="text-decoration: none; color: inherit; background: #fcf8ff; border-color: #e9d5ff; --orb-color: #a855f7; --shadow-color: rgba(168, 85, 247, 0.4); --color-start: #c084fc; --color-end: #9333ea;">
        <div class="premium-stat-content">
            <div class="premium-stat-top">
                <div class="premium-stat-title">Subscription Packages</div>
                <div class="premium-stat-icon">
                    <i class="fa-solid fa-crown"></i>
                </div>
            </div>
            <div class="premium-stat-value">{{ number_format($totalSubscriptionPackages ?? 0) }}</div>
            <div class="premium-stat-middle">
                <div class="premium-stat-trend trend-up">
                    <i class="fa-solid fa-layer-group"></i> Packages
                </div>
                <div class="premium-stat-subtitle">active plans</div>
            </div>
        </div>
        <div class="premium-stat-bottom" id="dash-spark4"></div>
    </a>
    @else
    <!-- Card 1: Subscription Status -->
    <a href="{{ route('seller.subscription.index') }}" class="premium-stat-card" style="text-decoration: none; color: inherit; background: #f8fafc; border-color: #cbd5e1; --orb-color: #3b82f6; --shadow-color: rgba(59, 130, 246, 0.4); --color-start: #60a5fa; --color-end: #2563eb;">
        <div class="premium-stat-content">
            <div class="premium-stat-top">
                <div class="premium-stat-title">My Subscription</div>
                <div class="premium-stat-icon">
                    <i class="fa-solid fa-crown"></i>
                </div>
            </div>
            <div class="premium-stat-value">{{ auth()->user()->vendor_subscription_plan ?: 'Free Plan' }}</div>
            <div class="premium-stat-middle">
                <div class="premium-stat-trend trend-up">
                    Status: {{ ucfirst(auth()->user()->vendor_subscription_active ?: 'inactive') }}
                </div>
                <div class="premium-stat-subtitle">current membership</div>
            </div>
        </div>
        <div class="premium-stat-bottom" id="dash-spark1"></div>
    </a>

    <!-- Card 2: Billing History -->
    <a href="{{ route('seller.billing.index') }}" class="premium-stat-card" style="text-decoration: none; color: inherit; background: #f8fdfa; border-color: #bbf7d0; --orb-color: #22c55e; --shadow-color: rgba(34, 197, 94, 0.4); --color-start: #4ade80; --color-end: #16a34a;">
        <div class="premium-stat-content">
            <div class="premium-stat-top">
                <div class="premium-stat-title">Billing History</div>
                <div class="premium-stat-icon">
                    <i class="fa-solid fa-file-invoice-dollar"></i>
                </div>
            </div>
            <div class="premium-stat-value">{{ number_format($subscriptionOrdersCount ?? 0) }} Invoices</div>
            <div class="premium-stat-middle">
                <div class="premium-stat-trend trend-up">
                    <i class="fa-solid fa-clock-rotate-left"></i> History
                </div>
                <div class="premium-stat-subtitle">payments & receipts</div>
            </div>
        </div>
        <div class="premium-stat-bottom" id="dash-spark2"></div>
    </a>

    <!-- Card 3: Total Videos -->
    <a href="{{ route('admin.videos.index') }}" class="premium-stat-card" style="text-decoration: none; color: inherit; background: #fffcf8; border-color: #fde68a; --orb-color: #f59e0b; --shadow-color: rgba(245, 158, 11, 0.4); --color-start: #fbbf24; --color-end: #d97706;">
        <div class="premium-stat-content">
            <div class="premium-stat-top">
                <div class="premium-stat-title">Total Videos</div>
                <div class="premium-stat-icon">
                    <i class="fa-solid fa-video"></i>
                </div>
            </div>
            <div class="premium-stat-value">{{ number_format($totalVideos ?? 0) }}</div>
            <div class="premium-stat-middle">
                <div class="premium-stat-trend trend-up">
                    <i class="fa-solid fa-arrow-trend-up"></i> +5.2%
                </div>
                <div class="premium-stat-subtitle">uploaded videos</div>
            </div>
        </div>
        <div class="premium-stat-bottom" id="dash-spark3"></div>
    </a>

    <!-- Card 4: Published Videos -->
    <a href="{{ route('admin.videos.index', ['status' => 'publish']) }}" class="premium-stat-card" style="text-decoration: none; color: inherit; background: #fcf8ff; border-color: #e9d5ff; --orb-color: #a855f7; --shadow-color: rgba(168, 85, 247, 0.4); --color-start: #c084fc; --color-end: #9333ea;">
        <div class="premium-stat-content">
            <div class="premium-stat-top">
                <div class="premium-stat-title">Published Videos</div>
                <div class="premium-stat-icon">
                    <i class="fa-solid fa-check-circle"></i>
                </div>
            </div>
            <div class="premium-stat-value">{{ number_format($publishedVideos ?? 0) }}</div>
            <div class="premium-stat-middle">
                <div class="premium-stat-trend trend-up">
                    <i class="fa-solid fa-arrow-trend-up"></i> +2.1%
                </div>
                <div class="premium-stat-subtitle">live to public</div>
            </div>
        </div>
        <div class="premium-stat-bottom" id="dash-spark4"></div>
    </a>
    @endif
</div>

<style>
    .analytics-overview-card {
        background: #fff;
        border-radius: 16px;
        border: 1px solid #e8edf2;
        box-shadow: 0 2px 20px rgba(0, 0, 0, 0.04), 0 1px 4px rgba(0, 0, 0, 0.02);
        padding: 16px 20px 0 20px;
        margin-bottom: 20px;
        overflow: hidden;
    }

    .ao-top-row {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 12px;
    }

    .ao-title {
        font-size: 0.95rem;
        font-weight: 800;
        color: #0f172a;
        letter-spacing: -0.2px;
    }

    .ao-period-btns {
        display: flex;
        gap: 4px;
        background: #f1f5f9;
        border-radius: 10px;
        padding: 4px;
    }

    .ao-period-btn {
        border: none;
        background: transparent;
        padding: 4px 10px;
        border-radius: 8px;
        font-size: 0.75rem;
        font-weight: 600;
        color: #64748b;
        cursor: pointer;
        transition: all 0.2s;
    }

    .ao-period-btn.active {
        background: #3b82f6;
        color: #fff;
        box-shadow: 0 2px 8px rgba(59, 130, 246, 0.35);
    }

    .ao-year-opt {
        display: block;
        width: 100%;
        padding: 10px 18px;
        text-align: left;
        background: transparent;
        border: none;
        font-size: 0.85rem;
        font-weight: 600;
        color: #334155;
        cursor: pointer;
        transition: background 0.15s;
    }

    .ao-year-opt:hover {
        background: #f1f5f9;
    }

    .ao-year-opt.active-year {
        color: #3b82f6;
        background: #eff6ff;
    }

    .ao-tab-row {
        display: flex;
        gap: 0;
        border-bottom: 2px solid #f1f5f9;
        margin-bottom: 0;
    }

    .ao-tab {
        padding: 6px 14px;
        font-size: 0.8rem;
        font-weight: 600;
        color: #94a3b8;
        cursor: pointer;
        border-bottom: 2px solid transparent;
        margin-bottom: -2px;
        transition: all 0.2s;
        background: none;
        border-left: none;
        border-right: none;
        border-top: none;
    }

    .ao-tab.active {
        color: #3b82f6;
        border-bottom-color: #3b82f6;
    }

    .ao-tab:hover:not(.active) {
        color: #475569;
    }

    #analyticsOverviewChart {
        width: 100%;
    }

    .analytics-grid {
        max-width: 1400px;
        margin: 0 auto 16px auto;
        display: grid;
        grid-template-columns: 55fr 45fr;
        gap: 16px;
        position: relative;
        z-index: 98;
    }

    @media (max-width: 992px) {
        .analytics-grid {
            grid-template-columns: 1fr;
        }
    }
</style>

<!-- Analytics Row: Overview chart + Top Categories SIDE BY SIDE -->
<div class="analytics-grid">

    <!-- Analytics Overview Card (left, larger column) -->
    <div class="analytics-overview-card" style="margin-bottom: 0;">
        <div class="ao-top-row">
            <div class="ao-title">
                Analytics Overview
                <span id="active-year-badge" style="display:none; margin-left:8px; background: linear-gradient(135deg,#3b82f6,#6366f1); color:#fff; font-size:0.75rem; font-weight:700; padding:3px 10px; border-radius:20px; letter-spacing:0.3px; vertical-align:middle;"></span>
            </div>
            <div class="ao-period-btns" id="ao-period-btns-wrap">
                <button class="ao-period-btn {{ $range === 'day' ? 'active' : '' }}" onclick="switchPeriod('day')" id="btn-day">Day</button>
                <button class="ao-period-btn {{ ($range === 'week' || $range === '') ? 'active' : '' }}" onclick="switchPeriod('week')" id="btn-week">Week</button>
                <button class="ao-period-btn {{ $range === 'month' ? 'active' : '' }}" onclick="switchPeriod('month')" id="btn-month">Month</button>
                <!-- Year dropdown -->
                <div style="position:relative; display:inline-block;">
                    <button class="ao-period-btn {{ $range === 'year' ? 'active' : '' }}" id="btn-year" onclick="toggleYearDropdown(event)">Year <i class="fa-solid fa-chevron-down" style="font-size:0.6rem; margin-left:2px;"></i></button>
                    <div id="year-dropdown" style="display:none; position:absolute; top:110%; right:0; background:#fff; border:1px solid #e2e8f0; border-radius:10px; box-shadow:0 8px 24px rgba(0,0,0,0.12); z-index:200; overflow:hidden; min-width:90px;">
                        <button class="ao-year-opt" onclick="switchYear({{ $currentYear - 2 }})">{{ $currentYear - 2 }}</button>
                        <button class="ao-year-opt" onclick="switchYear({{ $currentYear - 1 }})">{{ $currentYear - 1 }}</button>
                        <button class="ao-year-opt" onclick="switchYear({{ $currentYear }})">{{ $currentYear }}</button>
                    </div>
                </div>
            </div>
        </div>
        <div class="ao-tab-row">
            @if($isAdmin)
            <button class="ao-tab active" onclick="switchTab(this, 'revenue')">Revenue</button>
            <button class="ao-tab" onclick="switchTab(this, 'customers')">Customers</button>
            <button class="ao-tab" onclick="switchTab(this, 'sellers')">Sellers</button>
            @else
            <button class="ao-tab active" onclick="switchTab(this, 'sellers')">Videos</button>
            @endif
        </div>
        <div id="analyticsOverviewChart"></div>
    </div>

    <!-- Top Categories Card (right, smaller column) -->
    <div class="card glass-card" style="padding: 16px 20px 20px 20px;">
        <div class="chart-header" style="margin-bottom: 14px;">
            <div>
                <h3 style="margin: 0; font-size: 0.9rem; font-weight: 700; color: #0f172a;">Top Categories</h3>
                <span style="font-size: 0.72rem; color: #94a3b8;">by Video Count</span>
            </div>
            <div style="position: relative; display: inline-block;">
                <button class="btn" id="catFilterBtn" style="padding: 6px 10px; background: transparent; border: none; color: var(--color-secondary-text); font-size: 1.1rem; cursor: pointer;" onclick="toggleCatDropdown(event)">
                    <i class="fa-solid fa-ellipsis-vertical"></i>
                </button>
                <div id="catFilterDropdown" style="display: none; position: absolute; right: 0; top: 100%; background: var(--color-card-bg); border: 1px solid var(--color-drawer-divider); border-radius: 8px; box-shadow: 0 4px 12px rgba(0,0,0,0.15); z-index: 100; min-width: 165px; padding: 6px 0;">
                    <a href="#" id="cat-filter-link-all" onclick="setCatFilter('all', event)" style="display: block; padding: 8px 16px; color: var(--color-primary-text-light); text-decoration: none; font-size: 0.85rem; font-weight: {{ $catFilter === 'all' ? '700' : 'normal' }}; background: {{ $catFilter === 'all' ? 'var(--color-workspace-bg)' : 'transparent' }};">
                        <i class="fa-solid fa-layer-group" style="margin-right: 8px; width: 14px;"></i> All Categories
                    </a>
                    <a href="#" id="cat-filter-link-parents" onclick="setCatFilter('parents', event)" style="display: block; padding: 8px 16px; color: var(--color-primary-text-light); text-decoration: none; font-size: 0.85rem; font-weight: {{ $catFilter === 'parents' ? '700' : 'normal' }}; background: {{ $catFilter === 'parents' ? 'var(--color-workspace-bg)' : 'transparent' }};">
                        <i class="fa-solid fa-folder" style="margin-right: 8px; width: 14px;"></i> Parents Only
                    </a>
                    <a href="#" id="cat-filter-link-subs" onclick="setCatFilter('subs', event)" style="display: block; padding: 8px 16px; color: var(--color-primary-text-light); text-decoration: none; font-size: 0.85rem; font-weight: {{ $catFilter === 'subs' ? '700' : 'normal' }}; background: {{ $catFilter === 'subs' ? 'var(--color-workspace-bg)' : 'transparent' }};">
                        <i class="fa-solid fa-folder-open" style="margin-right: 8px; width: 14px;"></i> Subcategories Only
                    </a>
                </div>
            </div>
        </div>

        @if(empty($categoryLabels) || empty($categoryValues) || array_sum($categoryValues) == 0)
        <!-- Attractive empty state: ghost doughnut + skeleton legend -->
        <style>
            @keyframes skelPulse {

                0%,
                100% {
                    opacity: .4
                }

                50% {
                    opacity: 1
                }
            }

            .skel {
                background: linear-gradient(90deg, #f1f5f9 25%, #e2e8f0 50%, #f1f5f9 75%);
                background-size: 200% 100%;
                animation: skelPulse 1.6s ease-in-out infinite;
                border-radius: 4px;
            }
        </style>
        <div style="display:flex; align-items:center; gap:16px; padding: 8px 0;">
            <!-- Ghost doughnut -->
            <div style="flex-shrink:0; width:150px; height:150px; position:relative;">
                <svg viewBox="0 0 100 100" width="150" height="150">
                    <circle cx="50" cy="50" r="38" fill="none" stroke="#e2e8f0" stroke-width="14" stroke-dasharray="239" stroke-dashoffset="0" stroke-linecap="round" />
                    <circle cx="50" cy="50" r="38" fill="none" stroke="#cbd5e1" stroke-width="14" stroke-dasharray="60 179" stroke-dashoffset="-60" stroke-linecap="round" style="animation:skelPulse 1.6s ease-in-out infinite;" />
                    <circle cx="50" cy="50" r="38" fill="none" stroke="#bfdbfe" stroke-width="14" stroke-dasharray="40 199" stroke-dashoffset="-120" stroke-linecap="round" style="animation:skelPulse 1.6s ease-in-out infinite; animation-delay:0.3s;" />
                </svg>
                <div style="position:absolute; top:50%; left:50%; transform:translate(-50%,-50%); text-align:center;">
                    <div style="font-size:0.65rem; color:#94a3b8; font-weight:600; text-transform:uppercase; letter-spacing:0.5px;">No Data</div>
                </div>
            </div>
            <!-- Skeleton legend rows -->
            <div style="flex:1; min-width:0;">
                @foreach([1,2,3] as $i)
                <div style="display:flex; align-items:center; justify-content:space-between; padding:7px 0; border-bottom:1px solid #f1f5f9;">
                    <div style="display:flex; align-items:center; gap:7px;">
                        <span class="skel" style="width:8px; height:8px; border-radius:50%;"></span>
                        <span class="skel" style="width:{{ [80,60,70][$i-1] }}px; height:10px; display:inline-block;"></span>
                    </div>
                    <div style="display:flex; gap:6px;">
                        <span class="skel" style="width:30px; height:10px; display:inline-block;"></span>
                    </div>
                </div>
                @endforeach
                <p style="font-size:0.75rem; color:#94a3b8; margin-top:10px; margin-bottom:0;">Upload videos to categories to see distribution.</p>
            </div>
        </div>
        @else
        <div style="display: flex; align-items: center; gap: 16px;">
            <!-- Doughnut with center overlay -->
            <div style="position: relative; flex-shrink: 0; width: 150px; height: 150px;">
                <canvas id="categoryDashboardChart" style="width: 150px !important; height: 150px !important;"></canvas>
                <div style="position: absolute; top: 50%; left: 50%; transform: translate(-50%, -50%); text-align: center; pointer-events: none;">
                    <div id="cat-center-value" style="font-size: 1.4rem; font-weight: 800; color: #0f172a; line-height: 1;">-</div>
                    <div id="cat-center-label" style="font-size: 0.6rem; color: #94a3b8; font-weight: 600; text-transform: uppercase; letter-spacing: 0.5px; margin-top: 3px; max-width: 90px; overflow: hidden; text-overflow: ellipsis; white-space: nowrap;">Total</div>
                </div>
            </div>
            <!-- Custom Legend -->
            <div style="flex: 1; min-width: 0;" id="cat-custom-legend"></div>
        </div>
        @endif
    </div>

</div>

<!-- Tables Row -->
<style>
    .cat-legend-wrapper {
        position: relative;
    }

    .others-hover-dropdown {
        position: absolute;
        top: calc(100% - 4px);
        right: 0;
        width: max-content;
        min-width: 180px;
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 12px;
        box-shadow: 0 10px 25px -5px rgba(0, 0, 0, 0.1), 0 8px 10px -6px rgba(0, 0, 0, 0.1);
        padding: 10px 14px;
        z-index: 100;
        opacity: 0;
        visibility: hidden;
        transform: translateY(8px);
        transition: all 0.25s cubic-bezier(0.4, 0, 0.2, 1);
        pointer-events: none;
    }

    .others-hover-dropdown::before {
        content: '';
        position: absolute;
        bottom: 100%;
        right: 20px;
        border-width: 6px;
        border-style: solid;
        border-color: transparent transparent #ffffff transparent;
    }

    .others-hover-dropdown::after {
        content: '';
        position: absolute;
        bottom: 100%;
        right: 19px;
        border-width: 7px;
        border-style: solid;
        border-color: transparent transparent #e2e8f0 transparent;
        z-index: -1;
    }

    .cat-legend-wrapper:hover .others-hover-dropdown {
        opacity: 1;
        visibility: visible;
        transform: translateY(0);
        pointer-events: auto;
    }

    .others-hover-dropdown-scroll {
        max-height: 160px;
        overflow-y: auto;
        padding-right: 4px;
    }

    .others-hover-dropdown-scroll::-webkit-scrollbar {
        display: block !important;
        width: 6px !important;
    }

    .others-hover-dropdown-scroll::-webkit-scrollbar-track {
        background: #f1f5f9 !important;
        border-radius: 4px !important;
    }

    .others-hover-dropdown-scroll::-webkit-scrollbar-thumb {
        background: #cbd5e1 !important;
        border-radius: 4px !important;
    }

    .others-hover-dropdown-scroll::-webkit-scrollbar-thumb:hover {
        background: #94a3b8 !important;
    }

    .dash-modern-table {
        width: 100%;
        border-collapse: separate;
        border-spacing: 0;
    }

    .tables-grid .card {
        padding: 16px 20px !important;
        border-radius: 12px;
        box-shadow: 0 4px 16px rgba(0, 0, 0, 0.03);
        border: 1px solid #e2e8f0;
        display: flex;
        flex-direction: column;
        height: 100%;
    }

    .tables-grid .card>div:last-child {
        flex: 1;
        display: flex;
        flex-direction: column;
    }

    .tables-grid .chart-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 12px;
        padding-bottom: 12px;
        border-bottom: 1px dashed #e2e8f0;
    }

    .tables-grid .chart-header h3 {
        margin: 0;
        font-size: 0.95rem;
        font-weight: 800;
        color: #0f172a;
    }

    .tables-grid .chart-header a,
    .tables-grid .chart-header>span {
        font-size: 0.75rem !important;
        font-weight: 700 !important;
        padding: 4px 12px;
        background: #f1f5f9;
        border-radius: 6px;
        transition: all 0.2s;
        text-decoration: none;
        color: #3b82f6 !important;
    }

    .tables-grid .chart-header a:hover {
        background: #e2e8f0;
    }

    .dash-modern-table th {
        text-transform: uppercase;
        font-size: 0.65rem;
        font-weight: 700;
        color: #64748b;
        padding: 8px 12px;
        text-align: left;
        border-bottom: 2px solid #f1f5f9;
        letter-spacing: 0.5px;
    }

    .dash-modern-table td {
        padding: 10px 12px;
        font-size: 0.8rem;
        color: #1e293b;
        font-weight: 500;
        border-bottom: 1px solid #f1f5f9;
        vertical-align: middle;
    }

    .dash-modern-table tr:last-child td {
        border-bottom: none;
    }

    .dash-modern-table tr:hover td {
        background-color: #f8fafc;
    }

    .avatar-gradient {
        width: 36px;
        height: 36px;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        color: white;
        font-weight: 700;
        font-size: 0.95rem;
        background: linear-gradient(135deg, #3b82f6, #2563eb);
        box-shadow: 0 3px 8px rgba(59, 130, 246, 0.3);
        text-transform: uppercase;
    }

    .dash-status-badge {
        padding: 6px 12px;
        border-radius: 20px;
        font-size: 0.75rem;
        font-weight: 700;
        display: inline-block;
    }

    .dash-status-badge.success {
        background: rgba(34, 197, 94, 0.1);
        color: #16a34a;
    }

    .dash-status-badge.warning {
        background: rgba(245, 158, 11, 0.1);
        color: #d97706;
    }

    .dash-status-badge.error {
        background: rgba(239, 68, 68, 0.1);
        color: #dc2626;
    }

    .charts-grid {
        display: grid;
        grid-template-columns: 2fr 1fr;
        gap: 16px;
        margin-bottom: 12px;
    }

    .tables-grid {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 16px;
        margin-bottom: 20px;
        align-items: start;
    }
    @media (max-width: 1024px) {
        .tables-grid {
            grid-template-columns: 1fr;
        }
    }

    .tables-grid .card {
        padding: 12px 16px !important;
        border-radius: 12px;
        box-shadow: 0 4px 16px rgba(0, 0, 0, 0.03);
        border: 1px solid #e2e8f0;
        display: flex;
        flex-direction: column;
        height: 100%;
    }

    .tables-grid .card>div:last-child {
        flex: 1;
        display: flex;
        flex-direction: column;
    }

    .tables-grid .chart-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 12px;
        border-bottom: 1px solid #f1f5f9;
        padding-bottom: 12px;
    }

    /* Mobile Details Drawer styling */
    button.btn.toggle-details.d-md-none {
        background: transparent;
        color: #2B9EF5;
        border: 2px solid #2B9EF5;
        border-radius: 50%;
        width: 32px;
        height: 32px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        padding: 0;
        transition: all 0.2s ease;
    }
    button.btn.toggle-details.d-md-none.expanded {
        background: #ef4444;
        border-color: #ef4444;
        color: white;
    }
    .mobile-details-wrapper {
        background-color: #f8fafc;
        border-left: 3px solid #2B9EF5;
        padding: 15px;
        border-radius: 8px;
        margin: 8px 0;
    }
    .mobile-detail-item {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 10px;
        padding: 8px 0;
        border-bottom: 1px solid #e2e8f0;
    }
    .mobile-detail-item:last-child {
        border-bottom: none;
        padding-bottom: 0;
    }
    .mobile-detail-label {
        font-size: 0.75rem;
        font-weight: 700;
        color: #64748b;
        text-transform: uppercase;
        flex-shrink: 0;
    }
    .mobile-detail-value {
        font-weight: 600;
        color: #0f172a;
        text-align: right;
        word-break: break-all;
    }
    @media (min-width: 768px) {
        .d-md-none { display: none !important; }
    }
    @media (max-width: 767px) {
        .hide-mobile { display: none !important; }
    }
</style>
<div class="tables-grid">
    {{-- <div class="card">
        <div class="chart-header">
            <h3>Latest Orders</h3>
            <a href="{{ route('admin.orders.index') }}" style="color: var(--color-primary-blue); font-size: 0.85rem; font-weight: 600;">View All</a>
</div>
<div style="overflow-x: auto;">
    <table class="dash-modern-table">
        <thead>
            <tr>
                <th>Order ID</th>
                <th>Customer</th>
                <th>Amount</th>
                <th>Status</th>
            </tr>
        </thead>
        <tbody>
            @forelse($latestOrders as $order)
            <tr>
                <td>
                    <a href="{{ route('admin.orders.show', $order->id) }}" style="color: var(--color-primary-blue); font-weight: 600; text-decoration: none;">
                        #ORD-{{ $order->id }}
                    </a>
                </td>
                <td>
                    @if ($order->user && $isAdmin)
                    <a href="{{ route('admin.customers.show', $order->user->id) }}" style="color: var(--color-primary-blue); font-weight: 500; text-decoration: none;">
                        {{ $order->user->name }}
                    </a>
                    @else
                    {{ $order->user ? $order->user->name : 'Guest' }}
                    @endif
                </td>
                <td>£{{ number_format($order->total, 2) }}</td>
                <td>
                    @if ($order->status === 'completed' || $order->status === 'processing')
                    <span class="dash-status-badge success">{{ ucfirst($order->status) }}</span>
                    @elseif($order->status === 'failed')
                    <span class="dash-status-badge error">Failed</span>
                    @else
                    <span class="dash-status-badge warning">{{ ucfirst($order->status) }}</span>
                    @endif
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="4">
                    <div style="display: flex; flex-direction: column; align-items: center; justify-content: center; height: 100%; min-height: 180px; text-align: center;">
                        <div style="font-size: 2rem; color: #cbd5e1; margin-bottom: 12px;">
                            <i class="fa-solid fa-box-open"></i>
                        </div>
                        <h4 style="font-size: 1rem; color: #475569; font-weight: 700; margin-bottom: 4px;">No Orders Yet</h4>
                        <p style="font-size: 0.8rem; color: #64748b; margin: 0;">When you receive orders, they will appear here.</p>
                    </div>
                </td>
            </tr>
            @endforelse
        </tbody>
    </table>
</div>
</div> --}}

@if ($isAdmin)
{{-- Col 1: Recent Customers --}}
<div class="card">
    <div class="chart-header">
        <h3>Recent Customers</h3>
        <a href="{{ route('admin.customers.index') }}" style="color: var(--color-primary-blue); font-size: 0.85rem; font-weight: 600;">View All</a>
    </div>
    <div style="overflow-x: auto;">
        <table class="dash-modern-table">
            <thead>
                <tr>
                    <th>User</th>
                    <th>Email</th>
                    <th>Joined</th>
                </tr>
            </thead>
            <tbody>
                @forelse($recentCustomers as $customer)
                <tr>
                    <td>
                        <div style="display: flex; align-items: center; gap: 12px;">
                            <div class="profile-avatar avatar-gradient">
                                {{ substr($customer->name, 0, 1) }}
                            </div>
                            <a href="{{ route('admin.customers.show', $customer->id) }}" style="font-weight: 600; color: var(--color-primary-text-light); text-decoration: none;">
                                {{ $customer->name }}
                            </a>
                        </div>
                    </td>
                    <td style="color: var(--color-secondary-text);">{{ $customer->email }}</td>
                    <td>{{ $customer->created_at->diffForHumans() }}</td>
                </tr>
                @empty
                <tr>
                    <td colspan="3">
                        <div style="display: flex; flex-direction: column; align-items: center; justify-content: center; height: 100%; min-height: 180px; text-align: center;">
                            <div style="font-size: 2rem; color: #cbd5e1; margin-bottom: 12px;">
                                <i class="fa-solid fa-users-slash"></i>
                            </div>
                            <h4 style="font-size: 1rem; color: #475569; font-weight: 700; margin-bottom: 4px;">No Customers Yet</h4>
                            <p style="font-size: 0.8rem; color: #64748b; margin: 0;">New customers will appear here.</p>
                        </div>
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

{{-- Col 2: Recent Activity --}}
<div class="card">
    <div class="chart-header">
        <h3>Recent Activity</h3>
        <span style="color: var(--color-secondary-text); font-size: 0.85rem;"><i class="fa-solid fa-circle-dot" style="color: #22c55e; font-size: 0.5rem; margin-right: 4px; vertical-align: middle; animation: pulse 2s infinite;"></i>Live</span>
    </div>
    <div style="position: relative; padding-left: 20px; margin-top: 10px;">
        <!-- Timeline Line -->
        <div style="position: absolute; left: 10px; top: 10px; bottom: 10px; width: 2px; background: #e2e8f0;"></div>

        @php
        $timeline = collect();
        foreach($recentCustomers as $c) {
            $timeline->push(['type' => 'user', 'icon' => 'fa-user', 'color' => '#3b82f6', 'bg' => '#eff6ff', 'title' => 'New Customer Joined', 'desc' => $c->name . ' registered on the platform.', 'time' => $c->created_at]);
        }
        foreach($latestOrders as $o) {
            if ($o->type === 'subscription') continue;
            $timeline->push(['type' => 'order', 'icon' => 'fa-bag-shopping', 'color' => '#10b981', 'bg' => '#ecfdf5', 'title' => 'New Order Placed', 'desc' => 'Order #ORD-'.$o->id.' for £'.number_format($o->total, 2), 'time' => $o->created_at]);
        }
        if (isset($latestSubscriptions)) {
            foreach($latestSubscriptions as $sub) {
                $timeline->push(['type' => 'subscription', 'icon' => 'fa-crown', 'color' => '#f59e0b', 'bg' => '#fffcf8', 'title' => 'New Subscription', 'desc' => 'Subscription order #ORD-'.$sub->id.' for £'.number_format($sub->total, 2), 'time' => $sub->created_at]);
            }
        }
        if (isset($latestCampaigns)) {
            foreach($latestCampaigns as $camp) {
                $timeline->push(['type' => 'campaign', 'icon' => 'fa-bullhorn', 'color' => '#8b5cf6', 'bg' => '#f5f3ff', 'title' => 'New Campaign Created', 'desc' => 'Campaign "'.$camp->name.'" by '.($camp->seller->name ?? 'User'), 'time' => $camp->created_at]);
            }
        }
        $timeline = $timeline->sortByDesc('time')->take(6);
        @endphp

        <style>
            @keyframes pulse {
                0% { opacity: 1; transform: scale(1); }
                50% { opacity: 0.5; transform: scale(1.2); }
                100% { opacity: 1; transform: scale(1); }
            }
        </style>

        @forelse($timeline as $item)
        <div style="position: relative; padding-bottom: 18px; transition: background 0.2s;" onmouseover="this.style.backgroundColor='#f8fafc'" onmouseout="this.style.backgroundColor='transparent'">
            <div style="position: absolute; left: -22px; top: 2px; width: 24px; height: 24px; border-radius: 50%; background: {{ $item['bg'] }}; color: {{ $item['color'] }}; display: flex; align-items: center; justify-content: center; font-size: 0.65rem; border: 2px solid #fff; box-shadow: 0 0 0 1px #e2e8f0; z-index: 2;">
                <i class="fa-solid {{ $item['icon'] }}"></i>
            </div>
            <div style="padding-left: 12px;">
                <div style="display: flex; justify-content: space-between; align-items: flex-start;">
                    <div style="font-size: 0.85rem; font-weight: 700; color: #1e293b;">{{ $item['title'] }}</div>
                    <div style="font-size: 0.7rem; color: #94a3b8; white-space: nowrap;">{{ $item['time']->diffForHumans(null, true, true) }} ago</div>
                </div>
                <div style="font-size: 0.8rem; color: #64748b; margin-top: 2px;">{{ $item['desc'] }}</div>
            </div>
        </div>
        @empty
        <div style="display: flex; align-items: center; justify-content: center; min-height: 180px; color: #94a3b8; font-size: 0.85rem;">No recent activity.</div>
        @endforelse
    </div>
</div>
@endif

<!-- Top Trending Videos - Full Width -->
<div class="card glass-card" style="grid-column: 1 / -1;">
    <div class="chart-header mb-3" style="display: flex; align-items: center; justify-content: space-between;">
        <div>
            <h3 style="margin: 0; font-size: 1.05rem; font-weight: 700; color: #0f172a;">
                <i class="fa-solid fa-fire" style="color: #f97316; margin-right: 8px;"></i>Top Trending Videos
            </h3>
            <span style="font-size: 0.78rem; color: #64748b;">Key engagement statistics & performance breakdown</span>
        </div>
        <a href="{{ route('admin.videos.index') }}" class="btn btn-sm btn-outline" style="font-size: 0.8rem; font-weight: 600;">
            View All Videos <i class="fa-solid fa-arrow-right" style="margin-left: 4px;"></i>
        </a>
    </div>

    <div style="overflow-x: auto; -webkit-overflow-scrolling: touch;">
        <table class="table-modern" style="width: 100%; border-collapse: separate; border-spacing: 0; margin: 0;">
            <thead>
                <tr style="background: var(--color-workspace-bg, #f8fafc); border-bottom: 1px solid var(--color-drawer-divider, #e2e8f0);">
                    <th style="padding: 12px 14px; text-align: left; font-size: 0.75rem; font-weight: 700; color: #64748b; text-transform: uppercase;">Video Details</th>
                    <th class="hide-mobile" style="padding: 12px 14px; text-align: center; font-size: 0.75rem; font-weight: 700; color: #64748b; text-transform: uppercase;">Total Views</th>
                    <th class="hide-mobile" style="padding: 12px 14px; text-align: center; font-size: 0.75rem; font-weight: 700; color: #64748b; text-transform: uppercase;">Unique Views</th>
                    <th class="hide-mobile" style="padding: 12px 14px; text-align: center; font-size: 0.75rem; font-weight: 700; color: #64748b; text-transform: uppercase;">Link Clicks</th>
                    <th class="hide-mobile" style="padding: 12px 14px; text-align: center; font-size: 0.75rem; font-weight: 700; color: #64748b; text-transform: uppercase;">Wishlists / Saves</th>
                    <th class="hide-mobile" style="padding: 12px 14px; text-align: center; font-size: 0.75rem; font-weight: 700; color: #64748b; text-transform: uppercase;">Likes</th>
                    <th class="hide-mobile" style="padding: 12px 14px; text-align: center; font-size: 0.75rem; font-weight: 700; color: #64748b; text-transform: uppercase;">Coupon Claims</th>
                    <th style="padding: 12px 14px; text-align: right; font-size: 0.75rem; font-weight: 700; color: #64748b; text-transform: uppercase;">Action</th>
                </tr>
            </thead>
            <tbody>
                @forelse($topVideos as $video)
                <tr style="border-bottom: 1px solid var(--color-drawer-divider, #e2e8f0); transition: background 0.2s;" onmouseover="this.style.background='rgba(59, 130, 246, 0.03)'" onmouseout="this.style.background='transparent'">
                    <td style="padding: 12px 14px; vertical-align: middle;">
                        <div style="display: flex; align-items: center; gap: 12px;">
                            <div style="position: relative; width: 44px; height: 58px; border-radius: 8px; background: #0f172a; overflow: hidden; flex-shrink: 0; display: flex; align-items: center; justify-content: center; color: #fff; box-shadow: 0 2px 8px rgba(0,0,0,0.15);">
                                @if($video->thumbnail_url)
                                <img src="{{ $video->thumbnail_url }}" style="width: 100%; height: 100%; object-fit: cover;" onerror="this.style.display='none'">
                                @else
                                <i class="fa-solid fa-play" style="font-size: 0.9rem; opacity: 0.7;"></i>
                                @endif
                            </div>
                            <div style="min-width: 0;">
                                <div style="font-weight: 700; font-size: 0.88rem; color: var(--color-drawer-text, #0f172a); white-space: nowrap; overflow: hidden; text-overflow: ellipsis; max-width: 220px;" title="{{ $video->caption ?: ($video->item_reference ?: 'Untitled Video') }}">
                                    {{ $video->caption ?: ($video->item_reference ?: 'Untitled Video') }}
                                </div>
                                <div style="font-size: 0.75rem; color: #64748b; display: flex; align-items: center; gap: 6px; margin-top: 2px;">
                                    @if($video->brand)
                                    <span class="badge" style="background: rgba(59, 130, 246, 0.1); color: #2563eb; padding: 2px 6px; border-radius: 4px; font-size: 0.7rem; font-weight: 600;">
                                        {{ $video->brand->name }}
                                    </span>
                                    @endif
                                    @if($isAdmin && $video->seller)
                                    <span><i class="fa-solid fa-user-tag" style="font-size: 0.65rem;"></i> {{ $video->seller->name }}</span>
                                    @endif
                                </div>
                            </div>
                        </div>
                    </td>
                    <td class="hide-mobile" style="padding: 12px 14px; text-align: center; vertical-align: middle;">
                        <span style="font-weight: 700; font-size: 0.9rem; color: #0f172a;">
                            <i class="fa-solid fa-eye" style="color: #3b82f6; margin-right: 4px; font-size: 0.8rem;"></i>
                            {{ number_format($video->views ?? 0) }}
                        </span>
                    </td>
                    <td class="hide-mobile" style="padding: 12px 14px; text-align: center; vertical-align: middle;">
                        <span style="font-weight: 700; font-size: 0.9rem; color: #0f172a;">
                            <i class="fa-solid fa-user-check" style="color: #10b981; margin-right: 4px; font-size: 0.8rem;"></i>
                            {{ number_format($video->unique_views ?? round(($video->views ?? 0) * 0.75)) }}
                        </span>
                    </td>
                    <td class="hide-mobile" style="padding: 12px 14px; text-align: center; vertical-align: middle;">
                        <span style="font-weight: 700; font-size: 0.9rem; color: #0f172a;">
                            <i class="fa-solid fa-arrow-pointer" style="color: #8b5cf6; margin-right: 4px; font-size: 0.8rem;"></i>
                            {{ number_format($video->link_clicks ?? $video->clicks ?? 0) }}
                        </span>
                    </td>
                    <td class="hide-mobile" style="padding: 12px 14px; text-align: center; vertical-align: middle;">
                        <span style="font-weight: 700; font-size: 0.9rem; color: #0f172a;">
                            <i class="fa-solid fa-bookmark" style="color: #f59e0b; margin-right: 4px; font-size: 0.8rem;"></i>
                            {{ number_format($video->saves ?? 0) }}
                        </span>
                    </td>
                    <td class="hide-mobile" style="padding: 12px 14px; text-align: center; vertical-align: middle;">
                        <span style="font-weight: 700; font-size: 0.9rem; color: #0f172a;">
                            <i class="fa-solid fa-heart" style="color: #ef4444; margin-right: 4px; font-size: 0.8rem;"></i>
                            {{ number_format($video->likes ?? 0) }}
                        </span>
                    </td>
                    <td class="hide-mobile" style="padding: 12px 14px; text-align: center; vertical-align: middle;">
                        <span style="font-weight: 700; font-size: 0.9rem; color: #0f172a;">
                            <i class="fa-solid fa-ticket" style="color: #ec4899; margin-right: 4px; font-size: 0.8rem;"></i>
                            {{ number_format($video->shnoupon_claims_count ?? 0) }}
                        </span>
                    </td>
                    <td style="padding: 12px 14px; text-align: right; vertical-align: middle;">
                        <a href="{{ route('seller.video.analytics', $video->id) }}" class="btn btn-sm btn-outline hide-mobile" style="padding: 4px 10px; font-size: 0.75rem; border-radius: 6px;" title="View Detailed Video Analytics">
                            <i class="fa-solid fa-chart-line"></i> Analytics
                        </a>
                        <button class="btn toggle-details d-md-none">
                            <i class="fa fa-plus"></i>
                        </button>
                    </td>
                </tr>
                <tr class="mobile-details-row" style="display: none;">
                    <td colspan="8" style="padding: 0 15px 15px 15px; border-top: none;">
                        <div class="mobile-details-wrapper">
                            <div class="mobile-detail-item">
                                <span class="mobile-detail-label">Total Views</span>
                                <span class="mobile-detail-value">{{ number_format($video->views ?? 0) }}</span>
                            </div>
                            <div class="mobile-detail-item">
                                <span class="mobile-detail-label">Unique Views</span>
                                <span class="mobile-detail-value">{{ number_format($video->unique_views ?? round(($video->views ?? 0) * 0.75)) }}</span>
                            </div>
                            <div class="mobile-detail-item">
                                <span class="mobile-detail-label">Link Clicks</span>
                                <span class="mobile-detail-value">{{ number_format($video->link_clicks ?? $video->clicks ?? 0) }}</span>
                            </div>
                            <div class="mobile-detail-item">
                                <span class="mobile-detail-label">Saves</span>
                                <span class="mobile-detail-value">{{ number_format($video->saves ?? 0) }}</span>
                            </div>
                            <div class="mobile-detail-item">
                                <span class="mobile-detail-label">Likes</span>
                                <span class="mobile-detail-value">{{ number_format($video->likes ?? 0) }}</span>
                            </div>
                            <div class="mobile-detail-item">
                                <span class="mobile-detail-label">Coupon Claims</span>
                                <span class="mobile-detail-value">{{ number_format($video->shnoupon_claims_count ?? 0) }}</span>
                            </div>
                            <div class="mobile-detail-item" style="display: flex; justify-content: flex-end; padding-top: 12px;">
                                <a href="{{ route('seller.video.analytics', $video->id) }}" style="display: inline-flex; align-items: center; justify-content: center; background: #eaf4ff; color: #2b9ef5; padding: 6px 12px; border-radius: 8px; text-decoration: none; font-size: 0.8rem; font-weight: 700;">
                                    <i class="fa-solid fa-chart-line" style="margin-right: 6px;"></i> Analytics
                                </a>
                            </div>
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="8" style="padding: 30px; text-align: center; color: #94a3b8; font-size: 0.9rem;">
                        <i class="fa-solid fa-video-slash" style="display: block; font-size: 2rem; margin-bottom: 8px; opacity: 0.4;"></i>
                        No video performance data available yet.
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

</div>

<!-- Chart.js and ApexCharts scripts -->
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script src="https://cdn.jsdelivr.net/npm/apexcharts"></script>
<script>
    document.addEventListener('DOMContentLoaded', function() {
        // --- Sparklines for Top Stat Cards ---
        const sparklineOptions = {
            chart: {
                type: 'area',
                height: 35,
                sparkline: {
                    enabled: true
                }
            },
            stroke: {
                curve: 'smooth',
                width: 2
            },
            fill: {
                type: 'gradient',
                gradient: {
                    shadeIntensity: 1,
                    opacityFrom: 0.45,
                    opacityTo: 0.0,
                    stops: [0, 90, 100]
                }
            },
            tooltip: {
                fixed: {
                    enabled: false
                },
                x: {
                    show: false
                },
                y: {
                    title: {
                        formatter: function(seriesName) {
                            return ''
                        }
                    }
                },
                marker: {
                    show: false
                }
            }
        };

        // All revenue data from server
        const revenueDataRaw = {!! json_encode(array_values($revenueTrendData)) !!};

        new ApexCharts(document.querySelector("#dash-spark1"), {
            ...sparklineOptions,
            series: [{
                data: revenueDataRaw.length > 0 ? revenueDataRaw : [0, 0, 0, 0, 0]
            }],
            colors: ['#3b82f6']
        }).render();

        new ApexCharts(document.querySelector("#dash-spark2"), {
            ...sparklineOptions,
            series: [{
                data: [15, 10, 25, 20, 45, 30, 40]
            }],
            colors: ['#22c55e']
        }).render();

        new ApexCharts(document.querySelector("#dash-spark3"), {
            ...sparklineOptions,
            series: [{
                data: [5, 25, 15, 35, 20, 40, 50]
            }],
            colors: ['#f59e0b']
        }).render();

        new ApexCharts(document.querySelector("#dash-spark4"), {
            ...sparklineOptions,
            series: [{
                data: [10, 15, 20, 30, 25, 40, 35]
            }],
            colors: ['#a855f7']
        }).render();

        // --- Analytics Overview Chart - ALL periods pre-loaded, no page reload ---
        const chartData = {!! json_encode($chartData) !!};
        const isAdminUser = {{ $isAdmin ? 'true' : 'false' }};

        let activePeriod = 'week';
        let activeTabKey = isAdminUser ? 'revenue' : 'sellers';
        let aoChart = null;

        const tabMeta = {
            revenue: {
                label: 'Revenue',
                prefix: '£'
            },
            orders: {
                label: 'Orders',
                prefix: ''
            },
            customers: {
                label: isAdminUser ? 'Customers' : 'Buyers',
                prefix: ''
            },
            sellers: {
                label: isAdminUser ? 'Sellers' : 'Videos',
                prefix: ''
            },
        };

        function buildAreaOptions(period, tab) {
            const meta = tabMeta[tab] || tabMeta.revenue;
            const dataset = chartData[period] || chartData['week'];
            const data = dataset[tab] || dataset.revenue;
            const labels = dataset.labels;
            const isRev = meta.prefix === '£';

            return {
                chart: {
                    type: 'area',
                    height: 190,
                    toolbar: {
                        show: false
                    },
                    parentHeightOffset: 0,
                    fontFamily: 'Inter, Segoe UI, sans-serif',
                    animations: {
                        enabled: true,
                        easing: 'easeinout',
                        speed: 350
                    }
                },
                series: [{
                    name: meta.label,
                    data: data
                }],
                colors: ['#3b82f6'],
                dataLabels: {
                    enabled: false
                },
                stroke: {
                    curve: 'smooth',
                    width: 2.5
                },
                fill: {
                    type: 'gradient',
                    gradient: {
                        shadeIntensity: 1,
                        opacityFrom: 0.40,
                        opacityTo: 0.00,
                        stops: [0, 100],
                        colorStops: [{
                                offset: 0,
                                color: '#6366f1',
                                opacity: 0.40
                            },
                            {
                                offset: 100,
                                color: '#3b82f6',
                                opacity: 0.00
                            }
                        ]
                    }
                },
                markers: {
                    size: 0,
                    hover: {
                        size: 5,
                        strokeWidth: 2,
                        strokeColors: '#fff',
                        fillColor: '#3b82f6'
                    }
                },
                xaxis: {
                    categories: labels,
                    axisBorder: {
                        show: false
                    },
                    axisTicks: {
                        show: false
                    },
                    labels: {
                        style: {
                            colors: '#94a3b8',
                            fontSize: '0.72rem',
                            fontWeight: 500
                        }
                    }
                },
                yaxis: {
                    labels: {
                        style: {
                            colors: '#94a3b8',
                            fontSize: '0.72rem'
                        },
                        formatter: function(v) {
                            if (isRev) {
                                if (v >= 1000) return '£' + (v / 1000).toFixed(0) + 'K';
                                return '£' + parseFloat(v).toFixed(0);
                            }
                            return Math.round(v);
                        }
                    }
                },
                grid: {
                    borderColor: '#f1f5f9',
                    xaxis: {
                        lines: {
                            show: false
                        }
                    },
                    yaxis: {
                        lines: {
                            show: true
                        }
                    },
                    padding: {
                        left: 6,
                        right: 6,
                        bottom: 0
                    }
                },
                tooltip: {
                    shared: true,
                    intersect: false,
                    custom: function({
                        series,
                        seriesIndex,
                        dataPointIndex
                    }) {
                        const val = series[seriesIndex][dataPointIndex];
                        const lbl = labels[dataPointIndex] || '';
                        const display = isRev ? '£' + Number(val).toLocaleString() : Number(val).toLocaleString();
                        return `<div style="background:#1e293b;color:#fff;padding:10px 14px;border-radius:10px;font-size:0.8rem;box-shadow:0 8px 24px rgba(0,0,0,0.2);">
                            <div style="color:#94a3b8;font-size:0.7rem;margin-bottom:4px;">${lbl}</div>
                            <div style="font-size:1.05rem;font-weight:800;">${display}</div>
                        </div>`;
                    }
                },
                legend: {
                    show: false
                }
            };
        }

        // Render initial chart
        aoChart = new ApexCharts(document.querySelector('#analyticsOverviewChart'), buildAreaOptions('week', activeTabKey));
        aoChart.render();

        // Tab switch - no reload
        window.switchTab = function(el, tab) {
            document.querySelectorAll('.ao-tab').forEach(t => t.classList.remove('active'));
            el.classList.add('active');
            activeTabKey = tab;
            if (activeYearKey) {
                // If a year is selected, update using yearly data
                const dataset = yearlyChartData[activeYearKey];
                if (dataset) {
                    const shortLabels = dataset.labels.map(l => l.split(' ')[0]);
                    aoChart.updateOptions({
                        series: [{
                            name: tabMeta[tab].label,
                            data: dataset[tab] || dataset.revenue
                        }],
                        xaxis: {
                            categories: shortLabels
                        }
                    }, true, false);
                }
            } else {
                aoChart.updateOptions(buildAreaOptions(activePeriod, tab), true, false);
            }
        };

        // Period switch - no reload
        window.switchPeriod = function(period) {
            document.querySelectorAll('.ao-period-btn').forEach(b => b.classList.remove('active'));
            const btn = document.getElementById('btn-' + period);
            if (btn) btn.classList.add('active');
            activePeriod = period;
            activeYearKey = null; // reset year
            // Hide year badge
            const badge = document.getElementById('active-year-badge');
            if (badge) badge.style.display = 'none';
            aoChart.updateOptions(buildAreaOptions(period, activeTabKey), true, false);
        };

        // Year dropdown toggle
        window.toggleYearDropdown = function(event) {
            event.stopPropagation();
            const dd = document.getElementById('year-dropdown');
            dd.style.display = dd.style.display === 'block' ? 'none' : 'block';
        };
        document.addEventListener('click', function() {
            const dd = document.getElementById('year-dropdown');
            if (dd) dd.style.display = 'none';
        });

        // Year switch
        const yearlyChartData = {!! json_encode($yearlyChartData) !!};
        const currentYear = {{ $currentYear }};
        let activeYearKey = null;

        window.switchYear = function(yr) {
            document.getElementById('year-dropdown').style.display = 'none';
            // Mark the year button as active
            document.querySelectorAll('.ao-period-btn').forEach(b => b.classList.remove('active'));
            document.getElementById('btn-year').classList.add('active');
            // Mark active year option
            document.querySelectorAll('.ao-year-opt').forEach(b => {
                b.classList.toggle('active-year', parseInt(b.textContent.trim()) === yr);
            });
            activeYearKey = yr;
            activePeriod = 'year_custom';

            // Show year badge in title
            const badge = document.getElementById('active-year-badge');
            if (badge) {
                badge.textContent = yr;
                badge.style.display = 'inline-block';
            }

            const dataset = yearlyChartData[yr];
            if (!dataset) return;

            // Strip year from labels — show only month name (e.g. "Jan" not "Jan 2025")
            const shortLabels = dataset.labels.map(l => l.split(' ')[0]);

            aoChart.updateOptions({
                series: [{
                    name: tabMeta[activeTabKey].label,
                    data: dataset[activeTabKey] || dataset.revenue
                }],
                xaxis: {
                    categories: shortLabels
                }
            }, true, false);
        };

        // 2. Category distribution Chart
        const categoryDatasets = {!! isset($categoryDatasets) ? json_encode($categoryDatasets) : '{}' !!};
        let catLabels  = {!! json_encode($categoryLabels) !!};
        let catValues  = {!! json_encode($categoryValues) !!}.map(Number);
        let othersList = {!! isset($othersData) && $othersData->count() > 0 ? json_encode($othersData->values()->toArray()) : '[]' !!};
        const catColors = ['#0ea5e9', '#10b981', '#f59e0b', '#8b5cf6', '#ec4899', '#94a3b8'];

        const catCanvas = document.getElementById('categoryDashboardChart');
        if (catCanvas) {
            let visibleTotal = catValues.reduce((a, b) => a + b, 0);

            // Center elements
            const centerVal = document.getElementById('cat-center-value');
            const centerLabel = document.getElementById('cat-center-label');

            const updateCenter = () => {
                if (centerVal) centerVal.textContent = visibleTotal;
                if (centerLabel) {
                    centerLabel.textContent = 'Total';
                    centerLabel.style.color = '#94a3b8';
                }
            };
            updateCenter();

            const ctxCategory = catCanvas.getContext('2d');
            const catChart = new Chart(ctxCategory, {
                type: 'doughnut',
                data: {
                    labels: catLabels,
                    datasets: [{
                        data: catValues,
                        backgroundColor: catColors,
                        borderWidth: 0,
                        borderColor: '#ffffff',
                        hoverOffset: 8
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: true,
                    cutout: '58%',
                    plugins: {
                        legend: {
                            display: false
                        },
                        tooltip: {
                            callbacks: {
                                label: function(context) {
                                    const pct = visibleTotal > 0 ? ((context.parsed / visibleTotal) * 100).toFixed(1) : '0.0';
                                    return ` ${context.label}: ${context.parsed} (${pct}%)`;
                                }
                            }
                        }
                    }
                }
            });

            // Build custom right-side legend
            const legendEl = document.getElementById('cat-custom-legend');
            if (legendEl) {
                const renderLegend = () => {
                    const originalTotal = catValues.reduce((a, b) => a + b, 0);

                    legendEl.innerHTML = catLabels.map((label, i) => {
                        const val = catValues[i];
                        const isHidden = !catChart.getDataVisibility(i);
                        const pct = originalTotal > 0 ? ((val / originalTotal) * 100).toFixed(1) : '0.0';
                        const col = catColors[i] || '#94a3b8';
                        const shortLabel = label.length > 18 ? label.substring(0, 17) + '…' : label;

                        let extraHtml = '';
                        let toggleIcon = '';
                        if (label.startsWith('Others (') && othersList.length > 0) {
                            toggleIcon = `<i class="fa-solid fa-chevron-down" style="font-size:0.6rem; color:#94a3b8; margin-left:4px;"></i>`;
                            let listItems = othersList.map(item => `
                                <div style="display:flex; justify-content:space-between; padding:5px 0; border-bottom:1px solid #f8fafc; font-size:0.75rem;">
                                    <span style="color:#64748b; font-weight:500; overflow:hidden; text-overflow:ellipsis; white-space:nowrap; padding-right:12px;" title="${item.name}">${item.name}</span>
                                    <span style="color:#0f172a; font-weight:700;">${item.count}</span>
                                </div>
                            `).join('');
                            extraHtml = `<div class="others-hover-dropdown"><div class="others-hover-dropdown-scroll">${listItems}</div></div>`;
                        }

                        return `<div class="cat-legend-wrapper">
                            <div class="cat-legend-row" data-idx="${i}" style="display:flex; align-items:center; justify-content:space-between; padding:5px 0; border-bottom:1px solid #f1f5f9; cursor:pointer; transition:all 0.2s; ${isHidden ? 'opacity:0.4;' : ''}">
                                <div style="display:flex; align-items:center; gap:7px; min-width:0; ${isHidden ? 'text-decoration:line-through;' : ''}">
                                    <span style="width:8px; height:8px; border-radius:50%; background:${isHidden ? '#cbd5e1' : col}; flex-shrink:0; display:inline-block;"></span>
                                    <span style="font-size:0.73rem; font-weight:600; color:#334155; overflow:hidden; text-overflow:ellipsis; white-space:nowrap;" title="${label}">${shortLabel}</span>
                                    ${toggleIcon}
                                </div>
                                <div style="display:flex; align-items:center; gap:6px; flex-shrink:0; margin-left:6px;">
                                    <span style="font-size:0.73rem; font-weight:800; color:#0f172a;">${pct}%</span>
                                    <span style="font-size:0.68rem; color:#94a3b8; font-weight:500;">(${val})</span>
                                </div>
                            </div>
                            ${extraHtml}
                        </div>`;
                    }).join('');

                    // Click to toggle visibility
                    legendEl.querySelectorAll('.cat-legend-row').forEach(row => {
                        row.addEventListener('click', function() {
                            const i = parseInt(this.getAttribute('data-idx'));
                            catChart.toggleDataVisibility(i);
                            catChart.update();

                            // Re-calculate center total based on visible slices
                            visibleTotal = 0;
                            catValues.forEach((v, idx) => {
                                if (catChart.getDataVisibility(idx)) visibleTotal += v;
                            });
                            updateCenter();

                            // Re-render legend to show strikethrough/dimming
                            renderLegend();
                        });
                    });
                };

                renderLegend();
            }

            window.setCatFilter = function(filter, event) {
                if (event) {
                    event.preventDefault();
                    event.stopPropagation();
                }
                if (!categoryDatasets || !categoryDatasets[filter]) return;
                
                // update active link styling
                document.querySelectorAll('#catFilterDropdown a').forEach(a => {
                    a.style.fontWeight = 'normal';
                    a.style.background = 'transparent';
                });
                const clickedLink = document.getElementById('cat-filter-link-' + filter);
                if (clickedLink) {
                    clickedLink.style.fontWeight = '700';
                    clickedLink.style.background = 'var(--color-workspace-bg)';
                }
                document.getElementById('catFilterDropdown').style.display = 'none';

                const data = categoryDatasets[filter];
                catLabels = data.labels;
                catValues = data.values.map(Number);
                othersList = data.others || [];

                // update chart
                catChart.data.labels = catLabels;
                catChart.data.datasets[0].data = catValues;
                
                // reset visibility
                catChart.data.datasets[0].data.forEach((_, i) => {
                    if (catChart.getDataVisibility(i) === false) {
                        catChart.toggleDataVisibility(i);
                    }
                });
                
                catChart.update();
                
                // re-calculate center
                visibleTotal = catValues.reduce((a, b) => a + b, 0);
                updateCenter();
                
                // re-render legend
                if (legendEl) {
                    renderLegend();
                }
            };
        }

        // Range selector code removed to prevent JS error
        // document.getElementById('revenueRangeSelector').addEventListener...

        // Toggle Category 3-dot dropdown
        window.toggleCatDropdown = function(event) {
            event.stopPropagation();
            var dropdown = document.getElementById('catFilterDropdown');
            dropdown.style.display = (dropdown.style.display === 'none' || dropdown.style.display === '') ? 'block' : 'none';
        };

        // Close dropdown when clicking outside
        window.addEventListener('click', function(e) {
            var dropdown = document.getElementById('catFilterDropdown');
            var btn = document.getElementById('catFilterBtn');
            if (dropdown && btn && !btn.contains(e.target) && !dropdown.contains(e.target)) {
                dropdown.style.display = 'none';
            }
        });

        // Number Count-up Animation
        document.querySelectorAll('.premium-stat-value').forEach(el => {
            let rawText = el.textContent.trim();
            let prefix = rawText.startsWith('£') ? '£' : '';
            let val = parseFloat(rawText.replace(/[^0-9.]/g, ''));
            if (isNaN(val) || val === 0) return;

            let isFloat = rawText.includes('.');
            let start = 0,
                end = val,
                duration = 1200,
                startTime = null;
            el.textContent = prefix + '0' + (isFloat ? '.00' : '');

            function animate(currentTime) {
                if (!startTime) startTime = currentTime;
                let progress = Math.min((currentTime - startTime) / duration, 1);
                let easeProgress = 1 - Math.pow(1 - progress, 4); // easeOutQuart
                let currentVal = start + (end - start) * easeProgress;

                let formatted = isFloat ?
                    currentVal.toLocaleString(undefined, {
                        minimumFractionDigits: 2,
                        maximumFractionDigits: 2
                    }) :
                    Math.round(currentVal).toLocaleString();

                el.textContent = prefix + formatted;
                if (progress < 1) requestAnimationFrame(animate);
                else el.textContent = rawText;
            }
            requestAnimationFrame(animate);
        });
        // Initialize toggle details handler for Trending Videos table
        const toggleBtns = document.querySelectorAll('.toggle-details');
        toggleBtns.forEach(btn => {
            btn.addEventListener('click', function(e) {
                e.preventDefault();
                const tr = this.closest('tr');
                const detailsRow = tr.nextElementSibling;
                
                if (detailsRow && detailsRow.classList.contains('mobile-details-row')) {
                    if (detailsRow.style.display === 'none') {
                        detailsRow.style.display = 'table-row';
                        this.classList.add('expanded');
                        this.querySelector('i').classList.replace('fa-plus', 'fa-minus');
                    } else {
                        detailsRow.style.display = 'none';
                        this.classList.remove('expanded');
                        this.querySelector('i').classList.replace('fa-minus', 'fa-plus');
                    }
                }
            });
        });
    });
</script>
@endsection