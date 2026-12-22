@extends('layouts.admin')

@section('styles')
<link href="https://cdnjs.cloudflare.com/ajax/libs/select2/4.0.13/css/select2.min.css" rel="stylesheet" />
<style>
    /* Select2 Custom Theme Alignment */
    .select2-container {
        width: 100% !important;
    }
    .select2-container--default .select2-selection--single {
        height: 42px !important;
        border: 1px solid var(--color-drawer-divider, #E2E8F0) !important;
        border-radius: 8px !important;
        display: flex !important;
        align-items: center !important;
        padding: 0 10px !important;
        background-color: #ffffff !important;
        box-shadow: 0 1px 2px rgba(0,0,0,0.03);
    }
    .select2-container--default .select2-selection--single .select2-selection__rendered {
        color: var(--color-primary-text-light, #1E2836) !important;
        font-size: 0.88rem !important;
        line-height: 40px !important;
        padding-left: 4px !important;
    }
    .select2-container--default .select2-selection--single .select2-selection__placeholder {
        color: #94A3B8 !important;
    }
    .select2-container--default .select2-selection--single .select2-selection__arrow {
        height: 40px !important;
        right: 10px !important;
    }
    .select2-dropdown {
        border: 1px solid var(--color-drawer-divider, #E2E8F0) !important;
        border-radius: 8px !important;
        box-shadow: 0 10px 25px rgba(0,0,0,0.08) !important;
        font-size: 0.88rem !important;
        z-index: 99999 !important;
    }
    .select2-container--default .select2-search--dropdown {
        padding: 8px !important;
    }
    .select2-container--default .select2-search--dropdown .select2-search__field {
        border: 1px solid #CBD5E1 !important;
        border-radius: 6px !important;
        padding: 8px 12px !important;
        font-size: 0.85rem !important;
        outline: none !important;
    }
    .select2-container--default .select2-results__option {
        padding: 8px 14px !important;
        font-size: 0.88rem !important;
    }
    .select2-container--default .select2-results__option--highlighted[aria-selected] {
        background-color: var(--color-primary-blue, #2B9EF5) !important;
        color: #ffffff !important;
    }
</style>
@endsection

@section('content')
<style>
    .kpi-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(180px, 1fr));
        gap: 16px;
        margin-bottom: 24px;
    }
    .kpi-card {
        background: var(--color-card-bg);
        border: 1px solid var(--color-drawer-divider);
        border-radius: 12px;
        padding: 18px;
        box-shadow: 0 2px 6px rgba(0, 0, 0, 0.04);
        position: relative;
        overflow: hidden;
    }
    .kpi-card::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        width: 4px;
        height: 100%;
        background: var(--color-primary-blue, #2B9EF5);
    }
    .kpi-card.amber::before { background: #f59e0b; }
    .kpi-card.green::before { background: #10b981; }
    .kpi-card.purple::before { background: #8b5cf6; }

    .kpi-title {
        font-size: 0.75rem;
        font-weight: 600;
        text-transform: uppercase;
        letter-spacing: 0.5px;
        color: var(--color-secondary-text);
        margin-bottom: 6px;
    }
    .kpi-value {
        font-size: 1.5rem;
        font-weight: 700;
        color: var(--color-primary-text-light);
    }

    .badge-code {
        font-family: monospace;
        font-size: 1rem;
        font-weight: 700;
        padding: 6px 12px;
        background: rgba(43, 158, 245, 0.12);
        color: var(--color-primary-blue, #2B9EF5);
        border-radius: 8px;
        border: 1px dashed rgba(43, 158, 245, 0.4);
        display: inline-flex;
        align-items: center;
        gap: 8px;
    }

    .tab-btn {
        background: transparent;
        border: none;
        padding: 12px 20px;
        font-weight: 600;
        font-size: 0.95rem;
        color: var(--color-secondary-text);
        border-bottom: 3px solid transparent;
        cursor: pointer;
        transition: all 0.2s ease;
    }
    .tab-btn.active {
        color: var(--color-primary-blue, #2B9EF5);
        border-bottom-color: var(--color-primary-blue, #2B9EF5);
    }
    .tab-content {
        display: none;
    }
    .tab-content.active {
        display: block;
    }
</style>

@php
    $refLink = url('/register?ref=' . $partner->partner_code);
    $earned = $partner->total_commission_earned;
    $paid = $partner->total_commission_paid;
    $outstanding = $partner->outstanding_commission;
    $totalRev = $partner->total_revenue;
    $activeCount = $partner->businesses->whereIn('vendor_subscription_active', ['active', 'yes'])->count();
    $totalBiz = $partner->businesses->count();
@endphp

<div class="page-header">
    <div class="page-title">
        <div style="display: flex; align-items: center; gap: 12px; flex-wrap: wrap;">
            <h1>{{ $partner->user ? $partner->user->name : 'Growth Partner' }}</h1>
            <div class="badge-code">
                <i class="fa-solid fa-tag"></i> {{ $partner->partner_code }}
            </div>
            @if($partner->status === 'active')
            <span class="badge badge-success" style="background: rgba(16,185,129,0.15); color: #10b981; padding: 4px 10px; border-radius: 6px; font-weight: 600;">Active</span>
            @else
            <span class="badge badge-secondary" style="background: rgba(156,163,175,0.15); color: #9ca3af; padding: 4px 10px; border-radius: 6px; font-weight: 600;">Disabled</span>
            @endif
        </div>
        <p style="margin-top: 6px;">
            <i class="fa-regular fa-envelope"></i> {{ $partner->user ? $partner->user->email : '' }}
            @if($partner->user && $partner->user->phone)
            &nbsp;•&nbsp; <i class="fa-solid fa-phone"></i> {{ $partner->user->phone }}
            @endif
            &nbsp;•&nbsp; Partner since {{ $partner->created_at->format('M d, Y') }}
        </p>
    </div>
    <div class="page-actions" style="display: flex; gap: 8px; align-items: center; flex-wrap: wrap;">
        <a href="{{ route('admin.partners.index') }}" class="btn" style="background-color: var(--color-drawer-divider); color: var(--color-drawer-text); padding: 8px 14px; border-radius: 8px; font-size: 0.85rem; font-weight: 500;">
            <i class="fa-solid fa-arrow-left-long"></i> All Partners
        </a>
        <button type="button" class="btn" style="background-color: rgba(43, 158, 245, 0.1); color: var(--color-primary-blue, #2B9EF5); border: 1px solid rgba(43, 158, 245, 0.25); padding: 8px 14px; border-radius: 8px; font-size: 0.85rem; font-weight: 600;" onclick="copyToClipboard('{{ $refLink }}', 'Referral Link Copied!');">
            <i class="fa-regular fa-copy"></i> Copy Referral Link
        </button>
        <button type="button" class="btn" style="background-color: #10b981; color: white; padding: 8px 14px; border-radius: 8px; font-size: 0.85rem; font-weight: 600; border: none;" onclick="document.getElementById('payoutModal').style.display='flex'">
            <i class="fa-solid fa-file-invoice-dollar"></i> Record Payout
        </button>
        @if($partner->hasAgreement())
        <a href="{{ route('admin.partners.agreement.view', $partner->id) }}" target="_blank" class="btn" style="background-color: rgba(16, 185, 129, 0.12); color: #10B981; border: 1px solid rgba(16, 185, 129, 0.3); padding: 8px 14px; border-radius: 8px; font-size: 0.85rem; font-weight: 600;" title="View agreement PDF in new tab">
            <i class="fa-solid fa-file-pdf"></i> Agreement (PDF)
        </a>
        @else
        <button type="button" class="btn" style="background-color: rgba(245, 158, 11, 0.1); color: #D97706; border: 1px dashed rgba(245, 158, 11, 0.4); padding: 8px 14px; border-radius: 8px; font-size: 0.85rem; font-weight: 600;" onclick="switchTab('agreement', document.getElementById('tab-btn-agreement')); document.getElementById('tab-agreement').scrollIntoView({behavior:'smooth'});" title="Upload signed agreement for this partner">
            <i class="fa-solid fa-file-arrow-up"></i> Upload Agreement
        </button>
        @endif
        <a href="{{ route('admin.partners.edit', $partner->id) }}" class="btn btn-primary" style="padding: 8px 14px; border-radius: 8px; font-size: 0.85rem; font-weight: 600;">
            <i class="fa-solid fa-pen"></i> Edit Partner
        </a>
    </div>
</div>

@if(session('success'))
<div class="alert alert-success" style="background: rgba(16,185,129,0.15); border: 1px solid #10b981; color: #10b981; padding: 12px 16px; border-radius: 8px; margin-bottom: 20px;">
    <i class="fa-solid fa-circle-check"></i> {{ session('success') }}
</div>
@endif

@if(session('error'))
<div class="alert alert-danger" style="background: rgba(239,68,68,0.15); border: 1px solid #ef4444; color: #ef4444; padding: 12px 16px; border-radius: 8px; margin-bottom: 20px;">
    <i class="fa-solid fa-circle-xmark"></i> {{ session('error') }}
</div>
@endif

<!-- KPI Cards Grid -->
<div class="kpi-grid">
    <div class="kpi-card">
        <div class="kpi-title">Current Commission Rate</div>
        <div class="kpi-value" style="color: var(--color-primary-blue, #2B9EF5);">{{ number_format($partner->commission_percentage, 0) }}%</div>
        <div style="font-size: 0.75rem; color: var(--color-secondary-text); margin-top: 4px;">Excluding VAT</div>
    </div>
    <div class="kpi-card purple">
        <div class="kpi-title">Businesses Introduced</div>
        <div class="kpi-value">{{ $totalBiz }}</div>
        <div style="font-size: 0.75rem; color: #10b981; margin-top: 4px;">{{ $activeCount }} actively subscribed</div>
    </div>
    <div class="kpi-card green">
        <div class="kpi-title">Subscription Revenue</div>
        <div class="kpi-value">£{{ number_format($totalRev, 2) }}</div>
        <div style="font-size: 0.75rem; color: var(--color-secondary-text); margin-top: 4px;">Qualifying business revenue</div>
    </div>
    <div class="kpi-card">
        <div class="kpi-title">Total Commission Earned</div>
        <div class="kpi-value">£{{ number_format($earned, 2) }}</div>
        <div style="font-size: 0.75rem; color: var(--color-secondary-text); margin-top: 4px;">Historical snapshot totals</div>
    </div>
    <div class="kpi-card">
        <div class="kpi-title">Commission Paid</div>
        <div class="kpi-value" style="color: #10b981;">£{{ number_format($paid, 2) }}</div>
        <div style="font-size: 0.75rem; color: var(--color-secondary-text); margin-top: 4px;">Settled payouts</div>
    </div>
    <div class="kpi-card amber">
        <div class="kpi-title">Outstanding Balance</div>
        <div class="kpi-value" style="color: #f59e0b;">£{{ number_format($outstanding, 2) }}</div>
        <div style="font-size: 0.75rem; color: var(--color-secondary-text); margin-top: 4px;">Pending invoice / payment</div>
    </div>
</div>

<!-- Partner Navigation Tabs -->
<div class="card" style="padding: 0; margin-bottom: 24px;">
    <div style="display: flex; border-bottom: 1px solid var(--color-drawer-divider); padding: 0 10px;">
        <button type="button" class="tab-btn active" onclick="switchTab('businesses', this)">
            <i class="fa-solid fa-store"></i> Attributed Businesses ({{ $partner->businesses->count() }})
        </button>
        <button type="button" class="tab-btn" onclick="switchTab('commissions', this)">
            <i class="fa-solid fa-receipt"></i> Commission Audit Log ({{ $partner->commissions->count() }})
        </button>
        <button type="button" class="tab-btn" onclick="switchTab('payouts', this)">
            <i class="fa-solid fa-money-bill-transfer"></i> Payout History ({{ $partner->payouts->count() }})
        </button>
        <button type="button" class="tab-btn" id="tab-btn-agreement" onclick="switchTab('agreement', this)">
            <i class="fa-solid fa-file-contract"></i> Partner Agreement
            @if($partner->hasAgreement())
                <span class="badge" style="background: rgba(16,185,129,0.15); color: #10b981; padding: 2px 8px; border-radius: 6px; font-size: 0.75rem; margin-left: 4px; font-weight: 600;">Uploaded</span>
            @else
                <span class="badge" style="background: rgba(245,158,11,0.15); color: #f59e0b; padding: 2px 8px; border-radius: 6px; font-size: 0.75rem; margin-left: 4px; font-weight: 600;">Missing</span>
            @endif
        </button>
    </div>

    <!-- TAB 1: ATTRIBUTED BUSINESSES -->
    <div id="tab-businesses" class="tab-content active" style="padding: 20px;">
        <!-- Manual Attribution Form -->
        <div style="background: rgba(43, 158, 245, 0.04); border: 1px dashed rgba(43, 158, 245, 0.35); border-radius: 10px; padding: 16px 20px; margin-bottom: 20px;">
            <div style="font-weight: 600; font-size: 0.9rem; color: var(--color-primary-text-light); margin-bottom: 10px; display: flex; align-items: center; gap: 8px;">
                <i class="fa-solid fa-link" style="color: var(--color-primary-blue);"></i> Manually Attribute a Business to this Partner:
            </div>
            <form action="{{ route('admin.partners.reassign-business') }}" method="POST" style="display: flex; align-items: center; gap: 12px; margin: 0; width: 100%;">
                @csrf
                <input type="hidden" name="partner_id" value="{{ $partner->id }}">
                <div style="flex: 1; min-width: 0;">
                    <select name="seller_id" id="manual_seller_select" class="form-select" required style="width: 100%;">
                        <option value="">-- Search and select a Business / Seller --</option>
                        @foreach($allSellers as $s)
                        <option value="{{ $s->id }}">
                            {{ $s->dokan_store_name ?: $s->name }} ({{ $s->email }}) {{ $s->referred_by_partner_id == $partner->id ? '[Already Attributed]' : ($s->referred_by_partner_id ? '[Different Partner]' : '') }}
                        </option>
                        @endforeach
                    </select>
                </div>
                <button type="submit" class="btn btn-primary" style="height: 42px; padding: 0 20px; font-size: 0.88rem; font-weight: 600; white-space: nowrap; border-radius: 8px; display: inline-flex; align-items: center; gap: 6px; flex-shrink: 0;">
                    <i class="fa-solid fa-check"></i> Attribute Business
                </button>
            </form>
        </div>

        <div class="table-responsive">
            <table class="admin-table">
                <thead>
                    <tr>
                        <th>Store Name / Business</th>
                        <th>Owner & Contact</th>
                        <th>Joined</th>
                        <th>Subscription Plan</th>
                        <th>Subscription Status</th>
                        <th style="text-align: right; padding-right: 20px;">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($partner->businesses as $biz)
                    @php
                        $subActive = in_array($biz->vendor_subscription_active, ['active', 'yes']);
                    @endphp
                    <tr>
                        <td>
                            <strong style="color: var(--color-primary-text-light);">
                                <a href="{{ route('sellers.show', $biz->id) }}" style="color: inherit; text-decoration: none;">
                                    {{ $biz->dokan_store_name ?: $biz->name }}
                                </a>
                            </strong>
                            @if($biz->dokan_custom_account_type)
                            <div style="font-size: 0.75rem; color: var(--color-secondary-text); text-transform: capitalize;">
                                {{ $biz->dokan_custom_account_type }}
                            </div>
                            @endif
                        </td>
                        <td>
                            <div>{{ $biz->name }}</div>
                            <div style="font-size: 0.8rem; color: var(--color-secondary-text);">{{ $biz->email }}</div>
                        </td>
                        <td>
                            {{ $biz->created_at->format('M d, Y') }}
                        </td>
                        <td>
                            {{ $biz->vendor_subscription_plan ?: 'None' }}
                        </td>
                        <td>
                            @if($subActive)
                            <span class="badge badge-success" style="background: rgba(16,185,129,0.15); color: #10b981; padding: 4px 8px; border-radius: 6px; font-size: 0.75rem;">Active</span>
                            @elseif($biz->vendor_subscription_active === 'cancelled')
                            <span class="badge badge-warning" style="background: rgba(245,158,11,0.15); color: #f59e0b; padding: 4px 8px; border-radius: 6px; font-size: 0.75rem;">Cancelled</span>
                            @else
                            <span class="badge badge-secondary" style="background: rgba(156,163,175,0.15); color: #9ca3af; padding: 4px 8px; border-radius: 6px; font-size: 0.75rem;">Inactive / Pending</span>
                            @endif
                        </td>
                        <td style="text-align: right; padding-right: 20px; white-space: nowrap;">
                            <div style="display: inline-flex; align-items: center; justify-content: flex-end; gap: 8px;">
                                <a href="{{ route('sellers.show', $biz->id) }}" class="btn"
                                    style="padding: 0 12px; height: 32px; font-size: 0.8rem; font-weight: 500; display: inline-flex; align-items: center; gap: 6px; background-color: rgba(43, 158, 245, 0.1); color: var(--color-primary-blue, #2B9EF5); border-radius: 6px;"
                                    title="View Seller Profile">
                                    <i class="fa-solid fa-eye"></i> View Seller
                                </a>
                                <form action="{{ route('admin.partners.reassign-business') }}" method="POST" class="ajax-action-form" style="display: inline-flex; margin: 0;">
                                    @csrf
                                    <input type="hidden" name="seller_id" value="{{ $biz->id }}">
                                    <input type="hidden" name="partner_id" value="">
                                    <button type="button" class="btn ajax-action-btn" data-action="Remove Attribution" data-color="#ef4444"
                                        style="width: 32px; height: 32px; padding: 0; display: inline-flex; align-items: center; justify-content: center; background-color: rgba(239, 68, 68, 0.1); color: #ef4444; border: 1px solid rgba(239, 68, 68, 0.2); border-radius: 6px; cursor: pointer;"
                                        title="Remove Attribution">
                                        <i class="fa-solid fa-unlink"></i>
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="6" style="text-align: center; padding: 30px; color: var(--color-secondary-text);">
                            No businesses attributed to this partner yet. Share their referral link or attribute a business above.
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <!-- TAB 2: COMMISSION AUDIT LOG -->
    <div id="tab-commissions" class="tab-content" style="padding: 20px;">
        <div class="table-responsive">
            <table class="admin-table">
                <thead>
                    <tr>
                        <th>Date</th>
                        <th>Order #</th>
                        <th>Business</th>
                        <th>Subscription Revenue (ex-VAT)</th>
                        <th>Snapshot %</th>
                        <th>Commission Earned</th>
                        <th>Status</th>
                        <th>Payout Details</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($partner->commissions->sortByDesc('created_at') as $comm)
                    <tr>
                        <td>{{ $comm->created_at->format('M d, Y H:i') }}</td>
                        <td>
                            <strong>#{{ $comm->order_id }}</strong>
                        </td>
                        <td>
                            {{ $comm->business ? ($comm->business->dokan_store_name ?: $comm->business->name) : 'User #' . $comm->business_user_id }}
                        </td>
                        <td>
                            £{{ number_format($comm->subscription_amount_ex_vat, 2) }}
                        </td>
                        <td>
                            <span class="badge" style="background: rgba(43, 158, 245, 0.1); color: var(--color-primary-blue, #2B9EF5); font-weight: 700; padding: 3px 8px; border-radius: 4px;">
                                {{ number_format($comm->commission_percentage, 0) }}%
                            </span>
                        </td>
                        <td>
                            <strong style="color: var(--color-primary-blue, #2B9EF5); font-size: 1rem;">
                                £{{ number_format($comm->commission_amount, 2) }}
                            </strong>
                        </td>
                        <td>
                            @if($comm->status === 'paid')
                            <span class="badge badge-success" style="background: rgba(16,185,129,0.15); color: #10b981; padding: 4px 8px; border-radius: 6px; font-size: 0.75rem;">Paid</span>
                            @else
                            <span class="badge badge-warning" style="background: rgba(245,158,11,0.15); color: #f59e0b; padding: 4px 8px; border-radius: 6px; font-size: 0.75rem;">Pending</span>
                            @endif
                        </td>
                        <td>
                            @if($comm->status === 'paid' && $comm->paid_at)
                            <div style="font-size: 0.8rem; color: #10b981;">
                                <i class="fa-solid fa-check"></i> Paid {{ $comm->paid_at->format('M d, Y') }}
                            </div>
                            @if($comm->payout)
                            <div style="font-size: 0.75rem; color: var(--color-secondary-text);">Ref: {{ $comm->payout->invoice_reference ?: 'N/A' }}</div>
                            @endif
                            @else
                            <span style="color: var(--color-secondary-text); font-size: 0.8rem;">Unsettled</span>
                            @endif
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="8" style="text-align: center; padding: 30px; color: var(--color-secondary-text);">
                            No commissionable subscription transactions recorded yet for this partner.
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <!-- TAB 3: PAYOUT HISTORY -->
    <div id="tab-payouts" class="tab-content" style="padding: 20px;">
        <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 16px;">
            <div style="font-weight: 600; font-size: 0.95rem; color: var(--color-primary-text-light);">
                Settled Payouts & Invoices
            </div>
            <button type="button" class="btn" style="background-color: #10b981; color: white; border: none; padding: 6px 14px; border-radius: 6px; font-size: 0.85rem; font-weight: 500;" onclick="document.getElementById('payoutModal').style.display='flex'">
                <i class="fa-solid fa-plus"></i> Record New Payout
            </button>
        </div>

        <div class="table-responsive">
            <table class="admin-table">
                <thead>
                    <tr>
                        <th>Date Paid</th>
                        <th>Amount</th>
                        <th>Invoice Reference</th>
                        <th>Processed By Admin</th>
                        <th>Notes</th>
                        <th style="text-align: right;">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($partner->payouts->sortByDesc('paid_at') as $payout)
                    <tr>
                        <td>
                            <strong>{{ $payout->paid_at->format('M d, Y') }}</strong>
                        </td>
                        <td>
                            <strong style="color: #10b981; font-size: 1rem;">£{{ number_format($payout->amount, 2) }}</strong>
                        </td>
                        <td>
                            <span style="font-family: monospace; font-weight: 600;">{{ $payout->invoice_reference ?: 'N/A' }}</span>
                        </td>
                        <td>
                            {{ $payout->admin ? $payout->admin->name : 'Admin' }}
                        </td>
                        <td>
                            {{ $payout->notes ?: '-' }}
                        </td>
                        <td style="text-align: right;">
                            <form action="{{ route('admin.partners.payout.delete', $payout->id) }}" method="POST" class="ajax-action-form" style="display:inline-block;">
                                @csrf
                                @method('DELETE')
                                <button type="button" class="btn ajax-action-btn" data-action="Delete" data-color="#ef4444" style="padding: 4px 8px; font-size: 0.8rem; background-color: rgba(239, 68, 68, 0.1); color: #ef4444; border: 1px solid rgba(239, 68, 68, 0.2); border-radius: 6px; cursor: pointer;" title="Delete Payout">
                                    <i class="fa-solid fa-trash"></i>
                                </button>
                            </form>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="6" style="text-align: center; padding: 30px; color: var(--color-secondary-text);">
                            No payout settlements recorded yet for this partner.
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <!-- TAB 4: PARTNER AGREEMENT -->
    <div id="tab-agreement" class="tab-content" style="padding: 24px;">
        <div style="display: flex; justify-content: space-between; align-items: flex-start; gap: 20px; flex-wrap: wrap; margin-bottom: 24px;">
            <div>
                <h3 style="font-size: 1.15rem; font-weight: 700; color: var(--color-primary-text-light); margin: 0 0 6px 0;">
                    <i class="fa-solid fa-file-contract" style="color: var(--color-primary-blue, #2B9EF5); margin-right: 6px;"></i> Growth Partner Signed Agreement
                </h3>
                <p style="font-size: 0.88rem; color: var(--color-secondary-text); margin: 0;">
                    Upload and manage the signed commercial partnership agreement for <strong>{{ $partner->user ? $partner->user->name : $partner->partner_code }}</strong>. The partner will be able to review and download this file directly from their dashboard.
                </p>
            </div>
            @if($partner->hasAgreement())
            <div style="display: flex; gap: 10px; align-items: center; flex-wrap: wrap;">
                <a href="{{ route('admin.partners.agreement.view', $partner->id) }}" target="_blank" class="btn" style="background: rgba(43, 158, 245, 0.1); color: var(--color-primary-blue, #2B9EF5); border: 1px solid rgba(43, 158, 245, 0.3); padding: 8px 14px; border-radius: 8px; font-size: 0.85rem; font-weight: 600;">
                    <i class="fa-solid fa-arrow-up-right-from-square"></i> View PDF
                </a>
                <a href="{{ route('admin.partners.agreement.download', $partner->id) }}" class="btn" style="background: #10b981; color: white; padding: 8px 14px; border-radius: 8px; font-size: 0.85rem; font-weight: 600;">
                    <i class="fa-solid fa-download"></i> Download
                </a>
                <form action="{{ route('admin.partners.agreement.delete', $partner->id) }}" method="POST" style="display: inline-block;" onsubmit="return confirm('Are you sure you want to permanently delete this agreement PDF? The partner will no longer be able to access it.');">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn" style="background: rgba(239, 68, 68, 0.1); color: #ef4444; border: 1px solid rgba(239, 68, 68, 0.25); padding: 8px 14px; border-radius: 8px; font-size: 0.85rem; font-weight: 600;">
                        <i class="fa-solid fa-trash"></i> Delete
                    </button>
                </form>
            </div>
            @endif
        </div>

        @if($partner->hasAgreement())
        <!-- Current Agreement Summary Box -->
        <div style="background: #F8FAFC; border: 1px solid var(--color-drawer-divider); border-radius: 10px; padding: 20px; margin-bottom: 24px; display: flex; align-items: center; justify-content: space-between; gap: 20px; flex-wrap: wrap;">
            <div style="display: flex; align-items: center; gap: 16px;">
                <div style="width: 50px; height: 50px; background: rgba(239, 68, 68, 0.12); color: #EF4444; border-radius: 10px; display: flex; align-items: center; justify-content: center; font-size: 1.6rem; flex-shrink: 0;">
                    <i class="fa-solid fa-file-pdf"></i>
                </div>
                <div>
                    <div style="font-weight: 700; font-size: 0.98rem; color: var(--color-primary-text-light);">
                        {{ $partner->agreement_original_name }}
                    </div>
                    <div style="font-size: 0.82rem; color: var(--color-secondary-text); margin-top: 4px;">
                        <span><i class="fa-regular fa-clock"></i> Uploaded: {{ $partner->agreement_uploaded_at ? $partner->agreement_uploaded_at->format('M d, Y H:i') : '-' }}</span>
                        &bull;
                        <span><i class="fa-solid fa-hard-drive"></i> Size: {{ $partner->formatted_agreement_size }}</span>
                        &bull;
                        <span style="color: #10B981; font-weight: 600;"><i class="fa-solid fa-check"></i> Live on Partner Portal</span>
                    </div>
                </div>
            </div>
            <div>
                <button type="button" class="btn btn-secondary" onclick="document.getElementById('replaceAgreementSection').style.display = document.getElementById('replaceAgreementSection').style.display === 'none' ? 'block' : 'none';" style="font-size: 0.85rem; padding: 8px 14px;">
                    <i class="fa-solid fa-arrows-rotate"></i> Upload New Version
                </button>
            </div>
        </div>

        <!-- Replace Agreement Form (Collapsible) -->
        <div id="replaceAgreementSection" style="display: none; background: #ffffff; border: 1px dashed var(--color-primary-blue, #2B9EF5); border-radius: 10px; padding: 20px; margin-bottom: 24px;">
            <h4 style="font-size: 0.95rem; font-weight: 700; margin-bottom: 12px; color: var(--color-primary-text-light);">
                <i class="fa-solid fa-cloud-arrow-up" style="color: var(--color-primary-blue, #2B9EF5); margin-right: 6px;"></i> Replace with New Signed Agreement PDF:
            </h4>
            <form action="{{ route('admin.partners.agreement.upload', $partner->id) }}" method="POST" enctype="multipart/form-data">
                @csrf
                <div style="display: flex; gap: 12px; align-items: center; flex-wrap: wrap;">
                    <input type="file" name="agreement_file" accept=".pdf,application/pdf" required class="form-input" style="flex: 1; min-width: 250px; padding: 8px;">
                    <button type="submit" class="btn btn-primary" style="padding: 9px 18px; font-size: 0.85rem; font-weight: 600;">
                        <i class="fa-solid fa-upload"></i> Upload & Replace PDF
                    </button>
                </div>
                <small style="display: block; margin-top: 6px; color: var(--color-secondary-text);">Accepted format: PDF only (.pdf). Maximum file size: 25MB. Uploading will overwrite the current file.</small>
            </form>
        </div>

        <!-- Inline PDF Preview for Admin -->
        <div style="border: 1px solid var(--color-drawer-divider); border-radius: 10px; overflow: hidden; background: #525659;">
            <div style="background: #323639; padding: 10px 16px; color: #ffffff; display: flex; justify-content: space-between; align-items: center; font-size: 0.85rem;">
                <div style="display: flex; align-items: center; gap: 8px;">
                    <i class="fa-solid fa-file-pdf" style="color: #F87171;"></i>
                    <span style="font-weight: 600;">{{ $partner->agreement_original_name }}</span>
                </div>
                <div>
                    <a href="{{ route('admin.partners.agreement.view', $partner->id) }}" target="_blank" style="color: #93C5FD; text-decoration: none; font-size: 0.82rem; margin-right: 12px;">
                        <i class="fa-solid fa-arrow-up-right-from-square"></i> Open in New Window
                    </a>
                </div>
            </div>
            <iframe src="{{ route('admin.partners.agreement.view', $partner->id) }}#toolbar=1" style="width: 100%; height: 600px; border: none; display: block;" loading="lazy"></iframe>
        </div>

        @else
        <!-- Upload Form for First Agreement -->
        <div style="background: #F8FAFC; border: 2px dashed #CBD5E1; border-radius: 12px; padding: 36px 24px; text-align: center; max-width: 700px; margin: 0 auto;">
            <div style="width: 64px; height: 64px; margin: 0 auto 16px; background: rgba(43, 158, 245, 0.1); color: var(--color-primary-blue, #2B9EF5); border-radius: 50%; display: flex; align-items: center; justify-content: center; font-size: 1.8rem;">
                <i class="fa-solid fa-cloud-arrow-up"></i>
            </div>
            <h4 style="font-size: 1.15rem; font-weight: 700; color: var(--color-primary-text-light); margin-bottom: 6px;">
                No Signed Agreement Uploaded Yet
            </h4>
            <p style="color: var(--color-secondary-text); font-size: 0.88rem; max-width: 500px; margin: 0 auto 20px;">
                Upload the finalized, executed partnership PDF agreement for this Growth Partner. The partner will instantly gain access to view and download it from their dashboard.
            </p>

            <form action="{{ route('admin.partners.agreement.upload', $partner->id) }}" method="POST" enctype="multipart/form-data" style="max-width: 520px; margin: 0 auto;">
                @csrf
                <div style="margin-bottom: 16px; text-align: left;">
                    <label style="display: block; font-weight: 600; font-size: 0.85rem; margin-bottom: 6px;">Select Signed Agreement (PDF) *</label>
                    <input type="file" name="agreement_file" accept=".pdf,application/pdf" required class="form-input" style="width: 100%; padding: 10px; background: #ffffff;">
                    <small style="display: block; margin-top: 6px; color: var(--color-secondary-text);">Supported format: PDF only (.pdf). Maximum file size: 25MB.</small>
                </div>
                <button type="submit" class="btn btn-primary" style="padding: 10px 24px; font-size: 0.9rem; font-weight: 600;">
                    <i class="fa-solid fa-upload"></i> Upload Signed Agreement
                </button>
            </form>
        </div>
        @endif
    </div>
</div>

<!-- RECORD PAYOUT MODAL -->
<div id="payoutModal" style="display: none; position: fixed; top: 0; left: 0; width: 100%; height: 100%; background: rgba(0,0,0,0.6); z-index: 9999; align-items: center; justify-content: center;">
    <div class="card" style="width: 100%; max-width: 520px; padding: 24px; position: relative;">
        <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 16px;">
            <h3 style="font-size: 1.15rem; font-weight: 700; color: var(--color-primary-text-light); margin: 0;">
                <i class="fa-solid fa-money-check-dollar" style="color: #10b981; margin-right: 6px;"></i> Record Partner Payout
            </h3>
            <button type="button" style="background: transparent; border: none; font-size: 1.2rem; cursor: pointer; color: var(--color-secondary-text);" onclick="document.getElementById('payoutModal').style.display='none'">
                <i class="fa-solid fa-xmark"></i>
            </button>
        </div>

        <p style="font-size: 0.85rem; color: var(--color-secondary-text); margin-bottom: 18px;">
            Mark commission as paid following partner invoice settlement (30-day payment terms). This will reduce the outstanding balance and update commission records.
        </p>

        <form action="{{ route('admin.partners.payout', $partner->id) }}" method="POST" class="ajax-form">
            @csrf

            <div class="form-group" style="margin-bottom: 14px;">
                <label style="display: block; font-weight: 600; margin-bottom: 6px;">Payout Amount (£) *</label>
                <input type="number" step="0.01" min="0.01" name="amount" class="form-input" value="{{ $outstanding > 0 ? $outstanding : '' }}" required style="width: 100%; font-size: 1.1rem; font-weight: 700;">
                <small style="color: var(--color-secondary-text); display: block; margin-top: 4px;">
                    Current Outstanding Balance: <strong>£{{ number_format($outstanding, 2) }}</strong>
                </small>
            </div>

            <div class="form-group" style="margin-bottom: 14px;">
                <label style="display: block; font-weight: 600; margin-bottom: 6px;">Partner Invoice / Receipt Reference</label>
                <input type="text" name="invoice_reference" class="form-input" placeholder="e.g. INV-2026-0045" style="width: 100%;">
            </div>

            <div class="form-group" style="margin-bottom: 14px;">
                <label style="display: block; font-weight: 600; margin-bottom: 6px;">Payment Date *</label>
                <input type="date" name="paid_at" class="form-input" value="{{ date('Y-m-d') }}" required style="width: 100%;">
            </div>

            <div class="form-group" style="margin-bottom: 20px;">
                <label style="display: block; font-weight: 600; margin-bottom: 6px;">Admin Notes (Optional)</label>
                <textarea name="notes" class="form-input" rows="2" placeholder="Bank transfer reference, notes, etc." style="width: 100%;"></textarea>
            </div>

            <div style="display: flex; gap: 10px; justify-content: flex-end;">
                <button type="button" class="btn" style="background-color: var(--color-drawer-divider); color: var(--color-drawer-text); padding: 8px 16px; border-radius: 8px; font-size: 0.85rem;" onclick="document.getElementById('payoutModal').style.display='none'">Cancel</button>
                <button type="submit" class="btn" style="background: #10b981; color: white; border: none; padding: 8px 18px; border-radius: 8px; font-size: 0.85rem; font-weight: 600;">
                    <i class="fa-solid fa-check"></i> Confirm Payout
                </button>
            </div>
        </form>
    </div>
</div>

@endsection

@section('scripts')
<script src="https://cdnjs.cloudflare.com/ajax/libs/select2/4.0.13/js/select2.min.js"></script>
<script src="{{ public_asset('js/admin-ajax-form.js') }}"></script>
<script>
    $(document).ready(function() {
        if ($('#manual_seller_select').length) {
            $('#manual_seller_select').select2({
                placeholder: "-- Search and select a Business / Seller --",
                allowClear: true,
                width: '100%'
            });
        }
    });

    function switchTab(tabName, btn) {
        document.querySelectorAll('.tab-content').forEach(function(el) {
            el.classList.remove('active');
        });
        document.querySelectorAll('.tab-btn').forEach(function(el) {
            el.classList.remove('active');
        });

        const target = document.getElementById('tab-' + tabName);
        if (target) {
            target.classList.add('active');
        }
        if (btn) {
            btn.classList.add('active');
        }
    }

    // Auto-switch tab if url has agreement hash or tab parameter
    $(document).ready(function() {
        const urlParams = new URLSearchParams(window.location.search);
        if (window.location.hash === '#agreement' || urlParams.get('tab') === 'agreement' || urlParams.has('agreement')) {
            const agreementBtn = document.getElementById('tab-btn-agreement');
            if (agreementBtn) {
                switchTab('agreement', agreementBtn);
            }
        }
    });
</script>
@endsection
