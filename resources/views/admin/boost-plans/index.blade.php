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
            display: inline-flex;
            align-items: center;
            justify-content: center;
            padding: 0;
            transition: all 0.2s ease;
        }

        button.btn.toggle-details.d-md-none.expanded {
            background: #ef4444;
            border-color: #ef4444;
            color: white;
        }

        .dt-hasChild td {
            border-bottom: none !important;
        }

        .mobile-details-row td {
            padding: 0 !important;
            border-bottom: none !important;
        }

        .mobile-details-wrapper {
            padding: 15px 20px;
            background-color: #f8fafc;
            border-left: 3px solid #2B9EF5;
        }

        .mobile-detail-item {
            display: flex;
            flex-direction: column;
            margin-bottom: 12px;
        }

        .mobile-detail-item:last-child {
            margin-bottom: 0;
        }

        .mobile-detail-label {
            font-size: 0.75rem;
            text-transform: uppercase;
            color: var(--color-secondary-text);
            font-weight: 600;
            margin-bottom: 4px;
        }

        .mobile-detail-value {
            font-size: 0.9rem;
            color: var(--color-primary-text);
        }
        
        @media (min-width: 768px) {
            .d-md-none {
                display: none !important;
            }
        }

        @media (max-width: 767px) {
            .hide-mobile {
                display: none !important;
            }
            .desktop-actions {
                display: none !important;
            }
            .page-header {
                padding: 15px;
                flex-direction: column !important;
                align-items: flex-start !important;
                gap: 16px;
            }
            .page-actions, .page-actions .btn {
                width: 100%;
            }
            .card > div:first-child {
                flex-direction: column !important;
                align-items: stretch !important;
            }
            #plans-search-form {
                width: 100% !important;
                margin-left: 0 !important;
                flex-direction: column !important;
                align-items: stretch !important;
            }
            #plans-search-form > div, #plans-search-form > select, #plans-search-form > a {
                width: 100% !important;
            }
        }
    </style>
    <div class="page-header d-flex justify-content-between align-items-center mb-4">
        <div class="page-title">
            <h1>Dynamic Boost Plans</h1>
            <p>Manage pricing, duration, and details of video boost plans available for sellers.</p>
        </div>
        <div class="page-actions">
            <a href="{{ route('admin.boost-plans.create') }}" class="btn btn-primary">
                <i class="fa-solid fa-plus"></i> Create New Boost Plan
            </a>
        </div>
    </div>


    <div class="card" style="padding: 0;">
        <!-- Table Header: Title + Search -->
        <div
            style="display: flex; align-items: center; justify-content: space-between; padding: 18px 20px; border-bottom: 1px solid var(--color-drawer-divider); flex-wrap: wrap; gap: 12px;">
            <div style="font-weight: 600; color: var(--color-primary-text-light); font-size: 1rem;">
                All Boost Plans
            </div>

            <form action="{{ route('admin.boost-plans.index') }}" method="GET" id="plans-search-form"
                style="display: flex; justify-content: flex-end; align-items: center; width: 420px; margin-left: auto; flex-wrap: wrap; gap: 12px; max-width: 100%;">

                <div style="position: relative; width: 100%;">
                    <i class="fa-solid fa-magnifying-glass"
                        style="position: absolute; left: 12px; top: 50%; transform: translateY(-50%); color: var(--color-secondary-text); font-size: 0.9rem;"></i>

                    <input type="text" name="search" id="plans-search-input" value="{{ request('search') }}"
                        placeholder="Search plans..." class="form-input"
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
                    <a href="{{ route('admin.boost-plans.index') }}"
                        style="color: var(--color-secondary-text); text-decoration: none; font-size: 0.85rem; white-space: nowrap;">
                        Clear
                    </a>
                @endif
            </form>
        </div>

        <!-- Table -->
        <div style="overflow-x: auto;">
            <table class="admin-table" id="plansTable" style="margin: 0;">
                <thead>
                    <tr>
                        <th class="hide-mobile" style="padding: 12px 20px;">ID</th>
                        <th>PLAN NAME</th>
                        <th class="hide-mobile">PRICE</th>
                        <th class="hide-mobile">DURATION</th>
                        <th class="hide-mobile">ALLOWED CATEGORIES</th>
                        <th class="hide-mobile">DESCRIPTION</th>
                        <th class="hide-mobile">STATUS</th>
                        <th style="text-align: right; padding-right: 20px;" data-orderable="false">ACTIONS</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($plans as $index => $plan)
                        <tr>
                            <td class="hide-mobile" style="padding: 14px 20px; color: var(--color-secondary-text); font-size: 0.9rem; font-weight: 700;">
                                #{{ $plan->id }}
                            </td>
                            <td>
                                <div style="font-weight: 600; color: var(--color-primary-text-light);">
                                    {{ $plan->name }}
                                </div>
                            </td>
                            <td class="hide-mobile" style="font-weight: 600; color: var(--color-primary-text-light);">
                                £{{ number_format($plan->price, 2) }}
                            </td>
                            <td class="hide-mobile" style="color: var(--color-primary-text-light); font-weight: 600;">
                                {{ $plan->duration_days }} Days
                            </td>
                            <td class="hide-mobile">
                                @if ($plan->allowed_categories === 0)
                                    <span style="font-weight: 600; color: var(--color-success);">All Categories</span>
                                @else
                                    <span style="font-weight: 600; color: var(--color-primary-text-light);">Max {{ $plan->allowed_categories }}</span>
                                @endif
                            </td>
                            <td class="hide-mobile" style="color: var(--color-secondary-text); font-size: 0.85rem; max-width: 250px;">
                                {{ Str::limit($plan->description ?: 'No description', 40) }}
                            </td>
                            <td class="hide-mobile">
                                @if ($plan->status)
                                    <span class="status-badge success">Active</span>
                                @else
                                    <span class="status-badge warning">Inactive</span>
                                @endif
                            </td>
                            <td style="text-align: right; padding-right: 20px;">
                                <div class="desktop-actions" style="display: inline-flex; gap: 8px;">
                                    <a href="{{ route('admin.boost-plans.edit', $plan->id) }}" class="btn"
                                        style="padding: 6px 10px; background-color: rgba(255, 156, 0, 0.1); color: var(--color-accent-orange);"
                                        title="Edit">
                                        <i class="fa-solid fa-pen-to-square"></i>
                                    </a>
                                    <form action="{{ route('admin.boost-plans.destroy', $plan->id) }}" method="POST"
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
                                <button class="btn btn-secondary toggle-details d-md-none">
                                    <i class="fa fa-plus"></i>
                                </button>
                                <template class="mobile-details-template">
                                    <div class="mobile-details-wrapper">
                                        <div class="mobile-detail-item">
                                            <span class="mobile-detail-label">PRICE</span>
                                            <span class="mobile-detail-value">£{{ number_format($plan->price, 2) }}</span>
                                        </div>
                                        <div class="mobile-detail-item">
                                            <span class="mobile-detail-label">DURATION</span>
                                            <span class="mobile-detail-value">{{ $plan->duration_days }} Days</span>
                                        </div>
                                        <div class="mobile-detail-item">
                                            <span class="mobile-detail-label">ALLOWED CATEGORIES</span>
                                            <span class="mobile-detail-value">
                                                @if ($plan->allowed_categories === 0)
                                                    <span style="font-weight: 600; color: var(--color-success);">All Categories</span>
                                                @else
                                                    <span style="font-weight: 600; color: var(--color-primary-text-light);">Max {{ $plan->allowed_categories }}</span>
                                                @endif
                                            </span>
                                        </div>
                                        <div class="mobile-detail-item">
                                            <span class="mobile-detail-label">DESCRIPTION</span>
                                            <span class="mobile-detail-value">{{ $plan->description ?: 'No description' }}</span>
                                        </div>
                                        <div class="mobile-detail-item">
                                            <span class="mobile-detail-label">STATUS</span>
                                            <span class="mobile-detail-value">
                                                @if ($plan->status)
                                                    <span class="status-badge success">Active</span>
                                                @else
                                                    <span class="status-badge warning">Inactive</span>
                                                @endif
                                            </span>
                                        </div>
                                        <div class="mobile-detail-item">
                                            <span class="mobile-detail-label">ACTIONS</span>
                                            <div class="mobile-detail-value" style="display: flex; gap: 8px;">
                                                <a href="{{ route('admin.boost-plans.edit', $plan->id) }}" class="btn" style="width: 36px; height: 36px; padding: 0; display: inline-flex; align-items: center; justify-content: center; background-color: rgba(255, 156, 0, 0.1); color: var(--color-accent-orange);" title="Edit">
                                                    <i class="fa-solid fa-pen-to-square"></i>
                                                </a>
                                                <form action="{{ route('admin.boost-plans.destroy', $plan->id) }}" method="POST" class="ajax-action-form" style="display: inline;">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="button" class="btn ajax-action-btn" data-action="Delete" data-color="#ef4444" style="width: 36px; height: 36px; padding: 0; display: inline-flex; align-items: center; justify-content: center; background-color: rgba(239, 68, 68, 0.1); color: var(--color-error);" title="Delete">
                                                        <i class="fa-solid fa-trash-can"></i>
                                                    </button>
                                                </form>
                                            </div>
                                        </div>
                                    </div>
                                </template>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8"
                                style="text-align: center; padding: 40px; color: var(--color-secondary-text);">
                                <i class="fa-solid fa-rocket"
                                    style="font-size: 2.5rem; margin-bottom: 12px; display: block; opacity: 0.4;"></i>
                                No boost plans found.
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
                @if ($plans->total() > 0)
                    Showing {{ $plans->firstItem() }} to {{ $plans->lastItem() }} of {{ $plans->total() }} results
                @else
                    No results found
                @endif
            </div>
            <div>
                {{ $plans->appends(request()->query())->links() }}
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
                // Destroy existing DataTable if it exists
                if ($.fn.DataTable.isDataTable('#plansTable')) {
                    $('#plansTable').DataTable().destroy();
                }
                
                // Initialize DataTable
                var table = $('#plansTable').DataTable({
                    paging: false,
                    searching: false,
                    info: false,
                    ordering: true,
                    order: [], // No initial sorting
                    columnDefs: [
                        { orderable: false, targets: [7] } // Disable sort on Actions column only
                    ],
                    autoWidth: false,
                    language: {
                        emptyTable: "No boost plans found"
                    }
                });
                
                $('#plansTable').on('click', '.toggle-details', function(e) {
                    e.preventDefault();
                    e.stopPropagation();

                    var tr = $(this).closest('tr');
                    var row = table.row(tr);
                    var btn = $(this);

                    if (row.child.isShown()) {
                        row.child.hide();
                        tr.removeClass('shown');
                        btn.removeClass('expanded');
                        btn.find('i').removeClass('fa-minus').addClass('fa-plus');
                    } else {
                        var template = tr.find('.mobile-details-template').html();
                        if(template) {
                            row.child(template, 'mobile-details-row').show();
                            tr.addClass('shown');
                            btn.addClass('expanded');
                            btn.find('i').removeClass('fa-plus').addClass('fa-minus');
                        }
                    }
                });
            }

            // Initialize DataTable on load
            // Initialize DataTable only if table has actual data
setTimeout(function () {

    let rowCount = $('#plansTable tbody tr').length;
    let firstRowColumns = $('#plansTable tbody tr:first td').length;

    if (rowCount > 0 && firstRowColumns === 8) {
        initDataTable();
    }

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
                    // Initialize DataTable only if table has actual data
setTimeout(function () {

    let rowCount = $('#plansTable tbody tr').length;
    let firstRowColumns = $('#plansTable tbody tr:first td').length;

    if (rowCount > 0 && firstRowColumns === 8) {
        initDataTable();
    }

}, 100);
                });
            });
        });
    </script>
    <script src="{{ public_asset('js/admin-ajax-form.js') }}"></script>
@endsection
