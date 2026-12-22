<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('videos', function (Blueprint $table) {
            if (!Schema::hasColumn('videos', 'video_media_id')) {
                $table->unsignedBigInteger('video_media_id')->nullable()->after('thumbnail_url');
            }
            if (!Schema::hasColumn('videos', 'thumbnail_media_id')) {
                $table->unsignedBigInteger('thumbnail_media_id')->nullable()->after('video_media_id');
            }
        });
    }

    public function down(): void
    {
        Schema::table('videos', function (Blueprint $table) {
            $cols = [];
            if (Schema::hasColumn('videos', 'video_media_id'))     $cols[] = 'video_media_id';
            if (Schema::hasColumn('videos', 'thumbnail_media_id')) $cols[] = 'thumbnail_media_id';
            if (!empty($cols)) $table->dropColumn($cols);
        });
    }
};
