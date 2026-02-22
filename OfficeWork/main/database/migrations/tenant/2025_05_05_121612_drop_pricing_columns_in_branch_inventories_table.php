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
            $table->dropForeign('branch_inventories_pricing_group_id_foreign');
            $table->dropColumn(['price', 'inclusive_price', 'markup', 'margin', 'pricing_group_id']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('branch_inventories', function (Blueprint $table) {
            $table->unsignedFloat('price')->default(0.00);
            $table->unsignedFloat('inclusive_price')->default(0.00);
            $table->unsignedFloat('markup')->default(0.00);
            $table->unsignedFloat('margin')->default(0.00);
            $table->foreignUuid('pricing_group_id')
                ->nullable()
                ->after('inventory_item_id')
                ->constrained('pricing_groups')
                ->nullOnDelete();
        });
    }
};
