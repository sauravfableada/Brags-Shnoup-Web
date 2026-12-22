@extends('layouts.app')
<style>.page-header {
    align-items: center !important;
}</style>
@section('content')
@php
    $isAdmin = auth()->user()->role === 'administrator';
    
    // 1. Filter items based on role (Seller see only their own)
    $filteredItems = $order->items;
    if (!$isAdmin) {
        $filteredItems = $order->items->filter(function ($item) {
            $video = \App\Models\Video::find($item->product_id);
            if (!$video) {
                $video = \App\Models\Video::whereJsonContains('product_ids', $item->product_id)->first();
            }
            return $video && intval($video->seller_id) === intval(auth()->id());
        });
    }

    $totalAmount = floatval($order->total);
    $sym = match (strtolower($order->currency ?? 'gbp')) {
        'inr' => '₹',
        'usd' => '$',
        'eur' => '€',
        default => '£',
    };

    $totalSubTotal = 0.00;
    $totalDiscount = 0.00;
    $totalTaxAmount = 0.00;
    $itemsList = [];

    $vatRateSetting = \App\Models\Setting::get('vat_rate', '20');
    $vatTypeSetting = \App\Models\Setting::get('vat_type', 'percentage');
    $vatRate = floatval($vatRateSetting);
    $vatType = strtolower($vatTypeSetting);

    if ($order->type === 'subscription') {
        foreach ($filteredItems as $item) {
            $package = \App\Models\SubscriptionPackage::find($item->product_id);
            $productName = $package ? $package->name : 'Subscription Package #' . $item->product_id;
            $sku = 'SUB-PACK-' . $item->product_id;
            $qty = intval($item->quantity ?: 1);

            $itemTax = 0.00;
            if ($package) {
                $itemTax = floatval($package->tax_amount ?: 0.00) * $qty;
                $unitPriceExcl = floatval($package->price_excl_tax ?: $package->price);
            } else {
                $unitPriceExcl = floatval($item->price);
            }

            $itemTotal = ($unitPriceExcl * $qty) + $itemTax;
            $totalTaxAmount += $itemTax;
            $totalSubTotal += ($unitPriceExcl * $qty);

            $itemsList[] = [
                'item' => $item,
                'name' => $productName,
                'sku' => $sku,
                'qty' => $qty,
                'unit_price_excl' => $unitPriceExcl,
                'discount' => 0.00,
                'tax' => $itemTax,
                'total' => $itemTotal,
                'coupon_code' => null
            ];
        }
    } else {
        // Checkout Order
        $globalCouponCode = $order->coupon_code;
        $globalCoupons = array_filter(array_map('trim', explode(',', $globalCouponCode ?: '')));
        $rawSubtotal = 0.00;
        $resolvedItems = [];

        foreach ($filteredItems as $item) {
            $video = \App\Models\Video::find($item->product_id);
            if (!$video) {
                $video = \App\Models\Video::whereJsonContains('product_ids', $item->product_id)->first();
            }

            $priceVal = floatval($item->price);
            $qty = intval($item->quantity ?: 1);
            $itemSubtotal = $priceVal * $qty;
            $rawSubtotal += $itemSubtotal;

            $resolvedItems[] = [
                'item' => $item,
                'video' => $video,
                'price' => $priceVal,
                'quantity' => $qty,
                'subtotal' => $itemSubtotal,
            ];
        }

        $vatPlaceholder = 0.00;
        if ($vatType === 'fixed') {
            $vatPlaceholder = $vatRate;
        } else {
            $vatPlaceholder = $rawSubtotal * ($vatRate / 100);
        }
        $vatMultiplier = ($rawSubtotal > 0) ? ($vatPlaceholder / $rawSubtotal) : 0.00;

        foreach ($resolvedItems as $rItem) {
            $item = $rItem['item'];
            $video = $rItem['video'];
            $priceVal = $rItem['price'];
            $qty = $rItem['quantity'];
            $itemSubtotal = $rItem['subtotal'];

            $productName = 'Product #' . $item->product_id;
            $sku = 'VID-' . $item->product_id;
            if ($video) {
                $productName = $video->caption ?: ($video->title ?: $productName);
                $sku = 'VID-' . $video->id;
            }

            $itemCouponCode = '';
            if (!empty($globalCoupons) && $video) {
                foreach ($globalCoupons as $gCode) {
                    if (empty($video->shnoupon_code) || $video->shnoupon_code === $gCode) {
                        $itemCouponCode = $gCode;
                        break;
                    }
                }
            }

            $itemDiscountAmount = 0.00;
            if (!empty($itemCouponCode)) {
                $coupon = \App\Models\Coupon::where('code', $itemCouponCode)->first();
                if ($coupon && $coupon->isActive()) {
                    if ($coupon->discount_type === 'percentage') {
                        $itemDiscountAmount = ($priceVal * $coupon->discount_value) / 100;
                    } else {
                        $itemDiscountAmount = floatval($coupon->discount_value);
                    }
                    if ($itemDiscountAmount > $priceVal) {
                        $itemDiscountAmount = $priceVal;
                    }
                }
            }

            $itemDiscountTotal = $itemDiscountAmount * $qty;
            $totalDiscount += $itemDiscountTotal;

            $itemTotalRaw = $itemSubtotal - $itemDiscountTotal;

            $itemVat = 0.00;
            if ($itemTotalRaw > 0) {
                if ($vatType === 'fixed') {
                    $itemVat = $vatMultiplier * $itemTotalRaw;
                } else {
                    $itemVat = $itemTotalRaw * ($vatRate / 100);
                }
            }

            $itemTotal = $itemTotalRaw + $itemVat;

            $totalTaxAmount += $itemVat;
            $totalSubTotal += $itemSubtotal;

            $itemsList[] = [
                'item' => $item,
                'name' => $productName,
                'sku' => $sku,
                'qty' => $qty,
                'unit_price_excl' => $priceVal,
                'discount' => $itemDiscountTotal,
                'tax' => $itemVat,
                'total' => $itemTotal,
                'coupon_code' => !empty($itemCouponCode) ? $itemCouponCode : null
            ];
        }
    }

    $taxableAmount = max(0, ($order->type === 'subscription' ? $totalSubTotal : ($totalSubTotal - $totalDiscount)));
    $displayedGrandTotal = $isAdmin ? $totalAmount : ($taxableAmount + $totalTaxAmount);
@endphp

    <div class="page-header d-flex justify-content-between align-items-center mb-4" style="flex-wrap: wrap; gap: 15px;">
        <div class="page-title">
            <h1>Order #ORD-{{ $order->id }}</h1>
            <p>View order details and manage fulfillment status.</p>
        </div>
        <div class="page-actions" style="display: flex; gap: 10px; flex-wrap: wrap;">
            <a href="{{ route('invoice.show', $order->id) }}?pdf=1" target="_blank" class="btn" style="background-color: rgba(43, 158, 245, 0.1); color: var(--color-primary-blue); font-weight: 600; display: inline-flex; align-items: center; gap: 6px; text-decoration: none;">
                <i class="fa-solid fa-file-invoice"></i> View Invoice PDF
            </a>
            <a href="{{ route('invoice.show', $order->id) }}?download=1" class="btn btn-primary" style="display: inline-flex; align-items: center; gap: 6px; text-decoration: none;">
                <i class="fa-solid fa-download"></i> Download Invoice
            </a>
            <a href="{{ route('admin.orders.index') }}" class="btn" style="background-color: var(--color-drawer-divider); color: var(--color-drawer-text); display: inline-flex; align-items: center; gap: 6px; text-decoration: none;">
                <i class="fa-solid fa-arrow-left-long"></i> Back to Orders
            </a>
        </div>
    </div>

    <div class="grid-2-1" style="display: grid; grid-template-columns: 2fr 1fr; gap: 30px;">

        {{-- Left Column: Order Items & Delivery Info --}}
        <div style="display: flex; flex-direction: column; gap: 30px;">

            {{-- Items Box --}}
            <div class="card" style="padding: 0; overflow: hidden;">
                <div
                    style="padding: 20px; border-bottom: 1px solid var(--color-drawer-divider); font-weight: 600; font-size: 1.1rem; color: var(--color-primary-text-light); display: flex; justify-content: space-between; align-items: center;">
                    <span><i class="fa-solid fa-box" style="margin-right: 8px; color: var(--color-primary-blue);"></i>
                        Ordered Items</span>
                    @if (!$isAdmin)
                        <span
                            style="font-size: 0.8rem; background: rgba(59, 130, 246, 0.1); color: var(--color-primary-blue); padding: 4px 10px; border-radius: 4px;">Your
                            Products Only</span>
                    @endif
                </div>

                <div style="overflow-x: auto;">
                    <table class="admin-table" style="margin: 0;">
                        <thead>
                            <tr>
                                <th style="padding-left: 20px;">Product Name</th>
                                <th>Qty</th>
                                <th>Unit Price</th>
                                <th style="text-align: right; padding-right: 20px;">Total</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($itemsList as $itemData)
                                @php
                                    $item = $itemData['item'];
                                    $video = \App\Models\Video::find($item->product_id);
                                    if (!$video) {
                                        $video = \App\Models\Video::whereJsonContains('product_ids', $item->product_id)->first();
                                    }
                                @endphp
                                <tr>
                                    <td style="padding: 15px 20px; display: flex; align-items: center; gap: 12px;">
                                        @if ($video && $video->thumbnail)
                                            <img src="{{ $video->thumbnail }}"
                                                style="width: 50px; height: 50px; object-fit: cover; border-radius: 6px; border: 1px solid #e2e8f0;" />
                                        @else
                                            <div
                                                style="width: 50px; height: 50px; background: #f1f5f9; border-radius: 6px; display: flex; align-items: center; justify-content: center; border: 1px solid #e2e8f0;">
                                                <i class="fa-solid fa-image" style="color: #94a3b8;"></i>
                                            </div>
                                        @endif
                                        <div>
                                            <strong style="color: var(--color-primary-text-light); display: block;">{{ $itemData['name'] }}</strong>
                                            @if ($video && $video->brand)
                                                <span style="font-size: 0.8rem; color: #64748b;">Brand: {{ $video->brand->name }}</span>
                                            @endif
                                            @if (!empty($itemData['coupon_code']))
                                                <span style="font-size: 0.75rem; color: #4b5563; font-weight: bold; background-color: #f3f4f6; padding: 2px 6px; border-radius: 4px; display: inline-block; margin-top: 4px;"><i class="fa-solid fa-ticket" style="margin-right: 4px;"></i> Coupon: {{ $itemData['coupon_code'] }} (-{{ $sym }}{{ number_format($itemData['discount'], 2) }})</span>
                                            @endif
                                        </div>
                                    </td>
                                    <td>{{ $itemData['qty'] }}</td>
                                    <td>{{ $sym }}{{ number_format($itemData['unit_price_excl'], 2) }}</td>
                                    <td style="text-align: right; padding-right: 20px; font-weight: 600; color: var(--color-primary-text-light);">
                                        {{ $sym }}{{ number_format($itemData['total'], 2) }}
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>

            {{-- Shipping Info Box --}}
            @if ($order->shipping_address)
                <div class="card" style="padding: 24px;">
                    <h4
                        style="margin-top: 0; margin-bottom: 15px; font-size: 1.1rem; color: var(--color-primary-text-light); display: flex; align-items: center; gap: 8px;">
                        <i class="fa-solid fa-truck" style="color: var(--color-primary-blue);"></i> Delivery Information
                    </h4>
                    @php
                        $ship = is_array($order->shipping_address)
                            ? $order->shipping_address
                            : (json_decode($order->shipping_address, true) ?:
                            []);
                    @endphp
                    <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 20px; font-size: 0.95rem;">
                        <div>
                            <strong
                                style="color: #64748b; font-size: 0.8rem; text-transform: uppercase; display: block; margin-bottom: 4px;">Address</strong>
                            <span style="color: var(--color-primary-text-light);">
                                {{ $ship['address_1'] ?? 'N/A' }}<br>
                                @if (!empty($ship['address_2']))
                                    {{ $ship['address_2'] }}<br>
                                @endif
                                {{ $ship['city'] ?? '' }}, {{ $ship['state'] ?? '' }} {{ $ship['postcode'] ?? '' }}
                            </span>
                        </div>
                        <div>
                            <strong
                                style="color: #64748b; font-size: 0.8rem; text-transform: uppercase; display: block; margin-bottom: 4px;">Contact</strong>
                            <span style="color: var(--color-primary-text-light);">
                                Phone: {{ $ship['phone'] ?? ($order->user->phone ?? 'N/A') }}<br>
                                Email: {{ $order->user->email ?? 'N/A' }}
                            </span>
                        </div>
                    </div>
                </div>
            @endif

            {{-- Order Summary Box --}}
            <div class="card" style="padding: 24px;">
                <h4 style="margin-top: 0; margin-bottom: 15px; font-size: 1.1rem; color: var(--color-primary-text-light); display: flex; align-items: center; gap: 8px;">
                    <i class="fa-solid fa-file-invoice" style="color: var(--color-primary-blue);"></i> Order Financial Summary
                </h4>
                <div style="display: flex; flex-direction: column; gap: 12px; font-size: 0.95rem;">
                    <div style="display: flex; justify-content: space-between; border-bottom: 1px solid var(--color-workspace-bg); padding-bottom: 8px;">
                        <span style="color: #64748b;">Subtotal</span>
                        <strong style="color: var(--color-primary-text-light);">{{ $sym }}{{ number_format($totalSubTotal, 2) }}</strong>
                    </div>
                    @if($totalDiscount > 0)
                    <div style="display: flex; justify-content: space-between; border-bottom: 1px solid var(--color-workspace-bg); padding-bottom: 8px;">
                        <span style="color: #64748b;">Discount (Coupon Applied)</span>
                        <strong style="color: var(--color-error);">-{{ $sym }}{{ number_format($totalDiscount, 2) }}</strong>
                    </div>
                    <div style="display: flex; justify-content: space-between; border-bottom: 1px solid var(--color-workspace-bg); padding-bottom: 8px;">
                        <span style="color: #64748b;">Taxable Amount</span>
                        <strong style="color: var(--color-primary-text-light);">{{ $sym }}{{ number_format($taxableAmount, 2) }}</strong>
                    </div>
                    @endif
                    <div style="display: flex; justify-content: space-between; border-bottom: 1px solid var(--color-workspace-bg); padding-bottom: 8px;">
                        <span style="color: #64748b;">VAT / Tax Amount ({{ $vatRate }}%)</span>
                        <strong style="color: var(--color-primary-text-light);">{{ $sym }}{{ number_format($totalTaxAmount, 2) }}</strong>
                    </div>
                    <div style="display: flex; justify-content: space-between; padding-top: 4px; font-size: 1.1rem;">
                        <strong style="color: var(--color-primary-text-light);">Grand Total</strong>
                        <strong style="color: var(--color-primary-blue);">{{ $sym }}{{ number_format($displayedGrandTotal, 2) }}</strong>
                    </div>
                </div>
            </div>

        </div>

        {{-- Right Column: Status & Customer Details --}}
        <div style="display: flex; flex-direction: column; gap: 30px;">

            {{-- Status Manage Box --}}
            <div class="card" style="padding: 24px;">
                <h4
                    style="margin-top: 0; margin-bottom: 15px; font-size: 1.1rem; color: var(--color-primary-text-light); display: flex; align-items: center; gap: 8px;">
                    <i class="fa-solid fa-gears" style="color: var(--color-primary-blue);"></i> Order Status
                </h4>

                <div style="margin-bottom: 20px; display: flex; justify-content: space-between; align-items: center;">
                    <span style="color: #64748b; font-weight: 500;">Current Status</span>
                    @if ($order->status === 'completed' || $order->status === 'processing')
                        <span class="status-badge success"
                            style="font-size: 0.85rem; padding: 4px 12px;">{{ ucfirst($order->status) }}</span>
                    @elseif($order->status === 'failed')
                        <span class="status-badge error" style="font-size: 0.85rem; padding: 4px 12px;">Failed</span>
                    @else
                        <span class="status-badge warning"
                            style="font-size: 0.85rem; padding: 4px 12px;">{{ ucfirst($order->status) }}</span>
                    @endif
                </div>

                <form action="{{ route('admin.orders.update-status', $order->id) }}" method="POST"
                    style="border-top: 1px solid var(--color-drawer-divider); padding-top: 20px;">
                    @csrf
                    <div style="margin-bottom: 15px;">
                        <label for="status"
                            style="display: block; font-weight: 600; color: #64748b; font-size: 0.85rem; margin-bottom: 6px;">Change
                            Status</label>
                        <select name="status" id="status" class="form-control"
                            style="width: 100%; height: 40px; border-radius: 8px; border: 1px solid #e2e8f0; padding: 0 10px;">
                            <option value="pending" {{ $order->status === 'pending' ? 'selected' : '' }}>Pending</option>
                            <option value="processing" {{ $order->status === 'processing' ? 'selected' : '' }}>Processing
                            </option>
                            <option value="completed" {{ $order->status === 'completed' ? 'selected' : '' }}>Completed
                            </option>
                            <option value="cancelled" {{ $order->status === 'cancelled' ? 'selected' : '' }}>Cancelled
                            </option>
                            <option value="failed" {{ $order->status === 'failed' ? 'selected' : '' }}>Failed</option>
                        </select>
                    </div>

                    <button type="submit" class="btn btn-primary"
                        style="width: 100%; display: flex; justify-content: center; align-items: center; gap: 8px;">
                        <i class="fa-solid fa-floppy-disk"></i> Update Status
                    </button>
                </form>
            </div>

            {{-- Customer Info Box --}}
            <div class="card" style="padding: 24px;">
                <h4
                    style="margin-top: 0; margin-bottom: 15px; font-size: 1.1rem; color: var(--color-primary-text-light); display: flex; align-items: center; gap: 8px;">
                    <i class="fa-solid fa-user" style="color: var(--color-primary-blue);"></i> Customer Details
                </h4>

                <div style="display: flex; flex-direction: column; gap: 12px; font-size: 0.95rem;">
                    <div>
                        <strong
                            style="color: #64748b; font-size: 0.8rem; text-transform: uppercase; display: block; margin-bottom: 2px;">Name</strong>
                        <span
                            style="color: var(--color-primary-text-light);">{{ $order->user ? $order->user->name : 'Guest Customer' }}</span>
                    </div>
                    <div>
                        <strong
                            style="color: #64748b; font-size: 0.8rem; text-transform: uppercase; display: block; margin-bottom: 2px;">Email</strong>
                        <span
                            style="color: var(--color-primary-text-light);">{{ $order->user ? $order->user->email : 'N/A' }}</span>
                    </div>
                    <div>
                        <strong
                            style="color: #64748b; font-size: 0.8rem; text-transform: uppercase; display: block; margin-bottom: 2px;">Phone</strong>
                        <span style="color: var(--color-primary-text-light);">{{ $order->user->phone ?? 'N/A' }}</span>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
