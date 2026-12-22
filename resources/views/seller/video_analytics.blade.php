@extends('layouts.app')

@section('content')
<style>
/* Premium Grid */
.m-grid-5 {
    display: grid;
    grid-template-columns: repeat(5, minmax(0, 1fr));
    gap: 12px; 
    margin-bottom: 24px;
}
@media (max-width: 1200px) { .m-grid-5 { grid-template-columns: repeat(3, minmax(0, 1fr)); } }
@media (max-width: 992px) { .m-grid-5 { grid-template-columns: repeat(2, minmax(0, 1fr)); } }
@media (max-width: 767px) { 
    .m-grid-5 { grid-template-columns: 1fr; }
    .video-header-row { flex-direction: column; align-items: flex-start !important; gap: 12px; }
}

/* Premium Stat Cards */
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

/* Table styling */
.glass-card { background: #fff; border-radius: 16px; border: 1px solid #e8edf2; box-shadow: 0 2px 20px rgba(0,0,0,0.04); padding: 16px 20px; margin-bottom: 24px; }
.ao-top-row { display: flex; justify-content: space-between; align-items: center; margin-bottom: 16px; }
.ao-title { font-size: 0.95rem; font-weight: 800; color: #0f172a; letter-spacing: -0.2px; }
.table-custom { width: 100%; border-collapse: collapse; }
.table-custom th, .table-custom td { padding: 12px 12px; text-align: left; border-bottom: 1px solid #f1f5f9; font-size: 0.85rem; }
.table-custom th { font-weight: 700; color: #64748b; text-transform: uppercase; letter-spacing: 0.5px; font-size: 0.75rem; }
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
    margin-left: 10px;
}
button.btn.toggle-details.d-md-none.expanded {
    background: #ef4444;
    border-color: #ef4444;
    color: white;
}
.mobile-details-row td {
    padding: 0 15px 15px 15px !important;
    border-top: none !important;
}
.mobile-details-wrapper {
    background-color: #f8fafc;
    border-left: 3px solid #2B9EF5;
    padding: 15px;
    border-radius: 8px;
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

<div class="video-header-row" style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 24px; margin-top: 10px;">
    <h2 style="font-size: 1.5rem; font-weight: 800; color: #0f172a; margin: 0; display: flex; align-items: center;">
        <a href="{{ url('analytics') }}" style="color: #64748b; margin-right: 16px; text-decoration: none; transition: color 0.2s;" onmouseover="this.style.color='#0f172a'" onmouseout="this.style.color='#64748b'">
            <i class="fa-solid fa-arrow-left"></i>
        </a>
        <div style="display: flex; flex-direction: column;">
            <span>{{ $video->caption ?: 'SHNOUP #' . $video->id }}</span>
            <span style="font-size: 0.8rem; font-weight: 600; color: #94a3b8; margin-top: 4px;">Video Analytics Details</span>
        </div>
    </h2>
    <div>
        <span style="background: {{ $video->status === 'publish' ? '#dcfce7' : '#fef3c7' }}; color: {{ $video->status === 'publish' ? '#166534' : '#92400e' }}; padding: 6px 16px; border-radius: 20px; font-weight: 700; font-size: 0.8rem;">
            {{ strtoupper($video->status) }}
        </span>
    </div>
</div>

<!-- Primary KPIs -->
<div class="m-grid-5">
    <!-- Views -->
    <div class="premium-stat-card" style="background: #f8fafc; border-color: #cbd5e1; --orb-color: #3b82f6; --shadow-color: rgba(59, 130, 246, 0.4); --color-start: #60a5fa; --color-end: #2563eb;">
        <div class="premium-stat-content">
            <div class="premium-stat-top">
                <div class="premium-stat-title">Views</div>
                <div class="premium-stat-icon"><i class="fa-solid fa-eye"></i></div>
            </div>
            <div class="premium-stat-value">{{ number_format($video->views) }}</div>
        </div>
    </div>
    <!-- Likes -->
    <div class="premium-stat-card" style="background: #fff0f2; border-color: #fecdd3; --orb-color: #f43f5e; --shadow-color: rgba(244, 63, 94, 0.4); --color-start: #fb7185; --color-end: #e11d48;">
        <div class="premium-stat-content">
            <div class="premium-stat-top">
                <div class="premium-stat-title">Likes</div>
                <div class="premium-stat-icon"><i class="fa-solid fa-heart"></i></div>
            </div>
            <div class="premium-stat-value">{{ number_format($video->likes) }}</div>
        </div>
    </div>
    <!-- Comments -->
    <div class="premium-stat-card" style="background: #fff; border-color: #fde68a; --orb-color: #f59e0b; --shadow-color: rgba(245, 158, 11, 0.4); --color-start: #fbbf24; --color-end: #d97706;">
        <div class="premium-stat-content">
            <div class="premium-stat-top">
                <div class="premium-stat-title">Comments</div>
                <div class="premium-stat-icon"><i class="fa-solid fa-comment"></i></div>
            </div>
            <div class="premium-stat-value">{{ number_format($video->comments_count) }}</div>
        </div>
    </div>
    <!-- Shares -->
    <div class="premium-stat-card" style="background: #f0fdf4; border-color: #bbf7d0; --orb-color: #22c55e; --shadow-color: rgba(34, 197, 94, 0.4); --color-start: #4ade80; --color-end: #16a34a;">
        <div class="premium-stat-content">
            <div class="premium-stat-top">
                <div class="premium-stat-title">Shares</div>
                <div class="premium-stat-icon"><i class="fa-solid fa-share"></i></div>
            </div>
            <div class="premium-stat-value">{{ number_format($video->shares) }}</div>
        </div>
    </div>
    <!-- Clicks -->
    <div class="premium-stat-card" style="background: #fcf8ff; border-color: #e9d5ff; --orb-color: #a855f7; --shadow-color: rgba(168, 85, 247, 0.4); --color-start: #c084fc; --color-end: #9333ea;">
        <div class="premium-stat-content">
            <div class="premium-stat-top">
                <div class="premium-stat-title">Website/Link Clicks</div>
                <div class="premium-stat-icon"><i class="fa-solid fa-link"></i></div>
            </div>
            <div class="premium-stat-value">{{ number_format($video->clicks) }}</div>
        </div>
    </div>
</div>

<!-- User Engagement Table -->
<div class="glass-card">
    <div class="ao-top-row">
        <div class="ao-title"><i class="fa-solid fa-users" style="color: #64748b;"></i> User Engagement Breakdown</div>
    </div>
    <div style="overflow-x: auto;">
        <table class="table-custom">
            <thead>
                <tr>
                    <th>User</th>
                    <th class="hide-mobile">Email</th>
                    <th style="text-align: right;">Views</th>
                    <th class="hide-mobile" style="text-align: center;">Liked</th>
                    <th class="hide-mobile" style="text-align: right;">Comments</th>
                    <th class="d-md-none" style="width: 40px;"></th>
                </tr>
            </thead>
            <tbody>
                @forelse($engagement as $stat)
                    <tr>
                        <td>
                            <div style="display: flex; align-items: center;">
                                @if($stat['avatar'])
                                    <img src="{{ $stat['avatar'] }}" style="width: 32px; height: 32px; border-radius: 50%; margin-right: 12px; object-fit: cover; border: 1px solid #e2e8f0;">
                                @else
                                    <i class="fa-solid fa-user-circle" style="color: #94a3b8; font-size: 32px; margin-right: 12px;"></i>
                                @endif
                                <span style="font-weight: 600; color: #0f172a;">{{ $stat['name'] }}</span>
                            </div>
                        </td>
                        <td class="hide-mobile" style="color: #64748b; font-size: 0.8rem;">
                            {{ $stat['email'] }}
                        </td>
                        <td style="text-align: right; font-weight: 700; color: #334155;">
                            {{ number_format($stat['views']) }}
                        </td>
                        <td class="hide-mobile" style="text-align: center;">
                            @if($stat['liked'])
                                <i class="fa-solid fa-heart" style="color: #f43f5e; font-size: 1.1rem;"></i>
                            @else
                                <i class="fa-regular fa-heart" style="color: #cbd5e1; font-size: 1.1rem;"></i>
                            @endif
                        </td>
                        <td class="hide-mobile" style="text-align: right; font-weight: 700; color: #334155;">
                            {{ number_format($stat['comments']) }}
                        </td>
                        <td class="d-md-none" style="text-align: right; vertical-align: middle;">
                            <button class="btn toggle-details d-md-none" style="margin-top: 0; margin-left: 0;">
                                <i class="fa fa-plus"></i>
                            </button>
                        </td>
                    </tr>
                    <tr class="mobile-details-row" style="display: none;">
                        <td colspan="6">
                            <div class="mobile-details-wrapper">
                                <div class="mobile-detail-item">
                                    <span class="mobile-detail-label">Email</span>
                                    <span class="mobile-detail-value">{{ $stat['email'] }}</span>
                                </div>
                                <div class="mobile-detail-item">
                                    <span class="mobile-detail-label">Liked</span>
                                    <span class="mobile-detail-value">
                                        @if($stat['liked'])
                                            <i class="fa-solid fa-heart" style="color: #f43f5e;"></i> Yes
                                        @else
                                            <i class="fa-regular fa-heart" style="color: #cbd5e1;"></i> No
                                        @endif
                                    </span>
                                </div>
                                <div class="mobile-detail-item">
                                    <span class="mobile-detail-label">Comments</span>
                                    <span class="mobile-detail-value">{{ number_format($stat['comments']) }}</span>
                                </div>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" style="text-align: center; color: #94a3b8; font-style: italic; padding: 20px;">No user engagement data found.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection

@section('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    // Handle Mobile Details Toggle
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
