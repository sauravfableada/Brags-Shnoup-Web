<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('campaigns', function (Blueprint $table) {
            $table->string('stripe_session_id')->nullable()->after('boost_plan_id');
            $table->text('payment_url')->nullable()->after('stripe_session_id');
            $table->decimal('vat_amount', 10, 2)->nullable()->default(0)->after('budget');
        });
    }

    public function down(): void
    {
        Schema::table('campaigns', function (Blueprint $table) {
            $table->dropColumn(['stripe_session_id', 'payment_url', 'vat_amount']);
        });
    }
};
