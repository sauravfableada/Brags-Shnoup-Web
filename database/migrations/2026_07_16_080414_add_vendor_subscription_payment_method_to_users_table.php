<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            if (!Schema::hasColumn('users', 'vendor_subscription_payment_method')) {
                $table->string('vendor_subscription_payment_method', 50)->nullable()->after('vendor_subscription_plan');
            }
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            if (Schema::hasColumn('users', 'vendor_subscription_payment_method')) {
                $table->dropColumn('vendor_subscription_payment_method');
            }
        });
    }
};
