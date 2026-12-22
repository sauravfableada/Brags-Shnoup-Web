<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * This table tracks wishlist/save events for analytics purposes.
     * The primary wishlist storage remains in users.shnoup_wishlist (JSON) — unchanged.
     * This table provides proper relational querying, counting, and history for reporting.
     */
    public function up(): void
    {
        Schema::create('wishlists', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('users')->onDelete('cascade');
            $table->foreignId('video_id')->constrained('videos')->onDelete('cascade');
            $table->timestamps();

            // Prevent duplicate entries per user/video pair
            $table->unique(['user_id', 'video_id']);
            $table->index(['video_id', 'created_at']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('wishlists');
    }
};
