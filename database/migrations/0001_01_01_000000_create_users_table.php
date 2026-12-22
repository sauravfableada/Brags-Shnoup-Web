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
        Schema::create('users', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('email')->unique();
            $table->timestamp('email_verified_at')->nullable();
            $table->string('password');
            $table->string('role')->default('customer'); // customer, seller, administrator
            $table->string('phone')->nullable();
            $table->string('billing_phone')->nullable();
            $table->string('country')->nullable();
            $table->string('country_code')->nullable();
            $table->string('fcm_token')->nullable();
            $table->integer('registration_stage')->default(1);
            $table->string('pw_user_status')->default('pending'); // pending, approved
            $table->string('seller_status')->default('pending_verification'); // pending_verification, approved, rejected
            $table->string('dokan_enable_selling')->default('no'); // yes, no
            $table->string('dokan_custom_account_type')->nullable();
            $table->string('dokan_custom_business_name')->nullable();
            $table->string('dokan_custom_business_type')->nullable();
            $table->string('dokan_custom_tax_id')->nullable();
            $table->text('dokan_custom_product_categories')->nullable();
            $table->string('uk_only_shipping')->default('no');
            $table->string('dokan_store_name')->nullable();
            $table->text('dokan_profile_settings')->nullable();
            $table->string('dokan_custom_business_registration_proof')->nullable();
            $table->string('dokan_custom_selling_branded_products')->nullable();
            $table->string('dokan_custom_brands_to_sell')->nullable();
            $table->string('brand_ownership_tc_agree')->default('no');
            $table->string('tc_agree')->default('no');
            $table->text('dokan_custom_brand_ownership_proof')->nullable();
            $table->text('shnoup_wishlist')->nullable();
            $table->text('shnoup_basket')->nullable();
            $table->text('shnoup_swiped_videos')->nullable();
            $table->text('user_interests')->nullable();
            $table->text('followed_brands')->nullable();
            $table->string('vendor_subscription_active')->default('inactive');
            $table->string('vendor_subscription_plan')->nullable();
            $table->timestamp('vendor_subscription_expiry')->nullable();
            $table->string('stripe_customer_id')->nullable();
            $table->string('stripe_subscription_id')->nullable();
            $table->rememberToken();
            $table->timestamps();
        });

        Schema::create('password_reset_tokens', function (Blueprint $table) {
            $table->string('email')->primary();
            $table->string('token');
            $table->timestamp('created_at')->nullable();
        });

        Schema::create('sessions', function (Blueprint $table) {
            $table->string('id')->primary();
            $table->foreignId('user_id')->nullable()->index();
            $table->string('ip_address', 45)->nullable();
            $table->text('user_agent')->nullable();
            $table->longText('payload');
            $table->integer('last_activity')->index();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('users');
        Schema::dropIfExists('password_reset_tokens');
        Schema::dropIfExists('sessions');
    }
};
