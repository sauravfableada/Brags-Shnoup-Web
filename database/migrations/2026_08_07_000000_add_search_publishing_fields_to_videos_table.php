<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('videos', function (Blueprint $table) {
            $table->text('description')->nullable()->after('caption');
            $table->string('location_type')->nullable()->after('location'); // specific, worldwide, radius
            $table->decimal('location_lat', 10, 7)->nullable()->after('location_type');
            $table->decimal('location_lng', 10, 7)->nullable()->after('location_lat');
            $table->integer('location_radius')->nullable()->after('location_lng'); // in miles or km
        });
    }

    public function down(): void
    {
        Schema::table('videos', function (Blueprint $table) {
            $table->dropColumn([
                'description',
                'location_type',
                'location_lat',
                'location_lng',
                'location_radius'
            ]);
        });
    }
};
