@extends('layouts.admin')

@section('content')
<link rel="stylesheet" href="{{ public_asset('css/modern-reports.css') }}">

<div class="reports-container">

    <div class="page-header d-flex justify-content-between align-items-center mb-4">
        <div class="page-title">
            <h1>Reports Management</h1>
            <p>Review, moderate, and securely manage user content reports.</p>
        </div>
        <div class="page-actions">
            <a href="{{ route('seller.reports.export') }}" class="btn btn-secondary">
                <i class="fa-solid fa-file-export"></i> Export Data
            </a>
        </div>
    </div>

    <div class="stats-grid" id="ajax-stats-grid">
        <div class="stat-card blue">
            <div class="stat-icon-wrap stat-icon-blue"><i class="fa-solid fa-flag"></i></div>
            <div class="stat-content">
                <span class="stat-label">Total Reports</span>
                <span class="stat-value">{{ $statistics['total'] }}</span>
            </div>
        </div>
        <div class="stat-card orange">
            <div class="stat-icon-wrap stat-icon-orange"><i class="fa-solid fa-clock-rotate-left"></i></div>
            <div class="stat-content">
                <span class="stat-label">Pending</span>
                <span class="stat-value">{{ $statistics['pending'] }}</span>
            </div>
        </div>
        <div class="stat-card green">
            <div class="stat-icon-wrap stat-icon-green"><i class="fa-solid fa-circle-check"></i></div>
            <div class="stat-content">
                <span class="stat-label">Approved</span>
                <span class="stat-value">{{ $statistics['approved'] }}</span>
            </div>
        </div>
        <div class="stat-card red">
            <div class="stat-icon-wrap stat-icon-red"><i class="fa-solid fa-ban"></i></div>
            <div class="stat-content">
                <span class="stat-label">Rejected</span>
                <span class="stat-value">{{ $statistics['rejected'] }}</span>
            </div>
        </div>
    </div>

    <div class="filters-card">
        <div class="filters-title"><i class="fa-solid fa-filter" style="color: #3b82f6;"></i> Filter</div>
        <form id="ajax-filters-form" action="{{ route('seller.reports.list') }}" method="GET" style="display: grid; grid-template-columns: repeat(auto-fit, minmax(180px, 1fr)); gap: 16px; align-items: end;">
            <input type="hidden" name="per_page" id="hidden_per_page" value="{{ request('per_page', 10) }}">
            
            <div style="grid-column: span 2;">
                <label style="display:block; font-size:0.85rem; font-weight:600; color:#64748b; margin-bottom:8px;">Search Query</label>
                <div class="search-wrapper">
                    <i class="fa-solid fa-search"></i>
                    <input type="text" name="search" value="{{ request('search') }}" placeholder="Search ID, name, or reason..." class="modern-input" onkeyup="if(typeof debounceSubmitFilters === 'function') debounceSubmitFilters()">
                </div>
            </div>

            <div>
                <label style="display:block; font-size:0.85rem; font-weight:600; color:#64748b; margin-bottom:8px;">Status</label>
                <select name="status" class="modern-input" onchange="if(typeof submitFilters === 'function') submitFilters()">
                    <option value="">All Statuses</option>
                    <option value="pending" {{ request('status') === 'pending' ? 'selected' : '' }}>Pending</option>
                    <option value="approved" {{ request('status') === 'approved' ? 'selected' : '' }}>Approved</option>
                    <option value="rejected" {{ request('status') === 'rejected' ? 'selected' : '' }}>Rejected</option>
                </select>
            </div>

            @if (count($reportTypes) > 0)
            <div>
                <label style="display:block; font-size:0.85rem; font-weight:600; color:#64748b; margin-bottom:8px;">Report Type</label>
                <select name="reportable_type" class="modern-input" onchange="if(typeof submitFilters === 'function') submitFilters()">
                    <option value="">All Types</option>
                    @foreach ($reportTypes as $type)
                        <option value="{{ $type }}" {{ request('reportable_type') === $type ? 'selected' : '' }}>{{ class_basename($type) }}</option>
                    @endforeach
                </select>
            </div>
            @endif

            <div>
                <label style="display:block; font-size:0.85rem; font-weight:600; color:#64748b; margin-bottom:8px;">Date</label>
                <input type="date" name="date_from" value="{{ request('date_from') }}" class="modern-input" onchange="if(typeof submitFilters === 'function') submitFilters()">
            </div>

            @if(request()->anyFilled(['search', 'status', 'reportable_type', 'date_from']))
            <div style="display: flex; gap: 12px; height: 38px;">
                <a href="{{ route('seller.reports.list') }}" class="btn-clear-filters" id="btn-clear-filters" title="Reset Filters" style="width: 100%;"><i class="fa-solid fa-rotate-left"></i> Clear</a>
            </div>
            @endif
        </form>
    </div>

    <div class="table-card" id="ajax-table-container">
        <div class="table-header" style="display: flex; justify-content: space-between; align-items: center;">
            <h3 class="table-title">Recent Activity</h3>
            <div style="display: flex; align-items: center; gap: 8px;">
                <span style="font-size: 0.85rem; color: #64748b; font-weight: 600;">Show</span>
                <select class="modern-input" style="padding: 4px 30px 4px 12px; height: 32px; font-size: 0.85rem;" onchange="document.getElementById('hidden_per_page').value = this.value; if(typeof submitFilters === 'function') submitFilters();">
                    <option value="10" {{ request('per_page', 10) == 10 ? 'selected' : '' }}>10</option>
                    <option value="25" {{ request('per_page') == 25 ? 'selected' : '' }}>25</option>
                    <option value="50" {{ request('per_page') == 50 ? 'selected' : '' }}>50</option>
                    <option value="100" {{ request('per_page') == 100 ? 'selected' : '' }}>100</option>
                </select>
                <span style="font-size: 0.85rem; color: #64748b; font-weight: 600;">entries</span>
            </div>
        </div>
        <div style="overflow-x: auto;">
            <table class="modern-table" id="reportsTable">
                <thead>
                    <tr>
                        <th style="padding-left: 30px; white-space: nowrap;">Sr. No.</th>
                        <th>Reporter Info</th>
                        <th>Item Details</th>
                        <th>Violation Reason</th>
                        <th>Status</th>
                        <th>Date</th>
                        <th style="text-align: right; padding-right: 30px;" data-orderable="false">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($reports as $report)
                        <tr>
                            <td style="padding-left: 30px;">
                                <span style="font-weight: 700; color: #0f172a; font-size: 0.95rem;">{{ ($reports->currentPage() - 1) * $reports->perPage() + $loop->iteration }}</span>
                            </td>
                            <td>
                                <div class="user-info">
                                    <span class="user-name">{{ $report->user->name ?? 'Unknown User' }}</span>
                                    <span class="user-email">{{ $report->user->email ?? 'N/A' }}</span>
                                </div>
                            </td>
                            <td>
                                <div style="display: flex; flex-direction: column; gap: 6px; align-items: flex-start;">
                                    @php
                                        $reportUrl = '#';
                                        $isDeleted = is_null($report->reportable);
                                        if (!$isDeleted) {
                                            if (class_basename($report->reportable_type) === 'Video') {
                                                $reportUrl = route('admin.videos.show', $report->reportable_id);
                                            } elseif (class_basename($report->reportable_type) === 'User') {
                                                $reportUrl = route('admin.customers.show', $report->reportable_id);
                                            }
                                        }
                                    @endphp
                                    
                                    @if($isDeleted)
                                        <span class="type-badge" style="background: rgba(239, 68, 68, 0.1); color: #ef4444; text-decoration: line-through;">
                                            {{ class_basename($report->reportable_type) }} (Deleted)
                                        </span>
                                        <span style="font-size: 0.9rem; color: #94a3b8; font-weight: 500; text-decoration: line-through;">
                                            #{{ $report->reportable_id }}
                                        </span>
                                    @else
                                        <a href="{{ $reportUrl }}" class="type-badge" style="text-decoration: none; transition: all 0.2s;" onmouseover="this.style.background='rgba(59, 130, 246, 0.2)'" onmouseout="this.style.background='rgba(59, 130, 246, 0.1)'">
                                            {{ class_basename($report->reportable_type) }}
                                            <i class="fa-solid fa-arrow-up-right-from-square" style="font-size: 0.75rem; margin-left: 4px;"></i>
                                        </a>
                                        <a href="{{ $reportUrl }}" style="font-size: 0.9rem; color: #475569; font-weight: 500; text-decoration: none; transition: color 0.2s;" onmouseover="this.style.color='#3b82f6'" onmouseout="this.style.color='#475569'">
                                            @if(class_basename($report->reportable_type) === 'Video')
                                                {{ Str::limit($report->reportable->caption ?? 'Video #'.$report->reportable_id, 30) }}
                                            @elseif(class_basename($report->reportable_type) === 'User')
                                                {{ $report->reportable->name ?? 'User #'.$report->reportable_id }}
                                            @else
                                                #{{ $report->reportable_id }}
                                            @endif
                                        </a>
                                    @endif
                                </div>
                            </td>
                            <td>
                                <div style="max-width: 200px; white-space: nowrap; overflow: hidden; text-overflow: ellipsis; font-size: 0.9rem; color: #334155;" title="{{ $report->reason }}">
                                    {{ $report->reason }}
                                </div>
                            </td>
                            <td data-sort="{{ $report->status }}">
                                <div class="status-select-wrap">
                                    <select class="status-select {{ $report->status }}" data-id="{{ $report->id }}">
                                        <option value="pending" {{ $report->status === 'pending' ? 'selected' : '' }}>Pending</option>
                                        <option value="approved" {{ $report->status === 'approved' ? 'selected' : '' }}>Approved</option>
                                        <option value="rejected" {{ $report->status === 'rejected' ? 'selected' : '' }}>Rejected</option>
                                    </select>
                                    <i class="fa-solid fa-chevron-down select-arrow"></i>
                                </div>
                            </td>
                            <td>
                                <span style="font-size: 0.85rem; color: #64748b; font-weight: 500;">{{ $report->created_at->format('M d, Y') }}</span>
                            </td>
                            <td style="text-align: right; padding-right: 30px; white-space: nowrap;">
                                <a href="{{ route('admin.reports.show', $report->id) }}" class="action-btn btn-view" title="View Details">
                                    <i class="fa-solid fa-eye"></i>
                                </a>
                                <form action="{{ route('admin.reports.destroy', $report->id) }}" method="POST" style="display: inline;" class="delete-report-form">
                                    @csrf
                                    @method('DELETE')
                                    <button type="button" class="action-btn btn-delete ajax-action-btn" data-action="Delete" data-color="#dc2626" title="Delete">
                                        <i class="fa-solid fa-trash"></i>
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        <div style="padding: 20px 30px; border-top: 1px solid #f1f5f9;">
            {{ $reports->links('pagination::bootstrap-4') }}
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
document.addEventListener('DOMContentLoaded', function() {
    bindStatusSelects();

    function bindStatusSelects() {
        const statusSelects = document.querySelectorAll('.status-select:not(.bound)');
        
        statusSelects.forEach(select => {
            select.classList.add('bound');
            select.addEventListener('change', function() {
                const reportId = this.getAttribute('data-id');
                const newStatus = this.value;
                const originalStatus = Array.from(this.classList).find(c => ['pending', 'approved', 'rejected'].includes(c));
                const statusText = this.options[this.selectedIndex].text;
                
                Swal.fire({
                    title: 'Update Status?',
                    text: 'Change status to ' + statusText + '?',
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonColor: '#1a8ce0',
                    cancelButtonColor: '#6b7280',
                    confirmButtonText: 'Yes, update it!'
                }).then((result) => {
                    if (result.isConfirmed) {
                        // Visual feedback
                        this.disabled = true;
                        this.style.opacity = '0.5';
                        
                        fetch(`/reports/${reportId}/status`, {
                            method: 'POST',
                            headers: {
                                'Content-Type': 'application/json',
                                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.content || '{{ csrf_token() }}',
                                'X-Requested-With': 'XMLHttpRequest',
                            },
                            body: JSON.stringify({ status: newStatus })
                        })
                        .then(res => res.json())
                        .then(data => {
                            this.disabled = false;
                            this.style.opacity = '1';
                            
                            if (data.success) {
                                Swal.fire('Updated!', data.message || 'Status updated successfully', 'success');
                                // Update classes for color styling
                                this.classList.remove('pending', 'approved', 'rejected');
                                this.classList.add(newStatus);
                                showToast('Success', `Report status updated to ${newStatus}`, 'success');
                            } else {
                                // Revert
                                this.value = originalStatus;
                                showToast('Error', data.message || 'Update failed', 'error');
                            }
                        })
                        .catch(err => {
                            this.disabled = false;
                            this.style.opacity = '1';
                            this.value = originalStatus;
                            showToast('Error', 'Network error occurred', 'error');
                        });
                    } else {
                        // User cancelled
                        this.value = originalStatus;
                    }
                });
            });
        });
    }

    // Elegant Toast Notification System
    function showToast(title, message, type) {
        const toast = document.createElement('div');
        const bgColor = type === 'success' ? '#16a34a' : '#dc2626';
        const icon = type === 'success' ? 'fa-check' : 'fa-exclamation-triangle';
        
        toast.style.cssText = `
            position: fixed;
            bottom: 30px;
            right: 30px;
            background: #ffffff;
            border-left: 4px solid ${bgColor};
            box-shadow: 0 10px 30px rgba(0,0,0,0.1);
            padding: 16px 24px;
            border-radius: 12px;
            display: flex;
            align-items: center;
            gap: 16px;
            z-index: 99999;
            transform: translateY(100px);
            opacity: 0;
            transition: all 0.4s cubic-bezier(0.68, -0.55, 0.265, 1.55);
        `;
        
        toast.innerHTML = `
            <div style="background: ${type === 'success' ? '#dcfce7' : '#fee2e2'}; width: 40px; height: 40px; border-radius: 50%; display: flex; align-items: center; justify-content: center;">
                <i class="fa-solid ${icon}" style="color: ${bgColor}; font-size: 1.1rem;"></i>
            </div>
            <div>
                <h4 style="margin: 0 0 4px 0; font-size: 1rem; color: #0f172a; font-weight: 700;">${title}</h4>
                <p style="margin: 0; font-size: 0.85rem; color: #64748b;">${message}</p>
            </div>
        `;
        
        document.body.appendChild(toast);
        
        // Animate in
        requestAnimationFrame(() => {
            toast.style.transform = 'translateY(0)';
            toast.style.opacity = '1';
        });
        
        // Auto remove
        setTimeout(() => {
            toast.style.transform = 'translateY(20px) scale(0.95)';
            toast.style.opacity = '0';
            setTimeout(() => toast.remove(), 400);
        }, 4000);
    }

    // AJAX Filters and Pagination
    const filterForm = document.getElementById('ajax-filters-form');
    
    function initDataTable() {
        if (typeof $ !== 'undefined' && $.fn.DataTable) {
            // Only initialize, destruction is handled before DOM replacement now
            $('#reportsTable').DataTable({
                paging: false,
                searching: false,
                info: false,
                ordering: true,
                order: [], // No initial sorting
                columnDefs: [
                    { orderable: false, targets: 6 } // Disable sort on Actions
                ],
                autoWidth: false,
                language: {
                    emptyTable: `
                        <div style="padding: 60px 20px; text-align: center;">
                            <div style="display: inline-flex; justify-content: center; align-items: center; width: 80px; height: 80px; background: #f1f5f9; border-radius: 50%; margin-bottom: 20px;">
                                <i class="fa-solid fa-box-open" style="font-size: 2.5rem; color: #cbd5e1;"></i>
                            </div>
                            <h3 style="margin: 0; color: #0f172a; font-size: 1.2rem; font-weight: 700;">No Reports Found</h3>
                            <p style="color: #64748b; margin-top: 8px;">There are currently no reports matching your criteria.</p>
                        </div>
                    `
                }
            });
        }
    }

        window.submitFilters = function() {
            var form = document.getElementById('ajax-filters-form');
            if(form) {
                var qs = new URLSearchParams(new FormData(form)).toString();
                fetchAndRender(qs);
            }
        };

        var filterDebounceTimer;
        window.debounceSubmitFilters = function() {
            clearTimeout(filterDebounceTimer);
            filterDebounceTimer = setTimeout(() => {
                submitFilters();
            }, 500);
        };

        if (filterForm) {
            filterForm.addEventListener('submit', function(e) {
                e.preventDefault();
                submitFilters();
            });
        }

        // Intercept clear button
        document.addEventListener('click', function(e) {
            const clearBtn = e.target.closest('#btn-clear-filters');
            if (clearBtn) {
                e.preventDefault();
                const url = new URL(clearBtn.href);
                // Clear the form inputs
                filterForm.reset();
                Array.from(filterForm.elements).forEach(el => {
                    if ((el.tagName === 'INPUT' || el.tagName === 'SELECT') && el.id !== 'hidden_per_page') {
                        el.value = '';
                    }
                });
                fetchAndRender(url.search);
            }
        });

        // Intercept pagination clicks
        document.addEventListener('click', function(e) {
            const pageLink = e.target.closest('#ajax-table-container .pagination a');
            if (pageLink) {
                e.preventDefault();
                const url = new URL(pageLink.href);
                fetchAndRender(url.search);
            }
        });

        function fetchAndRender(queryString) {
            const qs = queryString && queryString.startsWith('?') ? queryString.substring(1) : queryString;
            const url = `${filterForm.action}?${qs}`;
            
            const tableContainer = document.getElementById('ajax-table-container');
            const statsGrid = document.getElementById('ajax-stats-grid');
            
            if (tableContainer) {
                // Lock height to prevent jumping
                tableContainer.style.minHeight = tableContainer.offsetHeight + 'px';
                tableContainer.style.opacity = '0.6';
            }
            if (statsGrid) statsGrid.style.opacity = '0.6';

            fetch(url, {
                headers: {
                    'X-Requested-With': 'XMLHttpRequest'
                }
            })
            .then(res => res.text())
            .then(html => {
                const parser = new DOMParser();
                const doc = parser.parseFromString(html, 'text/html');

                const newStats = doc.getElementById('ajax-stats-grid');
                const newTable = doc.getElementById('ajax-table-container');

                // Destroy DataTable before replacing the DOM element
                if (typeof $ !== 'undefined' && $.fn.DataTable && $.fn.DataTable.isDataTable('#reportsTable')) {
                    $('#reportsTable').DataTable().destroy();
                }

                if (newStats && statsGrid) {
                    statsGrid.innerHTML = newStats.innerHTML;
                    statsGrid.style.opacity = '1';
                }
                
                if (newTable && tableContainer) {
                    tableContainer.innerHTML = newTable.innerHTML;
                    tableContainer.style.opacity = '1';
                    
                    // Re-bind JS events inside the new table (like Status dropdowns)
                    bindStatusSelects();
                    // Re-bind sweet alert buttons if needed from global script
                    if (typeof bindAjaxActionButtons === 'function') {
                        bindAjaxActionButtons();
                    }
                    
                    // Re-initialize DataTable
                    initDataTable();
                    
                    // Release height lock after a short delay
                    setTimeout(() => {
                        tableContainer.style.minHeight = '';
                    }, 50);
                }
            })
            .catch(err => {
                console.error(err);
                if (tableContainer) tableContainer.style.opacity = '1';
                if (statsGrid) statsGrid.style.opacity = '1';
                showToast('Error', 'Failed to load data.', 'error');
            });
        }
    
    // Initialize DataTable on load
    initDataTable();
});
</script>
@endsection
