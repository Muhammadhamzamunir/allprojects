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
        Schema::create('miscellaneous_items', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->unsignedInteger('qty')->default(0);
            $table->unsignedFloat('cost')->default(0.0);
            $table->unsignedFloat('price')->default(0.0);
            $table->foreignUuid('quote_item_id')->references('id')->on('quote_items')->cascadeOnDelete()->cascadeOnUpdate();
            $table->foreignId('inventory_item_id')->nullable()->references('id')->on('inventory_items')->cascadeOnDelete()->cascadeOnUpdate();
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
        Schema::dropIfExists('miscellaneous_items');
    }
};
