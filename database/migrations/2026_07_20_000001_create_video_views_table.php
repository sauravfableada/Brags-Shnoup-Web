<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('video_views', function (Blueprint $table) {
            $table->id();
            $table->foreignId('video_id')->constrained('videos')->onDelete('cascade');
            $table->unsignedBigInteger('user_id')->nullable(); // null = guest
            $table->string('ip_address', 45)->nullable();
            $table->string('session_id', 191)->nullable();
            $table->unsignedInteger('watched_seconds')->default(0);
            $table->boolean('is_unique')->default(false); // flagged after dedup check
            $table->timestamps();

            // Index for quick dedup lookups
            $table->index(['video_id', 'user_id']);
            $table->index(['video_id', 'ip_address', 'session_id']);
            $table->index('created_at');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('video_views');
    }
};
