<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Thank you for your order! #{{ str_pad($order->id, 6, '0', STR_PAD_LEFT) }}</title>
    <style>
        * { box-sizing: border-box; }
        body {
            font-family: 'Helvetica Neue', Helvetica, Arial, sans-serif;
            color: #1e293b;
            font-size: 14px;
            line-height: 1.6;
            margin: 0;
            padding: 0;
            background-color: #f1f5f9;
            -webkit-text-size-adjust: 100%;
        }
        .wrapper {
            width: 100%;
            background-color: #f1f5f9;
            padding: 24px 12px;
        }
        .container {
            max-width: 640px;
            margin: 0 auto;
            background-color: #ffffff;
            border-radius: 12px;
            overflow: hidden;
            border: 1px solid #e2e8f0;
        }

        /* ── Header ── */
        .header {
            background-color: #002454;
            padding: 20px 24px;
            text-align: center;
        }
        .header table {
            margin: 0 auto;
        }
        .header img {
            width: 140px;
            max-width: 140px;
            height: auto;
            display: block;
            margin: 0 auto;
        }
        .header-text {
            color: #ffffff;
            font-size: 22px;
            font-weight: 700;
            letter-spacing: 1px;
        }

        /* ── Intro ── */
        .intro {
            padding: 32px 24px 24px;
            text-align: center;
            border-bottom: 1px solid #e2e8f0;
        }
        .icon-circle {
            display: inline-block;
            width: 72px;
            height: 72px;
            background-color: #eff6ff;
            border-radius: 50%;
            line-height: 72px;
            font-size: 30px;
            margin-bottom: 16px;
        }
        .intro h1 {
            font-size: 22px;
            font-weight: 700;
            color: #0f172a;
            margin: 0 0 8px 0;
        }
        .intro .greeting {
            font-size: 15px;
            font-weight: 600;
            color: #334155;
            margin: 0 0 6px 0;
        }
        .intro .sub {
            font-size: 14px;
            color: #64748b;
            margin: 0 0 22px 0;
        }
        .btn-view {
            display: inline-block;
            background-color: #003884;
            color: #ffffff !important;
            padding: 12px 32px;
            border-radius: 6px;
            font-weight: 600;
            font-size: 14px;
            text-decoration: none;
        }

        /* ── Meta strip ── */
        .meta-strip {
            background-color: #f8fafc;
            border-bottom: 1px solid #e2e8f0;
        }
        .meta-strip table {
            width: 100%;
            border-collapse: collapse;
        }
        .meta-strip td {
            padding: 14px 12px;
            text-align: center;
            vertical-align: middle;
        }
        .meta-strip td + td {
            border-left: 1px solid #e2e8f0;
        }
        .meta-label {
            font-size: 10px;
            text-transform: uppercase;
            color: #64748b;
            font-weight: 700;
            letter-spacing: 0.5px;
            margin-bottom: 4px;
        }
        .meta-value {
            font-size: 12px;
            font-weight: 600;
            color: #0f172a;
        }
        .badge-paid {
            background-color: #dcfce7;
            color: #166534;
            padding: 2px 10px;
            border-radius: 20px;
            font-size: 11px;
            font-weight: 700;
            display: inline-block;
        }

        /* ── Section ── */
        .section {
            padding: 24px;
            border-bottom: 1px solid #e2e8f0;
        }
        .section-title {
            display: flex;
            align-items: center;
            font-size: 13px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.6px;
            color: #334155;
            margin-bottom: 16px;
            gap: 8px;
        }
        .section-title-icon {
            font-size: 16px;
        }

        /* ── From / To cards (stacked on small screens) ── */
        .from-to-wrap {
            width: 100%;
        }
        .from-to-wrap table {
            width: 100%;
            border-collapse: separate;
            border-spacing: 0 0;
        }
        .from-card, .to-card {
            width: 50%;
            vertical-align: top;
        }
        .from-card { padding-right: 8px; }
        .to-card   { padding-left: 8px; }
        .info-card {
            border: 1px solid #e2e8f0;
            border-radius: 8px;
            overflow: hidden;
            background: #fff;
        }
        .info-card-header {
            background-color: #f8fafc;
            border-bottom: 1px solid #e2e8f0;
            padding: 9px 14px;
            font-size: 11px;
            font-weight: 700;
            color: #475569;
            text-transform: uppercase;
            letter-spacing: 0.4px;
        }
        .info-card-body {
            padding: 14px;
            font-size: 12px;
            color: #334155;
            line-height: 1.7;
        }
        .info-card-body .avatar {
            width: 44px;
            height: 44px;
            border-radius: 6px;
            object-fit: contain;
            background: #e2e8f0;
            margin-bottom: 8px;
            display: block;
        }
        .info-card-body .avatar-initials {
            width: 44px;
            height: 44px;
            border-radius: 50%;
            background: #003884;
            color: #fff;
            font-size: 18px;
            font-weight: 700;
            line-height: 44px;
            text-align: center;
            margin-bottom: 8px;
            display: inline-block;
        }
        .info-card-body strong {
            color: #0f172a;
        }
        .info-card-body .lbl {
            color: #64748b;
            font-size: 11px;
        }

        /* ── Order Summary ── */
        .summary-table {
            width: 100%;
            border-collapse: collapse;
        }
        .summary-table tr td {
            padding: 8px 4px;
            font-size: 13px;
            border-bottom: 1px dashed #e2e8f0;
            color: #475569;
        }
        .summary-table tr td:last-child {
            text-align: right;
            font-weight: 500;
            color: #0f172a;
        }
        .summary-table tr.total-row td {
            border-bottom: none;
            border-top: 2px solid #002454;
            background-color: #002454;
            color: #fff;
            font-weight: 700;
            font-size: 15px;
            padding: 12px 10px;
        }
        .summary-table tr.total-row td:first-child {
            border-radius: 6px 0 0 6px;
        }
        .summary-table tr.total-row td:last-child {
            border-radius: 0 6px 6px 0;
        }

        /* ── Items table ── */
        .items-table {
            width: 100%;
            border-collapse: collapse;
        }
        .items-table th {
            background-color: #002454;
            color: #ffffff;
            font-weight: 600;
            font-size: 11px;
            text-transform: uppercase;
            letter-spacing: 0.4px;
            padding: 10px 10px;
            text-align: left;
        }
        .items-table th:nth-child(3),
        .items-table th:nth-child(4),
        .items-table th:nth-child(5),
        .items-table th:nth-child(6) {
            text-align: right;
        }
        .items-table td {
            padding: 11px 10px;
            border-bottom: 1px solid #e2e8f0;
            font-size: 12px;
            color: #334155;
            vertical-align: middle;
        }
        .items-table td:nth-child(3),
        .items-table td:nth-child(4),
        .items-table td:nth-child(5),
        .items-table td:nth-child(6) {
            text-align: right;
        }
        .items-table tbody tr:nth-child(even) td {
            background-color: #f8fafc;
        }

        /* ── Payment + Terms (stacked) ── */
        .pt-wrap table {
            width: 100%;
            border-collapse: collapse;
        }
        .pt-left, .pt-right {
            width: 50%;
            vertical-align: top;
        }
        .pt-left { padding-right: 8px; }
        .pt-right { padding-left: 8px; }

        /* ── Footer ── */
        .email-footer {
            background-color: #f1f5f9;
            padding: 28px 24px;
            text-align: center;
            border-top: 1px solid #e2e8f0;
        }
        .footer-help-title {
            font-size: 15px;
            font-weight: 700;
            color: #334155;
            margin-bottom: 6px;
        }
        .footer-help-text {
            font-size: 13px;
            color: #64748b;
            margin-bottom: 16px;
        }
        .social-icons {
            margin: 12px 0 18px;
        }
        .social-icons a {
            display: inline-block;
            width: 32px;
            height: 32px;
            border-radius: 50%;
            line-height: 32px;
            text-align: center;
            font-size: 15px;
            margin: 0 4px;
            text-decoration: none;
            color: #fff;
        }
        .social-fb { background: #1877f2; }
        .social-tw { background: #1da1f2; }
        .social-li { background: #0a66c2; }
        .social-ig { background: linear-gradient(45deg, #f09433, #e6683c, #dc2743, #cc2366, #bc1888); }
        .footer-copy {
            font-size: 11px;
            color: #94a3b8;
            margin-top: 6px;
        }

        /* ── Responsive stacking ── */
        @media only screen and (max-width: 480px) {
            .wrapper { padding: 12px 6px; }
            .section { padding: 18px 14px; }
            .from-card, .to-card,
            .pt-left, .pt-right {
                width: 100% !important;
                display: block !important;
                padding-right: 0 !important;
                padding-left: 0 !important;
                margin-bottom: 12px;
            }
            .from-to-wrap table,
            .pt-wrap table { display: block; }
            .from-to-wrap table tr,
            .pt-wrap table tr { display: block; }
            .meta-strip td {
                display: block;
                width: 100%;
                border-left: none !important;
                border-bottom: 1px solid #e2e8f0;
            }
            .items-table th:nth-child(2),
            .items-table td:nth-child(2) { min-width: 90px; }
        }
    </style>
</head>
<body>

@php
    $totalAmount  = floatval($order->total);
    $subtotal     = 0;
    foreach ($order->items as $it) {
        $subtotal += floatval($it->price) * intval($it->quantity);
    }
    $discount     = max(0, $subtotal - $totalAmount);
    $taxableAmt   = $totalAmount / 1.18;
    $totalTax     = $totalAmount - $taxableAmt;
    $cgst         = $totalTax / 2;
    $sgst         = $totalTax / 2;
    $sym          = match(strtolower($order->currency ?? 'gbp')) {
                        'inr' => '₹',
                        'usd' => '$',
                        'eur' => '€',
                        default => '£',
                    };
    $orderDetailUrl = url('/customer/checkout/order/' . $order->id);
    $paymentMethod  = $order->stripe_payment_intent_id ? 'Stripe' : ($order->type ?? 'Online');
    $txnId          = $order->stripe_payment_intent_id ?? 'N/A';
    $paidDate       = $order->updated_at ? $order->updated_at->format('d M Y, h:i A') : $order->created_at->format('d M Y, h:i A');
    $customerInitial = strtoupper(substr($customerName ?? 'C', 0, 1));
    $shippingAddr   = is_array($order->shipping_address) ? $order->shipping_address : [];
@endphp

<div class="wrapper">
<div class="container">

    {{-- ── Header ── --}}
    <div class="header">
        @php
            $displayLogo = !empty($logoUrl) ? $logoUrl : (\App\Models\Setting::get('site_logo') ?: asset('images/logo.png'));
            $displayName = !empty($companyName) ? $companyName : \App\Models\Setting::get('site_name', 'SHNOUP');
        @endphp
        @if(!empty($displayLogo))
            <table role="presentation" border="0" cellpadding="0" cellspacing="0" align="center" style="margin: 0 auto; border-collapse: collapse;">
                <tr>
                    <td align="center" style="padding: 0; text-align: center;">
                        <img src="{{ $displayLogo }}" alt="{{ $displayName }}" width="140" style="display: block; margin: 0 auto; width: 140px; max-width: 140px; height: auto; border: 0; outline: none; text-decoration: none; -ms-interpolation-mode: bicubic;">
                    </td>
                </tr>
            </table>
        @else
            <span class="header-text">{{ $displayName }}</span>
        @endif
    </div>

    {{-- ── Intro ── --}}
    <div class="intro">
        <div class="icon-circle">📋</div>
        <h1>Thank you for your order!</h1>
        <p class="greeting">Hi {{ $customerName }},</p>
        <p class="sub">We have received your order and it is being processed.<br>Here are your order details.</p>
        <a href="{{ $orderDetailUrl }}" class="btn-view" target="_blank">View Order Details</a>
    </div>

    {{-- ── Meta strip ── --}}
    <div class="meta-strip">
        <table>
            <tr>
                <td>
                    <div class="meta-label">📄 Order ID</div>
                    <div class="meta-value">#ORD-{{ date('Y', strtotime($order->created_at)) }}-{{ str_pad($order->id, 6, '0', STR_PAD_LEFT) }}</div>
                </td>
                <td>
                    <div class="meta-label">📅 Order Date</div>
                    <div class="meta-value">{{ $order->created_at->format('d M Y, h:i A') }}</div>
                </td>
                <td>
                    <div class="meta-label">🏷 Order Status</div>
                    <div class="meta-value"><span class="badge-paid">Paid</span></div>
                </td>
            </tr>
        </table>
    </div>

    {{-- ── From / To cards ── --}}
    <div class="section">
        <div class="section-title"><span class="section-title-icon">📋</span> Company &amp; Customer Details</div>
        <div class="from-to-wrap">
            <table>
                <tr>
                    {{-- FROM --}}
                    <td class="from-card">
                        <div class="info-card">
                            <div class="info-card-header">📤 From (Company Details)</div>
                            <div class="info-card-body">
                                @if(!empty($logoUrl))
                                    <img src="{{ $logoUrl }}" alt="{{ $companyName }}" width="60" style="max-height: 40px; max-width: 80px; width: auto; height: auto; display: block; margin-bottom: 8px;">
                                @endif
                                <strong>{{ $companyName }}</strong><br>
                                {{ $companyAddress }}<br>
                                @if(!empty($companyGSTIN))
                                    <span class="lbl">GSTIN:</span> {{ $companyGSTIN }}<br>
                                @endif
                                <span class="lbl">Phone:</span> {{ $companyPhone }}<br>
                                <span class="lbl">Email:</span> {{ $companyEmail }}
                            </div>
                        </div>
                    </td>
                    {{-- TO --}}
                    <td class="to-card">
                        <div class="info-card">
                            <div class="info-card-header">📥 To (Customer Details)</div>
                            <div class="info-card-body">
                                <span class="avatar-initials">{{ $customerInitial }}</span><br>
                                <strong>{{ $customerName }}</strong><br>
                                @if(!empty($shippingAddr['address_1']))
                                    {{ $shippingAddr['address_1'] }},<br>
                                @endif
                                @if(!empty($shippingAddr['city']))
                                    {{ $shippingAddr['city'] }}
                                    @if(!empty($shippingAddr['postcode'])) – {{ $shippingAddr['postcode'] }} @endif
                                    <br>
                                @endif
                                @if(!empty($customerGSTIN))
                                    <span class="lbl">GSTIN:</span> {{ $customerGSTIN }}<br>
                                @endif
                                <span class="lbl">Phone:</span> {{ $customerPhone }}<br>
                                <span class="lbl">Email:</span> {{ $customerEmail }}
                            </div>
                        </div>
                    </td>
                </tr>
            </table>
        </div>
    </div>

    {{-- ── Order Summary ── --}}
    <div class="section">
        <div class="section-title"><span class="section-title-icon">📊</span> Order Summary</div>
        <table class="summary-table">
            <tr>
                <td>Sub Total</td>
                <td>{{ $sym }}{{ number_format($subtotal, 2) }}</td>
            </tr>
            <tr>
                <td>Discount</td>
                <td>- {{ $sym }}{{ number_format($discount, 2) }}</td>
            </tr>
            <tr>
                <td>Taxable Amount</td>
                <td>{{ $sym }}{{ number_format($taxableAmt, 2) }}</td>
            </tr>
            <tr>
                <td>CGST (9%)</td>
                <td>{{ $sym }}{{ number_format($cgst, 2) }}</td>
            </tr>
            <tr>
                <td>SGST (9%)</td>
                <td>{{ $sym }}{{ number_format($sgst, 2) }}</td>
            </tr>
            <tr class="total-row">
                <td>Total Amount</td>
                <td>{{ $sym }}{{ number_format($totalAmount, 2) }}</td>
            </tr>
        </table>
    </div>

    {{-- ── Order Items ── --}}
    <div class="section">
        <div class="section-title"><span class="section-title-icon">📦</span> Order Items</div>
        <table class="items-table">
            <thead>
                <tr>
                    <th width="5%">#</th>
                    <th width="45%">Product</th>
                    <th width="10%">Qty</th>
                    <th width="15%">Unit Price</th>
                    <th width="12%">Tax (18%)</th>
                    <th width="13%">Total</th>
                </tr>
            </thead>
            <tbody>
                @foreach($order->items as $index => $item)
                    @php
                        $productName = 'Product #' . $item->product_id;
                        $video = \App\Models\Video::find($item->product_id);
                        if (!$video) {
                            $video = \App\Models\Video::whereJsonContains('product_ids', $item->product_id)->first();
                        }
                        if ($video) {
                            $productName = $video->caption ?: ($video->title ?: $productName);
                        }
                        $unitTotal    = floatval($item->price) * intval($item->quantity);
                        $itemTaxable  = $unitTotal / 1.18;
                        $itemTax      = $unitTotal - $itemTaxable;
                        $itemUnitPrice = $itemTaxable / max(1, intval($item->quantity));
                    @endphp
                    <tr>
                        <td>{{ $index + 1 }}</td>
                        <td><strong>{{ $productName }}</strong></td>
                        <td>{{ $item->quantity }}</td>
                        <td>{{ $sym }}{{ number_format($itemUnitPrice, 2) }}</td>
                        <td>{{ $sym }}{{ number_format($itemTax, 2) }}</td>
                        <td><strong>{{ $sym }}{{ number_format($unitTotal, 2) }}</strong></td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>

    {{-- ── Payment Details + Terms ── --}}
    <div class="section" style="border-bottom: none;">
        <div class="pt-wrap">
            <table>
                <tr>
                    {{-- Payment Details --}}
                    <td class="pt-left">
                        <div class="info-card">
                            <div class="info-card-header">💳 Payment Details</div>
                            <div class="info-card-body" style="font-size: 12px;">
                                <table style="width:100%; border-collapse:collapse;">
                                    <tr>
                                        <td style="padding:4px 0; color:#64748b; width:48%;">Payment Status</td>
                                        <td style="padding:4px 0; text-align:right;"><span style="background:#dcfce7; color:#166534; padding:2px 8px; border-radius:20px; font-size:11px; font-weight:700;">Paid</span></td>
                                    </tr>
                                    <tr>
                                        <td style="padding:4px 0; color:#64748b;">Payment Method</td>
                                        <td style="padding:4px 0; text-align:right; font-weight:600; color:#0f172a;">{{ $paymentMethod }}</td>
                                    </tr>
                                    <tr>
                                        <td style="padding:4px 0; color:#64748b;">Transaction ID</td>
                                        <td style="padding:4px 0; text-align:right; font-size:10px; color:#334155; word-break:break-all;">{{ $txnId }}</td>
                                    </tr>
                                    <tr>
                                        <td style="padding:4px 0; color:#64748b;">Payment Date</td>
                                        <td style="padding:4px 0; text-align:right; font-size:11px; color:#334155;">{{ $paidDate }}</td>
                                    </tr>
                                    <tr>
                                        <td style="padding:4px 0; color:#64748b;">Amount Paid</td>
                                        <td style="padding:4px 0; text-align:right; font-weight:700; color:#16a34a; font-size:14px;">{{ $sym }}{{ number_format($totalAmount, 2) }}</td>
                                    </tr>
                                </table>
                            </div>
                        </div>
                    </td>
                    {{-- Terms --}}
                    <td class="pt-right">
                        <div class="info-card">
                            <div class="info-card-header">📜 Terms &amp; Conditions</div>
                            <div class="info-card-body" style="font-size: 12px; color:#64748b;">
                                <ul style="margin:0; padding-left:14px; line-height:1.8;">
                                    <li>Goods once sold will not be taken back.</li>
                                    <li>Payment is due within the mentioned due date.</li>
                                    <li>Subject to Surat jurisdiction only.</li>
                                    <li>Thank you for your trust in Shnoup!</li>
                                </ul>
                            </div>
                        </div>
                    </td>
                </tr>
            </table>
        </div>
    </div>

    {{-- ── Footer ── --}}
    <div class="email-footer">
        <div class="footer-help-title">🎧 Need Help?</div>
        <div class="footer-help-text">
            We're here to help you.<br>
            Email: <a href="mailto:{{ $companyEmail }}" style="color:#003884;">{{ $companyEmail }}</a>
            &nbsp;|&nbsp; Phone: {{ $companyPhone }}
        </div>
        <div class="social-icons">
            <span style="font-size:12px; color:#64748b; display:block; margin-bottom:6px;">Follow us on</span>
            <a class="social-fb" href="#" title="Facebook">f</a>
            <a class="social-tw" href="#" title="Twitter" style="font-style:italic;">t</a>
            <a class="social-li" href="#" title="LinkedIn">in</a>
            <a class="social-ig" href="#" title="Instagram">ig</a>
        </div>
        <div class="footer-copy">
            &copy; {{ date('Y') }} {{ $companyName }}. All rights reserved.<br>
            {{ $companyAddress }}
        </div>
    </div>

</div>{{-- /container --}}
</div>{{-- /wrapper --}}

</body>
</html>
