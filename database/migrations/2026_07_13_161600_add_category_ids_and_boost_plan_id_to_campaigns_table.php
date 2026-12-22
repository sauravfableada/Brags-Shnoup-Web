<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('campaigns', function (Blueprint $table) {
            if (!Schema::hasColumn('campaigns', 'category_ids')) {
                $table->text('category_ids')->nullable(); // JSON list of up to 3 categories
            }
            if (!Schema::hasColumn('campaigns', 'boost_plan_id')) {
                $table->unsignedBigInteger('boost_plan_id')->nullable();
                $table->foreign('boost_plan_id')->references('id')->on('boost_plans')->onDelete('set null');
            }
        });
    }

    public function down(): void
    {
        Schema::table('campaigns', function (Blueprint $table) {
            if (Schema::hasColumn('campaigns', 'boost_plan_id')) {
                $table->dropForeign(['boost_plan_id']);
                $table->dropColumn('boost_plan_id');
            }
            if (Schema::hasColumn('campaigns', 'category_ids')) {
                $table->dropColumn('category_ids');
            }
        });
    }
};
