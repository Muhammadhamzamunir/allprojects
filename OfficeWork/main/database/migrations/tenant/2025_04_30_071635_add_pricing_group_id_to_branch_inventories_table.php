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
            Schema::table('branch_inventories', function (Blueprint $table) {
                $table->foreignUuid('pricing_group_id')
                    ->nullable()
                    ->after('inventory_item_id')
                    ->constrained('pricing_groups')
                    ->nullOnDelete();
            });
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('branch_inventories', function (Blueprint $table) {
            $table->dropForeign(['pricing_group_id']);
            $table->dropColumn('pricing_group_id');
        });
    }
};
