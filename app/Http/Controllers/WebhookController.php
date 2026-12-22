<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use App\Models\User;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\SubscriptionPackage;

class WebhookController extends Controller
{
    private function calculateExpiry($package, array $metadata = [])
    {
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

        return $expiry;
    }

    private function createSubscriptionOrder(User $user, array $metadata, string $sessionId, ?string $paymentIntentId = null)
    {
        $userId = intval($metadata['wp_user_id'] ?? 0);
        $packId = intval($metadata['pack_id'] ?? 0);
        $package = $packId > 0 ? SubscriptionPackage::find($packId) : null;

        if ($userId <= 0) {
            return false;
        }

        // Resolve plan name and price — supports both package-based and direct-plan (registration) flows
        $planName = $package ? $package->name : ($metadata['plan_name'] ?? $metadata['package_name'] ?? 'SHNOUP Business');
        $price = $package ? (float) $package->price : floatval($metadata['price'] ?? $metadata['package_price'] ?? 150.00);
        $currency = $package ? strtoupper($package->currency ?: 'GBP') : 'GBP';
        $expiry = $this->calculateExpiry($package, $metadata);

        $user->update([
            'vendor_subscription_active' => 'active',
            'vendor_subscription_plan'   => $planName,
            'vendor_subscription_expiry' => $expiry,
        ]);

        $exists = Order::where('user_id', $user->id)
            ->where('type', 'subscription')
            ->where(function ($query) use ($sessionId, $paymentIntentId) {
                if (!empty($sessionId)) {
                    $query->where('stripe_session_id', $sessionId);
                }
                if (!empty($paymentIntentId)) {
                    $query->orWhere('stripe_payment_intent_id', $paymentIntentId);
                }
            })
            ->exists();

        if (!$exists) {
            $order = Order::create([
                'user_id'                  => $user->id,
                'status'                   => 'completed',
                'total'                    => $price,
                'currency'                 => $currency,
                'stripe_session_id'        => $sessionId,
                'stripe_payment_intent_id' => $paymentIntentId,
                'type'                     => 'subscription',
            ]);

            OrderItem::create([
                'order_id'   => $order->id,
                'product_id' => $packId > 0 ? $packId : 1, // fallback to product_id=1 for direct-plan registrations
                'quantity'   => 1,
                'price'      => $order->total,
            ]);

            // Calculate and record Growth Partner commission if seller was referred
            try {
                \App\Services\PartnerCommissionService::recordCommissionForOrder($order);
            } catch (\Throwable $e) {
                Log::error("Webhook: Failed to record partner commission for Order ID {$order->id}: " . $e->getMessage());
            }

            Log::info("Webhook: Subscription order #{$order->id} created for User ID {$user->id} (Plan: {$planName}, Total: {$price} {$currency})");
        }

        return true;
    }

    private function handleCheckoutSessionCompleted(array $session)
    {
        $metadata = $session['metadata'] ?? [];
        $userId = intval($metadata['wp_user_id'] ?? 0);
        if ($userId > 0) {
            $user = User::find($userId);
            if ($user && $this->createSubscriptionOrder($user, $metadata, $session['id'] ?? '', $session['payment_intent'] ?? null)) {
                $userUpdates = [];
                if (!empty($session['customer']) && empty($user->stripe_customer_id)) {
                    $userUpdates['stripe_customer_id'] = $session['customer'];
                }
                if (!empty($session['subscription']) && empty($user->stripe_subscription_id)) {
                    $userUpdates['stripe_subscription_id'] = $session['subscription'];
                }
                if (!empty($userUpdates)) {
                    $user->update($userUpdates);
                }
                Log::info("Webhook: Subscription activated for User ID {$userId}, Session {$session['id']}");
            }
        } else {
            // Handle normal customer order checkout session
            $orderId = intval($metadata['order_id'] ?? 0);
            if ($orderId > 0) {
                $order = Order::find($orderId);
                if ($order && $order->status !== 'completed') {
                    $order->update([
                        'status' => 'completed',
                        'stripe_session_id' => $session['id']
                    ]);

                    // Clear customer basket
                    if ($userId > 0) {
                        $user = User::find($userId);
                        if ($user) {
                            $user->update(['shnoup_basket' => []]);
                        }
                    }

                    // Notify sellers about new order
                    \App\Services\NotificationService::notifySellersForOrder($order);

                    Log::info("Webhook: Checkout Session Succeeded, Order ID {$orderId} marked completed and basket cleared.");
                }
            }
        }
    }
    
    private function handlePaymentIntentSucceeded(array $paymentIntent)
    {
        $metadata = $paymentIntent['metadata'] ?? [];
        $orderId = intval($metadata['order_id'] ?? 0);
        $userId = intval($metadata['wp_user_id'] ?? 0);
        $packId = intval($metadata['pack_id'] ?? 0);

        // Handle subscription payment intent — fires for both package-based (pack_id) and
        // direct-plan registration flows (no pack_id, but plan_name/price in metadata)
        if ($userId > 0) {
            $user = User::find($userId);
            if ($user) {
                $this->createSubscriptionOrder($user, $metadata, $paymentIntent['id'] ?? '', $paymentIntent['id'] ?? null);
                Log::info("Webhook: Subscription activated from payment intent for User ID {$userId}" . ($packId > 0 ? ", Plan ID {$packId}" : " (direct-plan registration)"));
                return;
            }
        }

        if ($orderId > 0) {
            $order = Order::find($orderId);
            if ($order && $order->status !== 'completed') {
                $order->update([
                    'status' => 'completed',
                    'stripe_payment_intent_id' => $paymentIntent['id']
                ]);

                // Clear customer basket
                if ($userId > 0) {
                    $user = User::find($userId);
                    if ($user) {
                        $user->update(['shnoup_basket' => []]);
                    }
                }

                // Notify sellers about new order
                \App\Services\NotificationService::notifySellersForOrder($order);

                Log::info("Webhook: PaymentIntent Succeeded, Order ID {$orderId} marked completed.");
            }
        }
    }
    
    private function handleInvoicePaymentSucceeded(array $invoice)
    {
        $customerId      = $invoice['customer'] ?? null;
        $subscriptionId  = $invoice['subscription'] ?? null;
        $amountPaid      = isset($invoice['amount_paid']) ? floatval($invoice['amount_paid']) / 100 : 0.0;
        $currency        = strtoupper($invoice['currency'] ?? 'GBP');
        $invoiceId       = $invoice['id'] ?? '';
        $paymentIntentId = $invoice['payment_intent'] ?? null;
        $billingReason   = $invoice['billing_reason'] ?? '';

        // Resolve user
        $userId = intval($invoice['metadata']['wp_user_id'] ?? $invoice['subscription_details']['metadata']['wp_user_id'] ?? 0);
        $user = null;
        if ($userId > 0) {
            $user = User::find($userId);
        }
        if (!$user && !empty($subscriptionId)) {
            $user = User::where('stripe_subscription_id', $subscriptionId)->first();
        }
        if (!$user && !empty($customerId)) {
            $user = User::where('stripe_customer_id', $customerId)->first();
        }

        if (!$user) {
            Log::info("Webhook: invoice.payment_succeeded - No user found for Invoice {$invoiceId}");
            return;
        }

        // Avoid duplicate orders for the same invoice/session
        $exists = Order::where('user_id', $user->id)
            ->where('type', 'subscription')
            ->where(function ($query) use ($invoiceId, $paymentIntentId) {
                if (!empty($invoiceId)) {
                    $query->where('stripe_session_id', $invoiceId);
                }
                if (!empty($paymentIntentId)) {
                    $query->orWhere('stripe_payment_intent_id', $paymentIntentId);
                }
            })
            ->exists();

        if ($exists) {
            Log::info("Webhook: invoice.payment_succeeded - Subscription order already exists for Invoice {$invoiceId}");
            return;
        }

        // Renew subscription expiry by 1 year from current expiry if future, else from now
        $currentExpiry = $user->vendor_subscription_expiry && $user->vendor_subscription_expiry->isFuture()
            ? $user->vendor_subscription_expiry->copy()
            : now();
        $newExpiry = $currentExpiry->addYear();

        $user->update([
            'vendor_subscription_active' => 'active',
            'vendor_subscription_expiry' => $newExpiry,
            'stripe_customer_id'         => $customerId ?: $user->stripe_customer_id,
            'stripe_subscription_id'     => $subscriptionId ?: $user->stripe_subscription_id,
        ]);

        $price = $amountPaid > 0 ? $amountPaid : 180.00;

        $order = Order::create([
            'user_id'                  => $user->id,
            'status'                   => 'completed',
            'total'                    => $price,
            'currency'                 => $currency,
            'stripe_session_id'        => $invoiceId,
            'stripe_payment_intent_id' => $paymentIntentId,
            'type'                     => 'subscription',
        ]);

        OrderItem::create([
            'order_id'   => $order->id,
            'product_id' => 1,
            'quantity'   => 1,
            'price'      => $order->total,
        ]);

        // Automatically records Growth Partner commission for completed subscription orders using current partner percentage!
        try {
            \App\Services\PartnerCommissionService::recordCommissionForOrder($order);
        } catch (\Throwable $e) {
            Log::error("Webhook: Failed to record partner commission on renewal for Order ID {$order->id}: " . $e->getMessage());
        }

        Log::info("Webhook: Subscription renewal processed for User ID {$user->id} via invoice {$invoiceId} (£{$price} {$currency})");
    }

    public function stripeWebhook(Request $request)
    {
        $event = $request->json()->all();
        $type = $event['type'] ?? '';

        Log::info("Stripe Webhook event received: " . $type);

        switch ($type) {
            case 'checkout.session.completed':
                $this->handleCheckoutSessionCompleted($event['data']['object']);
                break;
            case 'payment_intent.succeeded':
                $this->handlePaymentIntentSucceeded($event['data']['object']);
                break;
            case 'invoice.payment_succeeded':
            case 'invoice.paid':
                $this->handleInvoicePaymentSucceeded($event['data']['object']);
                break;
        }

        return response()->json(['received' => true], 200);
    }

    public function subscriptionStripeWebhook(Request $request)
    {
        return $this->stripeWebhook($request);
    }

    public function checkoutStripeWebhook(Request $request)
    {
        return $this->stripeWebhook($request);
    }
}
