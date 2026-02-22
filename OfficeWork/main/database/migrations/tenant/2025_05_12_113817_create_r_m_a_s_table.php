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
        Schema::create('r_m_a_s', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->string('uid')->index();
            $table->string('status')->default('not ordered')->index();
            $table->unsignedInteger('qty')->default(0);
            $table->string('reason')->nullable();
            $table->foreignId('refund_item_id')->nullable()->references('id')->on('refund_items')->nullOnDelete();
            $table->foreignId('inventory_item_id')->nullable()->references('id')->on('inventory_items')->cascadeOnDelete()->cascadeOnUpdate();
            $table->foreignUuid('purchase_order_id')->nullable()->references('id')->on('purchase_orders')->nullOnDelete()->cascadeOnUpdate();
            $table->foreignUuid('business_branch_id')->references('id')->on('business_branches')->cascadeOnDelete()->cascadeOnUpdate();
            $table->timestamps();

            $table->index('inventory_item_id');
            $table->index('purchase_order_id');
            $table->index('business_branch_id');
            $table->index('created_at');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('r_m_a_s');
    }
};
