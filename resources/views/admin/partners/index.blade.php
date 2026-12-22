@extends('layouts.admin')

@section('content')
<style>
    .kpi-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
        gap: 16px;
        margin-bottom: 24px;
    }
    .kpi-card {
        background: var(--color-card-bg);
        border: 1px solid var(--color-drawer-divider);
        border-radius: 12px;
        padding: 20px;
        box-shadow: 0 2px 6px rgba(0, 0, 0, 0.04);
        display: flex;
        flex-direction: column;
        justify-content: space-between;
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
        font-size: 0.8rem;
        font-weight: 600;
        text-transform: uppercase;
        letter-spacing: 0.5px;
        color: var(--color-secondary-text);
        margin-bottom: 8px;
    }
    .kpi-value {
        font-size: 1.6rem;
        font-weight: 700;
        color: var(--color-primary-text-light);
    }
    .kpi-sub {
        font-size: 0.75rem;
        color: var(--color-secondary-text);
        margin-top: 6px;
    }
    .badge-code {
        font-family: monospace;
        font-size: 0.9rem;
        font-weight: 700;
        padding: 4px 10px;
        background: rgba(43, 158, 245, 0.12);
        color: var(--color-primary-blue, #2B9EF5);
        border-radius: 6px;
        border: 1px dashed rgba(43, 158, 245, 0.3);
        display: inline-flex;
        align-items: center;
        gap: 6px;
    }
    .badge-rate {
        font-weight: 700;
        padding: 4px 8px;
        border-radius: 6px;
        background: rgba(16, 185, 129, 0.12);
        color: #10b981;
    }
</style>

<div class="page-header">
    <div class="page-title">
        <h1>Growth Partner Management</h1>
        <p>Manage Growth Partners, commission percentages, referred businesses, and commission payout settlements.</p>
    </div>
    <div class="page-actions">
        <a href="{{ route('admin.partners.create') }}" class="btn btn-primary">
            <i class="fa-solid fa-plus"></i> Add New Partner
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

<!-- Summary KPIs -->
<div class="kpi-grid">
    <div class="kpi-card">
        <div class="kpi-title">Total Growth Partners</div>
        <div class="kpi-value">{{ $totalPartners }}</div>
        <div class="kpi-sub">{{ $totalActivePartners }} active partners</div>
    </div>
    <div class="kpi-card purple">
        <div class="kpi-title">Referred Businesses</div>
        <div class="kpi-value">{{ $totalReferredSellers }}</div>
        <div class="kpi-sub">Attributed to partners</div>
    </div>
    <div class="kpi-card green">
        <div class="kpi-title">Revenue Generated (ex-VAT)</div>
        <div class="kpi-value">£{{ number_format($totalRevenueGenerated, 2) }}</div>
        <div class="kpi-sub">Qualifying subscriptions</div>
    </div>
    <div class="kpi-card">
        <div class="kpi-title">Commission Earned</div>
        <div class="kpi-value">£{{ number_format($totalCommissionEarned, 2) }}</div>
        <div class="kpi-sub">Paid: £{{ number_format($totalCommissionPaid, 2) }}</div>
    </div>
    <div class="kpi-card amber">
        <div class="kpi-title">Outstanding Commission</div>
        <div class="kpi-value" style="color: #f59e0b;">£{{ number_format($totalOutstanding, 2) }}</div>
        <div class="kpi-sub">To be invoiced/paid</div>
    </div>
</div>

<!-- Main Table Card -->
<div class="card" style="padding: 0;">
    <div style="display:flex;align-items:center;justify-content:space-between;padding:16px 20px;border-bottom:1px solid var(--color-drawer-divider);flex-wrap:wrap;gap:12px;">
        <div style="font-weight:600;color:var(--color-primary-text-light);font-size:1rem;">
            All Growth Partners ({{ $partners->total() }})
        </div>

        <form action="{{ route('admin.partners.index') }}" method="GET" style="display:flex;align-items:center;gap:10px;flex-wrap:nowrap;margin:0;">
            <select name="status" class="form-select" style="width:auto;min-width:140px;height:38px;padding:4px 10px;font-size:0.85rem;border-radius:6px;" onchange="this.form.submit()">
                <option value="">Status: All</option>
                <option value="active" {{ request('status') === 'active' ? 'selected' : '' }}>Active</option>
                <option value="disabled" {{ request('status') === 'disabled' ? 'selected' : '' }}>Disabled</option>
            </select>

            <div style="position:relative;width:220px;">
                <i class="fa-solid fa-magnifying-glass" style="position:absolute;left:12px;top:50%;transform:translateY(-50%);color:var(--color-secondary-text);"></i>
                <input type="text" name="search" value="{{ request('search') }}" placeholder="Search partner or code..." class="form-input" style="padding-left:36px;width:100%;height:38px;font-size:0.85rem;">
            </div>

            @if(request('search') || request('status'))
            <a href="{{ route('admin.partners.index') }}" class="btn btn-secondary" style="height:38px;line-height:24px;padding:6px 12px;font-size:0.85rem;">
                Clear
            </a>
            @endif
        </form>
    </div>

    <div class="table-responsive">
        <table class="admin-table">
            <thead>
                <tr>
                    <th>Partner ID / Code</th>
                    <th>Partner Name & Contact</th>
                    <th>Commission Rate</th>
                    <th>Businesses</th>
                    <th>Revenue Generated</th>
                    <th>Earned</th>
                    <th>Paid</th>
                    <th>Outstanding</th>
                    <th>Status</th>
                    <th style="text-align: right;">Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($partners as $partner)
                @php
                    $bizCount = $partner->businesses->count();
                    $activeBizCount = $partner->businesses->whereIn('vendor_subscription_active', ['active', 'yes'])->count();
                    $earned = $partner->total_commission_earned;
                    $paid = $partner->total_commission_paid;
                    $outstanding = $partner->outstanding_commission;
                    $refLink = url('/register?ref=' . $partner->partner_code);
                @endphp
                <tr>
                    <td>
                        <div class="badge-code">
                            {{ $partner->partner_code }}
                        </div>
                        <div style="margin-top: 4px;">
                            <button type="button" class="btn btn-sm btn-secondary" style="padding: 2px 8px; font-size: 0.72rem;" onclick="copyToClipboard('{{ $refLink }}', 'Referral Link Copied!');">
                                <i class="fa-regular fa-copy"></i> Copy Link
                            </button>
                        </div>
                    </td>
                    <td>
                        <div style="font-weight: 600; color: var(--color-primary-text-light); display: flex; align-items: center; gap: 6px; flex-wrap: wrap;">
                            <a href="{{ route('admin.partners.show', $partner->id) }}" style="color: inherit; text-decoration: none;">
                                {{ $partner->user ? $partner->user->name : 'N/A' }}
                            </a>
                            @if($partner->hasAgreement())
                            <a href="{{ route('admin.partners.agreement.view', $partner->id) }}" target="_blank" title="Signed Agreement on File ({{ $partner->agreement_original_name }})" style="color: #10B981; font-size: 0.75rem; background: rgba(16,185,129,0.1); padding: 1px 6px; border-radius: 4px; text-decoration: none;">
                                <i class="fa-solid fa-file-pdf"></i> Agreement
                            </a>
                            @endif
                        </div>
                        <div style="font-size: 0.8rem; color: var(--color-secondary-text);">
                            <i class="fa-regular fa-envelope"></i> {{ $partner->user ? $partner->user->email : 'N/A' }}
                        </div>
                        @if($partner->user && $partner->user->phone)
                        <div style="font-size: 0.8rem; color: var(--color-secondary-text);">
                            <i class="fa-solid fa-phone"></i> {{ $partner->user->phone }}
                        </div>
                        @endif
                    </td>
                    <td>
                        <span class="badge-rate">{{ number_format($partner->commission_percentage, 0) }}%</span>
                    </td>
                    <td>
                        <div style="font-weight: 600;">{{ $bizCount }} total</div>
                        <div style="font-size: 0.78rem; color: #10b981;">{{ $activeBizCount }} active paid</div>
                    </td>
                    <td>
                        <strong>£{{ number_format($partner->total_revenue, 2) }}</strong>
                    </td>
                    <td>
                        <strong style="color: var(--color-primary-blue, #2B9EF5);">£{{ number_format($earned, 2) }}</strong>
                    </td>
                    <td>
                        <span style="color: #10b981;">£{{ number_format($paid, 2) }}</span>
                    </td>
                    <td>
                        <strong style="color: {{ $outstanding > 0 ? '#f59e0b' : 'var(--color-secondary-text)' }};">
                            £{{ number_format($outstanding, 2) }}
                        </strong>
                    </td>
                    <td>
                        @if($partner->status === 'active')
                        <span class="badge badge-success" style="background: rgba(16,185,129,0.15); color: #10b981; padding: 4px 8px; border-radius: 6px; font-size: 0.75rem;">Active</span>
                        @else
                        <span class="badge badge-secondary" style="background: rgba(156,163,175,0.15); color: #9ca3af; padding: 4px 8px; border-radius: 6px; font-size: 0.75rem;">Disabled</span>
                        @endif
                    </td>
                    <td style="text-align: right; white-space: nowrap;">
                        <a href="{{ route('admin.partners.show', $partner->id) }}" class="btn btn-sm btn-primary" title="View Partner Detail & Stats" style="padding: 6px 12px;">
                            <i class="fa-solid fa-chart-line"></i> Manage
                        </a>
                        <a href="{{ route('admin.partners.edit', $partner->id) }}" class="btn btn-sm btn-secondary" title="Edit Partner" style="padding: 6px 10px;">
                            <i class="fa-solid fa-pen"></i>
                        </a>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="10" style="text-align: center; padding: 40px; color: var(--color-secondary-text);">
                        <i class="fa-solid fa-handshake" style="font-size: 2.5rem; margin-bottom: 12px; opacity: 0.5;"></i>
                        <p>No Growth Partners found matching your criteria.</p>
                        <a href="{{ route('admin.partners.create') }}" class="btn btn-primary" style="margin-top: 10px;">
                            <i class="fa-solid fa-plus"></i> Create First Partner
                        </a>
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    @if($partners->hasPages())
    <div style="padding: 16px 20px; border-top: 1px solid var(--color-drawer-divider);">
        {{ $partners->links() }}
    </div>
    @endif
</div>
@endsection

@section('scripts')
<script src="{{ public_asset('js/admin-ajax-form.js') }}"></script>
@endsection
