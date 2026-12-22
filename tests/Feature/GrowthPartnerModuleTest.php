<?php

namespace Tests\Feature;

use Tests\TestCase;
use App\Models\User;
use App\Models\Order;
use App\Models\GrowthPartner;
use App\Models\PartnerCommission;
use App\Models\PartnerPayout;
use App\Services\PartnerCommissionService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class GrowthPartnerModuleTest extends TestCase
{
    use RefreshDatabase;

    public function test_partner_creation_attribution_commission_and_payout_lifecycle()
    {
        // 1. Create a Growth Partner
        $partnerUser = User::create([
            'name'           => 'Test Growth Partner',
            'email'          => 'partner_' . Str::random(8) . '@test.com',
            'phone'          => '+447999888777',
            'password'       => Hash::make('secret12345'),
            'role'           => 'partner',
            'pw_user_status' => 'approved',
        ]);

        $partner = GrowthPartner::create([
            'user_id'               => $partnerUser->id,
            'partner_code'          => 'TESTPARTNER50',
            'commission_percentage' => 50.00,
            'status'                => 'active',
        ]);

        $this->assertNotNull($partner->id);
        $this->assertEquals(50.00, $partner->commission_percentage);

        // 2. Validate Partner Code via API endpoint
        $response = $this->getJson('/wp-json/brags/v1/partner/validate-code?code=TESTPARTNER50');
        $response->assertStatus(200);
        $response->assertJson([
            'status' => 'success',
            'valid'  => true,
            'data'   => [
                'partner_code' => 'TESTPARTNER50',
            ],
        ]);

        // 3. Register/Attribute a Business User
        $seller = User::create([
            'name'           => 'Referred Coffee Shop',
            'email'          => 'seller_' . Str::random(8) . '@test.com',
            'phone'          => '+447111222333',
            'password'       => Hash::make('secret12345'),
            'role'           => 'seller',
            'seller_status'  => 'approved',
            'country'        => 'United Kingdom',
        ]);

        $attributed = PartnerCommissionService::attributeUser($seller, 'TESTPARTNER50');
        $this->assertTrue($attributed);

        $seller->refresh();
        $this->assertEquals($partner->id, $seller->referred_by_partner_id);
        $this->assertEquals('TESTPARTNER50', $seller->partner_referral_code);

        // 4. Create a completed subscription Order for £180.00 (gross UK = £150.00 ex-VAT)
        $order = Order::create([
            'user_id'           => $seller->id,
            'status'            => 'completed',
            'total'             => 180.00,
            'currency'          => 'GBP',
            'stripe_session_id' => 'cs_test_' . Str::random(12),
            'type'              => 'subscription',
        ]);

        // 5. Commission calculation
        $commission = PartnerCommissionService::recordCommissionForOrder($order);
        $this->assertNotNull($commission);
        $this->assertEquals($partner->id, $commission->partner_id);
        $this->assertEquals($seller->id, $commission->business_user_id);
        $this->assertEquals(150.00, (float) $commission->subscription_amount_ex_vat);
        $this->assertEquals(50.00, (float) $commission->commission_percentage);
        $this->assertEquals(75.00, (float) $commission->commission_amount);
        $this->assertEquals('pending', $commission->status);

        // 6. Test Idempotency
        $commission2 = PartnerCommissionService::recordCommissionForOrder($order);
        $this->assertEquals($commission->id, $commission2->id);
        $this->assertEquals(1, PartnerCommission::where('order_id', $order->id)->count());

        // 7. Test Aggregates on GrowthPartner
        $partner->refresh();
        $this->assertEquals(75.00, $partner->total_commission_earned);
        $this->assertEquals(0.00, $partner->total_commission_paid);
        $this->assertEquals(75.00, $partner->outstanding_commission);

        // 8. Test Historical Snapshotting: Change partner rate to 40%
        $partner->update(['commission_percentage' => 40.00]);
        $commission->refresh();
        // Previous commission MUST remain 50% and £75.00
        $this->assertEquals(50.00, (float) $commission->commission_percentage);
        $this->assertEquals(75.00, (float) $commission->commission_amount);

        // 9. Simulate Super Admin recording payout
        $admin = User::create([
            'name'     => 'Admin User',
            'email'    => 'admin_' . Str::random(8) . '@test.com',
            'password' => Hash::make('secret12345'),
            'role'     => 'administrator',
        ]);

        $payout = PartnerPayout::create([
            'partner_id'        => $partner->id,
            'amount'            => 75.00,
            'invoice_reference' => 'INV-2026-TEST-001',
            'paid_at'           => now(),
            'admin_id'          => $admin->id,
        ]);

        $commission->update([
            'status'    => 'paid',
            'paid_at'   => now(),
            'payout_id' => $payout->id,
        ]);

        // Assert balances are settled
        $partner->refresh();
        $this->assertEquals(75.00, $partner->total_commission_paid);
        $this->assertEquals(0.00, $partner->outstanding_commission);
    }

    public function test_manual_attribution_backfills_commission_on_existing_qualifying_subscription()
    {
        // 1. Create a Growth Partner with 50% commission
        $partnerUser = User::create([
            'name'           => 'Partner Two',
            'email'          => 'partner2_' . Str::random(8) . '@test.com',
            'password'       => Hash::make('secret12345'),
            'role'           => 'partner',
            'pw_user_status' => 'approved',
        ]);

        $partner = GrowthPartner::create([
            'user_id'               => $partnerUser->id,
            'partner_code'          => 'PARTNER50X',
            'commission_percentage' => 50.00,
            'status'                => 'active',
        ]);

        // 2. Existing paid business signed up directly without a partner code
        $seller = User::create([
            'name'                       => 'Existing Paid Business',
            'email'                      => 'existing_' . Str::random(8) . '@test.com',
            'password'                   => Hash::make('secret12345'),
            'role'                       => 'seller',
            'seller_status'              => 'approved',
            'country'                    => 'United Kingdom',
            'vendor_subscription_active' => 'active',
            'vendor_subscription_expiry' => now()->addMonths(6),
            'referred_by_partner_id'     => null,
            'partner_referral_code'      => null,
        ]);

        // Existing completed subscription order
        $order = Order::create([
            'user_id'           => $seller->id,
            'status'            => 'completed',
            'total'             => 180.00, // UK £150 ex VAT
            'currency'          => 'GBP',
            'stripe_session_id' => 'cs_exist_' . Str::random(8),
            'type'              => 'subscription',
        ]);

        // Initially no commission exists
        $this->assertEquals(0, PartnerCommission::where('order_id', $order->id)->count());

        // 3. Super Admin manually attributes business to the Growth Partner
        $seller->update([
            'referred_by_partner_id' => $partner->id,
            'partner_referral_code'  => $partner->partner_code,
        ]);

        // Reconcile / backfill commission
        $count = PartnerCommissionService::reconcileSellerCommission($seller, $partner);
        $this->assertGreaterThanOrEqual(1, $count);

        // Verify commission is now created for the partner on the existing subscription
        $commission = PartnerCommission::where('order_id', $order->id)->first();
        $this->assertNotNull($commission);
        $this->assertEquals($partner->id, $commission->partner_id);
        $this->assertEquals(150.00, (float) $commission->subscription_amount_ex_vat);
        $this->assertEquals(50.00, (float) $commission->commission_percentage);
        $this->assertEquals(75.00, (float) $commission->commission_amount);
        $this->assertEquals('pending', $commission->status);
    }

    public function test_annual_renewal_generates_commission_using_current_partner_percentage()
    {
        // 1. Create a Growth Partner with initial 50% commission
        $partnerUser = User::create([
            'name'           => 'Partner Three',
            'email'          => 'partner3_' . Str::random(8) . '@test.com',
            'password'       => Hash::make('secret12345'),
            'role'           => 'partner',
            'pw_user_status' => 'approved',
        ]);

        $partner = GrowthPartner::create([
            'user_id'               => $partnerUser->id,
            'partner_code'          => 'PARTNER_RENEW',
            'commission_percentage' => 50.00,
            'status'                => 'active',
        ]);

        $seller = User::create([
            'name'                   => 'Renewing Business',
            'email'                  => 'renewing_' . Str::random(8) . '@test.com',
            'password'               => Hash::make('secret12345'),
            'role'                   => 'seller',
            'seller_status'          => 'approved',
            'country'                => 'United Kingdom',
            'referred_by_partner_id' => $partner->id,
            'partner_referral_code'  => $partner->partner_code,
        ]);

        // Year 1 order at 50%
        $order1 = Order::create([
            'user_id'           => $seller->id,
            'status'            => 'completed',
            'total'             => 180.00,
            'currency'          => 'GBP',
            'stripe_session_id' => 'cs_year1_' . Str::random(8),
            'type'              => 'subscription',
        ]);
        $comm1 = PartnerCommissionService::recordCommissionForOrder($order1);
        $this->assertEquals(50.00, (float) $comm1->commission_percentage);
        $this->assertEquals(75.00, (float) $comm1->commission_amount);

        // Later, Super Admin updates partner's commission rate to 35.00%
        $partner->update(['commission_percentage' => 35.00]);

        // Year 2 Renewal occurs: annual renewal order created
        $order2 = Order::create([
            'user_id'           => $seller->id,
            'status'            => 'completed',
            'total'             => 180.00,
            'currency'          => 'GBP',
            'stripe_session_id' => 'in_renewal_' . Str::random(8),
            'type'              => 'subscription',
        ]);

        $comm2 = PartnerCommissionService::recordCommissionForOrder($order2);

        // Commission on renewal MUST use partner's current percentage at the time of renewal (35%)
        $this->assertNotNull($comm2);
        $this->assertEquals(35.00, (float) $comm2->commission_percentage);
        $this->assertEquals(52.50, (float) $comm2->commission_amount); // 35% of £150.00

        // Year 1 commission remains untouched at 50% (£75.00)
        $comm1->refresh();
        $this->assertEquals(50.00, (float) $comm1->commission_percentage);
        $this->assertEquals(75.00, (float) $comm1->commission_amount);
    }
}
