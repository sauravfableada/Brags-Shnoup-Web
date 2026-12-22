@extends('layouts.admin')

@section('styles')
<style>
    .comments-header-card {
        background: #ffffff;
        border-radius: 16px;
        padding: 24px;
        box-shadow: 0 4px 20px rgba(0,0,0,0.04);
        margin-bottom: 24px;
        border: 1px solid #f1f5f9;
    }
    .comments-header-title {
        font-size: 1.5rem;
        font-weight: 700;
        color: #0f172a;
        margin-bottom: 4px;
        display: flex;
        align-items: center;
        gap: 12px;
    }
    .comments-header-icon {
        width: 44px;
        height: 44px;
        background: #eff6ff;
        color: #2563eb;
        border-radius: 12px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 1.2rem;
    }
    .comments-header-sub {
        color: #64748b;
        font-size: 0.95rem;
        margin-bottom: 20px;
    }
    .comments-nav-tabs {
        display: flex;
        gap: 12px;
        border-bottom: 2px solid #e2e8f0;
        padding-bottom: 0;
        overflow-x: auto;
    }
    .comments-tab-item {
        padding: 12px 18px;
        font-weight: 600;
        font-size: 0.95rem;
        color: #64748b;
        text-decoration: none;
        border-bottom: 3px solid transparent;
        margin-bottom: -2px;
        transition: all 0.2s ease;
        display: flex;
        align-items: center;
        gap: 8px;
    }
    .comments-tab-item:hover {
        color: #2563eb;
        text-decoration: none;
    }
    .comments-tab-item.active {
        color: #2563eb;
        border-bottom-color: #2563eb;
    }
    .tab-badge {
        background: #f1f5f9;
        color: #475569;
        font-size: 0.75rem;
        font-weight: 700;
        padding: 2px 8px;
        border-radius: 12px;
    }
    .comments-tab-item.active .tab-badge {
        background: #dbeafe;
        color: #1d4ed8;
    }

    .comment-card {
        background: #ffffff;
        border-radius: 16px;
        padding: 20px;
        margin-bottom: 20px;
        box-shadow: 0 4px 16px rgba(0,0,0,0.03);
        border: 1px solid #e2e8f0;
        transition: transform 0.2s ease, box-shadow 0.2s ease;
    }
    .comment-card:hover {
        box-shadow: 0 6px 20px rgba(0,0,0,0.06);
    }
    .shnoup-banner-header {
        background: #f8fafc;
        border-radius: 12px;
        padding: 10px 14px;
        display: flex;
        align-items: center;
        gap: 12px;
        margin-bottom: 16px;
        border: 1px solid #f1f5f9;
    }
    .shnoup-banner-thumb {
        width: 38px;
        height: 38px;
        border-radius: 8px;
        object-fit: cover;
        background: #cbd5e1;
    }
    .shnoup-banner-label {
        font-size: 0.78rem;
        color: #64748b;
        text-transform: uppercase;
        font-weight: 600;
        letter-spacing: 0.03em;
    }
    .shnoup-banner-title {
        font-size: 0.95rem;
        font-weight: 700;
        color: #0f172a;
        margin-top: 1px;
    }

    .user-profile-row {
        display: flex;
        align-items: center;
        gap: 12px;
        margin-bottom: 14px;
    }
    .user-avatar {
        width: 44px;
        height: 44px;
        border-radius: 50%;
        object-fit: cover;
        background: #e2e8f0;
    }
    .user-info-name {
        font-weight: 700;
        font-size: 1rem;
        color: #0f172a;
    }
    .user-info-time {
        font-size: 0.82rem;
        color: #94a3b8;
        margin-left: auto;
    }

    .comment-bubble {
        background: #f8fafc;
        border: 1px solid #e2e8f0;
        border-radius: 14px;
        padding: 14px 18px;
        font-size: 0.95rem;
        color: #1e293b;
        line-height: 1.5;
        margin-bottom: 16px;
    }

    .official-response-box {
        background: #eff6ff;
        border: 1px solid #bfdbfe;
        border-radius: 14px;
        padding: 14px 18px;
        margin-top: 14px;
    }
    .official-response-header {
        display: flex;
        align-items: center;
        gap: 8px;
        font-size: 0.85rem;
        font-weight: 700;
        color: #2563eb;
        margin-bottom: 6px;
    }
    .official-response-text {
        font-size: 0.92rem;
        color: #1e3a8a;
        line-height: 1.5;
    }

    .comment-actions {
        display: flex;
        justify-content: flex-end;
        gap: 10px;
        margin-top: 14px;
    }
    .btn-report {
        background: #ffffff;
        border: 1px solid #cbd5e1;
        color: #475569;
        font-weight: 600;
        border-radius: 20px;
        padding: 8px 18px;
        font-size: 0.88rem;
        transition: all 0.2s ease;
    }
    .btn-report:hover {
        background: #f8fafc;
        border-color: #ef4444;
        color: #ef4444;
    }
    .btn-reply {
        background: #0284c7;
        border: none;
        color: #ffffff;
        font-weight: 600;
        border-radius: 20px;
        padding: 8px 22px;
        font-size: 0.88rem;
        box-shadow: 0 4px 12px rgba(2, 132, 199, 0.25);
        transition: all 0.2s ease;
    }
    .btn-reply:hover {
        background: #0369a1;
        color: #ffffff;
        transform: translateY(-1px);
        box-shadow: 0 6px 16px rgba(2, 132, 199, 0.35);
    }
</style>
@endsection

@section('content')
<div class="container-fluid py-4">
    <!-- Header Card with Tabs -->
    <div class="comments-header-card">
        <div class="comments-header-title">
            <div class="comments-header-icon">
                <i class="fa-solid fa-comments"></i>
            </div>
            <span>Seller Comments &amp; Replies</span>
        </div>
        <div class="comments-header-sub">
            Engage with buyers &amp; manage customer feedback on your SHNOUPs
        </div>

        <div class="comments-nav-tabs">
            <a href="{{ route('seller.comments.index', ['filter' => 'all']) }}" class="comments-tab-item {{ $currentFilter === 'all' ? 'active' : '' }}">
                <span>All Comments</span>
                <span class="tab-badge">{{ $counts['all'] }}</span>
            </a>
            <a href="{{ route('seller.comments.index', ['filter' => 'unreplied']) }}" class="comments-tab-item {{ $currentFilter === 'unreplied' ? 'active' : '' }}">
                <span>Unreplied</span>
                @if($counts['unreplied'] > 0)
                    <span class="tab-badge" style="background: #fee2e2; color: #dc2626;">{{ $counts['unreplied'] }}</span>
                @else
                    <span class="tab-badge">0</span>
                @endif
            </a>
            <a href="{{ route('seller.comments.index', ['filter' => 'replied']) }}" class="comments-tab-item {{ $currentFilter === 'replied' ? 'active' : '' }}">
                <span>Replied</span>
                <span class="tab-badge">{{ $counts['replied'] }}</span>
            </a>
            <a href="{{ route('seller.comments.index', ['filter' => 'reported']) }}" class="comments-tab-item {{ $currentFilter === 'reported' ? 'active' : '' }}">
                <span>Reported</span>
                <span class="tab-badge">{{ $counts['reported'] }}</span>
            </a>
        </div>
    </div>

    <!-- Alerts -->
    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            <i class="fa-solid fa-circle-check mr-2"></i> {{ session('success') }}
            <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                <span aria-hidden="true">&times;</span>
            </button>
        </div>
    @endif
    @if(session('error'))
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            <i class="fa-solid fa-triangle-exclamation mr-2"></i> {{ session('error') }}
            <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                <span aria-hidden="true">&times;</span>
            </button>
        </div>
    @endif

    <!-- Comments List -->
    @if(empty($comments))
        <div class="card text-center py-5 shadow-sm border-0" style="border-radius: 16px;">
            <div class="card-body">
                <i class="fa-regular fa-comment-dots fa-3x text-muted mb-3"></i>
                <h5 class="font-weight-bold text-dark">No comments found</h5>
                <p class="text-muted">There are currently no customer comments matching this filter.</p>
            </div>
        </div>
    @else
        @foreach($comments as $item)
            <div class="comment-card">
                <!-- SHNOUP Banner Header -->
                <div class="shnoup-banner-header">
                    @if(!empty($item['video_thumbnail']))
                        <img src="{{ $item['video_thumbnail'] }}" alt="SHNOUP" class="shnoup-banner-thumb">
                    @else
                        <div class="shnoup-banner-thumb d-flex align-items-center justify-content-center text-secondary">
                            <i class="fa-solid fa-film"></i>
                        </div>
                    @endif
                    <div>
                        <div class="shnoup-banner-label">Comment on your SHNOUP:</div>
                        <div class="shnoup-banner-title">{{ $item['video_title'] }}</div>
                    </div>
                </div>

                <!-- User Profile Row -->
                <div class="user-profile-row">
                    @if(!empty($item['user_avatar']))
                        <img src="{{ $item['user_avatar'] }}" alt="{{ $item['user_name'] }}" class="user-avatar">
                    @else
                        <div class="user-avatar d-flex align-items-center justify-content-center text-primary font-weight-bold">
                            {{ strtoupper(substr($item['user_name'], 0, 1)) }}
                        </div>
                    @endif
                    <div class="user-info-name">{{ $item['user_name'] }}</div>
                    <div class="user-info-time">{{ $item['time_ago'] }}</div>
                </div>

                <!-- Customer Comment Bubble -->
                <div class="comment-bubble">
                    {{ $item['comment'] }}
                </div>

                <!-- Official Response if Replied -->
                @if($item['is_replied'] && !empty($item['reply']))
                    <div class="official-response-box">
                        <div class="official-response-header">
                            <i class="fa-solid fa-reply"></i>
                            <span>{{ $item['reply']['badge_label'] }}</span>
                            <span class="ml-auto text-muted font-weight-normal" style="font-size: 0.8rem;">{{ $item['reply']['time_ago'] }}</span>
                        </div>
                        <div class="official-response-text">
                            {{ $item['reply']['comment'] }}
                        </div>
                    </div>
                @endif

                <!-- Actions Bar -->
                <div class="comment-actions">
                    @if(!$item['is_reported'])
                        <button class="btn btn-report" onclick="openReportModal('{{ $item['id'] }}')">
                            <i class="fa-regular fa-flag mr-1"></i> Report to Admin
                        </button>
                    @else
                        <span class="badge badge-warning py-2 px-3 align-self-center" style="border-radius: 16px; font-weight: 600;">
                            <i class="fa-solid fa-flag mr-1"></i> Reported to Admin
                        </span>
                    @endif

                    @if(!$item['is_replied'])
                        <button class="btn btn-reply" onclick="openReplyModal('{{ $item['id'] }}', '{{ e($item['user_name']) }}', '{{ e($item['comment']) }}')">
                            <i class="fa-solid fa-reply mr-1"></i> Reply Direct
                        </button>
                    @else
                        <button class="btn btn-outline-primary btn-sm rounded-pill font-weight-bold px-3 ml-2" onclick="openReplyModal('{{ $item['id'] }}', '{{ e($item['user_name']) }}', '{{ e($item['comment']) }}', '{{ e($item['reply']['comment']) }}')">
                            <i class="fa-solid fa-pen mr-1"></i> Edit Reply
                        </button>
                    @endif
                </div>
            </div>
        @endforeach

        <!-- Pagination -->
        @if($pagination['last_page'] > 1)
            <div class="d-flex justify-content-center mt-4">
                <nav>
                    <ul class="pagination">
                        @for($i = 1; $i <= $pagination['last_page']; $i++)
                            <li class="page-item {{ $pagination['current_page'] == $i ? 'active' : '' }}">
                                <a class="page-link" href="{{ route('seller.comments.index', ['filter' => $currentFilter, 'page' => $i]) }}">{{ $i }}</a>
                            </li>
                        @endfor
                    </ul>
                </nav>
            </div>
        @endif
    @endif
</div>

<!-- Reply Modal -->
<div class="modal fade" id="replyModal" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" role="document">
        <div class="modal-content" style="border-radius: 20px; border: none;">
            <form id="replyForm" method="POST" action="">
                @csrf
                <div class="modal-header border-0 pb-0">
                    <h5 class="modal-title font-weight-bold text-dark"><i class="fa-solid fa-reply text-primary mr-2"></i> Reply to Customer</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body py-3">
                    <div class="p-3 bg-light rounded-lg mb-3 border">
                        <small class="text-muted font-weight-bold d-block mb-1" id="replyCustomerName">Customer Comment:</small>
                        <span class="text-dark font-italic" id="replyCustomerText"></span>
                    </div>

                    <div class="form-group mb-0">
                        <label for="replyCommentText" class="font-weight-bold text-dark">Your Official Response:</label>
                        <textarea class="form-control" id="replyCommentText" name="comment" rows="4" placeholder="Type your response to the customer..." required style="border-radius: 12px;"></textarea>
                    </div>
                </div>
                <div class="modal-footer border-0 pt-0">
                    <button type="button" class="btn btn-light rounded-pill px-4" data-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary rounded-pill px-4 font-weight-bold">Post Official Reply</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Report Modal -->
<div class="modal fade" id="reportModal" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" role="document">
        <div class="modal-content" style="border-radius: 20px; border: none;">
            <form id="reportForm" method="POST" action="">
                @csrf
                <div class="modal-header border-0 pb-0">
                    <h5 class="modal-title font-weight-bold text-danger"><i class="fa-solid fa-flag mr-2"></i> Report Comment to Admin</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body py-3">
                    <div class="form-group">
                        <label for="reportReason" class="font-weight-bold text-dark">Reason for Report:</label>
                        <select class="form-control" id="reportReason" name="reason" style="border-radius: 10px;">
                            <option value="Inappropriate content">Inappropriate / Offensive Language</option>
                            <option value="Spam or Misleading">Spam or Misleading Information</option>
                            <option value="Harassment">Harassment or Abuse</option>
                            <option value="Other">Other Violation</option>
                        </select>
                    </div>
                    <div class="form-group mb-0">
                        <label for="reportDetails" class="font-weight-bold text-dark">Additional Details (Optional):</label>
                        <textarea class="form-control" id="reportDetails" name="details" rows="3" placeholder="Provide extra context for the moderation team..." style="border-radius: 10px;"></textarea>
                    </div>
                </div>
                <div class="modal-footer border-0 pt-0">
                    <button type="button" class="btn btn-light rounded-pill px-4" data-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-danger rounded-pill px-4 font-weight-bold">Submit Report</button>
                </div>
            </form>
        </div>
    </div>
</div>

@endsection

@section('scripts')
<script>
    function openReplyModal(commentId, customerName, customerComment, existingReply = '') {
        document.getElementById('replyForm').action = '/seller/comments/' + commentId + '/reply';
        document.getElementById('replyCustomerName').innerText = 'Comment from ' + customerName + ':';
        document.getElementById('replyCustomerText').innerText = '"' + customerComment + '"';
        document.getElementById('replyCommentText').value = existingReply || '';
        $('#replyModal').modal('show');
    }

    function openReportModal(commentId) {
        document.getElementById('reportForm').action = '/seller/comments/' + commentId + '/report';
        $('#reportModal').modal('show');
    }
</script>
@endsection
