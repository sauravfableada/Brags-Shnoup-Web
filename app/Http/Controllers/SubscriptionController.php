<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\SubscriptionPackage;
use App\Services\StripeService;
use App\Services\NotificationService;

class SubscriptionController extends Controller
{
    // GET /vendor/subscription
    public function getSubscription(Request $request)
    {
        $user = $request->user();
        // $active = ($user->vendor_subscription_active === 'yes' || $user->vendor_subscription_active === 'active');
        $isExpired = false;
        if ($user->vendor_subscription_expiry && now()->gt($user->vendor_subscription_expiry)) {
            $isExpired = true;
        }

        $active = ($user->vendor_subscription_active === 'yes' || $user->vendor_subscription_active === 'active') && !$isExpired;

        $latestSubscriptionOrder = Order::where('user_id', $user->id)
            ->where('type', 'subscription')
            ->where('status', 'completed')
            ->orderBy('created_at', 'desc')
            ->first();

        $packageId = null;
        $package = null;
        $computedExpiry = null;

        if ($latestSubscriptionOrder) {
            $latestItem = OrderItem::where('order_id', $latestSubscriptionOrder->id)
                ->orderBy('id', 'desc')
                ->first();

            if ($latestItem) {
                $packageId = intval($latestItem->product_id);
                $package = SubscriptionPackage::find($packageId);
            }

            if ($package) {
                $computedExpiry = $latestSubscriptionOrder->created_at->copy();
                $period = max(1, intval($package->period));

                switch ($package->period_type) {
                    case 'day':
                        $computedExpiry->addDays($period);
                        break;
                    case 'week':
                        $computedExpiry->addWeeks($period);
                        break;
                    case 'month':
                        $computedExpiry->addMonths($period);
                        break;
                    default:
                        $computedExpiry->addYears($period);
                        break;
                }
            } else {
                $computedExpiry = $latestSubscriptionOrder->created_at->copy()->addYear();
            }
        }

        $expiryValue = $user->vendor_subscription_expiry;
        if ($computedExpiry && (!$expiryValue || $computedExpiry->gt($expiryValue))) {
            $expiryValue = $computedExpiry;
        }

        // $planName = $user->vendor_subscription_plan ?: ($package ? $package->name : 'None');
        
        // $status = 'inactive';
        // if ($active) {
        $hasPriorSub = $latestSubscriptionOrder || !empty($user->vendor_subscription_plan) || $user->vendor_subscription_active === 'cancelled' || $isExpired;

        $planName = $user->vendor_subscription_plan ?: ($package ? $package->name : 'SHNOUP Business');
        if ($isExpired) {
            $status = 'Expired';
        } elseif ($active) {
            $status = 'active';
        } elseif ($user->vendor_subscription_active === 'cancelled') {
            $status = 'Cancelled';
        } else {
            $status = 'inactive';
        }

        $expires = $expiryValue ? $expiryValue->format('Y-m-d H:i:s') : null;

        if ($latestSubscriptionOrder && $active && (($user->vendor_subscription_active !== 'active' && $user->vendor_subscription_active !== 'cancelled') || empty($user->vendor_subscription_plan) || empty($user->vendor_subscription_expiry))) {
            $user->update([
                'vendor_subscription_active' => $user->vendor_subscription_active === 'cancelled' ? 'cancelled' : 'active',
                'vendor_subscription_plan' => $planName,
                'vendor_subscription_expiry' => $expiryValue,
            ]);
        }

        $latestOrderTotal = $latestSubscriptionOrder ? floatval($latestSubscriptionOrder->total) : 0.0;
        if ($latestOrderTotal > 0) {
            $priceIncl = $latestOrderTotal;
            $priceExcl = round($latestOrderTotal / 1.20, 2);
            $taxAmount = round($latestOrderTotal - $priceExcl, 2);
        } else {
            $isRenewalPlan = str_contains(strtolower($planName), 'renewal') || $hasPriorSub;
            $priceExcl = $isRenewalPlan ? 300.00 : 150.00;
            $taxAmount = $isRenewalPlan ? 60.00 : 30.00;
            $priceIncl = $isRenewalPlan ? 360.00 : 180.00;
        }

        return response()->json([
            'status'  => 'success',
            'data'    => [
                // 'id'           => $user->id,
                // 'vendor_id'    => $user->id,
                // 'package_id'   => $packageId,
                // 'package_name' => $planName,
                // 'status'       => $status,
                // 'active'       => $active,
                // 'expires_at'   => $expires,
                // // Keep the original keys as well for backward compatibility if needed
                // 'plan'         => $planName,
                // 'expires'      => $expires,
                'id'            => $user->id,
                'vendor_id'     => $user->id,
                'package_id'    => $packageId,
                'package_name'  => $planName,
                'status'        => $status,
                'active'        => $active,
                'is_expired'    => $isExpired,
                'has_prior_sub' => $hasPriorSub,
                'price_excl'    => $priceExcl,
                'tax_amount'    => $taxAmount,
                'price_incl'    => $priceIncl,
                'expires_at'    => $expires,
                'plan'          => $planName,
                'expires'       => $expires,
            ]
        ], 200);
    }

    // GET /vendor/subscription/packs
    public function getPacks(Request $request)
    {
        // Auto-seed single SHNOUP Business pack if subscription_packages table is empty
        if (SubscriptionPackage::count() === 0) {
            SubscriptionPackage::create([
                'name'              => 'SHNOUP Business',
                'short_description' => 'Founding Business Offer (£150 + VAT for your first year).',
                'description'       => "Founding Business Offer\n£150 + VAT for your first year.\nRenews at prevailing annual membership fee (currently £300 + VAT per year).",
                'price'             => 150.00,
                'price_excl_tax'    => 150.00,
                'price_incl_tax'    => 180.00,
                'tax_amount'        => 30.00,
                'currency'          => 'GBP',
                'period'            => 1,
                'period_type'       => 'year',
                'duration_label'    => '1 year',
                'product_limit'     => 999999,
                'featured_limit'    => 50,
                'commission_rate'   => 0.00,
                'commission_type'   => 'percentage',
                'status'            => true,
            ]);
        }

        $user = $request->user();
        if (!$user && $request->filled('user_id')) {
            $user = User::find(intval($request->input('user_id')));
        }

        $hasPriorSub = false;
        if ($user) {
            $hasPriorSub = Order::where('user_id', $user->id)
                ->where('type', 'subscription')
                ->where('status', 'completed')
                ->exists() || !empty($user->vendor_subscription_plan) || $user->vendor_subscription_active === 'cancelled' || ($user->vendor_subscription_expiry && now()->gt($user->vendor_subscription_expiry));
        }

        // Determine UK business status via user model or request location inputs
        $isUk = false;
        if ($user) {
            $isUk = isUkBusiness($user);
        }

        if (!$isUk && ($request->filled('country') || $request->filled('company_location') || $request->filled('vat_location'))) {
            $reqCountry = strtolower(trim((string) $request->input('country', $request->input('company_location', ''))));
            $reqVatLoc  = strtolower(trim((string) $request->input('vat_location', '')));
            $ukTerms    = ['united kingdom', 'uk', 'gb', 'great britain', 'england', 'scotland', 'wales', 'northern ireland'];
            if (in_array($reqCountry, $ukTerms) || in_array($reqVatLoc, $ukTerms)) {
                $isUk = true;
            }
        }

        $basePrice = $hasPriorSub ? 300.00 : 150.00;
        $taxRate = $isUk ? 0.20 : 0.0;
        $taxName = $isUk ? 'VAT (20%)' : 'No UK VAT';
        $taxAmount = $basePrice * $taxRate;
        $totalPrice = $basePrice + $taxAmount;

        $termsHtml = "
<h3>Before You Pay</h3>
<p>By submitting your application and making payment:</p>
<ul>
<li>Your " . ($hasPriorSub ? 'annual renewal' : 'first-year') . " SHNOUP Business membership fee is £" . number_format($basePrice, 0) . " GBP plus any applicable taxes.</li>
<li>Any applicable VAT/tax should be calculated based on the business and tax information provided during registration.</li>
<li>Payment is taken when the application is submitted.</li>
<li>Your application will be reviewed before your SHNOUP Business account is activated.</li>
<li>Payment does not guarantee that your application will be approved.</li>
<li>Brags & Partners Ltd reserves the right, at its discretion, to approve or decline any SHNOUP Business application and is not required to provide a reason for its decision.</li>
<li>If your application is declined, your payment will be refunded in full.</li>
<li>If approved, your membership will automatically renew annually at the prevailing annual membership fee at the time of renewal, plus any applicable taxes, unless cancelled at least 7 days before your renewal date.</li>
<li>The annual membership fee may change at the discretion of Brags & Partners Ltd.</li>
<li>Membership fees are non-refundable once an application has been approved, subject to applicable law.</li>
<li>SHNOUP Business accounts must continue to comply with SHNOUP’s Terms & Conditions, Terms of Service, platform policies and eligibility requirements.</li>
</ul>";

        $packages = SubscriptionPackage::where('status', true)
            ->orderBy('id', 'asc')
            ->get()
            ->map(function (SubscriptionPackage $package) use ($hasPriorSub, $basePrice, $taxRate, $taxName, $taxAmount, $totalPrice, $termsHtml, $isUk, $user) {
                return [
                    'pack_id'           => $package->id,
                    'name'              => $package->name,
                    'badge'             => $hasPriorSub ? 'Annual Membership Renewal' : 'Founding Business Offer',
                    'short_description' => $hasPriorSub ? 'Annual Membership Renewal' : 'Founding Business Offer',
                    'description'       => $hasPriorSub ? 'Annual Membership Renewal' : 'Founding Business Offer',
                    'price'             => $basePrice,
                    'price_incl_tax'    => $totalPrice,
                    'price_excl_tax'    => $basePrice,
                    'tax_amount'        => $taxAmount,
                    'tax_name'          => $taxName,
                    'tax_rate'          => $taxRate,
                    'is_uk_business'    => $isUk,
                    'company_location'  => $user ? ($user->country ?: 'N/A') : 'N/A',
                    'vat_location'      => $user ? ($user->vat_location ?: 'N/A') : 'N/A',
                    'is_renewal'        => $hasPriorSub,
                    'terms_html'        => $termsHtml,
                    'currency'          => strtoupper($package->currency ?: 'GBP'),
                    'period'            => (int) $package->period,
                    'period_type'       => $package->period_type ?: 'year',
                    'duration_label'    => $package->duration_label ?: trim($package->period . ' ' . $package->period_type),
                    'annual_renewal'    => 'Currently £300.00 + VAT',
                    'product_limit'     => 'unlimited',
                    'featured_limit'    => 'unlimited',
                    'commission_rate'   => $package->commission_rate !== null ? (float) $package->commission_rate : 0.0,
                    'commission_type'   => $package->commission_type ?: 'percentage',
                    'status'            => (bool) $package->status,
                ];
            })
            ->values()
            ->all();

        return response()->json([
            'status'  => 'success',
            'message' => 'Subscription packs retrieved.',
            'data'    => $packages,
        ], 200);
    }

    // POST /vendor/subscription/checkout
    public function checkout(Request $request)
    {
        $user = $request->user();
        
        $hasPriorSub = Order::where('user_id', $user->id)
            ->where('type', 'subscription')
            ->where('status', 'completed')
            ->exists() || !empty($user->vendor_subscription_plan) || $user->vendor_subscription_active === 'cancelled' || ($user->vendor_subscription_expiry && now()->gt($user->vendor_subscription_expiry));

        if ($hasPriorSub) {
            $planName = 'SHNOUP Business (Annual Renewal)';
            $basePrice = 300.00;
        } else {
            $planName = 'SHNOUP Business (Founding Offer)';
            $basePrice = 150.00;
        }

        $isUk = isUkBusiness($user);
        $taxRate = $isUk ? 0.20 : 0.0;
        $taxAmount = $basePrice * $taxRate;
        $totalPrice = $basePrice + $taxAmount;

        $currency = 'gbp';

        // Explicit line items for Stripe Checkout
        $lineItems = [
            [
                'price_data' => [
                    'currency' => $currency,
                    'product_data' => [
                        'name' => $planName,
                        'description' => 'SHNOUP Business Membership Fee',
                    ],
                    'unit_amount' => intval(round($basePrice * 100)),
                ],
                'quantity' => 1,
            ]
        ];

        if ($isUk && $taxAmount > 0) {
            $lineItems[] = [
                'price_data' => [
                    'currency' => $currency,
                    'product_data' => [
                        'name' => 'UK VAT (20%)',
                        'description' => '20% UK Value Added Tax',
                    ],
                    'unit_amount' => intval(round($taxAmount * 100)),
                ],
                'quantity' => 1,
            ];
        }

        // Create Stripe checkout session
        $successScheme = $request->input('success_scheme') ?: 'shnoup';
        $successUrl = url('/subscription/success?scheme=' . urlencode($successScheme) . '&session_id={CHECKOUT_SESSION_ID}');
        $cancelUrl = url('/subscription/cancel?scheme=' . urlencode($successScheme));

        $sessionRes = StripeService::request('/v1/checkout/sessions', [
            'line_items' => $lineItems,
            'mode' => 'payment',
            'success_url' => $successUrl,
            'cancel_url' => $cancelUrl,
            'metadata' => [
                'wp_user_id' => $user->id,
                // 'pack_id'    => $packId,
                'pack_id'    => 1,
                'package_name' => $planName,
                'package_price' => $totalPrice,
                'package_currency' => strtoupper($currency),
                // 'package_period' => $package->period,
                // 'package_period_type' => $package->period_type,
                'package_period' => 1,
                'package_period_type' => 'year',
            ],
            'payment_intent_data' => [
                'metadata' => [
                    'wp_user_id' => $user->id,
                    // 'pack_id'    => $packId,
                    'pack_id'    => 1,
                    'package_name' => $planName,
                    'package_price' => $totalPrice,
                    'package_currency' => strtoupper($currency),
                    // 'package_period' => $package->period,
                    // 'package_period_type' => $package->period_type,
                    'package_period' => 1,
                    'package_period_type' => 'year',
                ],
            ],
        ]);

        if (isset($sessionRes['error'])) {
            return response()->json([
                'status'  => 'error',
                'message' => $sessionRes['message'],
            ], 500);
        }

        return response()->json([
            'status'      => 'success',
            'payment_url' => $sessionRes['url'],
            'session_id'  => $sessionRes['id'],
        ], 200);
    }

    // GET /vendor/subscription/verify-session
    public function verifySession(Request $request)
    {
        $user = $request->user();
        $sessionId = $request->input('session_id');

        if (empty($sessionId)) {
            return response()->json([
                'status'  => 'error',
                'message' => 'session_id parameter is required.',
            ], 400);
        }

        $sessionRes = StripeService::request('/v1/checkout/sessions/' . $sessionId, [], 'GET');

        if (isset($sessionRes['error'])) {
            return response()->json([
                'status'  => 'error',
                'message' => $sessionRes['message'],
            ], 500);
        }

        $paymentStatus = $sessionRes['payment_status'] ?? 'unpaid';
        $metadata = $sessionRes['metadata'] ?? [];
        $userId = intval($metadata['wp_user_id'] ?? 0);
        $packId = intval($metadata['pack_id'] ?? 1);
        $package = SubscriptionPackage::find($packId);

        \Illuminate\Support\Facades\Log::info("verifySession: sessionId={$sessionId}, paymentStatus={$paymentStatus}, metadataUserId={$userId}, authUserId=" . ($user ? $user->id : 'null'));

        if ($paymentStatus === 'paid' && intval($userId) === intval($user->id)) {
            $planName = $package ? $package->name : ($metadata['package_name'] ?? 'Subscription Plan');
            $price = $package ? (float) $package->price : floatval($metadata['package_price'] ?? 0);
            $currency = $package ? strtoupper($package->currency ?: 'GBP') : strtoupper($metadata['package_currency'] ?? 'GBP');

            $expiry = now();
            if ($package) {
                $period = max(1, intval($package->period));
                switch ($package->period_type) {
                    case 'day':
                        $expiry->addDays($period);
                        break;
                    case 'week':
                        $expiry->addWeeks($period);
                        break;
                    case 'month':
                        $expiry->addMonths($period);
                        break;
                    default:
                        $expiry->addYears($period);
                        break;
                }
            } elseif (!empty($metadata['package_period']) && !empty($metadata['package_period_type'])) {
                $period = max(1, intval($metadata['package_period']));
                switch ($metadata['package_period_type']) {
                    case 'day':
                        $expiry->addDays($period);
                        break;
                    case 'week':
                        $expiry->addWeeks($period);
                        break;
                    case 'month':
                        $expiry->addMonths($period);
                        break;
                    default:
                        $expiry->addYears($period);
                        break;
                }
            } else {
                $expiry->addYear();
            }

            $user->update([
                'vendor_subscription_active' => 'active',
                'vendor_subscription_plan' => $planName,
                'vendor_subscription_expiry' => $expiry,
            ]);

            // Save order history
            $order = Order::create([
                'user_id' => $user->id,
                'status' => 'completed',
                'total' => $price,
                'currency' => $currency,
                'stripe_session_id' => $sessionId,
                'type' => 'subscription',
            ]);

            OrderItem::create([
                'order_id' => $order->id,
                'product_id' => $packId,
                'quantity' => 1,
                'price' => $order->total,
            ]);

            return response()->json([
                'status'  => 'success',
                'message' => 'Subscription active.',
                'data'    => [
                    'active'  => true,
                    'plan'    => $planName,
                    'expires' => $expiry->format('Y-m-d'),
                ]
            ], 200);
        }

        return response()->json([
            'status'  => 'pending',
            'message' => 'Payment status is: ' . $paymentStatus,
        ], 200);
    }

    // POST /vendor/subscription/verify-receipt (receipt confirmation)
    public function verifyReceipt(Request $request)
    {
        return response()->json([
            'status'  => 'success',
            'message' => 'Receipt verification completed.',
        ], 200);
    }

    // POST /vendor/subscription/cancel
    public function cancel(Request $request)
    {
        $user = $request->user();
        $user->update([
            'vendor_subscription_active' => 'cancelled',
            'vendor_subscription_expiry' => now(),
        ]);

        return response()->json([
            'status'  => 'success',
            'message' => 'Subscription cancelled successfully.',
        ], 200);
    }

    // GET /vendor/subscription/history
    public function history(Request $request)
    {
        $user = $request->user();
        $orders = Order::where('user_id', $user->id)->where('type', 'subscription')->orderBy('created_at', 'desc')->get();
        $campaignOrders = Order::where('user_id', $user->id)->where('type', 'campaign')->orderBy('created_at', 'desc')->get();

        $data = [];
        foreach ($orders as $order) {
            $data[] = [
                'order_id' => $order->id,
                'type'     => $order->type,
                'status'   => $order->status,
                'total'    => $order->total,
                'currency' => $order->currency,
                'date'     => $order->created_at->format('Y-m-d H:i:s'),
                'invoice_url' => url('/invoices/' . $order->id . '?download=1'),
            ];
        }

        $boostPlanInvoices = [];
        foreach ($campaignOrders as $order) {
            $boostPlanInvoices[] = [
                'order_id' => $order->id,
                'type'     => $order->type,
                'status'   => $order->status,
                'total'    => $order->total,
                'currency' => $order->currency,
                'date'     => $order->created_at->format('Y-m-d H:i:s'),
                'invoice_url' => url('/invoices/' . $order->id . '?download=1'),
            ];
        }

        return response()->json([
            'status' => 'success',
            'data'   => [
                'subscription_invoice' => $data,
                'boostplan_invoice'    => $boostPlanInvoices,
            ],
        ], 200);
    }

    // GET /vendor/subscription/invoice/{order_id}
    public function getInvoice(Request $request, $orderId)
    {
        $user = $request->user();
        $order = Order::where('id', intval($orderId))->where('user_id', $user->id)->first();

        if (!$order) {
            return response()->json([
                'status'  => 'error',
                'message' => 'Invoice not found.',
            ], 404);
        }

        return response()->json([
            'status'  => 'success',
            'data'    => [
                'order_id'    => $order->id,
                'invoice_url' => url('/invoices/' . $order->id . '?download=1'),
            ]
        ], 200);
    }

    // GET /vendor/membership
    public function getMembership(Request $request)
    {
        $user = $request->user();
        $active = $user->isSubscriptionActive();

        return response()->json([
            'status'  => 'success',
            'data'    => [
                'active'  => $active,
                'plan'    => $user->vendor_subscription_plan ?: 'SHNOUP Business Annual Plan',
                'expires' => $user->vendor_subscription_expiry ? $user->vendor_subscription_expiry->format('Y-m-d') : null,
            ]
        ], 200);
    }

    // POST /vendor/membership/cancel
    public function cancelMembership(Request $request)
    {
        return $this->cancel($request);
    }
}
