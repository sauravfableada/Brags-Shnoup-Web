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
        }
    </style>

    <div class="page-header d-flex justify-content-between align-items-center mb-4">
        <div class="page-title">
            <h1>Category Management</h1>
            <p>Add, edit, delete, and structure categories/child categories for listings.</p>
        </div>
        <div class="page-actions">
            <a href="{{ route('admin.categories.create') }}" class="btn btn-primary">
                <i class="fa-solid fa-plus"></i> Add New Category
            </a>
        </div>
    </div>


    <div class="card" style="padding: 0;">
        <!-- Table Header: Title + Search -->
        <div style="display:flex;align-items:center;justify-content:space-between;padding:16px 20px;border-bottom:1px solid var(--color-drawer-divider);flex-wrap:wrap;gap:16px;">
            <div style="font-weight: 600; color: var(--color-primary-text-light); font-size: 1rem; white-space:nowrap;">
                All Categories
            </div>
            <form action="{{ route('admin.categories.index') }}" method="GET" id="categories-search-form"
                style="display:flex;align-items:center;gap:10px;flex-wrap:wrap;margin-bottom:0;flex:1;justify-content:flex-end;">
                <div style="position:relative;width:220px;flex-grow:0;">
                    <i class="fa-solid fa-magnifying-glass"
                        style="position: absolute; left: 12px; top: 50%; transform: translateY(-50%); color: var(--color-secondary-text); font-size: 0.9rem;"></i>
                    <input type="text" name="search" id="category-search-input" value="{{ request('search') }}" placeholder="Search categories..."
                        class="form-input"
                        style="width:100%; height:38px;padding-left:36px;border-radius:8px;border:1px solid var(--color-drawer-divider);background:var(--color-workspace-bg);color:var(--color-drawer-text);">
                </div>
                @if (request('search'))
                    <a href="{{ route('admin.categories.index') }}" class="btn btn-secondary"
                        style="white-space:nowrap;height:38px;line-height:24px;padding:6px 12px;font-size:0.85rem;flex-grow:0;">Clear</a>
                @endif
            </form>
        </div>

        <!-- Table -->
        <div style="overflow-x: auto;">
            <table class="admin-table" id="categoriesTable" style="margin: 0;">
                <thead>
                    <tr>
                        <th class="hide-mobile" style="padding: 12px 20px;">SR.NO</th>
                        <th>NAME</th>
                        <th class="hide-mobile">PARENT CATEGORY</th>
                        <th class="hide-mobile">DESCRIPTION</th>
                        <th class="hide-mobile">VIDEO COUNT</th>
                        <th style="text-align: right; padding-right: 20px;" data-orderable="false">ACTIONS</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($categories as $index => $cat)
                        <tr>
                            <td class="hide-mobile" style="padding: 14px 20px; color: var(--color-secondary-text); font-size: 0.9rem;">
                                {{ $categories->firstItem() + $index }}</td>
                            <td>
                                <strong style="color: var(--color-primary-text-light);">{{ $cat->name }}</strong>
                            </td>
                            <td class="hide-mobile">
                                @if ($cat->parentCategory)
                                    <span class="status-badge"
                                        style="background-color: rgba(96, 165, 250, 0.1); color: #60a5fa;">{{ $cat->parentCategory->name }}</span>
                                @else
                                    <span class="status-badge success">Parent</span>
                                @endif
                            </td>
                            <td class="hide-mobile" style="color: var(--color-secondary-text); font-size: 0.85rem;">
                                {{ Str::limit($cat->description, 50) ?: 'N/A' }}</td>
                            <td class="hide-mobile" style="color: var(--color-primary-text-light); font-weight: 500;">{{ $cat->total_videos }}</td>
                            <td style="text-align: right; padding-right: 20px;">
                                <button class="btn toggle-details d-md-none" type="button" style="margin-right:8px;">
                                    <i class="fa-solid fa-plus"></i>
                                </button>
                                <div class="desktop-actions" style="display: inline-flex; gap: 8px;">
                                    <a href="{{ route('admin.categories.show', $cat->id) }}" class="btn"
                                        style="width: 32px; height: 32px; padding: 0; display: inline-flex; align-items: center; justify-content: center; background-color: rgba(43, 158, 245, 0.1); color: var(--color-primary-blue); border-radius: 6px;"
                                        title="View">
                                        <i class="fa-solid fa-eye"></i>
                                    </a>
                                    @if (auth()->user()->role === 'administrator')
                                        <a href="{{ route('admin.categories.edit', $cat->id) }}" class="btn"
                                            style="width: 32px; height: 32px; padding: 0; display: inline-flex; align-items: center; justify-content: center; background-color: rgba(255, 156, 0, 0.1); color: var(--color-accent-orange); border-radius: 6px;"
                                            title="Edit Category">
                                            <i class="fa-solid fa-pen-to-square"></i>
                                        </a>
                                        <form action="{{ route('admin.categories.destroy', $cat->id) }}" method="POST"
                                            class="ajax-action-form" style="display: inline;">
                                            @csrf
                                            @method('DELETE')
                                            <button type="button" class="btn ajax-action-btn" data-action="Delete"
                                                data-color="#ef4444"
                                                style="width: 32px; height: 32px; padding: 0; display: inline-flex; align-items: center; justify-content: center; background-color: rgba(239, 68, 68, 0.1); color: var(--color-error); border-radius: 6px;"
                                                title="Delete">
                                                <i class="fa-solid fa-trash-can"></i>
                                            </button>
                                        </form>
                                    @endif
                                </div>
                                <template class="mobile-details-template">
                                    <div class="mobile-details-wrapper">
                                        <div class="mobile-detail-item">
                                            <span class="mobile-detail-label">PARENT CATEGORY</span>
                                            <span class="mobile-detail-value">
                                                @if ($cat->parentCategory)
                                                    <span class="status-badge" style="background-color: rgba(96, 165, 250, 0.1); color: #60a5fa;">{{ $cat->parentCategory->name }}</span>
                                                @else
                                                    <span class="status-badge success">Parent</span>
                                                @endif
                                            </span>
                                        </div>

                                        <div class="mobile-detail-item">
                                            <span class="mobile-detail-label">DESCRIPTION</span>
                                            <span class="mobile-detail-value">{{ $cat->description ?: 'N/A' }}</span>
                                        </div>

                                        <div class="mobile-detail-item">
                                            <span class="mobile-detail-label">VIDEO COUNT</span>
                                            <span class="mobile-detail-value">{{ $cat->total_videos }}</span>
                                        </div>
                                        
                                        <div class="mobile-detail-item" style="margin-top:12px;">
                                            <span class="mobile-detail-label">ACTIONS</span>
                                            <div style="display: flex; gap: 8px;">
                                                <a href="{{ route('admin.categories.show', $cat->id) }}" class="btn"
                                                    style="width: 36px; height: 36px; padding: 0; display: inline-flex; align-items: center; justify-content: center; background-color: rgba(43, 158, 245, 0.1); color: var(--color-primary-blue); border-radius: 6px;"
                                                    title="View">
                                                    <i class="fa-solid fa-eye"></i>
                                                </a>
                                                @if (auth()->user()->role === 'administrator')
                                                    <a href="{{ route('admin.categories.edit', $cat->id) }}" class="btn"
                                                        style="width: 36px; height: 36px; padding: 0; display: inline-flex; align-items: center; justify-content: center; background-color: rgba(255, 156, 0, 0.1); color: var(--color-accent-orange); border-radius: 6px;"
                                                        title="Edit Category">
                                                        <i class="fa-solid fa-pen-to-square"></i>
                                                    </a>
                                                    <form action="{{ route('admin.categories.destroy', $cat->id) }}" method="POST"
                                                        class="ajax-action-form" style="display: inline;">
                                                        @csrf
                                                        @method('DELETE')
                                                        <button type="button" class="btn ajax-action-btn" data-action="Delete"
                                                            data-color="#ef4444"
                                                            style="width: 36px; height: 36px; padding: 0; display: inline-flex; align-items: center; justify-content: center; background-color: rgba(239, 68, 68, 0.1); color: var(--color-error); border-radius: 6px;"
                                                            title="Delete">
                                                            <i class="fa-solid fa-trash-can"></i>
                                                        </button>
                                                    </form>
                                                @endif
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
                                <i class="fa-solid fa-layer-group"
                                    style="font-size: 2.5rem; margin-bottom: 12px; display: block; opacity: 0.4;"></i>
                                No categories found.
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
                @if ($categories->total() > 0)
                    Showing {{ $categories->firstItem() }} to {{ $categories->lastItem() }} of {{ $categories->total() }}
                    results
                @else
                    No results found
                @endif
            </div>
            <div>
                {{ $categories->appends(request()->query())->onEachSide(1)->links() }} </div>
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
            //     if ($.fn.DataTable.isDataTable('#categoriesTable')) {
            //         $('#categoriesTable').DataTable().destroy();
            //     }
                
            //     // Initialize DataTable
            //     $('#categoriesTable').DataTable({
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
            //             emptyTable: "No categories found"
            //         }
            //     });
            // }
function initDataTable() {

    // Don't initialize DataTable when there is only the empty row
    if ($('#categoriesTable tbody tr:first td').attr('colspan')) {
        return;
    }

    // Destroy existing DataTable
    if ($.fn.DataTable.isDataTable('#categoriesTable')) {
        $('#categoriesTable').DataTable().destroy();
    }

    $('#categoriesTable').DataTable({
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
            emptyTable: "No categories found"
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
                let table = $('#categoriesTable').DataTable();
                
                if (!$.fn.DataTable.isDataTable('#categoriesTable')) {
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

            // AJAX Pagination
            $(document).on('click', '.pagination a', function(e) {
                e.preventDefault();

                let url = $(this).attr('href');

                $.get(url, function(response) {
                    if ($.fn.DataTable) { $('.card table.dataTable').DataTable().destroy(); }
                    $('.card').html(
                        $(response).find('.card').html()
                    );

                    // Re-initialize DataTable after content update
                    setTimeout(function() {
                        initDataTable();
                    }, 100);

                    // Remove ?page=2 from URL
                    window.history.replaceState({}, '', "{{ route('admin.categories.index') }}");
                });
            });

            // Search while typing
            let categorySearchTimer;

            $(document).on('keyup', '#category-search-input', function () {
                clearTimeout(categorySearchTimer);

                let search = $(this).val();

                categorySearchTimer = setTimeout(function () {
                    $.ajax({
                        url: "{{ route('admin.categories.index') }}",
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
