<?php

namespace App\Http\Controllers;

use App\Models\SubscriptionPackage;
use Illuminate\Http\Request;

class PricingController extends Controller
{
    public function index()
    {
        $packages = SubscriptionPackage::where('status', 1)->get();
        
        $user = auth()->user();
        if (!$user) {
            return redirect()->route('login')->with('error', 'Please log in to your seller account to view pricing.');
        }

        $hasPriorSub = \App\Models\Order::where('user_id', $user->id)
            ->where('type', 'subscription')
            ->where('status', 'completed')
            ->exists() || !empty($user->vendor_subscription_plan) || $user->vendor_subscription_active === 'cancelled' || ($user->vendor_subscription_expiry && now()->gt($user->vendor_subscription_expiry));

        $basePrice = $hasPriorSub ? 300.00 : 150.00;
        
        $taxRate = 0;
        $taxName = 'Applicable Tax';
        if ($user && isUkBusiness($user)) {
            $taxRate = 0.20;
            $taxName = 'VAT (20%)';
        }

        $taxAmount = $basePrice * $taxRate;
        $totalPrice = $basePrice + $taxAmount;

        return view('pricing.index', compact('packages', 'hasPriorSub', 'basePrice', 'taxRate', 'taxName', 'taxAmount', 'totalPrice'));
    }

    public function checkout(Request $request)
    {
        $user = auth()->user();
        if (!$user) {
            return redirect()->route('login')->with('error', 'Please log in to your seller account to subscribe.');
        }

        // Determine if seller is purchasing first year (£180) vs annual renewal (£360)
        $hasPriorSub = \App\Models\Order::where('user_id', $user->id)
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
        $successUrl = route('pricing.success') . '?session_id={CHECKOUT_SESSION_ID}';
        $cancelUrl = route('pricing.cancel') . '?session_id={CHECKOUT_SESSION_ID}';

        $sessionRes = \App\Services\StripeService::request('/v1/checkout/sessions', [
            'line_items' => $lineItems,
            'mode' => 'payment',
            'success_url' => $successUrl,
            'cancel_url' => $cancelUrl,
            'metadata' => [
                'wp_user_id' => $user->id,
                'plan_name'  => $planName,
                'price'      => $totalPrice,
            ],
            'payment_intent_data' => [
                'metadata' => [
                    'wp_user_id' => $user->id,
                    'plan_name'  => $planName,
                    'price'      => $totalPrice,
                ],
            ]
        ]);

        if (isset($sessionRes['error'])) {
            return back()->with('error', $sessionRes['message']);
        }

        if (empty($sessionRes['url'])) {
            return back()->with('error', 'Could not generate Stripe payment URL.');
        }

        return redirect($sessionRes['url']);
    }

    public function success(Request $request)
    {
        $sessionId = $request->query('session_id');

        \Illuminate\Support\Facades\Log::info("PricingController@success hit. Session ID: {$sessionId}");

        if (empty($sessionId)) {
            \Illuminate\Support\Facades\Log::warning("PricingController@success - no session ID.");
            return redirect()->route('pricing')->with('error', 'Invalid session ID.');
        }

        $sessionRes = \App\Services\StripeService::request('/v1/checkout/sessions/' . $sessionId, [], 'GET');

        if (isset($sessionRes['error'])) {
            \Illuminate\Support\Facades\Log::error("PricingController@success - Stripe Error: " . $sessionRes['message']);
            return redirect()->route('pricing')->with('error', $sessionRes['message']);
        }

        $paymentStatus = $sessionRes['payment_status'] ?? 'unpaid';
        $metadata = $sessionRes['metadata'] ?? [];
        $userId = intval($metadata['wp_user_id'] ?? 0);
        $user = auth()->user();

        \Illuminate\Support\Facades\Log::info("PricingController@success - Payment Status: {$paymentStatus}, Meta User ID: {$userId}, Auth User: " . ($user ? $user->id : 'null'));

        if (!$user && $userId > 0) {
            $user = \App\Models\User::find($userId);
        }

        // Only log the user in if their account is fully approved
        if ($user && $user->seller_status === 'approved') {
            if (!auth()->check() || auth()->id() !== $user->id) {
                auth()->login($user, true); // Force remember me
                \Illuminate\Support\Facades\Log::info("PricingController@success - Logged in user {$user->id} manually.");
            }
        } elseif ($user) {
            auth()->logout(); // Ensure they are logged out if not approved
            \Illuminate\Support\Facades\Log::info("PricingController@success - User {$user->id} is not approved yet (Status: {$user->seller_status}). Logged out.");
        }

        if ($paymentStatus === 'paid' && $user) {
            $planName = $metadata['plan_name'] ?? 'SHNOUP Business';
            $price = floatval($metadata['price'] ?? 360.00);

            $expiry = now()->addYear();

            $user->update([
                'vendor_subscription_active' => 'active',
                'vendor_subscription_plan'   => $planName,
                'vendor_subscription_expiry' => $expiry,
            ]);

            // $price = $package ? ($package->price_incl_tax !== null && $package->price_incl_tax > 0 ? $package->price_incl_tax : $package->price) : 199.00;
            
            // Save order history
            // $order = \App\Models\Order::create([
            //     'user_id' => $user->id,
            //     'status' => 'completed',
            //     'total' => $price,
            //     'currency' => $package ? $package->currency : 'GBP',
            //     'stripe_session_id' => $sessionId,
            //     'type' => 'subscription',
            // ]);

            // \App\Models\OrderItem::create([
            //     'order_id' => $order->id,
            //     'product_id' => $packId,
            //     'quantity' => 1,
            //     'price' => $order->total,
            // ]);

            // Save order history properly
            $existingOrder = \App\Models\Order::where('stripe_session_id', $sessionId)->first();
            if (!$existingOrder) {
                $order = \App\Models\Order::create([
                    'user_id'           => $user->id,
                    'status'            => 'completed',
                    'total'             => $price,
                    'currency'          => 'GBP',
                    'stripe_session_id' => $sessionId,
                    'type'              => 'subscription',
                ]);
                \App\Models\OrderItem::create([
                    'order_id'   => $order->id,
                    'product_id' => 1,
                    'quantity'   => 1,
                    'price'      => $order->total,
                ]);
            }            

            // Redirect based on approval status
            if ($user->seller_status === 'approved') {
                return redirect()->route('admin.videos.index')->with('success', 'Subscription activated successfully! You can now manage your videos.');
            } else {
                return redirect()->route('login')->with('success', 'Payment received successfully! Your application is now pending review by SHNOUP.');
            }
        }

        return redirect()->route('pricing')->with('error', 'Payment could not be verified.');
    }

    public function cancel(Request $request)
    {
        $sessionId = $request->query('session_id');
        
        \Illuminate\Support\Facades\Log::info("PricingController@cancel hit. Session ID: {$sessionId}");
        
        if (!empty($sessionId)) {
            $sessionRes = \App\Services\StripeService::request('/v1/checkout/sessions/' . $sessionId, [], 'GET');
            if (!isset($sessionRes['error'])) {
                $metadata = $sessionRes['metadata'] ?? [];
                $userId = intval($metadata['wp_user_id'] ?? 0);
                if ($userId > 0) {
                    $user = \App\Models\User::find($userId);
                    if ($user) {
                        if ($user->seller_status === 'approved') {
                            if (!auth()->check() || auth()->id() !== $user->id) {
                                auth()->login($user, true); // Force remember me
                                \Illuminate\Support\Facades\Log::info("PricingController@cancel - Logged in user {$userId} manually.");
                            }
                        } else {
                            auth()->logout();
                            \Illuminate\Support\Facades\Log::info("PricingController@cancel - User {$userId} is not approved yet. Logged out.");
                            return redirect()->route('login')->with('error', 'Payment was cancelled. You can log in later to complete your subscription.');
                        }
                    }
                }
            } else {
                \Illuminate\Support\Facades\Log::error("PricingController@cancel - Stripe Error: " . $sessionRes['message']);
            }
        }
        return redirect()->route('pricing')->with('error', 'Payment was cancelled.');
    }
}
