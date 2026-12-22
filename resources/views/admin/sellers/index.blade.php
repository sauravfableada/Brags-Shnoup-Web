@extends('layouts.admin')

@section('content')
<style>
    button.btn.toggle-details.d-md-none {
        background: transparent;
        color: #2B9EF5;
        border: 2px solid #2B9EF5;
        border-radius: 50%;
        width: 32px;
        height: 32px;
        padding: 0;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        transition: all 0.3s ease;
    }

    button.btn.toggle-details.d-md-none.expanded {
        background: #ef4444;
        color: white;
        border-color: #ef4444;
    }

    @media (max-width:767px) {

        /* Hide SR.NO */
        .seller-page .admin-table th:nth-child(1),
        .seller-page .admin-table td:nth-child(1),
        /* Hide Account Status */
        .seller-page .admin-table th:nth-child(3),
        .seller-page .admin-table td:nth-child(3),
        /* Hide Subscription */
        .seller-page .admin-table th:nth-child(4),
        .seller-page .admin-table td:nth-child(4),
        /* Hide Joined */
        .seller-page .admin-table th:nth-child(5),
        .seller-page .admin-table td:nth-child(5) {
            display: none;
        }

        .seller-page .seller-details-row td {
            display: table-cell !important;
            padding: 15px;
            background: #f8f9fa;
        }
    }

    @media(max-width:768px) {
        .desktop-actions {
            display: none !important;
        }
    }

    .mobile-actions {
        display: flex;
        gap: 10px;
        margin-top: 15px;
    }

    .mobile-actions .btn {
        width: 36px;
        height: 36px;
        padding: 0 !important;
        display: flex;
        align-items: center;
        justify-content: center;
        border-radius: 50%;
        box-shadow: 0 2px 5px rgba(0, 0, 0, 0.05);
    }

    @media (max-width:767px) {
        .page-header {
            padding: 15px;
        }

        .page-header,
        .seller-page>div:first-child {
            flex-direction: column;
            align-items: stretch !important;
            gap: 12px;
        }

        .seller-page form {
            width: 100%;
        }

        .seller-page input[name="search"] {
            width: 100% !important;
            max-width: 100%;
        }
    }

    *,
    *::before,
    *::after {
        box-sizing: border-box;
    }

    .table-responsive {
        width: 100%;
        overflow-x: auto;
    }

    .admin-table {
        width: 100%;
    }

    img {
        max-width: 100%;
        height: auto;
    }

    .mobile-status {
        margin-top: 10px;
    }

    .mobile-status strong {
        display: block;
        margin-bottom: 6px;
        font-size: 14px;
    }

    .mobile-status .seller-status-select {
        width: 170px;
        max-width: 100%;
        border-radius: 8px;
        padding: 6px 40px 6px 10px;
        background-position: right 10px center;
    }

    /* Mobile details box styling */
    .seller-details-box {
        background-color: var(--color-card-bg);
        border: 1px solid var(--color-drawer-divider);
        border-left: 3px solid #3b82f6;
        border-radius: 8px;
        padding: 16px;
        margin: 8px 0;
        box-shadow: 0 4px 12px rgba(0, 0, 0, 0.03);
    }

    .detail-row {
        display: flex;
        justify-content: space-between;
        align-items: center;
        padding: 12px 0;
        border-bottom: 1px solid rgba(226, 232, 240, 0.6);
    }

    .detail-row:last-of-type {
        border-bottom: none;
    }

    .detail-row .label {
        font-weight: 600;
        color: var(--color-secondary-text);
        font-size: 0.8rem;
        text-transform: uppercase;
        letter-spacing: 0.5px;
    }

    .detail-row .value {
        font-weight: 500;
        color: var(--color-primary-text-light);
        font-size: 0.9rem;
        text-align: right;
    }

    .detail-row .value form {
        margin: 0;
        display: inline-block;
    }

    .seller-details-box .seller-status-select {
        padding: 8px 32px 8px 12px;
        font-size: 0.85rem;
        font-weight: 500;
        border-radius: 8px;
        background-color: var(--color-input-bg);
        border: 1px solid var(--color-input-border);
        color: var(--color-primary-text-light);
        cursor: pointer;
        outline: none;
        transition: border-color 0.2s, box-shadow 0.2s;
        appearance: none;
        background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' fill='none' viewBox='0 0 24 24' stroke='%2394A3B8'%3E%3Cpath stroke-linecap='round' stroke-linejoin='round' stroke-width='2' d='M19 9l-7 7-7-7'/%3E%3C/svg%3E");
        background-repeat: no-repeat;
        background-position: right 10px center;
        background-size: 14px;
        width: auto;
        min-width: 140px;
    }

    .seller-details-box .seller-status-select:focus {
        border-color: var(--color-primary-blue);
        box-shadow: 0 0 0 2px rgba(43, 158, 245, 0.15);
    }

    .seller-details-box hr {
        border: 0;
        border-top: 1px solid var(--color-drawer-divider);
        margin: 16px 0 12px 0;
    }

    .mobile-actions {
        display: flex;
        gap: 12px;
        justify-content: flex-end;
    }

    .mobile-actions form {
        display: contents;
    }
</style>

<div class="page-header">
    <div class="page-title">
        <h1>Seller Management</h1>
        <p>Manage sellers, vendors, and store details of the SHNOUP marketplace.</p>
    </div>
    <div class="page-actions">
        <a href="{{ route('sellers.create') }}" class="btn btn-primary">
            <i class="fa-solid fa-user-plus"></i> Add New Seller
        </a>
    </div>
</div>


<div class="card seller-page" style="padding: 0;">
    <!-- Table Header: Title + Search -->
    <div
        style="display:flex;align-items:center;justify-content:space-between;padding:16px 20px;border-bottom:1px solid var(--color-drawer-divider);flex-wrap:wrap;gap:12px;">

        <div style="font-weight:600;color:var(--color-primary-text-light);font-size:1rem;white-space:nowrap;">
            All Sellers
        </div>

        <form action="{{ route('sellers.index') }}" method="GET" id="sellers-search-form"
            style="display:flex;align-items:center;gap:8px;flex-wrap:nowrap;margin-bottom:0;">


            <select name="status" class="form-select" style="width:auto;min-width:170px;display:inline-block;height:38px;padding:4px 10px;font-size:0.85rem;border-radius:6px;">
                <option value="">Account Status: All</option>
                <option value="approved" {{ request('status') === 'approved' ? 'selected' : '' }}>Verified</option>
                <option value="pending" {{ request('status') === 'pending' ? 'selected' : '' }}>Unverified</option>
                <option value="suspended" {{ request('status') === 'suspended' ? 'selected' : '' }}>Suspended</option>
                <option value="banned" {{ request('status') === 'banned' ? 'selected' : '' }}>Banned</option>
            </select>

            <select name="seller_status" class="form-select" style="display:none;">
                <option value="">Seller Status: All</option>
                <option value="approved" {{ request('seller_status') === 'approved' ? 'selected' : '' }}>Approved</option>
                <option value="pending_verification" {{ request('seller_status') === 'pending_verification' ? 'selected' : '' }}>Pending Verification</option>
                <option value="rejected" {{ request('seller_status') === 'rejected' ? 'selected' : '' }}>Rejected</option>
                <option value="suspended" {{ request('seller_status') === 'suspended' ? 'selected' : '' }}>Suspended</option>
                <option value="banned" {{ request('seller_status') === 'banned' ? 'selected' : '' }}>Banned</option>
            </select>

            <select name="subscription_status" class="form-select" style="width:auto;min-width:150px;display:inline-block;height:38px;padding:4px 10px;font-size:0.85rem;border-radius:6px;">
                <option value="">Subscription: All</option>
                <option value="active" {{ request('subscription_status') === 'active' ? 'selected' : '' }}>Active</option>
                <option value="cancelled" {{ request('subscription_status') === 'cancelled' ? 'selected' : '' }}>Cancelled</option>
                <option value="inactive" {{ request('subscription_status') === 'inactive' ? 'selected' : '' }}>Inactive</option>
            </select>

            <div style="position:relative;width:200px;min-width:150px;">
                <i class="fa-solid fa-magnifying-glass"
                    style="position:absolute;left:12px;top:50%;transform:translateY(-50%);color:var(--color-secondary-text);"></i>

                <input type="text" name="search" id="sellers-search-input" value="{{ request('search') }}"
                    placeholder="Search sellers..." class="form-input"
                    style="padding-left:36px;width:100%;height:38px;font-size:0.85rem;">
            </div>

            @if (request('search') || request('status') || request('seller_status') || request('subscription_status'))
            <a href="{{ route('sellers.index') }}" class="btn btn-secondary" style="white-space:nowrap;height:38px;line-height:24px;padding:6px 12px;font-size:0.85rem;">
                Clear
            </a>
            @endif

        </form>

    </div>

    <!-- Table -->
    <div class="table-responsive">
        <table class="admin-table" style="margin: 0;">
            <thead>
                <tr>
                    <th style="padding: 12px 20px;">SR.NO</th>
                    <th>SELLER NAME</th>
                    <th>ACCOUNT STATUS</th>
                    <th>SUBSCRIPTION</th>
                    <th>JOINED</th>
                    <th style="text-align: right; padding-right: 20px;">ACTIONS</th>
                </tr>
            </thead>
            <tbody>
                @forelse($users as $index => $user)
                <tr>
                    <td style="padding: 14px 20px; color: var(--color-secondary-text); font-size: 0.9rem;">
                        {{ $users->firstItem() + $index }}
                    </td>
                    <td>
                        <div style="display: flex; align-items: center; gap: 12px;">
                            @php
                                $avatarUrl = null;
                                if ($user->avatar) {
                                    if (filter_var($user->avatar, FILTER_VALIDATE_URL)) {
                                        $avatarUrl = $user->avatar;
                                    } else {
                                        $avatarUrl = public_asset('storage/' . $user->avatar);
                                    }
                                }
                            @endphp
                            @if($avatarUrl)
                            <img src="{{ $avatarUrl }}" alt="{{ $user->name }}" style="width: 38px; height: 38px; border-radius: 50%; object-fit: cover; display: block; border: 1px solid var(--color-drawer-divider);">
                            @else
                            <div class="profile-avatar"
                                style="width: 38px; height: 38px; font-size: 0.95rem; font-weight: 600;">
                                {{ strtoupper(substr($user->name, 0, 1)) }}
                            </div>
                            @endif
                            <div>
                                <div style="font-weight: 600; color: var(--color-primary-text-light);">
                                    {{ $user->name }}
                                </div>
                            </div>
                        </div>
                    </td>
                    <td>
                        <form action="{{ route('admin.sellers.update-status', $user->id) }}" method="POST"
                            style="display: inline;" class="seller-status-form">
                            @csrf
                            @method('PATCH')
                            <select name="seller_status" class="form-select seller-status-select"
                                style="padding: 5px 4px 5px 10px; font-size: 0.8rem; width: 100%; border-radius: 6px; background-color: var(--color-workspace-bg); border: 1px solid var(--color-drawer-divider); color: var(--color-drawer-text); cursor: pointer;">
                                <option value="approved"
                                    {{ $user->seller_status === 'approved' ? 'selected' : '' }}>Approved</option>
                                <option value="pending_verification"
                                    {{ $user->seller_status === 'pending_verification' ? 'selected' : '' }}>Pending Verification
                                </option>
                                <option value="rejected"
                                    {{ $user->seller_status === 'rejected' ? 'selected' : '' }}>Rejected</option>
                                <option value="suspended"
                                    {{ $user->seller_status === 'suspended' ? 'selected' : '' }}>Suspended</option>
                                <option value="banned"
                                    {{ $user->seller_status === 'banned' ? 'selected' : '' }}>Banned</option>
                            </select>
                        </form>
                    </td>
                    <td>
                        @if ($user->isSubscriptionActive())
                        <span class="status-badge success">Active</span>
                        @elseif ($user->vendor_subscription_active === 'cancelled')
                        <span class="status-badge warning">Cancelled</span>
                        @else
                        <span class="status-badge danger">Inactive</span>
                        @endif
                    </td>
                    <td style="color: var(--color-secondary-text); font-size: 0.85rem;">
                        {{ $user->created_at->format('d M Y') }}
                    </td>
                    <td style="text-align: right; padding-right: 20px;">
                        <div class="desktop-actions" style="display: inline-flex; gap: 8px;">
                            <a href="{{ route('sellers.show', $user->id) }}" class="btn"
                                style="width: 32px; height: 32px; padding: 0; display: inline-flex; align-items: center; justify-content: center; background-color: rgba(43, 158, 245, 0.1); color: var(--color-primary-blue); border-radius: 6px;"
                                title="View">
                                <i class="fa-solid fa-eye"></i>
                            </a>
                            <a href="{{ route('sellers.edit', $user->id) }}" class="btn"
                                style="width: 32px; height: 32px; padding: 0; display: inline-flex; align-items: center; justify-content: center; background-color: rgba(255, 156, 0, 0.1); color: var(--color-accent-orange); border-radius: 6px;"
                                title="Edit">
                                <i class="fa-solid fa-pen-to-square"></i>
                            </a>
                            <form action="{{ route('sellers.destroy', $user->id) }}" method="POST"
                                style="display: inline;" class="ajax-action-form">
                                @csrf
                                @method('DELETE')
                                <button type="button" class="btn ajax-action-btn" data-action="Delete"
                                    data-color="#ef4444"
                                    style="width: 32px; height: 32px; padding: 0; display: inline-flex; align-items: center; justify-content: center; background-color: rgba(239, 68, 68, 0.1); color: var(--color-error); border-radius: 6px;"
                                    title="Delete">
                                    <i class="fa-solid fa-trash-can"></i>
                                </button>
                            </form>

                        </div>
                        <!-- Expand Button -->
                        <button class="btn btn-secondary toggle-details d-md-none">
                            <i class="fa fa-plus"></i>
                        </button>
                    </td>
                </tr>
                <tr class="seller-details-row" style="display:none;">
                    <td colspan="7">
                        <div class="seller-details-box">

                            <div class="detail-row">
                                <span class="label">Email</span>
                                <span class="value">{{ $user->email }}</span>
                            </div>

                            <div class="detail-row">
                                <span class="label">Account Status</span>
                                <span class="value">
                                    {{ $user->pw_user_status == 'approved' ? 'Approved' : ($user->pw_user_status == 'banned' ? 'Banned' : ($user->pw_user_status == 'suspended' ? 'Suspended' : 'Pending')) }}
                                </span>
                            </div>

                            <div class="detail-row" style="display: none;">
                                <span class="label">Seller Status</span>

                                <form action="{{ route('admin.sellers.update-status', $user->id) }}"
                                    method="POST" class="seller-status-form value">
                                    @csrf
                                    @method('PATCH')

                                    <select name="seller_status" class="seller-status-select">
                                        <option value="approved"
                                            {{ $user->seller_status == 'approved' ? 'selected' : '' }}>
                                            Approved
                                        </option>

                                        <option value="pending_verification"
                                            {{ $user->seller_status == 'pending_verification' ? 'selected' : '' }}>
                                            Pending
                                        </option>

                                        <option value="rejected"
                                            {{ $user->seller_status == 'rejected' ? 'selected' : '' }}>
                                            Rejected
                                        </option>

                                        <option value="suspended"
                                            {{ $user->seller_status == 'suspended' ? 'selected' : '' }}>
                                            Suspended
                                        </option>

                                        <option value="banned"
                                            {{ $user->seller_status == 'banned' ? 'selected' : '' }}>
                                            Banned
                                        </option>
                                    </select>
                                </form>
                            </div>

                            <div class="detail-row">
                                <span class="label">Subscription</span>
                                <span class="value">
                                    {{ ucfirst($user->vendor_subscription_active) }}
                                </span>
                            </div>

                            <div class="detail-row">
                                <span class="label">Joined</span>
                                <span class="value">
                                    {{ $user->created_at->format('d M Y') }}
                                </span>
                            </div>

                            <hr>

                            <div class="mobile-actions">

                                <a href="{{ route('sellers.show', $user->id) }}" class="btn"
                                    style="background:#eaf4ff;color:#2b9ef5;">
                                    <i class="fa fa-eye"></i>
                                </a>

                                <a href="{{ route('sellers.edit', $user->id) }}" class="btn"
                                    style="background:#fff5e6;color:#ff9800;">
                                    <i class="fa fa-pen"></i>
                                </a>

                                <form action="{{ route('sellers.destroy', $user->id) }}" method="POST"
                                    class="ajax-action-form" style="display:inline;">

                                    @csrf
                                    @method('DELETE')

                                    <button type="button" class="btn ajax-action-btn" data-action="Delete"
                                        data-color="#ef4444" style="background:#ffecec;color:#ef4444;">

                                        <i class="fa fa-trash"></i>

                                    </button>

                                </form>

                            </div>
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="7"
                        style="text-align: center; padding: 40px; color: var(--color-secondary-text);">
                        <i class="fa-solid fa-users-slash"
                            style="font-size: 2.5rem; margin-bottom: 12px; display: block; opacity: 0.4;"></i>
                        No sellers found.
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>


    <!-- Table Footer: Count + Pagination -->
    <div
        style="display: flex; align-items: center; justify-content: space-between; padding: 14px 20px; border-top: 1px solid var(--color-drawer-divider);">
        <div style="font-size: 0.875rem; color: var(--color-secondary-text);">
            @if ($users->total() > 0)
            Showing {{ $users->firstItem() }} to {{ $users->lastItem() }} of {{ $users->total() }} results
            @else
            No results found
            @endif
        </div>
        <div>
            {{ $users->appends(request()->query())->links() }}
        </div>
    </div>
</div>

@endsection

@section('scripts')
<!-- DataTables CSS & JS -->
<link rel="stylesheet" href="https://cdn.datatables.net/1.13.6/css/dataTables.bootstrap4.min.css">
<script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/1.13.6/js/dataTables.bootstrap4.min.js"></script>

<script src="{{ public_asset('js/admin-ajax-form.js') }}"></script>
<script>
    $(document).ready(function() {
                function initDataTable() {
                    if ($('table.admin-table tbody tr:first td').attr('colspan')) return;
                    if ($('table.admin-table tbody tr.seller-details-row').length) return;
                    if ($.fn.DataTable.isDataTable('table.admin-table')) {
                        $('table.admin-table').DataTable().destroy();
                    }
                    $('table.admin-table').DataTable({
                        paging: false,
                        searching: false,
                        info: false,
                        ordering: true,
                        order: [], // No initial sorting
                        columnDefs: [{
                                orderable: false,
                                targets: -1
                            } // Disable sort on Actions column
                        ],
                        autoWidth: false,
                        language: {
                            emptyTable: "No records found"
                        }
                    });
                }
                setTimeout(initDataTable, 100);

                // Handle AJAX pagination
                $(document).on('click', '.pagination a', function(e) {
                    if ($(this).attr('href')) {
                        e.preventDefault();
                        let url = $(this).attr('href');
                        $.get(url, function(response) {
                            if ($.fn.DataTable) {
                                $('.card table.dataTable').DataTable().destroy();
                            }
                            $('.card').replaceWith($(response).find('.card'));
                            setTimeout(function() {
                                initDataTable();
                            }, 100);
                        });
                    }
                });

                $(document).on('click', '.toggle-details', function(e) {
                    e.preventDefault();
                    e.stopPropagation();

                    var $btn = $(this);
                    var $tr = $btn.closest('tr');
                    var $details = $tr.next('.seller-details-row');

                    if ($details.is(':visible')) {
                        $details.hide();
                        $btn.removeClass('expanded');
                        $btn.find('i').removeClass('fa-minus').addClass('fa-plus');
                    } else {
                        $details.css('display', 'table-row');
                        $btn.addClass('expanded');
                        $btn.find('i').removeClass('fa-plus').addClass('fa-minus');
                    }
                });

                    // Handle Dropdown Status Change
                    $(document).on('change', '.seller-status-select', function() {
                        let select = $(this);
                        let form = select.closest('form');
                        let newStatus = select.val();
                        let statusText = select.find('option:selected').text();

                        if (newStatus === 'banned') {
                            Swal.fire({
                                title: 'Ban Seller Account Permanently?',
                                text: 'Please specify the reason for banning this seller account permanently:',
                                input: 'textarea',
                                inputPlaceholder: 'Enter permanent ban reason...',
                                showCancelButton: true,
                                confirmButtonColor: '#991b1b',
                                cancelButtonColor: '#6b7280',
                                confirmButtonText: 'Yes, Ban Account',
                                inputValidator: (value) => {
                                    if (!value) {
                                        return 'You must enter a reason to ban the account!';
                                    }
                                }
                            }).then((result) => {
                                if (result.isConfirmed) {
                                    let reason = result.value;
                                    form.find('input[name="ban_reason"]').remove();
                                    form.append(`<input type="hidden" name="ban_reason" value="${reason}">`);

                                    $.ajax({
                                        url: form.attr('action'),
                                        type: 'POST',
                                        data: form.serialize(),
                                        success: function(response) {
                                            if (response.success) {
                                                Swal.fire({
                                                    title: 'Banned!',
                                                    text: response.message,
                                                    icon: 'success',
                                                    confirmButtonColor: '#1a8ce0'
                                                }).then(() => {
                                                    window.location.reload();
                                                });
                                            } else {
                                                Swal.fire({
                                                    title: 'Error',
                                                    text: 'Something went wrong',
                                                    icon: 'error',
                                                    confirmButtonColor: '#1a8ce0'
                                                });
                                            }
                                        },
                                        error: function() {
                                            Swal.fire({
                                                title: 'Error',
                                                text: 'An error occurred while banning the account',
                                                icon: 'error',
                                                confirmButtonColor: '#1a8ce0'
                                            });
                                        }
                                    });
                                } else {
                                    let originalValue = select.find('option[selected]').val();
                                    select.val(originalValue);
                                }
                            });
                            return;
                        }

                        if (newStatus === 'suspended') {
                            Swal.fire({
                                title: 'Suspend Seller Account?',
                                text: 'Please specify the reason for suspending this seller account:',
                                input: 'textarea',
                                inputPlaceholder: 'Enter suspension reason...',
                                showCancelButton: true,
                                confirmButtonColor: '#ef4444',
                                cancelButtonColor: '#6b7280',
                                confirmButtonText: 'Yes, Suspend Account',
                                inputValidator: (value) => {
                                    if (!value) {
                                        return 'You must enter a reason to suspend the account!';
                                    }
                                }
                            }).then((result) => {
                                if (result.isConfirmed) {
                                    let reason = result.value;
                                    form.find('input[name="suspension_reason"]').remove();
                                    form.append(`<input type="hidden" name="suspension_reason" value="${reason}">`);

                                    $.ajax({
                                        url: form.attr('action'),
                                        type: 'POST',
                                        data: form.serialize(),
                                        success: function(response) {
                                            if (response.success) {
                                                Swal.fire({
                                                    title: 'Suspended!',
                                                    text: response.message,
                                                    icon: 'success',
                                                    confirmButtonColor: '#1a8ce0'
                                                }).then(() => {
                                                    window.location.reload();
                                                });
                                            } else {
                                                Swal.fire({
                                                    title: 'Error',
                                                    text: 'Something went wrong',
                                                    icon: 'error',
                                                    confirmButtonColor: '#1a8ce0'
                                                });
                                            }
                                        },
                                        error: function() {
                                            Swal.fire({
                                                title: 'Error',
                                                text: 'An error occurred while suspending the account',
                                                icon: 'error',
                                                confirmButtonColor: '#1a8ce0'
                                            });
                                        }
                                    });
                                } else {
                                    let originalValue = select.find('option[selected]').val();
                                    select.val(originalValue);
                                }
                            });
                            return;
                        }

                        Swal.fire({
                            title: 'Update Status?',
                            text: 'Change seller status to ' + statusText + '?',
                            icon: 'warning',
                            showCancelButton: true,
                            confirmButtonColor: '#1a8ce0',
                            cancelButtonColor: '#6b7280',
                            confirmButtonText: 'Yes, update it!'
                        }).then((result) => {
                            if (result.isConfirmed) {
                                $.ajax({
                                    url: form.attr('action'),
                                    type: 'POST',
                                    data: form.serialize(),
                                    success: function(response) {
                                        if (response.success) {
                                            Swal.fire({
                                                title: 'Updated!',
                                                text: response.message,
                                                icon: 'success',
                                                confirmButtonColor: '#1a8ce0'
                                            }).then(() => {
                                                window.location.reload();
                                            });
                                        } else {
                                            Swal.fire({
                                                title: 'Error',
                                                text: 'Something went wrong',
                                                icon: 'error',
                                                confirmButtonColor: '#1a8ce0'
                                            });
                                        }
                                    },
                                    error: function() {
                                        Swal.fire({
                                            title: 'Error',
                                            text: 'An error occurred',
                                            icon: 'error',
                                            confirmButtonColor: '#1a8ce0'
                                        });
                                    }
                                });
                            } else {
                                // Reset select to previous value if cancelled
                                let originalValue = select.find('option[selected]').val();
                                select.val(originalValue);
                            }
                        });
                    });
                });
</script>
@endsection
