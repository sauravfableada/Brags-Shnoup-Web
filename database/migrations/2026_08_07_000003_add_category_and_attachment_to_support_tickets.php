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
        Schema::table('support_tickets', function (Blueprint $table) {
            if (!Schema::hasColumn('support_tickets', 'category')) {
                $table->string('category')->nullable()->default('Other')->after('subject');
            }
            if (!Schema::hasColumn('support_tickets', 'attachment_url')) {
                $table->text('attachment_url')->nullable()->after('extra_text');
            }
        });

        Schema::table('support_ticket_logs', function (Blueprint $table) {
            if (!Schema::hasColumn('support_ticket_logs', 'attachment_url')) {
                $table->text('attachment_url')->nullable()->after('message');
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('support_tickets', function (Blueprint $table) {
            if (Schema::hasColumn('support_tickets', 'category')) {
                $table->dropColumn('category');
            }
            if (Schema::hasColumn('support_tickets', 'attachment_url')) {
                $table->dropColumn('attachment_url');
            }
        });

        Schema::table('support_ticket_logs', function (Blueprint $table) {
            if (Schema::hasColumn('support_ticket_logs', 'attachment_url')) {
                $table->dropColumn('attachment_url');
            }
        });
    }
};
