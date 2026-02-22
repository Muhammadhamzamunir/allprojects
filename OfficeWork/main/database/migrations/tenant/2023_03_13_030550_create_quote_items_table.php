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
        Schema::create('quote_items', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->string('name')->nullable();
            $table->string('category')->nullable();
            $table->string('quantity')->default("1");
            $table->integer('needed_quantity')->default(0);
            $table->integer('reserved_quantity')->default(0);
            $table->string('discount_name')->nullable();
            $table->text('discount')->nullable();
            $table->unsignedFloat('discount_amount')->default(0.0);
            $table->string('tax_class')->nullable();
            $table->text('tax')->nullable();
            $table->unsignedFloat('tax_amount')->default(0.0);
            $table->unsignedFloat('price')->default(0.0);
            $table->unsignedFloat('subtotal')->default(0.0);
            $table->boolean('paid')->default(false);
            $table->text('note')->nullable();
            $table->foreignUuid('quote_id')->references('id')->on('quotes')->cascadeOnDelete()->cascadeOnUpdate();
            $table->foreignId('inventory_item_id')->nullable()->references('id')->on('inventory_items')->nullOnDelete();
            $table->foreignUuid('user_id')->nullable()->references('id')->on('users')->nullOnDelete();
            $table->foreignUuid('business_branch_id')->references('id')->on('business_branches')->cascadeOnDelete()->cascadeOnUpdate();
            $table->timestamps();
            $table->softDeletes();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('quote_items');
    }
};
