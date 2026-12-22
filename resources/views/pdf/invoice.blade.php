<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Invoice #INV-{{ date('Y', strtotime($order->created_at)) }}-{{ str_pad($order->id, 6, '0', STR_PAD_LEFT) }}</title>
    <style>
        @page {
            margin: 15px;
        }
        body {
            font-family: 'Helvetica Neue', Helvetica, Arial, sans-serif;
            color: #1f2937;
            font-size: 8.5px;
            line-height: 1.3;
            margin: 0;
            padding: 0 0 35px 0;
            background-color: #fff;
        }
        .container {
            width: 100%;
        }

        /* Top Header Grid */
        .top-header-table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 12px;
        }
        .top-header-table td {
            vertical-align: middle;
        }
        .tax-invoice-title {
            font-size: 20px;
            font-weight: 800;
            color: #003884;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            margin-bottom: 2px;
        }
        .tax-invoice-meta {
            font-size: 8.5px;
            color: #4b5563;
            line-height: 1.4;
        }
        .paid-badge-container {
            text-align: right;
            vertical-align: top;
        }
        .paid-badge {
            background-color: #003884;
            color: #ffffff;
            padding: 5px 22px;
            border-radius: 4px;
            font-weight: bold;
            font-size: 13px;
            text-transform: uppercase;
            text-align: center;
            display: inline-block;
            margin-bottom: 4px;
            letter-spacing: 0.5px;
        }

        /* 3-Column Info Block */
        .info-block-table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 12px;
        }
        .info-col-td {
            width: 35%;
            vertical-align: top;
            padding: 0 4px;
        }
        .info-col-td.summary-col {
            width: 30%;
        }
        .info-col-td:first-child { padding-left: 0; }
        .info-col-td:last-child { padding-right: 0; }
        
        .info-box {
            border: 1px solid #d1d5db;
            border-radius: 6px;
            background-color: #ffffff;
            padding: 0 0 6px 0;
            height: 125px;
            min-height: 125px;
        }
        .box-header {
            background-color: #003884;
            color: #ffffff;
            font-size: 8px;
            font-weight: bold;
            padding: 4px 8px;
            border-top-left-radius: 5px;
            border-top-right-radius: 5px;
            margin-bottom: 6px;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }
        .summary-box-header {
            font-size: 8px;
            font-weight: bold;
            color: #003884;
            padding: 4px 8px;
            text-transform: uppercase;
            border-bottom: 1px solid #e5e7eb;
            letter-spacing: 0.5px;
        }
        
        .info-box-body {
            padding: 0 8px;
        }
        
        .avatar-logo {
            width: 26px;
            height: 26px;
            border-radius: 4px;
            background-color: #0f172a;
            color: #ffffff;
            text-align: center;
            line-height: 26px;
            font-weight: bold;
            font-size: 12px;
            float: left;
            margin-right: 8px;
        }
        
        .avatar-circle {
            width: 26px;
            height: 26px;
            border-radius: 50%;
            background-color: #e0f2fe;
            color: #0369a1;
            text-align: center;
            line-height: 26px;
            font-weight: bold;
            font-size: 12px;
            float: left;
            margin-right: 8px;
        }
        
        .info-details {
            overflow: hidden;
        }
        
        .info-box-title {
            font-weight: bold;
            color: #111827;
            font-size: 9.5px;
            margin-bottom: 4px;
        }
        .info-text-row {
            font-size: 8px;
            color: #4b5563;
            margin-bottom: 2px;
        }

        /* Invoice Summary Card */
        .summary-box {
            border: 1px solid #d1d5db;
            border-radius: 6px;
            background-color: #ffffff;
            height: 125px;
            min-height: 125px;
            position: relative;
        }
        .summary-box-header {
            font-size: 8px;
            font-weight: bold;
            color: #003884;
            padding: 4px 8px;
            text-transform: uppercase;
            border-bottom: 1px solid #e5e7eb;
            letter-spacing: 0.5px;
        }
        .summary-calc-table {
            width: 100%;
            border-collapse: collapse;
        }
        .summary-calc-table td {
            padding: 3px 8px;
            font-size: 8px;
            color: #4b5563;
        }
        .summary-calc-table tr.total-row td {
            background-color: #003884;
            color: #ffffff;
            font-weight: bold;
            font-size: 10px;
            padding: 5px 8px;
        }

        /* 2-Column Middle Cards */
        .mid-block-table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 12px;
        }
        .mid-col-td {
            width: 50%;
            vertical-align: top;
            padding: 0 4px;
        }
        .mid-col-td:first-child { padding-left: 0; }
        .mid-col-td:last-child { padding-right: 0; }
        
        .mid-box {
            border: 1px solid #d1d5db;
            border-radius: 6px;
            background-color: #ffffff;
            min-height: 95px;
        }
        .mid-box-header {
            font-size: 9px;
            font-weight: bold;
            color: #003884;
            border-bottom: 1px solid #e5e7eb;
            padding: 5px 8px;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }
        .mid-box-table {
            width: 100%;
            border-collapse: collapse;
            padding: 4px 8px;
        }
        .mid-box-table td {
            padding: 2.5px 8px;
            font-size: 8px;
            color: #4b5563;
        }

        /* Items Table */
        .items-section-title {
            font-size: 9.5px;
            font-weight: bold;
            color: #003884;
            margin-bottom: 4px;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }
        .items-data-table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 12px;
        }
        .items-data-table th {
            background-color: #003884;
            color: #ffffff;
            font-weight: bold;
            text-transform: uppercase;
            font-size: 8px;
            padding: 5px 8px;
            text-align: left;
        }
        .items-data-table td {
            padding: 6px 8px;
            border-bottom: 1px solid #e5e7eb;
            font-size: 8px;
            color: #1f2937;
        }
        .items-data-table tr:nth-child(even) td {
            background-color: #f9fafb;
        }

        /* Notes & Terms */
        .notes-terms-table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 12px;
        }
        .notes-terms-td {
            width: 50%;
            vertical-align: top;
            padding: 0 4px;
        }
        .notes-terms-td:first-child { padding-left: 0; }
        .notes-terms-td:last-child { padding-right: 0; }
        
        .notes-terms-box {
            border: 1px solid #d1d5db;
            border-radius: 6px;
            min-height: 75px;
            background-color: #ffffff;
        }
        .notes-terms-title {
            font-weight: bold;
            font-size: 9px;
            color: #003884;
            padding: 4px 8px;
            border-bottom: 1px solid #e5e7eb;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }
        .notes-terms-content {
            padding: 4px 8px;
            font-size: 7.5px;
            color: #4b5563;
            line-height: 1.35;
        }

        /* Payment Method Bar */
        .payment-method-title {
            text-align: center;
            font-size: 8px;
            font-weight: bold;
            color: #003884;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            margin-bottom: 6px;
        }
        .payment-methods-table {
            width: 80%;
            margin: 0 auto 12px auto;
            border-collapse: collapse;
        }
        .payment-method-cell {
            text-align: center;
            padding: 4px;
            background-color: #f3f4f6;
            border: 1px solid #e5e7eb;
            border-radius: 4px;
            font-size: 8px;
            color: #4b5563;
            font-weight: bold;
            width: 20%;
        }

        /* Fixed Footer */
.pdf-footer {
    position: fixed;
    left: 0;
    right: 0;
    bottom: 0;
}

.footer-info-block {
    text-align: center;
    font-size: 7px;
    color: #6b7280;
    line-height: 1.3;
    margin-bottom: 6px;
}

.wavy-footer {
    width: 100%;
    height: 12px;
    background: #003884;
}
    </style>
</head>
<body>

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
            $qty = intval($item->quantity ?: 1);

            $orderTotal = floatval($order->total > 0 ? $order->total : ($item->price > 0 ? $item->price : 360.00));
            $unitPriceExcl = round($orderTotal / 1.20, 2);
            $itemTax = round($orderTotal - $unitPriceExcl, 2);
            $itemTotal = $orderTotal;

            $totalTaxAmount += $itemTax;
            $totalSubTotal += $unitPriceExcl;

            $isRenewalOrder = ($orderTotal >= 300.00);
            $productName = $isRenewalOrder ? 'SHNOUP Business (Annual Renewal)' : 'SHNOUP Business (Founding Offer)';
            $sku = 'SUB-SHNOUP-BUS';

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

    $isIndia = ($order->currency === 'inr' || $order->currency === 'INR' || $currencySymbol === '₹');
    $cgstAmount = $isIndia ? ($totalTaxAmount / 2) : 0.00;
    $sgstAmount = $isIndia ? ($totalTaxAmount / 2) : 0.00;

    $paymentMethod = $order->stripe_payment_intent_id ? 'Stripe Card' : ($order->type === 'subscription' ? 'Stripe' : 'Online');
    if ($isIndia && !$order->stripe_payment_intent_id) {
        $paymentMethod = 'UPI';
    }
    $shippingAddr = is_array($order->shipping_address) ? $order->shipping_address : (json_decode($order->shipping_address, true) ?: []);
    $billingAddr = is_array($order->billing_address) ? $order->billing_address : (json_decode($order->billing_address, true) ?: []);
    $orderAddress = $billingAddr ?: $shippingAddr;
@endphp

<div class="container">
    <!-- Top Header -->
    <table class="top-header-table">
        <tr>
            <!-- Brand Logo -->
            <td width="35%" style="vertical-align: middle;">
                @if(!empty($logoBase64))
                    <img src="{{ $logoBase64 }}" style="max-height: 42px; max-width: 140px; object-fit: contain;" />
                @else
                    <div style="font-size: 24px; font-weight: 800; color: #003884; letter-spacing: 0.5px;">{{ $companyName }}</div>
                @endif
            </td>
            <!-- TAX INVOICE Header Details -->
            <td width="35%" style="text-align: center; vertical-align: middle; border-left: 1px solid #e5e7eb; padding-left: 15px;">
                <div class="tax-invoice-title">Tax Invoice</div>
                <div class="tax-invoice-meta">
                    <strong>Invoice No:</strong> INV-{{ date('Y', strtotime($order->created_at)) }}-{{ str_pad($order->id, 6, '0', STR_PAD_LEFT) }}<br>
                    <strong>Invoice Date:</strong> {{ $order->created_at->format('d M Y') }}<br>
                    <strong>Due Date:</strong> {{ $order->created_at->format('d M Y') }}
                </div>
            </td>
            <!-- PAID Badge and Barcode -->
            <td width="30%" class="paid-badge-container">
                <div class="paid-badge">Paid</div>
                <div style="font-family: 'Courier New', monospace; font-size: 7px; text-align: center; margin-top: 5px;">
                    <div style="letter-spacing: -1.5px; font-size: 14px; margin-bottom: 2px; color: #111827; font-weight: 100;">
                        |||||||||| |||| |||||| |||||||| ||||||||||
                    </div>
                    INV-{{ date('Y', strtotime($order->created_at)) }}-{{ str_pad($order->id, 6, '0', STR_PAD_LEFT) }}
                </div>
            </td>
        </tr>
    </table>

    <!-- 3-Column Info Block -->
    <table class="info-block-table">
        <tr>
            <!-- From Box -->
            <td class="info-col-td">
                <div class="info-box">
                    <div class="box-header">From (Company Details)</div>
                    <div class="info-box-body">
                        <!-- Small avatar representation -->
                        <div class="avatar-logo" style="overflow: hidden; text-align: center; background-color: #0f172a;">
                            @if(!empty($logoBase64))
                                <img src="{{ $logoBase64 }}" style="width: 26px; height: 26px; object-fit: cover; border-radius: 4px;" />
                            @else
                                <span style="line-height: 26px; font-weight: bold; color: #ffffff;">S</span>
                            @endif
                        </div>
                        <div class="info-details">
                            <div class="info-box-title">{{ $companyName }}</div>
                            <div class="info-text-row">{{ $companyAddress }}</div>
                            @if(!empty($vatNumber))
                                <div class="info-text-row"><strong>GSTIN / VAT:</strong> {{ $vatNumber }}</div>
                            @endif
                            @if(!empty($companyEmail))
                                <div class="info-text-row"><strong>Email:</strong> {{ $companyEmail }}</div>
                            @endif
                        </div>
                    </div>
                </div>
            </td>
            <!-- To Box -->
            <td class="info-col-td">
                <div class="info-box">
                    <div class="box-header">To (Customer Details)</div>
                    <div class="info-box-body">
                        <!-- Letter Avatar Circle representation -->
                        <div class="avatar-circle">{{ strtoupper(substr($user->name, 0, 1)) }}</div>
                        <div class="info-details">
                            <div class="info-box-title">{{ $user->name }}</div>
                            @if(!empty($orderAddress['address_1']))
                                <div class="info-text-row">
                                    {{ $orderAddress['address_1'] }}<br>
                                    @if(!empty($orderAddress['address_2'])) {{ $orderAddress['address_2'] }}<br> @endif
                                    {{ $orderAddress['city'] ?? '' }} {{ $orderAddress['postcode'] ?? '' }}
                                </div>
                            @else
                                <div class="info-text-row">Address not specified</div>
                            @endif
                            @if(!empty($user->dokan_custom_tax_id))
                                <div class="info-text-row"><strong>GSTIN / VAT:</strong> {{ $user->dokan_custom_tax_id }}</div>
                            @endif
                            @if(!empty($user->phone))
                                <div class="info-text-row"><strong>Phone:</strong> {{ $user->phone }}</div>
                            @endif
                            <div class="info-text-row"><strong>Email:</strong> {{ $user->email }}</div>
                        </div>
                    </div>
                </div>
            </td>
            <!-- Summary Box -->
            <td class="info-col-td summary-col">
                <div class="summary-box">
                    <div class="summary-box-header">Invoice Summary</div>
                    <table class="summary-calc-table" style="margin-top: 4px;">
                        <tr>
                            <td>Sub Total</td>
                            <td style="text-align: right;">{{ $currencySymbol }}{{ number_format($totalSubTotal, 2) }}</td>
                        </tr>
                        @if($totalDiscount > 0)
                        <tr>
                            <td>Discount</td>
                            <td style="text-align: right;">- {{ $currencySymbol }}{{ number_format($totalDiscount, 2) }}</td>
                        </tr>
                        @endif
                        <tr>
                            <td>Taxable Amount</td>
                            <td style="text-align: right;">{{ $currencySymbol }}{{ number_format($taxableAmount, 2) }}</td>
                        </tr>
                        @if($isIndia)
                            <tr>
                                <td>CGST ({{ $vatRate / 2 }}%)</td>
                                <td style="text-align: right;">{{ $currencySymbol }}{{ number_format($cgstAmount, 2) }}</td>
                            </tr>
                            <tr>
                                <td>SGST ({{ $vatRate / 2 }}%)</td>
                                <td style="text-align: right;">{{ $currencySymbol }}{{ number_format($sgstAmount, 2) }}</td>
                            </tr>
                        @else
                            <tr>
                                <td>{{ $vatType === 'fixed' ? 'Tax (Fixed)' : 'VAT (' . $vatRate . '%)' }}</td>
                                <td style="text-align: right;">{{ $currencySymbol }}{{ number_format($totalTaxAmount, 2) }}</td>
                            </tr>
                        @endif
                    </table>

                    <div style="position: absolute; bottom: 0; left: 0; right: 0; background-color: #003884; padding: 5px 8px; border-bottom-left-radius: 5px; border-bottom-right-radius: 5px;">
                        <table style="width: 100%; border-collapse: collapse; margin: 0; padding: 0;">
                            <tr>
                                <td style="color: #ffffff; font-weight: bold; font-size: 10px; padding: 0; border: none; background: transparent;">TOTAL AMOUNT</td>
                                <td style="text-align: right; color: #ffffff; font-weight: bold; font-size: 10px; padding: 0; border: none; background: transparent;"><strong>{{ $currencySymbol }}{{ number_format($totalAmount, 2) }}</strong></td>
                            </tr>
                        </table>
                    </div>
                </div>
            </td>
        </tr>
    </table>

    <!-- 2-Column Middle Cards -->
    <table class="mid-block-table">
        <tr>
            <!-- Order Details -->
            <td class="mid-col-td">
                <div class="mid-box">
                    <div class="mid-box-header">Order Details</div>
                    <table class="mid-box-table" style="margin-top: 3px;">
                        <tr>
                            <td width="35%"><strong>Order ID</strong></td>
                            <td width="5%">:</td>
                            <td>ORD-{{ $order->id }}</td>
                        </tr>
                        <tr>
                            <td><strong>Order Date</strong></td>
                            <td>:</td>
                            <td>{{ $order->created_at->format('d M Y, h:i A') }}</td>
                        </tr>
                        <tr>
                            <td><strong>Invoice Date</strong></td>
                            <td>:</td>
                            <td>{{ $order->created_at->format('d M Y') }}</td>
                        </tr>
                        <tr>
                            <td><strong>Due Date</strong></td>
                            <td>:</td>
                            <td>{{ $order->created_at->format('d M Y') }}</td>
                        </tr>
                        <tr>
                            <td><strong>Sales Person</strong></td>
                            <td>:</td>
                            <td>Admin User</td>
                        </tr>
                    </table>
                </div>
            </td>
            <!-- Payment Details -->
            <td class="mid-col-td">
                <div class="mid-box">
                    <div class="mid-box-header">Payment Details</div>
                    <table class="mid-box-table" style="margin-top: 3px;">
                        <tr>
                            <td width="35%"><strong>Payment Status</strong></td>
                            <td width="5%">:</td>
                            <td><strong style="color: #16a34a; text-transform: uppercase;">Paid</strong></td>
                        </tr>
                        <tr>
                            <td><strong>Payment Method</strong></td>
                            <td>:</td>
                            <td>{{ $paymentMethod }}</td>
                        </tr>
                        @if(!empty($order->stripe_payment_intent_id))
                            <tr>
                                <td><strong>Transaction ID</strong></td>
                                <td>:</td>
                                <td style="font-size: 7.5px; word-break: break-all;">{{ $order->stripe_payment_intent_id }}</td>
                            </tr>
                        @else
                            <tr>
                                <td><strong>Transaction ID</strong></td>
                                <td>:</td>
                                <td>UPI{{ rand(1000000000, 9999999999) }}</td>
                            </tr>
                        @endif
                        <tr>
                            <td><strong>Payment Date</strong></td>
                            <td>:</td>
                            <td>{{ $order->created_at->format('d M Y, h:i A') }}</td>
                        </tr>
                        <tr>
                            <td><strong>Amount Paid</strong></td>
                            <td>:</td>
                            <td><strong style="color: #16a34a;">{{ $currencySymbol }}{{ number_format($totalAmount, 2) }}</strong></td>
                        </tr>
                    </table>
                </div>
            </td>
        </tr>
    </table>

    <!-- Invoice Items Table -->
    <div class="items-section-title">Invoice Items</div>
    <table class="items-data-table">
        <thead>
            <tr>
                <th width="5%">#</th>
                <th width="35%">Product</th>
                <th width="15%">SKU</th>
                <th width="8%" style="text-align: center;">Qty</th>
                <th width="12%" style="text-align: right;">Unit Price</th>
                <th width="10%" style="text-align: right;">Discount</th>
                <th width="10%" style="text-align: right;">Tax ({{ $vatRate }}%)</th>
                <th width="15%" style="text-align: right;">Total</th>
            </tr>
        </thead>
        <tbody>
            @foreach($itemsList as $index => $item)
                <tr>
                    <td>{{ $index + 1 }}</td>
                    <td>
                        <strong>{{ $item['name'] }}</strong>
                        @if(!empty($item['coupon_code']))
                            <br><span style="font-size: 7.5px; color: #4b5563; font-weight: bold; background-color: #f3f4f6; padding: 1px 4px; border-radius: 3px; display: inline-block; margin-top: 2px;">Coupon: {{ $item['coupon_code'] }}</span>
                        @endif
                    </td>
                    <td>{{ $item['sku'] }}</td>
                    <td style="text-align: center;">{{ $item['qty'] }}</td>
                    <td style="text-align: right;">{{ $currencySymbol }}{{ number_format($item['unit_price_excl'], 2) }}</td>
                    <td style="text-align: right;">{{ $currencySymbol }}{{ number_format($item['discount'], 2) }}</td>
                    <td style="text-align: right;">{{ $currencySymbol }}{{ number_format($item['tax'], 2) }}</td>
                    <td style="text-align: right;"><strong>{{ $currencySymbol }}{{ number_format($item['total'], 2) }}</strong></td>
                </tr>
            @endforeach
        </tbody>
    </table>

    <!-- Notes & Terms -->
    <table class="notes-terms-table">
        <tr>
            <td class="notes-terms-td">
                <div class="notes-terms-box">
                    <div class="notes-terms-title">Notes</div>
                    <div class="notes-terms-content">
                        Thank you for your business!<br>
                        For any queries, contact support@shnoup.com
                    </div>
                </div>
            </td>
            <td class="notes-terms-td">
                <div class="notes-terms-box">
                    <div class="notes-terms-title">Terms &amp; Conditions</div>
                    <div class="notes-terms-content" style="font-size: 7px; padding: 3px 8px;">
                        • Goods once sold will not be taken back.<br>
                        • Payment is due within the mentioned due date.<br>
                        • Subject to UK jurisdiction.<br>
                        • Thank you for your business with SHNOUP!
                    </div>
                </div>
            </td>
        </tr>
    </table>

    <!-- Centered Payment Methods Bar -->
    <div class="payment-method-title">Payment Method</div>
    <table class="payment-methods-table">
        <tr>
            <td class="payment-method-cell">CREDIT/DEBIT CARD</td>
            <td style="width: 4%;"></td>
            <td class="payment-method-cell">STRIPE</td>
            <td style="width: 4%;"></td>
            <td class="payment-method-cell">BANK TRANSFER</td>
        </tr>
    </table>

    <div class="pdf-footer">
    <div class="footer-info-block">
        This is an official computer-generated tax invoice.<br>
        BRAGS &amp; PARTNERS LTD | 71–75 Shelton Street, Covent Garden, London, United Kingdom, WC2H 9JQ<br>
        VAT Registration Number: GB489190935 | Email: support@shnoup.com | Website: business.shnoup.com
    </div>

    <div class="wavy-footer"></div>
</div>
</div>

</body>
</html>
