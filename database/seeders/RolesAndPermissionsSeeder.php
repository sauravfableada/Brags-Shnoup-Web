<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Role;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;

class RolesAndPermissionsSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Reset cached roles and permissions
        app()[\Spatie\Permission\PermissionRegistrar::class]->forgetCachedPermissions();

        // Create Spatie roles if they don't exist
        $roles = ['administrator', 'seller', 'customer'];
        foreach ($roles as $roleName) {
            Role::firstOrCreate(['name' => $roleName, 'guard_name' => 'api']);
            Role::firstOrCreate(['name' => $roleName, 'guard_name' => 'web']);
        }

        // Initialize Passport personal access client if not exists
        if (Schema::hasTable('oauth_clients')) {
            $personalClientExists = DB::table('oauth_clients')
                ->where('personal_access_client', 1)
                ->exists();

            if (!$personalClientExists) {
                $clientId = DB::table('oauth_clients')->insertGetId([
                    'name' => 'Shnoup Personal Access Client',
                    'secret' => Str::random(40),
                    'provider' => 'users',
                    'redirect' => 'http://localhost',
                    'personal_access_client' => 1,
                    'password_client' => 0,
                    'revoked' => 0,
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);

                DB::table('oauth_personal_access_clients')->insert([
                    'client_id' => $clientId,
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);
            }
        }

        // Create dummy users
        $admin = \App\Models\User::firstOrCreate(
            ['email' => 'admin@shnoup.com'],
            [
                'name' => 'Admin User',
                'password' => bcrypt('password'),
                'role' => 'administrator',
                'phone' => '1234567890',
            ]
        );
        $admin->assignRole('administrator');

        $seller = \App\Models\User::firstOrCreate(
            ['email' => 'seller@shnoup.com'],
            [
                'name' => 'Seller User',
                'password' => bcrypt('password'),
                'role' => 'seller',
                'phone' => '0987654321',
            ]
        );
        $seller->assignRole('seller');

        $customer = \App\Models\User::firstOrCreate(
            ['email' => 'customer@shnoup.com'],
            [
                'name' => 'Customer User',
                'password' => bcrypt('password'),
                'role' => 'customer',
                'phone' => '1122334455',
            ]
        );
        $customer->assignRole('customer');

        // Seed default settings
        $defaultSettings = [
            'site_name' => 'SHNOUP',
            'site_email' => 'info@shnoup.com',
            'mail_host' => 'smtp.mailtrap.io',
            'mail_port' => '2525',
            'mail_username' => '',
            'mail_password' => '',
            'mail_encryption' => 'tls',
            'mail_from_address' => 'noreply@shnoup.com',
            'mail_from_name' => 'SHNOUP Support',
            'stripe_key' => '',
            'stripe_secret' => '',
            'stripe_webhook_secret' => '',
            'razorpay_key_id' => '',
            'razorpay_key_secret' => '',
            'fb_pixel_id' => '',
            'fb_app_id' => '',
            'fb_access_token' => '',
            'google_conversion_id' => '',
            'google_tag_id' => '',
            'instagram_feed_token' => '',
            'whatsapp_api_key' => '',
            'whatsapp_phone_number_id' => '',
            'fcm_server_key' => '',
            'enable_push_notifications' => 'yes',
            'invoice_company_name' => 'SHNOUP Ltd.',
            'invoice_company_address' => 'London, UK',
            'invoice_vat_number' => '',
        ];

        foreach ($defaultSettings as $key => $value) {
            \App\Models\Setting::firstOrCreate(
                ['key' => $key],
                ['value' => $value]
            );
        }
    }
}
