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
            #campaigns-search-form {
                width: 100% !important;
                margin-left: 0 !important;
                flex-direction: column !important;
                align-items: stretch !important;
            }
            #campaigns-search-form > div, #campaigns-search-form > select, #campaigns-search-form > a {
                width: 100% !important;
            }
        }
    </style>
    <div class="page-header d-flex justify-content-between align-items-center mb-4">
        <div class="page-title">
            <h1>Campaigns Moderation & Auditing</h1>
            <p>Monitor all active, paused, and expired seller video boost campaigns across the platform.</p>
        </div>
        <div class="page-actions">
            <a href="{{ route('admin.campaigns.create') }}" class="btn btn-primary">
                <i class="fa-solid fa-plus"></i> Create New Campaign
            </a>
        </div>
    </div>

    <div class="card" style="padding: 0;">
        <!-- Table Header: Title + Search -->
        <div style="display: flex; align-items: center; justify-content: space-between; padding: 18px 20px; border-bottom: 1px solid var(--color-drawer-divider); flex-wrap: wrap; gap: 12px;">
            <div style="font-weight: 600; color: var(--color-primary-text-light); font-size: 1rem;">
                All Active Boost Campaigns
            </div>

            <form action="{{ route('admin.campaigns.index') }}" method="GET" id="campaigns-search-form"
                style="display: flex; justify-content: flex-end; align-items: center; width: auto; margin-left: auto; gap: 12px; flex-wrap: wrap;">
                
                <div style="position: relative; width: 300px; max-width: 100%;">
                    <i class="fa-solid fa-magnifying-glass"
                        style="position: absolute; left: 12px; top: 50%; transform: translateY(-50%); color: var(--color-secondary-text); font-size: 0.9rem;"></i>
                    <input type="text" name="search" id="campaigns-search-input" value="{{ request('search') }}"
                        placeholder="Campaign name, Seller..." class="form-input"
                        style="width: 100%; height: 38px; padding-left: 36px; border-radius: 8px; border: 1px solid var(--color-drawer-divider); background: var(--color-workspace-bg); color: var(--color-drawer-text);">
                </div>

                <select name="status" class="form-select" onchange="$(this.form).trigger('submit')" style="height: 38px; border-radius: 8px; border: 1px solid var(--color-drawer-divider); background: var(--color-workspace-bg); color: var(--color-drawer-text); max-width: 100%;">
                    <option value="">All Statuses</option>
                    <option value="active" {{ request('status') === 'active' ? 'selected' : '' }}>Active</option>
                    <option value="paused" {{ request('status') === 'paused' ? 'selected' : '' }}>Paused</option>
                    <option value="ended" {{ request('status') === 'ended' ? 'selected' : '' }}>Ended</option>
                </select>

                @if (request()->anyFilled(['search', 'status']))
                    <a href="{{ route('admin.campaigns.index') }}"
                        style="color: var(--color-secondary-text); text-decoration: none; font-size: 0.85rem; white-space: nowrap;">
                        Clear Filters
                    </a>
                @endif
            </form>
        </div>

        <!-- Table -->
        <div style="overflow-x: auto;">
            <table class="admin-table" id="campaignsTable" style="margin: 0; width: 100%; word-break: break-word;">
                <thead>
                    <tr>
                        <th style="padding: 12px 20px; white-space: nowrap;">CAMPAIGN</th>
                        <th class="hide-mobile" style="white-space: nowrap;">SELLER / STORE</th>
                        <th class="hide-mobile" style="white-space: nowrap;">BOOST PLAN</th>
                        <th class="hide-mobile" style="white-space: nowrap;">TARGET PERIOD</th>
                        <th class="hide-mobile" style="white-space: nowrap;">BUDGET</th>
                        <th class="hide-mobile" style="white-space: nowrap;">VIDEOS</th>
                        <th class="hide-mobile" style="white-space: nowrap;">STATUS</th>
                        <th style="text-align: right; padding-right: 20px; white-space: nowrap;" data-orderable="false">ACTION</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($campaigns as $campaign)
                        <tr>
                            <td style="padding: 14px 20px;">
                                <div style="font-weight: 600; color: var(--color-primary-text-light);">
                                    {{ $campaign['campaign_name'] }}
                                </div>
                                @if (!empty($campaign['shnoupon_code']))
                                    <div style="margin-top: 4px;">
                                        <span style="font-size: 0.75rem; background-color: rgba(43, 158, 245, 0.08); color: var(--color-primary-blue); font-weight: 700; padding: 2px 6px; border-radius: 4px; border: 1px dashed rgba(43, 158, 245, 0.3);">
                                            Coupon: {{ $campaign['shnoupon_code'] }}
                                        </span>
                                    </div>
                                @endif
                            </td>
                            <td class="hide-mobile">
                                @php $seller = isset($campaign['seller_id']) ? \App\Models\User::find($campaign['seller_id']) : null; @endphp
                                @if ($seller)
                                    <div style="font-weight: 500; color: var(--color-primary-text-light);">
                                        {{ $seller->name }}
                                    </div>
                                    <div style="font-size: 0.8rem; color: var(--color-secondary-text);">
                                        {{ $seller->dokan_store_name ?: 'No Store Name' }}
                                    </div>
                                @else
                                    <span style="color: var(--color-secondary-text);">Unknown Seller</span>
                                @endif
                            </td>
                            <td class="hide-mobile">
                                <span style="font-size: 0.85rem; font-weight: 600; color: var(--color-primary-blue);">
                                    {{ $campaign['plan_details']['name'] ?? ucfirst(str_replace('_', ' ', $campaign['boost_plan'])) }}
                                </span>
                            </td>
                            <td class="hide-mobile">
                                <div style="font-size: 0.85rem;">
                                    {{ \Carbon\Carbon::parse($campaign['start_date'])->format('d M Y') }}
                                    <i class="fa-solid fa-arrow-right" style="font-size: 0.75rem; margin: 0 4px; color: var(--color-secondary-text);"></i>
                                    {{ \Carbon\Carbon::parse($campaign['end_date'])->format('d M Y') }}
                                </div>
                            </td>
                            <td class="hide-mobile">
                                <span style="font-weight: 700;">£{{ number_format($campaign['total'], 2) }}</span>
                            </td>
                            <td class="hide-mobile">
                                <span style="font-size: 0.85rem; font-weight: 600; white-space: nowrap;">
                                    {{ count($campaign['video_ids']) }} video(s)
                                </span>
                            </td>
                            <td class="hide-mobile">
                                @if ($campaign['status'] == 'active')
                                    <span class="status-badge" style="background-color: rgba(34, 197, 94, 0.1); color: var(--color-success); font-size: 0.75rem; padding: 4px 10px; border-radius: 20px; font-weight: 600; display: inline-flex; align-items: center; gap: 4px; white-space: nowrap;">
                                        <i class="fa-solid fa-play" style="font-size: 10px;"></i> Active
                                    </span>
                                @elseif($campaign['status'] == 'paused')
                                    <span class="status-badge" style="background-color: rgba(245, 158, 11, 0.1); color: var(--color-warning); font-size: 0.75rem; padding: 4px 10px; border-radius: 20px; font-weight: 600; display: inline-flex; align-items: center; gap: 4px; white-space: nowrap;">
                                        <i class="fa-solid fa-pause" style="font-size: 10px;"></i> Paused
                                    </span>
                                @else
                                    <span class="status-badge" style="background-color: rgba(239, 68, 68, 0.1); color: var(--color-error); font-size: 0.75rem; padding: 4px 10px; border-radius: 20px; font-weight: 600; display: inline-flex; align-items: center; gap: 4px; white-space: nowrap;">
                                        <i class="fa-solid fa-stop" style="font-size: 10px;"></i> Ended
                                    </span>
                                @endif
                            </td>
                            <td style="text-align: right; padding-right: 20px;">
                                <div class="desktop-actions" style="display: inline-flex; gap: 6px; align-items: center; justify-content: flex-end;">
                                    <a href="{{ route('seller.campaigns.invoice', $campaign['campaign_id']) }}" target="_blank" class="btn" style="padding: 6px 10px; background-color: rgba(43, 158, 245, 0.1); color: var(--color-primary-blue);" title="View Invoice">
                                        <i class="fa-solid fa-file-invoice"></i>
                                    </a>

                                    <a href="{{ route('admin.campaigns.edit', $campaign['campaign_id']) }}" class="btn" style="padding: 6px 10px; background-color: rgba(255, 156, 0, 0.1); color: var(--color-accent-orange);" title="Edit Campaign">
                                        <i class="fa-solid fa-pen"></i>
                                    </a>

                                    <form action="{{ route('admin.campaigns.update-status', $campaign['campaign_id']) }}" method="POST" style="display: inline-flex; margin: 0;" class="ajax-action-form">
                                        @csrf
                                        @if ($campaign['status'] === 'active')
                                            <input type="hidden" name="status" value="paused">
                                            <button type="button" class="btn ajax-action-btn" data-action="Pause" data-color="#d97706" style="padding: 6px 10px; background-color: rgba(245, 158, 11, 0.1); color: var(--color-warning);" title="Pause">
                                                <i class="fa-solid fa-pause"></i>
                                            </button>
                                        @elseif($campaign['status'] === 'paused')
                                            <input type="hidden" name="status" value="active">
                                            <button type="button" class="btn ajax-action-btn" data-action="Resume" data-color="#16a34a" style="padding: 6px 10px; background-color: rgba(34, 197, 94, 0.1); color: var(--color-success);" title="Resume">
                                                <i class="fa-solid fa-play"></i>
                                            </button>
                                        @else
                                            <button type="button" class="btn" disabled style="padding: 6px 10px; background-color: rgba(100, 116, 139, 0.1); color: #94a3b8; cursor: not-allowed;" title="Campaign Ended">
                                                <i class="fa-solid fa-play"></i>
                                            </button>
                                        @endif

                                        @if ($campaign['status'] !== 'ended')
                                            <input type="hidden" name="status" value="ended">
                                            <button type="button" class="btn ajax-action-btn" data-action="End" data-color="#dc2626" style="padding: 6px 10px; background-color: rgba(239, 68, 68, 0.1); color: var(--color-error);" title="End">
                                                <i class="fa-solid fa-circle-stop"></i>
                                            </button>
                                        @else
                                            <button type="button" class="btn" disabled style="padding: 6px 10px; background-color: rgba(100, 116, 139, 0.1); color: #94a3b8; cursor: not-allowed;" title="Already Ended">
                                                <i class="fa-solid fa-circle-stop"></i>
                                            </button>
                                        @endif
                                    </form>
                                </div>
                                <button class="btn btn-secondary toggle-details d-md-none">
                                    <i class="fa fa-plus"></i>
                                </button>
                                <template class="mobile-details-template">
                                    <div class="mobile-details-wrapper">
                                        <div class="mobile-detail-item">
                                            <span class="mobile-detail-label">SELLER / STORE</span>
                                            <span class="mobile-detail-value">
                                                @if ($seller)
                                                    {{ $seller->name }}
                                                    <div style="font-size: 0.8rem; color: var(--color-secondary-text);">{{ $seller->dokan_store_name ?: 'No Store Name' }}</div>
                                                @else
                                                    Unknown Seller
                                                @endif
                                            </span>
                                        </div>
                                        <div class="mobile-detail-item">
                                            <span class="mobile-detail-label">BOOST PLAN</span>
                                            <span class="mobile-detail-value">{{ $campaign['plan_details']['name'] ?? ucfirst(str_replace('_', ' ', $campaign['boost_plan'])) }}</span>
                                        </div>
                                        <div class="mobile-detail-item">
                                            <span class="mobile-detail-label">TARGET PERIOD</span>
                                            <span class="mobile-detail-value">
                                                {{ \Carbon\Carbon::parse($campaign['start_date'])->format('d M Y') }} - {{ \Carbon\Carbon::parse($campaign['end_date'])->format('d M Y') }}
                                            </span>
                                        </div>
                                        <div class="mobile-detail-item">
                                            <span class="mobile-detail-label">BUDGET</span>
                                            <span class="mobile-detail-value">£{{ number_format($campaign['total'], 2) }}</span>
                                        </div>
                                        <div class="mobile-detail-item">
                                            <span class="mobile-detail-label">VIDEOS</span>
                                            <span class="mobile-detail-value">{{ count($campaign['video_ids']) }} video(s)</span>
                                        </div>
                                        <div class="mobile-detail-item">
                                            <span class="mobile-detail-label">STATUS</span>
                                            <span class="mobile-detail-value">
                                                @if ($campaign['status'] == 'active')
                                                    Active
                                                @elseif($campaign['status'] == 'paused')
                                                    Paused
                                                @else
                                                    Ended
                                                @endif
                                            </span>
                                        </div>
                                        <div class="mobile-detail-item">
                                            <span class="mobile-detail-label">ACTION</span>
                                            <div class="mobile-detail-value" style="display: flex; gap: 8px;">
                                                <a href="{{ route('seller.campaigns.invoice', $campaign['campaign_id']) }}" target="_blank" class="btn" style="width: 36px; height: 36px; padding: 0; display: inline-flex; align-items: center; justify-content: center; background-color: rgba(43, 158, 245, 0.1); color: var(--color-primary-blue);" title="View Invoice">
                                                    <i class="fa-solid fa-file-invoice"></i>
                                                </a>

                                                <a href="{{ route('admin.campaigns.edit', $campaign['campaign_id']) }}" class="btn" style="width: 36px; height: 36px; padding: 0; display: inline-flex; align-items: center; justify-content: center; background-color: rgba(255, 156, 0, 0.1); color: var(--color-accent-orange);" title="Edit Campaign">
                                                    <i class="fa-solid fa-pen"></i>
                                                </a>

                                                <form action="{{ route('admin.campaigns.update-status', $campaign['campaign_id']) }}" method="POST" style="display: inline-flex; margin: 0;" class="ajax-action-form">
                                                    @csrf
                                                    @if ($campaign['status'] === 'active')
                                                        <input type="hidden" name="status" value="paused">
                                                        <button type="button" class="btn ajax-action-btn" data-action="Pause" data-color="#d97706" style="width: 36px; height: 36px; padding: 0; display: inline-flex; align-items: center; justify-content: center; background-color: rgba(245, 158, 11, 0.1); color: var(--color-warning);" title="Pause">
                                                            <i class="fa-solid fa-pause"></i>
                                                        </button>
                                                    @elseif($campaign['status'] === 'paused')
                                                        <input type="hidden" name="status" value="active">
                                                        <button type="button" class="btn ajax-action-btn" data-action="Resume" data-color="#16a34a" style="width: 36px; height: 36px; padding: 0; display: inline-flex; align-items: center; justify-content: center; background-color: rgba(34, 197, 94, 0.1); color: var(--color-success);" title="Resume">
                                                            <i class="fa-solid fa-play"></i>
                                                        </button>
                                                    @endif

                                                    @if ($campaign['status'] !== 'ended')
                                                        <input type="hidden" name="status" value="ended">
                                                        <button type="button" class="btn ajax-action-btn" data-action="End" data-color="#dc2626" style="width: 36px; height: 36px; padding: 0; display: inline-flex; align-items: center; justify-content: center; background-color: rgba(239, 68, 68, 0.1); color: var(--color-error);" title="End">
                                                            <i class="fa-solid fa-circle-stop"></i>
                                                        </button>
                                                    @endif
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

        @if (isset($paginator) && $paginator->hasPages())
            <div style="padding: 16px 20px; border-top: 1px solid var(--color-drawer-divider);">
                {{ $paginator->links('pagination::bootstrap-5') }}
            </div>
        @endif
    </div>
@endsection

@section('scripts')
    <!-- DataTables CSS & JS -->
    <link rel="stylesheet" href="https://cdn.datatables.net/1.13.6/css/dataTables.bootstrap4.min.css">
    <style>
        table.dataTable td {
            white-space: normal !important;
            word-break: break-word;
        }
        table.dataTable th {
            white-space: nowrap !important;
        }
        .admin-table {
            table-layout: auto;
            width: 100% !important;
        }
    </style>
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>
    <script src="https://cdn.datatables.net/1.13.6/js/dataTables.bootstrap4.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script>
        $(document).ready(function() {
            if (!$.fn.DataTable.isDataTable('#campaignsTable')) {
                var table = $('#campaignsTable').DataTable({
                    paging: false,
                    searching: false,
                    info: false,
                    ordering: true,
                    order: [], 
                    columnDefs: [
                        { orderable: false, targets: [7] } 
                    ],
                    autoWidth: false,
                    language: {
                        emptyTable: "No campaigns match your search query."
                    }
                });
                
                $('#campaignsTable').on('click', '.toggle-details', function(e) {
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

            // Handle Pause / Resume / End buttons
            $(document).on('click', '.ajax-action-btn', function() {
                const btn       = $(this);
                const action    = btn.data('action');
                const color     = btn.data('color') || '#3b82f6';
                const form      = btn.closest('form.ajax-action-form');

                // Find the hidden status input that is immediately before this button
                // (each button has its own preceding hidden input inside the same form)
                const statusInput = btn.prevAll('input[name="status"]').first();
                const statusValue = statusInput.val();

                if (!form.length || !statusValue) return;

                const iconMap = {
                    'Pause':  'fa-pause',
                    'Resume': 'fa-play',
                    'End':    'fa-circle-stop',
                };
                const icon = iconMap[action] || 'fa-question';

                Swal.fire({
                    title: action + ' Campaign?',
                    text: 'Are you sure you want to ' + action.toLowerCase() + ' this campaign?',
                    icon: 'warning',
                    iconColor: color,
                    showCancelButton: true,
                    confirmButtonColor: color,
                    cancelButtonColor: '#64748b',
                    confirmButtonText: '<i class="fa-solid ' + icon + '"></i> Yes, ' + action,
                    cancelButtonText: 'Cancel',
                    reverseButtons: true,
                }).then((result) => {
                    if (result.isConfirmed) {
                        // Remove all other status inputs from the form so only the intended one submits
                        form.find('input[name="status"]').not(statusInput).remove();
                        form.submit();
                    }
                });
            });
        });
    </script>
@endsection

