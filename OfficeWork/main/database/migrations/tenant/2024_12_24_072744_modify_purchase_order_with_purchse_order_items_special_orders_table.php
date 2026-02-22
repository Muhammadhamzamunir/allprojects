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
        Schema::table('special_orders', function (Blueprint $table) {
            $table->dropForeign(['purchase_order_id']);
            $table->dropColumn('purchase_order_id');

            $table->foreignId('purchase_order_item_id')->nullable()->after('inventory_item_id');
            $table->foreign('purchase_order_item_id')->references('id')->on('purchase_order_items')
                ->onDelete('cascade')->onUpdate('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('special_orders', function (Blueprint $table) {
            $table->dropForeign(['purchase_order_item_id']);
            $table->dropColumn('purchase_order_item_id');

            $table->foreignUuid('purchase_order_id')->nullable()->after('inventory_item_id');
            $table->foreign('purchase_order_id')->references('id')->on('purchase_orders')
                ->onDelete('cascade')->onUpdate('cascade');
        });
    }
};
