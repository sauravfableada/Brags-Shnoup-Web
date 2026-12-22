<?php

namespace Tests\Feature;

use Tests\TestCase;
use App\Models\User;
use App\Models\Video;
use App\Models\VideoComment;
use App\Models\Wishlist;
use App\Models\Notification;

class SellerFeaturesTest extends TestCase
{
    public function test_vendor_can_reply_to_comment_and_consumer_gets_nested_reply_tree()
    {
        $seller = User::factory()->create([
            'role' => 'seller',
            'pw_user_status' => 'approved',
            'seller_status' => 'approved',
        ]);

        $customer = User::factory()->create([
            'role' => 'customer',
        ]);

        $video = Video::create([
            'seller_id' => $seller->id,
            'caption' => 'Seller Test Video',
            'video_url' => 'https://example.com/video.mp4',
            'status' => 'publish',
            'comments_enabled' => true,
        ]);

        // 1. Customer posts a comment
        $comment = VideoComment::create([
            'video_id' => $video->id,
            'user_id' => $customer->id,
            'comment' => 'Is this item available in blue?',
            'is_approved' => true,
        ]);

        // 2. Seller replies to comment via Vendor API
        $response = $this->actingAs($seller, 'api')
            ->postJson("/wp-json/brags/v1/vendor/videos/{$video->id}/comments/{$comment->id}/reply", [
                'comment' => 'Yes, blue color is available in stock!',
            ]);

        $response->assertStatus(201)
            ->assertJson([
                'status' => 'success',
                'data' => [
                    'is_seller_reply' => true,
                    'comment' => 'Yes, blue color is available in stock!',
                ],
            ]);

        // 3. Customer lists comments and sees nested replies
        $listResponse = $this->getJson("/wp-json/brags/v1/customer/videos/{$video->id}/comments");

        $listResponse->assertStatus(200);
        $data = $listResponse->json('data');
        $this->assertNotEmpty($data);
        $this->assertEquals('Is this item available in blue?', $data[0]['comment']);
        $this->assertNotEmpty($data[0]['replies']);
        $this->assertEquals('Yes, blue color is available in stock!', $data[0]['replies'][0]['comment']);
        $this->assertTrue($data[0]['replies'][0]['is_seller_reply']);
    }

    public function test_vendor_can_update_shnoupon_and_notify_wishlist_users()
    {
        $seller = User::factory()->create([
            'role' => 'seller',
            'pw_user_status' => 'approved',
            'seller_status' => 'approved',
        ]);

        $customer = User::factory()->create([
            'role' => 'customer',
            'shnoup_wishlist' => [],
        ]);

        $video = Video::create([
            'seller_id' => $seller->id,
            'caption' => 'Wishlist Promo Video',
            'video_url' => 'https://example.com/video2.mp4',
            'status' => 'publish',
        ]);

        // Customer saves video to wishlist
        Wishlist::create([
            'user_id' => $customer->id,
            'video_id' => $video->id,
        ]);
        $customer->shnoup_wishlist = [$video->id];
        $customer->save();

        // Vendor updates SHNOUPON code post-publication
        $response = $this->actingAs($seller, 'api')
            ->postJson("/wp-json/brags/v1/vendor/videos/{$video->id}/shnoupon", [
                'shnoupon_code' => 'SAVE20OFF',
            ]);

        $response->assertStatus(200)
            ->assertJson([
                'status' => 'success',
                'shnoupon_code' => 'SAVE20OFF',
            ]);

        // Verify video model updated
        $video->refresh();
        $this->assertEquals('SAVE20OFF', $video->shnoupon_code);

        // Verify notification sent to wishlist user
        $notification = Notification::where('user_id', $customer->id)->first();
        $this->assertNotNull($notification);
        $this->assertEquals('SHNOUPON Added!', $notification->title);
    }
}
