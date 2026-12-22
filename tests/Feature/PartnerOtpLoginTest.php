<?php

namespace Tests\Feature;

use Tests\TestCase;
use App\Models\User;
use App\Models\GrowthPartner;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Mail;

class PartnerOtpLoginTest extends TestCase
{
    use RefreshDatabase;

    protected $seed = true;

    #[\PHPUnit\Framework\Attributes\Test]
    public function it_renders_partner_login_page_with_meta_and_otp_ui()
    {
        $response = $this->get('/partner/login');

        $response->assertStatus(200);
        $response->assertSee('Shnoup Growth Partner Login | Partner Portal');
        $response->assertSee('Log in to your Shnoup Growth Partner account');
        $response->assertSee('noindex, follow');
        $response->assertSee('Email OTP');
        $response->assertSee('Send Login Code');
    }

    #[\PHPUnit\Framework\Attributes\Test]
    public function it_rejects_otp_request_for_non_growth_partner()
    {
        $user = User::factory()->create([
            'email' => 'regular@shnoup.com',
            'role'  => 'customer',
        ]);

        $response = $this->postJson('/partner/login-otp/request', [
            'email' => 'regular@shnoup.com',
        ]);

        $response->assertStatus(403);
        $response->assertJson([
            'success' => false,
        ]);
    }

    #[\PHPUnit\Framework\Attributes\Test]
    public function it_sends_otp_and_authenticates_growth_partner()
    {
        Mail::fake();

        $user = User::factory()->create([
            'email' => 'partner@shnoup.com',
            'role'  => 'partner',
        ]);

        $partner = GrowthPartner::create([
            'user_id'               => $user->id,
            'partner_code'          => 'TESTPARTNER',
            'commission_percentage' => 15.00,
            'status'                => 'active',
        ]);

        // 1. Request OTP
        $res = $this->postJson('/partner/login-otp/request', [
            'email' => 'partner@shnoup.com',
        ]);

        $res->assertStatus(200);
        $res->assertJson(['success' => true]);

        $cached = Cache::get('shnoup_partner_otp_' . md5('partner@shnoup.com'));
        $this->assertNotNull($cached);
        $code = $cached['code'];

        // 2. Verify OTP
        $verifyRes = $this->postJson('/partner/login-otp/verify', [
            'email' => 'partner@shnoup.com',
            'code'  => $code,
        ]);

        $verifyRes->assertStatus(200);
        $verifyRes->assertJson(['success' => true]);
        $this->assertAuthenticatedAs($user);
    }
}
