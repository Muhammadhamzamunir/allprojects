<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     *
     * @TODO This table will be used for Inventory Costing for FIFO, LIFO. For now, Average Costing is implemented.
     * @return void
     */
    public function up()
    {
        Schema::create('inventory_costings', function (Blueprint $table) {
            $table->id();
            $table->foreignId('inventory_item_id')->references('id')->on('inventory_items')->cascadeOnDelete()->cascadeOnUpdate();
            $table->unsignedInteger('purchase_quantity')->default(0);
            $table->unsignedFloat('unit_cost')->default(0);
            $table->foreignId('purchase_order_item_id')->nullable()->references('id')->on('purchase_order_items')->cascadeOnDelete()->cascadeOnUpdate();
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
        Schema::dropIfExists('inventory_costings');
    }
};
