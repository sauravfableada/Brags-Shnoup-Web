@extends('layouts.admin')

@section('content')
    <div class="page-header d-flex justify-content-between align-items-center mb-4">
        <div class="page-title">
            <h1>Boost Campaigns & Coupons</h1>
            <p>Promote your short-form videos to reach more buyers and manage active coupon codes.</p>
        </div>
        <div class="page-actions">
            <a href="{{ route('seller.campaigns.create') }}" class="btn btn-primary">
                <i class="fa-solid fa-plus"></i> Create Boost Campaign
            </a>
        </div>
    </div>


    @if(session('error'))
        <div class="alert alert-danger">
            <i class="fa-solid fa-triangle-exclamation"></i>
            {{ session('error') }}
        </div>
    @endif

    <!-- Statistics Cards -->
    <style>
        .m-grid-3 {
            display: grid;
            grid-template-columns: repeat(3, minmax(0, 1fr));
            gap: 20px; 
            margin-bottom: 30px;
        }
        .premium-stat-card {
            background: #ffffff;
            border-radius: 12px;
            padding: 16px;
            position: relative;
            overflow: hidden;
            box-shadow: 0 2px 12px rgba(0,0,0,0.04);
            border: 1px solid rgba(226, 232, 240, 0.8);
            display: flex;
            flex-direction: column;
            transition: transform 0.25s ease, box-shadow 0.25s ease;
        }
        .premium-stat-card:hover {
            transform: translateY(-3px);
            box-shadow: 0 8px 20px rgba(0,0,0,0.07);
        }
        .premium-stat-card::before {
            content: '';
            position: absolute;
            top: -16px; right: -16px;
            width: 70px; height: 70px;
            border-radius: 50%;
            background: radial-gradient(circle, var(--orb-color) 0%, transparent 70%);
            opacity: 0.1;
            z-index: 0;
            pointer-events: none;
        }
        .premium-stat-content { position: relative; z-index: 1; }
        .premium-stat-top {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 12px;
        }
        .premium-stat-icon {
            width: 40px; height: 40px;
            border-radius: 8px;
            display: flex; align-items: center; justify-content: center;
            font-size: 1.1rem;
            color: #fff;
            box-shadow: 0 3px 8px var(--shadow-color);
            background: linear-gradient(135deg, var(--color-start), var(--color-end));
            flex-shrink: 0;
        }
        .premium-stat-title {
            font-size: 0.8rem;
            font-weight: 700;
            color: #64748b;
            text-transform: uppercase;
            letter-spacing: 0.4px;
        }
        .premium-stat-value {
            font-size: 1.75rem;
            font-weight: 800;
            color: #0f172a;
            letter-spacing: -0.5px;
            line-height: 1.2;
            margin-bottom: 4px;
        }
        .premium-stat-middle {
            display: flex;
            align-items: center;
            gap: 6px;
            margin-bottom: 6px;
        }
        .premium-stat-subtitle {
            font-size: 0.75rem;
            color: #94a3b8;
            font-weight: 500;
        }
        @media (max-width: 992px) {
            .m-grid-3 { grid-template-columns: repeat(2, minmax(0, 1fr)); }
        }
        @media (max-width: 576px) {
            .m-grid-3 { grid-template-columns: 1fr; }
        }

        /* Search and Table Header Layout */
        .table-inner-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 24px 0;
            border-bottom: 1px solid #e5e7eb;
            background-color: transparent;
            margin-bottom: 24px;
        }
        
        .table-inner-header h2 {
            font-size: 1.15rem;
            font-weight: 700;
            color: #111827;
            margin: 0;
            display: flex;
            align-items: center;
            gap: 8px;
        }
        
        .table-search-container {
            position: relative;
        }
        
        .table-search-input {
            padding: 10px 16px 10px 40px;
            border: 1px solid #e5e7eb;
            border-radius: 8px;
            font-size: 0.95rem;
            color: #4b5563;
            width: 300px;
            outline: none;
            transition: border-color 0.2s;
        }
        
        .table-search-input:focus {
            border-color: #3b82f6;
        }
        
        .table-search-icon {
            position: absolute;
            left: 14px;
            top: 50%;
            transform: translateY(-50%);
            color: #9ca3af;
            font-size: 0.9rem;
        }

        /* Pagination Layout */
        .pagination-container {
            display: flex;
            justify-content: flex-end;
            margin-top: 20px;
        }
        
        .pagination {
            display: flex;
            gap: 8px;
            list-style: none;
            padding: 0;
            margin: 0;
        }
        
        .page-item {
            width: 36px;
            height: 36px;
            display: flex;
            align-items: center;
            justify-content: center;
            border: 1px solid #e5e7eb;
            border-radius: 6px;
            font-size: 0.85rem;
            color: #4b5563;
            cursor: pointer;
            background-color: #fff;
        }
        
        .page-item.active {
            background-color: #3b82f6;
            color: #fff;
            border-color: #3b82f6;
            font-weight: 600;
        }
        
        .page-item:not(.active):hover {
            background-color: #f3f4f6;
        }
    </style>

    <div class="m-grid-3">
        <!-- Card 1: Total Campaigns -->
        <div class="premium-stat-card" style="background: #f8fafc; border-color: #cbd5e1; --orb-color: #3b82f6; --shadow-color: rgba(59, 130, 246, 0.4); --color-start: #60a5fa; --color-end: #2563eb;">
            <div class="premium-stat-content">
                <div class="premium-stat-top">
                    <div class="premium-stat-title">Total Campaigns</div>
                    <div class="premium-stat-icon">
                        <i class="fa-solid fa-bullhorn"></i>
                    </div>
                </div>
                <div class="premium-stat-value">{{ $totalCampaigns }}</div>
                <div class="premium-stat-middle">
                    <div class="premium-stat-subtitle">All time generated</div>
                </div>
            </div>
            <div class="premium-stat-bottom"></div>
        </div>
    
        <!-- Card 2: Active Boosts -->
        <div class="premium-stat-card" style="background: #f8fdfa; border-color: #bbf7d0; --orb-color: #22c55e; --shadow-color: rgba(34, 197, 94, 0.4); --color-start: #4ade80; --color-end: #16a34a;">
            <div class="premium-stat-content">
                <div class="premium-stat-top">
                    <div class="premium-stat-title">Active Boosts</div>
                    <div class="premium-stat-icon">
                        <i class="fa-solid fa-circle-check"></i>
                    </div>
                </div>
                <div class="premium-stat-value">{{ $activeBoosts }}</div>
                <div class="premium-stat-middle">
                    <div class="premium-stat-subtitle">Currently running</div>
                </div>
            </div>
            <div class="premium-stat-bottom"></div>
        </div>
    
        <!-- Card 3: Total Investment -->
        <div class="premium-stat-card" style="background: #fcf8ff; border-color: #e9d5ff; --orb-color: #a855f7; --shadow-color: rgba(168, 85, 247, 0.4); --color-start: #c084fc; --color-end: #9333ea;">
            <div class="premium-stat-content">
                <div class="premium-stat-top">
                    <div class="premium-stat-title">Total Investment</div>
                    <div class="premium-stat-icon">
                        <i class="fa-solid fa-sack-dollar"></i>
                    </div>
                </div>
                <div class="premium-stat-value">£{{ number_format($totalInvestment, 2) }}</div>
                <div class="premium-stat-middle">
                    <div class="premium-stat-subtitle">All time spent</div>
                </div>
            </div>
            <div class="premium-stat-bottom"></div>
        </div>
    </div>

    <!-- Campaigns Section -->
    <div class="card" style="padding: 0;">
        <!-- Table Header: Title + Search -->
        <div style="display: flex; align-items: center; justify-content: space-between; padding: 18px 20px; border-bottom: 1px solid var(--color-drawer-divider); flex-wrap: wrap; gap: 12px;">
            <div style="font-weight: 600; color: var(--color-primary-text-light); font-size: 1rem;">
                My Campaigns List
            </div>
            <form action="{{ route('seller.campaigns.index') }}" method="GET" id="campaigns-search-form" style="display:flex;justify-content:flex-end;align-items:center;width:420px;margin-left:auto;">
                <div style="position: relative; width: 100%;">
                    <i class="fa-solid fa-magnifying-glass"
                        style="position: absolute; left: 12px; top: 50%; transform: translateY(-50%); color: var(--color-secondary-text); font-size: 0.9rem;"></i>
                    <input type="text" name="search" id="campaign-search-input" value="{{ request('search') }}"
                        placeholder="Search campaigns..." class="form-input"
                        style="width: 100%; height: 38px; padding-left: 36px; border-radius: 8px; border: 1px solid var(--color-drawer-divider); background: var(--color-workspace-bg); color: var(--color-drawer-text);">
                </div>
                @if (request('search'))
                    <a href="{{ route('seller.campaigns.index') }}" style="color: var(--color-secondary-text); text-decoration: none; font-size: 0.85rem; margin-left: 10px;">Clear</a>
                @endif
            </form>
        </div>

        @if(empty($campaigns))
            <div style="text-align: center; padding: 48px 24px;">
                <div style="font-size: 3rem; color: var(--color-drawer-divider); margin-bottom: 16px;">
                    <i class="fa-solid fa-box-open"></i>
                </div>
                <h4 style="font-size: 1.15rem; color: var(--color-primary-text-light); margin-bottom: 8px;">No Campaigns Found</h4>
                <p style="color: var(--color-secondary-text); max-width: 450px; margin: 0 auto 20px auto; font-size: 0.9rem;">
                    You have not boosted any videos yet. Boost campaigns pin your SHNOUP videos inside search feeds and target categories to increase your traffic.
                </p>
                <a href="{{ route('seller.campaigns.create') }}" class="btn" style="background-color: var(--color-primary-blue); color: white;">
                    <i class="fa-solid fa-plus"></i> Launch Your First Campaign
                </a>
            </div>
        @else
            <!-- Table -->
            <div style="overflow-x: hidden;">
                <table class="admin-table" id="campaignsTable" style="margin: 0; width: 100%; word-break: break-word;">
                    <thead>
                        <tr>
                            <th style="padding: 12px 20px; white-space: nowrap;">CAMPAIGN DETAILS</th>
                            <th style="white-space: nowrap;">BOOST PLAN</th>
                            <th style="white-space: nowrap;">TARGET PERIOD</th>
                            <th style="white-space: nowrap;">BUDGET</th>
                            <th style="white-space: nowrap;">COUPON (SHNOUPON)</th>
                            <th style="white-space: nowrap;">STATUS</th>
                            <th style="text-align: right; padding-right: 20px; white-space: nowrap;">ACTIONS</th>
                        </tr>
                    </thead>
                    <tbody id="campaignTableBody">
                        @foreach($campaigns as $campaign)
                            <tr class="campaign-row" data-name="{{ strtolower($campaign['campaign_name']) }}">
                                <td style="padding: 14px 20px;">
                                    <div style="font-weight: 600; color: var(--color-primary-text-light);">
                                        {{ $campaign['campaign_name'] }}
                                    </div>
                                    <div style="font-size: 0.8rem; color: var(--color-secondary-text); margin-top: 4px; display: flex; flex-wrap: wrap; gap: 6px; align-items: center;">
                                        <i class="fa-solid fa-video"></i> {{ count($campaign['video_ids']) }} boosted video(s)
                                    </div>
                                    @if(!empty($campaign['category_names']))
                                        @php
                                            $catCount = count($campaign['category_names']);
                                            $isAllCategories = ($catCount >= 25);
                                        @endphp
                                        <div style="margin-top: 6px; display: flex; flex-wrap: wrap; gap: 4px; align-items: center;">
                                            @if($isAllCategories)
                                                <span style="font-size: 0.75rem; background: rgba(56, 189, 248, 0.12); color: #0284C7; border: 1px solid rgba(56, 189, 248, 0.3); padding: 3px 8px; border-radius: 12px; font-weight: 600; display: inline-flex; align-items: center; gap: 4px;" title="{{ implode(', ', $campaign['category_names']) }}">
                                                    <i class="fa-solid fa-layer-group"></i> All Target Categories ({{ $catCount }})
                                                </span>
                                            @elseif($catCount > 4)
                                                @foreach(array_slice($campaign['category_names'], 0, 3) as $catName)
                                                    <span style="font-size: 0.7rem; background: var(--color-workspace-bg); color: var(--color-secondary-text); border: 1px solid var(--color-drawer-divider); padding: 2px 6px; border-radius: 4px;">{{ $catName }}</span>
                                                @endforeach
                                                <span style="font-size: 0.72rem; background: rgba(99, 102, 241, 0.12); color: #6366F1; border: 1px solid rgba(99, 102, 241, 0.3); padding: 2px 8px; border-radius: 12px; font-weight: 600; cursor: help;" title="{{ implode(', ', $campaign['category_names']) }}">
                                                    +{{ $catCount - 3 }} more
                                                </span>
                                            @else
                                                @foreach($campaign['category_names'] as $catName)
                                                    <span style="font-size: 0.7rem; background: var(--color-workspace-bg); color: var(--color-secondary-text); border: 1px solid var(--color-drawer-divider); padding: 2px 6px; border-radius: 4px;">{{ $catName }}</span>
                                                @endforeach
                                            @endif
                                        </div>
                                    @endif
                                </td>
                                <td>
                                    <span style="font-size: 0.85rem; font-weight: 600; color: var(--color-primary-blue);">
                                        {{ $campaign['plan_details']['name'] ?? ucfirst(str_replace('_', ' ', $campaign['boost_plan'])) }}
                                    </span>
                                </td>
                                <td>
                                    <div style="font-size: 0.85rem;">
                                        {{ \Carbon\Carbon::parse($campaign['start_date'])->format('d M Y') }}
                                        <i class="fa-solid fa-arrow-right" style="font-size: 0.75rem; margin: 0 4px; color: var(--color-secondary-text);"></i>
                                        {{ \Carbon\Carbon::parse($campaign['end_date'])->format('d M Y') }}
                                    </div>
                                </td>
                                <td>
                                    <span style="font-weight: 700;">£{{ number_format($campaign['budget'], 2) }}</span>
                                </td>
                                <td>
                                    @if(!empty($campaign['shnoupon_code']))
                                        <span style="font-size: 0.75rem; background-color: rgba(43, 158, 245, 0.08); color: var(--color-primary-blue); font-weight: 700; padding: 4px 8px; border-radius: 4px; border: 1px dashed rgba(43, 158, 245, 0.3);">
                                            Coupon: {{ $campaign['shnoupon_code'] }}
                                        </span>
                                    @else
                                        <span style="color: var(--color-secondary-text); font-size: 0.8rem;">None</span>
                                    @endif
                                </td>
                                <td>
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
                                    <div style="display: inline-flex; gap: 6px; align-items: center; justify-content: flex-end;">
                                        <a href="{{ route('seller.campaigns.invoice', $campaign['campaign_id']) }}" target="_blank" class="btn" style="padding: 6px 10px; background-color: rgba(43, 158, 245, 0.1); color: var(--color-primary-blue);" title="View Invoice">
                                            <i class="fa-solid fa-file-invoice"></i>
                                        </a>

                                        @if($campaign['status'] !== 'ended')
                                            <a href="{{ route('seller.campaigns.edit', $campaign['campaign_id']) }}" class="btn" style="padding: 6px 10px; background-color: rgba(255, 156, 0, 0.1); color: var(--color-accent-orange);" title="Edit Campaign">
                                                <i class="fa-solid fa-pen"></i>
                                            </a>

                                            <form action="{{ route('seller.campaigns.toggle-status', $campaign['campaign_id']) }}" method="POST" style="margin: 0;">
                                                @csrf
                                                @if($campaign['status'] === 'active')
                                                    <button type="button" class="btn action-toggle-btn" data-action="Pause" data-color="#d97706" style="padding: 6px 10px; background-color: rgba(245, 158, 11, 0.1); color: var(--color-warning);" title="Pause">
                                                        <i class="fa-solid fa-pause"></i>
                                                    </button>
                                                @else
                                                    <button type="button" class="btn action-toggle-btn" data-action="Resume" data-color="#16a34a" style="padding: 6px 10px; background-color: rgba(34, 197, 94, 0.1); color: var(--color-success);" title="Resume">
                                                        <i class="fa-solid fa-play"></i>
                                                    </button>
                                                @endif
                                            </form>
                                        @endif

                                        <form action="{{ route('seller.campaigns.destroy', $campaign['campaign_id']) }}" method="POST" onsubmit="return confirmDelete(event, this, 'Are you sure you want to delete this campaign?');" style="margin: 0;">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn" style="padding: 6px 10px; background-color: rgba(239, 68, 68, 0.1); color: var(--color-error);" title="Delete Campaign">
                                                <i class="fa-solid fa-trash"></i>
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    </div>

@endsection

@section('scripts')
    <!-- DataTables CSS & JS -->
    <link rel="stylesheet" href="https://cdn.datatables.net/1.13.6/css/dataTables.bootstrap4.min.css">
    <script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>
    <script src="https://cdn.datatables.net/1.13.6/js/dataTables.bootstrap4.min.js"></script>

<script>
    function initDataTable() {
        if ($('#campaignsTable').length) {
            if ($('#campaignsTable tbody tr:first td').attr('colspan')) {
                return;
            }
            if ($.fn.DataTable.isDataTable('#campaignsTable')) {
                $('#campaignsTable').DataTable().destroy();
            }
            let table = $('#campaignsTable').DataTable({
                paging: true,
                pageLength: 10,
                searching: true,
                info: true,
                ordering: true,
                order: [], // No initial sorting
                columnDefs: [
                    { orderable: false, targets: -1 } // Disable sort on Actions column
                ],
                autoWidth: false,
                language: { emptyTable: "No campaigns found." },
                dom: 't<"bottom"p>' // Hide default search bar to use custom one
            });

            // Connect custom search box
            $('#searchInput').off('keyup').on('keyup', function() {
                table.search(this.value).draw();
            });
        }
    }

    $(document).ready(function() {
        initDataTable();

        // AJAX Pagination
        $(document).on('click', '.pagination a', function(e) {
            e.preventDefault();
            let url = $(this).attr('href');

            $.get(url, function(response) {
                if ($.fn.DataTable) { $('.card table.dataTable').DataTable().destroy(); }
                $('.card').html(
                    $(response).find('.card').html()
                );

                setTimeout(function() {
                    initDataTable();
                }, 100);

                window.history.replaceState({}, '', "{{ route('seller.campaigns.index') }}");
            });
        });

        // Search while typing
        let campaignSearchTimer;
        $(document).on('keyup', '#campaign-search-input', function () {
            clearTimeout(campaignSearchTimer);
            let search = $(this).val();

            campaignSearchTimer = setTimeout(function () {
                $.ajax({
                    url: "{{ route('seller.campaigns.index') }}",
                    type: "GET",
                    data: { search: search },
                    success: function (response) {
                        if ($.fn.DataTable) { $('.card table.dataTable').DataTable().destroy(); }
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

        // Toggle Status Actions
        $('.action-toggle-btn').on('click', function(e) {
            e.preventDefault();
            const form = $(this).closest('form');
            const actionName = $(this).data('action') || 'Perform Action';
            const actionColor = $(this).data('color') || '#3085d6';

            Swal.fire({
                title: `Are you sure you want to ${actionName.toLowerCase()} this campaign?`,
                text: "You can change this later if needed.",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: actionColor,
                cancelButtonColor: '#64748B',
                confirmButtonText: `Yes, ${actionName} it!`
            }).then((result) => {
                if (result.isConfirmed) {
                    form.submit();
                }
            });
        });
    });

    function confirmDelete(event, form, message) {
        event.preventDefault();
        Swal.fire({
            title: 'Are you sure?',
            text: message,
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#1a8ce0',
            cancelButtonColor: '#64748b',
            confirmButtonText: 'Yes, delete it!'
        }).then((result) => {
            if (result.isConfirmed) {
                form.submit();
            }
        });
        return false;
    }
</script>
@endsection
