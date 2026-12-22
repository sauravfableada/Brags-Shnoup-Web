<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\SubscriptionPackage;

class SubscriptionPackageSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        SubscriptionPackage::updateOrCreate(
            ['id' => 1],
            [
                'name' => 'SHNOUP Business Annual Plan',
                'short_description' => 'Sell products and post video brags.',
                'description' => 'Promote unlimited videos for your products and services on SHNOUP.',
                'price' => 199.00,
                'price_incl_tax' => 199.00,
                'price_excl_tax' => 199.00,
                'tax_amount' => 0.00,
                'currency' => 'GBP',
                'period' => 1,
                'period_type' => 'year',
                'duration_label' => '1 year',
                'product_limit' => 100,
                'featured_limit' => 5,
                'commission_rate' => 10.00,
                'commission_type' => 'percentage',
                'status' => 1,
            ]
        );

        SubscriptionPackage::updateOrCreate(
            ['id' => 2],
            [
                'name' => 'Annual Premium Plan',
                'short_description' => 'For growing businesses and power sellers.',
                'description' => 'Unlimited products, featured list priorities, lower commission.',
                'price' => 399.00,
                'price_incl_tax' => 399.00,
                'price_excl_tax' => 399.00,
                'tax_amount' => 0.00,
                'currency' => 'GBP',
                'period' => 1,
                'period_type' => 'year',
                'duration_label' => '1 year',
                'product_limit' => 999999, // Represents unlimited
                'featured_limit' => 20,
                'commission_rate' => 5.00,
                'commission_type' => 'percentage',
                'status' => 1,
            ]
        );
    }
}
