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
        Schema::create('purchase_orders', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->string('uid')->index();
            $table->string('status')->default('draft')->index();
            $table->string('type')->default('store')->index();
            $table->string('reference_number')->nullable();
            $table->dateTime('due_date')->nullable();
            $table->dateTime('ordered_date')->nullable();
            $table->dateTime('receive_date')->nullable();
            $table->string('tracking_number')->nullable();
            $table->string('shipping_via')->nullable();
            $table->text('ship_to')->nullable();
            $table->unsignedInteger('subtotal')->default(0.0);
            $table->unsignedInteger('shipping')->default(0.0);
            $table->unsignedInteger('others')->default(0.0);
            $table->unsignedInteger('total')->default(0.0);
            $table->text('vendor_note')->nullable();
            $table->foreignUuid('created_by')->nullable()->references('id')->on('users')->nullOnDelete()->cascadeOnUpdate();
            $table->foreignUuid('vendor_id')->nullable()->references('id')->on('vendors')->nullOnDelete()->cascadeOnUpdate();
            $table->foreignUuid('business_branch_id')->references('id')->on('business_branches')->cascadeOnDelete()->cascadeOnUpdate();
            $table->timestamps();
            $table->softDeletes();

            $table->index('created_by');
            $table->index('vendor_id');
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
        Schema::dropIfExists('purchase_orders');
    }
};
