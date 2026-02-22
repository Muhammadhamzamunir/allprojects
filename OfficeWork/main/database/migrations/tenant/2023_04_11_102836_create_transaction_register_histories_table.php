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
        Schema::create('transaction_register_histories', function (Blueprint $table) {
            $table->id();
            $table->string('action')->nullable();
            $table->text('denominations')->nullable();
            $table->float('total_amount')->default(0.0);
            $table->float('extra_amount')->default(0.0);
            $table->longText('note')->nullable();
            $table->foreignUuid('current_user')->nullable()->references('id')->on('users')->cascadeOnDelete()->cascadeOnUpdate();
            $table->foreignUuid('payment_id')->nullable()->references('id')->on('payments')->cascadeOnDelete()->cascadeOnUpdate();
            $table->foreignUuid('transaction_register_id')->references('id')->on('transaction_registers')->cascadeOnDelete()->cascadeOnUpdate();
            $table->timestamps();

            $table->index('current_user');
            $table->index('payment_id');
            $table->index('transaction_register_id');
            $table->index('created_at');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('transaction_register_histories');
    }
};
