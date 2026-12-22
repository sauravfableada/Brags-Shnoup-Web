@extends('layouts.admin')

@section('content')
<div class="page-header">
    <div class="page-title">
        <h1>Brand Moderation & Management</h1>
        <p>Review, create, edit, approve, or delete registered brands across the system.</p>
    </div>
    <div class="page-actions">
        <a href="{{ route('admin.brands.create') }}" class="btn btn-primary">
            <i class="fa-solid fa-plus"></i> Add New Brand
        </a>
    </div>
</div>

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
            flex-direction: column;
            align-items: flex-start !important;
            gap: 16px;
        }
        .page-actions, .page-actions .btn {
            width: 100%;
        }
    }
</style>



<div class="card" style="padding: 0;">
    <!-- Table Header: Title + Search -->
    <div
        style="display:flex;align-items:center;justify-content:space-between;padding:16px 20px;border-bottom:1px solid var(--color-drawer-divider);flex-wrap:wrap;gap:16px;">
        <div style="font-weight: 600; color: var(--color-primary-text-light); font-size: 1rem; white-space:nowrap;">
            All Brands
        </div>
        <form action="{{ route('admin.brands.index') }}" method="GET" id="brands-search-form"
            style="display:flex;align-items:center;gap:10px;flex-wrap:wrap;margin-bottom:0;flex:1;justify-content:flex-end;">
            <div style="position:relative;width:220px;flex-grow:0;">
                <i class="fa-solid fa-magnifying-glass"
                    style="position: absolute; left: 12px; top: 50%; transform: translateY(-50%); color: var(--color-secondary-text); font-size: 0.9rem;"></i>
                <input type="text" name="search" id="brands-search-input" value="{{ request('search') }}"
                    placeholder="Search brands..." class="form-input"
                    style="padding-left: 36px; width: 100%; border-radius: 8px; background-color: var(--color-workspace-bg); color: var(--color-drawer-text); border: 1px solid var(--color-drawer-divider); height: 38px;">
            </div>
            @if (request('search'))
            <a href="{{ route('admin.brands.index') }}" class="btn btn-secondary"
                style="white-space:nowrap;height:38px;line-height:24px;padding:6px 12px;font-size:0.85rem;flex-grow:0;">Clear</a>
            @endif
        </form>
    </div>

    <!-- Table -->
    <div style="overflow-x: auto;">
        <table class="admin-table" id="brandsTable" style="margin: 0;">
            <thead>
                <tr>
                    <th class="hide-mobile" style="padding: 12px 20px;">SR.NO</th>
                    <th data-orderable="false">LOGO</th>
                    <th>BRAND NAME</th>
                    @if (auth()->user()->role !== 'seller')
                    <th class="hide-mobile">PROPOSED BY</th>
                    @endif
                    <th class="hide-mobile">TRADEMARK NO.</th>
                    <th class="hide-mobile">WEBSITE</th>
                    <th class="hide-mobile">STATUS</th>
                    <th style="text-align: right; padding-right: 20px;" data-orderable="false">ACTIONS</th>
                </tr>
            </thead>
            <tbody>
                @forelse($brands as $index => $brand)
                <tr>
                    <td class="hide-mobile" style="padding: 14px 20px; color: var(--color-secondary-text); font-size: 0.9rem;">
                        {{ $brands->firstItem() + $index }}
                    </td>
                    <td>
                        @php
                            $finalImageUrl = $brand->image_url;
                            if ($finalImageUrl) {
                                if (filter_var($finalImageUrl, FILTER_VALIDATE_URL)) {
                                    $finalImageUrl = str_replace('/public/storage/', '/storage/', $finalImageUrl);
                                    $finalImageUrl = str_replace('/public/uploads/', '/uploads/', $finalImageUrl);
                                } else {
                                    $finalImageUrl = public_asset($finalImageUrl);
                                }
                            }
                        @endphp
                        @if ($finalImageUrl)
                        <img src="{{ $finalImageUrl }}" alt="Logo"
                            style="width: 38px; height: 38px; border-radius: 6px; object-fit: cover; border: 1px solid var(--color-drawer-divider);" onerror="this.style.display='none'">
                        @else
                        <div
                            style="width: 38px; height: 38px; border-radius: 6px; background-color: rgba(43, 158, 245, 0.1); display: flex; align-items: center; justify-content: center; font-weight: 700; color: var(--color-primary-blue);">
                            {{ strtoupper(substr($brand->name, 0, 1)) }}
                        </div>
                        @endif
                    </td>
                    <td>
                        <div style="font-weight: 600; color: var(--color-primary-text-light);">{{ $brand->name }}
                        </div>
                    </td>
                    @if (auth()->user()->role !== 'seller')
                    <td class="hide-mobile">
                        @if ($brand->seller)
                        <div style="font-weight: 500;">{{ $brand->seller->name }}</div>
                        @else
                        <span style="color: var(--color-secondary-text);">System</span>
                        @endif
                    </td>
                    @endif
                    <td class="hide-mobile" style="color: var(--color-secondary-text); font-size: 0.85rem;">
                        {{ $brand->trademark_number ?: 'N/A' }}
                    </td>
                    <td class="hide-mobile">
                        @if ($brand->website_link)
                        <a href="{{ $brand->website_link }}" target="_blank"
                            style="color: var(--color-primary-blue); font-size: 0.85rem;">Visit Site</a>
                        @else
                        <span style="color: var(--color-secondary-text);">N/A</span>
                        @endif
                    </td>
                    <td class="hide-mobile">
                        @if (auth()->user()->role === 'administrator')
                        <form action="{{ route('admin.brands.update-status', $brand->id) }}" method="POST"
                            style="display: inline;" class="brand-status-form">
                            @csrf
                            @method('PATCH')
                                <select name="status" class="form-select brand-status-select"
                                    style="padding: 5px 30px 5px 10px; font-size: 0.8rem; width: auto; border-radius: 6px; background-color: var(--color-workspace-bg); border: 1px solid var(--color-drawer-divider); color: var(--color-drawer-text); cursor: pointer;">
                                <option value="publish" {{ $brand->status === 'publish' ? 'selected' : '' }}>
                                    Active</option>
                                <option value="pending" {{ $brand->status === 'pending' ? 'selected' : '' }}>
                                    Pending</option>
                                <option value="draft" {{ $brand->status === 'draft' ? 'selected' : '' }}>Draft
                                </option>
                            </select>
                        </form>
                        @else
                        <span
                            style="padding: 6px 12px; font-size: 0.85rem; width: auto; border-radius: 8px; background-color: var(--color-input-bg); border: 1px solid var(--color-input-border); display: inline-block;">
                            @if ($brand->status === 'publish')
                            Active / Published
                            @elseif($brand->status === 'pending')
                            Pending Approval
                            @else
                            Draft
                            @endif
                        </span>
                        @endif
                    </td>
                    <td style="text-align: right; padding-right: 20px;">
                        <button class="btn toggle-details d-md-none" type="button" style="margin-right:8px;">
                            <i class="fa-solid fa-plus"></i>
                        </button>
                        <div class="desktop-actions" style="display: inline-flex; gap: 8px;">
                            <a href="{{ route('admin.brands.show', $brand->id) }}" class="btn"
                                style="width: 32px; height: 32px; padding: 0; display: inline-flex; align-items: center; justify-content: center; background-color: rgba(43, 158, 245, 0.1); color: var(--color-primary-blue); border-radius: 6px;"
                                title="View">
                                <i class="fa-solid fa-eye"></i>
                            </a>
                            <a href="{{ route('admin.brands.edit', $brand->id) }}" class="btn"
                                style="width: 32px; height: 32px; padding: 0; display: inline-flex; align-items: center; justify-content: center; background-color: rgba(255, 156, 0, 0.1); color: var(--color-accent-orange); border-radius: 6px;"
                                title="Edit">
                                <i class="fa-solid fa-pen-to-square"></i>
                            </a>
                            <form action="{{ route('admin.brands.destroy', $brand->id) }}" method="POST"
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
                        </div>
                        
                        <template class="mobile-details-template">
                            <div class="mobile-details-wrapper">
                                @if (auth()->user()->role !== 'seller')
                                <div class="mobile-detail-item">
                                    <span class="mobile-detail-label">PROPOSED BY</span>
                                    <span class="mobile-detail-value">
                                        @if ($brand->seller)
                                            {{ $brand->seller->name }}
                                        @else
                                            System
                                        @endif
                                    </span>
                                </div>
                                @endif

                                <div class="mobile-detail-item">
                                    <span class="mobile-detail-label">TRADEMARK NO.</span>
                                    <span class="mobile-detail-value">{{ $brand->trademark_number ?: 'N/A' }}</span>
                                </div>

                                <div class="mobile-detail-item">
                                    <span class="mobile-detail-label">WEBSITE</span>
                                    <span class="mobile-detail-value">
                                        @if ($brand->website_link)
                                        <a href="{{ $brand->website_link }}" target="_blank" style="color: var(--color-primary-blue);">Visit Site</a>
                                        @else
                                        N/A
                                        @endif
                                    </span>
                                </div>

                                <div class="mobile-detail-item">
                                    <span class="mobile-detail-label">STATUS</span>
                                    <div class="mobile-detail-value">
                                        @if (auth()->user()->role === 'administrator')
                                        <form action="{{ route('admin.brands.update-status', $brand->id) }}" method="POST" style="display: inline;" class="brand-status-form">
                                            @csrf
                                            @method('PATCH')
                                            <select name="status" class="form-select brand-status-select"
                                                style="padding: 5px 30px 5px 10px; font-size: 0.8rem; width: auto; border-radius: 6px; background-color: var(--color-workspace-bg); border: 1px solid var(--color-drawer-divider); color: var(--color-drawer-text); cursor: pointer;">
                                                <option value="publish" {{ $brand->status === 'publish' ? 'selected' : '' }}>Active</option>
                                                <option value="pending" {{ $brand->status === 'pending' ? 'selected' : '' }}>Pending</option>
                                                <option value="draft" {{ $brand->status === 'draft' ? 'selected' : '' }}>Draft</option>
                                            </select>
                                        </form>
                                        @else
                                        <span style="padding: 6px 12px; font-size: 0.85rem; border-radius: 8px; background-color: var(--color-input-bg); border: 1px solid var(--color-input-border); display: inline-block;">
                                            @if ($brand->status === 'publish') Active / Published
                                            @elseif($brand->status === 'pending') Pending Approval
                                            @else Draft
                                            @endif
                                        </span>
                                        @endif
                                    </div>
                                </div>
                                
                                <div class="mobile-detail-item" style="margin-top:12px;">
                                    <span class="mobile-detail-label">ACTIONS</span>
                                    <div style="display: flex; gap: 8px;">
                                        <a href="{{ route('admin.brands.show', $brand->id) }}" class="btn"
                                            style="width: 36px; height: 36px; padding: 0; display: inline-flex; align-items: center; justify-content: center; background-color: rgba(43, 158, 245, 0.1); color: var(--color-primary-blue); border-radius: 6px;"
                                            title="View">
                                            <i class="fa-solid fa-eye"></i>
                                        </a>
                                        <a href="{{ route('admin.brands.edit', $brand->id) }}" class="btn"
                                            style="width: 36px; height: 36px; padding: 0; display: inline-flex; align-items: center; justify-content: center; background-color: rgba(255, 156, 0, 0.1); color: var(--color-accent-orange); border-radius: 6px;"
                                            title="Edit">
                                            <i class="fa-solid fa-pen-to-square"></i>
                                        </a>
                                        <form action="{{ route('admin.brands.destroy', $brand->id) }}" method="POST"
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
                                    </div>
                                </div>
                            </div>
                        </template>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="{{ auth()->user()->role === 'seller' ? 7 : 8 }}"
                        style="text-align: center; padding: 40px; color: var(--color-secondary-text);">
                        <i class="fa-solid fa-tag"
                            style="font-size: 2.5rem; margin-bottom: 12px; display: block; opacity: 0.4;"></i>
                        No brands found.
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
            @if ($brands->total() > 0)
            Showing {{ $brands->firstItem() }} to {{ $brands->lastItem() }} of {{ $brands->total() }} results
            @else
            No results found
            @endif
        </div>
        <div>
            {{ $brands->appends(request()->query())->links() }}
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

<script src="{{ public_asset('js/admin-ajax-form.js') }}"></script>

<script>
    $(document).ready(function() {
        function initDataTable() {
            if ($('#brandsTable tbody tr:first td').attr('colspan')) {
                return;
            }

            if ($.fn.DataTable.isDataTable('#brandsTable')) {
                $('#brandsTable').DataTable().destroy();
            }

            let columnDefs = [];
            // Dynamically set unorderable columns based on whether "Proposed By" exists
            let actionsColIndex = $('#brandsTable thead th').length - 1;
            let logoColIndex = 1;
            
            $('#brandsTable').DataTable({
                paging: false,
                searching: false,
                info: false,
                ordering: true,
                order: [],
                columnDefs: [
                    { orderable: false, targets: [logoColIndex, actionsColIndex] }
                ],
                autoWidth: false,
                language: {
                    emptyTable: "No brands found"
                }
            });
        }

        initDataTable();

        // Mobile Toggle Details using DataTables Child Row API
        $(document).on('click', '.toggle-details', function(e) {
            e.preventDefault();
            let btn = $(this);
            let tr = btn.closest('tr');
            let table = $('#brandsTable').DataTable();
            
            // Check if DataTables is properly initialized before trying to use row()
            if (!$.fn.DataTable.isDataTable('#brandsTable')) {
                return;
            }
            
            let row = table.row(tr);
            
            if (row.child.isShown()) {
                row.child.hide();
                tr.removeClass('shown');
                btn.removeClass('expanded').html('<i class="fa-solid fa-plus"></i>');
            } else {
                // Get the template HTML
                let templateHtml = tr.find('.mobile-details-template').html();
                
                // Close any other open rows
                table.rows().every(function() {
                    if (this.child.isShown()) {
                        this.child.hide();
                        $(this.node()).removeClass('shown');
                        $(this.node()).find('.toggle-details').removeClass('expanded').html('<i class="fa-solid fa-plus"></i>');
                    }
                });
                
                // Show this row
                row.child(templateHtml, 'mobile-details-row').show();
                tr.addClass('shown');
                btn.addClass('expanded').html('<i class="fa-solid fa-minus"></i>');
            }
        });

        // Search while typing
        let brandSearchTimer;

        $('#brands-search-input').on('keyup', function() {
            clearTimeout(brandSearchTimer);
            let search = $(this).val();

            brandSearchTimer = setTimeout(function() {
                $.ajax({
                    url: "{{ route('admin.brands.index') }}",
                    type: "GET",
                    data: {
                        search: search
                    },
                    success: function(response) {
                        if ($.fn.DataTable.isDataTable('#brandsTable')) {
                            $('#brandsTable').DataTable().destroy();
                        }
                        $('.card').html(
                            $(response).find('.card').html()
                        );
                        
                        setTimeout(function() {
                            initDataTable();
                        }, 100);
                    }
                });
            }, 400);
        });
    });

    $(document).on('change', '.brand-status-select', function() {
        let select = $(this);
        let form = select.closest('form');
        let statusText = select.find('option:selected').text().trim();

        Swal.fire({
            title: 'Update Status?',
            text: 'Change brand status to ' + statusText + '?',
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
                        Swal.fire({
                            title: 'Updated!',
                            text: response.message || 'Brand status updated successfully.',
                            icon: 'success',
                            confirmButtonColor: '#1a8ce0'
                        }).then(() => {
                            window.location.reload();
                        });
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
                let originalValue = select.find('option[selected]').val();
                select.val(originalValue);
            }
        });
    });
</script>
@endsection