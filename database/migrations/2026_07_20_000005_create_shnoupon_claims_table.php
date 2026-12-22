<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('shnoupon_claims', function (Blueprint $table) {
            $table->id();
            $table->foreignId('video_id')->constrained('videos')->onDelete('cascade');
            $table->unsignedBigInteger('user_id')->nullable(); // null = guest claim
            $table->string('coupon_code', 100);
            $table->string('ip_address', 45)->nullable();
            $table->string('session_id', 191)->nullable();
            $table->timestamps(); // created_at = claim timestamp

            $table->index(['video_id', 'created_at']);
            $table->index(['coupon_code', 'created_at']);
            $table->index(['video_id', 'user_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('shnoupon_claims');
    }
};
