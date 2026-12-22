<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;
use App\Models\User;
use App\Models\Category;
use App\Models\Brand;
use App\Models\Video;
use App\Models\Campaign;
use App\Models\Order;
use App\Models\OrderItem;
use App\Services\JwtService;

class ShnoupApiTest extends TestCase
{
    use RefreshDatabase;

    protected $seed = true;

    /** @test */
    public function it_can_register_and_login_customer()
    {
        // 1. Test registration
        $registerResponse = $this->postJson('/wp-json/brags/v1/customer/register', [
            'full_name'    => 'John Doe',
            'email'        => 'john@example.com',
            'phone'        => '07123456789',
            'password'     => 'securepassword123',
            'account_type' => 'individual',
        ]);

        $registerResponse->assertStatus(201)
            ->assertJsonStructure([
                'status',
                'message',
                'data' => [
                    'user_id',
                    'full_name',
                    'email',
                    'phone',
                    'account_type',
                    'token',
                ]
            ]);

        $token = $registerResponse->json('data.token');
        $this->assertNotEmpty($token);

        // 2. Test login
        $loginResponse = $this->postJson('/wp-json/brags/v1/customer/login', [
            'username' => 'john@example.com',
            'password' => 'securepassword123',
        ]);

        $loginResponse->assertStatus(200)
            ->assertJsonStructure([
                'status',
                'message',
                'data' => [
                    'user_id',
                    'username',
                    'email',
                    'display_name',
                    'token',
                ]
            ]);
    }

    /** @test */
    public function it_enforces_required_fields_on_customer_registration()
    {
        $response = $this->postJson('/wp-json/brags/v1/customer/register', [
            'full_name' => 'John Doe',
        ]);

        $response->assertStatus(400)
            ->assertJson([
                'status' => 'error',
                'code'   => 'missing_fields',
            ]);
    }

    /** @test */
    public function it_can_retrieve_categories_tree_and_flat()
    {
        // Seed database
        $parent = Category::create([
            'name' => 'Fashion',
            'slug' => 'fashion',
            'parent' => 0,
        ]);

        $child = Category::create([
            'name' => 'Shoes',
            'slug' => 'shoes',
            'parent' => $parent->id,
        ]);

        // Flat format — DB may have pre-existing categories, just confirm our new ones are present
        $flatRes = $this->getJson('/wp-json/brags/v1/customer/categories?format=flat');
        $flatRes->assertStatus(200)
            ->assertJsonFragment(['name' => 'Fashion'])
            ->assertJsonFragment(['name' => 'Shoes']);

        // Tree format — confirm parent/child structure exists
        $treeRes = $this->getJson('/wp-json/brags/v1/customer/categories?format=tree');
        $treeRes->assertStatus(200)
            ->assertJsonFragment(['name' => 'Fashion']);
    }

    /** @test */
    public function it_can_register_vendor_multistage()
    {
        // Stage 1
        $stage1 = $this->postJson('/wp-json/brags/v1/vendor/register', [
            'stage'    => 1,
            'name'     => 'Jane Store',
            'email'    => 'jane@store.com',
            'phone'    => '07987654321',
            'country'  => 'United Kingdom',
            'password' => 'vendorpass123',
        ]);

        $stage1->assertStatus(201)
            ->assertJsonPath('data.stage', 1);

        $userId = $stage1->json('data.user_id');
        $token = $stage1->json('data.token');

        // Stage 2
        $stage2 = $this->postJson('/wp-json/brags/v1/vendor/register', [
            'stage'                => 2,
            'user_id'              => $userId,
            'account_type'         => 'business',
            'business_name'        => 'Jane Store Ltd',
            'business_type'        => 'retail',
            'tax_id'               => 'GB123456789',
            'product_categories'   => 'Fashion,Accessories',
            'trading_confirmation' => true,
        ]);

        $stage2->assertStatus(200)
            ->assertJsonPath('data.stage', 2);

        // Stage 3
        $stage3 = $this->postJson('/wp-json/brags/v1/vendor/register', [
            'stage'                            => 3,
            'user_id'                          => $userId,
            'selling_branded_products'         => 'own_brand',
            'brand_authorisation_confirmation' => true,
            'legal_authority_confirm'          => true,
            'rights_to_promote_confirm'        => true,
            'acceptance_subscription_confirm'  => true,
            'tc_agree'                         => true,
        ]);

        $stage3->assertStatus(200)
            ->assertJsonPath('data.stage', 3)
            ->assertJsonPath('data.status', 'pending_verification');
    }

    /** @test */
    public function it_requires_jwt_auth_for_protected_endpoints()
    {
        // Try getting profile without token
        $response = $this->getJson('/wp-json/brags/v1/customer/profile');
        $response->assertStatus(401)
            ->assertJson([
                'status' => 'error',
                'code'   => 'jwt_missing',
            ]);
    }

    /** @test */
    public function it_can_retrieve_customer_profile_with_valid_jwt()
    {
        $user = User::create([
            'name'  => 'John Doe',
            'email' => 'john@example.com',
            'password' => bcrypt('password'),
            'role' => 'customer',
        ]);

        $token = $user->createToken('Personal Access Token')->accessToken;

        $response = $this->withHeaders([
            'Authorization' => 'Bearer ' . $token,
        ])->getJson('/wp-json/brags/v1/customer/profile');

        $response->assertStatus(200)
            ->assertJsonPath('data.email', 'john@example.com');
    }

    /** @test */
    public function it_ranks_suggested_videos_correctly()
    {
        $seller = User::create([
            'name'  => 'Seller User',
            'email' => 'seller@example.com',
            'password' => bcrypt('password'),
            'role' => 'seller',
        ]);

        $brand1 = Brand::create([
            'name' => 'Brand One',
            'slug' => 'brand-one',
            'seller_id' => $seller->id,
            'status' => 'publish',
            'trademark_number' => '1234',
        ]);

        $brand2 = Brand::create([
            'name' => 'Brand Two',
            'slug' => 'brand-two',
            'seller_id' => $seller->id,
            'status' => 'publish',
            'trademark_number' => '5678',
        ]);

        $category1 = Category::create([
            'name' => 'Interest Cat',
            'slug' => 'interest-cat',
            'parent' => 0,
        ]);

        $category2 = Category::create([
            'name' => 'Other Cat',
            'slug' => 'other-cat',
            'parent' => 0,
        ]);

        $user = User::create([
            'name'  => 'John Doe',
            'email' => 'john@example.com',
            'password' => bcrypt('password'),
            'role' => 'customer',
            'user_interests' => [$category1->id],
            'followed_brands' => [$brand1->id],
        ]);

        $token = $user->createToken('Personal Access Token')->accessToken;

        // Create a regular video
        $video1 = Video::create([
            'seller_id'   => $seller->id,
            'brand_id'    => $brand2->id, // not followed
            'category_id' => $category1->id, // matching interest
            'status'      => 'publish',
            'caption'     => 'Interest Match Video',
            'age_restriction' => 'all',
            'destination_link' => 'https://example.com',
        ]);

        // Create a boosted video
        $video2 = Video::create([
            'seller_id'   => $seller->id,
            'brand_id'    => $brand2->id,
            'category_id' => $category2->id,
            'status'      => 'publish',
            'caption'     => 'Boosted Video',
            'age_restriction' => 'all',
            'destination_link' => 'https://example.com',
        ]);

        Campaign::create([
            'seller_id'  => $seller->id,
            'name'       => 'Boost Plan',
            'boost_plan' => 'all_30',
            'video_ids'  => [$video2->id],
            'status'     => 'active',
            'budget'     => 500.00,
            'start_date' => now(),
            'end_date'   => now()->addDays(30),
        ]);

        $response = $this->withHeaders([
            'Authorization' => 'Bearer ' . $token,
        ])->getJson('/wp-json/brags/v1/customer/videos/suggested');

        $response->assertStatus(200);
        
        // Assert boosted video comes first in feed
        $items = $response->json('data');
        $this->assertNotEmpty($items);
        $this->assertEquals($video2->id, $items[0]['id']);
    }

    /** @test */
    public function it_can_swipe_videos()
    {
        $seller = User::create([
            'name'  => 'Seller User',
            'email' => 'seller@example.com',
            'password' => bcrypt('password'),
            'role' => 'seller',
        ]);

        $brand = Brand::create([
            'name' => 'Brand One',
            'slug' => 'brand-one',
            'seller_id' => $seller->id,
            'status' => 'publish',
            'trademark_number' => '1234',
        ]);

        $category = Category::create([
            'name' => 'Interest Cat',
            'slug' => 'interest-cat',
            'parent' => 0,
        ]);

        $user = User::create([
            'name'  => 'John Doe',
            'email' => 'john@example.com',
            'password' => bcrypt('password'),
            'role' => 'customer',
        ]);

        $token = $user->createToken('Personal Access Token')->accessToken;

        $video = Video::create([
            'seller_id'   => $seller->id,
            'brand_id'    => $brand->id,
            'category_id' => $category->id,
            'status'      => 'publish',
            'caption'     => 'Test brag video',
            'age_restriction' => 'all',
            'destination_link' => 'https://example.com',
        ]);

        $response = $this->withHeaders([
            'Authorization' => 'Bearer ' . $token,
        ])->postJson('/wp-json/brags/v1/customer/videos/swipe', [
            'video_id'  => $video->id,
            'direction' => 'left', // Wishlist
        ]);

        $response->assertStatus(200);

        // Verify it was added to wishlist
        $user->refresh();
        $this->assertContains($video->id, $user->shnoup_wishlist);

        // Verify notifications were stored in the database
        $this->assertDatabaseHas('notifications', [
            'user_id' => $user->id,
            'title'   => 'Added to Wishlist',
        ]);

        $this->assertDatabaseHas('notifications', [
            'user_id' => $seller->id,
            'title'   => 'Item Added to Wishlist',
        ]);
    }

    /** @test */
    public function it_can_report_video()
    {
        $customer = User::factory()->create(['role' => 'customer']);
        $token = $customer->createToken('TestToken')->accessToken;

        $seller = User::factory()->create(['role' => 'seller']);
        $brand = Brand::create([
            'name' => 'Brand Seven',
            'slug' => 'brand-seven',
            'seller_id' => $seller->id,
            'status' => 'publish',
        ]);
        $category = Category::create([
            'name' => 'Category Seven',
            'slug' => 'category-seven',
        ]);

        $video = Video::create([
            'seller_id'   => $seller->id,
            'brand_id'    => $brand->id,
            'category_id' => $category->id,
            'status'      => 'publish',
            'caption'     => 'Reporting test video',
            'age_restriction' => 'all',
            'destination_link' => 'https://example.com',
        ]);

        $response = $this->withHeaders([
            'Authorization' => 'Bearer ' . $token,
        ])->postJson("/wp-json/brags/v1/customer/videos/{$video->id}/report", [
            'reason'  => 'Inappropriate content',
            'details' => 'Offensive overlays',
        ]);

        $response->assertStatus(200);
        $response->assertJson([
            'status'  => 'success',
            'message' => 'Video reported successfully. Our moderation team will review it.',
        ]);

        $this->assertDatabaseHas('content_reports', [
            'user_id' => $customer->id,
            'reportable_id' => $video->id,
            'reportable_type' => Video::class,
            'reason' => 'Inappropriate content',
            'details' => 'Offensive overlays',
        ]);
    }

    /** @test */
    public function it_can_report_brand()
    {
        $customer = User::factory()->create(['role' => 'customer']);
        $token = $customer->createToken('TestToken')->accessToken;

        $seller = User::factory()->create(['role' => 'seller']);
        $brand = Brand::create([
            'name' => 'Brand Eight',
            'slug' => 'brand-eight',
            'seller_id' => $seller->id,
            'status' => 'publish',
        ]);

        $response = $this->withHeaders([
            'Authorization' => 'Bearer ' . $token,
        ])->postJson("/wp-json/brags/v1/customer/brands/{$brand->id}/report", [
            'reason'  => 'Trademark infringement',
            'details' => 'Using our name',
        ]);

        $response->assertStatus(200);
        $response->assertJson([
            'status'  => 'success',
            'message' => 'Seller has been reported successfully. Thank you.',
        ]);

        $this->assertDatabaseHas('content_reports', [
            'user_id' => $customer->id,
            'reportable_id' => $brand->id,
            'reportable_type' => Brand::class,
            'reason' => 'Trademark infringement',
            'details' => 'Using our name',
        ]);
    }

    /** @test */
    public function it_sends_email_on_order_completion()
    {
        \Illuminate\Support\Facades\Mail::fake();

        $customer = User::create([
            'name'  => 'Corporate Solutions Pvt. Ltd.',
            'email' => 'accounts@corporatesolutions.com',
            'password' => bcrypt('password'),
            'role' => 'customer',
        ]);

        $order = Order::create([
            'user_id' => $customer->id,
            'status' => 'pending',
            'total' => 20968.60,
            'currency' => 'inr',
            'type' => 'checkout',
            'shipping_address' => [
                'address_1' => '456, Corporate Tower',
                'city' => 'Ahmedabad',
                'postcode' => '380015',
                'country' => 'India',
            ]
        ]);

        OrderItem::create([
            'order_id' => $order->id,
            'product_id' => 1,
            'quantity' => 10,
            'price' => 500.00,
        ]);

        // Transition order status to completed
        $order->update(['status' => 'completed']);

        // Verify mail was sent
        \Illuminate\Support\Facades\Mail::assertSent(\App\Mail\OrderSuccessMail::class, function ($mail) use ($customer) {
            return $mail->hasTo($customer->email);
        });
    }

    /** @test */
    public function it_can_perform_social_login_with_varying_payloads()
    {
        $payload = [
            'provider' => 'google',
            'token' => 'eyJhbGciOiJSUzI1NiIs...',
            'email' => 'devicefablead@gmail.com',
            'emailid' => 'devicefablead@gmail.com',
            'name' => 'Fablead Device',
            'username' => 'devicefablead',
            'fcm_token' => 'test_fcm_token'
        ];

        $response = $this->postJson('/wp-json/brags/v1/customer/social-login', $payload);

        $response->assertStatus(201);
        $response->assertJson([
            'status' => 'success',
            'data' => [
                'email' => 'devicefablead@gmail.com',
                'display_name' => 'Fablead Device',
                'social_login' => [
                    'provider' => 'google',
                    'social_id' => 'eyJhbGciOiJSUzI1NiIs...'
                ]
            ]
        ]);

        $this->assertDatabaseHas('users', [
            'email' => 'devicefablead@gmail.com',
            'name' => 'Fablead Device',
            'fcm_token' => 'test_fcm_token'
        ]);
    }

    /** @test */
    public function it_returns_approved_for_owned_published_brands()
    {
        $vendor = User::create([
            'name' => 'Test Vendor',
            'email' => 'vendor@test.com',
            'password' => bcrypt('password'),
            'role' => 'seller',
        ]);
        $vendor->assignRole('seller');

        $brand = Brand::create([
            'name' => 'Vendor Own Brand',
            'slug' => 'vendor-own-brand',
            'seller_id' => $vendor->id,
            'status' => 'publish',
        ]);

        $token = $vendor->createToken('Personal Access Token')->accessToken;

        $response = $this->withHeaders([
            'Authorization' => 'Bearer ' . $token,
        ])->getJson('/wp-json/brags/v1/vendor/brands');

        $response->assertStatus(200);
        $response->assertJsonFragment([
            'id' => $brand->id,
            'name' => 'Vendor Own Brand',
            'association_status' => 'approved',
        ]);
    }

    /** @test */
    public function it_returns_approved_for_general_brand_automatically()
    {
        // Create another vendor who does NOT own the General Brand
        $otherVendor = User::create([
            'name' => 'Other Vendor',
            'email' => 'other_vendor@test.com',
            'password' => bcrypt('password'),
            'role' => 'seller',
        ]);
        $otherVendor->assignRole('seller');

        // Create a different seller who will own the General Brand
        $ownerSeller = User::create([
            'name' => 'Owner Seller',
            'email' => 'owner@test.com',
            'password' => bcrypt('password'),
            'role' => 'seller',
        ]);

        // Create the General Brand owned by a different seller
        Brand::create([
            'name' => 'General Brand',
            'slug' => 'general-brand',
            'seller_id' => $ownerSeller->id,
            'status' => 'publish',
        ]);

        // Login as the OTHER vendor (who does not own General Brand)
        $token = $otherVendor->createToken('Personal Access Token')->accessToken;

        $response = $this->withHeaders([
            'Authorization' => 'Bearer ' . $token,
        ])->getJson('/wp-json/brags/v1/vendor/brands');

        $response->assertStatus(200);
        // General Brand should be 'approved' even for vendors who don't own it
        $response->assertJsonFragment([
            'slug' => 'general-brand',
            'association_status' => 'approved',
        ]);
    }
}
