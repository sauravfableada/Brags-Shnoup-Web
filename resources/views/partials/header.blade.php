<header class="admin-header">
    <div style="display: flex; align-items: center; gap: 20px;">
        <button id="sidebarToggle"
            style="background: none; border: none; font-size: 1.2rem; cursor: pointer; color: var(--color-secondary-text);">
            <i class="fa-solid fa-bars"></i>
        </button>
    </div>

    <div class="header-actions">
        <!-- <div class="action-icon">
            <i class="fa-solid fa-moon"></i>
        </div> -->

        @if(auth()->check() && auth()->user()->role === 'seller')
        @php
            $user = auth()->user();
            $subStatus = $user->vendor_subscription_active;
            $expiry = $user->vendor_subscription_expiry;
            $planName = $user->vendor_subscription_plan ?: 'Free Plan';
            
            // Resolve visual state
            $badgeText = 'Subscribe Now';
            $badgeClass = 'info'; // blue / info
            $badgeIcon = 'fa-solid fa-circle-plus';
            $badgeStyle = 'background-color: rgba(59, 130, 246, 0.1); color: var(--color-primary-blue); border: 1px solid rgba(59, 130, 246, 0.2);';

            if ($subStatus === 'active' || $subStatus === 'yes') {
                if ($expiry && now()->gt($expiry)) {
                    $badgeText = $planName . ' - Expired';
                    $badgeClass = 'danger';
                    $badgeIcon = 'fa-solid fa-circle-xmark';
                    $badgeStyle = 'background-color: rgba(239, 68, 68, 0.1); color: var(--color-error); border: 1px solid rgba(239, 68, 68, 0.2);';
                } else {
                    $badgeText = $planName . ' - Active';
                    $badgeClass = 'success';
                    $badgeIcon = 'fa-solid fa-crown';
                    $badgeStyle = 'background-color: rgba(16, 185, 129, 0.1); color: var(--color-success); border: 1px solid rgba(16, 185, 129, 0.2);';
                }
            } elseif ($subStatus === 'cancelled') {
                if ($expiry && now()->lt($expiry)) {
                    $badgeText = $planName . ' - Cancelled';
                    $badgeClass = 'warning';
                    $badgeIcon = 'fa-solid fa-triangle-exclamation';
                    $badgeStyle = 'background-color: rgba(245, 158, 11, 0.1); color: var(--color-warning); border: 1px solid rgba(245, 158, 11, 0.2);';
                } else {
                    $badgeText = $planName . ' - Expired';
                    $badgeClass = 'danger';
                    $badgeIcon = 'fa-solid fa-circle-xmark';
                    $badgeStyle = 'background-color: rgba(239, 68, 68, 0.1); color: var(--color-error); border: 1px solid rgba(239, 68, 68, 0.2);';
                }
            } elseif ($expiry && now()->gt($expiry)) {
                $badgeText = $planName . ' - Expired';
                $badgeClass = 'danger';
                $badgeIcon = 'fa-solid fa-circle-xmark';
                $badgeStyle = 'background-color: rgba(239, 68, 68, 0.1); color: var(--color-error); border: 1px solid rgba(239, 68, 68, 0.2);';
            }
        @endphp
        <div style="margin-right: 15px; display: flex; align-items: center;">
            @if($badgeText === 'Subscribe Now')
                <a href="{{ url('/pricing') }}" style="padding: 8px 18px; font-size: 0.85rem; border-radius: 8px; font-weight: 700; display: inline-flex; align-items: center; gap: 6px; cursor: pointer; background-color: var(--color-accent-orange); color: white; border: none; text-decoration: none; box-shadow: 0 4px 6px rgba(245, 158, 11, 0.25); transition: all 0.2s ease;">
                    <i class="fa-solid fa-crown" style="font-size: 0.8rem; color: #fff;"></i> Subscribe Now
                </a>
            @elseif($badgeText === 'Subscription Expired')
                <a href="{{ url('/pricing') }}" style="padding: 8px 18px; font-size: 0.85rem; border-radius: 8px; font-weight: 700; display: inline-flex; align-items: center; gap: 6px; cursor: pointer; background-color: rgba(239, 68, 68, 0.1); color: var(--color-error); border: 1px solid rgba(239, 68, 68, 0.2); text-decoration: none; transition: all 0.2s ease;">
                    <i class="fa-solid fa-circle-xmark" style="font-size: 0.8rem;"></i> Subscription Expired
                </a>
            @else
                <button id="headerSubBadgeBtn" onclick="toggleSubPopup(event)" style="border: none; background: none; padding: 0; cursor: pointer; display: flex; align-items: center; gap: 6px;">
                    <span class="status-badge {{ $badgeClass }}" style="padding: 8px 18px; font-size: 0.85rem; border-radius: 8px; font-weight: 700; display: inline-flex; align-items: center; gap: 6px; cursor: pointer; {!! $badgeStyle !!}">
                        <i class="{{ $badgeIcon }}" style="{{ $badgeClass === 'success' ? 'color: #eab308;' : '' }}"></i> {{ $badgeText }}
                    </span>
                </button>
            @endif
        </div>
        @endif

        {{-- ===== NOTIFICATION BELL WITH DROPDOWN ===== --}}
        <div class="action-icon notif-wrapper" id="notifWrapper">
            <i class="fa-solid fa-bell" id="notifBell"></i>
            <span class="notification-badge" id="notifBadge" style="display: none;">0</span>

            {{-- Dropdown Panel --}}
            <div class="notif-dropdown" id="notifDropdown">
                <div class="notif-dropdown-header">
                    <span class="notif-dropdown-title">
                        <i class="fa-solid fa-bell"></i> Notifications
                        <span class="notif-unread-label" id="notifUnreadLabel"></span>
                    </span>
                    <button class="notif-mark-all-btn" id="notifMarkAllBtn" title="Mark all as read">
                        <i class="fa-solid fa-check-double"></i> Mark all read
                    </button>
                </div>

                <div class="notif-list" id="notifList">
                    <div class="notif-loading">
                        <i class="fa-solid fa-spinner fa-spin"></i>
                    </div>
                </div>

                <div class="notif-dropdown-footer">
                    <a href="{{ route('notifications.index') }}" class="notif-view-all-btn">
                        View All Notifications <i class="fa-solid fa-arrow-right"></i>
                    </a>
                </div>
            </div>
        </div>
        {{-- ===== END NOTIFICATION BELL ===== --}}

        <div class="header-profile-container">
            <div class="header-profile">
                <div class="profile-info">
                    <span class="profile-name">{{ auth()->check() ? auth()->user()->name : 'Guest User' }}</span>
                    <span class="profile-role">{{ auth()->check() ? ucfirst(auth()->user()->role) : 'Guest' }}</span>
                </div>
                <div class="profile-avatar" style="overflow: hidden; display: flex; align-items: center; justify-content: center;">
                    @php
                        $avatarUrl = null;
                        if (auth()->check() && auth()->user()->avatar) {
                            if (filter_var(auth()->user()->avatar, FILTER_VALIDATE_URL)) {
                                $avatarUrl = str_replace('/public/storage/', '/storage/', auth()->user()->avatar);
                                $avatarUrl = str_replace('/public/uploads/', '/uploads/', $avatarUrl);
                            } else {
                                $avatarUrl = public_asset('storage/' . auth()->user()->avatar);
                            }
                        }
                    @endphp
                    @if($avatarUrl)
                        <img src="{{ $avatarUrl }}" alt="Avatar" style="width: 100%; height: 100%; object-fit: cover;">
                    @else
                        {{ auth()->check() ? strtoupper(substr(auth()->user()->name, 0, 1)) : 'G' }}
                    @endif
                </div>
                <i class="fa-solid fa-chevron-down"
                    style="font-size: 0.8rem; margin-left: 4px; color: var(--color-secondary-text);"></i>
            </div>
            <div class="profile-dropdown">
                <a href="{{ route('profile.show') }}"><i class="fa-solid fa-user-gear"></i> My Profile</a>
                {{-- <a href="/dashboard"><i class="fa-solid f  a-chart-pie"></i> Dashboard</a> --}}
                @if(auth()->check() && auth()->user()->role === 'administrator')
        <a href="{{ route('admin.settings.index') }}" class="nav-link {{ Request::routeIs('admin.settings.*') ? 'active' : '' }}"><i class="fa-solid fa-gear"></i> Settings</a>
    
        @endif
                <div class="dropdown-divider"></div>
                <a href="{{ route('logout') }}"
                    onclick="event.preventDefault(); document.getElementById('logout-form').submit();"
                    style="color: var(--color-error) !important;">
                    <i class="fa-solid fa-arrow-right-from-bracket" style="color: var(--color-error);"></i> Logout
                </a>
                <form id="logout-form" action="{{ route('logout') }}" method="POST" style="display: none;">
                    @csrf
                </form>
            </div>
        </div>
    </div>
</header>

<script>
    document.addEventListener('DOMContentLoaded', function() {

        // ===== Profile Dropdown =====
        const notifWrapper = document.getElementById('notifWrapper');
        const notifDropdown = document.getElementById('notifDropdown');
        const notifBadge = document.getElementById('notifBadge');
        const notifList = document.getElementById('notifList');
        const notifUnreadLabel = document.getElementById('notifUnreadLabel');
        const notifMarkAllBtn = document.getElementById('notifMarkAllBtn');
        const profileHeader = document.querySelector('.header-profile');
        const profileDropdown = document.querySelector('.profile-dropdown');

        if (profileHeader && profileDropdown) {
            profileHeader.addEventListener('click', function(e) {
                e.stopPropagation();
                profileDropdown.classList.toggle('show');
                // close notif if open
                if(notifDropdown){

    notifDropdown.classList.remove('show');

}
            });

            document.addEventListener('click', function(e) {
                if (!profileHeader.contains(e.target) && !profileDropdown.contains(e.target)) {
                    profileDropdown.classList.remove('show');
                }
            });
        }

        // ===== Notification Dropdown =====
        // const notifWrapper = document.getElementById('notifWrapper');
        // const notifDropdown = document.getElementById('notifDropdown');
        // const notifBadge = document.getElementById('notifBadge');
        // const notifList = document.getElementById('notifList');
        // const notifUnreadLabel = document.getElementById('notifUnreadLabel');
        // const notifMarkAllBtn = document.getElementById('notifMarkAllBtn');

        const DROPDOWN_URL = '{{ route('notifications.dropdown') }}';
        const MARK_ALL_URL = '{{ route('notifications.read-all') }}';
        const READ_BASE_URL = '/notifications'; // used as /notifications/{id}/read
        const CSRF_TOKEN = '{{ csrf_token() }}';

        let dropdownLoaded = false;

        function updateBadge(count) {
            if (count > 0) {
                notifBadge.textContent = count > 99 ? '99+' : count;
                notifBadge.style.display = 'flex';
                notifUnreadLabel.textContent = `(${count} unread)`;
                notifUnreadLabel.style.display = 'inline';
            } else {
                notifBadge.style.display = 'none';
                notifUnreadLabel.textContent = '';
            }
        }

        function getIconColor(type) {
            const map = {
                success: '#22C55E',
                warning: '#F59E0B',
                danger: '#EF4444',
                info: '#2B9EF5'
            };
            return map[type] || '#2B9EF5';
        }

        function renderNotifications(notifications, unreadCount) {
            updateBadge(unreadCount);
            if (!notifications.length) {
                notifList.innerHTML = `
                <div class="notif-empty">
                    <i class="fa-solid fa-bell-slash"></i>
                    <p>No notifications yet</p>
                </div>`;
                return;
            }

            notifList.innerHTML = notifications.map(n => `
            <div class="notif-item ${n.is_read ? '' : 'unread'}" data-id="${n.id}" data-url="${n.action_url || ''}">
                <div class="notif-icon-wrap" style="background: ${getIconColor(n.type)}22; color: ${getIconColor(n.type)};">
                    <i class="${n.icon}"></i>
                </div>
                <div class="notif-content">
                    <div class="notif-title">${n.title}</div>
                    <div class="notif-message">${n.message}</div>
                    <div class="notif-time">${n.time_ago}</div>
                </div>
                ${!n.is_read ? '<span class="notif-dot"></span>' : ''}
            </div>
        `).join('');

            // Click to mark as read & redirect
            document.querySelectorAll('.notif-item').forEach(item => {
                item.addEventListener('click', function() {
                    const id = this.dataset.id;
                    const fallbackUrl = this.dataset.url;
                    fetch(`/notifications/${id}/read`, {
                            method: 'POST',
                            headers: {
                                'X-CSRF-TOKEN': CSRF_TOKEN,
                                'Accept': 'application/json',
                                'Content-Type': 'application/json'
                            }
                        })
                        .then(r => r.json())
                        .then(data => {
                            const redirectTarget = data.action_url || fallbackUrl;
                            if (redirectTarget) {
                                window.location.href = redirectTarget;
                            } else {
                                this.classList.remove('unread');
                                const dot = this.querySelector('.notif-dot');
                                if (dot) dot.remove();
                                updateBadge(data.unread_count);
                                
                                this.style.transition = 'all 0.3s ease';
                                this.style.opacity = '0';
                                this.style.transform = 'translateX(20px)';
                                setTimeout(() => {
                                    this.remove();
                                    if (!document.querySelectorAll('.notif-item').length) {
                                        notifList.innerHTML = `
                                        <div class="notif-empty">
                                            <i class="fa-solid fa-bell-slash"></i>
                                            <p>No notifications yet</p>
                                        </div>`;
                                    }
                                }, 300);
                            }
                        })
                        .catch(() => {
                            if (fallbackUrl) {
                                window.location.href = fallbackUrl;
                            }
                        });
                });
            });
        }

        function loadNotifications() {
            notifList.innerHTML =
            '<div class="notif-loading"><i class="fa-solid fa-spinner fa-spin"></i></div>';
            fetch(DROPDOWN_URL, {
                    headers: {
                        'Accept': 'application/json'
                    }
                })
                .then(r => r.json())
                .then(data => {
                    dropdownLoaded = true;
                    renderNotifications(data.notifications, data.unread_count);
                })
                .catch(() => {
                    notifList.innerHTML =
                        '<div class="notif-empty"><p>Failed to load notifications.</p></div>';
                });
        }

        // Initial badge load
        fetch(DROPDOWN_URL, {
                headers: {
                    'Accept': 'application/json'
                }
            })
            .then(r => r.json())
            .then(data => updateBadge(data.unread_count));

        // Toggle dropdown
        notifWrapper.addEventListener('click', function(e) {
            e.stopPropagation();
            const isOpen = notifDropdown.classList.toggle('show');
            if (isOpen) {
                loadNotifications();
                if (profileDropdown) profileDropdown.classList.remove('show');
            }
        });

        // Close when clicking outside
        document.addEventListener('click', function(e) {
            if (!notifWrapper.contains(e.target)) {
                notifDropdown.classList.remove('show');
            }
        });

        // Mark all read
        notifMarkAllBtn.addEventListener('click', function(e) {
            e.stopPropagation();
            fetch(MARK_ALL_URL, {
                    method: 'POST',
                    headers: {
                        'X-CSRF-TOKEN': CSRF_TOKEN,
                        'Accept': 'application/json',
                        'Content-Type': 'application/json'
                    }
                })
                .then(r => r.json())
                .then(data => {
                    updateBadge(0);
                    document.querySelectorAll('.notif-item').forEach(el => {
                        el.classList.remove('unread');
                        const dot = el.querySelector('.notif-dot');
                        if (dot) dot.remove();
                    });
                });
        });

    });
</script>

@if(auth()->check() && auth()->user()->role === 'seller')
{{-- @php
    $packages = \App\Models\SubscriptionPackage::all();
    $user = auth()->user();
    $isActive = $user ? $user->isSubscriptionActive() : false;
    $latestOrder = $user ? \App\Models\Order::where('user_id', $user->id)
        ->where('type', 'subscription')
        ->where('status', 'completed')
        ->orderBy('created_at', 'desc')
        ->first() : null;
@endphp --}}
@php
    $packages = \App\Models\SubscriptionPackage::all();
    $user = auth()->user();

    

    $subscriptionStatus = $user->vendor_subscription_active;

$isActive = $user->isSubscriptionActive();

$isCancelled = (
    $subscriptionStatus === 'cancelled'
    && $user->vendor_subscription_expiry
    && now()->lt($user->vendor_subscription_expiry)
);

$isExpired = (
    $user->vendor_subscription_expiry
    && now()->gte($user->vendor_subscription_expiry)
);

    $latestOrder = $user
        ? \App\Models\Order::where('user_id', $user->id)
            ->where('type', 'subscription')
            ->where('status', 'completed')
            ->latest()
            ->first()
        : null;
@endphp
<!-- Subscription Details Popup Modal -->
<div id="subDetailsModal" style="display: none; position: fixed; inset: 0; background: rgba(0,0,0,0.5); z-index: 99999; align-items: center; justify-content: center; padding: 20px;">
    <div style="background: var(--color-card-bg); width: 100%; max-width: 600px; border-radius: 12px; box-shadow: 0 10px 25px rgba(0,0,0,0.2); overflow: hidden; border: 1px solid var(--color-drawer-divider); display: flex; flex-direction: column;">
        <!-- Modal Header -->
        <div style="padding: 16px 20px; border-bottom: 1px solid var(--color-drawer-divider); display: flex; justify-content: space-between; align-items: center; background-color: var(--color-workspace-bg);">
            <h3 style="margin: 0; font-size: 1.15rem; font-weight: 700; color: var(--color-primary-text-light); display: flex; align-items: center; gap: 8px;">
                <i class="fa-solid fa-crown" style="color: #eab308;"></i> SHNOUP Premium Membership
            </h3>
            <button onclick="closeSubPopup()" style="background: none; border: none; font-size: 1.6rem; cursor: pointer; color: var(--color-secondary-text); line-height: 1;">&times;</button>
        </div>
        
        <!-- Modal Body -->
        <div style="padding: 20px; max-height: 480px; overflow-y: auto; color: var(--color-primary-text-light);">
            @if($isActive)
                <!-- Subscribed State -->
                <div style="text-align: center; margin-bottom: 20px; padding: 15px; background: rgba(16, 185, 129, 0.08); border: 1px solid rgba(16, 185, 129, 0.2); border-radius: 8px;">
                    <i class="fa-solid fa-circle-check" style="font-size: 2.2rem; color: var(--color-success); margin-bottom: 8px; display: block; margin: 0 auto 8px auto;"></i>
                    <h4 style="margin: 0; font-size: 1.1rem; color: var(--color-success);">Your Subscription is Active</h4>
                    <p style="margin: 5px 0 0 0; font-size: 0.85rem; color: var(--color-secondary-text);">Thank you for being a premium seller on SHNOUP.</p>
                </div>

                <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 15px; margin-bottom: 20px; font-size: 0.9rem;">
                    <div style="background: var(--color-workspace-bg); padding: 12px; border-radius: 8px; border: 1px solid var(--color-drawer-divider);">
                        <span style="color: var(--color-secondary-text); font-size: 0.8rem; display: block; margin-bottom: 4px;">Active Plan</span>
                        <strong>{{ $user->vendor_subscription_plan ?: 'Premium Plan' }}</strong>
                    </div>
                    <div style="background: var(--color-workspace-bg); padding: 12px; border-radius: 8px; border: 1px solid var(--color-drawer-divider);">
                        <span style="color: var(--color-secondary-text); font-size: 0.8rem; display: block; margin-bottom: 4px;">Expiry Date</span>
                        <strong>{{ $user->vendor_subscription_expiry ? $user->vendor_subscription_expiry->format('d M Y') : 'Lifetime' }}</strong>
                    </div>
                </div>

                @if($latestOrder)
                    <div style="background: var(--color-workspace-bg); padding: 15px; border-radius: 8px; border: 1px solid var(--color-drawer-divider); margin-bottom: 20px; font-size: 0.85rem; text-align: left;">
                        <strong style="display: block; margin-bottom: 6px; color: var(--color-primary-text-light);">Last Payment Details:</strong>
                        <div style="margin-bottom: 4px;">Order ID: #ORD-{{ $latestOrder->id }}</div>
                        <div style="margin-bottom: 4px;">Amount Paid: £{{ number_format($latestOrder->total, 2) }}</div>
                        <div>Date: {{ $latestOrder->created_at->format('d M Y') }}</div>
                    </div>

                    <div style="display: flex; gap: 10px; justify-content: flex-end;">
                        <a href="{{ route('invoice.show', $latestOrder->id) }}" class="btn" style="background-color: rgba(43, 158, 245, 0.1); color: var(--color-primary-blue); padding: 8px 16px; font-size: 0.85rem; font-weight: 600; text-decoration: none; border-radius: 8px; display: inline-flex; align-items: center; gap: 6px;">
                            <i class="fa-solid fa-file-invoice"></i> View Invoice
                        </a>
                        <a href="{{ route('invoice.show', $latestOrder->id) }}?download=1" class="btn" style="background-color: var(--color-primary-blue); color: white; padding: 8px 16px; font-size: 0.85rem; font-weight: 600; text-decoration: none; border-radius: 8px; display: inline-flex; align-items: center; gap: 6px;">
                            <i class="fa-solid fa-download"></i> Download PDF
                        </a>
                    </div>
                @endif
                @elseif($isCancelled)

<div style="text-align:center;margin-bottom:20px;padding:15px;background:rgba(245,158,11,.08);border:1px solid rgba(245,158,11,.2);border-radius:8px;">
    <i class="fa-solid fa-triangle-exclamation"
       style="font-size:2.2rem;color:#f59e0b;margin-bottom:8px;display:block;"></i>

    <h4 style="margin:0;color:#f59e0b;">
        Your Subscription Has Been Cancelled
    </h4>

    <p style="margin-top:8px;color:var(--color-secondary-text);">
        Your plan has been cancelled. You can continue using it until
        <strong>{{ $user->vendor_subscription_expiry?->format('d M Y') }}</strong>.
    </p>
</div>

<div style="display:grid;grid-template-columns:1fr 1fr;gap:15px;">
    <div style="background:var(--color-workspace-bg);padding:12px;border-radius:8px;">
        <small>Plan</small><br>
        <strong>{{ $user->vendor_subscription_plan }}</strong>
    </div>

    <div style="background:var(--color-workspace-bg);padding:12px;border-radius:8px;">
        <small>Access Until</small><br>
        <strong>{{ $user->vendor_subscription_expiry?->format('d M Y') }}</strong>
    </div>
</div>
            @else
                <!-- Unsubscribed State -->
                <div style="text-align: center; margin-bottom: 20px; padding: 15px; background: rgba(239, 68, 68, 0.08); border: 1px solid rgba(239, 68, 68, 0.2); border-radius: 8px;">
                    <i class="fa-solid fa-circle-exclamation" style="font-size: 2.2rem; color: var(--color-error); margin-bottom: 8px; display: block; margin: 0 auto 8px auto;"></i>
                    <h4 style="margin: 0; font-size: 1.1rem; color: var(--color-error);">No Active Subscription</h4>
                    <p style="margin: 5px 0 0 0; font-size: 0.85rem; color: var(--color-secondary-text);">Please select a plan below to subscribe and unlock selling features.</p>
                </div>

                <div style="display: flex; flex-direction: column; gap: 12px; margin-bottom: 10px;">
                    @forelse($packages as $pkg)
                        <div style="background: var(--color-workspace-bg); border: 1px solid var(--color-drawer-divider); border-radius: 8px; padding: 18px 15px; display: flex; justify-content: space-between; align-items: center;">
                            <div style="text-align: left;">
                                <strong style="font-size: 0.95rem; display: block; color: var(--color-primary-text-light); margin-bottom: 4px;">{{ $pkg->name }}</strong>
                                <span style="font-size: 0.8rem; color: var(--color-secondary-text);">{{ $pkg->description }}</span>
                            </div>
                            <div style="text-align: right; display: flex; flex-direction: column; gap: 6px; align-items: flex-end; flex-shrink: 0;">
                                <strong style="font-size: 1.1rem; color: var(--color-primary-blue); margin-bottom: 2px;">£{{ number_format($pkg->price, 2) }}</strong>
                                <a href="{{ url('/pricing') }}" class="btn btn-primary" style="padding: 8px 16px; font-size: 0.8rem; font-weight: 700; border-radius: 8px; text-decoration: none; display: inline-flex; align-items: center; justify-content: center; gap: 5px; box-shadow: 0 4px 6px rgba(43, 158, 245, 0.15);">
                                    <i class="fa-solid fa-crown" style="font-size: 0.75rem;"></i> Subscribe
                                </a>
                            </div>
                        </div>
                    @empty
                        <div style="text-align: center; padding: 20px; color: var(--color-secondary-text);">
                            No subscription packages configured on this platform.
                        </div>
                    @endforelse
                </div>
            @endif
        </div>
    </div>
</div>

<script>
    window.toggleSubPopup = function(event) {
        if (event) event.stopPropagation();
        var modal = document.getElementById('subDetailsModal');
        if (modal) {
            modal.style.display = (modal.style.display === 'none' || modal.style.display === '') ? 'flex' : 'none';
        }
    };
    window.closeSubPopup = function() {
        var modal = document.getElementById('subDetailsModal');
        if (modal) {
            modal.style.display = 'none';
        }
    };
    // Close modal when clicking on backdrop
    window.addEventListener('click', function(e) {
        var modal = document.getElementById('subDetailsModal');
        if (modal && e.target === modal) {
            modal.style.display = 'none';
        }
    });
</script>
@endif
