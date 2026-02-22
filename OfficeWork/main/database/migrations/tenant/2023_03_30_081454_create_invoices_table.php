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
        Schema::create('invoices', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->string('uid');
            $table->string('barcode_number')->unique()->nullable()->index();
            $table->string('type');
            $table->string('status')->default('draft');
            $table->string('net_payment')->nullable();
            $table->text('note')->nullable();
            $table->unsignedFloat('invoice_amount')->default(0.0);
            $table->unsignedFloat('balance_amount')->default(0.0);
            $table->dateTime('due_date')->nullable();
            $table->foreignUuid('business_branch_id')->references('id')->on('business_branches')->cascadeOnDelete()->cascadeOnUpdate();
            $table->timestamp('sent_at')->nullable();
            $table->timestamp('paid_at')->nullable();
            $table->foreignUuid('work_order_id')->nullable()->references('id')->on('work_orders')->cascadeOnDelete()->cascadeOnUpdate();
            $table->foreignUuid('sale_id')->nullable()->references('id')->on('sales')->cascadeOnDelete()->cascadeOnUpdate();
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
        Schema::dropIfExists('invoices');
    }
};
