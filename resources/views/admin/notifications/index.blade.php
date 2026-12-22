@extends('layouts.app')

@section('content')
<style>
    @media (max-width: 767px) {
        .page-header {
            flex-direction: column !important;
            align-items: flex-start !important;
            gap: 16px;
        }
        .page-actions, .page-actions form, .page-actions button {
            width: 100% !important;
            text-align: center;
            justify-content: center;
        }
        .notif-page-tabs {
            flex-wrap: wrap !important;
            gap: 10px;
        }
        .notif-tab-btn {
            flex: 1 1 100%;
            justify-content: center;
        }
        .notif-page-item {
            flex-direction: column !important;
            align-items: flex-start !important;
            gap: 15px !important;
            padding: 16px !important;
        }
        .notif-page-icon-wrap {
            margin-right: 0 !important;
            margin-bottom: 5px;
        }
        .notif-page-top {
            flex-direction: column !important;
            align-items: flex-start !important;
            gap: 8px !important;
        }
        .notif-page-time {
            margin-left: 0 !important;
        }
        .notif-page-actions {
            flex-wrap: wrap !important;
            gap: 10px !important;
            margin-top: 15px !important;
        }
        .notif-page-actions a, .notif-page-actions form, .notif-page-actions button {
            width: 100% !important;
            text-align: center !important;
            justify-content: center !important;
            margin-right: 0 !important;
            display: flex !important;
        }
    }
</style>
<div class="page-header">
    <div class="page-title">
        <h1><i class="fa-solid fa-bell" style="color: var(--color-primary-blue); margin-right: 10px;"></i>Notifications</h1>
        <p>Manage all your system notifications in one place.</p>
    </div>
    <div class="page-actions" style="display: flex; gap: 12px; align-items: center;">
        @if($unreadCount > 0)
        <form method="POST" action="{{ route('notifications.read-all') }}">
            @csrf
            <button type="submit" class="btn btn-outline-blue" id="markAllReadBtn">
                <i class="fa-solid fa-check-double"></i> Mark All as Read
            </button>
        </form>
        @endif
    </div>
</div>

{{-- Alert Messages --}}

{{-- Filter Tabs --}}
<div class="notif-page-tabs">
    <a href="{{ route('notifications.index') }}" class="notif-tab-btn {{ $filter === 'all' ? 'active' : '' }}">
        All Notifications
        <span class="notif-tab-count">{{ $notifications->total() }}</span>
    </a>
    <a href="{{ route('notifications.index', ['filter' => 'unread']) }}" class="notif-tab-btn {{ $filter === 'unread' ? 'active' : '' }}">
        Unread
        @if($unreadCount > 0)
            <span class="notif-tab-count unread">{{ $unreadCount }}</span>
        @endif
    </a>
</div>

{{-- Notifications List --}}
<div class="card" style="padding: 0; overflow: hidden;">
    @if($notifications->isEmpty())
        <div class="notif-page-empty">
            <div class="notif-page-empty-icon">
                <i class="fa-solid fa-bell-slash"></i>
            </div>
            <h3>{{ $filter === 'unread' ? 'No unread notifications' : 'No notifications yet' }}</h3>
            <p>{{ $filter === 'unread' ? 'You\'re all caught up! All notifications have been read.' : 'When you receive notifications, they\'ll appear here.' }}</p>
            @if($filter === 'unread')
                <a href="{{ route('notifications.index') }}" class="btn btn-primary" style="margin-top: 16px;">View All</a>
            @endif
        </div>
    @else
        <div class="notif-page-list">
            @foreach($notifications as $notification)
            <div class="notif-page-item {{ $notification->is_read ? '' : 'unread' }}" id="notif-{{ $notification->id }}">
                {{-- Type Icon --}}
                <div class="notif-page-icon-wrap notif-type-{{ $notification->type_css_class }}">
                    <i class="{{ $notification->default_icon }}"></i>
                </div>

                {{-- Content --}}
                <div class="notif-page-content">
                    <div class="notif-page-top">
                        <div>
                            <span class="notif-page-title">{{ $notification->title }}</span>
                            @if(!$notification->is_read)
                                <span class="notif-page-unread-dot">New</span>
                            @endif
                        </div>
                        <span class="notif-page-time">
                            <i class="fa-regular fa-clock"></i> {{ $notification->created_at->diffForHumans() }}
                        </span>
                    </div>
                    <p class="notif-page-message">{{ $notification->message }}</p>
                    <div class="notif-page-actions">
                        @if($notification->action_url)
                            <a href="{{ $notification->action_url }}" class="notif-action-link">
                                {{ $notification->action_label ?? 'View Details' }} <i class="fa-solid fa-arrow-right"></i>
                            </a>
                        @endif
                        @if(!$notification->is_read)
                            <form method="POST" action="{{ route('notifications.read', $notification->id) }}" style="display: inline;">
                                @csrf
                                <button type="submit" class="notif-action-btn-read">
                                    <i class="fa-solid fa-check"></i> Mark as Read
                                </button>
                            </form>
                        @endif
                        <form method="POST" action="{{ route('notifications.destroy', $notification->id) }}" style="display: inline;" onsubmit="return confirmDelete(event, this, 'Delete this notification?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="notif-action-btn-delete">
                                <i class="fa-solid fa-trash"></i>
                            </button>
                        </form>
                    </div>
                </div>
            </div>
            @endforeach
        </div>

        {{-- Pagination --}}
        @if($notifications->hasPages())
        <div class="notif-pagination mt-4 p-3 d-flex justify-content-center">
            {{ $notifications->links('pagination::bootstrap-4') }}
        </div>
        @endif
    @endif
</div>

@endsection

@section('scripts')
<script>
    function confirmDelete(event, form, message) {
        event.preventDefault();
        Swal.fire({
            title: 'Are you sure?',
            text: message,
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#1a8ce0',
            cancelButtonColor: '#64748b',
            confirmButtonText: 'Yes, delete it!'
        }).then((result) => {
            if (result.isConfirmed) {
                form.submit();
            }
        });
        return false;
    }
</script>
@endsection
