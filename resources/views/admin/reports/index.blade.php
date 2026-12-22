@extends('layouts.admin')

@section('content')
    <link rel="stylesheet" href="{{ public_asset('css/modern-reports.css') }}">
    <div class="page-header d-flex justify-content-between align-items-center mb-4">
        <div class="page-title">
            <h1>Reports Management</h1>
            <p>Review, moderate, and securely manage user content reports.</p>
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
            #reports-search-form {
                width: 100% !important;
                margin-left: 0 !important;
                flex-direction: column !important;
                align-items: stretch !important;
            }
            #reports-search-form > div, #reports-search-form > select, #reports-search-form > input, #reports-search-form > a {
                width: 100% !important;
                max-width: 100% !important;
                margin-left: 0 !important;
            }
        }
    </style>

    <!-- Stats Grid (reverted to old styling) -->
    <div class="stats-grid" id="ajax-stats-grid" style="margin-bottom: 30px;">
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

    <div class="card" style="padding: 0;">
        <!-- Table Header: Title + Search -->
        <div style="display: flex; align-items: center; justify-content: space-between; padding: 18px 20px; border-bottom: 1px solid var(--color-drawer-divider); flex-wrap: wrap; gap: 12px;">
            <div style="font-weight: 600; color: var(--color-primary-text-light); font-size: 1rem;">
                Recent Activity
            </div>

            <form action="{{ route('admin.reports.index') }}" method="GET" id="reports-search-form"
                style="display: flex; justify-content: flex-end; align-items: center; flex-grow: 1; margin-left: 20px; gap: 12px; flex-wrap: wrap;">
                
                <div style="position: relative; flex-grow: 1; max-width: 400px;">
                    <i class="fa-solid fa-magnifying-glass"
                        style="position: absolute; left: 12px; top: 50%; transform: translateY(-50%); color: var(--color-secondary-text); font-size: 0.9rem;"></i>
                    <input type="text" name="search" id="reports-search-input" value="{{ request('search') }}"
                        placeholder="Search ID, name, or reason..." class="form-input"
                        style="width: 100%; height: 38px; padding-left: 36px; border-radius: 8px; border: 1px solid var(--color-drawer-divider); background: var(--color-workspace-bg); color: var(--color-drawer-text);">
                </div>

                <select name="status" class="form-select" onchange="$(this.form).trigger('submit')" style="width: auto; min-width: 130px; height: 38px; border-radius: 8px; border: 1px solid var(--color-drawer-divider); background: var(--color-workspace-bg); color: var(--color-drawer-text);">
                    <option value="">All Statuses</option>
                    <option value="pending" {{ request('status') === 'pending' ? 'selected' : '' }}>Pending</option>
                    <option value="approved" {{ request('status') === 'approved' ? 'selected' : '' }}>Approved</option>
                    <option value="rejected" {{ request('status') === 'rejected' ? 'selected' : '' }}>Rejected</option>
                </select>

                @if (count($reportTypes) > 0)
                <select name="reportable_type" class="form-select" onchange="$(this.form).trigger('submit')" style="width: auto; min-width: 130px; height: 38px; border-radius: 8px; border: 1px solid var(--color-drawer-divider); background: var(--color-workspace-bg); color: var(--color-drawer-text);">
                    <option value="">All Types</option>
                    @foreach ($reportTypes as $type)
                        <option value="{{ $type }}" {{ request('reportable_type') === $type ? 'selected' : '' }}>{{ class_basename($type) }}</option>
                    @endforeach
                </select>
                @endif

                <input type="date" name="date_from" value="{{ request('date_from') }}" class="form-input" onchange="$(this.form).trigger('submit')" style="width: auto; min-width: 140px; height: 38px; border-radius: 8px; border: 1px solid var(--color-drawer-divider); background: var(--color-workspace-bg); color: var(--color-drawer-text);">

                @if (request()->anyFilled(['search', 'status', 'reportable_type', 'date_from']))
                    <a href="{{ route('admin.reports.index') }}"
                        style="color: var(--color-secondary-text); text-decoration: none; font-size: 0.85rem; white-space: nowrap;">
                        Clear Filters
                    </a>
                @endif
            </form>
        </div>

        <!-- Table -->
        <div style="overflow-x: auto;">
            <table class="admin-table" id="reportsTable" style="margin: 0; width: 100%; word-break: break-word;">
                <thead>
                    <tr>
                        <th class="hide-mobile" style="padding: 12px 20px;">SR. NO.</th>
                        <th>REPORTER INFO</th>
                        <th class="hide-mobile">ITEM DETAILS</th>
                        <th class="hide-mobile">VIOLATION REASON</th>
                        <th class="hide-mobile">STATUS</th>
                        <th class="hide-mobile">DATE</th>
                        <th style="text-align: right; padding-right: 20px;" data-orderable="false">ACTIONS</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($reports as $report)
                        <tr>
                            <td class="hide-mobile" style="padding: 14px 20px; color: var(--color-secondary-text); font-size: 0.9rem;">
                                {{ ($reports->currentPage() - 1) * $reports->perPage() + $loop->iteration }}
                            </td>
                            <td>
                                <div style="font-weight: 600; color: var(--color-primary-text-light);">
                                    {{ $report->user->name ?? 'Unknown User' }}
                                </div>
                                <div style="font-size: 0.8rem; color: var(--color-secondary-text);">
                                    {{ $report->user->email ?? 'N/A' }}
                                </div>
                            </td>
                            <td class="hide-mobile">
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
                                    <span style="display: inline-block; padding: 2px 8px; border-radius: 4px; font-size: 0.75rem; font-weight: 600; background: rgba(239, 68, 68, 0.1); color: var(--color-error); text-decoration: line-through; margin-bottom: 4px;">
                                        {{ class_basename($report->reportable_type) }} (Deleted)
                                    </span><br>
                                    <span style="font-size: 0.85rem; color: var(--color-secondary-text); text-decoration: line-through;">
                                        #{{ $report->reportable_id }}
                                    </span>
                                @else
                                    <a href="{{ $reportUrl }}" style="display: inline-block; padding: 2px 8px; border-radius: 4px; font-size: 0.75rem; font-weight: 600; background: rgba(43, 158, 245, 0.1); color: var(--color-primary-blue); text-decoration: none; margin-bottom: 4px;">
                                        {{ class_basename($report->reportable_type) }}
                                        <i class="fa-solid fa-arrow-up-right-from-square" style="font-size: 0.7rem; margin-left: 2px;"></i>
                                    </a><br>
                                    <a href="{{ $reportUrl }}" style="font-size: 0.85rem; color: var(--color-primary-text-light); font-weight: 500; text-decoration: none;">
                                        @if(class_basename($report->reportable_type) === 'Video')
                                            {{ Str::limit($report->reportable->caption ?? 'Video #'.$report->reportable_id, 30) }}
                                        @elseif(class_basename($report->reportable_type) === 'User')
                                            {{ $report->reportable->name ?? 'User #'.$report->reportable_id }}
                                        @else
                                            #{{ $report->reportable_id }}
                                        @endif
                                    </a>
                                @endif
                            </td>
                            <td class="hide-mobile">
                                <div style="max-width: 250px; font-size: 0.85rem; color: var(--color-drawer-text);" title="{{ $report->reason }}">
                                    {{ Str::limit($report->reason, 50) }}
                                </div>
                            </td>
                            <td class="hide-mobile">
                                @if ($report->status == 'pending')
                                    <span style="background-color: rgba(245, 158, 11, 0.1); color: var(--color-warning); font-size: 0.75rem; padding: 4px 10px; border-radius: 20px; font-weight: 600; display: inline-flex; align-items: center; gap: 4px; white-space: nowrap;">
                                        Pending
                                    </span>
                                @elseif($report->status == 'approved')
                                    <span style="background-color: rgba(34, 197, 94, 0.1); color: var(--color-success); font-size: 0.75rem; padding: 4px 10px; border-radius: 20px; font-weight: 600; display: inline-flex; align-items: center; gap: 4px; white-space: nowrap;">
                                        Approved
                                    </span>
                                @elseif($report->status == 'rejected')
                                    <span style="background-color: rgba(239, 68, 68, 0.1); color: var(--color-error); font-size: 0.75rem; padding: 4px 10px; border-radius: 20px; font-weight: 600; display: inline-flex; align-items: center; gap: 4px; white-space: nowrap;">
                                        Rejected
                                    </span>
                                @endif
                            </td>
                            <td class="hide-mobile">
                                <span style="font-size: 0.85rem; color: var(--color-secondary-text); font-weight: 500;">{{ $report->created_at->format('d M Y') }}</span>
                            </td>
                            <td style="text-align: right; padding-right: 20px;">
                                <div class="desktop-actions" style="display: inline-flex; gap: 6px; align-items: center; justify-content: flex-end;">
                                    
                                    <a href="{{ route('admin.reports.show', $report->id) }}" class="btn" style="padding: 6px 10px; background-color: rgba(43, 158, 245, 0.1); color: var(--color-primary-blue);" title="View Details">
                                        <i class="fa-solid fa-eye"></i>
                                    </a>

                                    @if(class_basename($report->reportable_type) === 'Video' && !$isDeleted && $report->reportable->status !== 'rejected')
                                        <form action="{{ route('admin.reports.unpublish', $report->id) }}" method="POST" style="display: inline-flex; margin: 0;" class="ajax-action-form">
                                            @csrf
                                            <button type="button" class="btn ajax-action-btn" data-action="Unpublish Video" data-color="#f59e0b" style="padding: 6px 10px; background-color: rgba(245, 158, 11, 0.1); color: var(--color-warning);" title="Unpublish Video">
                                                <i class="fa-solid fa-eye-slash"></i>
                                            </button>
                                        </form>
                                    @else
                                        <button type="button" class="btn" style="padding: 6px 10px; background-color: rgba(245, 158, 11, 0.05); color: var(--color-warning); opacity: 0.4; cursor: not-allowed; margin: 0;" title="Unpublish Video (Not Applicable)" disabled>
                                            <i class="fa-solid fa-eye-slash"></i>
                                        </button>
                                    @endif

                                    @if(class_basename($report->reportable_type) === 'Video' && !$isDeleted)
                                        <form action="{{ route('admin.reports.delete-video', $report->id) }}" method="POST" style="display: inline-flex; margin: 0;" class="ajax-action-form">
                                            @csrf
                                            <button type="button" class="btn ajax-action-btn" data-action="Delete Video" data-color="#dc2626" style="padding: 6px 10px; background-color: rgba(239, 68, 68, 0.1); color: var(--color-error);" title="Delete Video">
                                                <i class="fa-solid fa-video-slash"></i>
                                            </button>
                                        </form>
                                    @else
                                        <button type="button" class="btn" style="padding: 6px 10px; background-color: rgba(239, 68, 68, 0.05); color: var(--color-error); opacity: 0.4; cursor: not-allowed; margin: 0;" title="Delete Video (Not Applicable)" disabled>
                                            <i class="fa-solid fa-video-slash"></i>
                                        </button>
                                    @endif

                                    <form action="{{ route('admin.reports.destroy', $report->id) }}" method="POST" style="display: inline-flex; margin: 0;" class="ajax-action-form">
                                        @csrf
                                        @method('DELETE')
                                        <button type="button" class="btn ajax-action-btn" data-action="Delete Report" data-color="#dc2626" style="padding: 6px 10px; background-color: rgba(239, 68, 68, 0.1); color: var(--color-error);" title="Delete Report">
                                            <i class="fa-solid fa-trash"></i>
                                        </button>
                                    </form>
                                </div>
                                <button class="btn btn-secondary toggle-details d-md-none">
                                    <i class="fa fa-plus"></i>
                                </button>
                                <template class="mobile-details-template">
                                    <div class="mobile-details-wrapper">
                                        <div class="mobile-detail-item">
                                            <span class="mobile-detail-label">ITEM DETAILS</span>
                                            <div class="mobile-detail-value">
                                                @if($isDeleted)
                                                    <span style="display: inline-block; padding: 2px 8px; border-radius: 4px; font-size: 0.75rem; font-weight: 600; background: rgba(239, 68, 68, 0.1); color: var(--color-error); text-decoration: line-through; margin-bottom: 4px;">
                                                        {{ class_basename($report->reportable_type) }} (Deleted)
                                                    </span><br>
                                                    <span style="font-size: 0.85rem; color: var(--color-secondary-text); text-decoration: line-through;">
                                                        #{{ $report->reportable_id }}
                                                    </span>
                                                @else
                                                    <a href="{{ $reportUrl }}" style="display: inline-block; padding: 2px 8px; border-radius: 4px; font-size: 0.75rem; font-weight: 600; background: rgba(43, 158, 245, 0.1); color: var(--color-primary-blue); text-decoration: none; margin-bottom: 4px;">
                                                        {{ class_basename($report->reportable_type) }}
                                                        <i class="fa-solid fa-arrow-up-right-from-square" style="font-size: 0.7rem; margin-left: 2px;"></i>
                                                    </a><br>
                                                    <a href="{{ $reportUrl }}" style="font-size: 0.85rem; color: var(--color-primary-text-light); font-weight: 500; text-decoration: none;">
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
                                        </div>
                                        <div class="mobile-detail-item">
                                            <span class="mobile-detail-label">VIOLATION REASON</span>
                                            <span class="mobile-detail-value">{{ $report->reason }}</span>
                                        </div>
                                        <div class="mobile-detail-item">
                                            <span class="mobile-detail-label">STATUS</span>
                                            <span class="mobile-detail-value">
                                                @if ($report->status == 'pending')
                                                    <span style="background-color: rgba(245, 158, 11, 0.1); color: var(--color-warning); font-size: 0.75rem; padding: 4px 10px; border-radius: 20px; font-weight: 600; display: inline-flex; align-items: center; gap: 4px; white-space: nowrap;">
                                                        Pending
                                                    </span>
                                                @elseif($report->status == 'approved')
                                                    <span style="background-color: rgba(34, 197, 94, 0.1); color: var(--color-success); font-size: 0.75rem; padding: 4px 10px; border-radius: 20px; font-weight: 600; display: inline-flex; align-items: center; gap: 4px; white-space: nowrap;">
                                                        Approved
                                                    </span>
                                                @elseif($report->status == 'rejected')
                                                    <span style="background-color: rgba(239, 68, 68, 0.1); color: var(--color-error); font-size: 0.75rem; padding: 4px 10px; border-radius: 20px; font-weight: 600; display: inline-flex; align-items: center; gap: 4px; white-space: nowrap;">
                                                        Rejected
                                                    </span>
                                                @endif
                                            </span>
                                        </div>
                                        <div class="mobile-detail-item">
                                            <span class="mobile-detail-label">DATE</span>
                                            <span class="mobile-detail-value">{{ $report->created_at->format('d M Y') }}</span>
                                        </div>
                                        <div class="mobile-detail-item">
                                            <span class="mobile-detail-label">ACTIONS</span>
                                            <div class="mobile-detail-value" style="display: flex; gap: 8px;">
                                                <a href="{{ route('admin.reports.show', $report->id) }}" class="btn" style="width: 36px; height: 36px; padding: 0; display: inline-flex; align-items: center; justify-content: center; background-color: rgba(43, 158, 245, 0.1); color: var(--color-primary-blue);" title="View Details">
                                                    <i class="fa-solid fa-eye"></i>
                                                </a>
                                                @if(class_basename($report->reportable_type) === 'Video' && !$isDeleted && $report->reportable->status !== 'rejected')
                                                    <form action="{{ route('admin.reports.unpublish', $report->id) }}" method="POST" style="display: inline-flex; margin: 0;" class="ajax-action-form">
                                                        @csrf
                                                        <button type="button" class="btn ajax-action-btn" data-action="Unpublish Video" data-color="#f59e0b" style="width: 36px; height: 36px; padding: 0; display: inline-flex; align-items: center; justify-content: center; background-color: rgba(245, 158, 11, 0.1); color: var(--color-warning);" title="Unpublish Video">
                                                            <i class="fa-solid fa-eye-slash"></i>
                                                        </button>
                                                    </form>
                                                @endif
                                                @if(class_basename($report->reportable_type) === 'Video' && !$isDeleted)
                                                    <form action="{{ route('admin.reports.delete-video', $report->id) }}" method="POST" style="display: inline-flex; margin: 0;" class="ajax-action-form">
                                                        @csrf
                                                        <button type="button" class="btn ajax-action-btn" data-action="Delete Video" data-color="#dc2626" style="width: 36px; height: 36px; padding: 0; display: inline-flex; align-items: center; justify-content: center; background-color: rgba(239, 68, 68, 0.1); color: var(--color-error);" title="Delete Video">
                                                            <i class="fa-solid fa-video-slash"></i>
                                                        </button>
                                                    </form>
                                                @endif
                                                <form action="{{ route('admin.reports.destroy', $report->id) }}" method="POST" style="display: inline-flex; margin: 0;" class="ajax-action-form">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="button" class="btn ajax-action-btn" data-action="Delete Report" data-color="#dc2626" style="width: 36px; height: 36px; padding: 0; display: inline-flex; align-items: center; justify-content: center; background-color: rgba(239, 68, 68, 0.1); color: var(--color-error);" title="Delete Report">
                                                        <i class="fa-solid fa-trash"></i>
                                                    </button>
                                                </form>
                                            </div>
                                        </div>
                                    </div>
                                </template>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        @if($reports->hasPages())
        <div style="padding: 20px 20px; border-top: 1px solid var(--color-drawer-divider);">
            {{ $reports->links('pagination::bootstrap-4') }}
        </div>
        @endif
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
            if ($.fn.DataTable.isDataTable('#reportsTable')) {
                $('#reportsTable').DataTable().destroy();
            }

            var table = $('#reportsTable').DataTable({
                "paging": false,
                "lengthChange": false,
                "searching": false, 
                "ordering": true,
                "info": false,
                "autoWidth": false,
                "responsive": false,
                "order": [],
                "language": {
                    "emptyTable": "No reports found."
                }
            });
            
            $('#reportsTable').on('click', '.toggle-details', function(e) {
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
        });
    </script>
@endsection
