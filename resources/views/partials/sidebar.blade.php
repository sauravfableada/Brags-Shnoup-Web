<aside class="admin-sidebar">
    <div class="sidebar-header" style="padding: 15px 0; display: flex; justify-content: center; text-align: center;">
        <div class="sidebar-logo" style="display: flex; align-items: center; justify-content: center; height: 50px; width: 100%;">
            @if(App\Models\Setting::get('site_logo'))
            <img src="{{ App\Models\Setting::get('site_logo') }}" alt="Logo" style="max-height: 45px; max-width: 100%; object-fit: contain; margin: 0 auto; display: block;">
            @else
            <i class="fa-solid fa-hand-pointer"></i> {{ App\Models\Setting::get('site_name', 'SHNOUP') }}
            @endif
        </div>
    </div>

    <div class="sidebar-nav">
        <!-- Navigation items based on brief -->
        <a href="/dashboard" class="nav-link {{ Request::is('dashboard') ? 'active' : '' }}"><i class="fa-solid fa-chart-pie"></i> Dashboard</a>

        <div class="nav-divider"></div>

        @if(auth()->check() && auth()->user()->role === 'administrator')
        <a href="{{ route('sellers.index') }}" class="nav-link {{ Request::routeIs('sellers.*') ? 'active' : '' }}"><i class="fa-solid fa-users-gear"></i> Sellers</a>
        <a href="{{ route('admin.customers.index') }}" class="nav-link {{ Request::routeIs('admin.customers.*') ? 'active' : '' }}"><i class="fa-solid fa-user-tag"></i> Customers</a>
        <a href="{{ route('admin.partners.index') }}" class="nav-link {{ Request::routeIs('admin.partners.*') ? 'active' : '' }}"><i class="fa-solid fa-handshake"></i> Growth Partners</a>

        <div class="nav-divider"></div>
        @endif


        @if(auth()->check() && auth()->user()->role === 'administrator')
        {{-- <a href="#" class="nav-link"><i class="fa-solid fa-box-open"></i> Products</a> --}}
        @endif
        {{-- <a href="#" class="nav-link"><i class="fa-solid fa-box-open"></i> Products</a> --}}
        @if(auth()->check() && auth()->user()->role === 'administrator')
        <a href="{{ route('admin.brands.index') }}" class="nav-link {{ Request::routeIs('admin.brands.*') ? 'active' : '' }}"><i class="fa-solid fa-store"></i> Brands</a>
        @endif
        @if(auth()->check() && auth()->user()->role === 'seller')
        <a href="{{ route('seller.brands.index') }}" class="nav-link {{ Request::routeIs('seller.brands.*') ? 'active' : '' }}"><i class="fa-solid fa-store"></i> My Brands</a>
        @endif        @if(auth()->check() && auth()->user()->role === 'administrator')
        <a href="{{ route('admin.categories.index') }}" class="nav-link {{ Request::routeIs('admin.categories.*') ? 'active' : '' }}"><i class="fa-solid fa-tags"></i> Categories</a>
        @endif
        @php
        $isVideoActive = Request::routeIs('admin.videos.*');
        @endphp
        <div class="nav-item">
            <a href="javascript:void(0)" class="nav-link {{ $isVideoActive ? 'active' : '' }}" onclick="var sub = document.getElementById('videoSubmenu'); sub.style.display = sub.style.display === 'none' ? 'block' : 'none';">
                <i class="fa-solid fa-video"></i> Videos @if(auth()->check() && auth()->user()->role === 'administrator')  @endif
                <i class="fa-solid fa-chevron-down" style="float: right; margin-top: 4px; font-size: 0.8rem;"></i>
                 {{-- Moderation --}}
            </a>
            <div id="videoSubmenu" style="display: {{ $isVideoActive ? 'block' : 'none' }}; padding-left: 15px; margin-top: 5px; background: rgba(0,0,0,0.1); border-radius: 8px;">
                <a href="{{ route('admin.videos.index') }}" class="nav-link {{ Request::routeIs('admin.videos.index') && !request()->has('status') ? 'active' : '' }}" style="font-size: 0.9rem; padding: 8px 15px;"><i class="fa-solid fa-list"></i> All Videos</a>
                <a href="{{ route('admin.videos.create') }}" class="nav-link {{ Request::routeIs('admin.videos.create') ? 'active' : '' }}" style="font-size: 0.9rem; padding: 8px 15px;"><i class="fa-solid fa-circle-play"></i> Add New Video</a>
            </div>
        </div>

        <div class="nav-divider"></div>

        @if(auth()->check() && auth()->user()->role === 'administrator')
        <a href="{{ route('admin.subscription-packages.index') }}" class="nav-link {{ Request::routeIs('admin.subscription-packages.*') ? 'active' : '' }}"><i class="fa-solid fa-crown"></i> Subscriptions</a>
        @endif
        @if(auth()->check() && auth()->user()->role === 'seller')
        <a href="{{ route('seller.subscription.index') }}" class="nav-link {{ Request::routeIs('seller.subscription.index') ? 'active' : '' }}">
            <i class="fa-solid fa-crown"></i> Subscription
        </a>
        <a href="{{ route('seller.billing.index') }}" class="nav-link {{ Request::routeIs('seller.billing.*') ? 'active' : '' }}">
            <i class="fa-solid fa-file-invoice-dollar"></i> Billing History
        </a>
        @endif
        {{-- @if(auth()->check() && (auth()->user()->role === 'administrator' || auth()->user()->role === 'seller'))
        <a href="{{ route('admin.orders.index') }}" class="nav-link {{ Request::routeIs('admin.orders.*') ? 'active' : '' }}"><i class="fa-solid fa-cart-shopping"></i> Orders</a>
        @endif --}}
        @if(auth()->check() && auth()->user()->role === 'administrator')
        <a href="{{ route('admin.payments.index') }}" class="nav-link {{ Request::routeIs('admin.payments.*') ? 'active' : '' }}"><i class="fa-solid fa-credit-card"></i> Payments</a>
        <a href="{{ route('admin.campaigns.index') }}" class="nav-link {{ Request::routeIs('admin.campaigns.*') ? 'active' : '' }}"><i class="fa-solid fa-rectangle-ad"></i> Boost Campaigns</a>
        <a href="{{ route('admin.boost-plans.index') }}" class="nav-link {{ Request::routeIs('admin.boost-plans.*') ? 'active' : '' }}"><i class="fa-solid fa-gear"></i> Boost Plans</a>
        @endif
        
        @if(auth()->check() && auth()->user()->role === 'seller')
        <a href="{{ route('seller.campaigns.index') }}" class="nav-link {{ Request::routeIs('seller.campaigns.*') ? 'active' : '' }}"><i class="fa-solid fa-rectangle-ad"></i> Boost Campaigns</a>
        @endif
        
        @if(auth()->check() && (auth()->user()->role === 'administrator' || auth()->user()->role === 'seller'))
        <a href="{{ route('admin.coupons.index') }}" class="nav-link {{ Request::routeIs('admin.coupons.*') ? 'active' : '' }}"><i class="fa-solid fa-ticket"></i> Coupons</a>
        @endif
        {{-- <a href="#" class="nav-link"><i class="fa-solid fa-star"></i> Reviews</a> --}}

        <div class="nav-divider"></div>

        <a href="{{ route('admin.analytics.index') }}" class="nav-link {{ Request::routeIs('admin.analytics.index') ? 'active' : '' }}"><i class="fa-solid fa-chart-line"></i> Analytics</a>

        @if(auth()->check() && auth()->user()->role === 'administrator')
        <a href="{{ route('admin.reports.index') }}" class="nav-link {{ Request::routeIs('admin.reports.*') ? 'active' : '' }}"><i class="fa-solid fa-file-invoice"></i> Reports</a>
        <a href="{{ route('admin.comment-reports.index') }}" class="nav-link {{ Request::routeIs('admin.comment-reports.*') ? 'active' : '' }}"><i class="fa-solid fa-flag"></i> Comment Reports</a>
        @endif
        @if(auth()->check() && auth()->user()->role === 'seller')
        <a href="{{ route('seller.comments.index') }}" class="nav-link {{ Request::routeIs('seller.comments.*') ? 'active' : '' }}"><i class="fa-solid fa-comments"></i> Comments &amp; Replies</a>
        <a href="{{ route('seller.reports.index') }}" class="nav-link {{ Request::routeIs('seller.reports.*') ? 'active' : '' }}"><i class="fa-solid fa-heart-pulse"></i> Account Health & Reports</a>
        @endif

        @if(auth()->check() && auth()->user()->role === 'administrator')
        <a href="{{ route('admin.support.index') }}" class="nav-link {{ (Request::routeIs('admin.support.index') || Request::routeIs('admin.support.show')) ? 'active' : '' }}"><i class="fa-solid fa-headset"></i> Support Tickets</a>
        <a href="{{ route('admin.support.faqs.index') }}" class="nav-link {{ Request::routeIs('admin.support.faqs.*') ? 'active' : '' }}"><i class="fa-solid fa-comments"></i> Help Topics & FAQs</a>
        @endif
        @if(auth()->check() && auth()->user()->role === 'seller')
        <a href="{{ route('seller.tickets.index') }}" class="nav-link {{ Request::routeIs('seller.tickets.*') ? 'active' : '' }}"><i class="fa-solid fa-headset"></i> Ticket History</a>
        @endif
        {{-- <a href="{{ route('notifications.index') }}" class="nav-link {{ Request::routeIs('notifications.*') ? 'active' : '' }}" style="position: relative;">
        <i class="fa-solid fa-bell"></i> Notifications
        @auth
        @php $unread = auth()->user()->notifications()->where('is_read', false)->count(); @endphp
        @if($unread > 0)
        <span style="margin-left: auto; background: var(--color-accent-orange); color: white; font-size: 0.65rem; font-weight: 700; padding: 2px 6px; border-radius: 10px;">{{ $unread > 99 ? '99+' : $unread }}</span>
        @endif
        @endauth
        </a> --}}
        @if(auth()->check() && auth()->user()->role === 'administrator')
        <a href="{{ route('admin.cms-pages.index') }}" class="nav-link {{ Request::is('cms/*') || Request::is('admin/cms/*') || Request::routeIs('admin.cms-pages.*') ? 'active' : '' }}">
            <i class="fa-solid fa-file-lines"></i> CMS
        </a>
        <!-- <a href="{{ route('admin.database.index') }}" class="nav-link {{ Request::routeIs('admin.database.*') ? 'active' : '' }}">
            <i class="fa-solid fa-database"></i> Database
        </a> -->
        @endif
    {{-- <div class="nav-divider"></div> --}}

    {{-- @if(auth()->check() && auth()->user()->role === 'administrator')
        <a href="{{ route('admin.settings.index') }}" class="nav-link {{ Request::routeIs('admin.settings.*') ? 'active' : '' }}"><i class="fa-solid fa-gear"></i> Settings</a>
    <a href="#" class="nav-link"><i class="fa-solid fa-shield-halved"></i> Role & Permissions</a>

    <div class="nav-divider"></div>
    @endif --}}

    @if(auth()->check() && auth()->user()->role === 'seller')
    <a href="#" class="nav-link" style="color: var(--color-error);" id="btn-delete-account"><i class="fa-solid fa-user-xmark"></i> Delete Account</a>
    <form id="delete-account-form" action="{{ route('profile.destroy') }}" method="POST" style="display: none;">
        @csrf
        @method('DELETE')
    </form>
    @endif
    </div>
</aside>

<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
    document.addEventListener('DOMContentLoaded', function() {
        const deleteBtn = document.getElementById('btn-delete-account');
        const deleteForm = document.getElementById('delete-account-form');
        if(deleteBtn && deleteForm) {
            deleteBtn.addEventListener('click', function(e) {
                e.preventDefault();
                Swal.fire({
                    title: 'Delete Account?',
                    text: 'Are you sure you want to delete your account? This action cannot be undone.',
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonColor: '#ef4444',
                    cancelButtonColor: '#9ca3af',
                    confirmButtonText: 'Yes, delete it!'
                }).then((result) => {
                    if(result.isConfirmed) {
                        deleteForm.submit();
                    }
                });
            });
        }
    });
</script>