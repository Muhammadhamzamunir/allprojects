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
        Schema::create('payments', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->string('uid')->index();
            $table->string('barcode_number')->unique()->nullable()->index();
            $table->string('status')->default('pending')->index();
            $table->string('payment_method')->nullable()->index();
            $table->string('billing_type');
            $table->float('total_amount')->default(0.0);
            $table->float('payment_amount')->default(0.0);
            $table->float('balance_amount')->default(0.0);
            $table->boolean('applied')->default(false);
            $table->foreignUuid('sale_id')->nullable()->references('id')->on('sales')->cascadeOnDelete()->cascadeOnUpdate();
            $table->foreignUuid('work_order_id')->nullable()->references('id')->on('work_orders')->cascadeOnDelete()->cascadeOnUpdate();
            $table->foreignUuid('transaction_register_id')->references('id')->on('transaction_registers')->cascadeOnDelete()->cascadeOnUpdate();
            $table->foreignUuid('invoice_id')->nullable()->references('id')->on('invoices')->cascadeOnDelete()->cascadeOnUpdate();
            $table->foreignUuid('customer_quote_id')->nullable()->references('id')->on('customer_quotes')->cascadeOnDelete()->cascadeOnUpdate();
            $table->foreignUuid('business_branch_id')->references('id')->on('business_branches')->cascadeOnDelete()->cascadeOnUpdate();
            $table->timestamps();
            $table->softDeletes();


            $table->index('sale_id');
            $table->index('work_order_id');
            $table->index('transaction_register_id');
            $table->index('invoice_id');
            $table->index('customer_quote_id');
            $table->index('business_branch_id');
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
        Schema::dropIfExists('payments');
    }
};
