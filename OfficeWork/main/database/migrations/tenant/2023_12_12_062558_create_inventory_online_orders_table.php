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
        Schema::create('inventory_online_orders', function (Blueprint $table) {
            $table->uuid('id');
            $table->string('status')->default('pending');
            $table->string('store_name')->nullable();
            $table->unsignedInteger('order_qty')->default(0);
            $table->text('weblink')->nullable();
            $table->string('tracking_number')->nullable();
            $table->string('receipt_number')->nullable();
            $table->text('notes')->nullable();
            $table->foreignUuid('branch_inventory_id')->nullable()->references('id')->on('branch_inventories')->cascadeOnDelete()->cascadeOnUpdate();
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
        Schema::dropIfExists('inventory_online_orders');
    }
};
