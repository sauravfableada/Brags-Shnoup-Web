@extends('layouts.admin')

@section('content')
<style>
    /* Modern Custom CSS strictly for Reports Page */
    /* Override main layout background for this page */
    .admin-main, .dashboard-content {
        background-color: #f4f7fa !important;
    }

    .reports-container {
        font-family: 'Inter', 'Segoe UI', Roboto, Helvetica, Arial, sans-serif;
        background-image: radial-gradient(circle at 10% 20%, rgba(43, 158, 245, 0.05) 0%, transparent 40%),
                          radial-gradient(circle at 90% 80%, rgba(245, 158, 11, 0.05) 0%, transparent 40%);
        padding: 0 0 30px 0; /* Removed side padding since dashboard-content already has 32px padding */
        min-height: calc(100vh - 100px);
        animation: fadeIn 0.6s ease-out;
    }

    /* Header */
    .reports-header {
        display: flex;
        justify-content: space-between;
        align-items: flex-end;
        margin-bottom: 15px;
        animation: slideDown 0.5s ease-out;
    }
    
    .reports-title {
        margin: 0;
        font-size: 1.5rem;
        font-weight: 800;
        background: linear-gradient(135deg, #1e293b 0%, #334155 100%);
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
        letter-spacing: -0.5px;
    }

    .reports-subtitle {
        color: #64748b;
        font-size: 0.85rem;
        margin-top: 4px;
        margin-bottom: 0;
        font-weight: 400;
    }

    .btn-export-modern {
        background: #f1f5f9;
        color: #475569;
        border: 1px solid #e2e8f0;
        padding: 6px 12px;
        border-radius: 8px;
        font-weight: 600;
        font-size: 0.85rem;
        transition: all 0.3s ease;
        display: inline-flex;
        align-items: center;
        gap: 8px;
        text-decoration: none;
    }

    .btn-export-modern:hover {
        background: #e2e8f0;
        color: #1e293b;
        text-decoration: none;
    }

    .glass-card {
        background: #ffffff; /* Solid white to contrast with gray background */
        border: 1px solid rgba(226, 232, 240, 1); /* Slightly stronger border */
        border-radius: 12px;
        padding: 20px 24px;
        box-shadow: 0 4px 15px rgba(0, 0, 0, 0.05), 0 1px 3px rgba(0, 0, 0, 0.02); /* Stronger shadow for depth */
        margin-bottom: 20px;
        animation: fadeInUp 0.5s forwards;
        opacity: 0;
    }
    
    .glass-card:nth-child(2) { animation-delay: 0.1s; }
    .glass-card:nth-child(3) { animation-delay: 0.2s; }

    .section-title-modern {
        font-size: 1.05rem;
        font-weight: 700;
        color: #1e293b;
        margin-bottom: 16px;
        display: flex;
        align-items: center;
        gap: 8px;
        margin-top: 0;
    }

    .info-label {
        display: block;
        font-size: 0.85rem;
        color: #64748b;
        margin-bottom: 6px;
        font-weight: 600;
        text-transform: uppercase;
        letter-spacing: 0.5px;
    }

    .info-value {
        font-weight: 600;
        color: #0f172a;
        font-size: 1rem;
    }

    .type-badge {
        display: inline-block;
        padding: 6px 12px;
        border-radius: 8px;
        font-size: 0.8rem;
        font-weight: 600;
        background: rgba(59, 130, 246, 0.1);
        color: #3b82f6;
    }

    .info-box {
        background-color: #f8fafc;
        padding: 12px 16px;
        border-radius: 8px;
        border: 1px solid #e2e8f0;
    }

    .btn-action-modern {
        padding: 8px 16px;
        border-radius: 8px;
        font-weight: 600;
        font-size: 0.9rem;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 8px;
        border: none;
        transition: all 0.3s ease;
        cursor: pointer;
    }
    
    .btn-approve { background: linear-gradient(135deg, #22c55e 0%, #16a34a 100%); color: white; }
    .btn-approve:hover { transform: translateY(-1px); box-shadow: 0 4px 12px rgba(34, 197, 94, 0.2); }
    
    .btn-reject { background: linear-gradient(135deg, #ef4444 0%, #dc2626 100%); color: white; }
    .btn-reject:hover { transform: translateY(-1px); box-shadow: 0 4px 12px rgba(239, 68, 68, 0.2); }
    
    .btn-pending { background: linear-gradient(135deg, #f59e0b 0%, #d97706 100%); color: white; }
    .btn-pending:hover { transform: translateY(-1px); box-shadow: 0 4px 12px rgba(245, 158, 11, 0.2); }
    
    .btn-delete-modern { background: rgba(239, 68, 68, 0.1); color: #ef4444; border: 1px solid rgba(239, 68, 68, 0.2); }
    .btn-delete-modern:hover { background: rgba(239, 68, 68, 0.15); }

    /* Animations */
    @keyframes fadeInUp {
        0% { opacity: 0; transform: translateY(20px); }
        100% { opacity: 1; transform: translateY(0); }
    }
    @keyframes slideDown {
        0% { opacity: 0; transform: translateY(-15px); }
        100% { opacity: 1; transform: translateY(0); }
    }
</style>

<div class="reports-container">

    <div class="page-header d-flex justify-content-between align-items-center mb-4">
        <div class="page-title">
            <h1>Report Details</h1>
            <p>View and manage report #{{ $report->id }}</p>
        </div>
        <div class="page-actions">
            @if(auth()->user()->role === 'seller')
                <a href="{{ route('seller.reports.index') }}" class="btn" style="background-color: var(--color-drawer-divider); color: var(--color-drawer-text);">
                    <i class="fa-solid fa-arrow-left-long"></i> Back to List
                </a>
            @else
                <a href="{{ route('admin.reports.index') }}" class="btn" style="background-color: var(--color-drawer-divider); color: var(--color-drawer-text);">
                    <i class="fa-solid fa-arrow-left-long"></i> Back to List
                </a>
            @endif
        </div>
    </div>

    <div style="display: grid; grid-template-columns: 2fr 1fr; gap: 16px;">
        <!-- Main Content -->
        <div>
            <!-- Report Information Card -->
            <div class="glass-card">
                <h3 class="section-title" style="margin-top: 0;"><i class="fa-solid fa-file-lines" style="color: #3b82f6;"></i> Report Information</h3>
                
                <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 16px; margin-bottom: 16px;">
                    <div>
                        <label class="info-label">Report ID</label>
                        <div class="info-value">#{{ $report->id }}</div>
                    </div>
                    
                    <div>
                        <label class="info-label">Created At</label>
                        <div class="info-value">{{ $report->created_at->format('d M Y, h:i A') }}</div>
                    </div>
                </div>

                <div style="border-top: 1px solid #f1f5f9; padding-top: 16px;">
                    <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 16px; margin-bottom: 16px;">
                        <div>
                            <label class="info-label">Report Type</label>
                            <div>
                                <span class="type-badge">
                                    {{ class_basename($report->reportable_type) }}
                                </span>
                            </div>
                        </div>

                        <div>
                            <label class="info-label">Reported Item ID</label>
                            <div class="info-value" style="display: inline-block; padding: 6px 12px; background: #f1f5f9; border-radius: 8px;">
                                #{{ $report->reportable_id }}
                            </div>
                        </div>
                    </div>

                    <div>
                        <label class="info-label">Last Updated</label>
                        <div style="font-weight: 500; color: #64748b; font-size: 0.95rem;">{{ $report->updated_at->format('d M Y, h:i A') }}</div>
                    </div>
                </div>
            </div>

            <!-- Reporter Information Card -->
            <div class="glass-card">
                <h3 class="section-title" style="margin-top: 0;"><i class="fa-solid fa-user" style="color: #8b5cf6;"></i> Customer Information</h3>
                
                <div style="display: flex; align-items: center; gap: 12px; margin-bottom: 16px;">
                    <div style="width: 48px; height: 48px; font-size: 1.15rem; font-weight: 600; background: linear-gradient(135deg, rgba(139, 92, 246, 0.1) 0%, rgba(139, 92, 246, 0.05) 100%); color: #8b5cf6; display: flex; align-items: center; justify-content: center; border-radius: 10px;">
                        {{ strtoupper(substr($report->user->name ?? 'U', 0, 1)) }}
                    </div>
                    <div>
                        <div class="info-value">{{ $report->user->name ?? 'Unknown' }}</div>
                        <div style="font-size: 0.85rem; color: #64748b;">{{ $report->user->email ?? 'N/A' }}</div>
                    </div>
                </div>

                <div style="border-top: 1px solid #f1f5f9; padding-top: 16px;">
                    <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 16px;">
                        <div>
                            <label class="info-label">Customer Since</label>
                            <div style="font-weight: 500; color: #334155; font-size: 1rem;">{{ optional($report->user->created_at)->format('d M Y') ?? 'N/A' }}</div>
                        </div>

                        <div>
                            <label class="info-label">Phone</label>
                            <div style="font-weight: 500; color: #334155; font-size: 1rem;">{{ $report->user->phone ?? 'N/A' }}</div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Reported Item Details Card -->
            @if($report->reportable)
            <div class="glass-card">
                <h3 class="section-title" style="margin-top: 0;"><i class="fa-solid fa-box-open" style="color: #ec4899;"></i> Reported Item Details ({{ class_basename($report->reportable_type) }})</h3>
                
                @if(class_basename($report->reportable_type) === 'Video')
                    <div style="display: flex; gap: 24px; flex-wrap: wrap;">
                        <div style="flex-shrink: 0;">
                            @if($report->reportable->thumbnail_url)
                            <a href="{{ route('admin.videos.show', $report->reportable_id) }}" style="position: relative; width: 120px; height: 180px; display: block; text-decoration: none; transition: transform 0.2s;" onmouseover="this.style.transform='scale(1.02)'" onmouseout="this.style.transform='scale(1)'">
                                <img src="{{ $report->reportable->thumbnail_url }}" onerror="this.onerror=null; this.src='https://placehold.co/120x180/e2e8f0/64748b?text=No+Thumb';" style="width: 100%; height: 100%; object-fit: cover; border-radius: 12px; border: 1px solid #e2e8f0; box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1);" alt="Video Thumbnail">
                                <div style="position: absolute; bottom: 8px; right: 8px; background: rgba(0,0,0,0.6); color: white; padding: 4px 8px; border-radius: 6px; font-size: 0.75rem; font-weight: 600;">
                                    <i class="fa-solid fa-play"></i>
                                </div>
                            </a>
                            @else
                            <a href="{{ route('admin.videos.show', $report->reportable_id) }}" style="width: 120px; height: 180px; background: #f1f5f9; border-radius: 12px; display: flex; align-items: center; justify-content: center; color: #94a3b8; border: 1px dashed #cbd5e1; text-decoration: none; transition: transform 0.2s; flex-direction: column; gap: 8px;" onmouseover="this.style.transform='scale(1.02)'" onmouseout="this.style.transform='scale(1)'">
                                <i class="fa-solid fa-video fa-2x"></i>
                                <span style="font-size: 0.75rem; font-weight: 600;">View Video</span>
                            </a>
                            @endif
                        </div>
                        <div style="flex: 1; min-width: 250px;">
                            <div class="info-value" style="margin-bottom: 16px; font-size: 1.1rem; color: #0f172a; line-height: 1.4;">
                                {{ $report->reportable->caption ?? 'No caption provided' }}
                            </div>
                            
                            <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(140px, 1fr)); gap: 16px; margin-bottom: 16px; background: #f8fafc; padding: 16px; border-radius: 12px; border: 1px solid #f1f5f9;">
                                <div>
                                    <label class="info-label" style="font-size: 0.75rem; margin-bottom: 4px;">Seller</label>
                                    <div class="info-value" style="font-size: 0.9rem;">
                                        @if($report->reportable->seller)
                                            <a href="{{ route('admin.customers.show', $report->reportable->seller_id) }}" style="color: #3b82f6; text-decoration: none;"><i class="fa-solid fa-store"></i> {{ Str::limit($report->reportable->seller->name, 20) }}</a>
                                        @else
                                            <span style="color: #94a3b8;">N/A</span>
                                        @endif
                                    </div>
                                </div>
                                <div>
                                    <label class="info-label" style="font-size: 0.75rem; margin-bottom: 4px;">Brand</label>
                                    <div class="info-value" style="font-size: 0.9rem;">
                                        @if($report->reportable->brand)
                                            <span style="color: #475569;"><i class="fa-solid fa-tag"></i> {{ Str::limit($report->reportable->brand->name, 20) }}</span>
                                        @else
                                            <span style="color: #94a3b8;">N/A</span>
                                        @endif
                                    </div>
                                </div>
                                <div>
                                    <label class="info-label" style="font-size: 0.75rem; margin-bottom: 4px;">Category</label>
                                    <div class="info-value" style="font-size: 0.9rem;">
                                        @if($report->reportable->category)
                                            <span style="color: #475569;"><i class="fa-solid fa-folder-open"></i> {{ Str::limit($report->reportable->category->name, 20) }}</span>
                                        @else
                                            <span style="color: #94a3b8;">N/A</span>
                                        @endif
                                    </div>
                                </div>
                                <div>
                                    <label class="info-label" style="font-size: 0.75rem; margin-bottom: 4px;">Status</label>
                                    <div class="info-value" style="font-size: 0.9rem;">
                                        <span class="type-badge" style="padding: 4px 8px; font-size: 0.75rem;">{{ ucfirst($report->reportable->status ?? 'Unknown') }}</span>
                                    </div>
                                </div>
                            </div>

                            <div style="display: flex; gap: 20px; flex-wrap: wrap;">
                                <div style="display: flex; align-items: center; gap: 6px; color: #475569; font-weight: 500;">
                                    <div style="width: 32px; height: 32px; border-radius: 50%; background: rgba(59, 130, 246, 0.1); display: flex; align-items: center; justify-content: center;"><i class="fa-solid fa-eye" style="color: #3b82f6;"></i></div>
                                    {{ number_format($report->reportable->views ?? 0) }} Views
                                </div>
                                <div style="display: flex; align-items: center; gap: 6px; color: #475569; font-weight: 500;">
                                    <div style="width: 32px; height: 32px; border-radius: 50%; background: rgba(239, 68, 68, 0.1); display: flex; align-items: center; justify-content: center;"><i class="fa-solid fa-heart" style="color: #ef4444;"></i></div>
                                    {{ number_format($report->reportable->likes ?? 0) }} Likes
                                </div>
                                <div style="display: flex; align-items: center; gap: 6px; color: #475569; font-weight: 500;">
                                    <div style="width: 32px; height: 32px; border-radius: 50%; background: rgba(16, 185, 129, 0.1); display: flex; align-items: center; justify-content: center;"><i class="fa-solid fa-share" style="color: #10b981;"></i></div>
                                    {{ number_format($report->reportable->shares ?? 0) }} Shares
                                </div>
                            </div>
                        </div>
                    </div>
                @elseif(class_basename($report->reportable_type) === 'User')
                    <div style="display: flex; align-items: center; gap: 16px;">
                        <div style="width: 50px; height: 50px; font-size: 1.2rem; font-weight: 600; background: #f1f5f9; color: #64748b; display: flex; align-items: center; justify-content: center; border-radius: 50%;">
                            {{ strtoupper(substr($report->reportable->name ?? 'U', 0, 1)) }}
                        </div>
                        <div>
                            <div class="info-value">{{ $report->reportable->name ?? 'Unknown' }}</div>
                            <div style="font-size: 0.9rem; color: #64748b;">{{ $report->reportable->email ?? 'N/A' }}</div>
                        </div>
                    </div>
                @else
                    <div class="info-box">
                        <p style="margin: 0; color: #64748b; font-size: 0.9rem;">Details for this item type are not explicitly defined. Item ID is <strong>#{{ $report->reportable_id }}</strong>.</p>
                    </div>
                @endif
            </div>
            @endif

        </div>

        <!-- Sidebar Actions -->
        <div>
            <!-- Report Content Card -->
            <div class="glass-card">
                <h3 class="section-title" style="margin-top: 0;"><i class="fa-solid fa-flag" style="color: #f59e0b;"></i> Report Reason & Details</h3>
                
                <div style="margin-bottom: 16px;">
                    <label class="info-label">Reason</label>
                    <div class="info-box" style="border-left-width: 4px; border-left-color: #f59e0b;">
                        <p style="font-weight: 600; color: #1e293b; margin: 0; font-size: 0.95rem;">{{ $report->reason }}</p>
                    </div>
                </div>

                <div>
                    <label class="info-label">Additional Details</label>
                    <div class="info-box">
                        @if($report->details)
                            <p style="color: #334155; line-height: 1.5; white-space: pre-wrap; word-break: break-word; margin: 0; font-size: 0.9rem;">{{ $report->details }}</p>
                        @else
                            <p style="color: #94a3b8; font-style: italic; margin: 0; font-size: 0.9rem;">No additional details provided.</p>
                        @endif
                    </div>
                </div>
            </div>
            <!-- Status Card -->
            <div class="glass-card">
                <h3 class="section-title" style="margin-top: 0;"><i class="fa-solid fa-circle-info" style="color: #10b981;"></i> Status & Actions</h3>
                
                <div style="margin-bottom: 16px;">
                    <label class="info-label">Current Status</label>
                    <div>
                        @if($report->status === 'pending')
                            <span style="background: rgba(245, 158, 11, 0.1); color: #d97706; display: inline-block; padding: 6px 12px; font-weight: 700; font-size: 0.8rem; text-transform: uppercase; letter-spacing: 0.5px; border-radius: 50px;">
                                <i class="fa-solid fa-hourglass-half"></i> Pending
                            </span>
                        @elseif($report->status === 'approved')
                            <span style="background: rgba(34, 197, 94, 0.1); color: #16a34a; display: inline-block; padding: 6px 12px; font-weight: 700; font-size: 0.8rem; text-transform: uppercase; letter-spacing: 0.5px; border-radius: 50px;">
                                <i class="fa-solid fa-check"></i> Approved
                            </span>
                        @else
                            <span style="background: rgba(239, 68, 68, 0.1); color: #dc2626; display: inline-block; padding: 6px 12px; font-weight: 700; font-size: 0.8rem; text-transform: uppercase; letter-spacing: 0.5px; border-radius: 50px;">
                                <i class="fa-solid fa-times"></i> Rejected
                            </span>
                        @endif
                    </div>
                </div>

                @if(auth()->user()->role === 'administrator')
                <div style="border-top: 1px solid #f1f5f9; padding-top: 16px;">
                    <label class="info-label">Report Actions</label>
                    
                    <div style="display: flex; flex-direction: column; gap: 8px;">
                        <button type="button" class="update-status-btn btn-action-modern btn-reject" data-status="rejected" style="width: 100%;">
                            <i class="fa-solid fa-ban"></i> Dismiss Report (Take No Action)
                        </button>

                        <button type="button" id="btn-issue-warning" class="btn-action-modern" style="background: #f59e0b; color: white; width: 100%;">
                            <i class="fa-solid fa-triangle-exclamation"></i> Issue Warning to Seller
                        </button>

                        <button type="button" id="btn-reduce-health" class="btn-action-modern" style="background: #3b82f6; color: white; width: 100%;">
                            <i class="fa-solid fa-heart-crack"></i> Reduce Health Score (-Points)
                        </button>

                        <button type="button" id="btn-suspend-seller" class="btn-action-modern" style="background: #ea580c; color: white; width: 100%;">
                            <i class="fa-solid fa-user-lock"></i> Suspend Seller Account
                        </button>

                        <button type="button" id="btn-ban-seller" class="btn-action-modern" style="background: #991b1b; color: white; width: 100%;">
                            <i class="fa-solid fa-user-slash"></i> Ban Seller Permanently
                        </button>
                    </div>
                </div>
                @endif
            </div>

            <!-- Navigation & Delete Card -->
            @if(auth()->user()->role === 'administrator')
            <div class="glass-card" style="border-color: rgba(239, 68, 68, 0.2); background: rgba(239, 68, 68, 0.02);">
                <h3 class="section-title" style="margin-top: 0; color: #dc2626;"><i class="fa-solid fa-shield-halved"></i> Danger Zone</h3>
                
                <div style="margin-bottom: 8px;">
                    <form action="{{ route('admin.reports.destroy', $report->id) }}" method="POST" id="deleteReportForm">
                        @csrf
                        @method('DELETE')
                        <button type="button" class="btn-action-modern btn-delete-modern ajax-action-btn" data-action="Delete" data-color="#ef4444" style="width: 100%;">
                            <i class="fa-solid fa-trash-can"></i> Delete Report
                        </button>
                    </form>
                </div>
            </div>
            @endif
        </div>
    </div>
</div>

@endsection

@section('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function() {
        // Update Status Buttons with AJAX
        const updateStatusBtns = document.querySelectorAll('.update-status-btn');
        
        updateStatusBtns.forEach(btn => {
            btn.addEventListener('click', function() {
                const status = this.getAttribute('data-status');
                const reportId = {{ $report->id }};
                
                Swal.fire({
                    title: 'Update Status?',
                    text: 'Are you sure you want to change the status to ' + status + '?',
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonColor: '#1a8ce0',
                    cancelButtonColor: '#6b7280',
                    confirmButtonText: 'Yes, update it!'
                }).then((result) => {
                    if (result.isConfirmed) {
                        // Show loading state
                        const originalContent = this.innerHTML;
                        const originalDisabled = this.disabled;
                        this.innerHTML = '<i class="fa-solid fa-spinner fa-spin"></i> Updating...';
                        this.disabled = true;
                        
                        fetch(`/reports/${reportId}/status`, {
                            method: 'POST',
                            headers: {
                                'Content-Type': 'application/json',
                                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.content || '{{ csrf_token() }}',
                                'X-Requested-With': 'XMLHttpRequest',
                            },
                    body: JSON.stringify({ status: status })
                })
                .then(response => {
                    if (!response.ok) throw new Error('Network response was not ok');
                    return response.json();
                })
                .then(data => {
                    if (data.success) {
                        showToast('Success', 'Status updated to ' + status.charAt(0).toUpperCase() + status.slice(1) + '!', 'success');
                        setTimeout(() => location.reload(), 1500);
                    } else {
                        this.innerHTML = originalContent;
                        this.disabled = originalDisabled;
                        showToast('Error', data.message || 'Failed to update status', 'error');
                    }
                })
                .catch(error => {
                    console.error('Error:', error);
                    this.innerHTML = originalContent;
                    this.disabled = originalDisabled;
                    showToast('Error', 'An error occurred while updating the status.', 'error');
                });
            });
        });

        // Moderation Action Handlers
        const reportId = {{ $report->id }};
        const csrfToken = document.querySelector('meta[name="csrf-token"]')?.content || '{{ csrf_token() }}';

        // 1. Issue Warning
        const btnIssueWarning = document.getElementById('btn-issue-warning');
        if (btnIssueWarning) {
            btnIssueWarning.addEventListener('click', function() {
                Swal.fire({
                    title: 'Issue Official Warning',
                    text: 'Please enter the warning notice message to send to the seller:',
                    input: 'textarea',
                    inputPlaceholder: 'Specify warning details...',
                    showCancelButton: true,
                    confirmButtonColor: '#f59e0b',
                    confirmButtonText: 'Send Warning',
                    inputValidator: (value) => { if (!value) return 'Warning message is required!'; }
                }).then((result) => {
                    if (result.isConfirmed) {
                        fetch(`/reports/${reportId}/issue-warning`, {
                            method: 'POST',
                            headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': csrfToken },
                            body: JSON.stringify({ message: result.value })
                        }).then(r => r.json()).then(data => {
                            if (data.success) {
                                showToast('Warning Issued', data.message, 'success');
                                setTimeout(() => location.reload(), 1500);
                            } else { showToast('Error', data.message, 'error'); }
                        });
                    }
                });
            });
        }

        // 2. Reduce Health
        const btnReduceHealth = document.getElementById('btn-reduce-health');
        if (btnReduceHealth) {
            btnReduceHealth.addEventListener('click', function() {
                Swal.fire({
                    title: 'Reduce Account Health Score',
                    html: `
                        <div style="text-align: left;">
                            <label style="font-weight: 600; display: block; margin-bottom: 6px;">Points to Deduct (1 - 100):</label>
                            <input id="swal-points" class="swal2-input" type="number" min="1" max="100" value="10" style="margin-bottom: 12px; width: 100%;">
                            <label style="font-weight: 600; display: block; margin-bottom: 6px;">Reason for Penalty:</label>
                            <textarea id="swal-reason" class="swal2-textarea" placeholder="Reason for health deduction..." style="margin-bottom: 0; width: 100%;"></textarea>
                        </div>
                    `,
                    showCancelButton: true,
                    confirmButtonColor: '#3b82f6',
                    confirmButtonText: 'Apply Penalty',
                    preConfirm: () => {
                        const points = document.getElementById('swal-points').value;
                        const reason = document.getElementById('swal-reason').value;
                        if (!points || points <= 0) { Swal.showValidationMessage('Valid points required!'); return false; }
                        if (!reason) { Swal.showValidationMessage('Reason required!'); return false; }
                        return { points: points, reason: reason };
                    }
                }).then((result) => {
                    if (result.isConfirmed) {
                        fetch(`/reports/${reportId}/reduce-health`, {
                            method: 'POST',
                            headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': csrfToken },
                            body: JSON.stringify(result.value)
                        }).then(r => r.json()).then(data => {
                            if (data.success) {
                                showToast('Health Reduced', data.message, 'success');
                                setTimeout(() => location.reload(), 1500);
                            } else { showToast('Error', data.message, 'error'); }
                        });
                    }
                });
            });
        }

        // 3. Suspend Seller
        const btnSuspendSeller = document.getElementById('btn-suspend-seller');
        if (btnSuspendSeller) {
            btnSuspendSeller.addEventListener('click', function() {
                Swal.fire({
                    title: 'Suspend Seller Account',
                    text: 'Please specify the suspension reason:',
                    input: 'textarea',
                    inputPlaceholder: 'Enter suspension reason...',
                    showCancelButton: true,
                    confirmButtonColor: '#ea580c',
                    confirmButtonText: 'Suspend Account',
                    inputValidator: (value) => { if (!value) return 'Reason required to suspend account!'; }
                }).then((result) => {
                    if (result.isConfirmed) {
                        fetch(`/reports/${reportId}/suspend-seller`, {
                            method: 'POST',
                            headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': csrfToken },
                            body: JSON.stringify({ reason: result.value })
                        }).then(r => r.json()).then(data => {
                            if (data.success) {
                                showToast('Seller Suspended', data.message, 'success');
                                setTimeout(() => location.reload(), 1500);
                            } else { showToast('Error', data.message, 'error'); }
                        });
                    }
                });
            });
        }

        // 4. Ban Seller
        const btnBanSeller = document.getElementById('btn-ban-seller');
        if (btnBanSeller) {
            btnBanSeller.addEventListener('click', function() {
                Swal.fire({
                    title: 'Ban Seller Account Permanently',
                    text: 'Warning: This will unpublish all seller content and permanently ban the seller. Enter reason:',
                    input: 'textarea',
                    inputPlaceholder: 'Enter permanent ban reason...',
                    showCancelButton: true,
                    confirmButtonColor: '#991b1b',
                    confirmButtonText: 'Yes, Ban Account Permanently',
                    inputValidator: (value) => { if (!value) return 'Reason required to ban account!'; }
                }).then((result) => {
                    if (result.isConfirmed) {
                        fetch(`/reports/${reportId}/ban-seller`, {
                            method: 'POST',
                            headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': csrfToken },
                            body: JSON.stringify({ reason: result.value })
                        }).then(r => r.json()).then(data => {
                            if (data.success) {
                                showToast('Seller Banned', data.message, 'success');
                                setTimeout(() => location.reload(), 1500);
                            } else { showToast('Error', data.message, 'error'); }
                        });
                    }
                });
            });
        }

        // Elegant Toast Notification System (reused from index)
        function showToast(title, message, type) {
            const toast = document.createElement('div');
            const bgColor = type === 'success' ? '#10b981' : '#ef4444';
            const icon = type === 'success' ? 'fa-check-circle' : 'fa-exclamation-circle';
            
            toast.style.cssText = `
                position: fixed;
                bottom: 24px;
                right: 24px;
                background: white;
                border-left: 4px solid ${bgColor};
                padding: 16px 24px;
                border-radius: 12px;
                box-shadow: 0 10px 25px rgba(0,0,0,0.1);
                display: flex;
                align-items: center;
                gap: 12px;
                z-index: 9999;
                transform: translateY(20px);
                opacity: 0;
                transition: all 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275);
                font-family: 'Inter', sans-serif;
            `;
            
            toast.innerHTML = `
                <i class="fa-solid ${icon}" style="color: ${bgColor}; font-size: 1.25rem;"></i>
                <div>
                    <h4 style="margin: 0; font-size: 0.95rem; font-weight: 700; color: #1e293b;">${title}</h4>
                    <p style="margin: 2px 0 0; font-size: 0.85rem; color: #64748b;">${message}</p>
                </div>
            `;
            
            document.body.appendChild(toast);
            
            requestAnimationFrame(() => {
                toast.style.transform = 'translateY(0)';
                toast.style.opacity = '1';
            });
            
            setTimeout(() => {
                toast.style.transform = 'translateY(20px) scale(0.95)';
                toast.style.opacity = '0';
                setTimeout(() => toast.remove(), 400);
            }, 4000);
        }
    });
</script>

<script src="{{ public_asset('js/admin-ajax-form.js') }}"></script>
<script>
    // Global ajax form override to redirect for delete on the show page
    $(document).ajaxSuccess(function(event, xhr, settings) {
        if (settings.type === 'DELETE') {
            setTimeout(function() {
                window.location.href = '{{ route("admin.reports.index") }}';
            }, 1500);
        }
    });
</script>
@endsection
