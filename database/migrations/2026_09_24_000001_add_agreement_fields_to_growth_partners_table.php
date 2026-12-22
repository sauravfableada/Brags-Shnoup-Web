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
        Schema::table('growth_partners', function (Blueprint $table) {
            if (!Schema::hasColumn('growth_partners', 'agreement_path')) {
                $table->string('agreement_path')->nullable()->after('notes');
            }
            if (!Schema::hasColumn('growth_partners', 'agreement_original_name')) {
                $table->string('agreement_original_name')->nullable()->after('agreement_path');
            }
            if (!Schema::hasColumn('growth_partners', 'agreement_file_size')) {
                $table->unsignedBigInteger('agreement_file_size')->nullable()->after('agreement_original_name');
            }
            if (!Schema::hasColumn('growth_partners', 'agreement_mime_type')) {
                $table->string('agreement_mime_type', 50)->nullable()->default('application/pdf')->after('agreement_file_size');
            }
            if (!Schema::hasColumn('growth_partners', 'agreement_uploaded_at')) {
                $table->timestamp('agreement_uploaded_at')->nullable()->after('agreement_mime_type');
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('growth_partners', function (Blueprint $table) {
            $columnsToDrop = [];
            foreach (['agreement_path', 'agreement_original_name', 'agreement_file_size', 'agreement_mime_type', 'agreement_uploaded_at'] as $col) {
                if (Schema::hasColumn('growth_partners', $col)) {
                    $columnsToDrop[] = $col;
                }
            }
            if (!empty($columnsToDrop)) {
                $table->dropColumn($columnsToDrop);
            }
        });
    }
};
