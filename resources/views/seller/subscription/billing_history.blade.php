@extends('layouts.app')

@section('content')
<div class="page-header d-flex justify-content-between align-items-center mb-4">
    <div class="page-title">
        <h1>Billing History</h1>
        <p>View your past subscription invoices and payments.</p>
    </div>
</div>

<div class="card" style="padding: 0;">
    <div style="padding: 18px 20px; border-bottom: 1px solid var(--color-drawer-divider); font-weight: 600; font-size: 1.1rem; color: var(--color-primary-text-light);">
        <i class="fa-solid fa-receipt" style="margin-right: 8px; color: var(--color-primary-blue);"></i> Subscription Billing History
    </div>
    <div style="overflow-x: auto;">
        <table class="admin-table" style="margin: 0;">
            <thead>
                <tr>
                    <th style="padding: 12px 20px;">Order ID</th>
                    <th>Plan</th>
                    <th>Amount</th>
                    <th>Date</th>
                    <th>Status</th>
                    <th style="text-align: right; padding-right: 20px;">Invoice</th>
                </tr>
            </thead>
            <tbody>
                @forelse($orders as $order)
                    @php
                        $sym = match(strtolower($order->currency ?? 'gbp')) {
                            'inr' => '₹',
                            'usd' => '$',
                            'eur' => '€',
                            default => '£',
                        };
                    @endphp
                    <tr>
                        <td style="padding: 14px 20px; color: var(--color-secondary-text); font-weight: 600;">#ORD-{{ $order->id }}</td>
                        <td>{{ $user->vendor_subscription_plan ?: 'Annual Plan' }}</td>
                        <td><strong>{{ $sym }}{{ number_format($order->total, 2) }}</strong></td>
                        <td style="font-size: 0.85rem; color: var(--color-secondary-text);">{{ $order->created_at->format('Y-m-d h:i A') }}</td>
                        <td>
                            @if($order->status === 'completed' || $order->status === 'processing')
                                <span class="status-badge success" style="font-size: 0.75rem; padding: 3px 10px;">Paid</span>
                            @else
                                <span class="status-badge warning" style="font-size: 0.75rem; padding: 3px 10px;">{{ ucfirst($order->status) }}</span>
                            @endif
                        </td>
                        <td style="text-align: right; padding-right: 20px;">
                            <a href="{{ route('invoice.show', $order->id) }}" class="btn" style="padding: 6px 12px; font-size: 0.8rem; background-color: rgba(43, 158, 245, 0.1); color: var(--color-primary-blue); font-weight: 600; display: inline-flex; align-items: center; gap: 6px; text-decoration: none;">
                                <i class="fa-solid fa-eye"></i> View
                            </a>
                            <a href="{{ route('invoice.show', $order->id) }}?download=1" class="btn" style="padding: 6px 12px; font-size: 0.8rem; background-color: rgba(16, 185, 129, 0.1); color: var(--color-success); font-weight: 600; display: inline-flex; align-items: center; gap: 6px; margin-left: 6px; text-decoration: none;">
                                <i class="fa-solid fa-download"></i> Download
                            </a>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" style="text-align: center; padding: 30px; color: var(--color-secondary-text);">
                            No billing history found.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
