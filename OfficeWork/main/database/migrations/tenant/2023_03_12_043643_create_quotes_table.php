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
        Schema::create('quotes', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->string('uid');
            $table->boolean('need_attention')->default(false);
            $table->unsignedFloat('tax')->default(0.0);
            $table->unsignedFloat('discount')->default(0.0);
            $table->unsignedFloat('subtotal')->default(0.0);
            $table->unsignedFloat('total')->default(0.0);
            $table->uuid('quotable_id');
            $table->string('quotable_type');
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
        Schema::dropIfExists('quotes');
    }
};
