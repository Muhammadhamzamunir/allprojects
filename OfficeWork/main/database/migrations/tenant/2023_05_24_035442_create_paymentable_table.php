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
        Schema::create('paymentable', function (Blueprint $table) {
            $table->id();
            $table->foreignUuid('payment_id')->references('id')->on('payments')->cascadeOnDelete()->cascadeOnUpdate();
            $table->string('paymentable_type');
            $table->uuid('paymentable_id');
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
        Schema::dropIfExists('paymentable');
    }
};
