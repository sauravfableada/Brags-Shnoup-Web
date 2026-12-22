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
        .admin-table th:nth-child(1),
        .admin-table td:nth-child(1),
        /* Hide Email */
        .admin-table th:nth-child(3),
        .admin-table td:nth-child(3),
        /* Hide Created At */
        .admin-table th:nth-child(4),
        .admin-table td:nth-child(4) {
            display: none;
        }

        .customer-details-row td {
            display: table-cell !important;
            padding: 15px;
            background: #f8f9fa;
        }
        
        .desktop-actions {
            display: none !important;
        }

        .page-header {
            padding: 15px;
            flex-direction: column !important;
            align-items: stretch !important;
            gap: 12px;
        }
        
        .card > div:first-child {
            flex-direction: column !important;
            align-items: stretch !important;
        }

        #customers-search-form {
            width: 100% !important;
            margin-left: 0 !important;
        }
    }

    .customer-details-box {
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

    .customer-details-box hr {
        border: 0;
        border-top: 1px solid var(--color-drawer-divider);
        margin: 16px 0 12px 0;
    }

    .mobile-actions {
        display: flex;
        gap: 12px;
        justify-content: flex-end;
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
</style>
    <div class="page-header d-flex justify-content-between align-items-center mb-4">
        <div class="page-title">
            <h1>Customer Management</h1>
            <p>Manage registered customers of the SHNOUP marketplace.</p>
        </div>
        <div class="page-actions">
            <a href="{{ route('admin.customers.create') }}" class="btn btn-primary">
                <i class="fa-solid fa-user-plus"></i> Add New Customer
            </a>
        </div>
    </div>


    <div class="card" style="padding: 0;">
        <!-- Table Header: Title + Search -->
        <div
            style="display: flex; align-items: center; justify-content: space-between; padding: 18px 20px; border-bottom: 1px solid var(--color-drawer-divider); flex-wrap: wrap; gap: 12px;">
            <div style="font-weight: 600; color: var(--color-primary-text-light); font-size: 1rem;">
                Customers
            </div>

            <form action="{{ route('admin.customers.index') }}" method="GET" id="customers-search-form"
                style="display:flex;justify-content:flex-end;align-items:center;width:420px;margin-left:auto;">

                <div style="position:relative;width:100%;">
                    <i class="fa-solid fa-magnifying-glass"
                        style="position: absolute; left: 12px; top: 50%; transform: translateY(-50%); color: var(--color-secondary-text); font-size: 0.9rem;"></i>

                    <input type="text" name="search" id="customers-search-input" value="{{ request('search') }}"
                        placeholder="Search customers..." class="form-input"
                        style="
        width:100%;
        height:38px;
        padding-left:36px;
        border-radius:8px;
        border:1px solid var(--color-drawer-divider);
        background:var(--color-workspace-bg);
        color:var(--color-drawer-text);
    ">

                </div>

                @if (request('search'))
                    <a href="{{ route('admin.customers.index') }}"
                        style="color: var(--color-secondary-text); text-decoration: none; font-size: 0.85rem; white-space: nowrap;">
                        Clear
                    </a>
                @endif

            </form>
        </div>

        <!-- Table -->
        <div class="table-responsive">
            <table class="admin-table" id="customersTable" style="margin: 0; width: 100%;">
                <thead>
                    <tr>
                        <th style="padding: 12px 20px;">SR.NO</th>
                        <th>CUSTOMER NAME</th>
                        <th>EMAIL</th>
                        <th>CREATED AT</th>
                        <th style="text-align: right; padding-right: 20px;" data-orderable="false">ACTIONS</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($users as $index => $user)
                        <tr>
                            <td style="padding: 14px 20px; color: var(--color-secondary-text); font-size: 0.9rem;">
                                {{ $users->firstItem() + $index }}</td>
                            <td>
                                <div style="display: flex; align-items: center; gap: 12px;">
                                    @if($user->avatar)
                                        <img src="{{ storage_asset($user->avatar) }}" alt="{{ $user->name }}" style="width: 38px; height: 38px; border-radius: 50%; object-fit: cover; display: block; border: 1px solid var(--color-drawer-divider);">
                                    @else
                                        <div class="profile-avatar"
                                            style="width: 38px; height: 38px; font-size: 0.95rem; font-weight: 600;">
                                            {{ strtoupper(substr($user->name, 0, 1)) }}
                                        </div>
                                    @endif
                                    <div style="font-weight: 600; color: var(--color-primary-text-light);">
                                        {{ $user->name }}</div>
                                </div>
                            </td>
                            <td style="color: var(--color-primary-blue);">{{ $user->email }}</td>
                            <td style="color: var(--color-secondary-text); font-size: 0.85rem;">
                                {{ optional($user->created_at)->format('d M Y, h:i A') ?? 'N/A' }}
                            </td>
                            <td style="text-align: right; padding-right: 20px;">
                                <div class="desktop-actions" style="display: inline-flex; gap: 8px;">
                                    <a href="{{ route('admin.customers.show', $user->id) }}" class="btn"
                                        style="padding: 6px 10px; background-color: rgba(43, 158, 245, 0.1); color: var(--color-primary-blue);"
                                        title="View">
                                        <i class="fa-solid fa-eye"></i>
                                    </a>
                                    <a href="{{ route('admin.customers.edit', $user->id) }}" class="btn"
                                        style="padding: 6px 10px; background-color: rgba(255, 156, 0, 0.1); color: var(--color-accent-orange);"
                                        title="Edit">
                                        <i class="fa-solid fa-pen-to-square"></i>
                                    </a>
                                    <form action="{{ route('admin.customers.destroy', $user->id) }}" method="POST"
                                        class="ajax-action-form" style="display: inline;">
                                        @csrf
                                        @method('DELETE')
                                        <button type="button" class="btn ajax-action-btn" data-action="Delete"
                                            data-color="#ef4444"
                                            style="padding: 6px 10px; background-color: rgba(239, 68, 68, 0.1); color: var(--color-error);"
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
                        <tr class="customer-details-row" style="display:none;">
                            <td colspan="5">
                                <div class="customer-details-box">
                                    <div class="detail-row">
                                        <span class="label">Email</span>
                                        <span class="value">{{ $user->email }}</span>
                                    </div>
                                    <div class="detail-row">
                                        <span class="label">Created At</span>
                                        <span class="value">{{ optional($user->created_at)->format('d M Y, h:i A') ?? 'N/A' }}</span>
                                    </div>
                                    <hr>
                                    <div class="mobile-actions">
                                        <a href="{{ route('admin.customers.show', $user->id) }}" class="btn" style="background:#eaf4ff;color:#2b9ef5;">
                                            <i class="fa fa-eye"></i>
                                        </a>
                                        <a href="{{ route('admin.customers.edit', $user->id) }}" class="btn" style="background:#fff5e6;color:#ff9800;">
                                            <i class="fa fa-pen"></i>
                                        </a>
                                        <form action="{{ route('admin.customers.destroy', $user->id) }}" method="POST" class="ajax-action-form" style="display:inline;">
                                            @csrf
                                            @method('DELETE')
                                            <button type="button" class="btn ajax-action-btn" data-action="Delete" data-color="#ef4444" style="background:#ffecec;color:#ef4444;">
                                                <i class="fa fa-trash"></i>
                                            </button>
                                        </form>
                                    </div>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5"
                                style="text-align: center; padding: 40px; color: var(--color-secondary-text);">
                                <i class="fa-solid fa-users-slash"
                                    style="font-size: 2.5rem; margin-bottom: 12px; display: block; opacity: 0.4;"></i>
                                No customers found.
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
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>
    <script src="https://cdn.datatables.net/1.13.6/js/dataTables.bootstrap4.min.js"></script>
    
    <script>
        $(document).ready(function() {
            
            function initDataTable() {
                // Don't initialize DataTable when there is only the "No records" row
                if ($('#customersTable tbody tr:first td').attr('colspan')) {
                    return;
                }
                
                if ($('#customersTable tbody tr.customer-details-row').length) {
                    return;
                }

                // Destroy existing DataTable if it exists
                if ($.fn.DataTable.isDataTable('#customersTable')) {
                    $('#customersTable').DataTable().destroy();
                }
                
                // Initialize DataTable
                $('#customersTable').DataTable({
                    paging: false,
                    searching: false,
                    info: false,
                    ordering: true,
                    order: [], // No initial sorting
                    columnDefs: [
                        { orderable: false, targets: -1 } // Disable sort on Actions column only
                    ],
                    autoWidth: false,
                    language: {
                        emptyTable: "No customers found"
                    }
                });
            }

            $(document).on('ajax-search-complete', function() {
                initDataTable();
            });
            
            $(document).on('click', '.toggle-details', function(e) {
                e.preventDefault();
                e.stopPropagation();

                var $btn = $(this);
                var $tr = $btn.closest('tr');
                var $details = $tr.next('.customer-details-row');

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

            // Initialize DataTable on load
            setTimeout(function() {
                initDataTable();
            }, 100);

            // Auto-submit search form on Enter key
            let customerSearchTimer;

            $(document).on('keyup', '#customers-search-input', function () {
                clearTimeout(customerSearchTimer);

                let search = $(this).val();

                customerSearchTimer = setTimeout(function () {
                    $.ajax({
                        url: "{{ route('admin.customers.index') }}",
                        type: "GET",
                        data: {
                            search: search
                        },
                        success: function (response) {
                            if ($.fn.DataTable) { $('.card table.dataTable').DataTable().destroy(); }
                    $('.card').html(
                                $(response).find('.card').html()
                            );
                            // Re-initialize DataTable after content update
                            setTimeout(function() {
                                initDataTable();
                            }, 100);
                        }
                    });
                }, 400);
            });
        });
    </script>
    <script src="{{ public_asset('js/admin-ajax-form.js') }}"></script>
@endsection
