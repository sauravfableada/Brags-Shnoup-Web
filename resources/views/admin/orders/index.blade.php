@extends('layouts.admin')

@section('content')
    <div class="page-header">
        <div class="page-title">
            <h1>Orders Management</h1>
            <p>Manage and view all orders placed by customers on the platform.</p>
        </div>
    </div>


    <div class="card" style="padding: 0;">
        <!-- Table Header: Title + Search -->
        <div
            style="display: flex; align-items: center; justify-content: space-between; padding: 18px 20px; border-bottom: 1px solid var(--color-drawer-divider); flex-wrap: wrap; gap: 12px;">
            <div style="font-weight: 600; color: var(--color-primary-text-light); font-size: 1rem;">
                All Orders
            </div>

            <form action="{{ route('admin.orders.index') }}" method="GET" id="orders-search-form"
                style="display: flex; justify-content: flex-end; align-items: center; width: 420px; margin-left: auto;">

                <div style="position: relative; width: 100%;">
                    <i class="fa-solid fa-magnifying-glass"
                        style="position: absolute; left: 12px; top: 50%; transform: translateY(-50%); color: var(--color-secondary-text); font-size: 0.9rem;"></i>

                    <input type="text" name="search" id="orders-search-input" value="{{ request('search') }}"
                        placeholder="Search orders..." class="form-input"
                        style="
                            width: 100%;
                            height: 38px;
                            padding-left: 36px;
                            border-radius: 8px;
                            border: 1px solid var(--color-drawer-divider);
                            background: var(--color-workspace-bg);
                            color: var(--color-drawer-text);
                        ">
                </div>

                @if (request('search'))
                    <a href="{{ route('admin.orders.index') }}"
                        style="color: var(--color-secondary-text); text-decoration: none; font-size: 0.85rem; white-space: nowrap;">
                        Clear
                    </a>
                @endif
            </form>
        </div>

        <!-- Table -->
        <div style="overflow-x: auto;">
            <table class="admin-table" id="ordersTable" style="margin: 0;">
                <thead>
                    <tr>
                        <th style="padding: 12px 20px;">ORDER ID</th>
                        <th>CUSTOMER</th>
                        <th>TOTAL AMOUNT</th>
                        <th>STATUS</th>
                        <th>DATE</th>
                        <th style="text-align: right; padding-right: 20px;" data-orderable="false">ACTIONS</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($orders as $index => $order)
                        <tr>
                            <td style="padding: 14px 20px; color: var(--color-secondary-text); font-size: 0.9rem;">
                                #ORD-{{ $order->id }}
                                @if ($order->type === 'subscription')
                                    <span class="status-badge"
                                        style="font-size: 0.7rem; padding: 4px 8px; margin-left: 8px; background-color: rgba(59, 130, 246, 0.1); color: #3b82f6; display: inline-block; border-radius: 4px;">
                                        Subscription
                                    </span>
                                @else
                                    <span class="status-badge"
                                        style="font-size: 0.7rem; padding: 4px 8px; margin-left: 8px; background-color: rgba(16, 185, 129, 0.1); color: #10b981; display: inline-block; border-radius: 4px;">
                                        Product
                                    </span>
                                @endif
                            </td>
                            <td>
                                <div style="display: flex; align-items: center; gap: 12px;">
                                    <div class="profile-avatar"
                                        style="width: 38px; height: 38px; font-size: 0.95rem; font-weight: 600;">
                                        @if ($order->user)
                                            {{ strtoupper(substr($order->user->name, 0, 1)) }}
                                        @else
                                            G
                                        @endif
                                    </div>
                                    <div>
                                        <div style="font-weight: 600; color: var(--color-primary-text-light);">
                                            @if ($order->user)
                                                {{ $order->user->name }}
                                            @else
                                                Guest
                                            @endif
                                        </div>
                                        @if ($order->user)
                                            <div style="font-size: 0.8rem; color: var(--color-secondary-text);">
                                                {{ $order->user->email }}
                                            </div>
                                        @endif
                                    </div>
                                </div>
                            </td>
                            <td style="font-weight: 600; color: var(--color-primary-text-light);">
                                £{{ number_format($order->total, 2) }}
                            </td>
                            <td>
                                @if ($order->status === 'completed' || $order->status === 'processing')
                                    <span class="status-badge success">{{ ucfirst($order->status) }}</span>
                                @elseif($order->status === 'failed')
                                    <span class="status-badge error">Failed</span>
                                @else
                                    <span class="status-badge warning">{{ ucfirst($order->status) }}</span>
                                @endif
                            </td>
                            <td style="color: var(--color-secondary-text); font-size: 0.85rem;">
                                {{ $order->created_at->format('d M Y') }}
                            </td>
                             <td style="text-align: right; padding-right: 20px;">
                                 <div style="display: inline-flex; gap: 8px;">
                                     <a href="{{ route('admin.orders.show', $order->id) }}" class="btn"
                                         style="padding: 6px 10px; background-color: rgba(43, 158, 245, 0.1); color: var(--color-primary-blue);"
                                         title="View Order Details">
                                         <i class="fa-solid fa-eye"></i>
                                     </a>
                                     <a href="{{ route('invoice.show', $order->id) }}?pdf=1" target="_blank" class="btn"
                                         style="padding: 6px 10px; background-color: rgba(16, 185, 129, 0.1); color: #10b981;"
                                         title="View Invoice PDF">
                                         <i class="fa-solid fa-file-invoice"></i>
                                     </a>
                                     <a href="{{ route('invoice.show', $order->id) }}?download=1" class="btn"
                                         style="padding: 6px 10px; background-color: rgba(245, 158, 11, 0.1); color: #f59e0b;"
                                         title="Download Invoice PDF">
                                         <i class="fa-solid fa-download"></i>
                                     </a>
                                 </div>
                             </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6"
                                style="text-align: center; padding: 40px; color: var(--color-secondary-text);">
                                <i class="fa-solid fa-cart-shopping"
                                    style="font-size: 2.5rem; margin-bottom: 12px; display: block; opacity: 0.4;"></i>
                                No orders found.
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
                @if ($orders->total() > 0)
                    Showing {{ $orders->firstItem() }} to {{ $orders->lastItem() }} of {{ $orders->total() }} results
                @else
                    No results found
                @endif
            </div>
            <div>
                {{ $orders->appends(request()->query())->links() }}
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

            // function initDataTable() {
            //     // Destroy existing DataTable if it exists
            //     if ($.fn.DataTable.isDataTable('#ordersTable')) {
            //         $('#ordersTable').DataTable().destroy();
            //     }

            //     // Initialize DataTable
            //     $('#ordersTable').DataTable({
            //         paging: false,
            //         searching: false,
            //         info: false,
            //         ordering: true,
            //         order: [], // No initial sorting
            //         columnDefs: [
            //             { orderable: false, targets: [5] } // Disable sort on Actions column only
            //         ],
            //         autoWidth: false,
            //         language: {
            //             emptyTable: "No orders found"
            //         }
            //     });
            // }
            function initDataTable() {

                // Don't initialize DataTable if only the "No records" row exists
                if ($('#ordersTable tbody tr:first td').attr('colspan')) {
                    return;
                }

                // Destroy existing DataTable
                if ($.fn.DataTable.isDataTable('#ordersTable')) {
                    $('#ordersTable').DataTable().destroy();
                }

                // Initialize DataTable
                $('#ordersTable').DataTable({
                    paging: false,
                    searching: false,
                    info: false,
                    ordering: true,
                    order: [],
                    columnDefs: [{
                        orderable: false,
                        targets: [5]
                    }],
                    autoWidth: false,
                    language: {
                        emptyTable: "No orders found"
                    }
                });
            }
            // Initialize DataTable on load
            setTimeout(function() {
                initDataTable();
            }, 100);

            // Handle AJAX pagination
            $(document).on('click', '.pagination a', function(e) {
                e.preventDefault();

                let url = $(this).attr('href');

                $.get(url, function(response) {
                    if ($.fn.DataTable) { $('.card table.dataTable').DataTable().destroy(); }
                    $('.card').replaceWith(
                        $(response).find('.card')
                    );

                    // Re-initialize DataTable after content update
                    setTimeout(function() {
                        initDataTable();
                    }, 100);
                });
            });
        });
    </script>
@endsection
