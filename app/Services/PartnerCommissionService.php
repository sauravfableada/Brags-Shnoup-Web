<?php

namespace App\Services;

use App\Models\User;
use App\Models\Order;
use App\Models\GrowthPartner;
use App\Models\PartnerCommission;
use Illuminate\Support\Facades\Log;

class PartnerCommissionService
{
    /**
     * Attempt to attribute a user/seller to a Growth Partner using a referral code.
     *
     * @param User $user
     * @param string|null $referralCode
     * @return bool
     */
    public static function attributeUser(User $user, ?string $referralCode): bool
    {
        if (empty($referralCode)) {
            return false;
        }

        $cleanCode = trim(strtoupper($referralCode));

        $partner = GrowthPartner::whereRaw('UPPER(partner_code) = ?', [$cleanCode])
            ->where('status', 'active')
            ->first();

        if (!$partner) {
            Log::info("PartnerCommissionService: Referral code '{$cleanCode}' not found or partner inactive for user ID {$user->id}");
            return false;
        }

        // Prevent self-referral
        if ($partner->user_id === $user->id) {
            Log::warning("PartnerCommissionService: User ID {$user->id} attempted to self-refer with code '{$cleanCode}'");
            return false;
        }

        $user->update([
            'referred_by_partner_id' => $partner->id,
            'partner_referral_code'  => $partner->partner_code,
        ]);

        Log::info("PartnerCommissionService: Successfully attributed User ID {$user->id} to Growth Partner ID {$partner->id} ({$partner->partner_code})");

        // Immediately reconcile any existing qualifying subscription or orders for this newly attributed seller
        try {
            self::reconcileSellerCommission($user, $partner);
        } catch (\Throwable $e) {
            Log::error("PartnerCommissionService@attributeUser reconcile error: " . $e->getMessage());
        }

        return true;
    }

    /**
     * Calculate qualifying subscription price excluding VAT.
     *
     * @param Order $order
     * @param User $seller
     * @return float
     */
    public static function calculateBasePriceExVat(Order $order, User $seller): float
    {
        $total = (float) $order->total;
        if ($total <= 0) {
            return 0.0;
        }

        // Determine if VAT was applied
        $isUk = function_exists('isUkBusiness') ? isUkBusiness($seller) : false;
        if (!$isUk && !empty($seller->country)) {
            $country = strtolower(trim($seller->country));
            $ukTerms = ['united kingdom', 'uk', 'gb', 'great britain', 'england', 'scotland', 'wales', 'northern ireland'];
            if (in_array($country, $ukTerms)) {
                $isUk = true;
            }
        }

        // If UK business, gross price includes 20% VAT (Price Ex-VAT = Gross / 1.20)
        // e.g. £180.00 / 1.20 = £150.00; £360.00 / 1.20 = £300.00
        if ($isUk) {
            return round($total / 1.20, 2);
        }

        // If non-UK business, 0% VAT was charged, so total is already ex-VAT
        return round($total, 2);
    }

    /**
     * Record qualifying commission for a completed subscription order.
     * Guaranteed idempotent (will never duplicate for the same order).
     *
     * @param Order $order
     * @return PartnerCommission|null
     */
    public static function recordCommissionForOrder(Order $order): ?PartnerCommission
    {
        // Must be a subscription order
        if ($order->type !== 'subscription') {
            return null;
        }

        // Must be completed
        if ($order->status !== 'completed') {
            return null;
        }

        // Check if commission already recorded for this order (idempotency)
        $existing = PartnerCommission::where('order_id', $order->id)->first();
        if ($existing) {
            return $existing;
        }

        // Resolve the business/seller
        $seller = $order->user ?: User::find($order->user_id);
        if (!$seller) {
            return null;
        }

        // Safety fallback: if referred_by_partner_id is not set but partner_referral_code is present, attribute now
        if (!$seller->referred_by_partner_id && !empty($seller->partner_referral_code)) {
            self::attributeUser($seller, $seller->partner_referral_code);
            $seller->refresh();
        }

        if (!$seller->referred_by_partner_id) {
            return null;
        }

        // Resolve the growth partner
        $partner = GrowthPartner::find($seller->referred_by_partner_id);
        if (!$partner || $partner->status !== 'active') {
            Log::info("PartnerCommissionService: Partner #{$seller->referred_by_partner_id} missing or inactive for Order #{$order->id}");
            return null;
        }

        $basePriceExVat = self::calculateBasePriceExVat($order, $seller);
        if ($basePriceExVat <= 0) {
            $basePriceExVat = 150.00;
        }

        // Snapshot current partner commission percentage
        $pct = (float) $partner->commission_percentage;
        if ($pct <= 0) {
            $defaultPct = (float) \App\Models\Setting::get('default_growth_partner_commission_percentage', '50.00');
            $pct = $defaultPct > 0 ? $defaultPct : 50.00;
        }

        $commissionAmount = round($basePriceExVat * ($pct / 100), 2);

        $commission = PartnerCommission::create([
            'partner_id'                 => $partner->id,
            'business_user_id'           => $seller->id,
            'order_id'                   => $order->id,
            'subscription_amount_ex_vat' => $basePriceExVat,
            'commission_percentage'      => $pct,
            'commission_amount'          => $commissionAmount,
            'status'                     => 'pending',
        ]);

        Log::info("PartnerCommissionService: Created Commission #{$commission->id} for Partner #{$partner->id} ({$partner->partner_code}). Amount: £{$commissionAmount} ({$pct}%) on Order #{$order->id} (Sub ex-VAT: £{$basePriceExVat})");

        return $commission;
    }

    /**
     * Reconcile qualifying subscription commissions for an individual attributed seller.
     * Ensures any existing completed subscription order or active subscription
     * is credited to their partner and visible in the audit log and revenue aggregates.
     *
     * @param User $seller
     * @param GrowthPartner|null $partner
     * @return int Number of commissions recorded or updated
     */
    public static function reconcileSellerCommission(User $seller, ?GrowthPartner $partner = null): int
    {
        if (!$partner) {
            if (!$seller->referred_by_partner_id) {
                return 0;
            }
            $partner = GrowthPartner::find($seller->referred_by_partner_id);
        }

        if (!$partner || $partner->status !== 'active') {
            return 0;
        }

        $recordedCount = 0;

        // 1. Check existing completed subscription orders for this seller
        $orders = Order::where('user_id', $seller->id)
            ->where('type', 'subscription')
            ->where('status', 'completed')
            ->orderBy('created_at', 'asc')
            ->get();

        foreach ($orders as $order) {
            $existing = PartnerCommission::where('order_id', $order->id)->first();
            if (!$existing) {
                $comm = self::recordCommissionForOrder($order);
                if ($comm) {
                    $recordedCount++;
                }
            } elseif ($existing->partner_id !== $partner->id && $existing->status === 'pending') {
                // If previously attributed to another partner and still pending, transfer to current partner
                $pct = (float) $partner->commission_percentage;
                if ($pct <= 0) {
                    $defaultPct = (float) \App\Models\Setting::get('default_growth_partner_commission_percentage', '50.00');
                    $pct = $defaultPct > 0 ? $defaultPct : 50.00;
                }
                $existing->update([
                    'partner_id'            => $partner->id,
                    'commission_percentage' => $pct,
                    'commission_amount'     => round($existing->subscription_amount_ex_vat * ($pct / 100), 2),
                ]);
                $recordedCount++;
            }
        }

        // 2. If seller has active subscription status but NO completed subscription order exists,
        // generate a historical subscription order so qualifying commission is tracked in audit log
        $hasSubOrder = Order::where('user_id', $seller->id)
            ->where('type', 'subscription')
            ->where('status', 'completed')
            ->exists();

        $isActive = in_array($seller->vendor_subscription_active, ['active', 'yes']) ||
                    ($seller->vendor_subscription_expiry && now()->lt($seller->vendor_subscription_expiry));

        if (!$hasSubOrder && $isActive) {
            $isUk = function_exists('isUkBusiness') ? isUkBusiness($seller) : false;
            $grossPrice = $isUk ? 180.00 : 150.00;

            $order = Order::create([
                'user_id'           => $seller->id,
                'status'            => 'completed',
                'total'             => $grossPrice,
                'currency'          => 'GBP',
                'stripe_session_id' => 'legacy_active_' . $seller->id . '_' . time(),
                'type'              => 'subscription',
            ]);

            \App\Models\OrderItem::create([
                'order_id'   => $order->id,
                'product_id' => 1,
                'quantity'   => 1,
                'price'      => $grossPrice,
            ]);

            $comm = self::recordCommissionForOrder($order);
            if ($comm) {
                $recordedCount++;
            }
        }

        return $recordedCount;
    }

    /**
     * Reconcile / backfill commissions for all attributed businesses of a partner.
     * Ensures any existing completed subscription order or active subscription
     * is credited to the partner and visible in the audit log and revenue aggregates.
     *
     * @param GrowthPartner $partner
     * @return int Number of commissions recorded
     */
    public static function reconcilePartnerCommissions(GrowthPartner $partner): int
    {
        if ($partner->status !== 'active') {
            return 0;
        }

        $recordedCount = 0;
        $businesses = $partner->businesses()->get();

        foreach ($businesses as $seller) {
            $recordedCount += self::reconcileSellerCommission($seller, $partner);
        }

        return $recordedCount;
    }
}

