<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('profile_visits', function (Blueprint $table) {
            $table->id();
            $table->foreignId('brand_id')->constrained('brands')->onDelete('cascade');
            $table->unsignedBigInteger('seller_id')->nullable(); // the seller who owns the brand
            $table->unsignedBigInteger('user_id')->nullable();   // visitor (null = guest)
            $table->string('ip_address', 45)->nullable();
            $table->string('session_id', 191)->nullable();
            $table->timestamps();

            $table->index(['brand_id', 'created_at']);
            $table->index(['seller_id', 'created_at']);
            $table->index(['brand_id', 'user_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('profile_visits');
    }
};
