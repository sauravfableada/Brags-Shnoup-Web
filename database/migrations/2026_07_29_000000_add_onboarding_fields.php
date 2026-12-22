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
        Schema::table('videos', function (Blueprint $table) {
            $table->boolean('is_onboarding_demo')->default(false)->after('comments_enabled');
            $table->unsignedTinyInteger('onboarding_order')->nullable()->after('is_onboarding_demo');
        });

        Schema::table('users', function (Blueprint $table) {
            $table->boolean('is_onboarding_completed')->default(false)->after('registration_stage');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('videos', function (Blueprint $table) {
            $table->dropColumn(['is_onboarding_demo', 'onboarding_order']);
        });

        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn('is_onboarding_completed');
        });
    }
};
