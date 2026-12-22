@extends('layouts.app')

@section('content')
<style>
    
    .seller-brands-wrapper {
        /* padding: 10px 20px; */
        background-color: #f8fafc;
        min-height: calc(100vh - 70px);
        font-family: 'Inter', 'Poppins', sans-serif;
    }

    /* Fix DataTables horizontal scrollbar issue caused by Bootstrap row negative margins */
    div.dataTables_wrapper div.row {
        margin-left: 0 !important;
        margin-right: 0 !important;
    }
    
    .page-header {
        display: flex;
        justify-content: space-between;
        align-items: flex-start;
        margin-bottom: 25px;
    }
    
    .page-title {
        font-size: 1.5rem;
        font-weight: 700;
        color: #1e293b;
        margin: 0 0 5px 0;
    }
    
    .page-desc {
        color: #64748b;
        font-size: 0.9rem;
        margin: 0;
    }
    
    .btn-add {
        background-color: #3b82f6;
        color: white;
        border: none;
        padding: 10px 20px;
        border-radius: 8px;
        font-size: 0.95rem;
        font-weight: 600;
        cursor: pointer;
        display: inline-flex;
        align-items: center;
        gap: 8px;
        text-decoration: none;
        transition: background-color 0.2s;
    }
    
    .btn-add:hover {
        background-color: #2563eb;
        color: white;
    }
    
    .table-container {
        background-color: #ffffff;
        border-radius: 12px;
        box-shadow: 0 1px 3px rgba(0,0,0,0.05);
        border: 1px solid #e2e8f0;
        overflow: hidden;
    }
    
    .table-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        padding: 20px 24px;
        border-bottom: 1px solid #e2e8f0;
    }
    
    .table-title {
        font-size: 1.1rem;
        font-weight: 600;
        color: #1e293b;
        margin: 0;
    }
    
    .search-box {
        position: relative;
        width: 250px;
    }
    
    .search-box input {
        width: 100%;
        padding: 10px 15px 10px 35px;
        border: 1px solid #e2e8f0;
        border-radius: 8px;
        font-size: 0.9rem;
        outline: none;
        color: #334155;
    }
    
    .search-box i {
        position: absolute;
        left: 12px;
        top: 50%;
        transform: translateY(-50%);
        color: #94a3b8;
    }
    
    .brands-table {
        width: 100%;
        border-collapse: collapse;
    }
    
    .brands-table th {
        background-color: #ffffff;
        color: #94a3b8;
        font-size: 0.75rem;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 0.05em;
        padding: 16px 24px;
        text-align: left;
        border-bottom: 1px solid #e2e8f0;
    }
    
    .brands-table th:last-child {
        text-align: right;
    }
    
    .brands-table td {
        padding: 16px 24px;
        border-bottom: 1px solid #f1f5f9;
        vertical-align: middle;
        font-size: 0.9rem;
        color: #475569;
    }
    
    .brands-table tr:last-child td {
        border-bottom: none;
    }
    
    .brand-info {
        display: flex;
        align-items: center;
        gap: 12px;
    }
    
    .brand-avatar {
        width: 38px;
        height: 38px;
        border-radius: 6px;
        background-color: rgba(59, 130, 246, 0.1);
        color: #3b82f6;
        display: flex;
        align-items: center;
        justify-content: center;
        font-weight: 700;
        font-size: 1rem;
        flex-shrink: 0;
        border: 1px solid #e2e8f0;
    }
    
    .brand-name {
        font-weight: 600;
        color: #1e293b;
    }
    
    .badge {
        padding: 4px 10px;
        border-radius: 6px;
        font-size: 0.75rem;
        font-weight: 600;
        display: inline-block;
    }
    
    .badge-success { background-color: #dcfce7; color: #16a34a; }
    .badge-warning { background-color: #fef3c7; color: #d97706; }
    .badge-gray { background-color: #f1f5f9; color: #64748b; }
    
    .action-buttons {
        display: flex;
        gap: 8px;
        justify-content: flex-end;
    }
    
    .btn-icon {
        width: 32px;
        height: 32px;
        border-radius: 6px;
        display: flex;
        align-items: center;
        justify-content: center;
        border: none;
        cursor: pointer;
        transition: opacity 0.2s;
        text-decoration: none;
    }
    
    .btn-icon:hover {
        opacity: 0.8;
    }
    
    .btn-view { background-color: #eff6ff; color: #3b82f6; }
    .btn-edit { background-color: #fff7ed; color: #f97316; }
    .btn-delete { background-color: #fef2f2; color: #ef4444; }
    
    .table-footer {
        padding: 20px 24px;
        display: flex;
        justify-content: space-between;
        align-items: center;
        border-top: 1px solid #e2e8f0;
    }
    
    .showing-text {
        color: #64748b;
        font-size: 0.9rem;
    }
    
    .alert {
        padding: 15px 20px;
        border-radius: 8px;
        margin-bottom: 20px;
        background-color: #dcfce7;
        color: #16a34a;
        font-weight: 500;
        border: 1px solid #bbf7d0;
        display: flex;
        align-items: center;
        gap: 10px;
    }
</style>

<div class="seller-brands-wrapper">
    <div class="page-header d-flex justify-content-between align-items-center mb-4">
        <div class="page-title">
            <h1>Brand Management</h1>
            <p>Manage your brands and trademark details for the SHNOUP marketplace.</p>
        </div>
        <div class="page-actions">
            <a href="{{ route('seller.brands.create') }}" class="btn btn-primary" style="background-color: var(--color-primary-blue); border-color: var(--color-primary-blue); color: #fff;">
                <i class="fa-solid fa-plus"></i> Add New Brand
            </a>
        </div>
    </div>

    @if (session('success'))
        <script>
            document.addEventListener("DOMContentLoaded", function() {
                Swal.fire({
                    icon: 'success',
                    title: 'Success!',
                    text: "{{ session('success') }}",
                    showConfirmButton: false,
                    timer: 2500
                });
            });
        </script>
    @endif

    <div class="table-container">
        <div class="table-header">
            <h2 class="table-title">All Brands</h2>
            <div class="search-box">
                <i class="fa-solid fa-search"></i>
                <input type="text" placeholder="Search brands...">
            </div>
        </div>
        
        <div style="overflow-x: auto;">
            <table class="brands-table">
                <thead>
                    <tr>
                        <th style="width: 80px;">SR.NO</th>
                        <th>LOGO</th>
                        <th>BRAND NAME</th>
                        <th>TRADEMARK NO.</th>
                        <th>WEBSITE</th>
                        <th>STATUS</th>
                        <th>JOINED</th>
                        <th style="text-align: right;">ACTIONS</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($brands as $index => $brand)
                        <tr>
                            <td>{{ $index + 1 }}</td>
                            <td>
                                @php
                                    $finalImageUrl = $brand->image_url;
                                    if ($brand->image_url) {
                                        if (filter_var($brand->image_url, FILTER_VALIDATE_URL)) {
                                            $finalImageUrl = str_replace('/public/storage/', '/storage/', $brand->image_url);
                                            // Handle cases where it was saved with public/uploads/ as well
                                            $finalImageUrl = str_replace('/public/uploads/', '/uploads/', $finalImageUrl);
                                        } else {
                                            $finalImageUrl = public_asset($brand->image_url);
                                        }
                                    }
                                @endphp
                                @if ($finalImageUrl)
                                    <img src="{{ $finalImageUrl }}" alt="Logo" class="brand-avatar" style="object-fit: cover;">
                                @else
                                    <div class="brand-avatar">
                                        {{ strtoupper(substr($brand->name, 0, 1)) }}
                                    </div>
                                @endif
                            </td>
                            <td>
                                <span class="brand-name">{{ $brand->name }}</span>
                            </td>
                            <td>{{ $brand->trademark_number ?: 'N/A' }}</td>
                            <td>
                                @if ($brand->website_link)
                                    <a href="{{ $brand->website_link }}" target="_blank" style="color: #3b82f6; text-decoration: none;">Visit Site</a>
                                @else
                                    <span style="color: #94a3b8;">N/A</span>
                                @endif
                            </td>
                            <td>
                                @if ($brand->status === 'publish')
                                    <span class="badge badge-success">Active</span>
                                @elseif($brand->status === 'pending')
                                    <span class="badge badge-warning">Pending</span>
                                @else
                                    <span class="badge badge-gray">Draft</span>
                                @endif
                            </td>
                            <td>{{ $brand->created_at ? $brand->created_at->format('d M Y') : 'N/A' }}</td>
                            <td>
                                <div class="action-buttons">
                                    <a href="{{ route('seller.brands.show', $brand->id) }}" class="btn-icon btn-view" title="View Details">
                                        <i class="fa-solid fa-eye"></i>
                                    </a>
                                    <a href="{{ route('seller.brands.edit', $brand->id) }}" class="btn-icon btn-edit" title="Edit Brand">
                                        <i class="fa-solid fa-pen-to-square"></i>
                                    </a>
                                    <button class="btn-icon btn-delete" title="Delete Brand" onclick="deleteBrand('{{ $brand->id }}')">
                                        <i class="fa-solid fa-trash-can"></i>
                                    </button>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" style="text-align: center; padding: 60px 20px; color: #94a3b8;">
                                <i class="fa-solid fa-tags" style="font-size: 2.5rem; margin-bottom: 15px; display: block; opacity: 0.5;"></i>
                                <p style="margin: 0; font-size: 1.1rem; color: #64748b;">No brands found.</p>
                                <p style="margin: 5px 0 0 0; font-size: 0.9rem;">Click "Add New Brand" to create your first brand.</p>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        
        @if($brands->count() > 0)
        <div class="table-footer">
            <div class="showing-text">
                Showing 1 to {{ $brands->count() }} of {{ $brands->count() }} results
            </div>
            <!-- Pagination can be added here later if needed -->
        </div>
        @endif
    </div>
</div>

<form id="delete-form" action="" method="POST" style="display: none;">
    @csrf
    @method('DELETE')
</form>

@endsection

@section('scripts')
    <!-- DataTables CSS & JS -->
    <link rel="stylesheet" href="https://cdn.datatables.net/1.13.6/css/dataTables.bootstrap4.min.css">
    <script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>
    <script src="https://cdn.datatables.net/1.13.6/js/dataTables.bootstrap4.min.js"></script>

<script>
    function deleteBrand(id) {
        Swal.fire({
            title: 'Are you sure?',
            text: "You want to delete this brand?",
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#ef4444',
            cancelButtonColor: '#64748b',
            confirmButtonText: 'Yes, delete it!'
        }).then((result) => {
            if (result.isConfirmed) {
                let url = "{{ route('seller.brands.destroy', ':id') }}";
                url = url.replace(':id', id);
                
                const form = document.getElementById('delete-form');
                form.action = url;
                form.submit();
            }
        });
    }

    $(document).ready(function() {
        function initDataTable() {
            if ($('.brands-table tbody tr:first td').attr('colspan')) return;
            if ($.fn.DataTable.isDataTable('.brands-table')) {
                $('.brands-table').DataTable().destroy();
            }
            $('.brands-table').DataTable({
                paging: false,
                searching: false,
                info: false,
                ordering: true,
                order: [], // No initial sorting
                columnDefs: [
                    { orderable: false, targets: -1 } // Disable sort on Actions column
                ],
                autoWidth: false,
                language: { emptyTable: "No brands found." }
            });
        }
        setTimeout(initDataTable, 100);
    });
</script>
@endsection
