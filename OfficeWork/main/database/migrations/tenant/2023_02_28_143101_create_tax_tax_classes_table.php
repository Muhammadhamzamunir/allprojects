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
        Schema::create('tax_tax_classes', function (Blueprint $table) {
            $table->id();
            $table->unsignedFloat('rate');
            $table->foreignUuid('tax_id')->references('id')->on('taxes')->cascadeOnDelete()->cascadeOnUpdate();
            $table->foreignId('tax_class_id')->nullable()->references('id')->on('tax_classes')->nullOnDelete();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('tax_tax_classes');
    }
};
