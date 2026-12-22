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
            if (!Schema::hasColumn('videos', 'audio_type')) {
                $table->string('audio_type')->nullable()->after('product_reviews_link'); // custom_upload, royalty_free, voiceover, none
            }
            if (!Schema::hasColumn('videos', 'audio_title')) {
                $table->string('audio_title')->nullable()->after('audio_type');
            }
            if (!Schema::hasColumn('videos', 'audio_url')) {
                $table->string('audio_url')->nullable()->after('audio_title');
            }
            if (!Schema::hasColumn('videos', 'audio_track_id')) {
                $table->unsignedBigInteger('audio_track_id')->nullable()->after('audio_url');
            }
            if (!Schema::hasColumn('videos', 'audio_rights_confirmed')) {
                $table->boolean('audio_rights_confirmed')->default(false)->after('audio_track_id');
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('videos', function (Blueprint $table) {
            $table->dropColumn([
                'audio_type',
                'audio_title',
                'audio_url',
                'audio_track_id',
                'audio_rights_confirmed',
            ]);
        });
    }
};
