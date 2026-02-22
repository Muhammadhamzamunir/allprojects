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
        Schema::create('inventory_serial_numbers', function (Blueprint $table) {
            $table->id();
            $table->string('serial_number');
            $table->foreignId('inventory_item_id')->references('id')->on('inventory_items')->cascadeOnDelete()->cascadeOnUpdate();
            $table->foreignUuid('quote_item_id')->nullable()->references('id')->on('quote_items')->nullOnDelete()->cascadeOnUpdate();
            $table->foreignId('purchase_order_item_id')->nullable()->references('id')->on('purchase_order_items')->nullOnDelete()->cascadeOnUpdate();
            $table->foreignUuid('sale_id')->nullable()->references('id')->on('sales')->nullOnDelete()->cascadeOnUpdate();
            $table->string('warranty')->nullable();
            $table->dateTime('sell_at')->nullable();
            $table->dateTime('refund_at')->nullable();
            $table->timestamps();
            $table->softDeletes();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('inventory_serial_numbers');
    }
};
