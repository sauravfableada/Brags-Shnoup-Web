<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Video;
use App\Models\User;
use App\Models\Coupon;
use App\Services\StripeService;
use App\Services\NotificationService;
use App\Models\Setting;
use Barryvdh\DomPDF\Facade\Pdf;

class CheckoutController extends Controller
{
    // GET /customer/coupons
    public function listCoupons(Request $request)
    {
        $now = now();
        $coupons = Coupon::where('status', 'active')
            ->where('start_date', '<=', $now)
            ->where('end_date', '>=', $now)
            ->get();

        return response()->json([
            'status' => 'success',
            'data' => $coupons
        ]);
    }

    // POST /customer/checkout/apply-coupon
    public function applyCoupon(Request $request)
    {
        $user = $request->user();
        $code = $request->input('code');
        $cartTotal = floatval($request->input('cart_total', 0));

        // If code is empty but parameter is passed, we interpret this as "remove coupon"
        if ($request->has('code') && empty($code)) {
            if ($user) {
                $user->update(['applied_coupon' => null]);
            }
            return response()->json([
                'status' => 'success',
                'message' => 'Coupon removed successfully.',
                'data' => [
                    'code' => null,
                    'discount_type' => 'percentage',
                    'discount_value' => 0.00,
                    'discount_amount' => 0.00,
                    'new_total' => round($cartTotal, 2),
                    'cart_total' => round($cartTotal, 2),
                ]
            ], 200);
        }

        // Support removing a specific coupon code if requested
        if ($user && !empty($code) && ($request->input('action') === 'remove' || $request->boolean('remove'))) {
            $currentCoupons = array_filter(array_map('trim', explode(',', $user->applied_coupon ?: '')));
            $currentCoupons = array_diff($currentCoupons, [$code]);
            $newVal = !empty($currentCoupons) ? implode(',', $currentCoupons) : null;
            $user->update(['applied_coupon' => $newVal]);

            return response()->json([
                'status' => 'success',
                'message' => 'Coupon removed successfully.',
                'data' => [
                    'code' => null,
                    'discount_type' => 'percentage',
                    'discount_value' => 0.00,
                    'discount_amount' => 0.00,
                    'new_total' => round($cartTotal, 2),
                    'cart_total' => round($cartTotal, 2),
                ]
            ], 200);
        }

        if (empty($code)) {
            return response()->json([
                'status' => 'error',
                'message' => 'Coupon code is required.',
            ], 400);
        }

        if ($cartTotal <= 0) {
            return response()->json([
                'status' => 'error',
                'message' => 'Cart total must be greater than zero.',
            ], 400);
        }

        $coupon = Coupon::where('code', $code)->first();

        if (!$coupon) {
            return response()->json([
                'status' => 'error',
                'message' => 'Invalid coupon code.',
            ], 404);
        }

        if (!$coupon->isActive()) {
            return response()->json([
                'status' => 'error',
                'message' => 'This coupon has expired.',
            ], 400);
        }

        $discountAmount = 0;
        if ($coupon->discount_type === 'percentage') {
            $discountAmount = ($cartTotal * $coupon->discount_value) / 100;
        } else {
            $discountAmount = $coupon->discount_value;
        }

        // Prevent discount from being greater than cart total
        if ($discountAmount > $cartTotal) {
            $discountAmount = $cartTotal;
        }

        $newTotal = $cartTotal - $discountAmount;

        // Persist coupon to authenticated user (supports multiple applied coupons as comma-separated list)
        if ($user) {
            $currentCoupons = array_filter(array_map('trim', explode(',', $user->applied_coupon ?: '')));
            if (!in_array($coupon->code, $currentCoupons)) {
                $currentCoupons[] = $coupon->code;
            }
            $user->update(['applied_coupon' => implode(',', $currentCoupons)]);
        }

        return response()->json([
            'status' => 'success',
            'message' => 'Coupon applied successfully.',
            'data' => [
                'code' => $coupon->code,
                'discount_type' => $coupon->discount_type,
                'discount_value' => floatval($coupon->discount_value),
                'discount_amount' => round($discountAmount, 2),
                'new_total' => round($newTotal, 2),
                'cart_total' => round($cartTotal, 2),
            ]
        ], 200);
    }

    // POST /customer/checkout/remove-coupon
    public function removeCoupon(Request $request)
    {
        $user = $request->user();
        $code = $request->input('code');
        $cartTotal = floatval($request->input('cart_total', 0));

        if ($user) {
            if (!empty($code)) {
                $currentCoupons = array_filter(array_map('trim', explode(',', $user->applied_coupon ?: '')));
                $currentCoupons = array_values(array_diff($currentCoupons, [$code]));
                $newVal = !empty($currentCoupons) ? implode(',', $currentCoupons) : null;
                $user->update(['applied_coupon' => $newVal]);
            } else {
                $user->update(['applied_coupon' => null]);
            }
        }

        return response()->json([
            'status' => 'success',
            'message' => 'Coupon removed successfully.',
            'data' => [
                'code' => null,
                'discount_type' => 'percentage',
                'discount_value' => 0.00,
                'discount_amount' => 0.00,
                'new_total' => round($cartTotal, 2),
                'cart_total' => round($cartTotal, 2),
            ]
        ], 200);
    }

    // GET /customer/checkout/config
    public function config(Request $request)
    {
        // Priority: settings DB table → env
        $publishableKey = Setting::get('stripe_key', '');
        if (empty($publishableKey)) {
            $publishableKey = env('SHNOUP_STRIPE_PUBLISHABLE_KEY', '');
        }

        return response()->json([
            'status'  => 'success',
            'data'    => [
                'publishable_key' => $publishableKey,
                'currency'        => 'gbp',
                'merchant_name'   => 'SHNOUP LTD',
                'country_code'    => 'GB',
            ]
        ], 200);
    }

    // POST /customer/checkout/create-order
    public function createOrder(Request $request)
    {
        $user = $request->user();
        $items = $request->input('items', []);

        if (empty($items) || !is_array($items)) {
            return response()->json([
                'status'  => 'error',
                'code'    => 'missing_items',
                'message' => 'At least one item is required. Provide items as [{product_id, quantity}].',
            ], 400);
        }

        $addedItems = [];
        $subtotal = 0.00;
        $discountAmount = 0.00;
        $appliedCoupons = [];

        $vatRateSetting = Setting::get('invoice_vat_rate', '20');
        $vatTypeSetting = Setting::get('invoice_vat_type', 'percentage');

        $vatRate = floatval($vatRateSetting);
        $vatType = strtolower($vatTypeSetting);

        $globalCouponCode = $request->input('coupon_code') ?: $user->applied_coupon;
        $globalCoupons = array_filter(array_map('trim', explode(',', $globalCouponCode ?: '')));

        // Pass 1: Resolve items and sum subtotal
        $resolvedItems = [];
        foreach ($items as $item) {
            $productId = intval($item['product_id'] ?? 0);
            $quantity = intval($item['quantity'] ?? 1);
            $variationId = intval($item['variation_id'] ?? 0);

            if (empty($productId)) {
                return response()->json([
                    'status'  => 'error',
                    'code'    => 'invalid_item',
                    'message' => 'Each item must have a valid product_id.',
                ], 400);
            }

            $price = 10.00; // default mock price
            $productName = 'Product #' . $productId;
            $video = Video::find($productId);
            if (!$video) {
                $video = Video::whereJsonContains('product_ids', $productId)->first();
            }
            if ($video) {
                if ($video->price) {
                    $price = floatval($video->price);
                }
                if ($video->caption) {
                    $productName = $video->caption;
                } elseif ($video->title) {
                    $productName = $video->title;
                }
            }

            $itemSubtotal = $price * $quantity;
            $subtotal += $itemSubtotal;

            $resolvedItems[] = [
                'video' => $video,
                'product_id' => $productId,
                'name' => $productName,
                'quantity' => $quantity,
                'price' => $price,
                'subtotal' => $itemSubtotal,
                'variation_id' => $variationId,
            ];
        }

        if ($subtotal <= 0) {
            return response()->json([
                'status'  => 'error',
                'code'    => 'invalid_amount',
                'message' => 'Order total must be greater than zero.',
            ], 400);
        }

        // Step 2: Calculate overall VAT (initial placeholder)
        $vatAmount = 0.00;
        if ($vatType === 'fixed') {
            $vatAmount = $vatRate;
        } else {
            $vatAmount = $subtotal * ($vatRate / 100);
        }

        $vatMultiplier = ($subtotal > 0) ? ($vatAmount / $subtotal) : 0.00;

        // Step 3: Calculate item-wise discounts on raw item prices
        foreach ($resolvedItems as $rItem) {
            $itemSubtotal = $rItem['subtotal'];
            $priceVal = $rItem['price'];

            $video = $rItem['video'];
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

            $itemCouponApplied = false;
            $itemDiscountAmount = 0.00;
            $itemDiscountValue = 0.00;
            $itemDiscountType = null;

            if (!empty($itemCouponCode)) {
                $coupon = Coupon::where('code', $itemCouponCode)->first();
                if ($coupon && $coupon->isActive()) {
                    $itemCouponApplied = true;
                    $itemDiscountValue = floatval($coupon->discount_value);
                    $itemDiscountType = $coupon->discount_type;

                    if ($coupon->discount_type === 'percentage') {
                        $itemDiscountAmount = ($priceVal * $coupon->discount_value) / 100;
                    } else {
                        $itemDiscountAmount = floatval($coupon->discount_value);
                    }
                    if ($itemDiscountAmount > $priceVal) {
                        $itemDiscountAmount = $priceVal;
                    }
                    $appliedCoupons[] = $coupon->code;
                }
            }

            $discountAmount += $itemDiscountAmount;
            $itemTotalRaw = $itemSubtotal - ($itemDiscountAmount * $rItem['quantity']);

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

            $addedItems[] = [
                'product_id'   => $rItem['product_id'],
                'name'         => $rItem['name'],
                'quantity'     => $rItem['quantity'],
                'price'        => number_format($rItem['price'], 2, '.', ''),
                'subtotal'     => $itemSubtotal,
                'variation_id' => $rItem['variation_id'],
                'coupon_code'  => $itemCouponApplied ? $itemCouponCode : null,
                'is_coupon_applied' => $itemCouponApplied,
                'discount'     => number_format($itemDiscountAmount * $rItem['quantity'], 2, '.', ''),
                'discount_value' => $itemDiscountValue,
                'discount_type'  => $itemDiscountType,
                'total'        => number_format($itemTotal, 2, '.', ''),
            ];
        }

        // Recalculate overall aggregates based on subtotal after discount
        $subtotalAfterDiscount = max(0, $subtotal - $discountAmount);
        $vatAmount = 0.00;
        if ($subtotalAfterDiscount > 0) {
            if ($vatType === 'fixed') {
                $vatAmount = $vatRate;
            } else {
                $vatAmount = $subtotalAfterDiscount * ($vatRate / 100);
            }
        }

        $grandTotal = $subtotalAfterDiscount + $vatAmount;
        $uniqueAppliedCoupons = array_values(array_unique($appliedCoupons));

        // Persist verified applied coupons globally on the user model if valid
        $verifiedCoupons = array_intersect($globalCoupons, $uniqueAppliedCoupons);
        $newAppliedCouponVal = !empty($verifiedCoupons) ? implode(',', $verifiedCoupons) : null;
        if ($user->applied_coupon !== $newAppliedCouponVal) {
            $user->update(['applied_coupon' => $newAppliedCouponVal]);
        }

        // Set addresses from user profile
        $shippingAddress = $user->shipping_address ?: [
            'first_name' => explode(' ', $user->name)[0] ?? '',
            'last_name'  => explode(' ', $user->name)[1] ?? '',
            'address_1'  => '',
            'address_2'  => '',
            'city'       => '',
            'state'      => '',
            'postcode'   => '',
            'country'    => 'GB',
        ];

        // Create Stripe customer
        $stripeCustomerId = $user->stripe_customer_id;
        if (empty($stripeCustomerId)) {
            $customerRes = StripeService::request('/v1/customers', [
                'email' => $user->email,
                'name'  => $user->name,
                'phone' => $user->phone ?: '',
            ]);

            if (isset($customerRes['error'])) {
                return response()->json([
                    'status'  => 'error',
                    'code'    => 'stripe_customer_error',
                    'message' => $customerRes['message'],
                ], 500);
            }
            $stripeCustomerId = $customerRes['id'];
            $user->update(['stripe_customer_id' => $stripeCustomerId]);
        }

        // Create Stripe PaymentIntent
        $currency = 'gbp';
        $amountCents = intval(round($grandTotal * 100));

        // Create temporary order
        $order = Order::create([
            'user_id' => $user->id,
            'status' => 'pending',
            'total' => $grandTotal,
            'currency' => $currency,
            'type' => 'checkout',
            'shipping_address' => $shippingAddress,
            'billing_address' => $shippingAddress,
            'coupon_code' => !empty($uniqueAppliedCoupons) ? implode(',', $uniqueAppliedCoupons) : null,
        ]);

        foreach ($addedItems as $addedItem) {
            OrderItem::create([
                'order_id' => $order->id,
                'product_id' => $addedItem['product_id'],
                'quantity' => $addedItem['quantity'],
                'price' => $addedItem['price'],
                'variation_id' => $addedItem['variation_id'],
            ]);
        }

        $piRes = StripeService::request('/v1/payment_intents', [
            'amount' => $amountCents,
            'currency' => $currency,
            'customer' => $stripeCustomerId,
            'metadata' => [
                'order_id'   => $order->id,
                'wp_user_id' => $user->id,
                'platform'   => 'shnoup_app',
            ]
        ]);

        if (isset($piRes['error'])) {
            $order->update(['status' => 'failed']);
            return response()->json([
                'status'  => 'error',
                'code'    => 'stripe_pi_error',
                'message' => $piRes['message'],
            ], 500);
        }

        $order->update(['stripe_payment_intent_id' => $piRes['id']]);

        // Ephemeral Key
        $ephemeralKeyRes = StripeService::request('/v1/ephemeral_keys', [
            'customer' => $stripeCustomerId,
        ], 'POST');
        // Stripe requires API version header for ephemeral keys. StripeService handles normal requests.
        // If ephemeral key fails, we can proceed with empty client secret or handle gracefully.
        $ephemeralKeySecret = $ephemeralKeyRes['secret'] ?? '';

        return response()->json([
            'status'  => 'success',
            'message' => 'Order created. Use the client_secret to confirm payment in the app.',
            'data'    => [
                'client_secret'      => $piRes['client_secret'],
                'ephemeral_key'      => $ephemeralKeySecret,
                'stripe_customer_id' => $stripeCustomerId,
                'payment_intent_id'  => $piRes['id'],
                'order_id'           => $order->id,
                'amount'             => $amountCents,
                'amount_display'     => number_format($grandTotal, 2, '.', ''),
                'currency'           => $currency,
                'order_summary'      => [
                    'items'    => $addedItems,
                    'subtotal' => number_format($subtotalAfterDiscount, 2, '.', ''),
                    'tax'      => number_format($vatAmount, 2, '.', ''),
                    'discount' => number_format($discountAmount, 2, '.', ''),
                    'total'    => number_format($grandTotal, 2, '.', ''),
                ]
            ]
        ], 200);
    }

    // POST /customer/checkout/verify-payment
    public function verifyPayment(Request $request)
    {
        $user = $request->user();
        $orderId = intval($request->input('order_id'));
        $paymentIntentId = $request->input('payment_intent_id');

        if (empty($orderId) || empty($paymentIntentId)) {
            return response()->json([
                'status'  => 'error',
                'code'    => 'missing_fields',
                'message' => 'Both order_id and payment_intent_id are required.',
            ], 400);
        }

        $order = Order::where('id', $orderId)->where('user_id', $user->id)->first();
        if (!$order) {
            return response()->json([
                'status'  => 'error',
                'code'    => 'order_not_found',
                'message' => 'Order not found or access denied.',
            ], 404);
        }

        if ($order->stripe_payment_intent_id !== $paymentIntentId) {
            return response()->json([
                'status'  => 'error',
                'code'    => 'payment_intent_mismatch',
                'message' => 'PaymentIntent does not match this order.',
            ], 400);
        }

        $piRes = StripeService::request('/v1/payment_intents/' . $paymentIntentId, [], 'GET');

        if (isset($piRes['error'])) {
            return response()->json([
                'status'  => 'error',
                'code'    => 'stripe_pi_error',
                'message' => $piRes['message'],
            ], 500);
        }

        $piStatus = $piRes['status'] ?? 'unknown';

        if ($piStatus === 'succeeded') {
            if ($order->status !== 'completed') {
                $order->update(['status' => 'completed']);
                // Clear basket
                $user->update(['shnoup_basket' => []]);
                
                // Notify sellers about new order
                \App\Services\NotificationService::notifySellersForOrder($order);
            }

            $itemsData = [];
            foreach ($order->items as $item) {
                $itemsData[] = [
                    'product_id' => $item->product_id,
                    'name'       => 'Product #' . $item->product_id,
                    'quantity'   => $item->quantity,
                    'price'      => $item->price,
                ];
            }

            return response()->json([
                'status'  => 'success',
                'message' => 'Payment verified successfully. Order is confirmed.',
                'data'    => [
                    'order_id'       => $order->id,
                    'order_status'   => $order->status,
                    'payment_status' => $piStatus,
                    'total'          => $order->total,
                    'currency'       => $order->currency,
                    'items'          => $itemsData,
                ]
            ], 200);
        }

        return response()->json([
            'status'  => 'error',
            'code'    => 'payment_not_succeeded',
            'message' => 'Payment status is: ' . $piStatus,
        ], 400);
    }

    // GET /customer/checkout/order/{order_id}
    public function getOrder(Request $request, $orderId)
    {
        $user = $request->user();
        $order = Order::where('id', intval($orderId))->where('user_id', $user->id)->first();

        if (!$order) {
            return response()->json([
                'status'  => 'error',
                'code'    => 'order_not_found',
                'message' => 'Order not found or access denied.',
            ], 404);
        }

        $itemsData = [];
        foreach ($order->items as $item) {
            $productName = 'Product #' . $item->product_id;
            $video = Video::find($item->product_id);
            if (!$video) {
                $video = Video::whereJsonContains('product_ids', $item->product_id)->first();
            }
            if ($video) {
                $productName = $video->caption ?: ($video->title ?: $productName);
            }

            $itemsData[] = [
                'product_id' => $item->product_id,
                'name'       => $productName,
                'quantity'   => $item->quantity,
                'price'      => $item->price,
            ];
        }

        return response()->json([
            'status'  => 'success',
            'message' => 'Order retrieved successfully.',
            'data'    => [
                'order_id'         => $order->id,
                'status'           => $order->status,
                'total'            => $order->total,
                'currency'         => $order->currency,
                'date'             => $order->created_at->toIso8601String(),
                'items'            => $itemsData,
                'shipping_address' => $order->shipping_address,
                'billing_address'  => $order->billing_address,
            ]
        ], 200);
    }

    // GET /customer/checkout/orders
    public function listOrders(Request $request)
    {
        $user = $request->user();
        $orders = Order::where('user_id', $user->id)->where('type', 'checkout')->orderBy('created_at', 'desc')->get();

        $data = [];
        foreach ($orders as $order) {
            $itemsData = [];
            foreach ($order->items as $item) {
                $productName = 'Product #' . $item->product_id;
                $video = Video::find($item->product_id);
                if (!$video) {
                    $video = Video::whereJsonContains('product_ids', $item->product_id)->first();
                }
                if ($video) {
                    $productName = $video->caption ?: ($video->title ?: $productName);
                }

                $itemsData[] = [
                    'product_id' => $item->product_id,
                    'name'       => $productName,
                    'quantity'   => $item->quantity,
                    'price'      => $item->price,
                ];
            }

            $data[] = [
                'order_id' => $order->id,
                'status'   => $order->status,
                'total'    => $order->total,
                'currency' => $order->currency,
                'date'     => $order->created_at->toIso8601String(),
                'items'    => $itemsData,
            ];
        }

        return response()->json([
            'status'  => 'success',
            'data'    => $data,
        ], 200);
    }

    // POST /customer/checkout/shipping-address
    public function saveShippingAddress(Request $request)
    {
        $user = $request->user();
        $address = $request->json()->all();

        $user->update(['shipping_address' => $address]);

        return response()->json([
            'status'  => 'success',
            'message' => 'Shipping address updated successfully.',
            'data'    => $address,
        ], 200);
    }

    // GET /customer/membership
    public function getMembership(Request $request)
    {
        $user = $request->user();
        $membershipActive = ($user->customer_membership_active === 'yes' || $user->customer_membership_active === 'active');

        return response()->json([
            'status'  => 'success',
            'data'    => [
                'active'  => $membershipActive,
                'plan'    => $user->customer_membership_plan ?: 'Standard',
                'expires' => $user->customer_membership_expiry ? $user->customer_membership_expiry->format('Y-m-d') : null,
            ]
        ], 200);
    }

    // POST /customer/membership/cancel
    public function cancelMembership(Request $request)
    {
        $user = $request->user();
        $user->update([
            'customer_membership_active' => 'no',
            'customer_membership_expiry' => now(),
        ]);

        return response()->json([
            'status'  => 'success',
            'message' => 'Membership cancelled successfully.',
        ], 200);
    }

    // POST /customer/checkout/create-payment-link
    public function createPaymentLink(Request $request)
    {
        $user = $request->user();
        $items = $request->input('items', []);

        // Fallback: If items is empty and cart_id is provided, resolve from basket
        if (empty($items) && $request->has('cart_id')) {
            $basket = $user->shnoup_basket ?: [];
            if (empty($basket)) {
                return response()->json([
                    'status'  => 'error',
                    'code'    => 'empty_basket',
                    'message' => 'Your basket is empty.',
                ], 400);
            }
            foreach ($basket as $basketItem) {
                if (isset($basketItem['video_id'])) {
                    $videoId = intval($basketItem['video_id']);
                    $video = Video::find($videoId);
                    if ($video) {
                        // Resolve product IDs linked to this video
                        $productIds = $video->product_ids ?: [];
                        if (is_array($productIds) && !empty($productIds)) {
                            foreach ($productIds as $pid) {
                                $items[] = [
                                    'product_id' => intval($pid),
                                    'quantity'   => 1
                                ];
                            }
                        } else {
                            // Fallback: Checkout the video itself as the product
                            $items[] = [
                                	'product_id' => intval($video->id),
                                	'quantity'   => 1
                            ];
                        }
                    }
                }
            }
        }

        if (empty($items) || !is_array($items)) {
            return response()->json([
                'status'  => 'error',
                'code'    => 'missing_items',
                'message' => 'At least one item is required. Provide items as [{product_id, quantity}] or supply a valid cart_id.',
            ], 400);
        }

        // Build line items for Stripe Checkout Session
        $lineItems = [];
        $addedItems = [];
        $subtotal = 0.00;
        $discountAmount = 0.00;
        $appliedCoupons = [];

        $vatRateSetting = Setting::get('invoice_vat_rate', '20');
        $vatTypeSetting = Setting::get('invoice_vat_type', 'percentage');

        $vatRate = floatval($vatRateSetting);
        $vatType = strtolower($vatTypeSetting);

        $globalCouponCode = $request->input('coupon_code') ?: $user->applied_coupon;
        $globalCoupons = array_filter(array_map('trim', explode(',', $globalCouponCode ?: '')));

        // Pass 1: Resolve items and sum subtotal
        $resolvedItems = [];
        foreach ($items as $item) {
            $productId = intval($item['product_id'] ?? 0);
            $quantity = intval($item['quantity'] ?? 1);
            $variationId = intval($item['variation_id'] ?? 0);

            if (empty($productId)) {
                return response()->json([
                    'status'  => 'error',
                    'code'    => 'invalid_item',
                    'message' => 'Each item must have a valid product_id.',
                ], 400);
            }

            $price = 10.00; // default price
            $productName = 'Product #' . $productId;
            
            $video = Video::find($productId);
            if (!$video) {
                $video = Video::whereJsonContains('product_ids', $productId)->first();
            }

            if ($video) {
                if ($video->price) {
                    $price = floatval($video->price);
                }
                if ($video->caption) {
                    $productName = $video->caption;
                } elseif ($video->title) {
                    $productName = $video->title;
                }
            }

            $itemSubtotal = $price * $quantity;
            $subtotal += $itemSubtotal;

            $resolvedItems[] = [
                'video' => $video,
                'product_id' => $productId,
                'name' => $productName,
                'quantity' => $quantity,
                'price' => $price,
                'subtotal' => $itemSubtotal,
                'variation_id' => $variationId,
            ];
        }

        if ($subtotal <= 0) {
            return response()->json([
                'status'  => 'error',
                'code'    => 'invalid_amount',
                'message' => 'Order total must be greater than zero.',
            ], 400);
        }

        // Step 2: Calculate overall VAT
        $vatAmount = 0.00;
        if ($vatType === 'fixed') {
            $vatAmount = $vatRate;
        } else {
            $vatAmount = $subtotal * ($vatRate / 100);
        }

        $vatMultiplier = ($subtotal > 0) ? ($vatAmount / $subtotal) : 0.00;

        // Step 3: Calculate item-wise discounts on raw item prices
        foreach ($resolvedItems as $rItem) {
            $itemSubtotal = $rItem['subtotal'];
            $priceVal = $rItem['price'];

            $video = $rItem['video'];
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

            $itemCouponApplied = false;
            $itemDiscountAmount = 0.00;
            $itemDiscountValue = 0.00;
            $itemDiscountType = null;

            if (!empty($itemCouponCode)) {
                $coupon = Coupon::where('code', $itemCouponCode)->first();
                if ($coupon && $coupon->isActive()) {
                    $itemCouponApplied = true;
                    $itemDiscountValue = floatval($coupon->discount_value);
                    $itemDiscountType = $coupon->discount_type;

                    if ($coupon->discount_type === 'percentage') {
                        $itemDiscountAmount = ($priceVal * $coupon->discount_value) / 100;
                    } else {
                        $itemDiscountAmount = floatval($coupon->discount_value);
                    }
                    if ($itemDiscountAmount > $priceVal) {
                        $itemDiscountAmount = $priceVal;
                    }
                    $appliedCoupons[] = $coupon->code;
                }
            }

            $discountAmount += $itemDiscountAmount;
            $itemTotalRaw = $itemSubtotal - ($itemDiscountAmount * $rItem['quantity']);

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

            // Net unit amount (price - discount + vat) / quantity
            $netUnitAmount = intval(round(($itemTotal / $rItem['quantity']) * 100));

            $lineItems[] = [
                'price_data' => [
                    'currency'     => 'gbp',
                    'unit_amount'  => $netUnitAmount,
                    'product_data' => [
                        'name' => $rItem['name'] . ($itemCouponApplied ? " (Coupon {$itemCouponCode} applied)" : ""),
                    ],
                ],
                'quantity' => $rItem['quantity'],
            ];

            $addedItems[] = [
                'product_id'   => $rItem['product_id'],
                'name'         => $rItem['name'],
                'quantity'     => $rItem['quantity'],
                'price'        => number_format($rItem['price'], 2, '.', ''),
                'subtotal'     => $itemSubtotal,
                'variation_id' => $rItem['variation_id'],
                'coupon_code'  => $itemCouponApplied ? $itemCouponCode : null,
                'is_coupon_applied' => $itemCouponApplied,
                'discount'     => number_format($itemDiscountAmount * $rItem['quantity'], 2, '.', ''),
                'discount_value' => $itemDiscountValue,
                'discount_type'  => $itemDiscountType,
                'total'        => number_format($itemTotal, 2, '.', ''),
            ];
        }

        // Recalculate overall aggregates based on subtotal after discount
        $subtotalAfterDiscount = max(0, $subtotal - $discountAmount);
        $vatAmount = 0.00;
        if ($subtotalAfterDiscount > 0) {
            if ($vatType === 'fixed') {
                $vatAmount = $vatRate;
            } else {
                $vatAmount = $subtotalAfterDiscount * ($vatRate / 100);
            }
        }

        $grandTotal = $subtotalAfterDiscount + $vatAmount;
        $uniqueAppliedCoupons = array_values(array_unique($appliedCoupons));

        // Persist verified applied coupons globally on the user model if valid
        $verifiedCoupons = array_intersect($globalCoupons, $uniqueAppliedCoupons);
        $newAppliedCouponVal = !empty($verifiedCoupons) ? implode(',', $verifiedCoupons) : null;
        if ($user->applied_coupon !== $newAppliedCouponVal) {
            $user->update(['applied_coupon' => $newAppliedCouponVal]);
        }

        // Set addresses from user profile
        $shippingAddress = $user->shipping_address ?: [
            'first_name' => explode(' ', $user->name)[0] ?? '',
            'last_name'  => explode(' ', $user->name)[1] ?? '',
            'address_1'  => '',
            'address_2'  => '',
            'city'       => '',
            'state'      => '',
            'postcode'   => '',
            'country'    => 'GB',
        ];

        // Create Stripe customer if not exists
        $stripeCustomerId = $user->stripe_customer_id;
        if (empty($stripeCustomerId)) {
            $customerRes = StripeService::request('/v1/customers', [
                'email' => $user->email,
                'name'  => $user->name,
                'phone' => $user->phone ?: '',
            ]);

            if (isset($customerRes['error'])) {
                return response()->json([
                    'status'  => 'error',
                    'code'    => 'stripe_customer_error',
                    'message' => $customerRes['message'],
                ], 500);
            }
            $stripeCustomerId = $customerRes['id'];
            $user->update(['stripe_customer_id' => $stripeCustomerId]);
        }

        $currency = 'gbp';

        // Build compact items payload to store in Stripe metadata
        // Format: product_id:quantity:price:variation_id,product_id:quantity:price:variation_id
        $itemsPayloadParts = [];
        foreach ($addedItems as $addedItem) {
            $itemsPayloadParts[] = implode(':', [
                $addedItem['product_id'],
                $addedItem['quantity'],
                $addedItem['price'],
                $addedItem['variation_id'] ?? 0
            ]);
        }
        $itemsPayload = implode(',', $itemsPayloadParts);

        // Build success & cancel URLs using Stripe's dynamic {CHECKOUT_SESSION_ID} placeholder
        $successUrl = $request->input('success_url', url('/checkout/success?session_id={CHECKOUT_SESSION_ID}'));
        $cancelUrl  = $request->input('cancel_url', url('/checkout/cancel?session_id={CHECKOUT_SESSION_ID}'));

        // Build Stripe Checkout Session params
        $sessionParams = [
            'mode'                => 'payment',
            'customer'            => $stripeCustomerId,
            'success_url'         => $successUrl,
            // 'cancel_url'          => $cancelUrl,
            'metadata'            => [
                'items_payload' => substr($itemsPayload, 0, 480), // keep within 500 chars limit
                'wp_user_id'    => $user->id,
                'platform'      => 'shnoup_app',
                'coupon_code'   => !empty($uniqueAppliedCoupons) ? implode(',', $uniqueAppliedCoupons) : '',
            ],
        ];

        // Add line_items as indexed array for Stripe's form encoding
        foreach ($lineItems as $i => $lineItem) {
            $sessionParams["line_items[{$i}][price_data][currency]"]                = $lineItem['price_data']['currency'];
            $sessionParams["line_items[{$i}][price_data][unit_amount]"]             = $lineItem['price_data']['unit_amount'];
            $sessionParams["line_items[{$i}][price_data][product_data][name]"]      = $lineItem['price_data']['product_data']['name'];
            $sessionParams["line_items[{$i}][quantity]"]                            = $lineItem['quantity'];
        }

        // Create Stripe Checkout Session
        $sessionRes = StripeService::request('/v1/checkout/sessions', $sessionParams);

        if (isset($sessionRes['error'])) {
            return response()->json([
                'status'  => 'error',
                'code'    => 'stripe_session_error',
                'message' => $sessionRes['message'],
            ], 500);
        }

        return response()->json([
            'status'  => 'success',
            'message' => 'Payment link created. Open the checkout_url to complete payment.',
            'data'    => [
                'checkout_url'      => $sessionRes['url'],
                'session_id'        => $sessionRes['id'],
                'order_id'          => 0, // No database entry created yet
                'amount_display'    => number_format($grandTotal, 2, '.', ''),
                'currency'          => $currency,
                'order_summary'     => [
                    'items'    => $addedItems,
                    'subtotal' => number_format($subtotalAfterDiscount, 2, '.', ''),
                    'tax'      => number_format($vatAmount, 2, '.', ''),
                    'discount' => number_format($discountAmount, 2, '.', ''),
                    'total'    => number_format($grandTotal, 2, '.', ''),
                ],
            ]
        ], 200);
    }

    // POST /customer/checkout/verify-session
    public function verifySession(Request $request)
    {
        $user = $request->user();
        $sessionId = $request->input('session_id');

        if (empty($sessionId)) {
            return response()->json([
                'status'  => 'error',
                'code'    => 'missing_fields',
                'message' => 'session_id is required.',
            ], 400);
        }

        // Retrieve session status from Stripe
        $sessionRes = StripeService::request('/v1/checkout/sessions/' . $sessionId, [], 'GET');

        if (isset($sessionRes['error'])) {
            return response()->json([
                'status'  => 'error',
                'code'    => 'stripe_session_error',
                'message' => $sessionRes['message'],
            ], 500);
        }

        $paymentStatus = $sessionRes['payment_status'] ?? 'unpaid';
        $sessionStatus = $sessionRes['status'] ?? 'open';
        $paymentIntentId = $sessionRes['payment_intent'] ?? null;

        if ($paymentStatus !== 'paid' || $sessionStatus !== 'complete') {
            return response()->json([
                'status'  => 'error',
                'code'    => 'payment_not_completed',
                'message' => 'Payment status: ' . $paymentStatus . ', Session status: ' . $sessionStatus,
            ], 400);
        }

        if (empty($paymentIntentId)) {
            return response()->json([
                'status'  => 'error',
                'code'    => 'missing_payment_intent',
                'message' => 'No payment intent associated with this checkout session.',
            ], 400);
        }

        // Prevent duplicate orders by checking the unique payment intent ID
        $order = Order::where('stripe_payment_intent_id', $paymentIntentId)->first();

        if (!$order) {
            try {
                $order = \DB::transaction(function () use ($user, $sessionRes, $paymentIntentId) {
                    $totalAmount = ($sessionRes['amount_total'] ?? 0) / 100;
                    $currency = $sessionRes['currency'] ?? 'gbp';
                    $metadata = $sessionRes['metadata'] ?? [];
                    $itemsPayload = $metadata['items_payload'] ?? '';
                    $couponCode = $metadata['coupon_code'] ?? '';

                    // Set addresses from user profile
                    $shippingAddress = $user->shipping_address ?: [
                        'first_name' => explode(' ', $user->name)[0] ?? '',
                        'last_name'  => explode(' ', $user->name)[1] ?? '',
                        'address_1'  => '',
                        'address_2'  => '',
                        'city'       => '',
                        'state'      => '',
                        'postcode'   => '',
                        'country'    => 'GB',
                    ];

                    $newOrder = Order::create([
                        'user_id'                  => $user->id,
                        'status'                   => 'completed',
                        'total'                    => $totalAmount,
                        'currency'                 => $currency,
                        'type'                     => 'checkout',
                        'stripe_payment_intent_id' => $paymentIntentId, // Store payment intent, NOT session_id
                        'shipping_address'         => $shippingAddress,
                        'billing_address'          => $shippingAddress,
                        'coupon_code'              => $couponCode,
                    ]);

                    // Decode and insert items
                    if (!empty($itemsPayload)) {
                        $itemStrings = explode(',', $itemsPayload);
                        foreach ($itemStrings as $itemString) {
                            $parts = explode(':', $itemString);
                            if (count($parts) >= 3) {
                                $productId   = intval($parts[0]);
                                $quantity    = intval($parts[1]);
                                $price       = floatval($parts[2]);
                                $variationId = intval($parts[3] ?? 0);

                                OrderItem::create([
                                    'order_id'     => $newOrder->id,
                                    'product_id'   => $productId,
                                    'quantity'     => $quantity,
                                    'price'        => $price,
                                    'variation_id' => $variationId,
                                ]);
                            }
                        }
                    } else {
                        // Fallback: Create Order items from Stripe session line items if payload is empty
                        $lineItemsRes = StripeService::request('/v1/checkout/sessions/' . $sessionRes['id'] . '/line_items', [], 'GET');
                        $lineItems = $lineItemsRes['data'] ?? [];

                        foreach ($lineItems as $lineItem) {
                            $prodName = $lineItem['description'] ?? '';
                            $productId = 0;
                            $video = Video::where('caption', $prodName)->orWhere('title', $prodName)->first();
                            if ($video) {
                                $productId = $video->id;
                            }
                            
                            OrderItem::create([
                                'order_id'   => $newOrder->id,
                                'product_id' => $productId ?: 9,
                                'quantity'   => $lineItem['quantity'] ?? 1,
                                'price'      => ($lineItem['amount_total'] ?? 0) / 100,
                            ]);
                        }
                    }

                    // Clear basket/cart
                    $user->update(['shnoup_basket' => []]);

                    return $newOrder;
                });
            } catch (\Exception $e) {
                return response()->json([
                    'status'  => 'error',
                    'code'    => 'order_creation_failed',
                    'message' => 'Failed to finalize order: ' . $e->getMessage(),
                ], 500);
            }
        }

        $itemsData = [];
        foreach ($order->items as $item) {
            $productName = 'Product #' . $item->product_id;
            $video = Video::find($item->product_id);
            if (!$video) {
                $video = Video::whereJsonContains('product_ids', $item->product_id)->first();
            }
            if ($video) {
                $productName = $video->caption ?: ($video->title ?: $productName);
            }

            $itemsData[] = [
                'product_id' => $item->product_id,
                'name'       => $productName,
                'quantity'   => $item->quantity,
                'price'      => $item->price,
            ];
        }

        return response()->json([
            'status'  => 'success',
            'message' => 'Payment verified successfully. Order is confirmed.',
            'data'    => [
                'order_id'       => $order->id,
                'order_status'   => $order->status,
                'payment_status' => $paymentStatus,
                'total'          => $order->total,
                'currency'       => $order->currency,
                'items'          => $itemsData,
            ]
        ], 200);
    }

    // GET /customer/checkout/order/{order_id}/pdf
    public function downloadInvoicePdf(Request $request, $orderId)
    {
        $user = $request->user();
        $order = Order::where('id', intval($orderId))->where('user_id', $user->id)->first();

        if (!$order) {
            return response()->json([
                'status'  => 'error',
                'code'    => 'order_not_found',
                'message' => 'Order not found or access denied.',
            ], 404);
        }

        // Get company settings with fallbacks
        $companyName = Setting::get('invoice_company_name', 'SHNOUP LTD.');
        $companyAddress = Setting::get('invoice_company_address', 'London, UK');
        $companyEmail = Setting::get('site_email', 'info@shnoup.com');
        $vatNumber = Setting::get('invoice_vat_number', '');

        // Resolve logo from Settings
        $logoUrl = Setting::get('site_logo', '');
        $logoBase64 = '';

        if (!empty($logoUrl)) {
            try {
                if (str_contains($logoUrl, '/public/storage/')) {
                    $parts = explode('/public/storage/', $logoUrl);
                    $relativePath = end($parts);
                    $localPath = storage_path('app/public/' . $relativePath);
                    
                    if (file_exists($localPath)) {
                        $logoData = file_get_contents($localPath);
                        $type = pathinfo($localPath, PATHINFO_EXTENSION);
                        $logoBase64 = 'data:image/' . $type . ';base64,' . base64_encode($logoData);
                    }
                }
                
                if (empty($logoBase64)) {
                    // Disable SSL verification for local container testing if needed
                    $arrContextOptions = [
                        "ssl" => [
                            "verify_peer" => false,
                            "verify_peer_name" => false,
                        ],
                    ];
                    $logoData = file_get_contents($logoUrl, false, stream_context_create($arrContextOptions));
                    if ($logoData) {
                        $type = pathinfo(parse_url($logoUrl, PHP_URL_PATH), PATHINFO_EXTENSION) ?: 'png';
                        $logoBase64 = 'data:image/' . $type . ';base64,' . base64_encode($logoData);
                    }
                }
            } catch (\Exception $e) {
                // Ignore exception and use fallback SVG
            }
        }

        // Generate PDF
        $pdf = Pdf::loadView('pdf.invoice', compact('order', 'user', 'companyName', 'companyAddress', 'companyEmail', 'vatNumber', 'logoBase64'));

        // Save PDF to storage/app/public/invoices/
        $fileName = 'invoice-' . $order->id . '.pdf';
        $relativeFolder = 'invoices';
        $storageFolder = storage_path('app/public/' . $relativeFolder);
        
        if (!file_exists($storageFolder)) {
            mkdir($storageFolder, 0755, true);
        }
        
        $filePath = $storageFolder . '/' . $fileName;
        $pdf->save($filePath);

        // Generate public URL
        $pdfUrl = public_asset('storage/' . $relativeFolder . '/' . $fileName);

        return response()->json([
            'status'  => 'success',
            'message' => 'Invoice PDF generated successfully.',
            'data'    => [
                'pdf_url' => $pdfUrl,
            ]
        ], 200);
    }
}
