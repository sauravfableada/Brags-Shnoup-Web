<?php

namespace Tests\Feature;

use Tests\TestCase;
use App\Models\User;
use App\Models\Video;
use App\Models\VideoComment;
use App\Models\CommentReport;

class AdminCommentModerationTest extends TestCase
{
    public function test_customer_can_report_comment_and_admin_can_moderate_or_dismiss()
    {
        $admin = User::factory()->create([
            'role' => 'administrator',
        ]);

        $customer = User::factory()->create([
            'role' => 'customer',
        ]);

        $video = Video::create([
            'seller_id' => $admin->id,
            'caption' => 'Comment Moderation Test Video',
            'video_url' => 'https://example.com/mod_video.mp4',
            'status' => 'publish',
            'comments_enabled' => true,
        ]);

        $comment = VideoComment::create([
            'video_id' => $video->id,
            'user_id' => $customer->id,
            'comment' => 'This is an offensive test comment!',
            'is_approved' => true,
        ]);

        // 1. Customer reports the comment
        $response = $this->actingAs($customer, 'api')
            ->postJson("/wp-json/brags/v1/customer/comments/{$comment->id}/report", [
                'reason' => 'Offensive Language',
                'details' => 'Contains offensive terms.',
            ]);

        $response->assertStatus(200)
            ->assertJson([
                'status' => 'success',
                'message' => 'Comment reported successfully. Our moderation team will review it.',
            ]);

        $this->assertDatabaseHas('comment_reports', [
            'comment_id' => $comment->id,
            'reason' => 'Offensive Language',
            'status' => 'pending',
        ]);

        $report = CommentReport::where('comment_id', $comment->id)->first();

        // 2. Admin views reported comments list
        $adminIndex = $this->actingAs($admin)
            ->get('/comment-reports');
        $adminIndex->assertStatus(200);

        // 3. Admin deletes the inappropriate comment
        $deleteResponse = $this->actingAs($admin)
            ->delete("/comment-reports/{$report->id}");

        $deleteResponse->assertRedirect();
        
        // Assert comment removed from DB
        $this->assertDatabaseMissing('video_comments', [
            'id' => $comment->id,
        ]);

        // Assert report marked as actioned
        $report->refresh();
        $this->assertEquals('actioned', $report->status);
    }
}
