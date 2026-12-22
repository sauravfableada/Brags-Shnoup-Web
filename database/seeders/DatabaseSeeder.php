<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $this->call(RolesAndPermissionsSeeder::class);
        $this->call(CategorySeeder::class);
        $this->call(SubscriptionPackageSeeder::class);
        $this->call(BoostPlanSeeder::class);

        // Create a default administrator user
        $admin = User::firstOrCreate(
            ['email' => 'admin@shnoup.com'],
            [
                'name' => 'Admin User',
                'password' => bcrypt('password'), // password is 'password'
                'email_verified_at' => now(),
            ]
        );

        // Assign the administrator role if it exists
        if (!$admin->hasRole('administrator')) {
            $admin->assignRole('administrator');
        }
    }
}
