<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        // Add latitude and longitude to users table if missing
        Schema::table('users', function (Blueprint $table) {
            if (!Schema::hasColumn('users', 'latitude')) {
                $table->decimal('latitude', 10, 7)->nullable()->after('country_code');
            }
            if (!Schema::hasColumn('users', 'longitude')) {
                $table->decimal('longitude', 10, 7)->nullable()->after('latitude');
            }
        });

        // Add performance indexes to videos table
        Schema::table('videos', function (Blueprint $table) {
            $table->index(['status', 'seller_id'], 'idx_videos_status_seller');
            $table->index('category_id', 'idx_videos_category');
            $table->index('child_category_id', 'idx_videos_child_category');
            $table->index('brand_id', 'idx_videos_brand');
            $table->index(['location_lat', 'location_lng'], 'idx_videos_location_coords');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            if (Schema::hasColumn('users', 'latitude')) {
                $table->dropColumn('latitude');
            }
            if (Schema::hasColumn('users', 'longitude')) {
                $table->dropColumn('longitude');
            }
        });

        Schema::table('videos', function (Blueprint $table) {
            $table->dropIndex('idx_videos_status_seller');
            $table->dropIndex('idx_videos_category');
            $table->dropIndex('idx_videos_child_category');
            $table->dropIndex('idx_videos_brand');
            $table->dropIndex('idx_videos_location_coords');
        });
    }
};
