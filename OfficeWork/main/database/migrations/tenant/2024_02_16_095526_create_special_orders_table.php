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
        Schema::create('special_orders', function (Blueprint $table) {
            $table->id();
            $table->string('uid')->index();
            $table->string('status')->default('not ordered')->index();
            $table->unsignedInteger('qty')->default(0);
            $table->foreignUuid('quote_item_id')->nullable()->references('id')->on('quote_items')->nullOnDelete()->cascadeOnUpdate();
            $table->foreignId('inventory_item_id')->nullable()->references('id')->on('inventory_items')->cascadeOnDelete()->cascadeOnUpdate();
            $table->foreignUuid('purchase_order_id')->nullable()->references('id')->on('purchase_orders')->nullOnDelete()->cascadeOnUpdate();
            $table->foreignUuid('business_branch_id')->references('id')->on('business_branches')->cascadeOnDelete()->cascadeOnUpdate();
            $table->timestamps();

            $table->index('quote_item_id');
            $table->index('inventory_item_id');
            $table->index('purchase_order_id');
            $table->index('business_branch_id');
            $table->index('created_at'); // Index for created_at
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('special_orders');
    }
};
