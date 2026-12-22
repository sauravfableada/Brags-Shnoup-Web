<?php

namespace Tests\Feature;

use App\Models\Brand;
use App\Models\Category;
use App\Models\User;
use App\Models\Video;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class VendorVideoUpdateApiTest extends TestCase
{
    use RefreshDatabase;

    public function test_seller_can_update_their_video_caption_and_details(): void
    {
        $seller = User::factory()->create([
            'role' => 'seller',
            'vendor_subscription_active' => 'active',
        ]);

        $brand = Brand::create([
            'name' => 'Test Brand',
            'slug' => 'test-brand',
            'status' => 'publish',
            'seller_id' => $seller->id,
        ]);

        $category = Category::create([
            'name' => 'Test Category',
            'slug' => 'test-category',
            'parent' => 0,
            'count' => 0,
        ]);

        $video = Video::create([
            'seller_id' => $seller->id,
            'brand_id' => $brand->id,
            'category_id' => $category->id,
            'age_restriction' => 'all',
            'destination_link' => 'https://example.com',
            'price' => 10.00,
            'keywords' => 'old',
            'location' => 'Old City',
            'brags_tag' => 'old-tag',
            'shnoupon_code' => 'OLD10',
            'text_overlay' => 'Old overlay',
            'caption' => 'Old caption',
            'video_url' => 'https://example.com/video.mp4',
            'thumbnail_url' => 'https://example.com/thumb.jpg',
            'status' => 'publish',
        ]);

        $token = $seller->createToken('test')->accessToken;

        $response = $this->withHeader('Authorization', 'Bearer ' . $token)
            ->putJson('/wp-json/brags/v1/vendor/videos/' . $video->id, [
                'caption' => 'Updated caption',
                'keywords' => 'summer, sale',
                'location' => 'New City',
                'price' => 19.99,
                'brand_id' => $brand->id,
                'category_id' => $category->id,
            ]);

        $response->assertStatus(200)
            ->assertJsonPath('status', 'success')
            ->assertJsonPath('data.caption', 'Updated caption')
            ->assertJsonPath('data.keywords', 'summer, sale')
            ->assertJsonPath('data.location', 'New City');

        $this->assertSame('Updated caption', $video->fresh()->caption);
        $this->assertSame('summer, sale', $video->fresh()->keywords);
        $this->assertSame('New City', $video->fresh()->location);
    }
}
