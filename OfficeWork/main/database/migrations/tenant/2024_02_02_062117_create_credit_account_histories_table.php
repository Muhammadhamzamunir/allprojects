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
        Schema::create('credit_account_histories', function (Blueprint $table) {
            $table->id();
            $table->string('action')->nullable();
            $table->unsignedFloat('transaction_amount')->default(0.0);
            $table->foreignUuid('credit_account_id')->nullable()->references('id')->on('credit_accounts')->cascadeOnDelete()->cascadeOnUpdate();
            $table->foreignUuid('invoice_id')->nullable()->references('id')->on('invoices')->cascadeOnDelete()->cascadeOnUpdate();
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
        Schema::dropIfExists('credit_account_histories');
    }
};
