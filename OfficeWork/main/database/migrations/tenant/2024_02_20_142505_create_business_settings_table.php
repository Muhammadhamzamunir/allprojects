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
        Schema::create('business_settings', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->string('costing_method')->default('average');
            $table->string('time_format')->default('h:i A');
            $table->string('time_zone')->nullable();
            $table->string('date_format')->nullable('dd/MM/yyyy');
            $table->string('language')->default('english');
            $table->string('currency')->default('$');
            $table->string('price_format')->default('2');
            $table->string('price_rounding')->default('normal');
            $table->string('tax_in_price')->default('exclusive');
            $table->string('receipt_note')->nullable();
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
        Schema::dropIfExists('business_settings');
    }
};
