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
        Schema::create('inventory_items', function (Blueprint $table) {
            $table->id();
            $table->string('uid');
            $table->string('image')->nullable();
            $table->unsignedFloat('cost')->default(0.00);
            $table->unsignedFloat('avg_cost')->default(0.00);
            $table->string('upc')->nullable()->index();
            $table->string('ean')->nullable();
            $table->string('sku')->nullable()->index();
            $table->string('manufacturer_sku')->nullable();
            $table->foreignUuid('inventory_id')->references('id')->on('inventories')->cascadeOnDelete()->cascadeOnUpdate();
            $table->timestamps();

            $table->index('inventory_id');
            $table->index(['sku', 'upc']);
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('inventory_items');
    }
};
