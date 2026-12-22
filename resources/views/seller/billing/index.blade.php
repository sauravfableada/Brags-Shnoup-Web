@extends('layouts.app')

@section('content')
<link rel="stylesheet" href="{{ public_asset('css/modern-reports.css') }}">

<div class="reports-container">
    <div class="page-header d-flex justify-content-between align-items-center mb-4">
        <div class="page-title">
            <h1>Billing History</h1>
            <p>View and download all your invoices and payment details.</p>
        </div>
    </div>

    <!-- Stats Grid matching modern-reports.css -->
    <div class="stats-grid" id="ajax-stats-grid" style="margin-bottom: 30px;">
        <div class="stat-card blue">
            <div class="stat-icon-wrap stat-icon-blue"><i class="fa-solid fa-file-invoice"></i></div>
            <div class="stat-content">
                <span class="stat-label">Total Invoices</span>
                <span class="stat-value">{{ $stats->totalInvoices }}</span>
            </div>
        </div>
        <div class="stat-card green">
            <div class="stat-icon-wrap stat-icon-green"><i class="fa-solid fa-check-double"></i></div>
            <div class="stat-content">
                <span class="stat-label">Paid Invoices</span>
                <span class="stat-value">{{ $stats->paidInvoices }}</span>
            </div>
        </div>
        <div class="stat-card orange">
            <div class="stat-icon-wrap stat-icon-orange"><i class="fa-solid fa-hourglass-half"></i></div>
            <div class="stat-content">
                <span class="stat-label">Pending Payment</span>
                <span class="stat-value">{{ $stats->pendingInvoices }}</span>
            </div>
        </div>
        <div class="stat-card red">
            <div class="stat-icon-wrap stat-icon-red"><i class="fa-solid fa-sack-dollar"></i></div>
            <div class="stat-content">
                <span class="stat-label">Total Amount</span>
                <span class="stat-value">£{{ $stats->totalAmount }}</span>
            </div>
        </div>
    </div>

    <div class="card" style="padding: 0;">
        <!-- Table Header: Title + Search -->
        <div style="display: flex; align-items: center; justify-content: space-between; padding: 18px 20px; border-bottom: 1px solid var(--color-drawer-divider); flex-wrap: wrap; gap: 12px;">
            <div style="font-weight: 600; color: var(--color-primary-text-light); font-size: 1rem;">
                All Invoices
            </div>

            <form action="{{ route('seller.billing.index') }}" method="GET" id="billing-search-form"
                style="display: flex; justify-content: flex-end; align-items: center; flex-grow: 1; margin-left: 20px; gap: 12px;">
                
                <div style="position: relative; flex-grow: 1; max-width: 400px;">
                    <i class="fa-solid fa-magnifying-glass"
                        style="position: absolute; left: 12px; top: 50%; transform: translateY(-50%); color: var(--color-secondary-text); font-size: 0.9rem;"></i>
                    <input type="text" name="search" id="billing-search-input" value="{{ request('search') }}"
                        placeholder="Search invoices..." class="form-input"
                        style="width: 100%; height: 38px; padding-left: 36px; border-radius: 8px; border: 1px solid var(--color-drawer-divider); background: var(--color-workspace-bg); color: var(--color-drawer-text);">
                </div>

                <select name="sort" class="form-select" onchange="$(this.form).trigger('submit')" style="width: auto; min-width: 130px; height: 38px; border-radius: 8px; border: 1px solid var(--color-drawer-divider); background: var(--color-workspace-bg); color: var(--color-drawer-text);">
                    <option value="latest" {{ request('sort') == 'latest' || !request('sort') ? 'selected' : '' }}>Latest</option>
                    <option value="oldest" {{ request('sort') == 'oldest' ? 'selected' : '' }}>Oldest</option>
                    <option value="paid" {{ request('sort') == 'paid' ? 'selected' : '' }}>Paid</option>
                    <option value="pending" {{ request('sort') == 'pending' ? 'selected' : '' }}>Pending</option>
                </select>

                @if(request('search') || request('sort'))
                    <a href="{{ route('seller.billing.index') }}"
                        style="color: var(--color-secondary-text); text-decoration: none; font-size: 0.85rem; white-space: nowrap;">
                        Clear Filters
                    </a>
                @endif
            </form>
        </div>

        <div style="overflow-x: auto;">
            <table class="admin-table" id="billingTable" style="margin: 0; width: 100%; word-break: break-word;">
                <thead>
                    <tr>
                        <th style="padding: 12px 20px;">INVOICE ID</th>
                        <th>DATE</th>
                        <th>AMOUNT</th>
                        <th>STATUS</th>
                        <th style="text-align: right; padding-right: 20px;" data-orderable="false">ACTIONS</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($invoices as $invoice)
                        <tr>
                            <td style="padding: 14px 20px; font-weight: 600; color: var(--color-primary-text-light);">
                                #{{ $invoice->id }}
                            </td>
                            <td style="color: var(--color-secondary-text); font-size: 0.9rem;">
                                {{ $invoice->date }}
                            </td>
                            <td style="color: var(--color-primary-text-light); font-weight: 500;">
                                {{ $invoice->currency_symbol }}{{ $invoice->amount }}
                            </td>
                            <td>
                                @if(strtolower($invoice->status) === 'paid')
                                    <span style="background-color: rgba(34, 197, 94, 0.1); color: #16a34a; font-size: 0.75rem; padding: 4px 10px; border-radius: 6px; font-weight: 600; text-transform: uppercase;"><i class="fa-solid fa-check"></i> Paid</span>
                                @elseif($invoice->is_due)
                                    <span style="background-color: rgba(239, 68, 68, 0.1); color: #ef4444; font-size: 0.75rem; padding: 4px 10px; border-radius: 6px; font-weight: 600; text-transform: uppercase;"><i class="fa-solid fa-xmark"></i> Due</span>
                                @else
                                    <span style="background-color: rgba(245, 158, 11, 0.1); color: #d97706; font-size: 0.75rem; padding: 4px 10px; border-radius: 6px; font-weight: 600; text-transform: uppercase;"><i class="fa-solid fa-clock"></i> {{ $invoice->status }}</span>
                                @endif
                            </td>
                            <td style="text-align: right; padding-right: 20px;">
                                <div style="display: inline-flex; gap: 8px;">
                                    <a href="{{ $invoice->view_url }}" class="btn" style="padding: 6px 12px; background: rgba(59, 130, 246, 0.1); color: #3b82f6; border-radius: 6px; text-decoration: none;" title="View Details">
                                        <i class="fa-solid fa-eye"></i>
                                    </a>
                                    <a href="{{ $invoice->download_url }}" class="btn" style="padding: 6px 12px; background: var(--color-workspace-bg); border: 1px solid var(--color-drawer-divider); color: var(--color-secondary-text); border-radius: 6px; text-decoration: none;" title="Download Invoice">
                                        <i class="fa-solid fa-download"></i>
                                    </a>
                                </div>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        <div class="pagination-container" style="padding: 15px 20px; border-top: 1px solid var(--color-drawer-divider);">
            {{ $invoices->appends(request()->query())->links() }}
        </div>
    </div>
</div>
@endsection

@section('scripts')
<!-- DataTables CSS & JS -->
<link rel="stylesheet" href="https://cdn.datatables.net/1.13.6/css/dataTables.bootstrap4.min.css">
<script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/1.13.6/js/dataTables.bootstrap4.min.js"></script>

<script>
    $(document).ready(function() {
        function initDataTables() {
            if ($.fn.DataTable.isDataTable('#billingTable')) {
                $('#billingTable').DataTable().destroy();
            }

            $('#billingTable').DataTable({
                "paging": false,
                "lengthChange": false,
                "searching": false, 
                "ordering": true,
                "info": false,
                "autoWidth": false,
                "responsive": true,
                "order": [],
                "language": {
                    "emptyTable": "No invoices found."
                }
            });
        }

        // Initialize on first load
        initDataTables();

        // Re-initialize after AJAX search replaces the table HTML
        $(document).on('ajax-search-complete', function() {
            initDataTables();
        });
    });
</script>
@endsection
