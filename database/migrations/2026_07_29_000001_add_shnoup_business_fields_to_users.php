<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            if (!Schema::hasColumn('users', 'is_unbranded')) {
                $table->boolean('is_unbranded')->default(false)->after('dokan_custom_selling_branded_products');
            }
            if (!Schema::hasColumn('users', 'trademark_numbers')) {
                $table->json('trademark_numbers')->nullable()->after('dokan_custom_brand_ownership_proof');
            }
            if (!Schema::hasColumn('users', 'postal_address')) {
                $table->text('postal_address')->nullable()->after('country_code');
            }
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn(['is_unbranded', 'trademark_numbers', 'postal_address']);
        });
    }
};
