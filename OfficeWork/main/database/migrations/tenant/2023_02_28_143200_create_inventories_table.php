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
        Schema::create('inventories', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->string('uid');
            $table->foreignUuid('vendor_id')->nullable()->references('id')->on('vendors')->nullOnDelete();
            $table->string('warranty')->nullable();
            $table->foreignId('inventory_category_id')->nullable()->references('id')->on('inventory_categories')->nullOnDelete();
            $table->foreignId('inventory_unit_id')->nullable()->references('id')->on('inventory_units')->nullOnDelete();
            $table->string('type');
            $table->string('name');
            $table->boolean('serialized')->default(false);
            $table->boolean('taxable')->default(false);
            $table->boolean('discounts_allowed')->default(false);
            $table->string('image')->nullable();
            $table->string('inventory_type')->nullable();
            $table->json('matrix_attributes')->nullable();
            $table->foreignId('tax_class_id')->nullable()->references('id')->on('tax_classes')->nullOnDelete();
            $table->foreignUuid('brand_id')->nullable()->references('id')->on('brands')->nullOnDelete();
            $table->timestamps();
            $table->softDeletes();

            $table->index('name');
            $table->index('uid');
            $table->index('brand_id');
            $table->index('vendor_id');
            $table->index('type');
            $table->index('serialized');
            $table->index('inventory_category_id');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('inventories');
    }
};
