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
        Schema::create('customer_quotes', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->string('uid');
            $table->string('barcode_number')->unique()->nullable()->index();
            $table->float('amount')->default(0.0);
            $table->json('quote_data')->nullable();
            $table->foreignId('status_id')->nullable()->references('id')->on('statuses')->nullOnDelete();
            $table->foreignUuid('quote_id')->nullable()->references('id')->on('quotes')->cascadeOnDelete()->cascadeOnUpdate();
            $table->foreignUuid('work_order_id')->nullable()->references('id')->on('work_orders')->cascadeOnDelete()->cascadeOnUpdate();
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
        Schema::dropIfExists('customer_quotes');
    }
};
