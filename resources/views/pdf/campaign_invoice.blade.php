<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Campaign Invoice #INV-CAMP-{{ date('Y', strtotime($campaign->created_at)) }}-{{ str_pad($campaign->id, 6, '0', STR_PAD_LEFT) }}</title>
    <style>
        @page {
            margin: 15px;
        }
        body {
            font-family: 'Helvetica Neue', Helvetica, Arial, sans-serif;
            color: #1f2937;
            font-size: 9px;
            line-height: 1.25;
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
            font-size: 18px;
            font-weight: 800;
            color: #000;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            margin-bottom: 2px;
        }
        .tax-invoice-meta {
            font-size: 8.5px;
            color: #4b5563;
        }
        .paid-badge {
            background-color: #003884;
            color: #ffffff;
            padding: 4px 18px;
            border-radius: 4px;
            font-weight: bold;
            font-size: 11px;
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
            width: 33.33%;
            vertical-align: top;
            padding: 0 4px;
        }
        .info-col-td:first-child { padding-left: 0; }
        .info-col-td:last-child { padding-right: 0; }
        
        .info-box {
            border: 1px solid #d1d5db;
            border-radius: 6px;
            background-color: #ffffff;
            padding: 0 0 6px 0;
            height: 110px;
            min-height: 110px;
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
        .info-box-body {
            padding: 0 8px;
        }
        .info-box-title {
            font-weight: bold;
            color: #111827;
            font-size: 10px;
            margin-bottom: 4px;
        }
        .info-text-row {
            font-size: 8.5px;
            color: #4b5563;
            margin-bottom: 2px;
        }

        /* Invoice Summary Card */
        .summary-box {
            border: 1px solid #d1d5db;
            border-radius: 6px;
            background-color: #ffffff;
            height: 110px;
            min-height: 110px;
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
            font-size: 8.5px;
            color: #4b5563;
        }
        .summary-calc-table tr.total-row td {
            background-color: #003884;
            color: #ffffff;
            font-weight: bold;
            font-size: 10.5px;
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
            font-size: 8.5px;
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
            font-size: 8.5px;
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
            min-height: 60px;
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
            font-size: 8px;
            color: #4b5563;
            line-height: 1.35;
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
    font-size: 7.5px;
    color: #6b7280;
    line-height: 1.3;
    margin-bottom: 6px;
}

.wavy-footer {
    width: 100%;
    height: 8px;
    background: #003884;
}
    </style>
</head>
<body>

@php
    $vatAmount    = floatval($campaign->vat_amount ?? 0);
    $totalAmount  = floatval($campaign->budget);
    $subtotal     = $totalAmount - $vatAmount;
    $vatRate      = \App\Models\Setting::get('invoice_vat_rate', '20');
    $vatType      = strtolower(\App\Models\Setting::get('invoice_vat_type', 'percentage'));
    $currencySymbol = '£'; // Campaigns run in GBP on this platform
    $paymentMethod  = 'Online (Stripe)';
    $sellerName     = $seller->name;
    $sellerEmail    = $seller->email;
    $sellerBusiness = $seller->dokan_custom_business_name ?: ($seller->dokan_store_name ?: '');
@endphp

<div class="container">
    <!-- Top Header -->
    <table class="top-header-table">
        <tr>
            <!-- Brand Logo -->
            <td width="50%" style="vertical-align: middle;">
                @if(!empty($logoBase64))
                    <img src="{{ $logoBase64 }}" style="max-height: 38px; max-width: 130px; object-fit: contain;" />
                @else
                    <div style="font-size: 20px; font-weight: 800; color: #003884; letter-spacing: 0.5px;">{{ $companyName }}</div>
                @endif
            </td>
            <!-- Invoice Meta Details -->
            <td width="50%" style="text-align: right;">
                <div class="tax-invoice-title">Ad Campaign Invoice</div>
                <div class="tax-invoice-meta">
                    <strong>Invoice No:</strong> INV-CAMP-{{ date('Y', strtotime($campaign->created_at)) }}-{{ str_pad($campaign->id, 6, '0', STR_PAD_LEFT) }}<br>
                    <strong>Invoice Date:</strong> {{ $campaign->created_at->format('d M Y') }}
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
                    <div class="box-header">From</div>
                    <div class="info-box-body">
                        <div class="info-box-title">{{ $companyName }}</div>
                        <div class="info-text-row">{{ $companyAddress }}</div>
                        <div style="margin-top: 6px; border-top: 1px solid #f3f4f6; padding-top: 4px;">
                            @if(!empty($companyEmail))
                                <div class="info-text-row"><strong>Email:</strong> {{ $companyEmail }}</div>
                            @endif
                            @if(!empty($vatNumber))
                                <div class="info-text-row"><strong>VAT ID:</strong> {{ $vatNumber }}</div>
                            @endif
                        </div>
                    </div>
                </div>
            </td>
            <!-- To Box -->
            <td class="info-col-td">
                <div class="info-box">
                    <div class="box-header">Bill To (Seller)</div>
                    <div class="info-box-body">
                        <div class="info-box-title">{{ $sellerName }}</div>
                        @if(!empty($sellerBusiness))
                            <div class="info-text-row"><strong>Business:</strong> {{ $sellerBusiness }}</div>
                        @endif
                        <div style="margin-top: 6px; border-top: 1px solid #f3f4f6; padding-top: 4px;">
                            <div class="info-text-row"><strong>Email:</strong> {{ $sellerEmail }}</div>
                            @if(!empty($seller->phone))
                                <div class="info-text-row"><strong>Phone:</strong> {{ $seller->phone }}</div>
                            @endif
                            @if(!empty($seller->dokan_custom_tax_id))
                                <div class="info-text-row"><strong>Tax ID:</strong> {{ $seller->dokan_custom_tax_id }}</div>
                            @endif
                        </div>
                    </div>
                </div>
            </td>
            <!-- Summary Box -->
            <td class="info-col-td">
                <div class="summary-box">
                    <div class="summary-box-header">Invoice Summary</div>
                    <table class="summary-calc-table" style="margin-top: 4px;">
                        <tr>
                            <td>Sub Total</td>
                            <td style="text-align: right;">{{ $currencySymbol }}{{ number_format($subtotal, 2) }}</td>
                        </tr>
                        @if($vatAmount > 0)
                        <tr>
                            <td>VAT ({{ $vatRate }}{{ $vatType === 'percentage' ? '%' : ' fixed' }})</td>
                            <td style="text-align: right;">{{ $currencySymbol }}{{ number_format($vatAmount, 2) }}</td>
                        </tr>
                        @endif
                    </table>

                    <div style="position: absolute; bottom: 0; left: 0; right: 0; background-color: #003884; padding: 5px 8px; border-bottom-left-radius: 5px; border-bottom-right-radius: 5px;">
                        <table style="width: 100%; border-collapse: collapse; margin: 0; padding: 0;">
                            <tr>
                                <td style="color: #ffffff; font-weight: bold; font-size: 10px; padding: 0; border: none; background: transparent;">TOTAL</td>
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
                    <div class="mid-box-header">Campaign Details</div>
                    <table class="mid-box-table" style="margin-top: 3px;">
                        <tr>
                            <td width="35%"><strong>Campaign ID</strong></td>
                            <td width="5%">:</td>
                            <td>CAMP-{{ $campaign->id }}</td>
                        </tr>
                        <tr>
                            <td><strong>Name</strong></td>
                            <td>:</td>
                            <td>{{ $campaign->name ?: 'Ad Boost #' . $campaign->id }}</td>
                        </tr>
                        <tr>
                            <td><strong>Active Period</strong></td>
                            <td>:</td>
                            <td>{{ $campaign->start_date ? $campaign->start_date->format('d M Y') : '—' }} to {{ $campaign->end_date ? $campaign->end_date->format('d M Y') : '—' }}</td>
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
                            <td><strong>Method</strong></td>
                            <td>:</td>
                            <td>{{ $paymentMethod }}</td>
                        </tr>
                        <tr>
                            <td><strong>Amount Paid</strong></td>
                            <td>:</td>
                            <td><strong style="color: #16a34a;">{{ $currencySymbol }}{{ number_format($totalAmount, 2) }}</strong></td>
                        </tr>
                        <tr>
                            <td><strong>Payment Date</strong></td>
                            <td>:</td>
                            <td>{{ $campaign->updated_at ? $campaign->updated_at->format('d M Y, H:i') : $campaign->created_at->format('d M Y, H:i') }}</td>
                        </tr>
                        @if(!empty($campaign->stripe_session_id))
                        <tr>
                            <td><strong>Payment ID</strong></td>
                            <td>:</td>
                            <td style="font-size: 7.5px; word-break: break-all;">{{ $campaign->stripe_session_id }}</td>
                        </tr>
                        @endif
                        @php
                            $orderRecord = \App\Models\Order::where('stripe_session_id', $campaign->stripe_session_id)->first();
                        @endphp
                        @if($orderRecord)
                        <tr>
                            <td><strong>Order ID</strong></td>
                            <td>:</td>
                            <td>#{{ $orderRecord->id }}</td>
                        </tr>
                        @endif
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
                <th width="10%">#</th>
                <th width="70%">Plan Description</th>
                <th width="20%" style="text-align: right;">Total</th>
            </tr>
        </thead>
        <tbody>
            <tr>
                <td>1</td>
                <td>
                    <strong>{{ $planDetails['name'] ?? 'Video Boost Campaign' }}</strong><br>
                    <small style="color: #4b5563;">{{ $planDetails['description'] ?? 'Discoverability boost for videos.' }}</small>
                </td>
                <td style="text-align: right;"><strong>{{ $currencySymbol }}{{ number_format($totalAmount, 2) }}</strong></td>
            </tr>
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
                        This campaign provides increased video engagement and search ranking.
                    </div>
                </div>
            </td>
            <td class="notes-terms-td">
                <div class="notes-terms-box">
                    <div class="notes-terms-title">Terms &amp; Conditions</div>
                    <div class="notes-terms-content">
                        Campaign budgets are non-refundable once the boosting period has started.
                    </div>
                </div>
            </td>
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
