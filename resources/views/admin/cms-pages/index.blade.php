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
            #cms-search-form {
                width: 100% !important;
                margin-left: 0 !important;
                flex-direction: column !important;
                align-items: stretch !important;
            }
            #cms-search-form > div, #cms-search-form > a {
                width: 100% !important;
                margin-left: 0 !important;
                text-align: center;
                margin-top: 8px;
            }
        }
    </style>
    <div class="page-header">
        <div class="page-title">
            <h1>CMS Pages</h1>
            <p>Manage reusable site pages like Privacy Policy, Terms, About, and more.</p>
        </div>
        <div class="page-actions">
            <a href="{{ route('admin.cms-pages.create') }}" class="btn btn-primary">
                <i class="fa-solid fa-plus"></i> Add New Page
            </a>
        </div>
    </div>


    <div class="card" style="padding: 0;">
        <!-- Table Header: Title + Search -->
        <div style="display: flex; align-items: center; justify-content: space-between; padding: 18px 20px; border-bottom: 1px solid var(--color-drawer-divider); flex-wrap: wrap; gap: 12px;">
            <div style="font-weight: 600; color: var(--color-primary-text-light); font-size: 1rem;">
                All Pages
            </div>
            <form action="{{ route('admin.cms-pages.index') }}" method="GET" id="cms-search-form"
                style="display:flex;justify-content:flex-end;align-items:center;width:420px;margin-left:auto; flex-wrap: wrap; max-width: 100%;">
                <div style="position:relative;width:100%;">
                    <i class="fa-solid fa-magnifying-glass"
                        style="position: absolute; left: 12px; top: 50%; transform: translateY(-50%); color: var(--color-secondary-text); font-size: 0.9rem;"></i>
                    <input type="text" name="search" id="cms-search-input" value="{{ request('search') }}"
                        placeholder="Search CMS pages..." class="form-input"
                        style="padding-left: 36px; width: 100%; border-radius: 8px; background-color: var(--color-workspace-bg); color: var(--color-drawer-text); border: 1px solid var(--color-drawer-divider); height: 38px;">
                </div>
                @if (request('search'))
                <a href="{{ route('admin.cms-pages.index') }}"
                    style="color: var(--color-secondary-text); text-decoration: none; font-size: 0.85rem; white-space: nowrap; margin-left: 12px;">Clear</a>
                @endif
            </form>
        </div>

        <div style="overflow-x: auto;">
            <table class="admin-table" style="margin: 0;">
                <thead>
                    <tr>
                        <th class="hide-mobile" style="padding: 12px 20px;">SR.NO</th>
                        <th>TITLE</th>
                        <th class="hide-mobile">SLUG</th>
                        <th class="hide-mobile">STATUS</th>
                        <th style="text-align: right; padding-right: 20px;" data-orderable="false">ACTIONS</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($pages as $index => $page)
                        <tr>
                            <td class="hide-mobile" style="padding: 14px 20px; color: var(--color-secondary-text); font-size: 0.9rem;">{{ $pages->firstItem() + $index }}</td>
                            <td>
                                <div style="font-weight: 600; color: var(--color-primary-text-light);">{{ $page->title }}</div>
                            </td>
                            <td class="hide-mobile" style="color: var(--color-secondary-text); font-size: 0.85rem;">{{ $page->slug }}</td>
                            <td class="hide-mobile">
                                <span class="toggle-status-btn" data-url="{{ route('admin.cms-pages.toggle-status', $page->id) }}" style="cursor: pointer; padding: 6px 12px; font-size: 0.85rem; width: auto; border-radius: 8px; font-weight: 600; display: inline-block; transition: all 0.2s; {{ $page->is_active ? 'background-color: rgba(34, 197, 94, 0.1); color: #16a34a;' : 'background-color: rgba(226, 232, 240, 0.5); color: var(--color-secondary-text);' }}" title="Click to toggle status">
                                    {{ $page->is_active ? 'Active' : 'Inactive' }}
                                </span>
                            </td>
                            <td style="text-align: right; padding-right: 20px;">
                                <div class="desktop-actions" style="display: inline-flex; gap: 8px;">
                                    <a href="{{ route('admin.cms-pages.show', $page->id) }}" class="btn" style="width: 32px; height: 32px; padding: 0; display: inline-flex; align-items: center; justify-content: center; background-color: rgba(43, 158, 245, 0.1); color: var(--color-primary-blue); border-radius: 6px;" title="View">
                                        <i class="fa-solid fa-eye"></i>
                                    </a>
                                    <a href="{{ route('admin.cms-pages.edit', $page->id) }}" class="btn" style="width: 32px; height: 32px; padding: 0; display: inline-flex; align-items: center; justify-content: center; background-color: rgba(255, 156, 0, 0.1); color: var(--color-accent-orange); border-radius: 6px;" title="Edit">
                                        <i class="fa-solid fa-pen-to-square"></i>
                                    </a>
                                    <form action="{{ route('admin.cms-pages.destroy', $page->id) }}" method="POST" style="display: inline;">
                                        @csrf
                                        @method('DELETE')
                                        <button type="button" class="btn ajax-action-btn" data-action="Delete" data-color="#ef4444" style="width: 32px; height: 32px; padding: 0; display: inline-flex; align-items: center; justify-content: center; background-color: rgba(239, 68, 68, 0.1); color: var(--color-error); border-radius: 6px;" title="Delete">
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
                                            <span class="mobile-detail-label">SLUG</span>
                                            <span class="mobile-detail-value">{{ $page->slug }}</span>
                                        </div>
                                        <div class="mobile-detail-item">
                                            <span class="mobile-detail-label">STATUS</span>
                                            <span class="mobile-detail-value">
                                                <span class="toggle-status-btn" data-url="{{ route('admin.cms-pages.toggle-status', $page->id) }}" style="cursor: pointer; padding: 6px 12px; font-size: 0.85rem; width: auto; border-radius: 8px; font-weight: 600; display: inline-block; transition: all 0.2s; {{ $page->is_active ? 'background-color: rgba(34, 197, 94, 0.1); color: #16a34a;' : 'background-color: rgba(226, 232, 240, 0.5); color: var(--color-secondary-text);' }}">
                                                    {{ $page->is_active ? 'Active' : 'Inactive' }}
                                                </span>
                                            </span>
                                        </div>
                                        <div class="mobile-detail-item">
                                            <span class="mobile-detail-label">ACTIONS</span>
                                            <div class="mobile-detail-value" style="display: flex; gap: 8px;">
                                                <a href="{{ route('admin.cms-pages.show', $page->id) }}" class="btn" style="width: 36px; height: 36px; padding: 0; display: inline-flex; align-items: center; justify-content: center; background-color: rgba(43, 158, 245, 0.1); color: var(--color-primary-blue);" title="View">
                                                    <i class="fa-solid fa-eye"></i>
                                                </a>
                                                <a href="{{ route('admin.cms-pages.edit', $page->id) }}" class="btn" style="width: 36px; height: 36px; padding: 0; display: inline-flex; align-items: center; justify-content: center; background-color: rgba(255, 156, 0, 0.1); color: var(--color-accent-orange);" title="Edit">
                                                    <i class="fa-solid fa-pen-to-square"></i>
                                                </a>
                                                <form action="{{ route('admin.cms-pages.destroy', $page->id) }}" method="POST" class="ajax-action-form" style="display: inline;">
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
                            <td colspan="5" style="text-align: center; padding: 40px; color: var(--color-secondary-text);">
                                <i class="fa-solid fa-file-lines" style="font-size: 2.5rem; margin-bottom: 12px; display: block; opacity: 0.4;"></i>
                                No CMS pages found.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div style="display: flex; align-items: center; justify-content: space-between; padding: 14px 20px; border-top: 1px solid var(--color-drawer-divider);">
            <div style="font-size: 0.875rem; color: var(--color-secondary-text);">
                @if($pages->total() > 0)
                    Showing {{ $pages->firstItem() }} to {{ $pages->lastItem() }} of {{ $pages->total() }} results
                @else
                    No results found
                @endif
            </div>
            <div>
                {{ $pages->links() }}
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
                if ($.fn.DataTable.isDataTable('table.admin-table')) {
                    $('table.admin-table').DataTable().destroy();
                }
                var table = $('table.admin-table').DataTable({
                    paging: false,
                    searching: false,
                    info: false,
                    ordering: true,
                    order: [], // No initial sorting
                    columnDefs: [
                        { orderable: false, targets: -1 } // Disable sort on Actions column
                    ],
                    autoWidth: false,
                    language: { emptyTable: "No records found" }
                });
                
                $('table.admin-table').on('click', '.toggle-details', function(e) {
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
            setTimeout(initDataTable, 100);

            // Handle AJAX pagination
            $(document).on('click', '.pagination a', function(e) {
                if ($(this).attr('href')) {
                    e.preventDefault();
                    let url = $(this).attr('href');
                    $.get(url, function(response) {
                        if ($.fn.DataTable) { $('.card table.dataTable').DataTable().destroy(); }
                        $('.card').replaceWith($(response).find('.card'));
                        setTimeout(function() { initDataTable(); }, 100);
                    });
                }
            });
        });
        $(document).on('click', '.toggle-status-btn', function() {
            let btn = $(this);
            let url = btn.data('url');

            // Visual feedback
            btn.css('opacity', '0.5');

            $.ajax({
                url: url,
                type: 'POST',
                data: {
                    _token: '{{ csrf_token() }}'
                },
                success: function(response) {
                    if (response.success) {
                        if (response.is_active) {
                            btn.text('Active')
                               .css({
                                   'background-color': 'rgba(34, 197, 94, 0.1)',
                                   'color': '#16a34a'
                               });
                        } else {
                            btn.text('Inactive')
                               .css({
                                   'background-color': 'rgba(226, 232, 240, 0.5)',
                                   'color': 'var(--color-secondary-text)'
                               });
                        }
                        
                        Swal.fire({
                            title: 'Success!',
                            text: response.message || 'Status updated successfully.',
                            icon: 'success',
                            confirmButtonText: 'OK',
                            confirmButtonColor: '#1a8ce0'
                        });
                    } else {
                        Swal.fire('Error', response.message || 'Something went wrong', 'error');
                    }
                },
                error: function() {
                    Swal.fire('Error', 'An error occurred during the request', 'error');
                },
                complete: function() {
                    btn.css('opacity', '1');
                }
            });
        });
    </script>
@endsection
