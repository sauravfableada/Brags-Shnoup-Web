@extends('layouts.app')

@section('content')
<style>
    .health-container {
        max-width: 1000px;
        /* margin: 40px auto;
        padding: 0 20px; */
        font-family: 'Inter', 'Poppins', sans-serif;
    }
    .page-title {
        font-size: 1.8rem;
        font-weight: 800;
        color: #111827;
        margin-bottom: 5px;
    }
    .page-subtitle {
        color: #6b7280;
        font-size: 0.95rem;
        margin-bottom: 30px;
    }

    .card {
        background: #ffffff;
        border: 1px solid #e5e7eb;
        border-radius: 16px;
        padding: 24px;
        box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.02);
        margin-bottom: 30px;
    }

    .overview-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 24px;
    }
    .overview-title {
        display: flex;
        align-items: center;
        gap: 12px;
    }
    .overview-icon {
        color: #3b82f6;
        font-size: 1.5rem;
    }
    .overview-title-text h2 {
        font-size: 1.1rem;
        font-weight: 700;
        color: #111827;
        margin: 0 0 4px 0;
    }
    .overview-title-text p {
        font-size: 0.85rem;
        color: #6b7280;
        margin: 0;
    }
    .btn-refresh {
        background: #ffffff;
        border: 1px solid #d1d5db;
        color: #3b82f6;
        font-weight: 600;
        font-size: 0.85rem;
        padding: 8px 16px;
        border-radius: 8px;
        cursor: pointer;
        display: flex;
        align-items: center;
        gap: 8px;
        transition: all 0.2s;
    }
    .btn-refresh:hover {
        background: #f3f4f6;
    }

    .stats-grid {
        display: grid;
        grid-template-columns: repeat(4, 1fr);
        gap: 16px;
    }
    .stat-card {
        border-radius: 12px;
        padding: 20px;
        display: flex;
        align-items: center;
        gap: 16px;
    }
    .stat-icon {
        font-size: 2rem;
    }
    .stat-card.requires-attention { background-color: #fff1f2; border: 1px solid #fee2e2; }
    .stat-card.requires-attention .stat-icon { color: #ef4444; }
    
    .stat-card.resolved { background-color: #f0fdf4; border: 1px solid #dcfce7; }
    .stat-card.resolved .stat-icon { color: #10b981; }
    
    .stat-card.under-review { background-color: #eff6ff; border: 1px solid #dbeafe; }
    .stat-card.under-review .stat-icon { color: #3b82f6; }
    
    .stat-card.total { background-color: #f8fafc; border: 1px solid #f1f5f9; }
    .stat-card.total .stat-icon { color: #94a3b8; }
    
    .stat-info h3 {
        font-size: 1.8rem;
        font-weight: 800;
        margin: 0 0 2px 0;
        color: #111827;
        line-height: 1;
    }
    .stat-info p.label {
        font-size: 0.9rem;
        font-weight: 700;
        color: #111827;
        margin: 0 0 2px 0;
    }
    .stat-info p.desc {
        font-size: 0.75rem;
        color: #6b7280;
        margin: 0;
    }
    .stat-card.requires-attention .stat-info p.label { color: #991b1b; }

    .section-title {
        font-size: 1.1rem;
        font-weight: 700;
        color: #111827;
        margin-bottom: 16px;
    }

    .msg-card {
        background: #ffffff;
        border: 1px solid #e5e7eb;
        border-left-width: 4px;
        border-radius: 12px;
        padding: 20px;
        display: flex;
        align-items: center;
        gap: 20px;
        margin-bottom: 16px;
        transition: transform 0.2s, box-shadow 0.2s;
    }
    .msg-card:hover {
        transform: translateY(-2px);
        box-shadow: 0 4px 12px rgba(0,0,0,0.05);
    }
    .msg-icon {
        width: 50px;
        height: 50px;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 1.5rem;
        flex-shrink: 0;
    }
    .msg-content {
        flex: 1;
    }
    .msg-title {
        font-weight: 700;
        font-size: 1rem;
        color: #111827;
        margin-bottom: 4px;
    }
    .msg-desc {
        font-size: 0.85rem;
        color: #4b5563;
        margin-bottom: 12px;
    }
    .msg-tags {
        display: flex;
        gap: 12px;
        font-size: 0.75rem;
        color: #6b7280;
    }
    .msg-tag {
        background: #f3f4f6;
        padding: 4px 8px;
        border-radius: 4px;
    }
    .msg-action {
        display: flex;
        align-items: center;
        gap: 16px;
    }
    .msg-badge {
        padding: 6px 12px;
        border-radius: 6px;
        font-size: 0.75rem;
        font-weight: 700;
    }
    .msg-chevron {
        color: #9ca3af;
        font-size: 1.2rem;
    }

    .msg-danger { border-left-color: #f97316; }
    .msg-danger .msg-icon { background-color: #ffedd5; color: #f97316; }
    .msg-danger .msg-badge { background-color: #ffedd5; color: #f97316; }

    .msg-success { border-left-color: #10b981; }
    .msg-success .msg-icon { background-color: #dcfce7; color: #10b981; }
    .msg-success .msg-badge { background-color: #dcfce7; color: #10b981; }

    .msg-info { border-left-color: #3b82f6; }
    .msg-info .msg-icon { background-color: #dbeafe; color: #3b82f6; }
    .msg-info .msg-badge { background-color: #dbeafe; color: #3b82f6; }

    .guidelines-card {
        background: #f0f9ff;
        border: 1px solid #bae6fd;
        border-radius: 12px;
        padding: 24px;
        display: flex;
        align-items: center;
        justify-content: space-between;
        margin-top: 40px;
    }
    .guide-left {
        display: flex;
        align-items: center;
        gap: 16px;
    }
    .guide-icon {
        width: 48px;
        height: 48px;
        background: #dbeafe;
        color: #3b82f6;
        border-radius: 12px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 1.4rem;
        flex-shrink: 0;
    }
    .guide-info h3 {
        color: #1e40af;
        font-size: 1rem;
        font-weight: 700;
        margin: 0 0 4px 0;
    }
    .guide-info p {
        color: #1e3a8a;
        font-size: 0.85rem;
        margin: 0;
    }
    .btn-guide {
        background: #ffffff;
        border: 1px solid #3b82f6;
        color: #3b82f6;
        padding: 10px 20px;
        border-radius: 8px;
        font-weight: 600;
        font-size: 0.85rem;
        text-decoration: none;
        transition: background-color 0.2s;
    }
    .btn-guide:hover {
        background: #eff6ff;
    }

    @media (max-width: 768px) {
        .stats-grid { grid-template-columns: 1fr 1fr; }
        .msg-card { flex-direction: column; align-items: flex-start; gap: 12px; }
        .msg-action { align-self: flex-end; width: 100%; justify-content: space-between; }
        .guidelines-card { flex-direction: column; align-items: flex-start; gap: 16px; }
    }
    @media (max-width: 480px) {
        .stats-grid { grid-template-columns: 1fr; }
    }
</style>

<div class="health-container">
    <div class="page-header d-flex justify-content-between align-items-center mb-4">
        <div class="page-title">
            <h1>Account Health</h1>
            <p>Messages from Shnoup regarding Account Health concerns will appear here.</p>
        </div>
    </div>

    <div class="card">
        <div class="overview-header">
            <div class="overview-title">
                <div class="overview-icon"><i class="fa-solid fa-heart-pulse"></i></div>
                <div class="overview-title-text">
                    <h2>Account Health Overview</h2>
                    <p>View the current status of your account</p>
                </div>
            </div>
            <button class="btn-refresh" onclick="fetchAccountHealth()">
                <i class="fa-solid fa-rotate"></i> Refresh
            </button>
        </div>

        <div class="stats-grid">
            <div class="stat-card requires-attention">
                <div class="stat-icon"><i class="fa-solid fa-triangle-exclamation"></i></div>
                <div class="stat-info">
                    <h3 id="stat-attention">0</h3>
                    <p class="label">Requires Attention</p>
                    <p class="desc">Needs your action</p>
                </div>
            </div>
            <div class="stat-card resolved">
                <div class="stat-icon"><i class="fa-solid fa-circle-check"></i></div>
                <div class="stat-info">
                    <h3 id="stat-resolved">0</h3>
                    <p class="label">Resolved</p>
                    <p class="desc">All good</p>
                </div>
            </div>
            <div class="stat-card under-review">
                <div class="stat-icon"><i class="fa-solid fa-circle-info"></i></div>
                <div class="stat-info">
                    <h3 id="stat-review">0</h3>
                    <p class="label">Under Review</p>
                    <p class="desc">Being reviewed</p>
                </div>
            </div>
            <div class="stat-card total">
                <div class="stat-icon"><i class="fa-solid fa-file-lines"></i></div>
                <div class="stat-info">
                    <h3 id="stat-total">0</h3>
                    <p class="label">Total Messages</p>
                    <p class="desc">All statuses</p>
                </div>
            </div>
        </div>
    </div>

    <div class="section-title">Account Health Messages</div>
    <div id="messages-container">
        <div style="text-align: center; color: #888; padding: 40px;">Loading messages...</div>
    </div>

    <div class="guidelines-card">
        <div class="guide-left">
            <div class="guide-icon"><i class="fa-solid fa-shield-halved"></i></div>
            <div class="guide-info">
                <h3>Keep Your Account Healthy</h3>
                <p>Follow our guidelines and address any issues promptly to ensure uninterrupted access to all features.</p>
            </div>
        </div>
        <a href="{{ route('pages.cms.show', 'seller-guidelines') }}" target="_blank" class="btn-guide" id="btnViewGuidelines">View Guidelines</a>
    </div>
</div>

<script>
    function fetchAccountHealth() {
        const container = document.getElementById('messages-container');
        container.innerHTML = '<div style="text-align: center; color: #888; padding: 40px;">Loading messages...</div>';
        
        const token = localStorage.getItem('token') || '';

        fetch('/seller/health/data', {
            method: 'GET',
            headers: {
                'Accept': 'application/json',
                'X-Requested-With': 'XMLHttpRequest'
            },
            credentials: 'same-origin'
        })
        .then(response => response.json())
        .then(result => {
            container.innerHTML = ''; // Clear loading
            
            if (result.status === 'success') {
                const alerts = result.data.alerts || [];
                let attCount = 0, resCount = 0, revCount = 0;
                
                if (alerts.length > 0) {
                    alerts.forEach((alert, index) => {
                        let typeClass, icon, badgeText, title;
                        if (alert.type === 'danger' || alert.type === 'warning') {
                            typeClass = 'msg-danger';
                            icon = 'fa-triangle-exclamation';
                            badgeText = 'Requires Attention';
                            title = 'Action Required';
                            attCount++;
                        } else if (alert.type === 'success') {
                            typeClass = 'msg-success';
                            icon = 'fa-circle-check';
                            badgeText = 'Resolved';
                            title = 'Resolved';
                            resCount++;
                        } else {
                            typeClass = 'msg-info';
                            icon = 'fa-circle-info';
                            badgeText = 'Under Review';
                            title = 'Report Under Review';
                            revCount++;
                        }
                        
                        container.innerHTML += `
                            <div class="msg-card ${typeClass}" style="cursor: pointer; transition: all 0.2s; position: relative; z-index: 2; margin-bottom: 0; border-bottom-left-radius: 0; border-bottom-right-radius: 0;" onclick="const details = this.nextElementSibling; const chevron = this.querySelector('.msg-chevron'); if(details.style.display === 'none') { details.style.display = 'block'; chevron.style.transform = 'rotate(90deg)'; this.style.borderBottom = 'none'; } else { details.style.display = 'none'; chevron.style.transform = 'rotate(0deg)'; this.style.borderBottom = ''; }">
                                <div class="msg-icon"><i class="fa-solid ${icon}"></i></div>
                                <div class="msg-content">
                                    <div class="msg-title">${title}</div>
                                    <div class="msg-desc">${alert.message}</div>
                                    <div class="msg-tags">
                                        <span class="msg-tag">Received on ${new Date().toLocaleDateString('en-US', {month: 'short', day: 'numeric', year: 'numeric'})}</span>
                                        <span class="msg-tag badge-${alert.type}">${badgeText}</span>
                                    </div>
                                </div>
                                <div class="msg-action">
                                    <i class="fa-solid fa-chevron-right msg-chevron" style="transition: transform 0.2s;"></i>
                                </div>
                            </div>
                            <div class="msg-details" style="display: none; background: #fff; border: 1px solid #e5e7eb; border-top: none; padding: 20px; border-bottom-left-radius: 12px; border-bottom-right-radius: 12px; margin-bottom: 16px; font-size: 0.9rem; color: #4b5563;">
                                <p><strong>Details:</strong> ${alert.details || alert.message}</p>
                            </div>
                        `;
                    });
                } else {
                    // No dynamic alerts, show a resolved message and update mock counts
                    resCount = 1;
                    container.innerHTML = `
                        <div class="msg-card msg-success" style="cursor: pointer; transition: all 0.2s; position: relative; z-index: 2; margin-bottom: 0; border-bottom-left-radius: 0; border-bottom-right-radius: 0;" onclick="const details = this.nextElementSibling; const chevron = this.querySelector('.msg-chevron'); if(details.style.display === 'none') { details.style.display = 'block'; chevron.style.transform = 'rotate(90deg)'; this.style.borderBottom = 'none'; } else { details.style.display = 'none'; chevron.style.transform = 'rotate(0deg)'; this.style.borderBottom = ''; }">
                            <div class="msg-icon"><i class="fa-solid fa-circle-check"></i></div>
                            <div class="msg-content">
                                <div class="msg-title">Alert</div>
                                <div class="msg-desc">Great! Your account is in good standing.</div>
                                <div class="msg-tags">
                                    <span class="msg-tag">Resolved on ${new Date().toLocaleDateString('en-US', {month: 'short', day: 'numeric', year: 'numeric'})}</span>
                                    <span class="msg-tag">ID: AH-2026-001</span>
                                </div>
                            </div>
                            <div class="msg-action">
                                <div class="msg-badge">Resolved</div>
                                <i class="fa-solid fa-chevron-right msg-chevron" style="transition: transform 0.2s;"></i>
                            </div>
                        </div>
                        <div class="msg-details" style="display: none; padding: 25px; background: #f8fafc; border: 1px solid #e5e7eb; border-top: none; border-bottom-left-radius: 12px; border-bottom-right-radius: 12px; margin-bottom: 20px; font-size: 0.95rem; color: #4b5563; box-shadow: 0 4px 6px -1px rgba(0,0,0,0.05);">
                            <h4 style="margin-top: 0; margin-bottom: 15px; color: #111827; font-size: 1.05rem;">Detailed Information</h4>
                            <p style="line-height: 1.6; margin-bottom: 15px;">Your account is currently in good standing. There are no policy violations or performance warnings on your seller record.</p>
                            <p style="line-height: 1.6;">Continuing to provide excellent service to your buyers will ensure you remain in the top tier of our marketplace. Keep up the great work!</p>
                        </div>
                    `;
                }

                // Update Stats
                document.getElementById('stat-attention').textContent = attCount;
                document.getElementById('stat-resolved').textContent = resCount;
                document.getElementById('stat-review').textContent = revCount;
                document.getElementById('stat-total').textContent = Math.max(alerts.length, 1);
                
            } else {
                container.innerHTML = '<div style="color: #ef4444; padding: 20px;">Failed to load account health data.</div>';
            }
        })
        .catch(error => {
            console.error('Error fetching account health:', error);
            container.innerHTML = '<div style="color: #ef4444; padding: 20px;">An error occurred while loading data.</div>';
        });
    }

    document.addEventListener('DOMContentLoaded', function() {
        fetchAccountHealth();

        const guideBtn = document.getElementById('btnViewGuidelines');
        if (guideBtn) {
            guideBtn.addEventListener('click', function(e) {
                e.preventDefault();
                if (typeof Swal !== 'undefined') {
                    Swal.fire({
                        title: 'Loading Guidelines...',
                        didOpen: () => Swal.showLoading()
                    });
                    fetch('/api/cms-pages/seller-guidelines')
                        .then(res => res.json())
                        .then(result => {
                            if (result.success && result.data) {
                                Swal.fire({
                                    title: result.data.title || 'Seller Guidelines',
                                    html: '<div style="text-align:left; max-height:400px; overflow-y:auto; padding:10px 15px; color:#374151; font-size:0.95rem; line-height:1.6;">' + result.data.content + '</div>',
                                    width: '650px',
                                    showCancelButton: true,
                                    confirmButtonText: '<i class="fa-solid fa-arrow-up-right-from-square"></i> Open Full Page',
                                    cancelButtonText: 'Close',
                                    confirmButtonColor: '#1F3449',
                                    cancelButtonColor: '#9ca3af'
                                }).then((res) => {
                                    if (res.isConfirmed) {
                                        window.open('/pages/seller-guidelines', '_blank');
                                    }
                                });
                            } else {
                                window.open('/pages/seller-guidelines', '_blank');
                            }
                        })
                        .catch(() => {
                            window.open('/pages/seller-guidelines', '_blank');
                        });
                } else {
                    window.open('/pages/seller-guidelines', '_blank');
                }
            });
        }
    });
</script>
@endsection
