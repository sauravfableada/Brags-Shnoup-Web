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
            .filters-grid {
                grid-template-columns: 1fr !important;
            }
            .filter-search-col {
                grid-column: span 1 !important;
            }
            .filters-card {
                padding: 15px !important;
            }
        }
    </style>

    <div class="page-header d-flex justify-content-between align-items-center mb-4">
        <div class="page-title">
            <h1>Payments & Transactions</h1>
            <p>Audit all premium seller subscriptions and product payment transactions processed on the platform.</p>
        </div>
        <div class="page-actions">
            <a href="{{ route('admin.payments.create') }}" class="btn btn-primary">
                <i class="fa-solid fa-plus"></i> Create New Payment
            </a>
        </div>
    </div>

    <!-- Audit Filter Section -->
    <div class="filters-card" style="margin-bottom: 24px;">
        <div class="filters-title" style="font-weight: 600; color: var(--color-primary-text-light); margin-bottom: 15px;"><i class="fa-solid fa-filter" style="color: #3b82f6; margin-right: 8px;"></i> Filter</div>
        <form action="{{ route('admin.payments.index') }}" method="GET" class="filters-grid"
            style="display: grid; grid-template-columns: repeat(auto-fit, minmax(180px, 1fr)); gap: 16px; align-items: end;">
            
            <div class="filter-search-col" style="grid-column: span 2;">
                <label style="display:block; font-size:0.85rem; font-weight:600; color: var(--color-secondary-text); margin-bottom:8px;">Search Query</label>
                <div class="search-wrapper" style="position: relative;">
                    <i class="fa-solid fa-search" style="position: absolute; left: 12px; top: 50%; transform: translateY(-50%); color: var(--color-secondary-text); font-size: 0.9rem;"></i>
                    <input type="text" name="search" value="{{ request('search') }}"
                        placeholder="Search invoices, customers..." class="form-input"
                        style="width: 100%; height: 38px; padding-left: 36px;"
                        onchange="$(this.form).trigger('submit')">
                </div>
            </div>

            <div>
                <label style="display:block; font-size:0.85rem; font-weight:600; color: var(--color-secondary-text); margin-bottom:8px;">Payment Type</label>
                <select name="type" class="form-input" style="height: 38px;" onchange="$(this.form).trigger('submit')">
                    <option value="">All Types</option>
                    <option value="subscription" {{ request('type') === 'subscription' ? 'selected' : '' }}>Subscriptions</option>
                    <option value="product" {{ request('type') === 'product' ? 'selected' : '' }}>Product Purchases</option>
                </select>
            </div>

            @if(request()->anyFilled(['search', 'type']))
            <div style="display: flex; gap: 12px; height: 38px;">
                <a href="{{ route('admin.payments.index') }}" class="btn btn-outline" title="Reset Filters" style="width: 100%; display: flex; align-items: center; justify-content: center;"><i class="fa-solid fa-rotate-left" style="margin-right: 6px;"></i> Clear</a>
            </div>
            @endif
        </form>
    </div>

    <div class="card" style="padding: 0;">
        <!-- Table Header: Title -->
        <div style="display: flex; align-items: center; justify-content: space-between; padding: 18px 20px; border-bottom: 1px solid var(--color-drawer-divider);">
            <div style="font-weight: 600; color: var(--color-primary-text-light); font-size: 1rem;">
                Completed Transactions
            </div>
        </div>

        <!-- Table -->
        <div style="overflow-x: auto;">
            <table class="admin-table" id="paymentsTable" style="margin: 0;">
                <thead>
                    <tr>
                        <th class="hide-mobile" style="padding: 12px 20px;">#</th>
                        <th>User</th>
                        <th class="hide-mobile">Amount</th>
                        <th class="hide-mobile">Method</th>
                        <th class="hide-mobile">Status</th>
                        <th class="hide-mobile">Date</th>
                        <th style="text-align: right; padding-right: 20px;" data-orderable="false">Action</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($payments as $index => $payment)
                        @php
                            $currencySymbol =
                                $payment->currency === 'gbp' || $payment->currency === 'GBP'
                                    ? '£'
                                    : ($payment->currency === 'inr' || $payment->currency === 'INR'
                                        ? '₹'
                                        : '£');
                        @endphp
                        <tr>
                            <td class="hide-mobile" style="padding: 14px 20px; color: var(--color-secondary-text); font-size: 0.9rem;">
                                <a href="{{ route('invoice.show', $payment->id) }}"
                                    style="font-weight: 600; color: var(--color-primary-blue); text-decoration: none;">
                                    #INV-{{ date('Y', strtotime($payment->created_at)) }}-{{ str_pad($payment->id, 6, '0', STR_PAD_LEFT) }}
                                </a>
                            </td>
                            <td>
                                @if ($payment->user)
                                    <div style="display: flex; align-items: center; gap: 12px;">
                                        <div class="profile-avatar"
                                            style="width: 38px; height: 38px; border-radius: 50%; background: rgba(59, 130, 246, 0.1); color: var(--color-primary-blue); display: flex; align-items: center; justify-content: center; font-size: 0.95rem; font-weight: 600;">
                                            {{ strtoupper(substr($payment->user->name, 0, 1)) }}
                                        </div>
                                        <div>
                                            <div style="font-weight: 600; color: var(--color-primary-text-light);">
                                                {{ $payment->user->name }}
                                            </div>
                                            <div class="hide-mobile" style="font-size: 0.8rem; color: var(--color-secondary-text);">
                                                {{ $payment->user->email }}
                                            </div>
                                        </div>
                                    </div>
                                @else
                                    <span style="color: var(--color-secondary-text);">Guest Customer</span>
                                @endif
                            </td>
                            <td class="hide-mobile" style="font-weight: 600; color: var(--color-primary-text-light);">
                                {{ $currencySymbol }}{{ number_format($payment->total, 2) }}
                            </td>
                            <td class="hide-mobile" style="font-size: 0.85rem; color: var(--color-secondary-text);">
                                @if ($payment->stripe_payment_intent_id)
                                    Stripe
                                @else
                                    Stripe Direct
                                @endif
                            </td>
                            <td class="hide-mobile">
                                @if (strtolower($payment->status) === 'completed' || strtolower($payment->status) === 'success')
                                    <span style="background-color: rgba(34, 197, 94, 0.1); color: #22c55e; font-size: 0.75rem; padding: 4px 8px; border-radius: 6px; display: inline-flex; align-items: center; gap: 4px; font-weight: 600;">
                                        <i class="fa-solid fa-check-circle"></i> Completed
                                    </span>
                                @elseif (strtolower($payment->status) === 'failed')
                                    <span style="background-color: rgba(239, 68, 68, 0.1); color: #ef4444; font-size: 0.75rem; padding: 4px 8px; border-radius: 6px; display: inline-flex; align-items: center; gap: 4px; font-weight: 600;">
                                        <i class="fa-solid fa-times-circle"></i> Failed
                                    </span>
                                @elseif (strtolower($payment->status) === 'pending')
                                    <span style="background-color: rgba(245, 158, 11, 0.1); color: #f59e0b; font-size: 0.75rem; padding: 4px 8px; border-radius: 6px; display: inline-flex; align-items: center; gap: 4px; font-weight: 600;">
                                        <i class="fa-solid fa-clock"></i> Pending
                                    </span>
                                @else
                                    <span style="background-color: rgba(148, 163, 184, 0.1); color: #94a3b8; font-size: 0.75rem; padding: 4px 8px; border-radius: 6px; display: inline-flex; align-items: center; gap: 4px; font-weight: 600;">
                                        {{ ucfirst($payment->status ?? 'Completed') }}
                                    </span>
                                @endif
                            </td>
                            <td class="hide-mobile" style="color: var(--color-secondary-text); font-size: 0.85rem;">
                                {{ $payment->created_at->format('d M Y') }}
                            </td>
                            <td style="text-align: right; white-space: nowrap; padding-right: 20px;">
                                <button class="btn toggle-details d-md-none" type="button" style="margin-right:8px;">
                                    <i class="fa-solid fa-plus"></i>
                                </button>
                                <div class="desktop-actions" style="display: inline-flex; gap: 6px; align-items: center; justify-content: flex-end;">
                                    <a href="{{ route('invoice.show', $payment->id) }}" class="btn"
                                        style="width: 32px; height: 32px; padding: 0; display: inline-flex; align-items: center; justify-content: center; background-color: rgba(43, 158, 245, 0.1); color: var(--color-primary-blue); border-radius: 6px;"
                                        title="View Invoice">
                                        <i class="fa-solid fa-eye"></i>
                                    </a>
                                    <a href="{{ route('invoice.show', $payment->id) }}?download=1" class="btn"
                                        style="width: 32px; height: 32px; padding: 0; display: inline-flex; align-items: center; justify-content: center; background-color: rgba(34, 197, 94, 0.1); color: #22c55e; border-radius: 6px;"
                                        title="Download Invoice">
                                        <i class="fa-solid fa-download"></i>
                                    </a>
                                    <a href="{{ route('admin.payments.edit', $payment->id) }}" class="btn"
                                        style="width: 32px; height: 32px; padding: 0; display: inline-flex; align-items: center; justify-content: center; background-color: rgba(255, 156, 0, 0.1); color: var(--color-accent-orange); border-radius: 6px;"
                                        title="Edit Payment">
                                        <i class="fa-solid fa-pen-to-square"></i>
                                    </a>
                                    <form action="{{ route('admin.payments.destroy', $payment->id) }}" method="POST" class="delete-payment-form" style="display: inline-block; margin: 0;">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn"
                                            style="width: 32px; height: 32px; padding: 0; display: inline-flex; align-items: center; justify-content: center; background-color: rgba(239, 68, 68, 0.1); color: #ef4444; border: none; border-radius: 6px;"
                                            title="Delete Payment">
                                            <i class="fa-solid fa-trash"></i>
                                        </button>
                                    </form>
                                </div>
                                <template class="mobile-details-template">
                                    <div class="mobile-details-wrapper">
                                        <div class="mobile-detail-item">
                                            <span class="mobile-detail-label">INVOICE #</span>
                                            <span class="mobile-detail-value">
                                                <a href="{{ route('invoice.show', $payment->id) }}"
                                                    style="font-weight: 600; color: var(--color-primary-blue); text-decoration: none;">
                                                    #INV-{{ date('Y', strtotime($payment->created_at)) }}-{{ str_pad($payment->id, 6, '0', STR_PAD_LEFT) }}
                                                </a>
                                            </span>
                                        </div>
                                        
                                        @if ($payment->user)
                                        <div class="mobile-detail-item">
                                            <span class="mobile-detail-label">EMAIL</span>
                                            <span class="mobile-detail-value" style="word-break: break-all;">
                                                {{ $payment->user->email }}
                                            </span>
                                        </div>
                                        @endif

                                        <div class="mobile-detail-item">
                                            <span class="mobile-detail-label">AMOUNT</span>
                                            <span class="mobile-detail-value" style="font-weight: 600; color: var(--color-primary-text-light);">
                                                {{ $currencySymbol }}{{ number_format($payment->total, 2) }}
                                            </span>
                                        </div>

                                        <div class="mobile-detail-item">
                                            <span class="mobile-detail-label">METHOD</span>
                                            <span class="mobile-detail-value">
                                                @if ($payment->stripe_payment_intent_id)
                                                    Stripe
                                                @else
                                                    Stripe Direct
                                                @endif
                                            </span>
                                        </div>

                                        <div class="mobile-detail-item">
                                            <span class="mobile-detail-label">STATUS</span>
                                            <span class="mobile-detail-value">
                                                @if (strtolower($payment->status) === 'completed' || strtolower($payment->status) === 'success')
                                                    <span style="background-color: rgba(34, 197, 94, 0.1); color: #22c55e; font-size: 0.75rem; padding: 4px 8px; border-radius: 6px; display: inline-flex; align-items: center; gap: 4px; font-weight: 600;">
                                                        <i class="fa-solid fa-check-circle"></i> Completed
                                                    </span>
                                                @elseif (strtolower($payment->status) === 'failed')
                                                    <span style="background-color: rgba(239, 68, 68, 0.1); color: #ef4444; font-size: 0.75rem; padding: 4px 8px; border-radius: 6px; display: inline-flex; align-items: center; gap: 4px; font-weight: 600;">
                                                        <i class="fa-solid fa-times-circle"></i> Failed
                                                    </span>
                                                @elseif (strtolower($payment->status) === 'pending')
                                                    <span style="background-color: rgba(245, 158, 11, 0.1); color: #f59e0b; font-size: 0.75rem; padding: 4px 8px; border-radius: 6px; display: inline-flex; align-items: center; gap: 4px; font-weight: 600;">
                                                        <i class="fa-solid fa-clock"></i> Pending
                                                    </span>
                                                @else
                                                    <span style="background-color: rgba(148, 163, 184, 0.1); color: #94a3b8; font-size: 0.75rem; padding: 4px 8px; border-radius: 6px; display: inline-flex; align-items: center; gap: 4px; font-weight: 600;">
                                                        {{ ucfirst($payment->status ?? 'Completed') }}
                                                    </span>
                                                @endif
                                            </span>
                                        </div>

                                        <div class="mobile-detail-item">
                                            <span class="mobile-detail-label">DATE</span>
                                            <span class="mobile-detail-value">{{ $payment->created_at->format('d M Y') }}</span>
                                        </div>
                                        
                                        <div class="mobile-detail-item" style="margin-top:12px;">
                                            <span class="mobile-detail-label">ACTIONS</span>
                                            <div style="display: flex; gap: 8px;">
                                                <a href="{{ route('invoice.show', $payment->id) }}" class="btn"
                                                    style="width: 36px; height: 36px; padding: 0; display: inline-flex; align-items: center; justify-content: center; background-color: rgba(43, 158, 245, 0.1); color: var(--color-primary-blue); border-radius: 6px;"
                                                    title="View Invoice">
                                                    <i class="fa-solid fa-eye"></i>
                                                </a>
                                                <a href="{{ route('invoice.show', $payment->id) }}?download=1" class="btn"
                                                    style="width: 36px; height: 36px; padding: 0; display: inline-flex; align-items: center; justify-content: center; background-color: rgba(34, 197, 94, 0.1); color: #22c55e; border-radius: 6px;"
                                                    title="Download Invoice">
                                                    <i class="fa-solid fa-download"></i>
                                                </a>
                                                <a href="{{ route('admin.payments.edit', $payment->id) }}" class="btn"
                                                    style="width: 36px; height: 36px; padding: 0; display: inline-flex; align-items: center; justify-content: center; background-color: rgba(255, 156, 0, 0.1); color: var(--color-accent-orange); border-radius: 6px;"
                                                    title="Edit Payment">
                                                    <i class="fa-solid fa-pen-to-square"></i>
                                                </a>
                                                <form action="{{ route('admin.payments.destroy', $payment->id) }}" method="POST" class="delete-payment-form" style="display: inline-block; margin: 0;">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" class="btn"
                                                        style="width: 36px; height: 36px; padding: 0; display: inline-flex; align-items: center; justify-content: center; background-color: rgba(239, 68, 68, 0.1); color: #ef4444; border: none; border-radius: 6px;"
                                                        title="Delete Payment">
                                                        <i class="fa-solid fa-trash"></i>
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
                            <td colspan="7"
                                style="text-align: center; padding: 40px; color: var(--color-secondary-text);">
                                <i class="fa-solid fa-credit-card"
                                    style="font-size: 2.5rem; margin-bottom: 12px; display: block; opacity: 0.4;"></i>
                                No completed transactions found.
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
                @if ($payments->total() > 0)
                    Showing {{ $payments->firstItem() }} to {{ $payments->lastItem() }} of {{ $payments->total() }} results
                @else
                    No results found
                @endif
            </div>
            <div>
                {{ $payments->appends(request()->query())->links() }}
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
                // Don't initialize DataTable when only the "No records" row exists
                if ($('#paymentsTable tbody tr:first td').attr('colspan')) {
                    return;
                }

                // Destroy existing DataTable if it exists
                if ($.fn.DataTable.isDataTable('#paymentsTable')) {
                    $('#paymentsTable').DataTable().destroy();
                }
                
                // Initialize DataTable
                $('#paymentsTable').DataTable({
                    paging: false,
                    searching: false,
                    info: false,
                    ordering: true,
                    order: [], // No initial sorting
                    columnDefs: [
                        { orderable: false, targets: [6] } // Disable sort on Actions column only
                    ],
                    autoWidth: false,
                    language: {
                        emptyTable: "No transactions found"
                    }
                });
            }

            // Initialize DataTable on load
            setTimeout(function () {
                initDataTable();
            }, 100);

            // Mobile Toggle Details using DataTables Child Row API
            $(document).on('click', '.toggle-details', function(e) {
                e.preventDefault();
                let btn = $(this);
                let tr = btn.closest('tr');
                let table = $('#paymentsTable').DataTable();
                
                if (!$.fn.DataTable.isDataTable('#paymentsTable')) {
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
            // Handle Delete with SweetAlert
            $(document).on('submit', '.delete-payment-form', function(e) {
                e.preventDefault();
                let form = this;
                Swal.fire({
                    title: 'Are you sure?',
                    text: "You won't be able to revert this!",
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonColor: '#ef4444',
                    cancelButtonColor: '#94a3b8',
                    confirmButtonText: 'Yes, delete it!'
                }).then((result) => {
                    if (result.isConfirmed) {
                        form.submit();
                    }
                });
            });
        });
    </script>
@endsection
