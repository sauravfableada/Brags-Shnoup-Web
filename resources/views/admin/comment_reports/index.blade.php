@extends('layouts.app')

@section('content')
<div class="page-header d-flex justify-content-between align-items-center mb-4">
    <div class="page-title">
        <h1>Comment Moderation & Reports</h1>
        <p>Review and moderate user-reported comments across SHNOUP videos.</p>
    </div>
</div>

<div class="card glass-card p-4 mb-4">
    <form method="GET" action="{{ route('admin.comment-reports.index') }}" class="form-row align-items-center">
        <div class="col-md-4 mb-2">
            <input type="text" name="search" class="form-control" placeholder="Search comment text, reason..." value="{{ $search }}">
        </div>
        <div class="col-md-3 mb-2">
            <select name="status" class="form-control" onchange="this.form.submit()">
                <option value="all" {{ $status == 'all' ? 'selected' : '' }}>All Statuses</option>
                <option value="pending" {{ $status == 'pending' ? 'selected' : '' }}>Pending Review</option>
                <option value="actioned" {{ $status == 'actioned' ? 'selected' : '' }}>Actioned (Deleted)</option>
                <option value="dismissed" {{ $status == 'dismissed' ? 'selected' : '' }}>Dismissed</option>
            </select>
        </div>
        <div class="col-md-2 mb-2">
            <button type="submit" class="btn btn-primary btn-block"><i class="fa-solid fa-filter"></i> Filter</button>
        </div>
    </form>
</div>

<div class="card glass-card p-0">
    <div class="table-responsive">
        <table class="table table-hover mb-0" style="vertical-align: middle;">
            <thead class="thead-light">
                <tr>
                    <th>Report ID</th>
                    <th>Reported Comment</th>
                    <th>Video</th>
                    <th>Reported By</th>
                    <th>Reason</th>
                    <th>Status</th>
                    <th>Date</th>
                    <th style="text-align: right;">Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($reports as $report)
                    <tr>
                        <td><strong>#{{ $report->id }}</strong></td>
                        <td style="max-width: 250px;">
                            @if($report->comment)
                                <div style="font-weight: 600; color: #0f172a; word-break: break-word;">
                                    "{{ $report->comment->comment }}"
                                </div>
                                <small class="text-muted">By: {{ optional($report->comment->user)->name ?? 'User #' . $report->comment->user_id }}</small>
                            @else
                                <span class="badge badge-secondary">Comment Deleted</span>
                            @endif
                        </td>
                        <td>
                            @if(optional($report->comment)->video)
                                <a href="{{ route('admin.videos.show', $report->comment->video->id) }}" target="_blank" style="font-size: 0.85rem; font-weight: 600; color: #2563eb;">
                                    {{ Str::limit($report->comment->video->caption ?: 'Video #' . $report->comment->video->id, 25) }}
                                </a>
                            @else
                                <span class="text-muted">N/A</span>
                            @endif
                        </td>
                        <td>
                            {{ optional($report->user)->name ?? 'Anonymous' }}
                        </td>
                        <td>
                            <span class="badge badge-warning" style="font-size: 0.75rem; background: #fff3cd; color: #856404; padding: 4px 8px; border-radius: 6px;">
                                {{ $report->reason }}
                            </span>
                            @if($report->details)
                                <div style="font-size: 0.75rem; color: #64748b; margin-top: 2px;">{{ $report->details }}</div>
                            @endif
                        </td>
                        <td>
                            @if($report->status === 'pending')
                                <span class="badge badge-danger" style="background: #fef2f2; color: #dc2626; padding: 4px 8px; border-radius: 6px; font-weight: 700;">Pending</span>
                            @elseif($report->status === 'actioned')
                                <span class="badge badge-success" style="background: #f0fdf4; color: #16a34a; padding: 4px 8px; border-radius: 6px; font-weight: 700;">Deleted</span>
                            @else
                                <span class="badge badge-secondary" style="padding: 4px 8px; border-radius: 6px;">Dismissed</span>
                            @endif
                        </td>
                        <td style="font-size: 0.8rem; color: #64748b;">
                            {{ $report->created_at->format('M d, Y H:i') }}
                        </td>
                        <td style="text-align: right;">
                            @if($report->status === 'pending' && $report->comment)
                                <form action="{{ route('admin.comment-reports.destroy-comment', $report->id) }}" method="POST" style="display: inline-block;" onsubmit="return confirm('Are you sure you want to delete this inappropriate comment?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-danger" title="Delete Comment">
                                        <i class="fa-solid fa-trash"></i> Delete Comment
                                    </button>
                                </form>

                                <form action="{{ route('admin.comment-reports.dismiss', $report->id) }}" method="POST" style="display: inline-block;">
                                    @csrf
                                    <button type="submit" class="btn btn-sm btn-secondary" title="Dismiss Report">
                                        <i class="fa-solid fa-check"></i> Dismiss
                                    </button>
                                </form>
                            @else
                                <span class="text-muted" style="font-size: 0.8rem;">Completed</span>
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="8" class="text-center py-4 text-muted" style="font-style: italic;">
                            No reported comments found.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    @if($reports->hasPages())
        <div class="p-3 border-top">
            {{ $reports->links() }}
        </div>
    @endif
</div>
@endsection
