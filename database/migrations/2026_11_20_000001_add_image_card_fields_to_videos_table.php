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
            if (!Schema::hasColumn('videos', 'media_type')) {
                $table->string('media_type', 20)->default('video')->after('status');
            }
            if (!Schema::hasColumn('videos', 'image_attachment_ids')) {
                $table->json('image_attachment_ids')->nullable()->after('thumbnail_media_id');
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
            if (Schema::hasColumn('videos', 'media_type')) {
                $cols[] = 'media_type';
            }
            if (Schema::hasColumn('videos', 'image_attachment_ids')) {
                $cols[] = 'image_attachment_ids';
            }
            if (!empty($cols)) {
                $table->dropColumn($cols);
            }
        });
    }
};

