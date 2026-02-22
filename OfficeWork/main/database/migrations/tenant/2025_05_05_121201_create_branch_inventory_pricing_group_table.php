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
        Schema::create('branch_inventory_pricing_group', function (Blueprint $table) {
            $table->id();
            $table->foreignUuid('branch_inventory_id')->references('id')->on('branch_inventories')->onDelete('cascade');
            $table->foreignUuid('pricing_group_id')->references('id')->on('pricing_groups')->onDelete('cascade');
            $table->decimal('price', 12, 2)->default(0);
            $table->decimal('inclusive_price', 12, 2)->default(0);
            $table->decimal('markup', 8, 2)->default(0);
            $table->decimal('margin', 8, 2)->default(0);
            $table->timestamps();

            $table->index(['branch_inventory_id']);
            $table->index(['pricing_group_id']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('branch_inventory_pricing_group');
    }
};
