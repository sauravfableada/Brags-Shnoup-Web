<?php

namespace Tests\Feature;

use App\Models\Setting;
use App\Models\User;
use App\Models\Video;
use App\Services\WebCardSearchService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class WebCardsFeatureTest extends TestCase
{
    use RefreshDatabase;

    protected $seed = true;

    protected function setUp(): void
    {
        parent::setUp();
        Setting::set('web_cards_enabled', '1');
    }

    /** @test */
    public function it_can_extract_clean_domain_names()
    {
        $service = new WebCardSearchService();
        $this->assertEquals('jdsports.co.uk', $service->extractDomain('https://www.jdsports.co.uk/product/shoes'));
        $this->assertEquals('schuh.co.uk', $service->extractDomain('http://schuh.co.uk'));
        $this->assertEquals('nike.com', $service->extractDomain('https://nike.com/'));
    }

    /** @test */
    public function it_creates_and_caches_web_cards_for_ai_search()
    {
        $service = new WebCardSearchService();
        $cards = $service->getWebCardsForQuery('sports shoes');

        $this->assertNotEmpty($cards);
        $this->assertLessThanOrEqual(3, count($cards));

        $first = $cards->first();
        $this->assertEquals(Video::MEDIA_TYPE_WEB, $first->media_type);
        $this->assertTrue($first->isWebCard());
        $this->assertNotEmpty($first->website_name);
        $this->assertNotEmpty($first->destination_link);

        // Check it was persisted in database
        $this->assertDatabaseHas('videos', [
            'id' => $first->id,
            'media_type' => Video::MEDIA_TYPE_WEB,
        ]);

        // Second call should retrieve cached records without recreating
        $cachedCards = $service->getWebCardsForQuery('sports shoes');
        $this->assertEquals($cards->pluck('id')->toArray(), $cachedCards->pluck('id')->toArray());
    }

    /** @test */
    public function it_respects_global_toggle_setting()
    {
        Setting::set('web_cards_enabled', '0');
        $service = new WebCardSearchService();
        $cards = $service->getWebCardsForQuery('sports shoes');

        $this->assertTrue($cards->isEmpty());
    }

    /** @test */
    public function it_allows_swiping_web_card_into_basket_and_checking_out()
    {
        $user = User::factory()->create([
            'role' => 'customer',
        ]);
        $token = $user->createToken('Personal Access Token')->accessToken;

        $webCard = Video::create([
            'seller_id'          => null,
            'brand_id'           => null,
            'category_id'        => null,
            'age_restriction'    => 'all',
            'media_type'         => Video::MEDIA_TYPE_WEB,
            'website_name'       => 'JD Sports',
            'website_domain'     => 'jdsports.co.uk',
            'caption'            => 'JD Sports',
            'description'        => 'The king of trainers.',
            'destination_link'   => 'https://www.jdsports.co.uk',
            'status'             => 'publish',
        ]);

        // Swipe right (add to basket)
        $swipeResponse = $this->withHeaders([
            'Authorization' => 'Bearer ' . $token,
        ])->postJson('/wp-json/brags/v1/customer/videos/swipe', [
            'video_id'  => $webCard->id,
            'direction' => 'right',
        ]);

        $swipeResponse->assertStatus(200);

        $user->refresh();
        $basket = $user->shnoup_basket ?: [];
        $this->assertCount(1, $basket);
        $this->assertEquals($webCard->id, $basket[0]['video_id']);

        // Checkout basket
        $checkoutResponse = $this->withHeaders([
            'Authorization' => 'Bearer ' . $token,
        ])->postJson('/wp-json/brags/v1/customer/basket/checkout');
        $checkoutResponse->assertStatus(200);
        $checkoutResponse->assertJsonFragment([
            'status'       => 'success',
            'checkout_url' => 'https://www.jdsports.co.uk',
        ]);
    }

    /** @test */
    public function it_canonicalizes_queries_and_resolves_exact_model_urls()
    {
        $service = new WebCardSearchService();

        // Check canonicalization of model spacing
        $this->assertEquals('Tesla Model 3', $service->canonicalizeQuery('Tesla Model3'));
        $this->assertEquals('Tesla Model 3', $service->canonicalizeQuery('tesla model 3'));
        $this->assertEquals('Tesla Model Y', $service->canonicalizeQuery('Tesla ModelY'));

        // Reflection to test protected sanitizeLandingUrl
        $reflection = new \ReflectionClass($service);
        $sanitizeMethod = $reflection->getMethod('sanitizeLandingUrl');
        $sanitizeMethod->setAccessible(true);

        // Regardless of whether an LLM returned /models or /model3 for "Tesla Model 3", it should resolve to /model3
        $this->assertEquals(
            'https://www.tesla.com/model3',
            $sanitizeMethod->invoke($service, 'https://www.tesla.com/models', 'Tesla Model 3')
        );
        $this->assertEquals(
            'https://www.tesla.com/model3',
            $sanitizeMethod->invoke($service, 'https://www.tesla.com/model3', 'Tesla Model3')
        );
        $this->assertEquals(
            'https://www.tesla.com/modely',
            $sanitizeMethod->invoke($service, 'https://www.tesla.com/models', 'Tesla Model Y')
        );
    }
}
