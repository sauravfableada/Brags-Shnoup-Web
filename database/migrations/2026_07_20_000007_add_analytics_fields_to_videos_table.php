<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('videos', function (Blueprint $table) {
            if (!Schema::hasColumn('videos', 'unique_views')) {
                $table->unsignedInteger('unique_views')->default(0)->after('views');
            }
            if (!Schema::hasColumn('videos', 'saves')) {
                $table->unsignedInteger('saves')->default(0)->after('clicks');
            }
            if (!Schema::hasColumn('videos', 'comments_count')) {
                $table->unsignedInteger('comments_count')->default(0)->after('saves');
            }
            if (!Schema::hasColumn('videos', 'shnoupon_claims_count')) {
                $table->unsignedInteger('shnoupon_claims_count')->default(0)->after('comments_count');
            }
            if (!Schema::hasColumn('videos', 'link_clicks')) {
                $table->unsignedInteger('link_clicks')->default(0)->after('shnoupon_claims_count');
            }
            if (!Schema::hasColumn('videos', 'comments_enabled')) {
                $table->boolean('comments_enabled')->default(false)->after('link_clicks');
            }
        });
    }

    public function down(): void
    {
        Schema::table('videos', function (Blueprint $table) {
            $columns = ['unique_views', 'saves', 'comments_count', 'shnoupon_claims_count', 'link_clicks', 'comments_enabled'];
            foreach ($columns as $column) {
                if (Schema::hasColumn('videos', $column)) {
                    $table->dropColumn($column);
                }
            }
        });
    }
};
