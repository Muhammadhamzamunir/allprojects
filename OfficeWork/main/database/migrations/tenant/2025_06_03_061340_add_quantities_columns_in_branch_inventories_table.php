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
        Schema::table('branch_inventories', function (Blueprint $table) {
            $table->integer('special_order_quantity')->default(0);
            $table->integer('purchase_order_quantity')->default(0);
            $table->integer('layaway_quantity')->default(0);
            $table->integer('pending_returns_quantity')->default(0);
            $table->integer('incoming_transfer_quantity')->default(0);
            $table->integer('outgoing_transfer_quantity')->default(0);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('branch_inventories', function (Blueprint $table) {
            $table->dropColumn([
                'special_order_quantity',
                'purchase_order_quantity',
                'layaway_quantity',
                'pending_returns_quantity',
                'incoming_transfer_quantity',
                'outgoing_transfer_quantity',
            ]);
        });
    }
};
