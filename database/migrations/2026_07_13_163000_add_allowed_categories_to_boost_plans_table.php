<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('boost_plans', function (Blueprint $table) {
            if (!Schema::hasColumn('boost_plans', 'allowed_categories')) {
                $table->integer('allowed_categories')->default(3); // 0 or 999 for all categories
            }
        });
    }

    public function down(): void
    {
        Schema::table('boost_plans', function (Blueprint $table) {
            if (Schema::hasColumn('boost_plans', 'allowed_categories')) {
                $table->dropColumn('allowed_categories');
            }
        });
    }
};
