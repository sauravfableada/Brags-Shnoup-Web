<?php

namespace Database\Seeders;

use App\Models\Notification;
use App\Models\User;
use Illuminate\Database\Seeder;

class NotificationSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Seed for the first admin user found
        $admin = User::where('role', 'administrator')->first();

        if (!$admin) {
            $this->command->warn('No administrator user found. Skipping notification seeder.');
            return;
        }

        $notifications = [
            [
                'type'        => 'success',
                'title'       => 'New Seller Registration',
                'message'     => 'John Doe has completed seller registration and is pending approval.',
                'icon'        => 'fa-solid fa-user-check',
                'action_url'  => '/sellers',
                'action_label'=> 'Review Seller',
                'is_read'     => false,
            ],
            [
                'type'        => 'warning',
                'title'       => 'Brand Approval Required',
                'message'     => '"TechStyle Apparel" has submitted a new brand request awaiting your review.',
                'icon'        => 'fa-solid fa-tag',
                'action_url'  => '/brands',
                'action_label'=> 'Review Brand',
                'is_read'     => false,
            ],
            [
                'type'        => 'danger',
                'title'       => 'Content Report Escalated',
                'message'     => 'A video has been reported 5 times for inappropriate content and needs immediate review.',
                'icon'        => 'fa-solid fa-flag',
                'action_url'  => '/videos',
                'action_label'=> 'View Video',
                'is_read'     => false,
            ],
            [
                'type'        => 'info',
                'title'       => 'New Support Ticket',
                'message'     => 'Customer Sarah Johnson opened ticket #TK-4821: "Unable to complete checkout".',
                'icon'        => 'fa-solid fa-headset',
                'action_url'  => '/support',
                'action_label'=> 'View Ticket',
                'is_read'     => false,
            ],
            [
                'type'        => 'success',
                'title'       => 'Subscription Activated',
                'message'     => 'Seller "Fresh Farms" has activated the Premium subscription plan.',
                'icon'        => 'fa-solid fa-crown',
                'action_url'  => null,
                'action_label'=> null,
                'is_read'     => false,
            ],
            [
                'type'        => 'warning',
                'title'       => 'Low Stock Alert',
                'message'     => 'Several products from "Nature\'s Best" brand are running critically low on stock.',
                'icon'        => 'fa-solid fa-box',
                'action_url'  => null,
                'action_label'=> null,
                'is_read'     => true,
            ],
            [
                'type'        => 'info',
                'title'       => 'Weekly Report Ready',
                'message'     => 'Your weekly marketplace performance report is now available for download.',
                'icon'        => 'fa-solid fa-chart-bar',
                'action_url'  => '/dashboard',
                'action_label'=> 'View Report',
                'is_read'     => true,
            ],
            [
                'type'        => 'success',
                'title'       => 'Order Milestone Reached',
                'message'     => 'Congratulations! Your marketplace has processed its 10,000th order today.',
                'icon'        => 'fa-solid fa-trophy',
                'action_url'  => null,
                'action_label'=> null,
                'is_read'     => true,
            ],
        ];

        foreach ($notifications as $data) {
            Notification::create(array_merge($data, ['user_id' => $admin->id]));
        }

        $this->command->info("Created " . count($notifications) . " sample notifications for {$admin->name}.");
    }
}
