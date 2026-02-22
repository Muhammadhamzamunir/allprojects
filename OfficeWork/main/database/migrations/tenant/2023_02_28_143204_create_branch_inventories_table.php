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
        Schema::create('branch_inventories', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->string('status')->default('In Stock')->index();
            $table->unsignedFloat('price')->default(0.00);
            $table->unsignedFloat('inclusive_price')->default(0.00);
            $table->unsignedFloat('markup')->default(0.00);
            $table->unsignedFloat('margin')->default(0.00);
            $table->string('location_type')->nullable();
            $table->string('location_number')->nullable();
            $table->boolean('in_transfer')->default(false);
            $table->unsignedInteger('point')->default(0);
            $table->unsignedInteger('level')->default(0);
            $table->integer('incoming')->default(0);
            $table->integer('outgoing')->default(0);
            $table->integer('in_stock_quantity')->default(0);
            $table->unsignedInteger('in_order_quantity')->default(0);
            $table->foreignId('inventory_item_id')->references('id')->on('inventory_items')->cascadeOnDelete()->cascadeOnUpdate();
            $table->foreignUuid('business_branch_id')->references('id')->on('business_branches')->cascadeOnDelete()->cascadeOnUpdate();
            $table->timestamps();
            $table->softDeletes();

            $table->index('business_branch_id');
            $table->index('inventory_item_id');
            $table->index(['business_branch_id', 'status']);
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('branch_inventories');
    }
};
