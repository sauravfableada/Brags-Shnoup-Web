@extends('layouts.app')

@section('content')
<div class="page-header" style="margin-bottom: 30px;">
    <div style="display: flex; align-items: center; gap: 15px; justify-content: space-between; width: 100%;">
        <div style="display: flex; align-items: center; gap: 15px;">
            <a href="javascript:history.back()" class="btn btn-secondary" style="padding: 8px 14px; display: inline-flex; align-items: center; gap: 8px; text-decoration: none;">
                <i class="fa-solid fa-arrow-left"></i> Back
            </a>
            <div class="page-title">
                <h1 style="margin: 0;">Invoice Details</h1>
                <p style="margin: 5px 0 0 0;">Review, print, and download details for order #ORD-{{ $order->id }}.</p>
            </div>
        </div>
        
        <div style="display: flex; gap: 10px;">
            <a href="{{ route('invoice.show', $order->id) }}?pdf=1" target="_blank" class="btn" style="background-color: rgba(43, 158, 245, 0.1); color: var(--color-primary-blue); display: inline-flex; align-items: center; gap: 8px; text-decoration: none; font-weight: 600;">
                <i class="fa-solid fa-eye"></i> View PDF
            </a>
            <a href="{{ route('invoice.show', $order->id) }}?download=1" class="btn btn-primary" style="display: inline-flex; align-items: center; gap: 8px; text-decoration: none;">
                <i class="fa-solid fa-download"></i> Download PDF
            </a>
            <button onclick="window.print()" class="btn btn-secondary" style="display: inline-flex; align-items: center; gap: 8px; background-color: var(--color-bg-dark); color: white;">
                <i class="fa-solid fa-print"></i> Print
            </button>
        </div>
    </div>
</div>

@php
    $totalAmount = floatval($order->total);
    $currencySymbol = ($order->currency === 'gbp' || $order->currency === 'GBP') ? '£' : (($order->currency === 'inr' || $order->currency === 'INR') ? '₹' : '£');

    $totalSubTotal = 0.00;
    $totalDiscount = 0.00;
    $totalTaxAmount = 0.00;
    $itemsList = [];

    $vatRateSetting = \App\Models\Setting::get('vat_rate', '20');
    $vatTypeSetting = \App\Models\Setting::get('vat_type', 'percentage');
    $vatRate = floatval($vatRateSetting);
    $vatType = strtolower($vatTypeSetting);

    if ($order->type === 'subscription') {
        foreach ($order->items as $index => $item) {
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
        // Checkout Order - compute dynamically based on the stored order items
        $globalCouponCode = $order->coupon_code;
        $globalCoupons = array_filter(array_map('trim', explode(',', $globalCouponCode ?: '')));

        // 1. Calculate raw subtotal and find item coupon discount values
        $rawSubtotal = 0.00;
        $resolvedItems = [];

        foreach ($order->items as $item) {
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

        // Calculate active overall VAT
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

            // Match global coupon code with item's shnoupon_code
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

            // Proportional VAT on the raw item total after discount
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
    $grandTotalAmount = $taxableAmount + $totalTaxAmount;

    $paymentMethod = $order->stripe_payment_intent_id ? 'Stripe Card' : ($order->type === 'subscription' ? 'Stripe' : 'Online');
    $shippingAddr = is_array($order->shipping_address) ? $order->shipping_address : (json_decode($order->shipping_address, true) ?: []);
    $billingAddr = is_array($order->billing_address) ? $order->billing_address : (json_decode($order->billing_address, true) ?: []);
    $orderAddress = $billingAddr ?: $shippingAddr;
@endphp

<div class="card" style="padding: 40px; border-radius: var(--border-radius); max-width: 900px; margin: 0 auto; background: #fff; color: #1f2937; border: 1px solid var(--color-drawer-divider);">
    <!-- Top Header -->
    <div style="display: flex; justify-content: space-between; align-items: center; border-bottom: 2px solid #f3f4f6; padding-bottom: 25px; margin-bottom: 30px;">
        <div>
            @if(!empty($logoUrl))
                <img src="{{ $logoUrl }}" style="max-height: 45px; max-width: 160px; object-fit: contain;" />
            @else
                <div style="font-size: 24px; font-weight: 800; color: #003884; letter-spacing: 0.5px;">{{ $companyName }}</div>
            @endif
        </div>
        <div style="text-align: right;">
            <h2 style="margin: 0; font-size: 1.6rem; font-weight: 800; color: #003884; text-transform: uppercase;">Invoice</h2>
            <div style="margin-top: 5px; color: #4b5563; font-size: 0.9rem;">
                <strong>Invoice No:</strong> INV-{{ date('Y', strtotime($order->created_at)) }}-{{ str_pad($order->id, 6, '0', STR_PAD_LEFT) }}<br>
                <strong>Date:</strong> {{ $order->created_at->format('d M Y') }}
            </div>
        </div>
    </div>

    <!-- Info Blocks -->
    <div style="display: grid; grid-template-columns: repeat(3, 1fr); gap: 20px; margin-bottom: 35px;">
        <!-- From -->
        <div style="background: #f9fafb; border: 1px solid #e5e7eb; border-radius: 8px; padding: 15px;">
            <strong style="display: block; font-size: 0.75rem; color: #003884; text-transform: uppercase; margin-bottom: 8px; letter-spacing: 0.5px;">From</strong>
            <strong style="font-size: 0.95rem; color: #111827; display: block; margin-bottom: 4px;">{{ $companyName }}</strong>
            <span style="color: #4b5563; font-size: 0.85rem; line-height: 1.4; display: block;">{{ $companyAddress }}</span>
            <div style="margin-top: 10px; border-top: 1px solid #e5e7eb; padding-top: 8px; font-size: 0.85rem; color: #4b5563;">
                @if(!empty($companyEmail))
                    <div><strong>Email:</strong> {{ $companyEmail }}</div>
                @endif
                @if(!empty($vatNumber))
                    <div><strong>VAT ID:</strong> {{ $vatNumber }}</div>
                @endif
            </div>
        </div>

        <!-- To -->
        <div style="background: #f9fafb; border: 1px solid #e5e7eb; border-radius: 8px; padding: 15px;">
            <strong style="display: block; font-size: 0.75rem; color: #003884; text-transform: uppercase; margin-bottom: 8px; letter-spacing: 0.5px;">To</strong>
            <strong style="font-size: 0.95rem; color: #111827; display: block; margin-bottom: 4px;">{{ $user->name }}</strong>
            @if(!empty($orderAddress['address_1']))
                <span style="color: #4b5563; font-size: 0.85rem; line-height: 1.4; display: block;">
                    {{ $orderAddress['address_1'] }}<br>
                    @if(!empty($orderAddress['address_2'])) {{ $orderAddress['address_2'] }}<br> @endif
                    {{ $orderAddress['city'] ?? '' }} {{ $orderAddress['postcode'] ?? '' }}
                </span>
            @else
                <span style="color: #9ca3af; font-size: 0.85rem; font-style: italic;">No address specified</span>
            @endif
            <div style="margin-top: 10px; border-top: 1px solid #e5e7eb; padding-top: 8px; font-size: 0.85rem; color: #4b5563;">
                <div><strong>Email:</strong> {{ $user->email }}</div>
                @if(!empty($user->phone))
                    <div><strong>Phone:</strong> {{ $user->phone }}</div>
                @endif
                @if(!empty($user->dokan_custom_tax_id))
                    <div><strong>Tax ID:</strong> {{ $user->dokan_custom_tax_id }}</div>
                @endif
            </div>
        </div>

        <!-- Summary Box -->
        <div style="background: #f9fafb; border: 1px solid #e5e7eb; border-radius: 8px; padding: 15px; display: flex; flex-direction: column; justify-content: space-between;">
            <div>
                <strong style="display: block; font-size: 0.75rem; color: #003884; text-transform: uppercase; margin-bottom: 8px; letter-spacing: 0.5px;">Invoice Summary</strong>
                <table style="width: 100%; border-collapse: collapse; font-size: 0.85rem; color: #4b5563;">
                    <tr>
                        <td style="padding: 2px 0;">Sub Total</td>
                        <td style="text-align: right; padding: 2px 0;">{{ $currencySymbol }}{{ number_format($totalSubTotal, 2) }}</td>
                    </tr>
                    @if($totalDiscount > 0)
                    <tr>
                        <td style="padding: 2px 0;">Discount</td>
                        <td style="text-align: right; padding: 2px 0;">- {{ $currencySymbol }}{{ number_format($totalDiscount, 2) }}</td>
                    </tr>
                    @endif
                    <tr>
                        <td style="padding: 2px 0;">Taxable Amount</td>
                        <td style="text-align: right; padding: 2px 0;">{{ $currencySymbol }}{{ number_format($taxableAmount, 2) }}</td>
                    </tr>
                    <tr>
                        <td style="padding: 2px 0;">Tax Amount</td>
                        <td style="text-align: right; padding: 2px 0;">{{ $currencySymbol }}{{ number_format($totalTaxAmount, 2) }}</td>
                    </tr>
                </table>
            </div>
            <div style="background-color: #003884; color: #ffffff; padding: 10px; border-radius: 6px; text-align: center; margin-top: 10px;">
                <span style="font-size: 0.75rem; text-transform: uppercase; display: block; font-weight: 600; opacity: 0.8;">Total Due</span>
                <strong style="font-size: 1.25rem;">{{ $currencySymbol }}{{ number_format($totalAmount, 2) }}</strong>
            </div>
        </div>
    </div>

    <!-- Middle Details Block -->
    <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 20px; margin-bottom: 35px;">
        <div style="border: 1px solid #e5e7eb; border-radius: 8px; padding: 15px;">
            <strong style="display: block; font-size: 0.8rem; color: #003884; text-transform: uppercase; border-bottom: 1px solid #f3f4f6; padding-bottom: 6px; margin-bottom: 8px; letter-spacing: 0.5px;">Order Details</strong>
            <table style="width: 100%; border-collapse: collapse; font-size: 0.85rem; color: #4b5563;">
                <tr>
                    <td style="padding: 3px 0; font-weight: 600;" width="35%">Order ID</td>
                    <td style="padding: 3px 0;">#ORD-{{ $order->id }}</td>
                </tr>
                <tr>
                    <td style="padding: 3px 0; font-weight: 600;">Order Date</td>
                    <td style="padding: 3px 0;">{{ $order->created_at->format('d M Y, h:i A') }}</td>
                </tr>
                <tr>
                    <td style="padding: 3px 0; font-weight: 600;">Status</td>
                    <td style="padding: 3px 0; text-transform: capitalize;">{{ $order->status }}</td>
                </tr>
            </table>
        </div>

        <div style="border: 1px solid #e5e7eb; border-radius: 8px; padding: 15px;">
            <strong style="display: block; font-size: 0.8rem; color: #003884; text-transform: uppercase; border-bottom: 1px solid #f3f4f6; padding-bottom: 6px; margin-bottom: 8px; letter-spacing: 0.5px;">Payment Details</strong>
            <table style="width: 100%; border-collapse: collapse; font-size: 0.85rem; color: #4b5563;">
                <tr>
                    <td style="padding: 3px 0; font-weight: 600;" width="35%">Status</td>
                    <td style="padding: 3px 0; color: #16a34a; font-weight: 700; text-transform: uppercase;">{{ $order->status === 'completed' ? 'Paid' : $order->status }}</td>
                </tr>
                <tr>
                    <td style="padding: 3px 0; font-weight: 600;">Method</td>
                    <td style="padding: 3px 0;">{{ $paymentMethod }}</td>
                </tr>
                @if(!empty($order->stripe_payment_intent_id))
                    <tr>
                        <td style="padding: 3px 0; font-weight: 600;">Transaction ID</td>
                        <td style="padding: 3px 0; font-family: monospace; font-size: 0.8rem; word-break: break-all;">{{ $order->stripe_payment_intent_id }}</td>
                    </tr>
                @endif
            </table>
        </div>
    </div>

    <!-- Items List Table -->
    <div style="margin-bottom: 35px;">
        <strong style="display: block; font-size: 0.9rem; color: #003884; text-transform: uppercase; margin-bottom: 10px; letter-spacing: 0.5px;">Invoice Items</strong>
        <table style="width: 100%; border-collapse: collapse;">
            <thead>
                <tr style="background-color: #003884; color: #ffffff;">
                    <th style="padding: 8px 12px; text-align: left; font-size: 0.75rem; text-transform: uppercase; font-weight: bold; border-top-left-radius: 4px; border-bottom-left-radius: 4px;">#</th>
                    <th style="padding: 8px 12px; text-align: left; font-size: 0.75rem; text-transform: uppercase; font-weight: bold;">Item Description</th>
                    <th style="padding: 8px 12px; text-align: center; font-size: 0.75rem; text-transform: uppercase; font-weight: bold;" width="10%">Qty</th>
                    <th style="padding: 8px 12px; text-align: right; font-size: 0.75rem; text-transform: uppercase; font-weight: bold; border-top-right-radius: 4px; border-bottom-right-radius: 4px;" width="20%">Total</th>
                </tr>
            </thead>
            <tbody>
                @foreach($itemsList as $index => $item)
                    <tr style="border-bottom: 1px solid #e5e7eb;">
                        <td style="padding: 12px; font-size: 0.85rem; color: #4b5563;">{{ $index + 1 }}</td>
                        <td style="padding: 12px; font-size: 0.85rem; font-weight: 600; color: #111827;">
                            {{ $item['name'] }}
                            @if(!empty($item['coupon_code']))
                                <br><span style="font-size: 0.75rem; color: #4b5563; font-weight: bold; background-color: #f3f4f6; padding: 2px 6px; border-radius: 4px; display: inline-block; margin-top: 4px;"><i class="fa-solid fa-ticket" style="margin-right: 4px;"></i> Coupon: {{ $item['coupon_code'] }} (-{{ $currencySymbol }}{{ number_format($item['discount'], 2) }})</span>
                            @endif
                        </td>
                        <td style="padding: 12px; font-size: 0.85rem; text-align: center; color: #4b5563;">{{ $item['qty'] }}</td>
                        <td style="padding: 12px; font-size: 0.85rem; text-align: right; font-weight: bold; color: #111827;">{{ $currencySymbol }}{{ number_format($item['total'], 2) }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>

    <!-- Notes & Terms -->
    <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 20px;">
        <div style="border: 1px solid #e5e7eb; border-radius: 8px; padding: 12px; background: #f9fafb;">
            <strong style="display: block; font-size: 0.8rem; color: #003884; text-transform: uppercase; margin-bottom: 6px; font-weight: 700;">Notes</strong>
            <span style="font-size: 0.8rem; color: #4b5563; line-height: 1.4;">
                Thank you for your business!<br>
                For any queries regarding this invoice, please reach out to our support channel.
            </span>
        </div>
        <div style="border: 1px solid #e5e7eb; border-radius: 8px; padding: 12px; background: #f9fafb;">
            <strong style="display: block; font-size: 0.8rem; color: #003884; text-transform: uppercase; margin-bottom: 6px; font-weight: 700;">Terms &amp; Conditions</strong>
            <span style="font-size: 0.8rem; color: #4b5563; line-height: 1.4;">
                Payment is processed securely. Access benefits immediately upon active status.
            </span>
        </div>
    </div>
</div>

<style media="print">
    /* Remove header, sidebar, footer and background elements on print */
    body {
        background: #fff !important;
        color: #000 !important;
    }
    .page-header, .sidebar-wrapper, .navbar, .btn {
        display: none !important;
    }
    .card {
        border: none !important;
        box-shadow: none !important;
        padding: 0 !important;
    }
</style>
@endsection
