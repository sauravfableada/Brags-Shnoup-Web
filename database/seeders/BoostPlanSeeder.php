<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\BoostPlan;

class BoostPlanSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        BoostPlan::updateOrCreate(
            ['id' => 1],
            [
                'name' => 'Category Boost',
                'price' => 60.00,
                'duration_days' => 3,
                'description' => 'Promoted SHNOUP appears exclusively within your selected category.',
                'allowed_categories' => 1,
                'status' => true
            ]
        );

        BoostPlan::updateOrCreate(
            ['id' => 2],
            [
                'name' => 'All Categories Boost',
                'price' => 600.00,
                'duration_days' => 30,
                'description' => 'Promoted SHNOUP appears across all relevant categories.',
                'allowed_categories' => 0, // 0 means all categories
                'status' => true
            ]
        );
    }
}
