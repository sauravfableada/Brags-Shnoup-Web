@extends('layouts.app')

@section('content')
    <div class="page-header">
        <div class="page-title">
            <h1>Analytics Dashboard</h1>
            <p>Real-time insights and performance metrics for your {{ $isAdmin ? 'platform' : 'store' }}.</p>
        </div>
        <div class="page-actions">
            <button class="btn btn-primary" onclick="window.print()"><i class="fa-solid fa-print"></i> Export PDF</button>
        </div>
    </div>

    @if($isAdmin)
    <style>
    /* Premium Stat Cards for Admin Analytics */
    .m-grid-4 {
        display: grid;
        grid-template-columns: repeat(4, minmax(0, 1fr));
        gap: 12px; 
        margin-bottom: 12px;
    }
    .m-grid-3 {
        display: grid;
        grid-template-columns: repeat(3, minmax(0, 1fr));
        gap: 12px; 
        margin-bottom: 12px;
    }
    .premium-stat-card {
        background: #ffffff;
        border-radius: 12px;
        padding: 12px 14px;
        position: relative;
        overflow: hidden;
        box-shadow: 0 2px 12px rgba(0,0,0,0.04);
        border: 1px solid rgba(226, 232, 240, 0.8);
        display: flex;
        flex-direction: column;
        transition: transform 0.25s ease, box-shadow 0.25s ease;
    }
    .premium-stat-card:hover {
        transform: translateY(-3px);
        box-shadow: 0 8px 20px rgba(0,0,0,0.07);
    }
    .premium-stat-card::before {
        content: '';
        position: absolute;
        top: -16px; right: -16px;
        width: 70px; height: 70px;
        border-radius: 50%;
        background: radial-gradient(circle, var(--orb-color) 0%, transparent 70%);
        opacity: 0.1;
        z-index: 0;
        pointer-events: none;
    }
    .premium-stat-content { position: relative; z-index: 1; }
    .premium-stat-top {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 10px;
    }
    .premium-stat-icon {
        width: 32px; height: 32px;
        border-radius: 8px;
        display: flex; align-items: center; justify-content: center;
        font-size: 0.95rem; color: #fff;
        box-shadow: 0 3px 8px var(--shadow-color);
        background: linear-gradient(135deg, var(--color-start), var(--color-end));
        flex-shrink: 0;
    }
    .premium-stat-title {
        font-size: 0.72rem;
        font-weight: 700;
        color: #64748b;
        text-transform: uppercase;
        letter-spacing: 0.4px;
    }
    .premium-stat-value {
        font-size: 1.4rem;
        font-weight: 800;
        color: #0f172a;
        letter-spacing: -0.5px;
        line-height: 1.2;
    }
    @media (max-width: 992px) {
        .m-grid-4, .m-grid-3 { grid-template-columns: repeat(2, minmax(0, 1fr)); }
    }
    @media (max-width: 767px) {
        .m-grid-4, .m-grid-3 { grid-template-columns: 1fr; }
    }
    </style>
    @endif
    <style>
    @media (max-width: 767px) {
        .page-header { flex-direction: column !important; align-items: flex-start !important; gap: 12px; }
        .page-actions, .page-actions button { width: 100% !important; text-align: center; }
        .tabs-nav { flex-wrap: wrap; gap: 6px; }
        .tab-btn { flex: 1 1 100%; text-align: center; justify-content: center; }
    }
    </style>

    <!-- Tab Selection -->
    <div class="tabs-container" style="margin-bottom: 20px;">
        <div class="tabs-nav">
            <button type="button" class="tab-btn active" data-tab="video-analytics">
                <i class="fa-solid fa-video"></i> Video Analytics
            </button>
            <button type="button" class="tab-btn" data-tab="brand-analytics">
                <i class="fa-solid fa-store"></i> Brand Profile Analytics
            </button>
            <button type="button" class="tab-btn" data-tab="seller-analytics">
                <i class="fa-solid fa-users-gear"></i> {{ $isAdmin ? 'Your Business Profile Analytics' : 'My Profile Analytics' }}
            </button>
        </div>
    </div> 

    <!-- Tab 1: Video Analytics -->
    <div class="tab-pane active" id="video-analytics">
        @if($isAdmin)
        <div class="m-grid-4">
            <div class="premium-stat-card" style="background: #f8fafc; border-color: #cbd5e1; --orb-color: #3b82f6; --shadow-color: rgba(59, 130, 246, 0.4); --color-start: #60a5fa; --color-end: #2563eb;">
                <div class="premium-stat-content">
                    <div class="premium-stat-top">
                        <div class="premium-stat-title">Total Video Views</div>
                        <div class="premium-stat-icon">
                            <i class="fa-solid fa-eye"></i>
                        </div>
                    </div>
                    <div class="premium-stat-value">{{ number_format($totalViews) }}</div>
                </div>
            </div>
            
            <div class="premium-stat-card" style="background: #f8fdfa; border-color: #bbf7d0; --orb-color: #22c55e; --shadow-color: rgba(34, 197, 94, 0.4); --color-start: #4ade80; --color-end: #16a34a;">
                <div class="premium-stat-content">
                    <div class="premium-stat-top">
                        <div class="premium-stat-title">Total Likes</div>
                        <div class="premium-stat-icon">
                            <i class="fa-solid fa-heart"></i>
                        </div>
                    </div>
                    <div class="premium-stat-value">{{ number_format($totalLikes) }}</div>
                </div>
            </div>
            
            <div class="premium-stat-card" style="background: #fffcf8; border-color: #fde68a; --orb-color: #f59e0b; --shadow-color: rgba(245, 158, 11, 0.4); --color-start: #fbbf24; --color-end: #d97706;">
                <div class="premium-stat-content">
                    <div class="premium-stat-top">
                        <div class="premium-stat-title">Total Shares</div>
                        <div class="premium-stat-icon">
                            <i class="fa-solid fa-share-nodes"></i>
                        </div>
                    </div>
                    <div class="premium-stat-value">{{ number_format($totalShares) }}</div>
                </div>
            </div>
            
            <div class="premium-stat-card" style="background: #fcf8ff; border-color: #e9d5ff; --orb-color: #a855f7; --shadow-color: rgba(168, 85, 247, 0.4); --color-start: #c084fc; --color-end: #9333ea;">
                <div class="premium-stat-content">
                    <div class="premium-stat-top">
                        <div class="premium-stat-title">Website/Link Clicks</div>
                        <div class="premium-stat-icon">
                            <i class="fa-solid fa-hand-pointer"></i>
                        </div>
                    </div>
                    <div class="premium-stat-value">{{ number_format($totalClicks) }}</div>
                </div>
            </div>
        </div>
        @else
        <div class="stats-grid">
            <div class="card stat-card">
                <div class="stat-icon blue">
                    <i class="fa-solid fa-eye"></i>
                </div>
                <div class="stat-details">
                    <p>Total Video Views</p>
                    <h3>{{ number_format($totalViews) }}</h3>
                </div>
            </div>
            
            <div class="card stat-card">
                <div class="stat-icon green">
                    <i class="fa-solid fa-heart"></i>
                </div>
                <div class="stat-details">
                    <p>Total Likes</p>
                    <h3>{{ number_format($totalLikes) }}</h3>
                </div>
            </div>
            
            <div class="card stat-card">
                <div class="stat-icon orange">
                    <i class="fa-solid fa-share-nodes"></i>
                </div>
                <div class="stat-details">
                    <p>Total Shares</p>
                    <h3>{{ number_format($totalShares) }}</h3>
                </div>
            </div>
            
            <div class="card stat-card">
                <div class="stat-icon purple">
                    <i class="fa-solid fa-hand-pointer"></i>
                </div>
                <div class="stat-details">
                    <p>Website/Link Clicks</p>
                    <h3>{{ number_format($totalClicks) }}</h3>
                </div>
            </div>

            <div class="card stat-card">
                <div class="stat-icon blue">
                    <i class="fa-solid fa-user-check"></i>
                </div>
                <div class="stat-details">
                    <p>Unique Views</p>
                    <h3>{{ number_format($totalUniqueViews) }}</h3>
                </div>
            </div>

            <div class="card stat-card">
                <div class="stat-icon green">
                    <i class="fa-solid fa-bookmark"></i>
                </div>
                <div class="stat-details">
                    <p>Total Saves</p>
                    <h3>{{ number_format($totalSaves) }}</h3>
                </div>
            </div>

            <div class="card stat-card">
                <div class="stat-icon orange">
                    <i class="fa-solid fa-comment"></i>
                </div>
                <div class="stat-details">
                    <p>Total Comments</p>
                    <h3>{{ number_format($totalComments) }}</h3>
                </div>
            </div>

            <div class="card stat-card">
                <div class="stat-icon purple">
                    <i class="fa-solid fa-ticket"></i>
                </div>
                <div class="stat-details">
                    <p>SHNOUPON Redemptions</p>
                    <h3>{{ number_format($totalShnouponClaims) }}</h3>
                </div>
            </div>
        </div>
        @endif

        <div class="analytics-grid" style="margin-top: 20px;">
            <div class="card glass-card" style="flex: 2;">
                <div class="chart-header">
                    <h3>Views & Performance Trend (Last 7 Days)</h3>
                </div>
                <div style="padding: 20px; height: 320px; position: relative;">
                    <canvas id="viewsTrendChart"></canvas>
                </div>
            </div>
            
            <div class="card glass-card" style="flex: 1;">
                <div class="chart-header">
                    <h3>Upload Frequency</h3>
                </div>
                <div style="padding: 20px; height: 320px; position: relative;">
                    <canvas id="uploadTrendChart"></canvas>
                </div>
            </div>
        </div>

        <!-- Top Performing Videos Table -->
        <div class="card" style="margin-top: 20px; padding: 0;">
            <div style="padding: 18px 20px; border-bottom: 1px solid var(--color-drawer-divider); font-weight: 600;">
                Top 5 Performing Videos
            </div>
            <div style="overflow-x: auto;">
                <table class="admin-table" style="margin: 0;">
                    <thead>
                        <tr>
                            <th>Video ID</th>
                            <th>Thumbnail</th>
                            <th>Caption</th>
                            @if($isAdmin)
                                <th>Proposed By (Seller)</th>
                            @endif
                            <th>Brand</th>
                            <th>Views</th>
                            <th>Likes</th>
                            <th>Clicks</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($topVideos as $video)
                            <tr>
                                <td>#{{ $video->id }}</td>
                                <td>
                                    @if($video->thumbnail_url)
                                        <img src="{{ $video->thumbnail_url }}" alt="Thumb" style="width: 48px; height: 48px; border-radius: 6px; object-fit: cover; border: 1px solid var(--color-drawer-divider);">
                                    @else
                                        <div style="width: 48px; height: 48px; border-radius: 6px; background-color: rgba(43, 158, 245, 0.1); display: flex; align-items: center; justify-content: center; font-weight: 700; color: var(--color-primary-blue);">V</div>
                                    @endif
                                </td>
                                <td style="font-weight: 500;">{{ Str::limit($video->caption, 50) ?: 'No Caption' }}</td>
                                @if($isAdmin)
                                    <td>
                                        @if($video->seller)
                                            {{ $video->seller->name }} <br><small style="color: var(--color-secondary-text)">{{ $video->seller->email }}</small>
                                        @else
                                            <span style="color: var(--color-secondary-text)">System</span>
                                        @endif
                                    </td>
                                @endif
                                <td>{{ $video->brand ? $video->brand->name : 'N/A' }}</td>
                                <td><span style="font-weight: 600; color: var(--color-primary-blue);">{{ number_format($video->views) }}</span></td>
                                <td>{{ number_format($video->likes) }}</td>
                                <td>{{ number_format($video->clicks) }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="{{ $isAdmin ? 8 : 7 }}" style="text-align: center; padding: 30px; color: var(--color-secondary-text);">No video performance data available.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- Tab 2: Brand Profile Analytics -->
    <div class="tab-pane" id="brand-analytics" style="display: none;">
        @if($isAdmin)
        <div class="m-grid-3">
            <div class="premium-stat-card" style="background: #f8fafc; border-color: #cbd5e1; --orb-color: #3b82f6; --shadow-color: rgba(59, 130, 246, 0.4); --color-start: #60a5fa; --color-end: #2563eb;">
                <div class="premium-stat-content">
                    <div class="premium-stat-top">
                        <div class="premium-stat-title">Total Brands</div>
                        <div class="premium-stat-icon">
                            <i class="fa-solid fa-tags"></i>
                        </div>
                    </div>
                    <div class="premium-stat-value">{{ number_format($totalBrands ?? count($topBrands)) }}</div>
                </div>
            </div>
            
            <div class="premium-stat-card" style="background: #f8fdfa; border-color: #bbf7d0; --orb-color: #22c55e; --shadow-color: rgba(34, 197, 94, 0.4); --color-start: #4ade80; --color-end: #16a34a;">
                <div class="premium-stat-content">
                    <div class="premium-stat-top">
                        <div class="premium-stat-title">Active Brands</div>
                        <div class="premium-stat-icon">
                            <i class="fa-solid fa-circle-check"></i>
                        </div>
                    </div>
                    <div class="premium-stat-value">{{ number_format($publishedBrands ?? $topBrands->where('status', 'publish')->count()) }}</div>
                </div>
            </div>
            
            <div class="premium-stat-card" style="background: #fffcf8; border-color: #fde68a; --orb-color: #f59e0b; --shadow-color: rgba(245, 158, 11, 0.4); --color-start: #fbbf24; --color-end: #d97706;">
                <div class="premium-stat-content">
                    <div class="premium-stat-top">
                        <div class="premium-stat-title">Pending Verification</div>
                        <div class="premium-stat-icon">
                            <i class="fa-solid fa-clock"></i>
                        </div>
                    </div>
                    <div class="premium-stat-value">{{ number_format($pendingBrands ?? $topBrands->where('status', 'pending')->count()) }}</div>
                </div>
            </div>
        </div>
        @else
        <div class="stats-grid">
            <div class="card stat-card">
                <div class="stat-icon blue">
                    <i class="fa-solid fa-tags"></i>
                </div>
                <div class="stat-details">
                    <p>Total Brands</p>
                    <h3>{{ number_format($totalBrands ?? count($topBrands)) }}</h3>
                </div>
            </div>
            
            <div class="card stat-card">
                <div class="stat-icon green">
                    <i class="fa-solid fa-circle-check"></i>
                </div>
                <div class="stat-details">
                    <p>Active Brands</p>
                    <h3>{{ number_format($publishedBrands ?? $topBrands->where('status', 'publish')->count()) }}</h3>
                </div>
            </div>
            
            <div class="card stat-card">
                <div class="stat-icon orange">
                    <i class="fa-solid fa-clock"></i>
                </div>
                <div class="stat-details">
                    <p>Pending Verification</p>
                    <h3>{{ number_format($pendingBrands ?? $topBrands->where('status', 'pending')->count()) }}</h3>
                </div>
            </div>
        </div>
        @endif

        <div class="card" style="margin-top: 20px; padding: 0;">
            <div style="padding: 18px 20px; border-bottom: 1px solid var(--color-drawer-divider); font-weight: 600;">
                Brand Coverage & Popularity
            </div>
            <div style="overflow-x: auto;">
                <table class="admin-table" style="margin: 0;">
                    <thead>
                        <tr>
                            <th>Brand ID</th>
                            <th>Brand Name</th>
                            <th>Slug</th>
                            <th>Associated Videos</th>
                            <th>Aggregate Views</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($topBrands as $brand)
                            <tr>
                                <td>#{{ $brand->id }}</td>
                                <td style="font-weight: 600;">{{ $brand->name }}</td>
                                <td style="color: var(--color-secondary-text);">{{ $brand->slug }}</td>
                                <td><span class="status-badge info" style="background-color: rgba(43, 158, 245, 0.1); color: var(--color-primary-blue); font-weight: 600;">{{ $brand->videos_count }} videos</span></td>
                                <td><strong>{{ number_format($brand->total_views) }}</strong> views</td>
                                <td>
                                    @if($brand->status === 'publish')
                                        <span class="status-badge success">Active</span>
                                    @elseif($brand->status === 'pending')
                                        <span class="status-badge warning">Pending</span>
                                    @else
                                        <span class="status-badge error">Draft</span>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" style="text-align: center; padding: 30px; color: var(--color-secondary-text);">No brand performance data available.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- Tab 3: Your Business Profile Analytics -->
    <div class="tab-pane" id="seller-analytics" style="display: none;">
        @if($isAdmin)
            <div class="m-grid-4">
                <div class="premium-stat-card" style="background: #f8fafc; border-color: #cbd5e1; --orb-color: #3b82f6; --shadow-color: rgba(59, 130, 246, 0.4); --color-start: #60a5fa; --color-end: #2563eb;">
                    <div class="premium-stat-content">
                        <div class="premium-stat-top">
                            <div class="premium-stat-title">Total Registered Sellers</div>
                            <div class="premium-stat-icon">
                                <i class="fa-solid fa-users"></i>
                            </div>
                        </div>
                        <div class="premium-stat-value">{{ number_format($totalSellers) }}</div>
                    </div>
                </div>
                
                <div class="premium-stat-card" style="background: #f8fdfa; border-color: #bbf7d0; --orb-color: #22c55e; --shadow-color: rgba(34, 197, 94, 0.4); --color-start: #4ade80; --color-end: #16a34a;">
                    <div class="premium-stat-content">
                        <div class="premium-stat-top">
                            <div class="premium-stat-title">Approved Active Sellers</div>
                            <div class="premium-stat-icon">
                                <i class="fa-solid fa-user-check"></i>
                            </div>
                        </div>
                        <div class="premium-stat-value">{{ number_format($approvedSellers) }}</div>
                    </div>
                </div>
                
                <div class="premium-stat-card" style="background: #fffcf8; border-color: #fde68a; --orb-color: #f59e0b; --shadow-color: rgba(245, 158, 11, 0.4); --color-start: #fbbf24; --color-end: #d97706;">
                    <div class="premium-stat-content">
                        <div class="premium-stat-top">
                            <div class="premium-stat-title">Pending Verifications</div>
                            <div class="premium-stat-icon">
                                <i class="fa-solid fa-user-clock"></i>
                            </div>
                        </div>
                        <div class="premium-stat-value">{{ number_format($pendingSellers) }}</div>
                    </div>
                </div>

                <div class="premium-stat-card" style="background: #fcf8ff; border-color: #e9d5ff; --orb-color: #a855f7; --shadow-color: rgba(168, 85, 247, 0.4); --color-start: #c084fc; --color-end: #9333ea;">
                    <div class="premium-stat-content">
                        <div class="premium-stat-top">
                            <div class="premium-stat-title">New (Last 30 Days)</div>
                            <div class="premium-stat-icon">
                                <i class="fa-solid fa-user-plus"></i>
                            </div>
                        </div>
                        <div class="premium-stat-value">{{ number_format($newSellers30Days) }}</div>
                    </div>
                </div>
            </div>

            <!-- Top Sellers List -->
            <div class="card" style="margin-top: 20px; padding: 0;">
                <div style="padding: 18px 20px; border-bottom: 1px solid var(--color-drawer-divider); font-weight: 600;">
                    Top 5 Sellers by Video Views
                </div>
                <div style="overflow-x: auto;">
                    <table class="admin-table" style="margin: 0;">
                        <thead>
                            <tr>
                                <th>Seller ID</th>
                                <th>Seller Name</th>
                                <th>Email</th>
                                <th>Total Uploads</th>
                                <th>Total Video Views</th>
                                <th>Total Video Likes</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($topSellers as $seller)
                                <tr>
                                    <td>#{{ $seller->id }}</td>
                                    <td style="font-weight: 600;">{{ $seller->name }}</td>
                                    <td style="color: var(--color-secondary-text);">{{ $seller->email }}</td>
                                    <td>{{ number_format($seller->videos_count) }} videos</td>
                                    <td><strong style="color: var(--color-primary-blue);">{{ number_format($seller->total_views) }}</strong> views</td>
                                    <td>{{ number_format($seller->total_likes) }} likes</td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="6" style="text-align: center; padding: 30px; color: var(--color-secondary-text);">No seller metrics available.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        @else
            <!-- Seller Specific Profile Metrics -->
            <div class="stats-grid">
                <div class="card stat-card">
                    <div class="stat-icon blue">
                        <i class="fa-solid fa-video"></i>
                    </div>
                    <div class="stat-details">
                        <p>My Total Videos</p>
                        <h3>{{ number_format($totalVideos) }}</h3>
                    </div>
                </div>
                
                <div class="card stat-card">
                    <div class="stat-icon green">
                        <i class="fa-solid fa-circle-check"></i>
                    </div>
                    <div class="stat-details">
                        <p>Published Videos</p>
                        <h3>{{ number_format($publishedVideos) }}</h3>
                    </div>
                </div>
                
                <div class="card stat-card">
                    <div class="stat-icon orange">
                        <i class="fa-solid fa-file-signature"></i>
                    </div>
                    <div class="stat-details">
                        <p>Drafts</p>
                        <h3>{{ number_format($draftVideos) }}</h3>
                    </div>
                </div>

                <div class="card stat-card">
                    <div class="stat-icon purple">
                        <i class="fa-solid fa-hourglass-half"></i>
                    </div>
                    <div class="stat-details">
                        <p>Pending Approval</p>
                        <h3>{{ number_format($pendingVideos) }}</h3>
                    </div>
                </div>
            </div>

            <div class="card" style="margin-top: 20px;">
                <h3 style="margin-top: 0; margin-bottom: 20px; font-size: 1.1rem; color: var(--color-primary-text-light);"><i class="fa-solid fa-address-card" style="margin-right: 8px;"></i> Your Business Profile Summary</h3>
                <div style="display: grid; grid-template-columns: 1fr 1.5fr; gap: 40px; align-items: start;">
                    <div style="background-color: var(--color-workspace-bg); padding: 25px; border-radius: 12px; border: 1px solid var(--color-drawer-divider); text-align: center;">
                        <div style="width: 80px; height: 80px; border-radius: 50%; background-color: rgba(43,158,245,0.1); color: var(--color-primary-blue); font-size: 2.2rem; display: flex; align-items: center; justify-content: center; margin: 0 auto 15px auto; font-weight: 700;">
                            {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
                        </div>
                        <h4 style="margin: 0; font-size: 1.15rem; font-weight: 600;">{{ auth()->user()->name }}</h4>
                        <p style="margin: 5px 0 15px 0; color: var(--color-secondary-text); font-size: 0.9rem;">{{ auth()->user()->dokan_custom_business_name ?: 'Individual Seller' }}</p>
                        
                        <div style="display: inline-block; padding: 6px 15px; font-size: 0.8rem; border-radius: 20px; font-weight: 600; text-transform: uppercase; background-color: rgba(16, 185, 129, 0.15); color: #10b981; border: 1px solid rgba(16, 185, 129, 0.2);">
                            {{ auth()->user()->seller_status }}
                        </div>
                    </div>
                    
                    <div style="display: flex; flex-direction: column; gap: 15px;">
                        <div style="display: flex; justify-content: space-between; padding: 12px 0; border-bottom: 1px solid var(--color-drawer-divider);">
                            <span style="color: var(--color-secondary-text); font-weight: 500;">Email Address</span>
                            <span style="font-weight: 600;">{{ auth()->user()->email }}</span>
                        </div>
                        <div style="display: flex; justify-content: space-between; padding: 12px 0; border-bottom: 1px solid var(--color-drawer-divider);">
                            <span style="color: var(--color-secondary-text); font-weight: 500;">Store Name</span>
                            <span style="font-weight: 600;">{{ auth()->user()->dokan_store_name ?: '—' }}</span>
                        </div>
                        <div style="display: flex; justify-content: space-between; padding: 12px 0; border-bottom: 1px solid var(--color-drawer-divider);">
                            <span style="color: var(--color-secondary-text); font-weight: 500;">Active Plan</span>
                            <span style="font-weight: 600; color: var(--color-accent-orange);">{{ auth()->user()->vendor_subscription_plan ?: 'None' }}</span>
                        </div>
                        <div style="display: flex; justify-content: space-between; padding: 12px 0; border-bottom: 1px solid var(--color-drawer-divider);">
                            <span style="color: var(--color-secondary-text); font-weight: 500;">Average Video Engagement</span>
                            <span style="font-weight: 600; color: var(--color-primary-blue);">{{ number_format($avgViews, 1) }} views / video</span>
                        </div>
                    </div>
                </div>
            </div>
        @endif
    </div>

    <!-- Chart.js Libraries and tab handlers -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            // Tab Switcher logic
            const tabButtons = document.querySelectorAll('.tab-btn');
            const tabPanes = document.querySelectorAll('.tab-pane');

            tabButtons.forEach(btn => {
                btn.addEventListener('click', function () {
                    const targetTabId = this.getAttribute('data-tab');

                    // Set button active
                    tabButtons.forEach(b => b.classList.remove('active'));
                    this.classList.add('active');

                    // Set pane active
                    tabPanes.forEach(pane => {
                        pane.style.display = 'none';
                        pane.classList.remove('active');
                        if (pane.getAttribute('id') === targetTabId) {
                            pane.style.display = 'block';
                            pane.classList.add('active');
                        }
                    });
                });
            });

            // Retrieve Data from PHP
            const labels = {!! json_encode(array_keys($viewTrendData)) !!};
            const viewsData = {!! json_encode(array_values($viewTrendData)) !!};
            const uploadsData = {!! json_encode(array_values($uploadTrendData)) !!};

            // 1. Views Trend Area Chart
            const ctxViews = document.getElementById('viewsTrendChart').getContext('2d');
            new Chart(ctxViews, {
                type: 'line',
                data: {
                    labels: labels,
                    datasets: [{
                        label: 'Total Video Views',
                        data: viewsData,
                        fill: true,
                        backgroundColor: 'rgba(14, 165, 233, 0.1)',
                        borderColor: '#0ea5e9',
                        borderWidth: 3,
                        pointBackgroundColor: '#0ea5e9',
                        pointBorderColor: '#fff',
                        pointHoverRadius: 6,
                        tension: 0.35
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: {
                        legend: { display: false }
                    },
                    scales: {
                        x: {
                            grid: { display: false }
                        },
                        y: {
                            beginAtZero: true,
                            ticks: {
                                precision: 0
                            }
                        }
                    }
                }
            });

            // 2. Uploads Frequency Bar Chart
            const ctxUploads = document.getElementById('uploadTrendChart').getContext('2d');
            new Chart(ctxUploads, {
                type: 'bar',
                data: {
                    labels: labels,
                    datasets: [{
                        label: 'Videos Uploaded',
                        data: uploadsData,
                        backgroundColor: '#10b981',
                        borderRadius: 6
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: {
                        legend: { display: false }
                    },
                    scales: {
                        x: {
                            grid: { display: false }
                        },
                        y: {
                            beginAtZero: true,
                            ticks: {
                                precision: 0
                            }
                        }
                    }
                }
            });
        });
    </script>
@endsection
