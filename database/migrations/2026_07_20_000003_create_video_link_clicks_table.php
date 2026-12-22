<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('video_link_clicks', function (Blueprint $table) {
            $table->id();
            $table->foreignId('video_id')->constrained('videos')->onDelete('cascade');
            $table->unsignedBigInteger('user_id')->nullable();
            $table->string('destination_link', 500);   // the specific URL that was clicked
            $table->string('link_label', 255)->nullable(); // optional label/alias for the link
            $table->string('ip_address', 45)->nullable();
            $table->string('session_id', 191)->nullable();
            $table->timestamps();

            $table->index(['video_id', 'created_at']);
            $table->index('video_id');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('video_link_clicks');
    }
};
