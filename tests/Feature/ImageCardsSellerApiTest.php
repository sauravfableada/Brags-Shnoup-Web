<?php

namespace Tests\Feature;

use App\Models\Brand;
use App\Models\Category;
use App\Models\MediaUpload;
use App\Models\User;
use App\Models\Video;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class ImageCardsSellerApiTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        \Illuminate\Support\Facades\Artisan::call('passport:client', [
            '--personal' => true,
            '--name' => 'Test Client',
            '--no-interaction' => true,
        ]);
    }

    private function createSeller(): array
    {
        $seller = User::factory()->create([
            'role'                       => 'seller',
            'vendor_subscription_active' => 'active',
        ]);

        $brand = Brand::create([
            'name'      => 'Nike Sportswear',
            'slug'      => 'nike-sportswear',
            'status'    => 'publish',
            'seller_id' => $seller->id,
        ]);

        $category = Category::create([
            'name'   => 'Footwear',
            'slug'   => 'footwear',
            'parent' => 0,
            'count'  => 0,
        ]);

        $token = $seller->createToken('test')->accessToken;

        return [$seller, $brand, $category, $token];
    }

    public function test_seller_can_publish_image_card_with_uploaded_images(): void
    {
        Storage::fake('public');
        [$seller, $brand, $category, $token] = $this->createSeller();

        $images = [
            UploadedFile::fake()->image('shoe1.jpg', 600, 600),
            UploadedFile::fake()->image('shoe2.png', 600, 600),
            UploadedFile::fake()->image('shoe3.jpg', 600, 600),
        ];

        $response = $this->withHeader('Authorization', 'Bearer ' . $token)
            ->post('/wp-json/brags/v1/vendor/videos/publish', [
                'media_type'       => 'image',
                'title'            => 'Air Max Special Edition',
                'caption'          => 'New drop available this weekend only!',
                'destination_link' => 'https://nike.com/air-max',
                'brand_id'         => $brand->id,
                'category_id'      => $category->id,
                'price'            => 129.99,
                'images'           => $images,
            ]);

        $response->assertStatus(200)
            ->assertJsonPath('status', 'success')
            ->assertJsonPath('message', 'Image Card published successfully.')
            ->assertJsonPath('data.media_type', 'image')
            ->assertJsonPath('data.video_url', '')
            ->assertJsonPath('data.caption', 'New drop available this weekend only!');

        $responseData = $response->json('data');
        $this->assertCount(3, $responseData['images']);
        $this->assertCount(3, $responseData['image_attachment_ids']);
        $this->assertEquals($responseData['thumbnail_url'], $responseData['images'][0]);

        $this->assertDatabaseHas('videos', [
            'id'         => $responseData['id'],
            'media_type' => 'image',
            'status'     => 'pending',
            'seller_id'  => $seller->id,
        ]);
    }

    public function test_image_card_publish_fails_when_images_count_is_invalid(): void
    {
        Storage::fake('public');
        [$seller, $brand, $category, $token] = $this->createSeller();

        // 1. Zero images
        $responseZero = $this->withHeader('Authorization', 'Bearer ' . $token)
            ->post('/wp-json/brags/v1/vendor/videos/publish', [
                'media_type'       => 'image',
                'caption'          => 'No images card',
                'destination_link' => 'https://example.com',
                'brand_id'         => $brand->id,
                'category_id'      => $category->id,
            ]);

        $responseZero->assertStatus(422)
            ->assertJsonPath('message', 'Image Cards must contain between 1 and 5 images.');

        // 2. More than 5 images (6 images)
        $sixImages = [
            UploadedFile::fake()->image('img1.jpg'),
            UploadedFile::fake()->image('img2.jpg'),
            UploadedFile::fake()->image('img3.jpg'),
            UploadedFile::fake()->image('img4.jpg'),
            UploadedFile::fake()->image('img5.jpg'),
            UploadedFile::fake()->image('img6.jpg'),
        ];

        $responseSix = $this->withHeader('Authorization', 'Bearer ' . $token)
            ->post('/wp-json/brags/v1/vendor/videos/publish', [
                'media_type'       => 'image',
                'caption'          => 'Six images card',
                'destination_link' => 'https://example.com',
                'brand_id'         => $brand->id,
                'category_id'      => $category->id,
                'images'           => $sixImages,
            ]);

        $responseSix->assertStatus(422)
            ->assertJsonPath('message', 'Image Cards must contain between 1 and 5 images.');
    }

    public function test_seller_can_save_draft_image_card_and_update_it(): void
    {
        Storage::fake('public');
        [$seller, $brand, $category, $token] = $this->createSeller();

        $images = [
            UploadedFile::fake()->image('card1.jpg'),
            UploadedFile::fake()->image('card2.jpg'),
        ];

        // Save draft
        $draftRes = $this->withHeader('Authorization', 'Bearer ' . $token)
            ->post('/wp-json/brags/v1/vendor/videos/draft', [
                'media_type'       => 'image',
                'caption'          => 'Draft Card Title',
                'destination_link' => 'https://example.com/draft',
                'brand_id'         => $brand->id,
                'category_id'      => $category->id,
                'images'           => $images,
            ]);

        $draftRes->assertStatus(200)
            ->assertJsonPath('status', 'success')
            ->assertJsonPath('message', 'Draft Image Card saved successfully.')
            ->assertJsonPath('data.media_type', 'image')
            ->assertJsonPath('data.status', 'draft');

        $cardId = $draftRes->json('data.id');

        // Update draft
        $updateRes = $this->withHeader('Authorization', 'Bearer ' . $token)
            ->putJson('/wp-json/brags/v1/vendor/videos/draft/' . $cardId, [
                'caption'          => 'Updated Draft Title',
                'destination_link' => 'https://example.com/draft-updated',
                'price'            => 49.99,
            ]);

        $updateRes->assertStatus(200)
            ->assertJsonPath('status', 'success')
            ->assertJsonPath('message', 'Draft Image Card updated successfully.')
            ->assertJsonPath('data.caption', 'Updated Draft Title')
            ->assertJsonPath('data.price', '£49.99');
    }

    public function test_video_publish_regression_validation(): void
    {
        Storage::fake('public');
        [$seller, $brand, $category, $token] = $this->createSeller();

        // 1. Video publish fails when no video is provided
        $failRes = $this->withHeader('Authorization', 'Bearer ' . $token)
            ->post('/wp-json/brags/v1/vendor/videos/publish', [
                'media_type'       => 'video',
                'caption'          => 'Missing video test',
                'destination_link' => 'https://example.com',
                'brand_id'         => $brand->id,
                'category_id'      => $category->id,
            ]);

        $failRes->assertStatus(422)
            ->assertJsonPath('message', 'Please upload a video before continuing.');

        // 2. Video publish succeeds when video attachment is provided
        $videoMedia = MediaUpload::create([
            'user_id'  => $seller->id,
            'type'     => MediaUpload::TYPE_VIDEO,
            'url'      => 'https://example.com/video.mp4',
            'rel_path' => 'videos/video.mp4',
        ]);

        $passRes = $this->withHeader('Authorization', 'Bearer ' . $token)
            ->post('/wp-json/brags/v1/vendor/videos/publish', [
                'media_type'          => 'video',
                'video_attachment_id' => $videoMedia->id,
                'caption'             => 'Valid video post',
                'destination_link'    => 'https://example.com',
                'brand_id'            => $brand->id,
                'category_id'         => $category->id,
            ]);

        $passRes->assertStatus(200)
            ->assertJsonPath('status', 'success')
            ->assertJsonPath('message', 'Video published successfully.')
            ->assertJsonPath('data.media_type', 'video')
            ->assertJsonPath('data.video_url', 'https://example.com/video.mp4');
    }
}

