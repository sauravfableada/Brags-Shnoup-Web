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
        Schema::table('users', function (Blueprint $table) {
            $table->foreignId('referred_by_partner_id')->nullable()->after('role')->constrained('growth_partners')->onDelete('set null');
            $table->string('partner_referral_code', 50)->nullable()->after('referred_by_partner_id');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropForeign(['referred_by_partner_id']);
            $table->dropColumn(['referred_by_partner_id', 'partner_referral_code']);
        });
    }
};
