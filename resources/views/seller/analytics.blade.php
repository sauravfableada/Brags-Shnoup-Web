@extends('layouts.app')

@section('content')
<!-- Include ApexCharts for the beautiful curved charts -->
<script src="https://cdn.jsdelivr.net/npm/apexcharts"></script>

<style>
/* Hide Scrollbars */
::-webkit-scrollbar { display: none !important; width: 0 !important; height: 0 !important; }
html, body { -ms-overflow-style: none !important; scrollbar-width: none !important; }

/* Premium Grid */
.m-grid-5 {
    display: grid;
    grid-template-columns: repeat(5, minmax(0, 1fr));
    gap: 12px; 
    margin-bottom: 12px;
}
.m-grid-4 {
    display: grid;
    grid-template-columns: repeat(4, minmax(0, 1fr));
    gap: 12px; 
    margin-bottom: 12px;
}
.m-grid-2 {
    display: grid;
    grid-template-columns: repeat(2, minmax(0, 1fr));
    gap: 12px;
    margin-bottom: 12px;
}
@media (max-width: 1200px) { .m-grid-5 { grid-template-columns: repeat(3, minmax(0, 1fr)); } .m-grid-4 { grid-template-columns: repeat(2, minmax(0, 1fr)); } }
@media (max-width: 992px) { .m-grid-5 { grid-template-columns: repeat(2, minmax(0, 1fr)); } .m-grid-4 { grid-template-columns: repeat(2, minmax(0, 1fr)); } .m-grid-2 { grid-template-columns: 1fr; } }
@media (max-width: 767px) { 
    .m-grid-5 { grid-template-columns: 1fr; } 
    .m-grid-4 { grid-template-columns: 1fr; } 
    .m-grid-2 { grid-template-columns: 1fr; } 
    .filter-card { flex-direction: column; align-items: stretch; } 
    #customDateGroup { flex-direction: column; align-items: stretch; }
    .page-header { flex-direction: column; align-items: flex-start; gap: 10px; }
    .ao-tab-row { flex-wrap: wrap; }
    .ao-tab { flex: 1 1 auto; text-align: center; }
}

/* Premium Stat Cards (copied from dashboard) */
.premium-stat-card {
    background: #ffffff; border-radius: 12px; padding: 12px 14px; position: relative; overflow: hidden;
    box-shadow: 0 2px 12px rgba(0,0,0,0.04); border: 1px solid rgba(226, 232, 240, 0.8);
    display: flex; flex-direction: column; transition: transform 0.25s ease, box-shadow 0.25s ease;
}
.premium-stat-card:hover { transform: translateY(-3px); box-shadow: 0 8px 20px rgba(0,0,0,0.07); }
.premium-stat-card::before {
    content: ''; position: absolute; top: -16px; right: -16px; width: 70px; height: 70px;
    border-radius: 50%; background: radial-gradient(circle, var(--orb-color) 0%, transparent 70%);
    opacity: 0.1; z-index: 0; pointer-events: none;
}
.premium-stat-content { position: relative; z-index: 1; }
.premium-stat-top { display: flex; justify-content: space-between; align-items: center; margin-bottom: 4px; }
.premium-stat-icon {
    width: 30px; height: 30px; border-radius: 8px; display: flex; align-items: center; justify-content: center;
    font-size: 0.9rem; color: #fff; box-shadow: 0 3px 8px var(--shadow-color);
    background: linear-gradient(135deg, var(--color-start), var(--color-end)); flex-shrink: 0;
}
.premium-stat-title { font-size: 0.68rem; font-weight: 700; color: #64748b; text-transform: uppercase; letter-spacing: 0.4px; }
.premium-stat-value { font-size: 1.25rem; font-weight: 800; color: #0f172a; letter-spacing: -0.5px; line-height: 1.2; margin-bottom: 4px; }

/* Filter Card */
.filter-card {
    background: #fff; border-radius: 12px; padding: 12px 16px;
    box-shadow: 0 2px 12px rgba(0,0,0,0.04); border: 1px solid rgba(226, 232, 240, 0.8);
    display: flex; align-items: center; justify-content: space-between; flex-wrap: wrap; gap: 12px;
    margin-bottom: 16px;
}
.form-select, .form-control { border: 1px solid #e2e8f0; border-radius: 8px; padding: 6px 12px; font-size: 0.85rem; font-weight: 600; color: #475569; outline: none; }
.form-select:focus, .form-control:focus { border-color: #3b82f6; }
.btn-apply { background: #3b82f6; color: white; border: none; padding: 6px 16px; border-radius: 8px; cursor: pointer; font-size: 0.85rem; font-weight: 600; }
.btn-apply:hover { background: #2563eb; }

/* Analytics Overview Chart Card */
.analytics-overview-card {
    background: #fff; border-radius: 16px; border: 1px solid #e8edf2;
    box-shadow: 0 2px 20px rgba(0,0,0,0.04), 0 1px 4px rgba(0,0,0,0.02);
    padding: 16px 20px 0 20px; margin-bottom: 20px; overflow: hidden;
}
.ao-top-row { display: flex; justify-content: space-between; align-items: center; margin-bottom: 12px; }
.ao-title { font-size: 0.95rem; font-weight: 800; color: #0f172a; letter-spacing: -0.2px; }
.ao-tab-row { display: flex; gap: 0; border-bottom: 2px solid #f1f5f9; margin-bottom: 0; }
.ao-tab {
    padding: 6px 14px; font-size: 0.8rem; font-weight: 600; color: #94a3b8; cursor: pointer;
    border-bottom: 2px solid transparent; margin-bottom: -2px; transition: all 0.2s; background: none; border: none;
}
.ao-tab.active { color: #3b82f6; border-bottom: 2px solid #3b82f6; }
.ao-tab:hover:not(.active) { color: #475569; }

/* Table styling */
.glass-card { background: #fff; border-radius: 16px; border: 1px solid #e8edf2; box-shadow: 0 2px 20px rgba(0,0,0,0.04); padding: 16px 20px; }
.table-custom { width: 100%; border-collapse: collapse; }
.table-custom th, .table-custom td { padding: 10px 12px; text-align: left; border-bottom: 1px solid #f1f5f9; font-size: 0.85rem; }
.table-custom th { font-weight: 700; color: #64748b; text-transform: uppercase; letter-spacing: 0.5px; font-size: 0.7rem; }
.table-custom tr:last-child td { border-bottom: none; }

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
    margin-top: 8px;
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

<!-- Date Filter -->
<div class="filter-card">
    <div style="display: flex; align-items: center; gap: 8px; flex-wrap: wrap;">
        <i class="fa-solid fa-calendar" style="color: #64748b;"></i>
        <span style="font-weight: 700; font-size: 0.85rem; color: #334155; white-space: nowrap;">Date Range:</span>
        <select class="form-select" id="dateFilter" onchange="toggleCustomDates()" style="flex: 1; min-width: 120px;">
            <option value="today">Today</option>
            <option value="yesterday">Yesterday</option>
            <option value="last_7_days">Last 7 Days</option>
            <option value="last_30_days">Last 30 Days</option>
            <option value="this_month">This Month</option>
            <option value="last_month">Last Month</option>
            <option value="ytd">Year to Date</option>
            <option value="custom">Custom Range</option>
            <option value="all_time" selected>All Time</option>
        </select>
    </div>
    <div id="customDateGroup" style="display: none; align-items: center; gap: 8px;">
        <input type="date" id="startDate" class="form-control">
        <span style="font-size: 0.8rem; color: #64748b; font-weight: 600;">to</span>
        <input type="date" id="endDate" class="form-control">
        <button class="btn-apply" onclick="fetchAnalytics()">Apply</button>
    </div>
</div>

<!-- Primary KPIs (Views, Clicks, Likes, Saves) -->
<div class="m-grid-4">
    <!-- Views -->
    <div class="premium-stat-card" style="background: #f8fafc; border-color: #cbd5e1; --orb-color: #3b82f6; --shadow-color: rgba(59, 130, 246, 0.4); --color-start: #60a5fa; --color-end: #2563eb;">
        <div class="premium-stat-content">
            <div class="premium-stat-top">
                <div class="premium-stat-title">Total Views</div>
                <div class="premium-stat-icon"><i class="fa-solid fa-eye"></i></div>
            </div>
            <div class="premium-stat-value" id="kpi-views">0</div>
        </div>
    </div>
    <!-- Clicks -->
    <div class="premium-stat-card" style="background: #fcf8ff; border-color: #e9d5ff; --orb-color: #a855f7; --shadow-color: rgba(168, 85, 247, 0.4); --color-start: #c084fc; --color-end: #9333ea;">
        <div class="premium-stat-content">
            <div class="premium-stat-top">
                <div class="premium-stat-title">Website/Link Clicks</div>
                <div class="premium-stat-icon"><i class="fa-solid fa-link"></i></div>
            </div>
            <div class="premium-stat-value" id="kpi-clicks">0</div>
        </div>
    </div>
    <!-- Likes -->
    <div class="premium-stat-card" style="background: #fff1f2; border-color: #fecdd3; --orb-color: #f43f5e; --shadow-color: rgba(244, 63, 94, 0.4); --color-start: #fb7185; --color-end: #e11d48;">
        <div class="premium-stat-content">
            <div class="premium-stat-top">
                <div class="premium-stat-title">Likes</div>
                <div class="premium-stat-icon"><i class="fa-solid fa-heart"></i></div>
            </div>
            <div class="premium-stat-value" id="kpi-likes">0</div>
        </div>
    </div>
    <!-- Saves -->
    <div class="premium-stat-card" style="background: #f8fdfa; border-color: #bbf7d0; --orb-color: #22c55e; --shadow-color: rgba(34, 197, 94, 0.4); --color-start: #4ade80; --color-end: #16a34a;">
        <div class="premium-stat-content">
            <div class="premium-stat-top">
                <div class="premium-stat-title">Saves / Wishlists</div>
                <div class="premium-stat-icon"><i class="fa-solid fa-bookmark"></i></div>
            </div>
            <div class="premium-stat-value" id="kpi-saves">0</div>
        </div>
    </div>
</div>

<!-- Secondary KPIs -->
<div class="m-grid-5" style="margin-bottom: 24px;">
    <!-- Unique Views -->
    <div class="premium-stat-card" style="background: #fff; --orb-color: #64748b; --shadow-color: rgba(100, 116, 139, 0.4); --color-start: #94a3b8; --color-end: #475569;">
        <div class="premium-stat-content">
            <div class="premium-stat-top">
                <div class="premium-stat-title">Unique Views</div>
                <div class="premium-stat-icon"><i class="fa-solid fa-user-check"></i></div>
            </div>
            <div class="premium-stat-value" id="kpi-unique" style="font-size: 1.1rem;">0</div>
        </div>
    </div>
    <!-- Profile -->
    <div class="premium-stat-card" style="background: #fff; --orb-color: #64748b; --shadow-color: rgba(100, 116, 139, 0.4); --color-start: #94a3b8; --color-end: #475569;">
        <div class="premium-stat-content">
            <div class="premium-stat-top">
                <div class="premium-stat-title">Profile Visits</div>
                <div class="premium-stat-icon"><i class="fa-solid fa-store"></i></div>
            </div>
            <div class="premium-stat-value" id="kpi-profile" style="font-size: 1.1rem;">0</div>
        </div>
    </div>
    <!-- Shares -->
    <div class="premium-stat-card" style="background: #fff; --orb-color: #f59e0b; --shadow-color: rgba(245, 158, 11, 0.4); --color-start: #fbbf24; --color-end: #d97706;">
        <div class="premium-stat-content">
            <div class="premium-stat-top">
                <div class="premium-stat-title">Shares</div>
                <div class="premium-stat-icon"><i class="fa-solid fa-share-nodes"></i></div>
            </div>
            <div class="premium-stat-value" id="kpi-shares" style="font-size: 1.1rem;">0</div>
        </div>
    </div>
    <!-- Comments -->
    <div class="premium-stat-card" style="background: #fff; --orb-color: #f59e0b; --shadow-color: rgba(245, 158, 11, 0.4); --color-start: #fbbf24; --color-end: #d97706;">
        <div class="premium-stat-content">
            <div class="premium-stat-top">
                <div class="premium-stat-title">Comments</div>
                <div class="premium-stat-icon"><i class="fa-solid fa-comment"></i></div>
            </div>
            <div class="premium-stat-value" id="kpi-comments" style="font-size: 1.1rem;">0</div>
        </div>
    </div>
    <!-- SHNOUPON Redemptions -->
    <div class="premium-stat-card" style="background: #fff; --orb-color: #f59e0b; --shadow-color: rgba(245, 158, 11, 0.4); --color-start: #fbbf24; --color-end: #d97706;">
        <div class="premium-stat-content">
            <div class="premium-stat-top">
                <div class="premium-stat-title">SHNOUPON Redemptions</div>
                <div class="premium-stat-icon"><i class="fa-solid fa-ticket"></i></div>
            </div>
            <div class="premium-stat-value" id="kpi-claims" style="font-size: 1.1rem;">0</div>
        </div>
    </div>
</div>

<!-- Main Chart & Breakdowns -->
<div class="m-grid-2">
    <!-- Chart -->
    <div class="analytics-overview-card" style="margin-bottom: 0;">
        <div class="ao-top-row">
            <div class="ao-title">Analytics Overview</div>
        </div>
        <div class="ao-tab-row">
            <button class="ao-tab active" onclick="switchChartTab(this, 'views')">Views</button>
            <button class="ao-tab" onclick="switchChartTab(this, 'clicks')">Clicks</button>
            <button class="ao-tab" onclick="switchChartTab(this, 'likes')">Likes</button>
        </div>
        <div id="apexOverviewChart" style="margin-top: 10px;"></div>
    </div>
    
    <div style="display: flex; flex-direction: column; gap: 12px;">
        <!-- Boost Campaigns -->
        <div class="glass-card">
            <div class="ao-top-row" style="margin-bottom: 12px;">
                <div class="ao-title" style="color: #3b82f6;"><i class="fa-solid fa-rocket"></i> Boost Campaigns</div>
            </div>
            <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(100px, 1fr)); gap: 10px;">
                <div style="border-left: 2px solid #3b82f6; padding-left: 10px;">
                    <div style="font-size: 0.7rem; font-weight: 700; color: #64748b; text-transform: uppercase;">Views</div>
                    <div style="font-size: 1.1rem; font-weight: 800; color: #0f172a;" id="camp-views">0</div>
                </div>
                <div style="border-left: 2px solid #a855f7; padding-left: 10px;">
                    <div style="font-size: 0.7rem; font-weight: 700; color: #64748b; text-transform: uppercase;">Clicks</div>
                    <div style="font-size: 1.1rem; font-weight: 800; color: #0f172a;" id="camp-clicks">0</div>
                </div>
                <div style="border-left: 2px solid #f59e0b; padding-left: 10px;">
                    <div style="font-size: 0.7rem; font-weight: 700; color: #64748b; text-transform: uppercase;">CTR</div>
                    <div style="font-size: 1.1rem; font-weight: 800; color: #0f172a;" id="camp-ctr">0%</div>
                </div>
                <div style="border-left: 2px solid #10b981; padding-left: 10px;">
                    <div style="font-size: 0.7rem; font-weight: 700; color: #64748b; text-transform: uppercase;">Spend</div>
                    <div style="font-size: 1.1rem; font-weight: 800; color: #0f172a;" id="camp-spend">£0.00</div>
                </div>
            </div>
        </div>

        <!-- Links Breakdown -->
        <div class="glass-card" style="flex: 1; overflow: hidden; display: flex; flex-direction: column;">
            <div class="ao-top-row" style="margin-bottom: 12px;">
                <div class="ao-title"><i class="fa-solid fa-link" style="color: #64748b;"></i> Link Breakdown</div>
            </div>
            <div style="overflow-y: auto; max-height: 180px;">
                <table class="table-custom">
                    <thead>
                        <tr>
                            <th>URL</th>
                            <th style="text-align: right;">Clicks</th>
                        </tr>
                    </thead>
                    <tbody id="links-tbody">
                        <tr><td colspan="2" style="text-align: center; color: #94a3b8; font-size: 0.8rem;">No data</td></tr>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<!-- Video Performance Table -->
    <div class="glass-card" style="margin-top: 24px; padding: 20px;">
        <div class="ao-top-row" style="margin-bottom: 16px;">
            <div class="ao-title"><i class="fa-solid fa-video" style="color: #64748b;"></i> Video Performance</div>
        </div>
        <div style="overflow-x: auto;">
            <table class="table-custom" id="videoPerformanceTable" style="width: 100%;">
                <thead>
                    <tr>
                        <th style="width: 60px;">Video</th>
                        <th>Title</th>
                        <th class="hide-mobile" style="text-align: right;">Views</th>
                        <th class="hide-mobile" style="text-align: right;">Likes</th>
                        <th class="hide-mobile" style="text-align: right;">Clicks</th>
                        <th style="text-align: right;">Action</th>
                    </tr>
                </thead>
                <tbody id="videos-tbody">
                    <tr><td colspan="6" style="text-align: center; color: #94a3b8;">Loading...</td></tr>
                </tbody>
            </table>
        </div>
    </div>

<!-- Viewer Breakdown Modal -->
<div id="viewerModal" class="modal-backdrop" style="display: none; position: fixed; top: 0; left: 0; width: 100%; height: 100%; background: rgba(0,0,0,0.5); z-index: 1000; justify-content: center; align-items: center;">
    <div class="glass-card" style="background: white; width: 90%; max-width: 500px; max-height: 80vh; display: flex; flex-direction: column; position: relative;">
        <button onclick="closeViewerModal()" style="position: absolute; right: 15px; top: 15px; border: none; background: none; font-size: 1.2rem; cursor: pointer; color: #64748b;"><i class="fa-solid fa-times"></i></button>
        <div class="ao-title" id="viewerModalTitle" style="margin-bottom: 16px; padding-right: 20px;">User-Wise Viewer Breakdown</div>
        <div id="viewerModalLoader" style="display: none; text-align: center; padding: 20px; color: #64748b;"><i class="fa-solid fa-spinner fa-spin"></i> Loading data...</div>
        <div style="overflow-y: auto; flex: 1;">
            <table class="table-custom" style="width: 100%;">
                <thead>
                    <tr>
                        <th>User</th>
                        <th style="text-align: right;">Views</th>
                    </tr>
                </thead>
                <tbody id="viewer-tbody">
                    <!-- Populated by JS -->
                </tbody>
            </table>
        </div>
    </div>
</div>

@endsection

@section('scripts')
<!-- DataTables CSS & JS -->
<link rel="stylesheet" href="https://cdn.datatables.net/1.13.6/css/dataTables.bootstrap4.min.css">
<style>
    .dataTables_wrapper .top { display: flex; justify-content: flex-end; margin-bottom: 12px; }
    .dataTables_wrapper .bottom { display: flex; justify-content: flex-end; margin-top: 12px; }
    .dataTables_paginate .paginate_button { padding: 4px 10px; margin: 0 4px; border-radius: 6px; border: 1px solid #e2e8f0; cursor: pointer; }
    .dataTables_paginate .paginate_button.current { background: #3b82f6; color: white !important; border-color: #3b82f6; }
</style>
<script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/1.13.6/js/dataTables.bootstrap4.min.js"></script>

<script>
    let apexChart;
    let rawChartData = { labels: [], views: [], clicks: [], likes: [] };
    let currentTab = 'views';

    function toggleCustomDates() {
        const filter = document.getElementById('dateFilter').value;
        const customGroup = document.getElementById('customDateGroup');
        if (filter === 'custom') {
            customGroup.style.display = 'flex';
        } else {
            customGroup.style.display = 'none';
            fetchAnalytics();
        }
    }

    function formatNumber(num) {
        return new Intl.NumberFormat().format(num);
    }

    function switchChartTab(btn, tabName) {
        document.querySelectorAll('.ao-tab').forEach(b => b.classList.remove('active'));
        btn.classList.add('active');
        currentTab = tabName;
        renderApexChart();
    }

    function renderApexChart() {
        if (!rawChartData.labels || rawChartData.labels.length === 0) return;
        
        let seriesData = [];
        let color = '#3b82f6';
        
        if (currentTab === 'views') {
            seriesData = rawChartData.views;
            color = '#3b82f6';
        } else if (currentTab === 'clicks') {
            seriesData = rawChartData.clicks;
            color = '#a855f7';
        } else if (currentTab === 'likes') {
            seriesData = rawChartData.likes;
            color = '#f43f5e';
        }

        const options = {
            series: [{ name: currentTab.charAt(0).toUpperCase() + currentTab.slice(1), data: seriesData }],
            chart: { type: 'area', height: 280, toolbar: { show: false }, zoom: { enabled: false }, fontFamily: 'Inter, sans-serif' },
            colors: [color],
            fill: {
                type: 'gradient',
                gradient: { shadeIntensity: 1, opacityFrom: 0.4, opacityTo: 0.0, stops: [0, 90, 100] }
            },
            dataLabels: { enabled: false },
            stroke: { curve: 'smooth', width: 3 },
            xaxis: {
                categories: rawChartData.labels,
                axisBorder: { show: false }, axisTicks: { show: false },
                labels: { style: { colors: '#94a3b8', fontSize: '11px', fontWeight: 600 } }
            },
            yaxis: {
                labels: { style: { colors: '#94a3b8', fontSize: '11px', fontWeight: 600 }, formatter: (value) => { return Math.round(value); } },
                min: 0,
                forceNiceScale: true
            },
            grid: {
                borderColor: '#f1f5f9', strokeDashArray: 4,
                yaxis: { lines: { show: true } }, xaxis: { lines: { show: false } },
                padding: { top: 0, right: 0, bottom: 0, left: 10 }
            },
            tooltip: { theme: 'light', y: { formatter: function (val) { return formatNumber(val) } } }
        };

        if (apexChart) {
            apexChart.updateOptions(options);
        } else {
            apexChart = new ApexCharts(document.querySelector("#apexOverviewChart"), options);
            apexChart.render();
        }
    }

    function fetchAnalytics() {
        const filterValue = document.getElementById('dateFilter').value;
        let url = '{{ url("seller/analytics/data") }}?filter=' + filterValue;
        
        if (filterValue === 'custom') {
            const start = document.getElementById('startDate').value;
            const end = document.getElementById('endDate').value;
            if (!start || !end) return alert('Please select both start and end dates.');
            url += '&start_date=' + start + '&end_date=' + end;
        }

        fetch(url, {
            method: 'GET',
            headers: { 'Accept': 'application/json', 'X-Requested-With': 'XMLHttpRequest' }
        })
        .then(res => res.json())
        .then(result => {
            if (result.status === 'success' && result.data) {
                const d = result.data;
                
                // KPIs
                document.getElementById('kpi-views').textContent = formatNumber(d.total_views);
                document.getElementById('kpi-unique').textContent = formatNumber(d.unique_views);
                document.getElementById('kpi-profile').textContent = formatNumber(d.profile_visits);
                document.getElementById('kpi-shares').textContent = formatNumber(d.shares);
                document.getElementById('kpi-likes').textContent = formatNumber(d.likes);
                document.getElementById('kpi-comments').textContent = formatNumber(d.comments);
                document.getElementById('kpi-saves').textContent = formatNumber(d.saves);
                document.getElementById('kpi-clicks').textContent = formatNumber(d.link_clicks);
                document.getElementById('kpi-claims').textContent = formatNumber(d.claims);

                // Campaign
                document.getElementById('camp-views').textContent = formatNumber(d.campaign_views);
                document.getElementById('camp-clicks').textContent = formatNumber(d.campaign_clicks);
                document.getElementById('camp-ctr').textContent = d.campaign_ctr + '%';
                document.getElementById('camp-spend').textContent = '£' + parseFloat(d.campaign_spend).toFixed(2);

                // Links Breakdown
                const tbody = document.getElementById('links-tbody');
                tbody.innerHTML = '';
                if (d.links_breakdown && d.links_breakdown.length > 0) {
                    d.links_breakdown.forEach(link => {
                        const row = document.createElement('tr');
                        row.innerHTML = `
                            <td style="white-space: nowrap; overflow: hidden; text-overflow: ellipsis; max-width: 200px;">
                                <a href="${link.destination_link}" target="_blank" style="color: #3b82f6; text-decoration: none;">${link.destination_link}</a>
                            </td>
                            <td style="text-align: right; font-weight: 700; color: #0f172a;">${formatNumber(link.click_count)}</td>
                        `;
                        tbody.appendChild(row);
                    });
                } else {
                    tbody.innerHTML = '<tr><td colspan="2" style="text-align: center; color: #94a3b8; font-size: 0.8rem;">No link clicks recorded.</td></tr>';
                }

                // Chart Data
                rawChartData = d.chart_data;
                renderApexChart();

                // Video Performance Table
                if (window.jQuery && $.fn.DataTable && $.fn.DataTable.isDataTable('#videoPerformanceTable')) {
                    $('#videoPerformanceTable').DataTable().destroy();
                }

                const videosTbody = document.getElementById('videos-tbody');
                videosTbody.innerHTML = '';
                if (d.videos_list && d.videos_list.length > 0) {
                    d.videos_list.forEach(video => {
                        const tr = document.createElement('tr');
                        const thumb = video.thumbnail_url ? `<img src="${video.thumbnail_url}" style="width: 40px; height: 40px; border-radius: 8px; object-fit: cover;">` : `<div style="width:40px; height:40px; background:#e2e8f0; border-radius:8px;"></div>`;
                        const statusColor = video.status === 'publish' ? '#22c55e' : '#f59e0b';
                        const safeTitle = video.title.replace(/'/g, "\\'").replace(/"/g, "&quot;");
                        tr.innerHTML = `
                            <td>${thumb}</td>
                            <td>
                                <div style="font-weight: 600; color: #0f172a; font-size: 0.9rem; max-width: 250px; overflow: hidden; text-overflow: ellipsis; white-space: nowrap;">${video.title}</div>
                                <div style="font-size: 0.75rem; color: #94a3b8;">${video.created_at} &bull; <span style="color: ${statusColor}; font-weight: 600;">${video.status.toUpperCase()}</span></div>
                            </td>
                            <td class="hide-mobile" style="text-align: right; font-weight: 600;">${formatNumber(video.views)}</td>
                            <td class="hide-mobile" style="text-align: right; font-weight: 600;">${formatNumber(video.likes)}</td>
                            <td class="hide-mobile" style="text-align: right; font-weight: 600;">${formatNumber(video.link_clicks)}</td>
                            <td style="text-align: right; vertical-align: middle;">
                                <div class="hide-mobile" style="display: inline-block;">
                                    <a href="{{ url('seller/videos') }}/${video.id}/analytics" style="display: inline-block; background: #f1f5f9; border: 1px solid #e2e8f0; border-radius: 6px; color: #3b82f6; padding: 6px 10px; font-size: 0.85rem; font-weight: 600; text-decoration: none; cursor: pointer; transition: all 0.2s;" onmouseover="this.style.background='#e2e8f0'" onmouseout="this.style.background='#f1f5f9'">
                                        <i class="fa-solid fa-eye"></i>
                                    </a>
                                </div>
                                <button class="btn toggle-details d-md-none" style="margin-top: 0;">
                                    <i class="fa fa-plus"></i>
                                </button>
                            </td>
                        `;
                        videosTbody.appendChild(tr);
                    });

                    if (window.jQuery && $.fn.DataTable) {
                        $('#videoPerformanceTable').DataTable({
                            paging: true,
                            searching: true,
                            info: false,
                            ordering: true,
                            pageLength: 10,
                            lengthChange: false,
                            order: [],
                            columnDefs: [
                                { orderable: false, targets: [0, 5] }
                            ],
                            language: {
                                search: "",
                                searchPlaceholder: "Search videos..."
                            },
                            dom: '<"top"f>rt<"bottom"p><"clear">'
                        });
                        $('.dataTables_filter input').css({
                            'border-radius': '8px',
                            'padding': '6px 12px',
                            'border': '1px solid #e2e8f0',
                            'outline': 'none'
                        });
                    }
                } else {
                    videosTbody.innerHTML = '<tr><td colspan="6" style="text-align: center; color: #94a3b8; font-size: 0.8rem;">No videos found.</td></tr>';
                }
            }
        })
        .catch(err => console.error('Error fetching analytics:', err));
    }

    function openViewerModal(videoId, title) {
        document.getElementById('viewerModal').style.display = 'flex';
        document.getElementById('viewerModalTitle').innerText = 'Viewers: ' + title;
        document.getElementById('viewer-tbody').innerHTML = '';
        document.getElementById('viewerModalLoader').style.display = 'block';

        const filterValue = document.getElementById('dateFilter').value;
        const fromDate = document.getElementById('startDate').value;
        const toDate = document.getElementById('endDate').value;
        
        let url = '{{ url("seller/videos") }}/' + videoId + '/stats';
        if (filterValue === 'custom' && fromDate && toDate) {
            url += `?from=${fromDate}&to=${toDate}`;
        }

        fetch(url, { headers: { 'Accept': 'application/json' } })
            .then(res => res.json())
            .then(result => {
                document.getElementById('viewerModalLoader').style.display = 'none';
                const tbody = document.getElementById('viewer-tbody');
                if (result.status === 'success' && result.data && result.data.viewer_breakdown) {
                    const viewers = result.data.viewer_breakdown;
                    if (viewers.length > 0) {
                        viewers.forEach(v => {
                            const tr = document.createElement('tr');
                            const avatarHtml = v.avatar ? `<img src="${v.avatar}" style="width:24px; height:24px; border-radius:50%; margin-right:8px; vertical-align:middle;">` : `<i class="fa-solid fa-user-circle" style="color:#94a3b8; font-size:24px; margin-right:8px; vertical-align:middle;"></i>`;
                            tr.innerHTML = `
                                <td>
                                    <div style="display: flex; align-items: center;">
                                        ${avatarHtml}
                                        <span style="font-weight:500; color:#0f172a;">${v.name}</span>
                                    </div>
                                </td>
                                <td style="text-align: right; font-weight: 600;">${formatNumber(v.view_count)}</td>
                            `;
                            tbody.appendChild(tr);
                        });
                    } else {
                        tbody.innerHTML = '<tr><td colspan="2" style="text-align: center; color: #94a3b8; font-size: 0.8rem;">No viewers in this period.</td></tr>';
                    }
                } else {
                    tbody.innerHTML = '<tr><td colspan="2" style="text-align: center; color: #ef4444; font-size: 0.8rem;">Failed to load viewers.</td></tr>';
                }
            })
            .catch(err => {
                console.error(err);
                document.getElementById('viewerModalLoader').style.display = 'none';
                document.getElementById('viewer-tbody').innerHTML = '<tr><td colspan="2" style="text-align: center; color: #ef4444; font-size: 0.8rem;">Error loading data.</td></tr>';
            });
    }

    function closeViewerModal() {
        document.getElementById('viewerModal').style.display = 'none';
    }

    document.addEventListener('DOMContentLoaded', function() {
        fetchAnalytics();

        // Handle DataTables Mobile Toggle details
        $(document).on('click', '#videoPerformanceTable button.toggle-details', function(e) {
            e.preventDefault();
            var tr = $(this).closest('tr');
            var table = $('#videoPerformanceTable').DataTable();
            var row = table.row(tr);
            var btn = $(this);

            if (row.child.isShown()) {
                row.child.hide();
                tr.removeClass('shown');
                btn.removeClass('expanded');
                btn.find('i').removeClass('fa-minus').addClass('fa-plus');
            } else {
                var views = tr.find('td:eq(2)').text();
                var likes = tr.find('td:eq(3)').text();
                var clicks = tr.find('td:eq(4)').text();
                var actionHref = tr.find('td:eq(5) a').attr('href');
                
                var childHtml = `
                <div class="mobile-details-wrapper">
                    <div class="mobile-detail-item">
                        <span class="mobile-detail-label">Views</span>
                        <span class="mobile-detail-value">${views}</span>
                    </div>
                    <div class="mobile-detail-item">
                        <span class="mobile-detail-label">Likes</span>
                        <span class="mobile-detail-value">${likes}</span>
                    </div>
                    <div class="mobile-detail-item">
                        <span class="mobile-detail-label">Clicks</span>
                        <span class="mobile-detail-value">${clicks}</span>
                    </div>
                    <div class="mobile-detail-item" style="display: flex; justify-content: flex-end; padding-top: 12px;">
                        <a href="${actionHref}" style="display: inline-flex; align-items: center; justify-content: center; background: #eaf4ff; color: #2b9ef5; width: 36px; height: 36px; border-radius: 50%; text-decoration: none;">
                            <i class="fa fa-eye"></i>
                        </a>
                    </div>
                </div>`;
                
                row.child(childHtml).show();
                tr.addClass('shown');
                btn.addClass('expanded');
                btn.find('i').removeClass('fa-plus').addClass('fa-minus');
            }
        });
    });
</script>
@endsection
