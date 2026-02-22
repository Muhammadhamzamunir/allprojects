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
        Schema::create('inventory_transfer_items', function (Blueprint $table) {
            $table->id();
            $table->string('status')->default('pending');
            $table->unsignedInteger('order_qty')->default(0);
            $table->unsignedInteger('transit_qty')->default(0);
            $table->unsignedInteger('send_qty')->default(0);
            $table->unsignedInteger('received_qty')->default(0);
            $table->foreignId('inventory_item_id')->nullable()->references('id')->on('inventory_items')->cascadeOnDelete()->cascadeOnUpdate();
            $table->foreignUuid('inventory_transfer_id')->nullable()->references('id')->on('inventory_transfers')->cascadeOnDelete()->cascadeOnUpdate();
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
        Schema::dropIfExists('inventory_transfer_items');
    }
};
