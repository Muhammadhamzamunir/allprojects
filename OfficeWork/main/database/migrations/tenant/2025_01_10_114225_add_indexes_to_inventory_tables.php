<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * @return void
     */
    public function up(): void
    {
        // Indexes for inventories table


        // Indexes for branch_inventories table
        Schema::table('branch_inventories', function (Blueprint $table) {

        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down(): void
    {
        // Drop indexes from inventories table
        Schema::table('inventories', function (Blueprint $table) {
            $table->dropIndex(['name']);
            $table->dropIndex(['uid']);
            $table->dropIndex(['brand_id']);
            $table->dropIndex(['vendor_id']);
            $table->dropIndex(['type']);
            $table->dropIndex(['serialized']);
            $table->dropIndex(['inventory_category_id']);
        });

        // Drop indexes from inventory_items table
        Schema::table('inventory_items', function (Blueprint $table) {
            $table->dropIndex(['sku']);
            $table->dropIndex(['upc']);
            $table->dropIndex(['inventory_id']);
            $table->dropIndex(['sku_upc']); // Composite index
        });

        // Drop indexes from branch_inventories table
        Schema::table('branch_inventories', function (Blueprint $table) {
            $table->dropIndex(['business_branch_id']);
            $table->dropIndex(['status']);
            $table->dropIndex(['inventory_item_id']);
            $table->dropIndex(['business_branch_id_status']); // Composite index
        });
    }
};
