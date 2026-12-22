<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('campaign_checkouts', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('seller_id');
            $table->unsignedBigInteger('boost_plan_id');
            $table->string('campaign_name');
            $table->string('boost_plan_name');
            $table->json('video_ids')->nullable();
            $table->json('category_ids')->nullable();
            $table->string('shnoupon_code')->nullable();
            $table->date('start_date')->nullable();
            $table->date('end_date')->nullable();
            $table->decimal('subtotal', 10, 2)->default(0);
            $table->decimal('vat_amount', 10, 2)->default(0);
            $table->decimal('total', 10, 2)->default(0);
            $table->string('stripe_session_id')->nullable()->index();
            $table->string('success_scheme')->default('shnoup'); // for API deep link
            $table->string('source')->default('web'); // web or api
            // status: pending / completed / failed / abandoned
            $table->string('status')->default('pending');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('campaign_checkouts');
    }
};
