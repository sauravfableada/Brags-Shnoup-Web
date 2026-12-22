@extends('layouts.admin')

@section('content')
    <div class="page-header">
        <div class="page-title">
            <h1>Customer & Seller Support</h1>
            <p>View, track, and reply to open support tickets submitted by buyers and vendors.</p>
        </div>
        @if (auth()->user()->role === 'seller')
            <div class="page-actions">
                <a href="{{ route('admin.support.create') }}" class="btn btn-primary">
                    <i class="fa-solid fa-plus"></i> Open New Ticket
                </a>
            </div>
        @endif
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
            #tickets-search-form {
                width: 100% !important;
                margin-left: 0 !important;
                flex-direction: column !important;
                align-items: stretch !important;
            }
            #tickets-search-form > div, #tickets-search-form > a {
                width: 100% !important;
                text-align: center;
                margin-top: 8px;
            }
        }
    </style>


    <div class="card" style="padding: 0;">
        <!-- Table Header: Title + Search -->
        <div
            style="display: flex; align-items: center; justify-content: space-between; padding: 18px 20px; border-bottom: 1px solid var(--color-drawer-divider); flex-wrap: wrap; gap: 12px;">
            <div style="font-weight: 600; color: var(--color-primary-text-light); font-size: 1rem;">
                All Support Tickets
            </div>

            <form action="{{ route('admin.support.index') }}" method="GET" id="tickets-search-form"
                style="display: flex; justify-content: flex-end; align-items: center; width: 420px; margin-left: auto; flex-wrap: wrap; max-width: 100%;">

                <div style="position: relative; width: 100%;">
                    <i class="fa-solid fa-magnifying-glass"
                        style="position: absolute; left: 12px; top: 50%; transform: translateY(-50%); color: var(--color-secondary-text); font-size: 0.9rem;"></i>

                    <input type="text" name="search" id="tickets-search-input" value="{{ request('search') }}"
                        placeholder="Search tickets..." class="form-input"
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
                    <a href="{{ route('admin.support.index') }}"
                        style="color: var(--color-secondary-text); text-decoration: none; font-size: 0.85rem; white-space: nowrap;">
                        Clear
                    </a>
                @endif
            </form>
        </div>

        <!-- Table -->
        <div style="overflow-x: auto;">
            <table class="admin-table" id="ticketsTable" style="margin: 0;">
                <thead>
                    <tr>
                        <th class="hide-mobile" style="padding: 12px 20px;">TICKET ID</th>
                        <th>USER (SENDER)</th>
                        <th class="hide-mobile">SUBJECT</th>
                        <th class="hide-mobile">STATUS</th>
                        <th class="hide-mobile">LAST UPDATED</th>
                        <th style="text-align: right; padding-right: 20px;" data-orderable="false">ACTIONS</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($tickets as $index => $ticket)
                        <tr>
                            <td class="hide-mobile" style="padding: 14px 20px; color: var(--color-secondary-text); font-size: 0.9rem; font-weight: 600;">
                                #TCK-{{ $ticket->id }}
                            </td>
                            <td>
                                <div style="display: flex; align-items: center; gap: 12px;">
                                    <div class="profile-avatar"
                                        style="width: 38px; height: 38px; font-size: 0.95rem; font-weight: 600;">
                                        {{ strtoupper(substr($ticket->name ?: 'Guest', 0, 1)) }}
                                    </div>
                                    <div>
                                        <div style="font-weight: 600; color: var(--color-primary-text-light);">
                                            {{ $ticket->name ?: 'Guest User' }}
                                        </div>
                                        <div style="font-size: 0.8rem; color: var(--color-secondary-text); word-break: break-all;">
                                            {{ $ticket->email }}
                                        </div>
                                    </div>
                                </div>
                            </td>
                            <td class="hide-mobile">
                                <div style="font-weight: 600; color: var(--color-primary-text-light); max-width: 280px; display: flex; align-items: center; gap: 6px; flex-wrap: wrap;">
                                    <span>{{ $ticket->subject }}</span>
                                    @if($ticket->category)
                                        <span style="font-size: 0.7rem; background: #eff6ff; color: #2563eb; padding: 2px 6px; border-radius: 4px; font-weight: 700;">{{ $ticket->category }}</span>
                                    @endif
                                    @if($ticket->attachment_url || str_contains($ticket->message, '[Attachment:'))
                                        <i class="fa-solid fa-paperclip" style="color: var(--color-primary-blue); font-size: 0.8rem;" title="Has Attachment"></i>
                                    @endif
                                </div>
                                <div style="font-size: 0.8rem; color: var(--color-secondary-text); margin-top: 4px;">
                                    {{ Str::limit(preg_replace('/\[Attachment:\s*[^\]]+\]/i', '', $ticket->message), 50) }}
                                </div>
                            </td>
                            <td class="hide-mobile">
                                @if ($ticket->status === 'Open')
                                    <span class="status-badge error" style="font-size: 0.8rem; padding: 4px 10px; border-radius: 6px;">Open</span>
                                @elseif($ticket->status === 'In Progress')
                                    <span class="status-badge warning" style="font-size: 0.8rem; padding: 4px 10px; border-radius: 6px;">In Progress</span>
                                @else
                                    <span class="status-badge success" style="font-size: 0.8rem; padding: 4px 10px; border-radius: 6px;">Resolved</span>
                                @endif
                            </td>
                            <td class="hide-mobile" style="color: var(--color-secondary-text); font-size: 0.85rem;">
                                {{ $ticket->updated_at->format('d M Y') }}
                            </td>
                            <td style="text-align: right; padding-right: 20px;">
                                <div class="desktop-actions">
                                    <a href="{{ route('admin.support.show', $ticket->id) }}" class="btn"
                                        style="padding: 6px 10px; background-color: rgba(43, 158, 245, 0.1); color: var(--color-primary-blue);"
                                        title="View & Reply">
                                        <i class="fa-solid fa-message"></i>
                                    </a>
                                </div>
                                <button class="btn btn-secondary toggle-details d-md-none">
                                    <i class="fa fa-plus"></i>
                                </button>
                                <template class="mobile-details-template">
                                    <div class="mobile-details-wrapper">
                                        <div class="mobile-detail-item">
                                            <span class="mobile-detail-label">SUBJECT</span>
                                            <div class="mobile-detail-value">
                                                <div style="font-weight: 600;">{{ $ticket->subject }}</div>
                                                <div style="font-size: 0.85rem; color: var(--color-secondary-text); margin-top: 4px;">{{ $ticket->message }}</div>
                                            </div>
                                        </div>
                                        <div class="mobile-detail-item">
                                            <span class="mobile-detail-label">STATUS</span>
                                            <span class="mobile-detail-value">
                                                @if ($ticket->status === 'Open')
                                                    <span class="status-badge error" style="font-size: 0.8rem; padding: 4px 10px; border-radius: 6px;">Open</span>
                                                @elseif($ticket->status === 'In Progress')
                                                    <span class="status-badge warning" style="font-size: 0.8rem; padding: 4px 10px; border-radius: 6px;">In Progress</span>
                                                @else
                                                    <span class="status-badge success" style="font-size: 0.8rem; padding: 4px 10px; border-radius: 6px;">Resolved</span>
                                                @endif
                                            </span>
                                        </div>
                                        <div class="mobile-detail-item">
                                            <span class="mobile-detail-label">LAST UPDATED</span>
                                            <span class="mobile-detail-value">{{ $ticket->updated_at->format('d M Y') }}</span>
                                        </div>
                                        <div class="mobile-detail-item">
                                            <span class="mobile-detail-label">ACTIONS</span>
                                            <div class="mobile-detail-value" style="display: flex; gap: 8px;">
                                                <a href="{{ route('admin.support.show', $ticket->id) }}" class="btn" style="width: 36px; height: 36px; padding: 0; display: inline-flex; align-items: center; justify-content: center; background-color: rgba(43, 158, 245, 0.1); color: var(--color-primary-blue);" title="View & Reply">
                                                    <i class="fa-solid fa-message"></i>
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
                                <i class="fa-solid fa-circle-question"
                                    style="font-size: 2.5rem; margin-bottom: 12px; display: block; opacity: 0.4;"></i>
                                No support tickets found.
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
                @if ($tickets->total() > 0)
                    Showing {{ $tickets->firstItem() }} to {{ $tickets->lastItem() }} of {{ $tickets->total() }} results
                @else
                    No results found
                @endif
            </div>
            <div>
                {{ $tickets->appends(request()->query())->links() }}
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
    if ($('#ticketsTable tbody tr:first td').attr('colspan')) {
        return;
    }

    // Destroy existing DataTable if it exists
    if ($.fn.DataTable.isDataTable('#ticketsTable')) {
        $('#ticketsTable').DataTable().destroy();
    }

    // Initialize DataTable
    var table = $('#ticketsTable').DataTable({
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
            emptyTable: "No support tickets found"
        }
    });
    
    $('#ticketsTable').on('click', '.toggle-details', function(e) {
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
            setTimeout(function() {
                initDataTable();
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
                    setTimeout(function() {
                        initDataTable();
                    }, 100);
                });
            });
        });
    </script>
@endsection
