<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('subscription_packages', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('short_description')->nullable();
            $table->text('description')->nullable();
            $table->decimal('price', 8, 2);
            $table->decimal('price_incl_tax', 8, 2)->nullable();
            $table->decimal('price_excl_tax', 8, 2)->nullable();
            $table->decimal('tax_amount', 8, 2)->nullable();
            $table->string('currency')->default('GBP');
            $table->integer('period')->default(1);
            $table->string('period_type')->default('month');
            $table->string('duration_label')->nullable();
            $table->integer('product_limit')->nullable();
            $table->integer('featured_limit')->nullable();
            $table->decimal('commission_rate', 8, 2)->nullable();
            $table->string('commission_type')->default('percentage');
            $table->boolean('status')->default(1);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('subscription_packages');
    }
};
