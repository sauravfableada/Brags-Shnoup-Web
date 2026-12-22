<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('videos', function (Blueprint $table) {
            $table->id();
            $table->foreignId('seller_id')->constrained('users')->onDelete('cascade');
            $table->foreignId('brand_id')->constrained('brands')->onDelete('cascade');
            $table->foreignId('category_id')->constrained('categories')->onDelete('cascade');
            $table->unsignedBigInteger('child_category_id')->nullable();
            $table->string('age_restriction');
            $table->string('destination_link');
            $table->decimal('price', 10, 2)->nullable();
            $table->string('keywords')->nullable();
            $table->string('location')->nullable();
            $table->string('brags_tag')->nullable();
            $table->string('shnoupon_code')->nullable();
            $table->string('text_overlay')->nullable();
            $table->text('caption')->nullable();
            $table->string('video_url')->nullable();
            $table->string('thumbnail_url')->nullable();
            $table->string('item_reference')->nullable();
            $table->string('product_reviews_link')->nullable();
            $table->text('product_ids')->nullable(); // JSON list
            $table->string('status')->default('draft'); // draft, publish
            $table->integer('views')->default(0);
            $table->integer('likes')->default(0);
            $table->integer('shares')->default(0);
            $table->integer('clicks')->default(0);
            $table->double('watch_time_seconds')->default(0.0);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('videos');
    }
};
