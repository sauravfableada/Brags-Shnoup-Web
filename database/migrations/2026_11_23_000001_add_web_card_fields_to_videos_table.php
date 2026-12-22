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
            $table->unsignedBigInteger('seller_id')->nullable()->change();
            $table->unsignedBigInteger('brand_id')->nullable()->change();
            $table->unsignedBigInteger('category_id')->nullable()->change();
            $table->string('age_restriction')->nullable()->change();
            $table->string('destination_link')->nullable()->change();

            if (!Schema::hasColumn('videos', 'website_name')) {
                $table->string('website_name')->nullable()->after('brand_id');
            }
            if (!Schema::hasColumn('videos', 'website_domain')) {
                $table->string('website_domain')->nullable()->after('website_name');
            }
            if (!Schema::hasColumn('videos', 'search_query')) {
                $table->string('search_query')->nullable()->index()->after('website_domain');
            }
            if (!Schema::hasColumn('videos', 'source_attribution')) {
                $table->string('source_attribution')->nullable()->after('search_query');
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('videos', function (Blueprint $table) {
            $cols = [];
            foreach (['website_name', 'website_domain', 'search_query', 'source_attribution'] as $col) {
                if (Schema::hasColumn('videos', $col)) {
                    $cols[] = $col;
                }
            }
            if (!empty($cols)) {
                $table->dropColumn($cols);
            }
        });
    }
};
