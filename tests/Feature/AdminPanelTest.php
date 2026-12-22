<?php

namespace Tests\Feature;

use App\Models\User;
use App\Models\Category;
use App\Models\Brand;
use App\Models\Video;
use App\Models\SupportTicket;
use App\Models\ContentReport;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminPanelTest extends TestCase
{
    use RefreshDatabase;

    protected $seed = true; // Seed roles and permissions

    private function getAdminUser()
    {
        $admin = User::factory()->create(['role' => 'administrator']);
        $admin->assignRole('administrator');
        return $admin;
    }

    private function getRegularUser()
    {
        $user = User::factory()->create(['role' => 'customer']);
        $user->assignRole('customer');
        return $user;
    }

    /** @test */
    public function non_admins_cannot_access_admin_routes()
    {
        $user = $this->getRegularUser();

        $response = $this->actingAs($user)->get('/dashboard');
        $response->assertStatus(403);

        $response = $this->actingAs($user)->get('/categories');
        $response->assertStatus(403);
    }

    /** @test */
    public function admins_can_access_dashboard()
    {
        $admin = $this->getAdminUser();

        $response = $this->actingAs($admin)->get('/dashboard');
        $response->assertStatus(200);
    }

    /** @test */
    public function admin_can_manage_categories()
    {
        $admin = $this->getAdminUser();

        // 1. Create
        $response = $this->actingAs($admin)->post('/categories', [
            'name' => 'Automotive',
            'description' => 'Cars and bikes',
        ]);
        $response->assertRedirect('/categories');
        $this->assertDatabaseHas('categories', ['name' => 'Automotive']);

        $category = Category::where('name', 'Automotive')->first();

        // 2. Edit
        $response = $this->actingAs($admin)->put("/categories/{$category->id}", [
            'name' => 'Automotive & Bikes',
            'description' => 'Cars, motorbikes, etc',
        ]);
        $response->assertRedirect('/categories');
        $this->assertDatabaseHas('categories', ['name' => 'Automotive & Bikes']);

        // 3. Delete
        $response = $this->actingAs($admin)->delete("/categories/{$category->id}");
        $response->assertRedirect('/categories');
        $this->assertDatabaseMissing('categories', ['id' => $category->id]);
    }

    /** @test */
    public function admin_can_moderate_brands()
    {
        $admin = $this->getAdminUser();
        $seller = User::factory()->create(['role' => 'seller']);

        // 1. Create Brand
        $response = $this->actingAs($admin)->post('/brands', [
            'name' => 'Propose Brand X',
            'status' => 'pending',
        ]);
        $response->assertRedirect('/brands');
        $this->assertDatabaseHas('brands', ['name' => 'Propose Brand X']);

        $brand = Brand::where('name', 'Propose Brand X')->first();

        // 2. Update Brand
        $response = $this->actingAs($admin)->put("/brands/{$brand->id}", [
            'name' => 'Updated Brand X',
            'status' => 'publish',
        ]);
        $response->assertRedirect('/brands');
        $brand->refresh();
        $this->assertEquals('Updated Brand X', $brand->name);
        $this->assertEquals('publish', $brand->status);

        // 3. Approve
        $response = $this->actingAs($admin)->post("/brands/{$brand->id}/approve");
        $response->assertRedirect('/brands');
        $brand->refresh();
        $this->assertEquals('publish', $brand->status);

        // 4. Reject/Draft
        $response = $this->actingAs($admin)->post("/brands/{$brand->id}/reject");
        $response->assertRedirect('/brands');
        $brand->refresh();
        $this->assertEquals('draft', $brand->status);

        // 5. Delete
        $response = $this->actingAs($admin)->delete("/brands/{$brand->id}");
        $response->assertRedirect('/brands');
        $this->assertDatabaseMissing('brands', ['id' => $brand->id]);
    }

    /** @test */
    public function admin_can_moderate_videos()
    {
        $admin = $this->getAdminUser();
        $seller = User::factory()->create(['role' => 'seller']);
        $brand = Brand::create(['name' => 'Brand Nine', 'slug' => 'brand-nine', 'status' => 'publish']);
        $category = Category::create(['name' => 'Category Nine', 'slug' => 'category-nine']);

        $video = Video::create([
            'seller_id' => $seller->id,
            'brand_id' => $brand->id,
            'category_id' => $category->id,
            'caption' => 'Bad video caption',
            'age_restriction' => 'all',
            'destination_link' => 'https://example.com',
            'status' => 'draft',
        ]);

        // Approve
        $response = $this->actingAs($admin)->post("/videos/{$video->id}/approve");
        $response->assertRedirect('/videos');
        $video->refresh();
        $this->assertEquals('publish', $video->status);

        // Reject
        $response = $this->actingAs($admin)->post("/videos/{$video->id}/reject");
        $response->assertRedirect('/videos');
        $video->refresh();
        $this->assertEquals('draft', $video->status);

        // Delete
        $response = $this->actingAs($admin)->delete("/videos/{$video->id}");
        $response->assertRedirect('/videos');
        $this->assertDatabaseMissing('videos', ['id' => $video->id]);
    }

    /** @test */
    public function admin_can_manage_content_reports()
    {
        $admin = $this->getAdminUser();
        $seller = User::factory()->create(['role' => 'seller']);
        $brand = Brand::create(['name' => 'Brand Ten', 'slug' => 'brand-ten', 'status' => 'publish']);
        $category = Category::create(['name' => 'Category Ten', 'slug' => 'category-ten']);

        $video = Video::create([
            'seller_id' => $seller->id,
            'brand_id' => $brand->id,
            'category_id' => $category->id,
            'caption' => 'Offensive video',
            'age_restriction' => 'all',
            'destination_link' => 'https://example.com',
            'status' => 'publish',
        ]);

        $report = ContentReport::create([
            'user_id' => $admin->id,
            'reportable_id' => $video->id,
            'reportable_type' => Video::class,
            'reason' => 'Inappropriate video content',
            'details' => 'profanity and offensive text overlays',
        ]);

        // Resolve report (Deletes video)
        $response = $this->actingAs($admin)->post("/reports/{$report->id}/resolve");
        $response->assertRedirect('/videos');
        $this->assertDatabaseMissing('videos', ['id' => $video->id]);
        $report->refresh();
        $this->assertEquals('resolved', $report->status);
    }

    /** @test */
    public function admin_can_manage_support_tickets()
    {
        $admin = $this->getAdminUser();
        $ticket = SupportTicket::create([
            'user_id' => $admin->id,
            'name' => 'John Customer',
            'email' => 'john@example.com',
            'subject' => 'Cannot checkout items',
            'message' => 'Stripe gives me error token card rejected.',
            'status' => 'Open',
        ]);

        // Reply to ticket
        $response = $this->actingAs($admin)->post("/support/{$ticket->id}/reply", [
            'message' => 'Please verify your card details and try again.',
            'status' => 'In Progress',
        ]);
        $response->assertRedirect("/support/{$ticket->id}");

        $ticket->refresh();
        $this->assertEquals('In Progress', $ticket->status);
        $this->assertDatabaseHas('support_ticket_logs', [
            'ticket_id' => $ticket->id,
            'user_id' => $admin->id,
            'message' => 'Please verify your card details and try again.',
        ]);
    }

    /** @test */
    public function it_can_manage_settings()
    {
        $admin = $this->getAdminUser();

        // 1. Get settings page
        $response = $this->actingAs($admin)->get('/settings');
        $response->assertStatus(200);

        // 2. Update settings
        $response = $this->actingAs($admin)->post('/settings', [
            'site_name' => 'SHNOUP V2',
            'mail_host' => 'smtp.newhost.com',
            'stripe_key' => 'pk_live_somekey',
            'razorpay_key_id' => 'rzp_live_someid',
        ]);
        $response->assertRedirect('/settings');

        $this->assertDatabaseHas('settings', [
            'key' => 'site_name',
            'value' => 'SHNOUP V2',
        ]);
        $this->assertDatabaseHas('settings', [
            'key' => 'mail_host',
            'value' => 'smtp.newhost.com',
        ]);
        $this->assertDatabaseHas('settings', [
            'key' => 'stripe_key',
            'value' => 'pk_live_somekey',
        ]);
        $this->assertDatabaseHas('settings', [
            'key' => 'razorpay_key_id',
            'value' => 'rzp_live_someid',
        ]);
    }

    /** @test */
    public function it_can_clear_tables()
    {
        $admin = $this->getAdminUser();

        // 1. Post to clear table
        $response = $this->actingAs($admin)->post('/settings/clear', [
            'table' => 'logs',
        ]);
        $response->assertRedirect('/settings');
        $response->assertSessionHas('success', 'Table Logs cleared successfully.');
    }
}
