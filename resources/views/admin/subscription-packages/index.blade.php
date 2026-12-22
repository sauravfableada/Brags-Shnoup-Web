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
            #packages-search-form {
                width: 100% !important;
                max-width: none !important;
            }
        }
    </style>

    <div class="page-header d-flex justify-content-between align-items-center mb-4">
        <div class="page-title">
            <h1>Subscription Packages</h1>
            <p>Manage subscription plans available for users.</p>
        </div>
        <div class="page-actions">
            <a href="{{ route('admin.subscription-packages.create') }}" class="btn btn-primary">
                <i class="fa-solid fa-plus"></i> Create New Package
            </a>
        </div>
    </div>


    <div class="card" style="padding: 0;">
        <!-- Table Header: Title + Search -->
        <div
            style="display: flex; align-items: center; justify-content: space-between; padding: 18px 20px; border-bottom: 1px solid var(--color-drawer-divider); flex-wrap: wrap; gap: 12px;">
            <div style="font-weight: 600; color: var(--color-primary-text-light); font-size: 1rem;">
                All Subscription Packages
            </div>

            <form action="{{ route('admin.subscription-packages.index') }}" method="GET" id="packages-search-form"
                style="display: flex; justify-content: flex-end; align-items: center; max-width: 420px; flex: 1; margin-left: auto;">

                <div style="position: relative; width: 100%;">
                    <i class="fa-solid fa-magnifying-glass"
                        style="position: absolute; left: 12px; top: 50%; transform: translateY(-50%); color: var(--color-secondary-text); font-size: 0.9rem;"></i>

                    <input type="text" name="search" id="packages-search-input" value="{{ request('search') }}"
                        placeholder="Search packages..." class="form-input"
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
                    <a href="{{ route('admin.subscription-packages.index') }}"
                        style="color: var(--color-secondary-text); text-decoration: none; font-size: 0.85rem; white-space: nowrap;">
                        Clear
                    </a>
                @endif
            </form>
        </div>

        <!-- Table -->
        <div style="overflow-x: auto;">
            <table class="admin-table" id="packagesTable" style="margin: 0; width: 100%;">
                <thead>
                    <tr>
                        <th class="hide-mobile" style="padding: 12px 20px;">SR.NO</th>
                        <th>PACKAGE NAME</th>
                        <th class="hide-mobile">PRICE</th>
                        <th class="hide-mobile">DURATION</th>

                        <th class="hide-mobile">STATUS</th>
                        <th style="text-align: right; padding-right: 20px;" data-orderable="false">ACTIONS</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($packages as $index => $package)
                        <tr>
                            <td class="hide-mobile" style="padding: 14px 20px; color: var(--color-secondary-text); font-size: 0.9rem;">
                                {{ $packages->firstItem() + $index }}</td>
                            <td>
                                <div style="font-weight: 600; color: var(--color-primary-text-light);">{{ $package->name }}
                                </div>
                                @if ($package->short_description)
                                    <div style="font-size: 0.8rem; color: var(--color-secondary-text);">
                                        {{ $package->short_description }}</div>
                                @endif
                            </td>
                            <td class="hide-mobile">
                                <div style="font-weight: 600; color: var(--color-primary-text-light);">
                                    {{ $package->price }} {{ $package->currency }}</div>
                                @if ($package->tax_amount)
                                    <div style="font-size: 0.8rem; color: var(--color-secondary-text);">
                                        +{{ $package->tax_amount }} tax</div>
                                @endif
                            </td>
                            <td class="hide-mobile" style="color: var(--color-primary-text-light);">
                                {{ $package->duration_label ?? $package->period . ' ' . ucfirst($package->period_type) }}
                            </td>
                            <td class="hide-mobile">
                                @if ($package->status)
                                    <span class="status-badge success">Active</span>
                                @else
                                    <span class="status-badge warning">Inactive</span>
                                @endif
                            </td>
                            <td style="text-align: right; padding-right: 20px;">
                                <button class="btn toggle-details d-md-none" type="button" style="margin-right:8px;">
                                    <i class="fa-solid fa-plus"></i>
                                </button>
                                <div class="desktop-actions" style="display: inline-flex; gap: 8px;">
                                    <a href="{{ route('admin.subscription-packages.show', $package->id) }}" class="btn"
                                        style="width: 32px; height: 32px; padding: 0; display: inline-flex; align-items: center; justify-content: center; background-color: rgba(43, 158, 245, 0.1); color: var(--color-primary-blue); border-radius: 6px;"
                                        title="View">
                                        <i class="fa-solid fa-eye"></i>
                                    </a>
                                    <a href="{{ route('admin.subscription-packages.edit', $package->id) }}" class="btn"
                                        style="width: 32px; height: 32px; padding: 0; display: inline-flex; align-items: center; justify-content: center; background-color: rgba(255, 156, 0, 0.1); color: var(--color-accent-orange); border-radius: 6px;"
                                        title="Edit">
                                        <i class="fa-solid fa-pen-to-square"></i>
                                    </a>
                                </div>
                                <template class="mobile-details-template">
                                    <div class="mobile-details-wrapper">
                                        <div class="mobile-detail-item">
                                            <span class="mobile-detail-label">PRICE</span>
                                            <span class="mobile-detail-value">
                                                <div style="font-weight: 600; color: var(--color-primary-text-light); display: inline-block;">{{ $package->price }} {{ $package->currency }}</div>
                                                @if ($package->tax_amount)
                                                    <div style="font-size: 0.8rem; color: var(--color-secondary-text); display: inline-block; margin-left: 4px;">+{{ $package->tax_amount }} tax</div>
                                                @endif
                                            </span>
                                        </div>

                                        <div class="mobile-detail-item">
                                            <span class="mobile-detail-label">DURATION</span>
                                            <span class="mobile-detail-value">{{ $package->duration_label ?? $package->period . ' ' . ucfirst($package->period_type) }}</span>
                                        </div>

                                        <div class="mobile-detail-item">
                                            <span class="mobile-detail-label">STATUS</span>
                                            <span class="mobile-detail-value">
                                                @if ($package->status)
                                                    <span class="status-badge success" style="display:inline-block;">Active</span>
                                                @else
                                                    <span class="status-badge warning" style="display:inline-block;">Inactive</span>
                                                @endif
                                            </span>
                                        </div>
                                        
                                        <div class="mobile-detail-item" style="margin-top:12px;">
                                            <span class="mobile-detail-label">ACTIONS</span>
                                            <div style="display: flex; gap: 8px;">
                                                <a href="{{ route('admin.subscription-packages.show', $package->id) }}" class="btn"
                                                    style="width: 36px; height: 36px; padding: 0; display: inline-flex; align-items: center; justify-content: center; background-color: rgba(43, 158, 245, 0.1); color: var(--color-primary-blue); border-radius: 6px;"
                                                    title="View">
                                                    <i class="fa-solid fa-eye"></i>
                                                </a>
                                                <a href="{{ route('admin.subscription-packages.edit', $package->id) }}" class="btn"
                                                    style="width: 36px; height: 36px; padding: 0; display: inline-flex; align-items: center; justify-content: center; background-color: rgba(255, 156, 0, 0.1); color: var(--color-accent-orange); border-radius: 6px;"
                                                    title="Edit">
                                                    <i class="fa-solid fa-pen-to-square"></i>
                                                </a>
                                            </div>
                                        </div>
                                    </div>
                                </template>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6"
                                style="text-align: center; padding: 40px; color: var(--color-secondary-text);">
                                <i class="fa-solid fa-crown"
                                    style="font-size: 2.5rem; margin-bottom: 12px; display: block; opacity: 0.4;"></i>
                                No subscription packages found.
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
                @if ($packages->total() > 0)
                    Showing {{ $packages->firstItem() }} to {{ $packages->lastItem() }} of {{ $packages->total() }}
                    results
                @else
                    No results found
                @endif
            </div>
            <div>
                {{ $packages->appends(request()->query())->links() }}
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
    if ($('#packagesTable tbody tr:first td').attr('colspan')) {
        return;
    }

    // Destroy existing DataTable if it exists
    if ($.fn.DataTable.isDataTable('#packagesTable')) {
        $('#packagesTable').DataTable().destroy();
    }

    // Initialize DataTable
    $('#packagesTable').DataTable({
        paging: false,
        searching: false,
        info: false,
        ordering: true,
        order: [],
        columnDefs: [
            {
                orderable: false,
                targets: [5]
            }
        ],
        autoWidth: false,
        language: {
            emptyTable: "No subscription packages found"
        }
    });
}

            // Initialize DataTable on load
            setTimeout(function() {
                initDataTable();
            }, 100);

            // Mobile Toggle Details using DataTables Child Row API
            $(document).on('click', '.toggle-details', function(e) {
                e.preventDefault();
                let btn = $(this);
                let tr = btn.closest('tr');
                let table = $('#packagesTable').DataTable();
                
                if (!$.fn.DataTable.isDataTable('#packagesTable')) {
                    return;
                }
                
                let row = table.row(tr);
                
                if (row.child.isShown()) {
                    row.child.hide();
                    tr.removeClass('shown');
                    btn.removeClass('expanded').html('<i class="fa-solid fa-plus"></i>');
                } else {
                    let templateHtml = tr.find('.mobile-details-template').html();
                    
                    table.rows().every(function() {
                        if (this.child.isShown()) {
                            this.child.hide();
                            $(this.node()).removeClass('shown');
                            $(this.node()).find('.toggle-details').removeClass('expanded').html('<i class="fa-solid fa-plus"></i>');
                        }
                    });
                    
                    row.child(templateHtml, 'mobile-details-row').show();
                    tr.addClass('shown');
                    btn.addClass('expanded').html('<i class="fa-solid fa-minus"></i>');
                }
            });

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
    <script src="{{ public_asset('js/admin-ajax-form.js') }}"></script>
@endsection
